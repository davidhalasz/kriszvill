<!DOCTYPE html>
<html lang="{{ $attributes->get('lang', str_replace('_', '-', app()->getLocale())) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-KKL8WW7P');</script>
    <!-- End Google Tag Manager -->

    @php($pageTitle = $attributes->get('title', 'KriszVill'))
    <title>{{ $pageTitle }}</title>
    <link rel="icon" href="{{ asset('media/20261130/favicon.ico') }}" sizes="16x16 32x32 48x48">

    
    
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
    @include('partials.build-assets')
    @livewireStyles
   
<!-- Meta Pikkkkkxel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1260085441369924');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1260085441369924&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-11474654682"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-11474654682');
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-FJC8CC0TRS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-FJC8CC0TRS');
</script>

</head>

<body class="site-body antialiased">

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KKL8WW7P"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    @include('components.custom.navbar')
    {{ $slot }}

    @php(app('livewire')->useScriptTagAttributes(['defer' => true]))
    @livewireScripts
</body>

</html>
