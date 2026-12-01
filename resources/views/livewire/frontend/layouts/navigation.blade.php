@php
    $text = fn (string $key) => \App\Models\SiteContent::text($key);
    $links = ['who-we-are' => $text('who_title'), 'services' => $text('services_title'), 'projects' => $text('projects_title'), 'resources' => $text('resources_title'), 'contacts' => $text('contacts_title')];
    $logoUrl = \App\Support\Photo::url($logo);
    $current = match (true) {
        request()->is('about-us', 'team-details/*') => 'who-we-are',
        request()->is('services', 'service/*') => 'services',
        request()->is('projects', 'projects/*', 'project-details/*') => 'projects',
        request()->is('publications', 'publication/*', 'news-and-updates*') => 'resources',
        request()->is('contact-us', 'business-inquiry') => 'contacts',
        request()->routeIs('home') => 'who-we-are',
        default => '',
    };
@endphp
<header class="ckm ckm-header" x-data="{
        active: @js($current), open: false, frame: null,
        spy() {
            const ids = @js(array_keys($links)), line = window.scrollY + 220;
            const hit = ids.filter(id => { const el = document.getElementById(id); return el && el.offsetTop <= line }).pop();
            if (document.getElementById('top')) this.active = hit || 'who-we-are';
        }
    }" x-init="spy()" x-on:scroll.window.passive="cancelAnimationFrame(frame); frame = requestAnimationFrame(() => spy())" x-on:keydown.escape.window="open = false">
    <a href="/" class="ckm-brand">@if($logoUrl)<img class="ckm-logo" src="{{ $logoUrl }}" alt="@txt('aria_home')">@else<span class="ckm-word">@txt('site_name')</span>@endif<span class="ckm-tagline">{{ $text('brand_tagline') }}</span></a>
    <nav id="ckm-nav" aria-label="@txt('aria_nav')" x-bind:class="open && 'is-open'">
        @foreach($links as $id => $label)
            <a href="/#{{ $id }}" x-bind:class="active === '{{ $id }}' && 'is-active'" x-bind:aria-current="active === '{{ $id }}' ? 'true' : null" x-on:click="open = false">{{ $label }}</a>
        @endforeach
    </nav>
    <div class="ckm-header-actions">
        <button type="button" class="ckm-searchbtn" aria-haspopup="dialog" aria-label="@txt('search_button')" x-on:click="open = false; $dispatch('open-search')"><x-ck-icon name="search" size="17" /><span>@txt('search_button')</span><kbd aria-hidden="true">Ctrl K</kbd></button>
        <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-sm" x-on:click.prevent="$dispatch('open-call')"><x-ck-icon name="calendar" size="14" /> {{ $text('cta_label') }}</a>
        <button type="button" class="ckm-menu" aria-label="@txt('aria_menu')" aria-controls="ckm-nav" x-bind:aria-expanded="open" x-on:click="open = ! open"><x-ck-icon name="menu" size="22" /></button>
    </div>
</header>
