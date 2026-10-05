@extends('layouts.app')

@section('content')
<div class="wrap">
    @include('partials.breadcrumbs', ['items' => ['Início' => route('home'), $company->name => $company->url()]])
    <header class="page-header company-header">
        <div class="job-card-logo big" aria-hidden="true">
            @if ($company->logo_url)
                <img src="{{ $company->logo_url }}" alt="" width="72" height="72">
            @else
                <span>{{ $company->initials() }}</span>
            @endif
        </div>
        <div>
            <h1>Vagas home office na {{ $company->name }}</h1>
            @if ($company->description)
                <p class="lead">{{ $company->description }}</p>
            @endif
            @if ($company->website)
                <p><a href="{{ $company->website }}" target="_blank" rel="noopener nofollow">Site oficial da {{ $company->name }}</a></p>
            @endif
        </div>
    </header>

    <div class="job-list">
        @foreach ($jobs as $job)
            @include('partials.job-card')
        @endforeach
    </div>
    {{ $jobs->links() }}
</div>
@endsection
