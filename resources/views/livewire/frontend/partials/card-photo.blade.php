@if($cardPhoto = \App\Support\Photo::url($item->image))
    <figure class="ckm-photo"><img src="{{ $cardPhoto }}" alt="" loading="lazy">@if($item->image_caption)<figcaption>{{ $item->image_caption }}</figcaption>@endif</figure>
@endif
