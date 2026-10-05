<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;

class JobPostController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('salario');

        $jobs = JobPost::published()->with(['company', 'category'])
            ->salaryFilter($filter)
            ->orderByRaw('closed_at IS NULL DESC')
            ->latest('published_at')
            ->paginate(18, pageName: 'pagina')
            ->withQueryString();

        $page = $jobs->currentPage();

        return view('jobs.index', [
            'jobs' => $jobs,
            'filterBase' => route('jobs.index'),
            'seo' => [
                'title' => 'Todas as Vagas Home Office'.($page > 1 ? " — Página $page" : ''),
                'description' => 'Lista atualizada de vagas home office verificadas, com salário, requisitos e link para a candidatura oficial de cada empresa.',
                'canonical' => $page > 1 && ! $filter ? $jobs->url($page) : route('jobs.index'),
                // Combinações de filtro não são indexadas; as faixas têm páginas próprias
                'robots' => $filter ? 'noindex, follow' : null,
            ],
        ]);
    }

    public function withSalary(?string $range = null)
    {
        abort_if($range !== null && ! isset(JobPost::SALARY_RANGES[$range]), 404);

        $jobs = JobPost::published()->with(['company', 'category'])
            ->withSalary($range)
            ->orderByRaw('closed_at IS NULL DESC')
            ->latest('published_at')
            ->paginate(18, pageName: 'pagina');

        $label = $range ? JobPost::SALARY_RANGES[$range]['label'] : null;
        $page = $jobs->currentPage();
        $url = route('jobs.salary', $range);

        $phrase = $range ? JobPost::SALARY_RANGES[$range]['phrase'] : null;
        $title = $phrase ? "Vagas Home Office com Salário $phrase" : 'Vagas Home Office com Salário Divulgado';

        return view('jobs.salary', [
            'jobs' => $jobs,
            'range' => $range,
            'label' => $label,
            'title' => $title,
            'seo' => [
                'title' => $title.($page > 1 ? " — Página $page" : ''),
                'description' => $phrase
                    ? "Vagas home office com salário $phrase informado pela empresa no anúncio, verificadas e com link para a candidatura oficial."
                    : 'Vagas home office em que a empresa informou o salário no anúncio, organizadas por faixa e com link para a candidatura oficial.',
                'canonical' => $page > 1 ? $jobs->url($page) : $url,
                // Página com poucas vagas é conteúdo raso: só indexa a partir de 3
                'robots' => $jobs->total() < 3 ? 'noindex, follow' : null,
            ],
        ]);
    }

    public function show(JobPost $jobPost)
    {
        $isPublic = $jobPost->status === 'published' && $jobPost->published_at && $jobPost->published_at->isPast();

        // Rascunhos só aparecem para quem está logado no painel (pré-visualização)
        abort_unless($isPublic || auth()->check(), 404);

        $jobPost->load(['company', 'category']);
        $jobPost->published_at ??= now();
        $content = $jobPost->renderContent();

        return view('jobs.show', [
            'job' => $jobPost,
            'content' => $content,
            'related' => $jobPost->related(4),
            'seo' => [
                'title' => $jobPost->seoTitle(),
                'description' => $jobPost->seoDescription(),
                'canonical' => $jobPost->url(),
                'og_type' => 'article',
                'image' => $jobPost->image_url,
                'published' => $jobPost->published_at,
                'modified' => $jobPost->updated_at,
                'schema' => $jobPost->jsonLd(),
                'robots' => $isPublic ? null : 'noindex, nofollow',
            ],
        ]);
    }
}
