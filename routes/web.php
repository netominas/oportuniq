<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobPostController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TaxonomyController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/vagas', [JobPostController::class, 'index'])->name('jobs.index');
Route::get('/vagas/com-salario/{range?}', [JobPostController::class, 'withSalary'])->name('jobs.salary');
Route::get('/vagas/{jobPost}',[JobPostController::class, 'show'])->name('jobs.show');
Route::get('/categoria/{category}', [TaxonomyController::class, 'category'])->name('categories.show');
Route::get('/empresa/{company}', [TaxonomyController::class, 'company'])->name('companies.show');
Route::get('/busca', SearchController::class)->name('search');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/feed', [SeoController::class, 'feed'])->name('feed');
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/ads.txt', [SeoController::class, 'adsTxt']);

Route::get('/{page}', [PageController::class, 'show'])
    ->whereIn('page', PageController::slugs())
    ->name('page');
