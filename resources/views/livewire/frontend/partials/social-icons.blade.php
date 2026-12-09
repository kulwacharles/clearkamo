{{-- Social media pages as icons; $links comes from App\Support\Social::links(). --}}
<ul class="ckm-social-icons {{ $class ?? '' }}">
    @foreach($links as $key => [$name, $url])
        <li><a href="{{ $url }}" class="is-{{ $key }}" target="_blank" rel="noopener noreferrer" title="{{ $name }}" aria-label="{{ $name }} @txt('aria_newtab')"><x-social-icon :name="$key" :size="($class ?? '') === 'is-large' ? 22 : 17" /></a></li>
    @endforeach
</ul>
