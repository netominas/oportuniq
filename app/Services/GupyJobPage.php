<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Lê a página oficial da vaga na Gupy (dados embutidos do Next.js) para
 * confirmar que ela está no ar e obter as etapas do processo seletivo.
 */
class GupyJobPage
{
    /**
     * @return array{online: bool, steps: string[]}
     */
    public function fetch(string $url): array
    {
        try {
            $response = Http::timeout(20)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; OportunIQ/1.0; +https://oportuniq.com/como-verificamos)'])
                ->get($url);
        } catch (\Throwable) {
            return ['online' => true, 'steps' => []]; // Falha de rede não prova que a vaga encerrou
        }

        if (in_array($response->status(), [404, 410], true)) {
            return ['online' => false, 'steps' => []];
        }

        if (! preg_match('#<script id="__NEXT_DATA__"[^>]*>(.*?)</script>#s', $response->body(), $m)) {
            return ['online' => true, 'steps' => []];
        }

        $job = json_decode($m[1], true)['props']['pageProps']['job'] ?? null;
        if (! $job) {
            return ['online' => true, 'steps' => []];
        }

        $steps = collect($job['jobSteps'] ?? [])
            ->sortBy('order')
            // Pesquisa de satisfação é etapa interna da Gupy, não do candidato
            ->reject(fn ($s) => str_contains(mb_strtolower($s['name'] ?? ''), 'pesquisa de satisfa'))
            ->map(fn ($s) => trim(preg_replace('/\s+/', ' ', $s['name'] ?? '')))
            ->filter()
            ->values()
            ->all();

        return ['online' => ($job['status'] ?? 'published') === 'published', 'steps' => $steps];
    }
}
