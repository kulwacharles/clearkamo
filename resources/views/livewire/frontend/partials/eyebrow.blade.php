{{-- Small heading above a section; hidden when both parts are empty. --}}
@php($eyebrow = trim(\App\Models\SiteContent::text($number).' '.\App\Models\SiteContent::text($eyebrow)))
@if($eyebrow !== '')<p class="ckm-eyebrow">{{ $eyebrow }}</p>@endif
