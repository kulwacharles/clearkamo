@php
    $photo = fn ($path, int $width = 640) => \App\Support\Photo::url($path, $width);
    $blocks = collect([['market_title', $who?->market_position_description, $who?->market_position_image_path], ['purpose_title', $who?->purpose_description, $who?->purpose_image_path]])->filter(fn ($block) => filled($block[1]));
@endphp
<div class="ckm">
    @if($part === 'top')
        @if($blocks->isNotEmpty())
            <section class="ckm-section"><div class="ckm-wrap"><div @class(['ckm-grid', 'ckm-grid-2' => $blocks->count() > 1])>
                @foreach($blocks as [$title, $body, $image])
                    <article class="ckm-card ckm-card-lg">@if($url = $photo($image, 1600))<figure class="ckm-photo"><img src="{{ $url }}" alt="" loading="lazy"></figure>@endif<h2 class="ckm-h3-lg">{{ \App\Models\SiteContent::text($title) }}</h2><p>{!! nl2br(e($body)) !!}</p></article>
                @endforeach
            </div></div></section>
        @endif
        @if($focusAreas->isNotEmpty())
            <section class="ckm-section" aria-label="@txt('focus_eyebrow')"><div class="ckm-wrap">
                <header><h2 class="ckm-eyebrow">@txt('focus_eyebrow')</h2></header>
                <div class="ckm-grid ckm-grid-3">
                    @foreach($focusAreas as $area)
                        <article class="ckm-card">@if($url = $photo($area->image))<figure class="ckm-photo"><img src="{{ $url }}" alt="" loading="lazy"></figure>@elseif($area->icon)<span class="ckm-iconbox"><i class="fas {{ $area->icon }}" aria-hidden="true"></i></span>@endif<h3>{{ $area->title }}</h3><p>{{ $area->summary }}</p>@if($area->details)<p class="ckm-sub">{{ $area->details }}</p>@endif</article>
                    @endforeach
                </div>
            </div></section>
        @endif
    @else
        @if($ceo?->team)
            <section class="ckm-section" aria-label="@txt('ceo_eyebrow')"><div class="ckm-wrap">
                <header><h2 class="ckm-eyebrow">@txt('ceo_eyebrow')</h2></header>
                <figure class="ckm-card ckm-card-lg ckm-voice">
                    @if($face = $photo($ceo->team->image))<img src="{{ $face }}" alt="" loading="lazy">@endif
                    <div><blockquote>“{{ trim($ceo->message) }}”</blockquote><figcaption><strong>{{ $ceo->team->name }}</strong><br>{{ $ceo->team->position }}</figcaption></div>
                </figure>
            </div></section>
        @endif
        @if($team->isNotEmpty())
            <section class="ckm-section" aria-label="@txt('team_eyebrow')"><div class="ckm-wrap">
                <header><h2 class="ckm-eyebrow">@txt('team_eyebrow')</h2></header>
                <div class="ckm-team">
                    @foreach($team as $member)
                        <article class="ckm-card">@if($face = $photo($member->image))<img src="{{ $face }}" alt="{{ $member->name }}" loading="lazy">@endif<h3>{{ $member->name }}</h3><p class="ckm-sub">{{ $member->position }}</p><a href="{{ route('team-details', $member->slug ?: $member->id) }}">@txt('team_button') <x-ck-icon name="arrow" size="14" /></a></article>
                    @endforeach
                </div>
            </div></section>
        @endif
    @endif
</div>
