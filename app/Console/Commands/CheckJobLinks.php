<?php

namespace App\Console\Commands;

use App\Models\JobPost;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Confere os links oficiais das vagas abertas e marca como encerradas as que
 * retornam 404/410. Erros temporários (timeout, 5xx, 403 de proteção anti-bot) não encerram.
 */
class CheckJobLinks extends Command
{
    protected $signature = 'vagas:verificar-links {--limite=100 : Máximo de vagas por execução}';

    protected $description = 'Encerra vagas cujo link oficial deixou de existir';

    public function handle(): int
    {
        $jobs = JobPost::open()
            ->orderByRaw('link_checked_at IS NOT NULL, link_checked_at')
            ->limit((int) $this->option('limite'))
            ->get();

        $closed = 0;

        foreach ($jobs as $job) {
            try {
                $status = Http::withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; OportunIQ link checker; +https://oportuniq.com/como-verificamos)'])
                    ->timeout(15)
                    ->withOptions(['allow_redirects' => ['max' => 5]])
                    ->get($job->apply_url)
                    ->status();
            } catch (\Throwable $e) {
                $status = 0;
            }

            if (in_array($status, [404, 410], true)) {
                $job->closed_at = now();
                $closed++;
                $this->warn("Encerrada ($status): {$job->url()}");
            }

            $job->link_checked_at = now();
            $job->saveQuietly();
        }

        if ($closed) {
            Cache::forget('sitemap.xml');
        }

        $this->info("{$jobs->count()} links verificados, $closed vagas encerradas.");

        return self::SUCCESS;
    }
}
