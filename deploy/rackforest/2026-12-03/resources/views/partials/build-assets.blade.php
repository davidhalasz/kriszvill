@if(request()->is('/'))
<link rel="preload" as="image" type="image/avif" media="(max-width: 767px) and (max-aspect-ratio: 11/20) and (min-height: 650px) and (max-height: 965px) and (max-resolution: 1.99dppx)" imagesrcset="{{ asset('media/20261130-v2/images/hero-tall-480.avif') }} 480w, {{ asset('media/20261130-v2/images/hero-tall-576.avif') }} 576w" imagesizes="max(100vw, calc(66.67vh - 74.67px))" fetchpriority="high">
<link rel="preload" as="image" type="image/avif" media="(max-width: 767px) and (max-aspect-ratio: 11/20) and (min-height: 650px) and (min-resolution: 2dppx)" imagesrcset="{{ asset('media/20261130-v2/images/hero-tall-480.avif') }} 480w, {{ asset('media/20261130-v2/images/hero-tall-576.avif') }} 576w, {{ asset('media/20261130-v2/images/hero-tall-720.avif') }} 720w, {{ asset('media/20261130-v2/images/hero-tall-910.avif') }} 910w" imagesizes="max(100vw, calc(66.67vh - 74.67px))" fetchpriority="high">
<link rel="preload" as="image" type="image/avif" media="(min-width: 768px)" imagesrcset="{{ asset('media/20261130-v2/images/hero-landscape-640.avif') }} 640w, {{ asset('media/20261130-v2/images/hero-landscape-960.avif') }} 960w, {{ asset('media/20261130-v2/images/hero-landscape-1280.avif') }} 1280w, {{ asset('media/20261130-v2/images/hero-landscape-1366.avif') }} 1366w, {{ asset('media/20261130-v2/images/hero-landscape-1440.avif') }} 1440w, {{ asset('media/20261130-v2/images/hero-landscape-1600.avif') }} 1600w, {{ asset('media/20261130-v2/images/hero-landscape-2048.avif') }} 2048w" imagesizes="max(100vw, calc(150vh - 168px))" fetchpriority="high">
@endif
@if(request()->is('szolgaltatasok', 'adatkezelesi-nyilatkozat', 'sikeres-uzenetkuldes'))
    <link rel="preload" href="{{ asset('build/assets/kv-text-hu-20fe5d64.woff2') }}" as="font" type="font/woff2" crossorigin>
@endif
@if(request()->is('/'))
    @include('partials.landing-styles')
@else
    <link rel="stylesheet" href="{{ asset('build/assets/app-81a02be0.css') }}">
@endif
@unless(request()->is('/', 'szolgaltatasok', 'adatkezelesi-nyilatkozat', 'sikeres-uzenetkuldes'))
    <script type="module" src="{{ asset('build/assets/app-DIXZbemX.js') }}"></script>
@endunless
