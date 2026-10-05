@extends('layouts.app')

@section('content')
<div class="wrap page-narrow prose">
    <h1>Política de Privacidade</h1>
    <p class="lead">Última atualização: 5 de outubro de 2026.</p>

    <p>Esta política explica como o OportunIQ (oportuniq.com) trata dados pessoais, em conformidade com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018, LGPD).</p>

    <h2>Dados que coletamos</h2>
    <p>O OportunIQ não tem cadastro de usuários e não recebe currículos. Coletamos apenas:</p>
    <ul>
        <li>Dados técnicos de navegação, como endereço IP, tipo de navegador, páginas visitadas e horário de acesso, registrados automaticamente pelo servidor e por ferramentas de análise.</li>
        <li>Dados que você nos envia por e-mail, usados só para responder à sua mensagem.</li>
    </ul>

    <h2>Cookies</h2>
    <p>Cookies são pequenos arquivos salvos no seu navegador. Usamos cookies para:</p>
    <ul>
        <li>Medir a audiência do site de forma agregada (Google Analytics).</li>
        <li>Exibir anúncios (Google AdSense).</li>
    </ul>
    <p>Você pode bloquear ou apagar cookies nas configurações do seu navegador. Algumas partes do site podem funcionar de forma diferente sem eles.</p>

    <h2>Anúncios do Google</h2>
    <p>Fornecedores terceiros, incluindo o Google, usam cookies para veicular anúncios com base em visitas anteriores do usuário a este e a outros sites.</p>
    <p>Com o uso de cookies de publicidade, o Google e seus parceiros podem veicular anúncios com base nas suas visitas a este site e a outros sites na internet.</p>
    <p>Você pode desativar a publicidade personalizada nas <a href="https://adssettings.google.com" target="_blank" rel="noopener">Configurações de anúncios do Google</a>. Também é possível desativar cookies de fornecedores terceiros em <a href="https://www.aboutads.info/choices" target="_blank" rel="noopener">aboutads.info</a>.</p>
    <p>Saiba mais sobre <a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener">como o Google usa dados de sites parceiros</a>.</p>

    <h2>Links para sites de terceiros</h2>
    <p>As vagas publicadas levam aos sites oficiais das empresas e plataformas de recrutamento. Ao se candidatar, você passa a seguir a política de privacidade desses sites, que não controlamos.</p>

    <h2>Seus direitos</h2>
    <p>Pela LGPD, você pode pedir confirmação de tratamento, acesso, correção ou exclusão dos seus dados pessoais. Para isso, escreva para <a href="mailto:{{ config('portal.email') }}">{{ config('portal.email') }}</a>.</p>

    <h2>Alterações nesta política</h2>
    <p>Podemos atualizar esta política a qualquer momento. A data da última atualização aparece no topo da página.</p>
</div>
@endsection
