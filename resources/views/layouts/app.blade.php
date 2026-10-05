@php
    $seo = $seo ?? [];
    $siteName = config('portal.name');
    $pageTitle = ($seo['full_title'] ?? false) ? $seo['title'] : (($seo['title'] ?? $siteName).' | '.$siteName);
    $description = $seo['description'] ?? 'Vagas home office verificadas com link direto para a candidatura oficial.';
    $canonical = $seo['canonical'] ?? url()->current();
    $image = $seo['image'] ?? asset('img/og-default.png');
    $adClient = config('portal.adsense.client');
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1' }}">
    @if (config('portal.google_site_verification'))
        <meta name="google-site-verification" content="{{ config('portal.google_site_verification') }}">
    @endif

    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
    <meta property="og:title" content="{{ $seo['title'] ?? $siteName }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:card" content="summary_large_image">
    @isset($seo['published'])
        <meta property="article:published_time" content="{{ $seo['published']->toIso8601String() }}">
        <meta property="article:modified_time" content="{{ $seo['modified']->toIso8601String() }}">
    @endisset

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate" type="application/rss+xml" title="{{ $siteName }}" href="{{ route('feed') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}">

    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => url('/').'#organization',
        'name' => $siteName,
        'url' => url('/'),
        'logo' => asset('img/logo.png'),
        'email' => config('portal.email'),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @isset($seo['schema'])
        <script type="application/ld+json">{!! json_encode($seo['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endisset

    @if (config('portal.gtm_id'))
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ config('portal.gtm_id') }}');</script>
    @elseif (config('portal.ga4_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('portal.ga4_id') }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ config('portal.ga4_id') }}');</script>
    @endif
    @if ($adClient)
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $adClient }}" crossorigin="anonymous"></script>
    @endif
</head>
<body>
    <a class="skip" href="#conteudo">Pular para o conteúdo</a>

    <header class="site-header">
        <div class="wrap header-row">
            <a href="{{ route('home') }}" class="logo" aria-label="{{ $siteName }} — página inicial">
                <span class="logo-mark" aria-hidden="true">IQ</span>
                <span class="logo-text">Oportun<strong>IQ</strong></span>
            </a>
            <nav class="main-nav" aria-label="Principal">
                <a href="{{ route('jobs.index') }}">Vagas</a>
                <a href="{{ route('jobs.salary') }}">Com salário</a>
                <a href="{{ route('categories.show', 'tecnologia') }}">Tecnologia</a>
                <a href="{{ route('categories.show', 'atendimento') }}">Atendimento</a>
                <a href="{{ route('categories.show', 'sem-experiencia') }}">Sem experiência</a>
                <a href="{{ url('/como-verificamos') }}">Como verificamos</a>
            </nav>
            <form class="header-search" action="{{ route('search') }}" method="get" role="search">
                <label class="sr-only" for="hq">Buscar vagas</label>
                <input id="hq" type="search" name="q" placeholder="Buscar vaga ou empresa" value="{{ request('q') }}">
            </form>
        </div>
    </header>

    <main id="conteudo">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <div>
                <a href="{{ route('home') }}" class="logo logo-footer">
                    <span class="logo-mark" aria-hidden="true">IQ</span>
                    <span class="logo-text">Oportun<strong>IQ</strong></span>
                </a>
                <p>Vagas home office verificadas, com link direto para a candidatura oficial. Nunca cobramos nada de candidatos.</p>
            </div>
            <div>
                <h2>Áreas</h2>
                <ul>
                    @foreach (\App\Models\Category::orderBy('sort')->limit(8)->get(['name', 'slug']) as $footerCategory)
                        <li><a href="{{ $footerCategory->url() }}">{{ $footerCategory->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2>Institucional</h2>
                <ul>
                    <li><a href="{{ url('/sobre') }}">Sobre</a></li>
                    <li><a href="{{ url('/como-verificamos') }}">Como verificamos as vagas</a></li>
                    <li><a href="{{ url('/contato') }}">Contato</a></li>
                    <li><a href="{{ url('/politica-de-privacidade') }}">Política de Privacidade</a></li>
                    <li><a href="{{ url('/termos-de-uso') }}">Termos de Uso</a></li>
                </ul>
            </div>
        </div>
        <div class="wrap footer-bottom">
            <p>© {{ date('Y') }} {{ $siteName }}. O OportunIQ não é recrutador e não participa dos processos seletivos: as candidaturas são feitas nos sites oficiais das empresas.</p>
        </div>
    </footer>
</body>
</html>
