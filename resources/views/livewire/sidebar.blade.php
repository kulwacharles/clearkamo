<aside class="adm-sidebar" id="adm-sidebar" aria-label="Admin menu">
    <a class="adm-brand" wire:navigate href="{{ route('admin.dashboard') }}">
        @if($logo = \App\Support\Photo::url(\App\Models\About::value('logo'), 0))
            <img src="{{ $logo }}" alt="@txt('site_name')">
        @else
            <strong>@txt('site_name')</strong>
        @endif
        <span>Website administration</span>
    </a>
    <nav class="adm-nav">
        @foreach(\App\Support\AdminContent::menu() as $heading => $links)
            <div class="adm-nav-group">
                @if($heading)<p>{{ $heading }}</p>@endif
                <ul>
                    @foreach($links as $label => [$url, $icon])
                        <li><a wire:navigate href="{{ $url }}" @if(url()->current() === $url) aria-current="page" @endif><x-admin-icon :name="$icon" /><span>{{ $label }}</span></a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
    <p class="adm-copy">© {{ date('Y') }} @txt('site_name')</p>
</aside>
