@extends('layouts.app')

@section('content')
<div class="wrap page-narrow prose">
    <h1>Como verificamos as vagas</h1>
    <p class="lead">Toda vaga publicada no OportunIQ passa pelas mesmas etapas. Esta página explica cada uma delas.</p>

    <h2>1. Descoberta</h2>
    <p>Monitoramos todos os dias páginas de carreira de empresas, plataformas de recrutamento (como Gupy, Kenoby, LinkedIn e Workable) e portais de emprego. Buscamos vagas 100% remotas abertas a candidatos que moram no Brasil.</p>

    <h2>2. Confirmação na fonte oficial</h2>
    <p>Uma vaga só é publicada depois que encontramos o anúncio na página oficial da empresa ou na plataforma de recrutamento que ela usa. Se não conseguimos chegar à fonte, a vaga não entra no portal.</p>
    <ul>
        <li>Conferimos se a vaga está realmente aberta.</li>
        <li>Conferimos se o trabalho é remoto, e não híbrido ou presencial.</li>
        <li>Conferimos se a empresa existe e tem presença verificável.</li>
    </ul>

    <h2>3. Redação própria</h2>
    <p>Escrevemos cada artigo do zero a partir do anúncio oficial. Organizamos requisitos e benefícios, explicamos termos técnicos e incluímos dicas práticas para a candidatura. Quando a empresa não divulga um dado, como o salário, dizemos isso com clareza em vez de estimar.</p>

    <h2>4. Acompanhamento</h2>
    <p>Revisamos periodicamente os links das vagas publicadas. Quando uma vaga encerra, o artigo recebe o aviso "Vaga encerrada", o botão de candidatura é removido e indicamos vagas parecidas que continuam abertas.</p>

    <h2>Sinais de golpe que filtramos</h2>
    <ul>
        <li>Cobrança de taxa, curso obrigatório ou kit de trabalho.</li>
        <li>Promessa de ganhos altos sem experiência e sem processo seletivo.</li>
        <li>Contato só por WhatsApp ou Telegram, sem empresa identificável.</li>
        <li>Pedido de dados bancários ou documentos antes de qualquer entrevista.</li>
    </ul>

    <h2>Encontrou um erro?</h2>
    <p>Se uma informação estiver desatualizada, escreva para <a href="mailto:{{ config('portal.email') }}">{{ config('portal.email') }}</a>. Corrigimos o artigo e registramos a data da atualização.</p>
</div>
@endsection
