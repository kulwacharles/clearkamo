@php
    $phone = $contact->phone ?? '+255784872224';
    $email = $contact->email ?? 'info@clearkamo.com';
    $text = fn (string $key) => \App\Models\SiteContent::text($key);
    $logoUrl = \App\Support\Photo::url($logo);
    $socials = array_filter(['Facebook' => $contact?->facebook, 'X (Twitter)' => $contact?->twitter, 'LinkedIn' => $contact?->linkedin, 'Instagram' => $contact?->instagram, 'YouTube' => $contact?->youtube]);
@endphp
<footer class="ckm ckm-footer">
    <div class="ckm-wrap">
        <div class="ckm-footer-grid">
            <div>
                <a href="/" class="ckm-brand">@if($logoUrl)<img class="ckm-logo" src="{{ $logoUrl }}" alt="ClearKamo home">@else<span class="ckm-mark" aria-hidden="true">CK</span><span class="ckm-word">CLEAR<b>KAMO</b></span>@endif</a>
                <p>{{ $text('footer_text') }}</p>
                <p class="ckm-footer-mono">@foreach(\App\Models\SiteContent::lines('footer_lines') as $line){{ $line }}<br>@endforeach</p>
            </div>
            <nav aria-label="Footer navigation">
                <h2>Quick Navigation</h2>
                <ul>
                    <li><a href="/#who-we-are">{{ $text('who_title') }}</a></li>
                    <li><a href="/#services">{{ $text('services_title') }}</a></li>
                    <li><a href="/#projects">{{ $text('projects_title') }}</a></li>
                    <li><a href="/#resources">{{ $text('resources_title') }}</a></li>
                    <li><a href="/#contacts">{{ $text('contacts_title') }}</a></li>
                    <li><a href="{{ route('projects') }}">Project Archive</a></li>
                    <li><a href="{{ route('news-and-update') }}">News &amp; Updates</a></li>
                    <li><a href="{{ route('vacancies') }}">Vacancies</a></li>
                </ul>
            </nav>
            <div>
                <h2>Offerings</h2>
                <ul>
                    @foreach(\App\Models\SiteContent::lines('footer_offerings') as $offering)<li><a href="/#services">{{ $offering }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <h2>{{ $text('office_title') }}</h2>
                <p class="ckm-footer-contact">{{ $text('footer_office') }}<br><a href="mailto:{{ $email }}">{{ $email }}</a><br><a href="tel:{{ $phone }}">{{ $phone }}</a></p>
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-block ckm-btn-sm" x-data x-on:click.prevent="$dispatch('open-call')">{{ $text('cta_label') }}</a>
                @if($socials)<p class="ckm-socials">@foreach($socials as $name => $url)<a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $name }}</a>@endforeach</p>@endif
            </div>
        </div>
        <div class="ckm-legal">
            <p>© {{ date('Y') }} {{ $text('footer_legal') }}</p>
            <p>@foreach(\App\Models\SiteContent::pairs('footer_policies') as [$name, $link])@if(! $loop->first)<i>·</i>@endif @if(preg_match('~^(https?://|/)~', $link))<a href="{{ $link }}">{{ $name }}</a>@else{{ $name }}@endif @endforeach</p>
        </div>
    </div>
</footer>
