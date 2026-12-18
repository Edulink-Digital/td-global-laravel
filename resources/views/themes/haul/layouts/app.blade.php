{{-- Theme 2 (Haulage) page shell: same head and structured data as the original layout; its own top bar, header and footer. --}}
@php
    // $title is the short page title; the layout appends the brand, like the Next.js title template. The home page passes none.
    $fullTitle = isset($title) && $title ? \App\Support\Seo::pageTitle($title) : \App\Support\Seo::defaultTitle();
    $metaDescription = $description ?? site('description');
    $ogTitle = isset($title) && $title ? \App\Support\Seo::pageTitle($title) : \App\Support\Seo::defaultTitle();
    $ogImage = absolute_url($ogImageSrc ?? image_src($ogImageKey ?? 'heroRoad'));
    $canonical = $canonical ?? (empty($noindex) && empty($robots) ? '/'.ltrim(request()->path(), '/') : null);
    $pageType = $pageType ?? 'WebPage';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="application-name" content="{{ site('name') }}">
    <meta name="keywords" content="{{ implode(', ', site('seo.keywords')) }}">
    <meta name="theme-color" content="#1f262e">
    @if (! empty($robots))
        <meta name="robots" content="{{ $robots }}">
    @elseif (! empty($noindex))
        <meta name="robots" content="noindex">
    @endif
    @if (! empty($canonical))
        <link rel="canonical" href="{{ absolute_url($canonical) }}">
        <link rel="alternate" hreflang="en" href="{{ absolute_url($canonical) }}">
        <link rel="alternate" hreflang="x-default" href="{{ absolute_url($canonical) }}">
    @endif
    @if (empty($noindex) && empty($robots))
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    @endif
    <meta name="author" content="{{ site('name') }}">
    <meta name="geo.region" content="BT">
    <meta name="geo.placename" content="{{ site('seo.region') }}">
    <meta name="geo.position" content="{{ site('seo.geo.lat') }};{{ site('seo.geo.lng') }}">
    <meta name="ICBM" content="{{ site('seo.geo.lat') }}, {{ site('seo.geo.lng') }}">
    @if (config('td.google_site_verification'))
        <meta name="google-site-verification" content="{{ config('td.google_site_verification') }}">
    @endif
    @if (config('td.bing_site_verification'))
        <meta name="msvalidate.01" content="{{ config('td.bing_site_verification') }}">
    @endif
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:site_name" content="{{ site('name') }}">
    <meta property="og:locale" content="en">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    @if (! empty($canonical))
        <meta property="og:url" content="{{ absolute_url($canonical) }}">
    @endif
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $ogImageAlt ?? image_alt($ogImageKey ?? 'heroRoad') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <link rel="icon" href="/icon.png" type="image/png" sizes="512x512">
    <link rel="apple-touch-icon" href="/apple-icon.png" sizes="180x180">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="theme-haul flex min-h-dvh flex-col antialiased">
    <a href="#main" class="sr-only z-[100] rounded-control bg-brand px-4 py-3 font-semibold text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">{{ label('a11y.skip') }}</a>
    <div data-scroll-progress aria-hidden="true" class="fixed inset-x-0 top-0 z-[90] h-1 origin-left scale-x-0 bg-gold print:hidden"></div>
    @include('partials.utility-bar')
    @include('partials.site-header')
    <main id="main" tabindex="-1" class="flex-1 focus:outline-none">
        {{ $slot ?? '' }}
        @yield('content')
    </main>
    @include('partials.site-footer')
    @include('partials.quick-contact')
    @include('partials.back-to-top')
    <x-json-ld :data="[\App\Support\Seo::organization(), \App\Support\Seo::website(), \App\Support\Seo::webpage($pageType, $fullTitle, $metaDescription, $canonical)]" />
    @if (\App\Support\Turnstile::enabled())
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=tdTurnstileLoad" async defer></script>
    @endif
    @stack('scripts')
</body>
</html>
