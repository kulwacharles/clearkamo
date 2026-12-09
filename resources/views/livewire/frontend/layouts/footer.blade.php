@php
    $phone = $contact?->phone;
    $email = $contact?->email;
    $text = fn (string $key) => \App\Models\SiteContent::text($key);
    $logoUrl = \App\Support\Photo::url($logo);
    $socials = array_filter([$text('social_facebook') => $contact?->facebook, $text('social_twitter') => $contact?->twitter, $text('social_linkedin') => $contact?->linkedin, $text('social_instagram') => $contact?->instagram, $text('social_youtube') => $contact?->youtube]);
    $policyFile = fn (int $number) => ($key = ['policy_file_1', 'policy_file_2', 'policy_file_3'][$number - 1] ?? null) ? \App\Models\SiteContent::text($key) : '';
@endphp
<footer class="ckm ckm-footer">
    <div class="ckm-wrap">
        <div @class(['ckm-footer-grid', 'has-related' => $related->isNotEmpty()])>
            <div>
                <a href="/" class="ckm-brand">@if($logoUrl)<img class="ckm-logo" src="{{ $logoUrl }}" alt="@txt('aria_home')">@else<span class="ckm-word">@txt('site_name')</span>@endif</a>
                <p>{{ $text('footer_text') }}</p>
                <p class="ckm-footer-mono">@foreach(\App\Models\SiteContent::lines('footer_lines') as $line){{ $line }}<br>@endforeach</p>
            </div>
            <nav aria-label="@txt('aria_footer')">
                <h2>@txt('footer_nav_title')</h2>
                <ul>
                    <li><a href="/#who-we-are">{{ $text('who_title') }}</a></li>
                    <li><a href="/#services">{{ $text('services_title') }}</a></li>
                    <li><a href="/#projects">{{ $text('projects_title') }}</a></li>
                    <li><a href="/#resources">{{ $text('resources_title') }}</a></li>
                    <li><a href="/#contacts">{{ $text('contacts_title') }}</a></li>
                    @foreach(['about-us' => $text('footer_about'), 'services' => $text('footer_services'), 'projects' => $text('footer_archive'), 'publications' => $text('footer_publications')] as $page => $label)@if($label)<li><a href="{{ route($page) }}">{{ $label }}</a></li>@endif @endforeach
                    <li><a href="{{ route('news-and-update') }}">@txt('footer_news')</a></li>
                    <li><a href="{{ route('vacancies') }}">@txt('footer_vacancies')</a></li>
                </ul>
            </nav>
            <div>
                <h2>@txt('footer_offerings_title')</h2>
                <ul>
                    @foreach(\App\Models\SiteContent::lines('footer_offerings') as $offering)<li><a href="/#services">{{ $offering }}</a></li>@endforeach
                </ul>
            </div>
            @if($related->isNotEmpty())
                <nav aria-label="{{ $text('related_title') }}">
                    <h2>{{ $text('related_title') }}</h2>
                    <ul>
                        @foreach($related as $link)<li><a href="{{ $link->url }}" @if($link->isExternal()) target="_blank" rel="noopener noreferrer" aria-label="{{ trim($link->title.' '.$text('aria_newtab')) }}" @endif>{{ $link->title }}</a></li>@endforeach
                    </ul>
                </nav>
            @endif
            <div>
                <h2>{{ $text('office_title') }}</h2>
                <p class="ckm-footer-contact">{{ $text('footer_office') }}@if($email)<br><a href="mailto:{{ $email }}">{{ $email }}</a>@endif @if($phone)<br><a href="tel:{{ $phone }}">{{ $phone }}</a>@endif</p>
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-block ckm-btn-sm" x-data x-on:click.prevent="$dispatch('open-call')">{{ $text('cta_label') }}</a>
                @if($socials)<p class="ckm-socials">@foreach($socials as $name => $url)<a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $name }}</a>@endforeach</p>@endif
            </div>
        </div>
        @include('livewire.frontend.partials.edit-section', ['section' => 'footer'])
        <div class="ckm-legal">
            <p>{{ \App\Models\SiteContent::text('footer_copyright', ['year' => date('Y')]) }} {{ $text('footer_legal') }}</p>
            <p>@foreach(\App\Models\SiteContent::pairs('footer_policies') as [$name, $link])@if(! $loop->first)<i>·</i>@endif @if(preg_match('~^(https?://|/)~', $link))<a href="{{ $link }}">{{ $name }}</a>@elseif(str_starts_with($policyFile($loop->iteration), 'documents/'))<a href="{{ asset('storage/'.$policyFile($loop->iteration)) }}" target="_blank" rel="noopener">{{ $name }}</a>@else{{ $name }}@endif @endforeach</p>
        </div>
    </div>
</footer>
