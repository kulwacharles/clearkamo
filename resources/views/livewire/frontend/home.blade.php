<main class="ckm" id="top">
    <section class="ckm-hero">
        <div class="ckm-wrap">
            <p class="ckm-meta"><strong>Results for a better world</strong><i>·</i><span>Uptake Engineering</span><i>·</i><em>From insight to impact</em></p>
            <h1>Bridging strategy and execution for <span>measurable results</span>.</h1>
            <p class="ckm-lead">Strategies are often technically sound and funded, yet stall in delivery. CLEARKAMO is a strategy performance firm that strengthens how policy, systems, and delivery capacity convert into adoption, follow-through, and sustained results across East Africa.</p>
            <div class="ckm-actions">
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-lg" x-data x-on:click.prevent="$dispatch('open-call')">Book an Advisory Call <x-ck-icon name="arrow" /></a>
                <a href="#projects" class="ckm-btn ckm-btn-lg ckm-btn-dark">Explore {{ count($projects) }} Highlighted Projects <x-ck-icon name="chevron" /></a>
            </div>
            <div class="ckm-partners">
                <p>Trusted Delivery Partner for Governments, Development Banks &amp; Multilateral Programs</p>
                <ul>@foreach($partners as $partner)<li>{{ $partner }}</li>@endforeach</ul>
            </div>
        </div>
    </section>

    <section class="ckm-section" id="who-we-are">
        <div class="ckm-wrap">
            <header><p class="ckm-eyebrow">01 · Institutional Foundation</p><h2>Who we are</h2></header>
            <div class="ckm-card ckm-card-lg">
                <p class="ckm-statement">CLEARKAMO is a strategy performance firm that partners with governments, international development banks and organisations, corporates and NGOs to close the gap between strategic intent and execution. We strengthen how policy, systems and delivery capacity converts into adoption, follow-through and results.</p>
                <div class="ckm-rule">
                    <h3 class="ckm-label">Scope of Impact</h3>
                    <p>Our work spans <strong>health, water, sanitation, climate adaptation, agriculture, governance, and financial inclusion</strong> — from national policy architecture to everyday household decisions.</p>
                </div>
            </div>
            <div class="ckm-grid ckm-grid-3">
                @foreach([
                    ['target', 'Uptake Engineering', 'We make adoption, use, follow-through and sustained action explicit, testable and manageable across complex environments.'],
                    ['layers', 'Complementary by Design', 'We complement technical, policy, finance and delivery partners — we do not duplicate their role; we help their work perform.'],
                    ['globe', 'Lean Core, Specialist Network', 'We maintain an agile, high-calibre core team in Dar es Salaam, integrated with an active network of top-tier global specialists.'],
                ] as [$icon, $heading, $text])
                    <article class="ckm-card ckm-card-soft"><span class="ckm-iconbox"><x-ck-icon :name="$icon" size="20" /></span><h3>{{ $heading }}</h3><p>{{ $text }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ckm-section ckm-section-alt" id="services">
        <div class="ckm-wrap">
            <header><p class="ckm-eyebrow">02 · Advisory Capabilities</p><h2>Our Services</h2><p class="ckm-mono">From Insight to Impact</p></header>
            <div class="ckm-card ckm-card-lg">
                <h3 class="ckm-h3-lg">The Real-World Delivery Challenge</h3>
                <p>Strategies are often technically sound and funded, yet underperform in delivery. Organisations can control inputs and outputs far more easily than outcomes — and outcomes and results are controlled by the choices and daily actions of final customers and end-users, frontline teams, suppliers, regulators and many others.</p>
                <p><strong>CLEARKAMO was formed to solve this challenge and improve outcomes and results over time.</strong> Building on the foundation of Project CLEAR, we help to deliver execution performance — strengthening the decisions and systems that determine results under real-world conditions.</p>
            </div>
            <div class="ckm-grid ckm-grid-3">
                @foreach([
                    ['01 · Adoption Architecture', 'Strategic Design', 'Insights and engagement architecture to ensure strategies are built from the outset for real-world adoption.', ['Distilling stakeholder perspectives to inform strategy', 'Determining incentives & choice architecture', 'Designing for sustainable impact and scale']],
                    ['02 · Field Delivery', 'Implementation Support', 'Hands-on advisory, facilitation, and ground orchestration to turn blueprints into verified field performance.', ['Activation & partner coordination across districts', 'Monitoring, rapid feedback and agile adaptations', 'Quality assurance and intervention fidelity']],
                    ['03 · Momentum & Capacity', 'Embedded Support', 'Staff augmentation and operational management services to build and maintain execution momentum.', ['Specialized staff augmentation embedded in secretariats', 'Complex consortium and multi-donor management', 'Institutional learning, documentation and communications']],
                ] as [$tag, $heading, $text, $items])
                    <article class="ckm-card">
                        <p class="ckm-mono">{{ $tag }}</p><h3>{{ $heading }}</h3><p>{{ $text }}</p>
                        <ul class="ckm-checks ckm-rule">@foreach($items as $item)<li><x-ck-icon name="check" size="15" /><span>{{ $item }}</span></li>@endforeach</ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ckm-section" id="projects" x-data="{ filter: 'all' }">
        <div class="ckm-wrap">
            <div class="ckm-split">
                <header><p class="ckm-eyebrow">03 // Proven Track Record</p><h2>Projects</h2><p class="ckm-sub">Verified national campaigns, behavioral initiatives, and embedded advisory across health, WASH, and governance.</p></header>
                <div class="ckm-filters" role="group" aria-label="Filter projects">
                    <button type="button" x-on:click="filter = 'all'" x-bind:aria-pressed="filter === 'all'" aria-pressed="true">All ({{ count($projects) }})</button>
                    @foreach($filters as $key => $label)
                        <button type="button" x-on:click="filter = '{{ $key }}'" x-bind:aria-pressed="filter === '{{ $key }}'" aria-pressed="false">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
            <div class="ckm-grid ckm-grid-2">
                @foreach($projects as $project)
                    <article class="ckm-card ckm-project" x-show="filter === 'all' || filter === '{{ $project['category'] }}'">
                        <div class="ckm-project-top"><span class="ckm-mono">{{ $project['tag'] }}</span><span>{{ $project['client'] }}</span></div>
                        <h3>{{ $project['name'] }}</h3>
                        <div class="ckm-metric"><strong>{{ $project['metric'] }}</strong><span>{{ $project['metric_label'] }}</span></div>
                        <p>{{ $project['summary'] }}</p>
                        @isset($project['quote'])
                            <figure class="ckm-quote"><x-ck-icon name="quote" /><blockquote>“{{ $project['quote'] }}”</blockquote><figcaption>— {{ $project['quote_author'] }}</figcaption></figure>
                        @else
                            <p class="ckm-impact ckm-rule"><strong>Strategic Impact:</strong> {{ $project['impact'] }}</p>
                        @endisset
                        <div class="ckm-project-foot">
                            <a href="{{ route('business-inquiry') }}" data-topic="{{ $project['name'] }}" x-on:click.prevent="$dispatch('open-call', { topic: $el.dataset.topic })">Inquire about this model <x-ck-icon name="arrow" size="14" /></a>
                            <span>Tanzania Delivery</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ckm-section ckm-section-alt" id="resources">
        <div class="ckm-wrap">
            <div class="ckm-split">
                <header><p class="ckm-eyebrow">04 // Evidence &amp; Policy Insights</p><h2>Resources</h2><p class="ckm-sub">Downloadable national sanitation handbooks, emergency pandemic blueprints, and peer-reviewed behavioral research notes.</p></header>
                <p class="ckm-sub">{{ $publications->count() }} Official Knowledge Products Available</p>
            </div>
            <div class="ckm-grid ckm-grid-3">
                @foreach($publications as $publication)
                    @php
                        $meta = $publicationMeta[$publication->slug] ?? [];
                    @endphp
                    <article class="ckm-card ckm-pub">
                        <div class="ckm-project-top"><span class="ckm-mono">{{ $meta['year'] ?? '' }}</span>@isset($meta['type'])<span class="ckm-tag">{{ $meta['type'] }}</span>@endisset</div>
                        <h3>{{ trim(preg_replace('/\s*\(\d{4}\)\s*$/', '', $publication->title)) }}</h3>
                        @isset($meta['organization'])<p class="ckm-sub">{{ $meta['organization'] }}</p>@endisset
                        @isset($meta['description'])<p>{{ $meta['description'] }}</p>@endisset
                        @if(filled($publication->link))
                            <a class="ckm-btn ckm-btn-block ckm-btn-quiet" href="{{ $publication->link }}" target="_blank" rel="noopener noreferrer" aria-label="View document: {{ $publication->title }} (opens in a new tab)"><x-ck-icon name="download" size="14" /> View &amp; Download Document</a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('livewire.frontend.partials.contact-section', ['headingTag' => 'h2'])
</main>
