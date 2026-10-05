<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Company;
use App\Models\JobPost;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Importa vagas de um arquivo JSON (lista de objetos). Atualiza pelo slug,
 * então rodar o mesmo arquivo de novo não duplica nada.
 *
 * Campos: title, slug?, excerpt, content (HTML), category (slug), company {name, website,
 * logo_url, linkedin_url, description}, job_title, employment_type, seniority, location,
 * salary_min, salary_max, salary_unit, salary_text, requirements[], benefits[],
 * faq[{question, answer}], apply_url, apply_source, source_url, date_posted,
 * valid_through, meta_title, meta_description, is_featured, status, published_at
 */
class ImportJobPosts extends Command
{
    protected $signature = 'vagas:importar {arquivo : Caminho do arquivo JSON} {--rascunho : Importa tudo como rascunho}';

    protected $description = 'Importa ou atualiza vagas a partir de um arquivo JSON';

    public function handle(): int
    {
        $path = $this->argument('arquivo');
        if (! is_file($path)) {
            $this->error("Arquivo não encontrado: $path");

            return self::FAILURE;
        }

        $items = json_decode(file_get_contents($path), true);
        if (! is_array($items)) {
            $this->error('JSON inválido: '.json_last_error_msg());

            return self::FAILURE;
        }

        $created = $updated = 0;

        foreach ($items as $i => $item) {
            $validator = Validator::make($item, [
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'job_title' => 'required|string|max:255',
                'apply_url' => 'required|url|max:500',
                'category' => 'nullable|string|exists:categories,slug',
                'employment_type' => 'nullable|in:'.implode(',', array_keys(JobPost::EMPLOYMENT_TYPES)),
                'salary_unit' => 'nullable|in:'.implode(',', array_keys(JobPost::SALARY_UNITS)),
                'faq' => 'nullable|array',
                'faq.*.question' => 'required_with:faq|string',
                'faq.*.answer' => 'required_with:faq|string',
            ]);

            if ($validator->fails()) {
                $this->warn('Item '.($i + 1).' ignorado ('.($item['title'] ?? 'sem título').'): '.implode(' ', $validator->errors()->all()));

                continue;
            }

            $company = null;
            if (! empty($item['company']['name'])) {
                $c = $item['company'];
                $company = Company::firstOrNew(['slug' => Str::slug($c['name'])]);
                $company->fill(array_filter([
                    'name' => $c['name'],
                    'website' => $c['website'] ?? null,
                    'logo_url' => $c['logo_url'] ?? null,
                    'linkedin_url' => $c['linkedin_url'] ?? null,
                    'description' => $c['description'] ?? null,
                ], fn ($v) => $v !== null))->save();
            }

            $slug = Str::slug($item['slug'] ?? $item['title']);
            $post = JobPost::firstOrNew(['slug' => $slug]);
            $isNew = ! $post->exists;
            $status = $this->option('rascunho') ? 'draft' : ($item['status'] ?? 'published');

            $post->fill([
                'title' => $item['title'],
                'excerpt' => $item['excerpt'] ?? null,
                'content' => $item['content'],
                'category_id' => isset($item['category']) ? Category::where('slug', $item['category'])->value('id') : null,
                'company_id' => $company?->id,
                'job_title' => $item['job_title'],
                'employment_type' => $item['employment_type'] ?? 'FULL_TIME',
                'seniority' => $item['seniority'] ?? null,
                'location' => $item['location'] ?? 'Brasil',
                'salary_min' => $item['salary_min'] ?? null,
                'salary_max' => $item['salary_max'] ?? null,
                'salary_unit' => $item['salary_unit'] ?? 'MONTH',
                'salary_text' => $item['salary_text'] ?? null,
                'requirements' => $item['requirements'] ?? null,
                'benefits' => $item['benefits'] ?? null,
                'faq' => $item['faq'] ?? null,
                'apply_url' => $item['apply_url'],
                'apply_source' => $item['apply_source'] ?? null,
                'source_url' => $item['source_url'] ?? null,
                'image_url' => $item['image_url'] ?? null,
                'meta_title' => $item['meta_title'] ?? null,
                'meta_description' => $item['meta_description'] ?? null,
                'is_featured' => (bool) ($item['is_featured'] ?? false),
                'status' => $status,
                'date_posted' => $item['date_posted'] ?? null,
                'valid_through' => $item['valid_through'] ?? null,
            ]);

            if ($status === 'published' && ! $post->published_at) {
                $post->published_at = $item['published_at'] ?? now();
            }

            $post->save();
            $isNew ? $created++ : $updated++;
            $this->line(($isNew ? '+ ' : '~ ').$post->url());
        }

        Cache::forget('sitemap.xml');
        $this->info("Concluído: $created criadas, $updated atualizadas.");

        return self::SUCCESS;
    }
}
