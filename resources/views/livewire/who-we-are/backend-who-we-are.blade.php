<div class="col-12">
    <div class="adm-card adm-list-card mb-4">
        <div class="adm-card-head"><h3>Photos, years and video</h3><button type="button" class="btn btn-primary" wire:click="openDialog"><x-admin-icon name="pencil" size="14" /> Edit</button></div>
        <dl class="adm-dl">
            <div><dt>Years of experience</dt><dd>{{ $years_of_experience ?: '—' }}</dd></div>
            <div><dt>YouTube video</dt><dd>{{ $youtube_url ?: '—' }}</dd></div>
            <div class="is-wide"><dt>Market position</dt><dd>{{ $market_position_description ?: '—' }}</dd></div>
            <div class="is-wide"><dt>Our purpose</dt><dd>{{ $purpose_description ?: '—' }}</dd></div>
        </dl>
        <div class="adm-photos">
            <figure><figcaption>Beside the text</figcaption>@if($url = \App\Support\Photo::url($existingSecondaryImagePath))<img src="{{ $url }}" alt="" loading="lazy">@else<span class="text-muted">None</span>@endif</figure>
            <figure><figcaption>Behind the video</figcaption>@if($url = \App\Support\Photo::url($existingImagePath))<img src="{{ $url }}" alt="" loading="lazy">@else<span class="text-muted">None</span>@endif</figure>
            <figure><figcaption>Market position</figcaption>@if($url = \App\Support\Photo::url($existingMarketPositionImagePath))<img src="{{ $url }}" alt="" loading="lazy">@else<span class="text-muted">None</span>@endif</figure>
            <figure><figcaption>Our purpose</figcaption>@if($url = \App\Support\Photo::url($existingPurposeImagePath))<img src="{{ $url }}" alt="" loading="lazy">@else<span class="text-muted">None</span>@endif</figure>
        </div>
    </div>

    @livewire('admin.screen-texts', ['screen' => 'who-we-are'], key('texts'))

    @if($open)
        <x-admin-dialog title="Photos, years and video" description="Market position and purpose are hidden on the website while empty." submit="store" size="lg" wire:key="dialog">
            <div class="row">
            <div class="col-md-6 adm-field"><label class="form-label" for="i-years_of_experience">Years of experience</label><input class="form-control" type="number" id="i-years_of_experience" wire:model="years_of_experience">@error('years_of_experience')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6 adm-field"><label class="form-label" for="i-youtube_url">YouTube video link</label><input class="form-control" type="url" id="i-youtube_url" wire:model="youtube_url">@error('youtube_url')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-12 adm-field"><label class="form-label" for="i-market_position_description">Market position</label><textarea class="form-control" rows="4" id="i-market_position_description" wire:model="market_position_description"></textarea>@error('market_position_description')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-12 adm-field"><label class="form-label" for="i-purpose_description">Our purpose</label><textarea class="form-control" rows="4" id="i-purpose_description" wire:model="purpose_description"></textarea>@error('purpose_description')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6"><x-admin-photo label="Photo beside the text" model="secondary_image" :file="$secondary_image" :current="\App\Support\Photo::url($existingSecondaryImagePath)" /></div>
            <div class="col-md-6"><x-admin-photo label="Photo behind the video" model="image" :file="$image" :current="\App\Support\Photo::url($existingImagePath)" /></div>
            <div class="col-md-6"><x-admin-photo label="Market position photo" model="market_position_image" :file="$market_position_image" :current="\App\Support\Photo::url($existingMarketPositionImagePath)" /></div>
            <div class="col-md-6"><x-admin-photo label="Our purpose photo" model="purpose_image" :file="$purpose_image" :current="\App\Support\Photo::url($existingPurposeImagePath)" /></div>
            </div>
        </x-admin-dialog>
    @endif
</div>
