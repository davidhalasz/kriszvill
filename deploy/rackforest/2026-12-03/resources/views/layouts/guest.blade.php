<!DOCTYPE html>
<html lang="{{ $attributes->get('lang', str_replace('_', '-', app()->getLocale())) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.build-assets', ['preloadRaleway' => true])

    @php($pageTitle = $attributes->get('title', 'KriszVill'))
    <title>{{ $pageTitle }}</title>
    <link rel="icon" href="{{ asset('media/20261130/favicon.ico') }}" sizes="16x16 32x32 48x48">
<!-- Google Tag Manager -->

<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':

new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],

j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=

'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);

})(window,document,'script','dataLayer','GTM-T64WVM4K');</script>

<!-- End Google Tag Manager -->


    <meta name="description" content="Lakossági villanyszerelés, Strukturált hálózatok kiépítése, Gyorsszervíz">
    <meta name="keywords" content="Lakossági villanyszerelés, Strukturált hálózatok kiépítése, Gyorsszervíz, villanyszerelő">
    <meta name="author" content="KRISZVILL">

    <!-- Open Graph Protocol (OGP) for social media sharing -->
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="Lakossági villanyszerelés, Strukturált hálózatok kiépítése, Gyorsszervíz">
    <meta property="og:image" content="{{ url('logo/kriszvill-logo.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Twitter Card for Twitter sharing -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="Lakossági villanyszerelés, Strukturált hálózatok kiépítése, Gyorsszervíz">
    <meta name="twitter:image" content="{{ url('logo/kriszvill-logo.png') }}">

    <!-- Styles -->
    @livewireStyles
</head>

<body class="site-body antialiased">
<!-- Google Tag Manager (noscript) -->

<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T64WVM4K"

height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<!-- End Google Tag Manager (noscript) -->

    @include('components.custom.navbar')
    {{ $slot }}

    @php(app('livewire')->useScriptTagAttributes(['defer' => true]))
    @livewireScripts
</body>

</html>
