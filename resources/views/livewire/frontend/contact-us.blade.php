<div class="ckm">
    @include('livewire.frontend.partials.contact-section', ['headingTag' => 'h1'])
    @if(filled($contact?->map))
        <div class="ckm-map">{!! $contact->map !!}</div>
    @endif
</div>
