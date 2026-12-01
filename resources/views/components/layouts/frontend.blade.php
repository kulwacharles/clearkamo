<!doctype html><html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title>{{ ($title ?? '') ?: \App\Models\SiteContent::text('site_name') }}</title>
    <meta name="author" content="@txt('site_name')">
    <meta name="description" content="{{ ($description ?? '') ?: \App\Models\SiteContent::text('seo_description') }}">
    <meta name="keywords" content="{{ ($keywords ?? '') ?: \App\Models\SiteContent::text('site_keywords') }}">
        
    @php
        // One share preview for every page: the ClearKamo road icon.
        $shareTitle = trim(strip_tags((string) ($title ?? ''))) ?: \App\Models\SiteContent::text('site_name');
        $shareText = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags((string) ($description ?? '')))), 200) ?: $shareTitle;
        $asset = fn (string $path) => asset($path).'?v='.substr((string) @md5_file(public_path($path)), 0, 8);
        $ownShareImage = \App\Support\Photo::url(\App\Models\SiteContent::text('share_image'), 0);
        $shareImage = $ownShareImage ?? $asset('assets/img/og-image.png');
    @endphp
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="@txt('site_name')">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $shareTitle }}">
    <meta property="og:description" content="{{ $shareText }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    @unless($ownShareImage)
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    @endunless
    <meta property="og:image:alt" content="@txt('share_alt')">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $shareTitle }}">
    <meta name="twitter:description" content="{{ $shareText }}">
    <meta name="twitter:image" content="{{ $shareImage }}">

    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if($ownIcon = \App\Support\Photo::url(\App\Models\SiteContent::text('site_icon'), 0))
    <link rel="icon" href="{{ $ownIcon }}">
    <link rel="apple-touch-icon" href="{{ $ownIcon }}">
    @else
    <link rel="icon" href="{{ $asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $asset('assets/img/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ $asset('assets/img/favicons/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $asset('assets/img/favicons/apple-touch-icon.png') }}">
    @endif
    <link rel="manifest" href="{{ $asset('assets/img/favicons/site.webmanifest') }}">
    <meta name="theme-color" content="#020618">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/css/app.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/css/modern.css') }}?v={{ @filemtime(public_path('assets/css/modern.css')) }}">

     @livewireStyles
</head>
<body class="ckm-body">
    {{-- <div class="preloader">
        <button class="th-btn preloaderCls">Cancel Preloader</button>
        <div class="preloader-inner">
            <span class="loader"></span>
        </div>
    </div> --}}

@livewire('frontend.layouts.navigation')


{{ $slot }}


    @livewire('frontend.layouts.footer')
    @include('livewire.frontend.partials.call-modal')
    @livewire('frontend.search-box')
    @php
        $tawkReady = (bool) config('services.tawk.enabled')
            && trim((string) config('services.tawk.property_id')) !== ''
            && trim((string) config('services.tawk.widget_id')) !== '';
    @endphp
    @if($tawkReady)
        @include('components.tawk-widget', ['title' => $title ?? null])
    @else
        @livewire('chat')
    @endif
<div class="scroll-top">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
    </svg>
</div>
<script src="{{asset('assets/js/vendor/jquery-3.6.0.min.js')}}"></script>
<script src="{{asset('assets/js/app.min.js')}}"></script>
<script src="{{asset('assets/js/main.js')}}"></script>
@livewireScripts
</body>

</html>
