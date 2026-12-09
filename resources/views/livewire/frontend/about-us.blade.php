
<div>
    <x-page-banner :title="\App\Models\SiteContent::text('about_title')" :crumb="\App\Models\SiteContent::text('about_title')" />

<div class="mt-50" id="about-sec">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-5 mb-50 mb-xl-0">
                <div class="img-box2">
                    <div class="shape1"><img src="{{ url('/storage/'.$about1) }}" alt="" aria-hidden="true"></div>
                    <div class="img1"><img src="{{ url('/storage/'.$about1) }}" alt="@txt('about_alt1')">
                        @if((int) $years_of_experience > 0)
                        <div class="year-counter bg-title" data-bg-src="{{asset('assets/img/normal/about_shape2_2.png')}}">
                            <div class="year-counter_number"><span class="counter-number">{{$years_of_experience}}</span></div>
                            <p class="year-counter_text">@txt('years_label')</p>
                        </div>
                        @endif
                    </div>
                    <div class="img2"><img src="{{ url('/storage/'.$about2) }}" alt="@txt('about_alt2')">
                    </div>
                </div>
            </div>
    <div class="col-xl-7">
        <div class="title-area mb-0">
            @if(\App\Models\SiteContent::text('about_eyebrow'))
            <span class="sub-title">
                <img class="me-2" src="{{asset('assets/img/theme-img/title_icon.svg')}}" alt="" aria-hidden="true">@txt('about_eyebrow')
                <img class="ms-1" src="{{asset('assets/img/theme-img/title_icon.svg')}}" alt="" aria-hidden="true">
            </span>
            @endif
            <h3 class="sec-title">{{$title}}</h3>
            <p>
                {!! $description !!}
            </p>
        </div>
    </div>
</div>
</div>
</div>

@include('livewire.frontend.partials.about-extra', ['part' => 'top'])
    @if(\App\Models\SiteContent::enabled('show_values'))
    <section class="space-top space-bottom" id="core-values-sec">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">
                    <img class="me-2" src="{{ asset('assets/img/theme-img/title_icon.svg') }}" alt="" aria-hidden="true">
                    @txt('values_eyebrow')
                    <img class="ms-2" src="{{ asset('assets/img/theme-img/title_icon.svg') }}" alt="" aria-hidden="true">
                </span>
            </div>

            @if($coreValues && $coreValues->count())
            @php
                // Audit 4.4: use one card style for all values so the grid stays even
                $cvAllHaveImages = $coreValues->every(fn ($v) => filled($v->image));
            @endphp
            <div class="row g-4">
                @foreach($coreValues as $index => $value)
                    <div class="col-xl-4 col-md-6">
                        <article class="cv-card h-100">
                            @if($cvAllHaveImages)
                                <div class="cv-card-img">
                                    <img src="{{ asset('storage/'.$value->image) }}" alt="{{ $value->title }}">
                                    @if(\App\Models\SiteContent::enabled('values_numbers'))<span class="cv-card-number-overlay">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>@endif
                                </div>
                            @else
                                <div class="cv-card-top">
                                    @if(\App\Models\SiteContent::enabled('values_numbers'))<span class="cv-card-number">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>@endif
                                    <span class="cv-card-icon">
                                        <i class="fas {{ $value->icon ?? 'fa-star' }}"></i>
                                    </span>
                                </div>
                            @endif
                            <h3 class="cv-card-title">{{ $value->title }}</h3>
                            <p class="cv-card-summary">{{ $value->summary }}@if($value->details)<br>{{ $value->details }}@endif</p>
                        </article>
                    </div>
                @endforeach
            </div>
            @else
                <div class="col-12 text-center text-muted">@txt('values_empty')</div>
            @endif
        </div>

        <style>
            #core-values-sec .cv-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
                transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
                display: flex;
                flex-direction: column;
            }

            #core-values-sec .cv-card:hover {
                transform: translateY(-4px);
                border-color: rgba(3, 164, 252, 0.45);
                box-shadow: 0 16px 30px rgba(3, 164, 252, 0.18);
            }

            /* Photo banner */
            #core-values-sec .cv-card-img {
                position: relative;
                width: 100%;
                height: 200px;
                overflow: hidden;
            }

            #core-values-sec .cv-card-img img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            #core-values-sec .cv-card-number-overlay {
                position: absolute;
                top: 12px;
                left: 12px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 700;
                color: #ffffff;
                background: #03A4FC;
            }

            /* Icon-only header (no image) */
            #core-values-sec .cv-card-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 14px;
                padding: 22px 22px 0;
            }

            #core-values-sec .cv-card-number {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                border-radius: 10px;
                font-size: 15px;
                font-weight: 700;
                color: #ffffff;
                background: #03A4FC;
            }

            #core-values-sec .cv-card-icon {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: rgba(3, 164, 252, 0.13);
                color: #03A4FC;
                font-size: 20px;
            }

            #core-values-sec .cv-card-title {
                font-size: 1.1rem;
                line-height: 1.3;
                margin-bottom: 10px;
                color: #0f172a;
                padding: 16px 22px 0;
                font-weight: 700;
            }

            /* When there's no image the top-padding is already set by .cv-card-top */
            #core-values-sec .cv-card:has(.cv-card-top) .cv-card-title {
                padding-top: 0;
            }

            #core-values-sec .cv-card-summary {
                color: #334155;
                margin-bottom: 20px;
                padding: 0 22px 22px;
                flex-grow: 1;
            }

            @media (max-width: 575.98px) {
                #core-values-sec .cv-card-img {
                    height: 180px;
                }
                #core-values-sec .cv-card-title {
                    font-size: 1rem;
                }
            }
        </style>
    </section>
    @endif


    <style>
        .approach-check-icon {
            color: #03A4FC;
        }
    </style>
<section  id="service-sec" class="mt-50 mb-50">
    <div class="container">
        <div class="row justify-content-between flex-row-reverse">
                <div class="col-12">
            <div class="why-feature-wrap ">
                <div class="title-area mb-30">
                    
                    <span class="sub-title">
                        <img class="me-2" src="{{asset('assets/img/theme-img/title_icon.svg')}}" alt="" aria-hidden="true">@txt('approach_eyebrow')
                        <img class="ms-2" src="{{asset('assets/img/theme-img/title_icon.svg')}}" alt="" aria-hidden="true">
                    </span>
                    <h6 class="sec-title">{{ \App\Models\SiteContent::text('approach_title') }}</h6>
                    <p class="sec-text">{{ \App\Models\SiteContent::text('approach_text') }}</p>
                </div>
                <ul class="why-feature-list">
                    @foreach(\App\Models\SiteContent::pairs('approach_items') as [$heading, $detail])
                    <li class="why-feature-list-wrap">
                        <div class="icon"><i class="fas fa-square-check approach-check-icon"></i></div>
                        <div class="why-feature-list-details"><h4 class="feature-title">@if(\App\Models\SiteContent::enabled('approach_numbers')){{ $loop->iteration }}. @endif{{ $heading }}</h4><p>{{ $detail }}</p></div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    </div>
</section>

@include('livewire.frontend.partials.about-extra', ['part' => 'bottom'])
</div>
