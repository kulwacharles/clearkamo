<div>
    <x-page-banner :title="\App\Models\SiteContent::text('search_title')" :crumb="\App\Models\SiteContent::text('search_crumb')" />
    <div class="ckm">
        <section class="ckm-section">
            <div class="ckm-wrap ckm-results">
                <form class="ckm-search-top ckm-results-form" role="search" wire:submit="runSearch">
                    <x-ck-icon name="search" size="20" />
                    <input type="search" placeholder="@txt('search_hint')" aria-label="@txt('search_hint')" maxlength="100" wire:model.live.debounce.300ms="q">
                </form>
                <div class="ckm-split"><h2>{{ \App\Models\SiteContent::text('search_heading', ['query' => $q]) }}</h2><p class="ckm-sub" role="status">{{ \App\Models\SiteContent::text('search_count', ['count' => count($results)]) }}</p></div>
                @forelse($results as $result)
                    <article class="ckm-card ckm-result" wire:key="result-{{ $loop->index }}-{{ md5($result['url'].$result['title']) }}">
                        <div class="ckm-project-top"><span class="ckm-hit-type">{{ $result['type'] }}</span><span>{{ $result['updated_at'] }}</span></div>
                        <h3><a class="ckm-stretch" href="{{ $result['url'] }}">{{ \App\Support\Highlight::mark($result['title'], $q) }}</a></h3>
                        @if($result['snippet'])<p>{{ \App\Support\Highlight::mark($result['snippet'], $q) }}</p>@endif
                        <p class="ckm-result-open" aria-hidden="true">@txt('search_open') <x-ck-icon name="arrow" size="14" /></p>
                    </article>
                @empty
                    <p class="ckm-card">@txt('search_empty')</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
