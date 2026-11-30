@php
    $phone = $contact->phone ?? '+255784872224';
    $email = $contact->email ?? 'info@clearkamo.com';
@endphp
<footer class="ckm ckm-footer">
    <div class="ckm-wrap">
        <div class="ckm-footer-grid">
            <div>
                <a href="/" class="ckm-brand"><span class="ckm-mark" aria-hidden="true">CK</span><span class="ckm-word">CLEAR<b>KAMO</b></span></a>
                <p>Strategy performance firm bridging strategic intent and execution across health, water, sanitation, and governance systems in East Africa.</p>
                <p class="ckm-footer-mono">Dar es Salaam, Tanzania<br>Since 2011 · Foundation of Project CLEAR</p>
            </div>
            <nav aria-label="Footer navigation">
                <h2>Quick Navigation</h2>
                <ul>
                    <li><a href="/#who-we-are">Who we are</a></li>
                    <li><a href="/#services">Our Services (Think–Do)</a></li>
                    <li><a href="/#projects">Projects ({{ count(config('clearkamo.projects')) }} Highlights)</a></li>
                    <li><a href="/#resources">Resources (Publications)</a></li>
                    <li><a href="/#contacts">Contacts &amp; Office</a></li>
                    <li><a href="{{ route('projects') }}">Project Archive</a></li>
                    <li><a href="{{ route('news-and-update') }}">News &amp; Updates</a></li>
                    <li><a href="{{ route('vacancies') }}">Vacancies</a></li>
                </ul>
            </nav>
            <div>
                <h2>Offerings</h2>
                <ul>
                    <li><a href="/#services">Strategic Design</a></li>
                    <li><a href="/#services">Implementation Support</a></li>
                    <li><a href="/#services">Embedded Support</a></li>
                    <li><a href="/#who-we-are">Uptake Engineering</a></li>
                </ul>
            </div>
            <div>
                <h2>Dar es Salaam Office</h2>
                <p class="ckm-footer-contact">Bahari Beach Kunduchi – Tegeta<br><a href="mailto:{{ $email }}">{{ $email }}</a><br><a href="tel:{{ $phone }}">{{ $phone }}</a></p>
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-block ckm-btn-sm" x-data x-on:click.prevent="$dispatch('open-call')">Book a Call</a>
            </div>
        </div>
        <div class="ckm-legal">
            <p>© {{ date('Y') }} CLEARKAMO. All rights reserved. Registered in Tanzania.</p>
            {{-- Plain text until these pages exist, so nobody clicks a dead link. --}}
            <p>Privacy Notice <i>·</i> Terms &amp; Advisory Conditions <i>·</i> Anti-Corruption &amp; Ethics</p>
        </div>
    </div>
</footer>
