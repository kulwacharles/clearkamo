
<div>
    <x-page-banner :title="\App\Models\SiteContent::text('archive_title')" :crumb="\App\Models\SiteContent::text('archive_title')" />
    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="title-area text-center">
                        <span class="sub-title">
                            <img class="me-2" src="{{asset('assets/img/theme-img/title_icon.svg')}}" alt="" aria-hidden="true">
                            @txt('archive_eyebrow')
                            <img class="ms-2" src="{{asset('assets/img/theme-img/title_icon.svg')}}" alt="" aria-hidden="true">
                        </span>
                        {{-- <h2 class="sec-title">We're proud of our works</h2> --}}
                    </div>
                </div>
                <div class="col-12">
                    @php
                        // Only show filter tabs that contain projects.
                        $categories = \App\Models\SiteContent::lines('project_categories');
                        $ckTabs = array_intersect($categories, $projects->pluck('category')->all());
                    @endphp
                    @if(count($ckTabs) > 1)
                    <div class="project-filter-btn filter-menu indicator-active filter-menu-active">
                        <button data-filter="*" class="tab-btn active" type="button">@txt('archive_all')</button>
                        @foreach($ckTabs as $ckClass => $ckLabel)
                            <button data-filter=".cat{{ $ckClass }}" class="tab-btn" type="button">{{ $ckLabel }}</button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            <div class="row gy-30 gx-30 filter-active">
                @if($projects->isNotEmpty())
                    @foreach ($projects as $project)
                            <div class="col-xl-4 col-lg-6 filter-item @if(($category = array_search($project->category, $categories, true)) !== false) cat{{ $category }} @endif">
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
                                    <p class="ck-project-summary">{{ \Illuminate\Support\Str::words(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' $0 ', (string) $project->description))))), \App\Models\SiteContent::number('archive_words'), '…') }}</p>
                                @endif
                                <a wire:navigate href="/project-details/{{ $project->slug }}" class="ck-project-link">@txt('archive_button') <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach
                    
                @else
                <p class="text-center">@txt('archive_empty')</p>
                @endif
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
