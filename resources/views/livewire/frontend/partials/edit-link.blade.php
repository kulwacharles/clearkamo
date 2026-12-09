@if(auth()->check() && \App\Support\Access::allowsUrl($url))
    <a class="ckm-edit" href="{{ $url }}" target="_blank" rel="noopener">✎ {{ $label ?? 'Edit' }}</a>
@endif
