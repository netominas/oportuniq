<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class JobPost extends Model
{
    public const EMPLOYMENT_TYPES = [
        'FULL_TIME' => 'Tempo integral (CLT)',
        'PART_TIME' => 'Meio período',
        'CONTRACTOR' => 'PJ / Contrato',
        'TEMPORARY' => 'Temporário',
        'INTERN' => 'Estágio',
        'OTHER' => 'Outro',
    ];

    public const SALARY_UNITS = [
        'HOUR' => 'hora',
        'MONTH' => 'mês',
        'YEAR' => 'ano',
    ];

    public const STATUSES = [
        'draft' => 'Rascunho',
        'published' => 'Publicada',
    ];

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saving(function (JobPost $post) {
            if ($post->status === 'published' && ! $post->published_at) {
                $post->published_at = now();
            }
        });
        static::saved(fn () => Cache::forget('sitemap.xml'));
        static::deleted(fn () => Cache::forget('sitemap.xml'));
    }

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
            'benefits' => 'array',
            'faq' => 'array',
            'is_featured' => 'boolean',
            'date_posted' => 'date',
            'valid_through' => 'date',
            'closed_at' => 'datetime',
            'link_checked_at' => 'datetime',
            'published_at' => 'datetime',
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->published()
            ->whereNull('closed_at')
            ->where(fn (Builder $q) => $q->whereNull('valid_through')->orWhereDate('valid_through', '>=', today()));
    }

    /**
     * Faixas do filtro de salário (mensal). A vaga entra na faixa pelo ponto médio
     * entre o mínimo e o máximo informados.
     */
    public const SALARY_RANGES = [
        'ate-3-mil' => ['label' => 'Até R$ 3.000', 'phrase' => 'até R$ 3 mil', 'min' => null, 'max' => 3000],
        '3-a-6-mil' => ['label' => 'R$ 3.000 a R$ 6.000', 'phrase' => 'de R$ 3 mil a R$ 6 mil', 'min' => 3000, 'max' => 6000],
        'acima-de-6-mil' => ['label' => 'Acima de R$ 6.000', 'phrase' => 'acima de R$ 6 mil', 'min' => 6000, 'max' => null],
    ];

    public function scopeWithSalary(Builder $query, ?string $range = null): Builder
    {
        $query->where('salary_unit', 'MONTH')
            ->where(fn ($q) => $q->whereNotNull('salary_min')->orWhereNotNull('salary_max'));

        if ($range && isset(self::SALARY_RANGES[$range])) {
            $mid = '((COALESCE(salary_min, salary_max) + COALESCE(salary_max, salary_min)) / 2)';
            $r = self::SALARY_RANGES[$range];
            if ($r['min'] !== null) {
                $query->whereRaw("$mid >= ?", [$r['min']]);
            }
            if ($r['max'] !== null) {
                $query->whereRaw("$mid < ?", [$r['max']]);
            }
        }

        return $query;
    }

    /**
     * Filtro da lista (?salario=): com-salario, sem-salario ou uma das SALARY_RANGES.
     */
    public function scopeSalaryFilter(Builder $query, ?string $filter): Builder
    {
        return match (true) {
            $filter === 'com-salario' => $query->withSalary(),
            $filter === 'sem-salario' => $query->whereNull('salary_min')->whereNull('salary_max'),
            isset(self::SALARY_RANGES[$filter ?? '']) => $query->withSalary($filter),
            default => $query,
        };
    }

    public function isOpen(): bool
    {
        return $this->closed_at === null
            && ($this->valid_through === null || $this->valid_through->endOfDay()->isFuture());
    }

    public function url(): string
    {
        return route('jobs.show', $this);
    }

    public function seoTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function seoDescription(): string
    {
        return $this->meta_description ?: Str::limit(trim(strip_tags($this->excerpt ?: $this->content)), 155);
    }

    public function employmentLabel(): string
    {
        return self::EMPLOYMENT_TYPES[$this->employment_type] ?? 'Não informado';
    }

    public function salaryLabel(): ?string
    {
        if ($this->salary_text) {
            return $this->salary_text;
        }
        if (! $this->salary_min && ! $this->salary_max) {
            return null;
        }

        $fmt = fn ($v) => 'R$ '.number_format((float) $v, 0, ',', '.');
        $unit = '/'.(self::SALARY_UNITS[$this->salary_unit] ?? 'mês');

        if ($this->salary_min && $this->salary_max && $this->salary_min != $this->salary_max) {
            return $fmt($this->salary_min).' a '.$fmt($this->salary_max).$unit;
        }

        return $fmt($this->salary_min ?: $this->salary_max).$unit;
    }

    /**
     * Conteúdo com âncoras nos H2 (sumário) e marcadores de anúncio entre seções.
     *
     * @return array{html: string, toc: array<int, array{id: string, text: string}>}
     */
    public function renderContent(): array
    {
        $toc = [];
        $count = 0;

        $html = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', function ($m) use (&$toc, &$count) {
            $count++;
            $text = trim(strip_tags($m[2]));
            $id = Str::slug($text) ?: 'secao-'.$count;
            $toc[] = ['id' => $id, 'text' => $text];
            $marker = in_array($count, [2, 4], true) ? '<!--ad-->' : '';

            return $marker.'<h2 id="'.$id.'">'.$m[2].'</h2>';
        }, $this->content);

        return ['html' => $html, 'toc' => $toc];
    }

    public function related(int $limit = 4): Collection
    {
        $related = static::open()
            ->with('company')
            ->whereKeyNot($this->getKey())
            ->when($this->category_id, fn ($q) => $q->where('category_id', $this->category_id))
            ->latest('published_at')
            ->limit($limit)
            ->get();

        if ($related->count() < $limit) {
            $related = $related->merge(
                static::open()->with('company')
                    ->whereKeyNot($this->getKey())
                    ->whereNotIn('id', $related->modelKeys())
                    ->latest('published_at')
                    ->limit($limit - $related->count())
                    ->get()
            );
        }

        return $related;
    }

    /**
     * Dados estruturados da página (JobPosting só enquanto a vaga está aberta).
     */
    public function jsonLd(): array
    {
        $graph = [];
        $company = $this->company;

        $graph[] = [
            '@type' => 'Article',
            '@id' => $this->url().'#article',
            'headline' => Str::limit($this->title, 110, ''),
            'description' => $this->seoDescription(),
            'datePublished' => optional($this->published_at)->toIso8601String(),
            'dateModified' => $this->updated_at->toIso8601String(),
            'mainEntityOfPage' => $this->url(),
            'author' => ['@type' => 'Organization', 'name' => config('portal.name'), 'url' => url('/sobre')],
            'publisher' => ['@id' => url('/').'#organization'],
            'image' => $this->image_url ?: asset('img/og-default.png'),
            'inLanguage' => 'pt-BR',
        ];

        if ($this->isOpen()) {
            $job = [
                '@type' => 'JobPosting',
                'title' => $this->job_title,
                'description' => $this->content,
                'datePosted' => optional($this->date_posted ?: $this->published_at)->toDateString(),
                'employmentType' => $this->employment_type,
                'jobLocationType' => 'TELECOMMUTE',
                'applicantLocationRequirements' => [
                    '@type' => 'Country',
                    'name' => $this->applicant_country === 'BR' ? 'Brasil' : $this->applicant_country,
                ],
                'directApply' => false,
                'url' => $this->url(),
                'identifier' => [
                    '@type' => 'PropertyValue',
                    'name' => config('portal.name'),
                    'value' => 'OIQ-'.$this->id,
                ],
            ];

            if ($this->valid_through) {
                $job['validThrough'] = $this->valid_through->copy()->endOfDay()->toIso8601String();
            }

            if ($company) {
                $job['hiringOrganization'] = array_filter([
                    '@type' => 'Organization',
                    'name' => $company->name,
                    'sameAs' => $company->website,
                    'logo' => $company->logo_url,
                ]);
            }

            if ($this->salary_min || $this->salary_max) {
                $job['baseSalary'] = [
                    '@type' => 'MonetaryAmount',
                    'currency' => $this->salary_currency,
                    'value' => array_filter([
                        '@type' => 'QuantitativeValue',
                        'minValue' => $this->salary_min ? (float) $this->salary_min : null,
                        'maxValue' => $this->salary_max ? (float) $this->salary_max : null,
                        'unitText' => $this->salary_unit,
                    ]),
                ];
            }

            $graph[] = $job;
        }

        $crumbs = [['Início', url('/')]];
        if ($this->category) {
            $crumbs[] = [$this->category->name, $this->category->url()];
        }
        $crumbs[] = [$this->job_title, $this->url()];

        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $c[0],
                'item' => $c[1],
            ])->all(),
        ];

        if (! empty($this->faq)) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => collect($this->faq)->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['question'] ?? '',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer'] ?? ''],
                ])->all(),
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }
}
