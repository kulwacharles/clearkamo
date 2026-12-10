<div class="col-12">
    <div class="adm-card adm-list-card mb-4">
        <div class="adm-card-head"><h3>About Us</h3><button type="button" class="btn btn-primary" wire:click="openDialog"><x-admin-icon name="pencil" size="14" /> Edit</button></div>
        <dl class="adm-dl">
            <div><dt>Title</dt><dd>{{ $title ?: '—' }}</dd></div>
            <div><dt>Years of experience</dt><dd>{{ $years_of_experience ?: '—' }}</dd></div>
            <div class="is-wide"><dt>Description</dt><dd>{{ \Illuminate\Support\Str::words(html_entity_decode(strip_tags((string) $description)), 45) ?: '—' }}</dd></div>
            <div class="is-wide"><dt>Search keywords</dt><dd>{{ $keywords ?: '—' }}</dd></div>
        </dl>
        <div class="adm-photos">
            <figure><figcaption>About page photo</figcaption>@if($url = \App\Support\Photo::url($about1))<img src="{{ $url }}" alt="" loading="lazy">@else<span class="text-muted">None</span>@endif</figure>
            <figure><figcaption>Spare photo (not shown)</figcaption>@if($url = \App\Support\Photo::url($about2))<img src="{{ $url }}" alt="" loading="lazy">@else<span class="text-muted">None</span>@endif</figure>
            <figure><figcaption>Website logo</figcaption>@if($url = \App\Support\Photo::url($about4))<img src="{{ $url }}" alt="" loading="lazy">@else<span class="text-muted">None</span>@endif</figure>
        </div>
    </div>

    @livewire('admin.screen-texts', ['screen' => 'about'], key('texts'))

    @if($open)
        <x-admin-dialog title="About Us" description="Fields marked * are required." submit="store" size="lg" wire:key="dialog">
            <div class="row">
            <div class="col-md-6 adm-field"><label class="form-label" for="i-title">Title *</label><input class="form-control" type="text" id="i-title" wire:model="title">@error('title')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6 adm-field"><label class="form-label" for="i-years_of_experience">Years of experience *</label><input class="form-control" type="number" id="i-years_of_experience" wire:model="years_of_experience">@error('years_of_experience')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-12 adm-field"><label class="form-label" for="i-description">Description *</label><x-admin-rich model="description" id="i-description" />@error('description')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-12 adm-field"><label class="form-label" for="i-keywords">Search keywords</label><textarea class="form-control" rows="2" id="i-keywords" wire:model="keywords"></textarea>@error('keywords')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-4"><x-admin-photo label="About page photo (the only picture shown)" model="image" :file="$image" :current="\App\Support\Photo::url($about1)" /></div>
            <div class="col-md-4"><x-admin-photo label="Spare photo (used only if the About page photo is missing)" model="image2" :file="$image2" :current="\App\Support\Photo::url($about2)" /></div>
            <div class="col-md-4"><x-admin-photo label="Website logo" model="logo" :file="$logo" :current="\App\Support\Photo::url($about4)" /></div>
            </div>
        </x-admin-dialog>
    @endif
</div>
