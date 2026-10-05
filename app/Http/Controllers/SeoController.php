<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\JobPost;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap()
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $urls = [['loc' => url('/'), 'lastmod' => JobPost::published()->max('updated_at')]];
            $urls[] = ['loc' => route('jobs.index'), 'lastmod' => null];

            if (JobPost::published()->withSalary()->count() >= 3) {
                $urls[] = ['loc' => route('jobs.salary'), 'lastmod' => null];
            }
            foreach (array_keys(JobPost::SALARY_RANGES) as $range) {
                if (JobPost::published()->withSalary($range)->count() >= 3) {
                    $urls[] = ['loc' => route('jobs.salary', $range), 'lastmod' => null];
                }
            }

            foreach (Category::all() as $category) {
                $urls[] = ['loc' => $category->url(), 'lastmod' => $category->updated_at];
            }

            Company::has('jobPosts', '>=', 2)->get()
                ->each(function ($company) use (&$urls) {
                    $urls[] = ['loc' => $company->url(), 'lastmod' => $company->updated_at];
                });

            JobPost::published()->latest('published_at')->get(['slug', 'updated_at'])
                ->each(function ($job) use (&$urls) {
                    $urls[] = ['loc' => route('jobs.show', $job->slug), 'lastmod' => $job->updated_at];
                });

            foreach (PageController::slugs() as $page) {
                $urls[] = ['loc' => url('/'.$page), 'lastmod' => null];
            }

            return view('seo.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function feed()
    {
        $jobs = JobPost::published()->with('company')->latest('published_at')->limit(30)->get();

        return response(view('seo.feed', ['jobs' => $jobs])->render(), 200, [
            'Content-Type' => 'application/rss+xml; charset=UTF-8',
        ]);
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /busca',
            'Disallow: /livewire',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }

    public function adsTxt()
    {
        $client = config('portal.adsense.client');
        $body = $client
            ? 'google.com, '.str_replace('ca-', '', $client).", DIRECT, f08c47fec0942fa0\n"
            : "# ads.txt — será preenchido após a aprovação do AdSense\n";

        return response($body, 200, ['Content-Type' => 'text/plain']);
    }
}
