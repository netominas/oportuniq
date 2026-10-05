@extends('layouts.app')

@section('content')
<div class="wrap">
    @include('partials.breadcrumbs', ['items' => ['Início' => route('home'), 'Vagas' => route('jobs.index')]])
    <header class="page-header">
        <h1>Vagas home office</h1>
        <p class="lead">Todas as vagas remotas que verificamos, das mais recentes para as mais antigas. Vagas encerradas ficam no fim da lista.</p>
    </header>

    @include('partials.salary-filter')

    <x-ad position="top" />

    @if ($jobs->isEmpty())
        <p class="empty">Nenhuma vaga publicada ainda.</p>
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
