@extends('layouts.app', ['seo' => ['title' => 'Página não encontrada', 'robots' => 'noindex, follow']])

@section('content')
<div class="wrap page-narrow">
    <h1>Página não encontrada</h1>
    <p class="lead">O endereço pode ter mudado ou a página foi removida.</p>
    <p><a class="btn" href="{{ route('jobs.index') }}">Ver vagas home office abertas</a></p>
</div>
@endsection
