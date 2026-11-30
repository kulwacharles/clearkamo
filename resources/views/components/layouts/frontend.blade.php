<!doctype html><html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title>{{ $title ?? 'ClearKamo' }}</title>
    <meta name="author" content="ClearKamo">
    <meta name="description" content="{{ $description ?? 'ClearKamo' }}">
    <meta name="keywords" content="{{ $keywords ?? 'clearkamo, project clear' }}">
        
    <meta property="og:title" content="{{ $title ?? 'ClearKamo' }}">
    <meta property="og:description" content="{{ $description ?? 'ClearKamo' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('storage/'.$image ?? 'assets/img/og-image.jpg') }}">
  
    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    {{-- <link rel="apple-touch-icon" sizes="57x57" href="{{asset('assets/img/favicons/apple-icon-57x57.png')}}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{asset('assets/img/favicons/apple-icon-60x60.png')}}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{asset('assets/img/favicons/apple-icon-72x72.png')}}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/favicons/apple-icon-76x76.png')}}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{asset('assets/img/favicons/apple-icon-114x114.png')}}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{asset('assets/img/favicons/apple-icon-120x120.png')}}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{asset('assets/img/favicons/apple-icon-144x144.png')}}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{asset('assets/img/favicons/apple-icon-152x152.png')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('assets/img/favicons/apple-icon-180x180.png')}}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{asset('assets/img/favicons/android-icon-192x192.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('assets/img/favicons/favicon-32x32.png')}}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{asset('assets/img/favicons/favicon-96x96.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/img/favicons/favicon-16x16.png')}}">
    <link rel="manifest" href="{{asset('assets/img/favicons/manifest.json')}}"> --}}
   
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('assets/img/favicons/apple-touch-icon.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('assets/img/favicons/favicon-32x32.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/img/favicons/favicon-16x16.png')}}">
    <link rel="manifest" href="{{asset('assets/img/favicons/site.webmanifest')}}">

    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{asset('assets/img/favicons/ms-icon-144x144.png')}}"><meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&amp;family=Roboto:wght@300;400;500;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/css/app.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <style>
        :root {
            --ck-brand-blue: #03A4FC;
            --theme-color: #03A4FC;
        }

        .text-primary {
            color: #03A4FC !important;
        }

        .bg-primary {
            background-color: #03A4FC !important;
        }

        .fa-plus-circle,
        .link-btn.style2 i {
            color: #03A4FC !important;
        }

        /* Audit 4.2: retire the dated diagonal slash graphics in page headers */
        .breadcumb-shape1,
        .breadcumb-shape2 {
            display: none !important;
        }

        /* Audit 4.3: remove the oversized floating "Since …" badge */
        .about-since-wrap {
            display: none !important;
        }
    </style>

     @livewireStyles
</head>
<body>
    {{-- <div class="preloader">
        <button class="th-btn preloaderCls">Cancel Preloader</button>
        <div class="preloader-inner">
            <span class="loader"></span>
        </div>
    </div> --}}

@livewire('frontend.layouts.navigation')


{{ $slot }}


  <div class="cta-area-1">
    <div class="container z-index-common">
        <div class="cta-wrap bg-theme">
            @php
                // Audit 3.2: prefer an authentic ClearKamo photo uploaded in Admin → Who We Are
                // over the template stock image. Falls back only when no upload exists.
                $ckCtaPhoto = asset('assets/img/bg/cta_bg_1.jpg');
                try {
                    $ckWho = \App\Models\WhoWeAre::query()->first(['image_path', 'secondary_image_path']);
                    foreach ([$ckWho?->secondary_image_path, $ckWho?->image_path] as $ckPath) {
                        if (filled($ckPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($ckPath)) {
                            $ckCtaPhoto = asset('storage/'.$ckPath);
                            break;
                        }
                    }
                } catch (\Throwable $e) {
                    // keep the fallback image
                }
            @endphp
            <div class="cta-thumb">
                <img src="{{ $ckCtaPhoto }}" alt="" aria-hidden="true" style="object-fit: cover;">
            </div>
            <div class="cta-content">
                <h5 class="cta-subtitle">WE ARE HERE</h5>
                <h4 class="cta-title">Tell us about your programme. We are ready to help you deliver results.</h4>
            </div>
            <a wire:navigate href="{{ route('business-inquiry') }}" class="th-btn style7">Start Your Inquiry
                <div class="icon"><i class="fa-solid fa-arrow-up-right ms-3"></i>
                </div>
            </a>
        </div>
    </div>
</div>
    @livewire('frontend.layouts.footer')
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
