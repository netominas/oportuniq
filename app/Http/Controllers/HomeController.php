<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobPost;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featured = JobPost::open()->with(['company', 'category'])
            ->where('is_featured', true)->latest('published_at')->limit(3)->get();

        $latest = JobPost::open()->with(['company', 'category'])
            ->whereNotIn('id', $featured->modelKeys())
            ->latest('published_at')->limit(12)->get();

        $withSalary = JobPost::open()->withSalary()->with(['company', 'category'])
            ->latest('published_at')->limit(4)->get();

        $categories = Category::withCount(['jobPosts' => fn ($q) => $q->open()])
            ->orderBy('sort')->orderBy('name')->get();

        return view('home', [
            'featured' => $featured,
            'latest' => $latest,
            'withSalary' => $withSalary,
            'categories' => $categories,
            'openCount' => JobPost::open()->count(),
            'seo' => [
                'title' => 'Vagas Home Office Verificadas com Link Oficial | '.config('portal.name'),
                'description' => 'Vagas de emprego home office no Brasil, verificadas uma a uma: requisitos, salário, como se candidatar e link direto para a página oficial da empresa.',
                'canonical' => url('/'),
                'full_title' => true,
                'schema' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    'name' => config('portal.name'),
                    'url' => url('/'),
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => url('/busca').'?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ]);
    }
}
