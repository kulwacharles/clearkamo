@php
    $categories = array_values(array_intersect(\App\Models\SiteContent::lines('project_categories'), $projects->pluck('category')->all()));
    $years = fn ($project) => collect([$project->start_date, $project->end_date])->filter()->map(fn ($date) => \Illuminate\Support\Carbon::parse($date)->year)->unique()->sort()->implode('–');
    $short = fn ($html) => \Illuminate\Support\Str::words(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html))))), \App\Models\SiteContent::number('archive_words'), '…');
@endphp
<div>
    <x-page-banner :title="\App\Models\SiteContent::text('archive_title')" :crumb="\App\Models\SiteContent::text('archive_title')" />
    <div class="ckm">
        <section class="ckm-section" x-data="{ filter: 'all' }">
            <div class="ckm-wrap">
                <div class="ckm-split">
                    <p class="ckm-eyebrow">@txt('archive_eyebrow')</p>
                    @if(count($categories) > 1)
                        <div class="ckm-filters" role="group" aria-label="@txt('aria_filter')">
                            <button type="button" x-on:click="filter = 'all'" x-bind:aria-pressed="filter === 'all'" aria-pressed="true">@txt('archive_all')</button>
                            @foreach($categories as $category)<button type="button" data-name="{{ $category }}" x-on:click="filter = $el.dataset.name" x-bind:aria-pressed="filter === $el.dataset.name" aria-pressed="false">{{ $category }}</button>@endforeach
                        </div>
                    @endif
                </div>
                @if($projects->isEmpty())<p>@txt('archive_empty')</p>@endif
                <div class="ckm-grid ckm-grid-3">
                    @foreach($projects as $project)
                        <article class="ckm-card ckm-project" wire:key="project-{{ $project->id }}" data-category="{{ $project->category }}" x-show="filter === 'all' || filter === $el.dataset.category">
                            @if($image = \App\Support\Photo::url($project->image))<figure class="ckm-photo"><img src="{{ $image }}" alt="" loading="lazy"></figure>@endif
                            <div class="ckm-project-top"><span class="ckm-mono">{{ $project->category }}</span><span>{{ $years($project) }}</span></div>
                            <h3><a class="ckm-stretch" href="{{ $project->slug ? route('project', $project->slug) : '#' }}">{{ $project->title }}</a></h3>
                            @if(! in_array(strtolower(trim(strip_tags((string) $project->description))), ['', 'null']))<p>{{ $short($project->description) }}</p>@endif
                            <div class="ckm-project-foot"><a href="{{ $project->slug ? route('project', $project->slug) : '#' }}" aria-hidden="true" tabindex="-1">@txt('archive_button') <x-ck-icon name="arrow" size="14" /></a><span>{{ $project->location }}</span></div>
                            @include('livewire.frontend.partials.edit-link', ['url' => route('admin.content', ['type' => 'projects', 'edit' => $project->id])])
                        </article>
                    @endforeach
                </div>
                <div class="th-pagination">{{ $projects->links() }}</div>
            </div>
        </section>
    </div>
</div>
