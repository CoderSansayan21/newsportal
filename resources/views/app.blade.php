<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @php($seo = $page['props']['seo'] ?? [])
        @php($site = $page['props']['site'] ?? [])
        @php($siteName = trim((string) ($site['name'] ?? '')) ?: config('app.name'))
        @php($cspNonce = request()->attributes->get('csp_nonce'))
        <title inertia>{{ $seo['title'] ?? $siteName }}</title>
        @if(!empty($site['favicon']))
            <link rel="icon" href="{{ $site['favicon'] }}">
        @else
            <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        @endif
        <meta name="description" content="{{ $seo['description'] ?? ($site['description'] ?? '') }}">
        <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
        <meta name="robots" content="{{ $seo['robots'] ?? 'index,follow' }}">
        <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
        <meta property="og:title" content="{{ $seo['title'] ?? $siteName }}">
        <meta property="og:description" content="{{ $seo['description'] ?? ($site['description'] ?? '') }}">
        <meta property="og:image" content="{{ $seo['image'] ?? asset('favicon.svg') }}">
        <meta property="og:site_name" content="{{ $seo['site_name'] ?? $siteName }}">
        <meta name="twitter:card" content="{{ $seo['twitter_card'] ?? 'summary_large_image' }}">
        @if(!empty($seo['published_time']))<meta property="article:published_time" content="{{ $seo['published_time'] }}">@endif
        @if(!empty($seo['section']))<meta property="article:section" content="{{ $seo['section'] }}">@endif
        @if(!empty($seo['author']))<meta property="article:author" content="{{ $seo['author'] }}">@endif
        <link rel="alternate" type="application/rss+xml" title="{{ $siteName.' RSS feed' }}" href="{{ route('feed') }}">
        @foreach($seo['json_ld'] ?? [] as $schema)
            <script nonce="{{ $cspNonce }}" type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach
        @php($analyticsId = $site['analytics_id'] ?? '')
        @if(is_string($analyticsId) && preg_match('/^(G-|UA-)[A-Za-z0-9-]+$/', $analyticsId))
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ $analyticsId }}"></script>
            <script nonce="{{ $cspNonce }}">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $analyticsId }}');</script>
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes(nonce: $cspNonce)
        @viteReactRefresh
        @vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
