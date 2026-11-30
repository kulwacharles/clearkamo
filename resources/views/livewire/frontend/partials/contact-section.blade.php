@php
    $phone = $contact->phone ?? '+255784872224';
    $email = $contact->email ?? 'info@clearkamo.com';
@endphp
<section class="ckm-section" id="contacts">
    <div class="ckm-wrap">
        <header><p class="ckm-eyebrow">05 // Direct Engagement</p><{{ $headingTag }} class="ckm-title">Contacts</{{ $headingTag }}><p class="ckm-sub">Connect with our advisory leadership in Dar es Salaam for program scoping, technical assistance, or RFP submissions.</p></header>
        <div class="ckm-contact">
            <div class="ckm-card">
                <h3>Dar es Salaam Headquarters</h3>
                <dl class="ckm-office">
                    <div><x-ck-icon name="pin" /><div><dt>Physical Address:</dt><dd>{{ trim($contact->physical_address ?? 'Dar es Salaam, Tanzania') }}</dd></div></div>
                    <div><x-ck-icon name="mail" /><div><dt>Official Correspondence:</dt><dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd></div></div>
                    <div><x-ck-icon name="phone" /><div><dt>Direct Telephone &amp; WhatsApp:</dt><dd><a href="tel:{{ $phone }}">{{ $phone }}</a></dd></div></div>
                </dl>
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-block" x-data x-on:click.prevent="$dispatch('open-call')"><x-ck-icon name="calendar" /> Book a Scoping Call Today</a>
            </div>
            <div class="ckm-card ckm-card-lg">
                <h3>Submit a Program Inquiry or RFP</h3>
                <p class="ckm-sub">Our partners review and respond to institutional inquiries within 24 business hours.</p>
                @livewire('frontend.inquiry-form', ['mode' => 'inquiry'], key('inquiry-form'))
            </div>
        </div>
    </div>
</section>
