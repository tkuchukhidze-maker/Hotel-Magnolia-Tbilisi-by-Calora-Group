@php($c = config('hotel.contact'))
@php($seoUrl = \App\Support\PublicSite::canonical())
@php($seoImage = \App\Support\PublicSite::image($__env->yieldContent('og_image', \App\Support\Media::slot('home.hero')['src'])))
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5MGW3JVX');</script>
<!-- End Google Tag Manager -->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RW8EF43F7K"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RW8EF43F7K');
  gtag('config', 'AW-18499349412');
</script>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('partials.exely-head')
<title>@yield('title', config('hotel.name'))</title>
<meta name="description" content="@yield('description', 'A small hotel with a lot of character in Old Tbilisi.')">
<meta name="robots" content="{{ \App\Support\PublicSite::shouldIndex() ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
<link rel="canonical" href="{{ $seoUrl }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('hotel.name') }}">
<meta property="og:locale" content="en_US">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:title" content="@yield('title', config('hotel.name'))">
<meta property="og:description" content="@yield('description', 'A small hotel with a lot of character in Old Tbilisi.')">
<meta property="og:image" content="{{ $seoImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', config('hotel.name'))">
<meta name="twitter:description" content="@yield('description', 'A small boutique hotel in Old Tbilisi, Georgia.')">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="geo.region" content="GE-TB">
<meta name="geo.placename" content="Tbilisi">
<meta name="theme-color" content="#42271F">
@if (! request()->routeIs('home'))
{!! \App\Support\StructuredData::render(\App\Support\StructuredData::breadcrumb(array_filter([
    'Home' => \App\Support\PublicSite::route('home'),
    trim($__env->yieldContent('crumb')) => $seoUrl,
]))) !!}
@endif
<link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}?v={{ filemtime(public_path('assets/css/styles.css')) }}">
@stack('head')
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5MGW3JVX"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
@include('partials.sprite')
<a class="skip-link" href="#main">Skip to content</a>

@include('partials.header', ['overlay' => $overlay ?? false])

<main id="main">
@yield('content')
</main>

@if ($fullFooter ?? false)
    @include('partials.footer-full')
@else
    @include('partials.footer')
@endif

@unless ($hideMobileBar ?? false)
@hasSection('mobile-bar')
    <div class="mobile-book" role="region" aria-label="Quick booking">@yield('mobile-bar')</div>
@else
    <div class="mobile-book" role="region" aria-label="Quick booking">
        @php($from = collect(\App\Support\RoomCatalog::all())->min(fn ($r) => $r['p1'][0]))
        @if ($promo['active'])
        <span class="mobile-book__price">from <s>GEL {{ \App\Support\Offer::fullPrice($from) }}</s><strong>GEL {{ $from }} <em>−{{ $promo['discount'] }}%</em></strong></span>
        @else
        <span class="mobile-book__price">per night from<strong>GEL {{ $from }}</strong></span>
        @endif
        <a class="btn btn--primary" href="{{ route('booking') }}">Book Now</a>
    </div>
@endif
@endunless

@include('partials.maps-config')
<script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
