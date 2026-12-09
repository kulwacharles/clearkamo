@php
    $phone = $contact?->phone;
    $email = $contact?->email;
@endphp
<section class="ckm-section" id="contacts">
    <div class="ckm-wrap">
        @include('livewire.frontend.partials.edit-section', ['section' => 'contact'])
        <header>@include('livewire.frontend.partials.eyebrow', ['number' => 'contacts_number', 'eyebrow' => 'contacts_eyebrow'])<{{ $headingTag }} class="ckm-title">{{ \App\Models\SiteContent::text('contacts_title') }}</{{ $headingTag }}><p class="ckm-sub">{{ \App\Models\SiteContent::text('contacts_text') }}</p></header>
        <div class="ckm-contact">
            <div class="ckm-card">
                <h3>{{ \App\Models\SiteContent::text('office_title') }}</h3>
                <dl class="ckm-office">
                    <div><x-ck-icon name="pin" /><div><dt>@txt('address_label')</dt><dd>{{ trim($contact?->physical_address ?? '') }}@if($contact?->extra_1)<br>{{ $contact->extra_1 }}@endif</dd></div></div>
                    @if($email)<div><x-ck-icon name="mail" /><div><dt>@txt('email_label')</dt><dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd></div></div>@endif
                    @if($phone)<div><x-ck-icon name="phone" /><div><dt>@txt('phone_label')</dt><dd><a href="tel:{{ $phone }}">{{ $phone }}</a></dd></div></div>@endif
                </dl>
                <a href="{{ route('business-inquiry') }}" class="ckm-btn ckm-btn-block" x-data x-on:click.prevent="$dispatch('open-call')"><x-ck-icon name="calendar" /> {{ \App\Models\SiteContent::text('office_button') }}</a>
                @if(\App\Support\Tawk::mode() !== 'off' && \App\Models\SiteContent::text('chat_button'))
                    <button type="button" class="ckm-btn ckm-btn-block ckm-btn-dark ckm-chatbtn" x-data x-on:click="$dispatch('open-chat')"><x-ck-icon name="chat" /> @txt('chat_button')</button>
                @endif
            </div>
            <div class="ckm-card ckm-card-lg">
                <h3>{{ \App\Models\SiteContent::text('inquiry_title') }}</h3>
                <p class="ckm-sub">{{ \App\Models\SiteContent::text('inquiry_text') }}</p>
                @livewire('frontend.inquiry-form', ['mode' => 'inquiry'], key('inquiry-form'))
            </div>
        </div>
        @if($headingTag === 'h1' && \App\Models\SiteContent::enabled('show_map') && preg_match('~https://www\.google\.com/maps/embed\?[^"\s<>]+~', html_entity_decode((string) $contact?->map), $map))
            <div class="ckm-map"><h3>@txt('map_title')</h3><iframe src="{{ $map[0] }}" title="@txt('map_title')" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
        @endif
    </div>
</section>
