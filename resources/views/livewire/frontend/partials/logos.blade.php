@foreach($logos as $logo)
    <li>@if(preg_match('~^https?://~', (string) $logo->url))<a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer" @if($copy) tabindex="-1" @endif><img src="{{ $photo($logo->image) }}" alt="{{ $copy ? '' : $logo->name }}" @unless($text('logos_layout') === 'slide') loading="lazy" @endunless></a>@else<img src="{{ $photo($logo->image) }}" alt="{{ $copy ? '' : $logo->name }}" @unless($text('logos_layout') === 'slide') loading="lazy" @endunless>@endif</li>
@endforeach
