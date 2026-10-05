@extends('layouts.app')

@section('content')
<div class="wrap page-narrow prose">
    <h1>Sobre o OportunIQ</h1>
    <p class="lead">O OportunIQ reúne vagas de emprego home office para quem mora no Brasil, sempre com o link para a candidatura no site oficial da empresa.</p>

    <h2>Por que criamos o portal</h2>
    <p>Procurar trabalho remoto virou uma tarefa cansativa. As vagas se espalham por dezenas de plataformas, muitos anúncios estão vencidos e não faltam golpes prometendo renda fácil em troca de uma "taxa de inscrição".</p>
    <p>O OportunIQ existe para encurtar esse caminho. Cada artigo explica a vaga em linguagem clara e leva você direto à fonte.</p>

    <h2>O que você encontra em cada vaga</h2>
    <ul>
        <li>Resumo com cargo, empresa, tipo de contratação e salário, quando divulgado.</li>
        <li>Requisitos e benefícios organizados em listas, sem enrolação.</li>
        <li>Passo a passo de como se candidatar e o que esperar do processo seletivo.</li>
        <li>Link direto para a página oficial de candidatura.</li>
        <li>Aviso quando a vaga é encerrada, com sugestões de vagas parecidas que seguem abertas.</li>
    </ul>

    <h2>O que não fazemos</h2>
    <ul>
        <li>Não somos agência de recrutamento e não participamos da seleção.</li>
        <li>Não recebemos currículos nem dados de candidatos.</li>
        <li>Não cobramos nada, de ninguém, para divulgar ou acessar vagas.</li>
    </ul>

    <h2>Como o portal se mantém</h2>
    <p>O OportunIQ é gratuito para os leitores e se mantém com anúncios exibidos pelo Google AdSense. Os anúncios são sempre identificados como "Publicidade" e não influenciam quais vagas publicamos.</p>

    <h2>Fale com a gente</h2>
    <p>Encontrou uma vaga encerrada, um dado errado ou suspeita de golpe? Escreva para <a href="mailto:{{ config('portal.email') }}">{{ config('portal.email') }}</a>. Saiba também <a href="{{ url('/como-verificamos') }}">como verificamos as vagas</a>.</p>
</div>
@endsection
