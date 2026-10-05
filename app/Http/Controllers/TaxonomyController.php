<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\JobPost;
use Illuminate\Http\Request;

class TaxonomyController extends Controller
{
    public function category(Request $request, Category $category)
    {
        $filter = $request->query('salario');

        $jobs = JobPost::published()->with(['company', 'category'])
            ->where('category_id', $category->id)
            ->salaryFilter($filter)
            ->orderByRaw('closed_at IS NULL DESC')
            ->latest('published_at')
            ->paginate(18, pageName: 'pagina')
            ->withQueryString();

        $page = $jobs->currentPage();

        return view('taxonomy.category', [
            'category' => $category,
            'jobs' => $jobs,
            'filterBase' => $category->url(),
            'seo' => [
                'title' => $category->seoTitle().($page > 1 ? " — Página $page" : ''),
                'description' => $category->seoDescription(),
                'canonical' => $page > 1 && ! $filter ? $jobs->url($page) : $category->url(),
                'robots' => $filter ? 'noindex, follow' : null,
                'schema' => $this->breadcrumbs([['Início', url('/')], [$category->name, $category->url()]]),
            ],
        ]);
    }

    public function company(Company $company)
    {
        $jobs = JobPost::published()->with(['company', 'category'])
            ->where('company_id', $company->id)
            ->orderByRaw('closed_at IS NULL DESC')
            ->latest('published_at')
            ->paginate(18, pageName: 'pagina');

        return view('taxonomy.company', [
            'company' => $company,
            'jobs' => $jobs,
            'seo' => [
                'title' => "Vagas Home Office na {$company->name}",
                'description' => "Vagas home office abertas na {$company->name}: requisitos, salário e link direto para a candidatura no site oficial.",
                'canonical' => $company->url(),
                // Página de empresa com uma vaga só vira conteúdo raso: não indexa até ter 2+
                'robots' => $jobs->total() < 2 ? 'noindex, follow' : null,
                'schema' => $this->breadcrumbs([['Início', url('/')], ['Empresas', route('jobs.index')], [$company->name, $company->url()]]),
            ],
        ]);
    }

    private function breadcrumbs(array $crumbs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1],
            ])->all(),
        ];
    }
}
