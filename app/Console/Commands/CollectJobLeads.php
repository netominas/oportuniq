<?php

namespace App\Console\Commands;

use App\Models\JobLead;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

/**
 * Coleta vagas remotas direto da Gupy (a fonte oficial onde as empresas publicam).
 * A API do portal devolve as mais recentes primeiro; paramos ao encontrar uma
 * página inteira de vagas já conhecidas.
 */
class CollectJobLeads extends Command
{
    private const ENDPOINT = 'https://portal.gupy.io/api/job-search/jobs';

    private const PAGE_SIZE = 100;

    protected $signature = 'vagas:coletar {--paginas=5 : Máximo de páginas de 100 vagas}';

    protected $description = 'Coleta vagas remotas novas da Gupy para a fila de redação';

    public function handle(): int
    {
        $new = $skipped = 0;

        for ($page = 0; $page < (int) $this->option('paginas'); $page++) {
            $response = Http::withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; OportunIQ/1.0; +https://oportuniq.com/como-verificamos)'])
                ->timeout(30)
                ->retry(2, 2000, throw: false)
                ->get(self::ENDPOINT, [
                    'jobName' => '',
                    'workplaceType' => 'remote',
                    'limit' => self::PAGE_SIZE,
                    'offset' => $page * self::PAGE_SIZE,
                ]);

            if (! $response->successful()) {
                $this->error("Gupy respondeu {$response->status()} na página ".($page + 1));
                break;
            }

            $jobs = $response->json('data') ?? [];
            if ($jobs === []) {
                break;
            }

            $newOnPage = 0;
            foreach ($jobs as $job) {
                $lead = JobLead::firstOrNew(['source' => 'gupy', 'external_id' => (string) $job['id']]);
                if ($lead->exists) {
                    continue;
                }

                $deadline = ! empty($job['applicationDeadline']) ? Carbon::parse($job['applicationDeadline']) : null;
                $reason = $this->skipReason($job, $deadline);

                $lead->fill([
                    'title' => trim($job['name']),
                    'company' => trim($job['careerPageName'] ?? ''),
                    'company_logo' => $job['careerPageLogo'] ?: null,
                    'type' => $job['type'] ?? null,
                    'description' => $job['description'] ?? '',
                    'apply_url' => $this->cleanUrl($job['jobUrl']),
                    'source_published_at' => ! empty($job['publishedDate']) ? Carbon::parse($job['publishedDate']) : null,
                    'deadline' => $deadline?->toDateString(),
                    'raw' => $job,
                    'status' => $reason ? 'skipped' : 'new',
                    'note' => $reason,
                ])->save();

                $reason ? $skipped++ : $new++;
                $newOnPage++;
            }

            if ($newOnPage === 0) {
                break; // Daqui para trás já foi tudo coletado
            }

            sleep(1);
        }

        $this->info("Coleta concluída: $new vagas novas na fila, $skipped descartadas.");

        return self::SUCCESS;
    }

    private function skipReason(array $job, ?Carbon $deadline): ?string
    {
        if (($job['type'] ?? '') === 'vacancy_type_talent_pool') {
            return 'banco de talentos';
        }
        if (($job['workplaceType'] ?? '') !== 'remote') {
            return 'não é remota';
        }
        if ($deadline && $deadline->isPast()) {
            return 'prazo encerrado';
        }
        if (mb_strlen(strip_tags($job['description'] ?? '')) < 400) {
            return 'descrição curta demais';
        }
        if (empty($job['careerPageName']) || empty($job['jobUrl'])) {
            return 'sem empresa ou link';
        }
        // Só a página de carreira da própria empresa na Gupy; links de agregadores ficam de fora
        if (! str_ends_with((string) parse_url($job['jobUrl'], PHP_URL_HOST), '.gupy.io')) {
            return 'link fora da Gupy';
        }

        return null;
    }

    // Remove o parâmetro de rastreio do portal (?jobBoardSource=gupy_portal)
    private function cleanUrl(string $url): string
    {
        return strtok($url, '?');
    }
}
