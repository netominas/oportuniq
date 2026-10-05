@extends('layouts.app')

@section('content')
<div class="wrap">
    <header class="page-header">
        <h1>{{ $q !== '' ? 'Resultados para "'.$q.'"' : 'Buscar vagas home office' }}</h1>
        <form class="hero-search" action="{{ route('search') }}" method="get" role="search">
            <label class="sr-only" for="sq">Cargo, área ou empresa</label>
            <input id="sq" type="search" name="q" value="{{ $q }}" placeholder="Ex.: atendimento, desenvolvedor, Nubank">
            <button type="submit">Buscar</button>
        </form>
    </header>

    @if ($jobs->isEmpty())
        <p class="empty">Nenhuma vaga encontrada. Tente outro termo ou veja <a href="{{ route('jobs.index') }}">todas as vagas</a>.</p>
    @else
        <p class="result-count">{{ $jobs->total() }} {{ $jobs->total() === 1 ? 'vaga encontrada' : 'vagas encontradas' }}</p>
        <div class="job-list">
            @foreach ($jobs as $job)
                @include('partials.job-card')
            @endforeach
        </div>
        {{ $jobs->links() }}
    @endif
</div>
@endsection
