@php
    $text = fn (string $key) => \App\Models\SiteContent::text($key);
    $lines = fn (string $key) => \App\Models\SiteContent::lines($key);
    $photo = fn ($path, int $width = 640) => \App\Support\Photo::url($path, $width);
    $plain = fn ($html, int $words) => \Illuminate\Support\Str::words(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html))))), $words, '…');
    $wideWho = $photo($who?->image_path, 1600);
    $smallWho = $photo($who?->secondary_image_path);
@endphp
<main class="ckm" id="top">
    <section class="ckm-hero" x-data="{ at: 0, total: {{ $heroPhotos->count() }}, playing: ! matchMedia('(prefers-reduced-motion: reduce)').matches, timer: null, init() { this.timer = setInterval(() => { if (this.playing && this.total > 1) this.at = (this.at + 1) % this.total }, {{ (int) (1000 * (float) $text('hero_seconds')) }}) }, destroy() { clearInterval(this.timer) } }">
        @if($heroPhotos->isNotEmpty())
            <div class="ckm-hero-photos" aria-hidden="true">
                @foreach($heroPhotos as $url)
                    <img src="{{ $url }}" alt="" @if($loop->first) class="is-on" fetchpriority="high" @else loading="lazy" @endif x-bind:class="at === {{ $loop->index }} ? 'is-on' : ''">
                @endforeach
            </div>
        @endif
        <div class="ckm-wrap">
            @include('livewire.frontend.partials.edit-section', ['section' => 'hero'])
            @if($lines('hero_phrases'))<p class="ckm-meta">@foreach($lines('hero_phrases') as $phrase)@unless($loop->first)<i>·</i>@endunless<strong>{{ $phrase }}</strong> @endforeach</p>@endif
            <h1>{{ $text('hero_title') }} <span>{{ $text('hero_highlight') }}</span>@txt('hero_end')</h1>
            <p class="ckm-lead">{{ $text('hero_text') }}</p>
            <div class="ckm-actions">
                @if($text('hero_primary'))<a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-lg" x-on:click.prevent="$dispatch('open-call')">{{ $text('hero_primary') }} <x-ck-icon name="arrow" /></a>@endif
                @if($text('hero_secondary'))<a href="#projects" @class(['ckm-btn ckm-btn-lg', 'ckm-btn-dark' => (bool) $text('hero_primary')])>{{ $text('hero_secondary') }} <x-ck-icon name="chevron" /></a>@endif
            </div>
            @if($text('partners_title') || $lines('partners'))
                <div class="ckm-partners">
                    @if($text('partners_title'))<p>{{ $text('partners_title') }}</p>@endif
                    @if($lines('partners'))<ul>@foreach($lines('partners') as $partner)<li>{{ $partner }}</li>@endforeach</ul>@endif
                </div>
            @endif
        </div>
        @if($heroPhotos->count() > 1)
            <button type="button" class="ckm-pause" x-on:click="playing = ! playing" x-text="playing ? $el.dataset.pause : $el.dataset.play" data-pause="@txt('hero_pause')" data-play="@txt('hero_play')">@txt('hero_pause')</button>
        @endif
    </section>

    @if($logos->isNotEmpty())
        <section @class(['ckm-logos', 'is-names' => $text('logos_style') === 'names']) aria-labelledby="logos-title">
            <div class="ckm-wrap">
                @include('livewire.frontend.partials.edit-section', ['section' => 'logos'])
            <h2 id="logos-title" class="ckm-label">{{ $text('logos_title') }}</h2>
                @if($text('logos_layout') === 'slide')
                    <div class="ckm-marquee" x-data="{ moving: true }" x-bind:class="moving || 'is-paused'" style="--marquee-time: {{ \App\Models\SiteContent::number('logos_speed') }}s">
                        <div class="ckm-marquee-track">
                            @foreach([false, true] as $copy)
                                <ul @if($copy) aria-hidden="true" @endif>@include('livewire.frontend.partials.logos', ['copy' => $copy])</ul>
                            @endforeach
                        </div>
                        <button type="button" class="ckm-marquee-pause" x-on:click="moving = ! moving" x-text="moving ? $el.dataset.pause : $el.dataset.play" data-pause="@txt('logos_pause')" data-play="@txt('logos_play')">@txt('logos_pause')</button>
                    </div>
                @else
                    <ul>@include('livewire.frontend.partials.logos', ['copy' => false])</ul>
                @endif
            </div>
        </section>
    @endif

    <section class="ckm-section" id="who-we-are">
        <div class="ckm-wrap">
            <header>@include('livewire.frontend.partials.edit-section', ['section' => 'who'])@include('livewire.frontend.partials.eyebrow', ['number' => 'who_number', 'eyebrow' => 'who_eyebrow'])<h2>{{ $text('who_title') }}</h2></header>
            <div @class(['ckm-who', 'has-photo' => $wideWho || $smallWho])>
                <div class="ckm-card ckm-card-lg">
                    <p class="ckm-statement">{{ $text('who_text') }}</p>
                    <div class="ckm-rule"><h3 class="ckm-label">{{ $text('who_scope_title') }}</h3><p>{{ $text('who_scope') }}</p></div>
                    @if($text('who_more'))<p><a href="{{ route('about-us') }}">{{ $text('who_more') }} <x-ck-icon name="arrow" size="14" /></a></p>@endif
                </div>
                @if($wideWho || $smallWho)
                    <div class="ckm-who-photos">
                        @if($smallWho)<img src="{{ $photo($who->secondary_image_path, 1600) }}" alt="@txt('who_photo_alt')" loading="lazy">@endif
                        @if($who->years_of_experience)<p class="ckm-years"><strong>{{ $who->years_of_experience }}</strong> @txt('years_label')</p>@endif
                    </div>
                @endif
            </div>
            <div class="ckm-grid ckm-grid-3">
                @foreach($principles as $principle)
                    <article class="ckm-card ckm-card-soft">@include('livewire.frontend.partials.card-photo', ['item' => $principle])<span class="ckm-iconbox"><x-ck-icon :name="$principle->icon ?: 'target'" size="20" /></span><h3>{{ $principle->title }}</h3>@include('livewire.frontend.partials.edit-link', ['url' => route('admin.content', ['type' => 'principle', 'edit' => $principle->id])])<p>{{ $principle->summary }}</p></article>
                @endforeach
            </div>
            @if($videoId)
                <div class="ckm-story" x-data="{ play: false }">
                    @if($wideWho)<img src="{{ $wideWho }}" alt="" loading="lazy">@endif
                    <button type="button" x-show="! play" x-on:click="play = true"><span class="ckm-play" aria-hidden="true">▶</span> {{ $text('story_title') }}</button>
                    <template x-if="play"><iframe src="https://www.youtube-nocookie.com/embed/{{ $videoId }}?autoplay=1&rel=0" title="{{ $text('story_title') }}" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></template>
                </div>
            @endif
        </div>
    </section>

    <section class="ckm-section ckm-section-alt" id="services">
        <div class="ckm-wrap">
            <header>@include('livewire.frontend.partials.edit-section', ['section' => 'services'])@include('livewire.frontend.partials.eyebrow', ['number' => 'services_number', 'eyebrow' => 'services_eyebrow'])<h2>{{ $text('services_title') }}</h2><p class="ckm-mono">{{ $text('services_sub') }}</p></header>
            <div class="ckm-card ckm-card-lg">
                <h3 class="ckm-h3-lg">{{ $text('challenge_title') }}</h3>
                <p>{{ $text('challenge_text') }}</p>
                <p><strong>{{ $text('challenge_lead') }}</strong> {{ $text('challenge_more') }}</p>
            </div>
            <div class="ckm-grid ckm-grid-3">
                @foreach($offerings as $offering)
                    <article class="ckm-card">
                        @include('livewire.frontend.partials.card-photo', ['item' => $offering])
                        @if($offering->tag)<p class="ckm-mono">{{ $offering->tag }}</p>@endif<h3>{{ $offering->title }}</h3>@include('livewire.frontend.partials.edit-link', ['url' => route('admin.content', ['type' => 'offering', 'edit' => $offering->id])])<p>{{ $offering->summary }}</p>
                        @if($offering->bulletLines())
                            <ul class="ckm-checks ckm-rule">@foreach($offering->bulletLines() as $bullet)<li><x-ck-icon name="check" size="15" /><span>{{ $bullet }}</span></li>@endforeach</ul>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ckm-section" id="projects" x-data="{ filter: 'all' }">
        <div class="ckm-wrap">
            <div class="ckm-split">
                <header>@include('livewire.frontend.partials.edit-section', ['section' => 'projects'])@include('livewire.frontend.partials.eyebrow', ['number' => 'projects_number', 'eyebrow' => 'projects_eyebrow'])<h2>{{ $text('projects_title') }}</h2><p class="ckm-sub">{{ $text('projects_text') }}</p></header>
                @if(count($filters) > 1)
                    <div class="ckm-filters" role="group" aria-label="@txt('aria_filter')">
                        <button type="button" x-on:click="filter = 'all'" x-bind:aria-pressed="filter === 'all'" aria-pressed="true">@txt('filter_all') ({{ $projects->count() }})</button>
                        @foreach($filters as $filter)
                            <button type="button" data-filter-name="{{ $filter }}" x-on:click="filter = $el.dataset.filterName" x-bind:aria-pressed="filter === $el.dataset.filterName" aria-pressed="false">{{ $filter }}</button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="ckm-grid ckm-grid-2">
                @foreach($projects as $project)
                    <article class="ckm-card ckm-project" data-category="{{ $project->category }}" x-show="filter === 'all' || filter === $el.dataset.category">
                        @include('livewire.frontend.partials.card-photo', ['item' => $project])
                        @if($project->tag || $project->client)<div class="ckm-project-top">@if($project->tag)<span class="ckm-mono">{{ $project->tag }}</span>@endif<span>{{ $project->client }}</span></div>@endif
                        <h3><a class="ckm-stretch" href="{{ route('project.highlight', $project->slug) }}">{{ $project->title }}</a></h3>@include('livewire.frontend.partials.edit-link', ['url' => route('admin.content', ['type' => 'project', 'edit' => $project->id])])
                        @if($project->metric)<div class="ckm-metric"><strong>{{ $project->metric }}</strong><span>{{ $project->metric_label }}</span></div>@endif
                        <p>{{ $project->summary }}</p>
                        @if($project->quote)
                            <figure class="ckm-quote"><x-ck-icon name="quote" /><blockquote>“{{ $project->quote }}”</blockquote><figcaption>— {{ $project->quote_author }}</figcaption></figure>
                        @elseif($project->impact)
                            <p class="ckm-impact ckm-rule"><strong>@txt('impact_label')</strong> {{ $project->impact }}</p>
                        @endif
                        <div class="ckm-project-foot">
                            <a href="{{ route('project.highlight', $project->slug) }}" aria-hidden="true" tabindex="-1"><strong>{{ $text('project_open') }}</strong> <x-ck-icon name="arrow" size="14" /></a>
                            <a href="{{ route('business-inquiry') }}" data-topic="{{ $project->title }}" x-on:click.prevent="$dispatch('open-call', { topic: $el.dataset.topic })">{{ $project->cta_label ?: $text('project_cta') }} <x-ck-icon name="arrow" size="14" /></a>
                            <span>{{ $project->note ?: $text('project_note') }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if($gallery->isNotEmpty())
        <section class="ckm-section" aria-labelledby="gallery-title">
            <div class="ckm-wrap">
                @include('livewire.frontend.partials.edit-section', ['section' => 'gallery'])
            <header><h2 id="gallery-title">{{ $text('gallery_title') }}</h2></header>
                <div class="ckm-gallery">@foreach($gallery as $image)<figure><img src="{{ $photo($image->image) }}" alt="{{ $image->caption ?: $text('gallery_alt') }}" loading="lazy">@if($image->caption)<figcaption>{{ $image->caption }}</figcaption>@endif</figure>@endforeach</div>
            </div>
        </section>
    @endif

    <section class="ckm-section ckm-section-alt" id="resources">
        <div class="ckm-wrap">
            <div class="ckm-split">
                <header>@include('livewire.frontend.partials.edit-section', ['section' => 'resources'])@include('livewire.frontend.partials.eyebrow', ['number' => 'resources_number', 'eyebrow' => 'resources_eyebrow'])<h2>{{ $text('resources_title') }}</h2><p class="ckm-sub">{{ $text('resources_text') }}</p></header>
                <p class="ckm-sub">{{ \App\Models\SiteContent::text('publications_count', ['count' => $publications->count()]) }}</p>
            </div>
            <div class="ckm-grid ckm-grid-3">
                @foreach($publications as $publication)
                    <article class="ckm-card ckm-pub">
                        @if($cover = $photo($publication->image))<div class="ckm-cover"><img src="{{ $cover }}" alt="" loading="lazy"></div>@endif
                        <div class="ckm-project-top"><span class="ckm-mono">{{ $publication->year }}</span>@if($publication->type)<span class="ckm-tag">{{ $publication->type }}</span>@endif</div>
                        <h3>{{ trim(preg_replace('/\s*\(\d{4}\)\s*$/', '', $publication->title)) }}</h3>@include('livewire.frontend.partials.edit-link', ['url' => route('admin.content', ['type' => 'publication', 'edit' => $publication->id])])
                        @if($publication->organization)<p class="ckm-sub">{{ $publication->organization }}</p>@endif
                        @if($publication->summary)<p>{{ $publication->summary }}</p>@endif
                        @if(preg_match('~^https?://~', (string) $publication->link))
                            <a class="ckm-btn ckm-btn-block ckm-btn-quiet" href="{{ $publication->link }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $text('resources_button') }}: {{ $publication->title }} @txt('aria_newtab')"><x-ck-icon name="download" size="14" /> {{ $text('resources_button') }}</a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if($testimonials->isNotEmpty() || $news->isNotEmpty() || $socials)
        <section class="ckm-section" id="testimonials">
            <div class="ckm-wrap">
                @if($testimonials->isNotEmpty())
                    @include('livewire.frontend.partials.edit-section', ['section' => 'testimonials'])
            <header><h2>{{ $text('testimonials_title') }}</h2></header>
                    @php
                        $quotes = $testimonials->map(fn ($testimonial) => ['quote' => $plain($testimonial->description, \App\Models\SiteContent::number('testimonial_words')), 'name' => $testimonial->name, 'position' => $testimonial->position, 'face' => \App\Models\SiteContent::enabled('testimonials_photos') ? $photo($testimonial->image) : null, 'edit' => route('admin.content', ['type' => 'testimony', 'edit' => $testimonial->id])]);
                    @endphp
                    @if($text('testimonials_layout') === 'slide' && $quotes->count() > 1)
                        <div class="ckm-marquee ckm-voices-slide" x-data="{ moving: true }" x-bind:class="moving || 'is-paused'" style="--marquee-time: {{ \App\Models\SiteContent::number('testimonials_speed') }}s">
                            <div class="ckm-marquee-track">
                                @foreach([false, true] as $copy)
                                    <ul @if($copy) aria-hidden="true" @endif>@foreach($quotes as $quote)<li>@include('livewire.frontend.partials.voice', ['quote' => $quote, 'copy' => $copy])</li>@endforeach</ul>
                                @endforeach
                            </div>
                            <button type="button" class="ckm-marquee-pause" x-on:click="moving = ! moving" x-text="moving ? $el.dataset.pause : $el.dataset.play" data-pause="@txt('testimonials_pause')" data-play="@txt('testimonials_play')">@txt('testimonials_pause')</button>
                        </div>
                    @else
                        <div @class(['ckm-grid ckm-voices', 'ckm-grid-2' => $quotes->count() > 1])>
                            @foreach($quotes as $quote)@include('livewire.frontend.partials.voice', ['quote' => $quote, 'copy' => false])@endforeach
                        </div>
                    @endif
                @endif
                @if($socials)
                    @include('livewire.frontend.partials.edit-section', ['section' => 'news'])
                    @if($text('news_social_style') === 'cards')
                    <div @class(['ckm-social', 'ckm-gap' => $testimonials->isNotEmpty()])>
                        <header><h2>{{ $text('news_title') }}</h2>@if($text('news_social_text'))<p class="ckm-sub">{{ $text('news_social_text') }}</p>@endif</header>
                        @include('livewire.frontend.partials.social-cards', ['cards' => $socials])
                    </div>
                    @else
                    {{-- Logos right beside the heading. --}}
                    <div @class(['ckm-card ckm-card-lg ckm-social is-inline', 'ckm-gap' => $testimonials->isNotEmpty()])>
                        <div class="ckm-social-head"><h2>{{ $text('news_title') }}</h2>@include('livewire.frontend.partials.social-icons', ['links' => $socials, 'class' => 'is-large'])</div>
                        @if($text('news_social_text'))<p class="ckm-sub">{{ $text('news_social_text') }}</p>@endif
                    </div>
                    @endif
                @elseif($news->isNotEmpty())
                    @include('livewire.frontend.partials.edit-section', ['section' => 'news'])
            <div @class(['ckm-split', 'ckm-gap' => $testimonials->isNotEmpty()])><header><h2>{{ $text('news_title') }}</h2></header><a href="{{ route('news-and-update') }}">@txt('news_all') <x-ck-icon name="arrow" size="14" /></a></div>
                    <div class="ckm-grid ckm-grid-{{ $news->count() === 2 ? 2 : 3 }}">
                        @foreach($news as $post)
                            <article class="ckm-card ckm-news">
                                @include('livewire.frontend.partials.card-photo', ['item' => $post])
                                <p class="ckm-mono">{{ $post->date()?->format('d M Y') }}</p>
                                <h3><a href="{{ route('news-and-updates.details', $post->slug) }}">{{ $post->title }}</a></h3>
                                <p>{{ $plain($post->description, \App\Models\SiteContent::number('news_words')) }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    @include('livewire.frontend.partials.contact-section', ['headingTag' => 'h2'])
</main>
