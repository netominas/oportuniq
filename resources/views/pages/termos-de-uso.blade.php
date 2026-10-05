@extends('layouts.app')

@section('content')
<div class="wrap page-narrow prose">
    <h1>Termos de Uso</h1>
    <p class="lead">Última atualização: 5 de outubro de 2026.</p>

    <p>Ao usar o OportunIQ (oportuniq.com), você concorda com os termos abaixo.</p>

    <h2>O que é o OportunIQ</h2>
    <p>O OportunIQ é um portal de informação que divulga vagas de emprego home office publicadas por terceiros. Não somos empregadores, agência de recrutamento nem intermediários na contratação.</p>

    <h2>Sobre as vagas divulgadas</h2>
    <ul>
        <li>As informações vêm dos anúncios oficiais das empresas e são conferidas antes da publicação.</li>
        <li>As empresas podem alterar ou encerrar vagas a qualquer momento, sem aviso. Sempre confira os detalhes na página oficial antes de se candidatar.</li>
        <li>A seleção, a contratação e as condições de trabalho são de responsabilidade exclusiva de cada empresa.</li>
    </ul>

    <h2>Gratuidade</h2>
    <p>O acesso ao OportunIQ é gratuito. Nunca pedimos pagamento, dados bancários ou documentos. Qualquer cobrança feita em nosso nome é golpe e deve ser denunciada pelo e-mail <a href="mailto:{{ config('portal.email') }}">{{ config('portal.email') }}</a>.</p>

    <h2>Propriedade intelectual</h2>
    <p>Os textos, a estrutura e a identidade visual do OportunIQ são protegidos. Nomes e marcas das empresas citadas pertencem aos seus titulares e aparecem apenas para identificar as vagas.</p>

    <h2>Limitação de responsabilidade</h2>
    <p>Trabalhamos para manter as informações corretas e atualizadas, mas não garantimos a contratação nem a permanência das vagas. O OportunIQ não se responsabiliza por decisões tomadas com base no conteúdo publicado nem pelo conteúdo de sites de terceiros.</p>

    <h2>Contato</h2>
    <p>Dúvidas sobre estes termos podem ser enviadas para <a href="mailto:{{ config('portal.email') }}">{{ config('portal.email') }}</a>.</p>
</div>
@endsection
