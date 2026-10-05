@extends('layouts.app')

@section('content')
<div class="wrap page-narrow prose">
    <h1>Contato</h1>
    <p class="lead">Fale com a equipe do OportunIQ pelo e-mail <a href="mailto:{{ config('portal.email') }}">{{ config('portal.email') }}</a>.</p>

    <h2>Quando escrever para a gente</h2>
    <ul>
        <li>Uma vaga publicada encerrou ou mudou de condições.</li>
        <li>Você encontrou um dado errado em algum artigo.</li>
        <li>Alguém pediu pagamento em nome de uma vaga divulgada aqui.</li>
        <li>Você representa uma empresa e quer corrigir ou remover uma vaga.</li>
    </ul>

    <h2>Importante</h2>
    <p>O OportunIQ não recebe currículos e não participa de processos seletivos. Para se candidatar, use o link oficial que aparece em cada vaga.</p>
    <p>Respondemos os e-mails em até 3 dias úteis.</p>
</div>
@endsection
