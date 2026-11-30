
<div>
     <div class="breadcumb-wrapper" data-bg-src="{{asset('assets/img/bg/breadcumb-bg.jpg')}}">
        <div class="breadcumb-shape1">
            <img src="{{asset('assets/img/shape/breadcrumb-shape1.svg')}}" alt="" aria-hidden="true">
        </div>
        <div class="breadcumb-shape2">
            <img src="{{asset('assets/img/shape/breadcrumb-shape2.svg')}}" alt="" aria-hidden="true">
        </div>
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">Our Projects</h1>
                <ul class="breadcumb-menu">
<li><a wire:navigate href="/">Home</a></li>
                    <li>Our Projects</li>
                </ul>
            </div>
        </div>
    </div>
    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="title-area text-center">
                        <span class="sub-title">
                            <img class="me-2" src="{{asset('assets/img/theme-img/title_icon.svg')}}" alt="" aria-hidden="true">
                            OUR PROJECTS
                            <img class="ms-2" src="{{asset('assets/img/theme-img/title_icon.svg')}}" alt="" aria-hidden="true">
                        </span>
                        {{-- <h2 class="sec-title">We're proud of our works</h2> --}}
                    </div>
                </div>
                <div class="col-12">
                    @php
                        // Audit 5.2: only show filter tabs that actually contain projects
                        $ckProjectCats = collect($projects?->items() ?? $projects ?? [])->pluck('category')
                            ->map(fn ($c) => $c === 'Infrustructure Development' ? 'Infrastructure Development' : $c)
                            ->unique();
                        $ckTabs = collect([
                            'cat1' => 'BCC Experience and Expertise',
                            'cat2' => 'Information & Communication',
                            'cat3' => 'Infrastructure Development',
                            'cat4' => 'Institutional Development',
                        ])->filter(fn ($label) => $ckProjectCats->contains($label));
                    @endphp
                    @if($ckTabs->count() > 1)
                    <div class="project-filter-btn filter-menu indicator-active filter-menu-active">
                        <button data-filter="*" class="tab-btn active" type="button">All Projects</button>
                        @foreach($ckTabs as $ckClass => $ckLabel)
                            <button data-filter=".{{ $ckClass }}" class="tab-btn" type="button">{{ $ckLabel }}</button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            <div class="row gy-30 gx-30 filter-active">
                @if($projects)
                    @foreach ($projects as $project)
                            <div class="col-xl-4 col-lg-6 filter-item @if($project->category=='BCC Experience and Expertise') cat1 @elseif($project->category=='Information & Communication') cat2 @elseif(in_array($project->category, ['Infrastructure Development', 'Infrustructure Development'])) cat3 @elseif($project->category=='Institutional Development') cat4 @endif">
                            <div class="project-card style3">
                                <div class="project-img">
                                    <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" loading="lazy">
                                </div>
                                <div class="project-content">
                                    <div class="project-details">
                                        <span class="left-angle-shape"></span> 
                                        <span class="right-angle-shape"></span>
                                        <h3 class="project-title">
                                            <a wire:navigate href="/project-details/{{ $project->slug }}">{{ $project->title }}</a>
                                        </h3>
                                        <p class="project-subtitle">{{$project->category}}</p>
                                    </div>
                                </div>
                            </div>
                            {{-- Audit 1.4: always-visible project context (title, sector, period, summary) --}}
                            <div class="ck-project-caption">
                                <div class="ck-project-meta">
                                    <span>{{ $project->category }}</span>
                                    @if($project->start_date)
                                        <span aria-hidden="true">·</span>
                                        <span>{{ \Illuminate\Support\Carbon::parse($project->start_date)->format('Y') }}@if($project->end_date && \Illuminate\Support\Carbon::parse($project->end_date)->year > \Illuminate\Support\Carbon::parse($project->start_date)->year)–{{ \Illuminate\Support\Carbon::parse($project->end_date)->format('Y') }}@endif</span>
                                    @endif
                                </div>
                                <h3 class="ck-project-title">
                                    <a wire:navigate href="/project-details/{{ $project->slug }}">{{ $project->title }}</a>
                                </h3>
                                @if(filled($project->description) && trim(strip_tags($project->description)) !== 'null')
                                    <p class="ck-project-summary">{{ \Illuminate\Support\Str::words(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' $0 ', (string) $project->description))))), 22, '…') }}</p>
                                @endif
                                <a wire:navigate href="/project-details/{{ $project->slug }}" class="ck-project-link">View Project Details <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach
                    
                @else
                There is no project
                @endif
                
                {{-- <div class="col-xxl-auto col-xl-4 col-lg-6 filter-item cat3 cat2">
                    <div class="project-card style3">
                        <div class="project-img">
                            <img src="{{asset('assets/img/project/project_3_2.png')}}" alt="project image">
                        </div>
                        <div class="project-content">
                            <div class="project-details">
                                <span class="left-angle-shape"></span> 
                                <span class="right-angle-shape"></span>
                                <h3 class="project-title">
                                    <a href="project-details.html">Retirement Sail Strategies</a>
                                </h3>
                                <p class="project-subtitle">Financial consultants offer a range</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-auto col-xl-4 col-lg-6 filter-item cat4 cat1 cat2">
                    <div class="project-card style3">
                        <div class="project-img">
                            <img src="{{asset('assets/img/project/project_3_3.png')}}" alt="project image">
                        </div>
                        <div class="project-content">
                            <div class="project-details">
                                <span class="left-angle-shape"></span> 
                                <span class="right-angle-shape"></span>
                                <h3 class="project-title">
                                    <a href="project-details.html">Empowering Businesses</a>
                                </h3>
                                <p class="project-subtitle">Business consulting providing expert</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-auto col-xl-4 col-lg-6 filter-item cat3">
                    <div class="project-card style3">
                        <div class="project-img">
                            <img src="{{asset('assets/img/project/project_3_4.png')}}" alt="project image">
                        </div>
                        <div class="project-content">
                            <div class="project-details">
                                <span class="left-angle-shape"></span> 
                                <span class="right-angle-shape"></span>
                                <h3 class="project-title">
                                    <a href="project-details.html">Insightful Analytics</a>
                                </h3>
                                <p class="project-subtitle">Financial consultants offer a range</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-auto col-xl-4 col-lg-6 filter-item cat2 cat3">
                    <div class="project-card style3">
                        <div class="project-img">
                            <img src="{{asset('assets/img/project/project_3_6.png')}}" alt="project image">
                        </div>
                        <div class="project-content">
                            <div class="project-details">
                                <span class="left-angle-shape"></span> 
                                <span class="right-angle-shape"></span>
                                <h3 class="project-title">
                                    <a href="project-details.html">InsightTech Consulting</a>
                                </h3>
                                <p class="project-subtitle">Navigating Success Together</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-auto col-xl-4 col-lg-6 filter-item cat2 cat1 cat4">
                    <div class="project-card style3">
                        <div class="project-img">
                            <img src="{{asset('assets/img/project/project_3_5.png')}}" alt="project image">
                        </div>
                        <div class="project-content">
                            <div class="project-details">
                                <span class="left-angle-shape"></span> 
                                <span class="right-angle-shape"></span>
                                <h3 class="project-title">
                                    <a href="project-details.html">Core Strive Solutions</a>
                                </h3>
                                <p class="project-subtitle">Business consulting providing expert</p>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
    <style>
        .ck-project-caption { padding: 18px 4px 6px; }
        .ck-project-meta { display: flex; flex-wrap: wrap; gap: 6px; font-size: 13px; font-weight: 600; color: #03A4FC; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 6px; }
        .ck-project-title { font-size: 20px; line-height: 1.35; margin: 0 0 8px; }
        .ck-project-title a { color: var(--title-color, #1f2937); }
        .ck-project-title a:hover { color: #03A4FC; }
        .ck-project-summary { font-size: 15px; line-height: 1.6; color: #6b7280; margin: 0 0 10px; }
        .ck-project-link { font-size: 14px; font-weight: 600; color: #03A4FC; display: inline-flex; align-items: center; gap: 6px; }
        .ck-project-link:hover { text-decoration: underline; }
    </style>
</div>
