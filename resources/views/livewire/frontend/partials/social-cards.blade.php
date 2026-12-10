{{-- News & Updates: one card per social media page, from App\Support\Social::cards().
     A blurred photo fills the card, tinted with the brand colour; the logo sits in front. --}}
<ul class="ckm-social-cards">
    @foreach($cards as $key => [$name, $url, $photo, $post])
        <li>
            <a href="{{ $url }}" class="ckm-social-card is-{{ $key }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $name }} @txt('aria_newtab')">
                @if($photo)<img class="ckm-social-card-bg" src="{{ $photo }}" alt="" loading="lazy" decoding="async">@endif
                <span class="ckm-social-card-logo"><x-social-icon :name="$key" :size="34" /></span>
                <span class="ckm-social-card-body">
                    <strong>{{ $name }}</strong>
                    <span>{{ $post !== '' ? $post : str_replace(':name', $name, \App\Models\SiteContent::text('news_card_follow')) }}</span>
                    <em>@txt('news_card_open') <x-ck-icon name="arrow" size="13" /></em>
                </span>
            </a>
        </li>
    @endforeach
</ul>
