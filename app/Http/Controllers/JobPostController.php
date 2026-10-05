<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;

class JobPostController extends Controller
{
    public function index(Request $request)
    {
        $jobs = JobPost::published()->with(['company', 'category'])
            ->orderByRaw('closed_at IS NULL DESC')
            ->latest('published_at')
            ->paginate(18, pageName: 'pagina')
            ->withQueryString();

        $page = $jobs->currentPage();

        return view('jobs.index', [
            'jobs' => $jobs,
            'seo' => [
                'title' => 'Todas as Vagas Home Office'.($page > 1 ? " — Página $page" : ''),
                'description' => 'Lista atualizada de vagas home office verificadas, com salário, requisitos e link para a candidatura oficial de cada empresa.',
                'canonical' => $page > 1 ? $jobs->url($page) : route('jobs.index'),
            ],
        ]);
    }

    public function show(JobPost $jobPost)
    {
        abort_unless(
            $jobPost->status === 'published' && $jobPost->published_at && $jobPost->published_at->isPast(),
            404
        );

        $jobPost->load(['company', 'category']);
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
            ],
        ]);
    }
}
