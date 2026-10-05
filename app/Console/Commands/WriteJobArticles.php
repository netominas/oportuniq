<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Company;
use App\Models\JobLead;
use App\Models\JobPost;
use App\Services\ArticleWriter;
use App\Services\GupyJobPage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Pega vagas da fila (job_leads), escreve o artigo com a Claude API e publica.
 */
class WriteJobArticles extends Command
{
    protected $signature = 'vagas:escrever
        {--limite=1 : Quantos artigos escrever nesta execução}
        {--lead= : ID de uma vaga específica da fila}
        {--rascunho : Salva como rascunho em vez de publicar}';

    protected $description = 'Escreve e publica artigos a partir da fila de vagas coletadas';

    // Vagas cujo texto cita salário/remuneração/bolsa seguido de um valor em reais
    private const SALARY_REGEX = '(?i)(sal[aá]rio|remunera|bolsa)[^.]{0,80}R[$]';

    public function handle(ArticleWriter $writer, GupyJobPage $gupy): int
    {
        $leads = $this->pickLeads();
        if ($leads->isEmpty()) {
            $this->info('Nenhuma vaga na fila.');

            return self::SUCCESS;
        }

        foreach ($leads as $lead) {
            $this->line("→ #{$lead->id} {$lead->title} ({$lead->company})");

            $page = $gupy->fetch($lead->apply_url);
            if (! $page['online']) {
                $lead->update(['status' => 'skipped', 'note' => 'link oficial indisponível']);
                $this->warn('  link oficial fora do ar, pulando');

                continue;
            }

            try {
                ['data' => $data, 'usage' => $usage] = $writer->write($lead, $page['steps']);
            } catch (\Throwable $e) {
                $lead->update(['status' => 'failed', 'note' => Str::limit($e->getMessage(), 250)]);
                Log::warning('vagas:escrever falhou', ['lead' => $lead->id, 'erro' => $e->getMessage()]);
                $this->error('  falhou: '.$e->getMessage());

                continue;
            }

            if (! ($data['publishable'] ?? false)) {
                $lead->update(['status' => 'skipped', 'note' => Str::limit('IA: '.($data['reject_reason'] ?? 'não publicável'), 250)]);
                $this->warn('  descartada: '.($data['reject_reason'] ?? ''));

                continue;
            }

            $post = $this->publish($lead, $data);
            $lead->update(['status' => 'written', 'job_post_id' => $post->id, 'note' => null]);

            $this->info('  '.($post->status === 'published' ? 'publicada' : 'rascunho').": {$post->url()}");
            $this->line(sprintf('  tokens: %d entrada (%d do cache) / %d saída',
                $usage['input'] + $usage['cache_read'] + $usage['cache_write'], $usage['cache_read'], $usage['output']));
        }

        return self::SUCCESS;
    }

    private function pickLeads()
    {
        if ($id = $this->option('lead')) {
            return JobLead::whereKey($id)->get();
        }

        // Vagas com salário divulgado primeiro, depois as mais recentes; uma por empresa por execução
        return JobLead::where('status', 'new')
            ->where(fn ($q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', today()->addDays(3)))
            ->orderByRaw('(description REGEXP ?) DESC', [self::SALARY_REGEX])
            ->latest('source_published_at')
            ->limit(200)
            ->get()
            ->unique('company')
            ->take((int) $this->option('limite'));
    }

    private function publish(JobLead $lead, array $data): JobPost
    {
        $name = trim($data['company_name'] ?? '') ?: $lead->company;
        $company = Company::firstOrNew(['slug' => Str::slug($name)]);
        $company->name = $name;
        $company->logo_url = $company->logo_url ?: $lead->company_logo;
        $company->save();

        $base = Str::limit(Str::slug($data['title']), 90, '');
        $slug = $base;
        for ($i = 2; JobPost::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        $draft = (bool) $this->option('rascunho');

        return JobPost::create([
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'],
            'content' => $data['content_html'],
            'category_id' => Category::where('slug', $data['category'])->value('id'),
            'company_id' => $company->id,
            'job_title' => $data['job_title'],
            'employment_type' => $lead->employmentType(),
            'seniority' => $data['seniority'],
            'location' => 'Brasil',
            'salary_min' => $data['salary_min'],
            'salary_max' => $data['salary_max'],
            'salary_unit' => 'MONTH',
            'requirements' => $data['requirements'] ?: null,
            'benefits' => $data['benefits'] ?: null,
            'faq' => $data['faq'] ?: null,
            'apply_url' => $lead->apply_url,
            'apply_source' => 'Gupy',
            'source_url' => $lead->apply_url,
            'meta_title' => $data['meta_title'],
            'meta_description' => $data['meta_description'],
            'status' => $draft ? 'draft' : 'published',
            'date_posted' => optional($lead->source_published_at)->toDateString(),
            'valid_through' => $lead->deadline,
            'published_at' => $draft ? null : now(),
        ]);
    }
}
