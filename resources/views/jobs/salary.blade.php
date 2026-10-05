@extends('layouts.app')

@php
    $crumbs = ['Início' => route('home'), 'Vagas com salário' => route('jobs.salary')];
    if ($range) { $crumbs[$label] = route('jobs.salary', $range); }
@endphp

@section('content')
<div class="wrap">
    @include('partials.breadcrumbs', ['items' => $crumbs])
    <header class="page-header">
        <h1>{{ $title }}</h1>
        @if ($jobs->onFirstPage())
            <p class="lead">Nesta página estão só as vagas em que a empresa informou o salário no próprio anúncio. Não fazemos estimativas: o valor que aparece é o divulgado oficialmente.</p>
        @endif
    </header>

    <nav class="filter-chips" aria-label="Faixas de salário">
        <span class="filter-label">Faixa:</span>
        <a href="{{ route('jobs.salary') }}" @class(['chip', 'is-active' => ! $range])>Todas</a>
        @foreach (\App\Models\JobPost::SALARY_RANGES as $key => $r)
            <a href="{{ route('jobs.salary', $key) }}" @class(['chip', 'is-active' => $range === $key])>{{ $r['label'] }}</a>
        @endforeach
    </nav>

    <x-ad position="top" />

    @if ($jobs->isEmpty())
        <p class="empty">Ainda não há vagas com salário divulgado nesta faixa. Veja <a href="{{ route('jobs.index') }}">todas as vagas home office</a>.</p>
    @else
        <div class="job-list">
            @foreach ($jobs as $job)
                @include('partials.job-card')
            @endforeach
        </div>
        {{ $jobs->links() }}
    @endif

    @if ($jobs->onFirstPage())
        <section class="section prose page-narrow-inline">
            <h2>Por que tão poucas vagas divulgam salário?</h2>
            <p>No Brasil, a maioria das empresas não publica a remuneração no anúncio e só informa o valor nas etapas finais do processo seletivo. Por isso, vagas com salário aberto são uma minoria.</p>
            <p>Quando a vaga não informa o salário, vale pesquisar a média do cargo em sites de avaliação de empresas e perguntar sobre a faixa salarial na entrevista com o RH.</p>
        </section>
    @endif
</div>
@endsection
