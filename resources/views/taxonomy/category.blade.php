@extends('layouts.app')

@section('content')
<div class="wrap">
    @include('partials.breadcrumbs', ['items' => ['Início' => route('home'), $category->name => $category->url()]])
    <header class="page-header">
        <h1>{{ $category->headline ?: 'Vagas home office de '.$category->name }}</h1>
        @if ($category->description && $jobs->onFirstPage())
            <div class="category-intro">{!! $category->description !!}</div>
        @endif
    </header>

    <x-ad position="top" />

    @if ($jobs->isEmpty())
        <p class="empty">Ainda não há vagas publicadas nesta área. Veja <a href="{{ route('jobs.index') }}">todas as vagas home office</a>.</p>
    @else
        <div class="job-list">
            @foreach ($jobs as $job)
                @include('partials.job-card')
            @endforeach
        </div>
        {{ $jobs->links() }}
    @endif
</div>
@endsection
