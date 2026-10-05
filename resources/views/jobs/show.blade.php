@extends('layouts.app')

@php
    $open = $job->isOpen();
    $sections = explode('<!--ad-->', $content['html']);
    $crumbs = ['Início' => route('home')];
    if ($job->category) { $crumbs[$job->category->name] = $job->category->url(); }
    $crumbs[$job->job_title] = $job->url();
@endphp

@section('content')
<div class="wrap article-layout">
    <article class="article">
        @include('partials.breadcrumbs', ['items' => $crumbs])

        <header class="article-header">
            @if (! $open)
                <div class="notice notice-closed" role="status">
                    <strong>Esta vaga foi encerrada.</strong> As inscrições não estão mais abertas no site oficial. Veja abaixo vagas semelhantes que continuam abertas.
                </div>
            @endif
            <h1>{{ $job->title }}</h1>
            @if ($job->excerpt)
                <p class="lead">{{ $job->excerpt }}</p>
            @endif
            <p class="byline">
                Por <a href="{{ url('/sobre') }}">Redação {{ config('portal.name') }}</a>
                · Publicado em <time datetime="{{ $job->published_at->toDateString() }}">{{ $job->published_at->format('d/m/Y') }}</time>
                @if ($job->updated_at->gt($job->published_at->copy()->addDay()))
                    · Atualizado em <time datetime="{{ $job->updated_at->toDateString() }}">{{ $job->updated_at->format('d/m/Y') }}</time>
                @endif
            </p>
        </header>

        <aside class="job-summary" aria-label="Resumo da vaga">
            <dl>
                <div><dt>Cargo</dt><dd>{{ $job->job_title }}</dd></div>
                @if ($job->company)
                    <div><dt>Empresa</dt><dd><a href="{{ $job->company->url() }}">{{ $job->company->name }}</a></dd></div>
                @endif
                <div><dt>Modelo</dt><dd>100% remoto · {{ $job->location }}</dd></div>
                <div><dt>Contratação</dt><dd>{{ $job->employmentLabel() }}</dd></div>
                @if ($job->seniority)
                    <div><dt>Nível</dt><dd>{{ $job->seniority }}</dd></div>
                @endif
                <div><dt>Salário</dt><dd>{{ $job->salaryLabel() ?? 'Não divulgado pela empresa' }}</dd></div>
                @if ($job->valid_through)
                    <div><dt>Inscrições até</dt><dd>{{ $job->valid_through->format('d/m/Y') }}</dd></div>
                @endif
            </dl>
            @if ($open)
                <a class="btn btn-apply" href="{{ $job->apply_url }}" target="_blank" rel="noopener nofollow">
                    Candidatar-se no site oficial{{ $job->apply_source ? ' ('.$job->apply_source.')' : '' }}
                </a>
                <p class="apply-note">Você será levado à página oficial da vaga. A candidatura é gratuita.</p>
            @endif
        </aside>

        @if (count($content['toc']) >= 3)
            <nav class="toc" aria-label="Neste artigo">
                <p class="toc-title">Neste artigo</p>
                <ol>
                    @foreach ($content['toc'] as $item)
                        <li><a href="#{{ $item['id'] }}">{{ $item['text'] }}</a></li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <div class="prose">
            @foreach ($sections as $section)
                {!! $section !!}
                @if (! $loop->last)
                    <x-ad position="in_article" />
                @endif
            @endforeach

            @if (! empty($job->requirements) && ! str_contains($content['html'], 'id="requisitos'))
                <h2 id="requisitos">Requisitos da vaga</h2>
                <ul>
                    @foreach ($job->requirements as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @endif

            @if (! empty($job->benefits) && ! str_contains($content['html'], 'id="beneficios'))
                <h2 id="beneficios">Benefícios oferecidos</h2>
                <ul>
                    @foreach ($job->benefits as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @endif

            @if (! empty($job->faq))
                <h2 id="perguntas-frequentes">Perguntas frequentes</h2>
                <div class="faq">
                    @foreach ($job->faq as $item)
                        <details>
                            <summary>{{ $item['question'] ?? '' }}</summary>
                            <p>{{ $item['answer'] ?? '' }}</p>
                        </details>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($open)
            <div class="apply-box">
                <p><strong>Gostou da vaga?</strong> A candidatura é feita diretamente na página oficial{{ $job->company ? ' da '.$job->company->name : '' }}.</p>
                <a class="btn btn-apply" href="{{ $job->apply_url }}" target="_blank" rel="noopener nofollow">Ir para a candidatura oficial</a>
            </div>
        @endif

        <div class="notice notice-safety">
            <strong>Atenção a golpes:</strong> nenhuma empresa séria cobra taxa, curso obrigatório ou compra de equipamento para contratar. Se alguém pedir pagamento em nome desta vaga, não pague e <a href="{{ url('/contato') }}">avise a gente</a>.
        </div>

        <x-ad position="bottom" />
    </article>

    <aside class="sidebar">
        <x-ad position="sidebar" />
        @if ($related->isNotEmpty())
            <section class="related">
                <h2>{{ $open ? 'Vagas parecidas' : 'Vagas abertas parecidas' }}</h2>
                <div class="job-list compact">
                    @foreach ($related as $job)
                        @include('partials.job-card')
                    @endforeach
                </div>
            </section>
        @endif
    </aside>
</div>
@endsection
