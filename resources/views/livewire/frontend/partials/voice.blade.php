<figure class="ckm-card ckm-card-lg ckm-voice">
    @if($quote['face'])<img src="{{ $quote['face'] }}" alt="" loading="lazy">@endif
    <div><blockquote>“{{ $quote['quote'] }}”</blockquote><figcaption><strong>{{ $quote['name'] }}</strong>@if($quote['position'])<br>{{ $quote['position'] }}@endif</figcaption>@unless($copy)@include('livewire.frontend.partials.edit-link', ['url' => $quote['edit']])@endunless</div>
</figure>
