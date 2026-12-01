@php
    $share = url()->current();
    $paragraphs = fn (?string $body) => array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $body)));
    $figures = array_values(array_filter($page['results'], fn ($row) => $row[0] !== null));
    $sentences = array_values(array_filter($page['results'], fn ($row) => $row[0] === null));
    if ($page['metric']) {
        array_unshift($figures, [$page['metric'], $page['metric_label']]);
    }
@endphp
<main class="ckm ckm-pp">
    <header @class(['ckm-pp-hero', 'has-photo' => $page['image']])>
        @if($page['image'])<img class="ckm-pp-bg" src="{{ $page['image'] }}" alt="" fetchpriority="high">@endif
        <div class="ckm-wrap">
            <a class="ckm-pp-back" href="{{ $page['back'] }}"><x-ck-icon name="back" size="14" /> @txt('project_back')</a>
            @if($page['eyebrow'])<p class="ckm-eyebrow">{{ $page['eyebrow'] }}</p>@endif
            <h1>{{ $page['title'] }}</h1>
            @if($page['summary'])<p class="ckm-lead">{{ $page['summary'] }}</p>@endif
            <div class="ckm-actions">
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-lg" data-topic="{{ $page['title'] }}" x-data x-on:click.prevent="$dispatch('open-call', { topic: $el.dataset.topic })">@txt('project_inquire') <x-ck-icon name="arrow" /></a>
                @include('livewire.frontend.partials.edit-link', ['url' => $edit])
            </div>
            @if($page['image'] && $page['caption'])<p class="ckm-pp-caption">{{ $page['caption'] }}</p>@endif
        </div>
    </header>

    @if($figures)
        <section class="ckm-pp-figures" aria-label="@txt('project_results')">
            <div class="ckm-wrap"><dl>@foreach($figures as [$figure, $meaning])<div><dt>{{ $meaning }}</dt><dd>{{ $figure }}</dd></div>@endforeach</dl></div>
        </section>
    @endif

    <div class="ckm-wrap ckm-pp-layout">
        <div class="ckm-pp-main">
            @if($page['details'])
                <section><h2>@txt('project_overview')</h2><div class="ckm-prose">{!! $page['details'] !!}</div></section>
            @elseif($page['image'] && ! $page['challenge'] && ! $page['approach'])
                <figure class="ckm-pp-photo"><img src="{{ $page['image'] }}" alt="" loading="lazy">@if($page['caption'])<figcaption>{{ $page['caption'] }}</figcaption>@endif</figure>
            @endif
            @foreach(['challenge' => 'project_challenge', 'approach' => 'project_approach'] as $part => $heading)
                @if($page[$part])
                    <section><h2>{{ \App\Models\SiteContent::text($heading) }}</h2><div class="ckm-prose">@foreach($paragraphs($page[$part]) as $paragraph)<p>{!! nl2br(e($paragraph)) !!}</p>@endforeach</div></section>
                @endif
            @endforeach
            @if($sentences)
                <section><h2>@txt('project_results')</h2><ul class="ckm-checks ckm-pp-results">@foreach($sentences as [, $sentence])<li><x-ck-icon name="check" size="18" /><span>{{ $sentence }}</span></li>@endforeach</ul></section>
            @endif
            @if($page['impact'])
                <section class="ckm-pp-impact"><h2>@txt('project_impact')</h2><p>{{ $page['impact'] }}</p></section>
            @endif
            @if($page['quote'])
                <figure class="ckm-quote ckm-pp-quote"><x-ck-icon name="quote" size="26" /><blockquote>“{{ $page['quote'] }}”</blockquote>@if($page['quote_author'])<figcaption>— {{ $page['quote_author'] }}</figcaption>@endif</figure>
            @endif
            @if($page['gallery']->isNotEmpty())
                <section><h2>@txt('project_gallery')</h2>
                    <div class="ckm-gallery">@foreach($page['gallery'] as $photo)<figure><a href="{{ $photo['large'] }}" target="_blank" rel="noopener"><img src="{{ $photo['small'] }}" alt="{{ $photo['caption'] ?: $page['title'] }}" loading="lazy"></a>@if($photo['caption'])<figcaption>{{ $photo['caption'] }}</figcaption>@endif</figure>@endforeach</div>
                </section>
            @endif
        </div>
        <aside class="ckm-pp-side">
            @if($page['facts'])
                <div class="ckm-card">
                    <h2 class="ckm-label">@txt('project_box')</h2>
                    <dl class="ckm-pp-facts">@foreach($page['facts'] as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>
                </div>
            @endif
            <div class="ckm-card">
                <p>@txt('project_inquire_text')</p>
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-block" data-topic="{{ $page['title'] }}" x-data x-on:click.prevent="$dispatch('open-call', { topic: $el.dataset.topic })"><x-ck-icon name="calendar" /> @txt('project_inquire')</a>
            </div>
            <div class="ckm-card ckm-pp-share" x-data="{ copied: false }">
                <h2 class="ckm-label">@txt('project_share')</h2>
                <p>
                    <a href="https://wa.me/?text={{ rawurlencode($page['title'].' '.$share) }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ rawurlencode($share) }}" target="_blank" rel="noopener noreferrer">{{ \App\Models\SiteContent::text('social_linkedin') }}</a>
                    <button type="button" data-copy="@txt('project_copy')" data-done="@txt('project_copied')" x-on:click="navigator.clipboard?.writeText(location.href).then(() => { copied = true; setTimeout(() => copied = false, 2500) })"><x-ck-icon name="link" size="14" /> <span aria-live="polite" x-text="copied ? $root.querySelector('[data-done]').dataset.done : $root.querySelector('[data-copy]').dataset.copy">@txt('project_copy')</span></button>
                </p>
            </div>
        </aside>
    </div>

    @if($page['related']->isNotEmpty())
        <section class="ckm-section ckm-section-alt">
            <div class="ckm-wrap">
                <header><h2>@txt('project_related')</h2></header>
                <div class="ckm-grid ckm-grid-3">
                    @foreach($page['related'] as $other)
                        <article class="ckm-card ckm-project">
                            @if($other['image'])<figure class="ckm-photo"><img src="{{ $other['image'] }}" alt="" loading="lazy"></figure>@endif
                            <p class="ckm-mono">{{ $other['label'] }}</p>
                            <h3><a class="ckm-stretch" href="{{ $other['url'] }}">{{ $other['title'] }}</a></h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</main>
