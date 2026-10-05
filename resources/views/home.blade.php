@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="wrap">
        <p class="eyebrow">{{ $openCount }} {{ $openCount === 1 ? 'vaga aberta' : 'vagas abertas' }} agora</p>
        <h1>Vagas home office verificadas, com link direto para a candidatura oficial</h1>
        <p class="lead">Cada vaga é conferida na página da própria empresa antes de ser publicada. Você lê os requisitos, o salário e o passo a passo aqui e se candidata no site oficial.</p>
        <form class="hero-search" action="{{ route('search') }}" method="get" role="search">
            <label class="sr-only" for="q">Cargo, área ou empresa</label>
            <input id="q" type="search" name="q" placeholder="Ex.: atendimento, desenvolvedor, Nubank">
            <button type="submit">Buscar vagas</button>
        </form>
    </div>
</section>

<div class="wrap">
    <x-ad position="top" />

    @if ($featured->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2>Vagas em destaque</h2>
            </div>
            <div class="job-list">
                @foreach ($featured as $job)
                    @include('partials.job-card')
                @endforeach
            </div>
        </section>
    @endif

    <section class="section">
        <div class="section-head">
            <h2>Últimas vagas home office</h2>
            <a href="{{ route('jobs.index') }}" class="see-all">Ver todas</a>
        </div>
        @if ($latest->isEmpty() && $featured->isEmpty())
            <p class="empty">As primeiras vagas estão sendo verificadas e publicadas. Volte em breve.</p>
        @else
            <div class="job-list">
                @foreach ($latest as $job)
                    @include('partials.job-card')
                @endforeach
            </div>
        @endif
    </section>

    @if ($withSalary->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2>Vagas com salário divulgado</h2>
                <a href="{{ route('jobs.salary') }}" class="see-all">Ver todas</a>
            </div>
            <div class="job-list">
                @foreach ($withSalary as $job)
                    @include('partials.job-card')
                @endforeach
            </div>
            <p class="filter-chips">
                <span class="filter-label">Por faixa:</span>
                @foreach (\App\Models\JobPost::SALARY_RANGES as $key => $r)
                    <a class="chip" href="{{ route('jobs.salary', $key) }}">{{ $r['label'] }}</a>
                @endforeach
            </p>
        </section>
    @endif

    <section class="section">
        <div class="section-head">
            <h2>Vagas por área</h2>
        </div>
        <div class="category-grid">
            @foreach ($categories as $category)
                <a class="category-card" href="{{ $category->url() }}">
                    <strong>{{ $category->name }}</strong>
                    <span>{{ $category->job_posts_count }} {{ $category->job_posts_count === 1 ? 'vaga aberta' : 'vagas abertas' }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="section trust">
        <h2>Como o OportunIQ funciona</h2>
        <div class="trust-grid">
            <div>
                <h3>1. Encontramos a vaga</h3>
                <p>Acompanhamos diariamente empresas, plataformas de recrutamento e portais de emprego em busca de vagas 100% remotas para quem mora no Brasil.</p>
            </div>
            <div>
                <h3>2. Conferimos na fonte</h3>
                <p>Só publicamos depois de localizar a vaga na página oficial da empresa ou da plataforma de recrutamento que ela usa, como Gupy ou LinkedIn.</p>
            </div>
            <div>
                <h3>3. Você se candidata direto</h3>
                <p>Todo artigo traz o link para a candidatura oficial. Não intermediamos processos e nunca cobramos nada de candidatos.</p>
            </div>
        </div>
        <p><a href="{{ url('/como-verificamos') }}">Leia nosso processo de verificação completo</a></p>
    </section>

    <section class="section faq">
        <h2>Perguntas frequentes</h2>
        <details>
            <summary>As vagas do OportunIQ são reais?</summary>
            <p>Sim. Cada vaga é conferida na página oficial da empresa antes de ser publicada, e o artigo leva você direto a essa página. Quando uma vaga encerra, marcamos o artigo como encerrado.</p>
        </details>
        <details>
            <summary>Preciso pagar para me candidatar?</summary>
            <p>Não. O OportunIQ é gratuito e nenhuma empresa séria cobra para você participar de um processo seletivo. Desconfie de qualquer pedido de pagamento, taxa de cadastro ou compra de kit.</p>
        </details>
        <details>
            <summary>O OportunIQ faz a seleção dos candidatos?</summary>
            <p>Não. Somos um portal de informação: a candidatura, as entrevistas e a contratação acontecem diretamente com a empresa, pelo canal oficial dela.</p>
        </details>
    </section>

    <x-ad position="bottom" />
</div>
@endsection
