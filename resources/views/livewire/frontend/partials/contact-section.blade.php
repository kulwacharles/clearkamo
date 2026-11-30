@php
    $phone = $contact->phone ?? '+255784872224';
    $email = $contact->email ?? 'info@clearkamo.com';
@endphp
<section class="ckm-section" id="contacts">
    <div class="ckm-wrap">
        <header><p class="ckm-eyebrow">05 // {{ \App\Models\SiteContent::text('contacts_eyebrow') }}</p><{{ $headingTag }} class="ckm-title">{{ \App\Models\SiteContent::text('contacts_title') }}</{{ $headingTag }}><p class="ckm-sub">{{ \App\Models\SiteContent::text('contacts_text') }}</p></header>
        <div class="ckm-contact">
            <div class="ckm-card">
                <h3>{{ \App\Models\SiteContent::text('office_title') }}</h3>
                <dl class="ckm-office">
                    <div><x-ck-icon name="pin" /><div><dt>Physical Address:</dt><dd>{{ trim($contact->physical_address ?? '') }}</dd></div></div>
                    <div><x-ck-icon name="mail" /><div><dt>Official Correspondence:</dt><dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd></div></div>
                    <div><x-ck-icon name="phone" /><div><dt>Direct Telephone &amp; WhatsApp:</dt><dd><a href="tel:{{ $phone }}">{{ $phone }}</a></dd></div></div>
                </dl>
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-block" x-data x-on:click.prevent="$dispatch('open-call')"><x-ck-icon name="calendar" /> {{ \App\Models\SiteContent::text('office_button') }}</a>
            </div>
            <div class="ckm-card ckm-card-lg">
                <h3>{{ \App\Models\SiteContent::text('inquiry_title') }}</h3>
                <p class="ckm-sub">{{ \App\Models\SiteContent::text('inquiry_text') }}</p>
                @livewire('frontend.inquiry-form', ['mode' => 'inquiry'], key('inquiry-form'))
            </div>
        </div>
    </div>
</section>
