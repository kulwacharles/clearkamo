@php
    $typed = \Illuminate\Support\Str::length(trim($query)) >= 2;
    $text = fn (string $key, array $with = []) => \App\Models\SiteContent::text($key, $with);
    $pages = ['/#who-we-are' => $text('who_title'), '/#services' => $text('services_title'), route('projects') => $text('archive_title'), route('publications') => $text('pub_title'), route('news-and-update') => $text('news_page_title'), '/contact-us' => $text('contacts_title')];
@endphp
<div class="ckm ckm-search" x-data="{
        shown: false, at: -1,
        hits() { return [...this.$refs.list.querySelectorAll('[data-hit]')] },
        start() { this.shown = true; this.at = -1; this.$nextTick(() => this.$refs.input.focus()) },
        step(by) { const n = this.hits().length; if (n) { this.at = (this.at + by + n) % n; this.$nextTick(() => this.hits()[this.at]?.scrollIntoView({ block: 'nearest' })) } },
        go() { const hit = this.hits()[this.at]; hit ? hit.click() : this.$wire.search() },
    }" x-on:open-search.window="start()" x-on:keydown.window="if (($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); start() }" x-on:keydown.escape.window="shown = false" x-effect="document.documentElement.classList.toggle('ckm-modal-open', shown)" x-show="shown" x-cloak style="display:none" x-on:click.self="shown = false">
    <div class="ckm-search-box" role="dialog" aria-modal="true" aria-label="@txt('search_title')" x-trap="shown">
        <form class="ckm-search-top" role="search" x-on:submit.prevent="go()">
            <x-ck-icon name="search" size="20" />
            <input type="search" x-ref="input" wire:model.live.debounce.250ms="query" placeholder="@txt('search_hint')" aria-label="@txt('search_hint')" autocomplete="off" maxlength="100" role="combobox" aria-expanded="true" aria-controls="ckm-hits" x-bind:aria-activedescendant="at >= 0 ? 'ckm-hit-' + at : null" x-on:input="at = -1" x-on:keydown.arrow-down.prevent="step(1)" x-on:keydown.arrow-up.prevent="step(-1)">
            <span class="ckm-search-busy" wire:loading.delay.short wire:target="query" role="status">@txt('search_busy')</span>
            <button type="button" aria-label="@txt('aria_close')" x-on:click="shown = false"><x-ck-icon name="x" size="18" /></button>
        </form>
        <div class="ckm-search-list" id="ckm-hits" role="listbox" aria-label="@txt('search_crumb')" x-ref="list">
            @if(! $typed)
                <p class="ckm-label">@txt('search_type_more')</p>
                @foreach($pages as $url => $label)
                    <a class="ckm-hit is-page" data-hit role="option" id="ckm-hit-{{ $loop->index }}" href="{{ $url }}" wire:key="page-{{ $loop->index }}" x-bind:aria-selected="at === {{ $loop->index }}" x-on:mouseenter="at = {{ $loop->index }}" x-on:click="shown = false"><span>{{ $label }}</span><x-ck-icon name="arrow" size="14" /></a>
                @endforeach
            @else
                @forelse($suggestions as $hit)
                    <a class="ckm-hit" data-hit role="option" id="ckm-hit-{{ $loop->index }}" href="{{ $hit['url'] }}" wire:key="hit-{{ $loop->index }}-{{ md5($hit['url'].$hit['title']) }}" x-bind:aria-selected="at === {{ $loop->index }}" x-on:mouseenter="at = {{ $loop->index }}" x-on:click="if (! $event.ctrlKey && ! $event.metaKey) { $event.preventDefault(); $wire.open({{ $loop->index }}) }">
                        <span class="ckm-hit-type">{{ $hit['type'] }}</span>
                        <span class="ckm-hit-text"><strong>{{ \App\Support\Highlight::mark($hit['title'], $query) }}</strong>@if($hit['snippet'])<small>{{ \App\Support\Highlight::mark($hit['snippet'], $query) }}</small>@endif</span>
                    </a>
                @empty
                    <p class="ckm-search-none" wire:loading.remove wire:target="query">@txt('search_empty')</p>
                @endforelse
                @if($suggestions)<a class="ckm-hit is-all" data-hit role="option" id="ckm-hit-{{ count($suggestions) }}" href="{{ route('search.results', ['q' => $query]) }}" wire:key="all" x-bind:aria-selected="at === {{ count($suggestions) }}" x-on:mouseenter="at = {{ count($suggestions) }}">{{ $text('search_all', ['query' => $query]) }} <x-ck-icon name="arrow" size="14" /></a>@endif
            @endif
        </div>
        <p class="ckm-search-keys" aria-hidden="true"><kbd>↑</kbd><kbd>↓</kbd> <kbd>Enter</kbd> <kbd>Esc</kbd></p>
    </div>
</div>
