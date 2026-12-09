{{-- Partner logos in grey, or the name when there is no logo or names are chosen. --}}
@foreach($logos as $logo)
    @php($src = $text('logos_style') === 'names' ? null : $photo($logo->image))
    @php($inner = $src ? '<img src="'.e($src).'" alt="'.e($copy ? '' : $logo->name).'"'.($text('logos_layout') === 'slide' ? '' : ' loading="lazy"').'>' : '<span class="ckm-logo-name">'.e($logo->name).'</span>')
    <li @class(['is-name' => ! $src])>@if(preg_match('~^https?://~', (string) $logo->url))<a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer" @if($copy) tabindex="-1" @endif>{!! $inner !!}</a>@else{!! $inner !!}@endif</li>
@endforeach
