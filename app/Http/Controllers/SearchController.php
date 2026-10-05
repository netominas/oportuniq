<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $jobs = JobPost::published()->with(['company', 'category'])
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $query->where(fn ($w) => $w->where('title', 'like', $like)
                    ->orWhere('job_title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', $like)));
            })
            ->orderByRaw('closed_at IS NULL DESC')
            ->latest('published_at')
            ->paginate(18, pageName: 'pagina')
            ->withQueryString();

        return view('search', [
            'q' => $q,
            'jobs' => $jobs,
            'seo' => [
                'title' => $q !== '' ? "Busca: {$q}" : 'Buscar vagas home office',
                'description' => 'Busque vagas home office verificadas por cargo, área ou empresa.',
                'canonical' => route('search'),
                'robots' => 'noindex, follow',
            ],
        ]);
    }
}
