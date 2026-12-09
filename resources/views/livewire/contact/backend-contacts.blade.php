<div class="col-12">
    <div class="adm-card adm-list-card mb-4">
        <div class="adm-card-head"><h3>Contact details</h3><button type="button" class="btn btn-primary" wire:click="openDialog"><x-admin-icon name="pencil" size="14" /> Edit</button></div>
        <dl class="adm-dl">
            <div><dt>Phone</dt><dd>{{ $phone ?: '—' }}</dd></div>
            <div><dt>Email</dt><dd>{{ $email ?: '—' }}</dd></div>
            <div class="is-wide"><dt>Physical address</dt><dd>{{ trim((string) $physicalAddress) ?: '—' }}</dd></div>
            <div><dt>Extra line</dt><dd>{{ $extraInfo ?: '—' }}</dd></div>
            <div><dt>Map</dt><dd>{{ $map ? 'Google Maps map added' : '—' }}</dd></div>
        </dl>
        @if(auth()->user()?->canAccess('admin.social-media'))<p class="text-muted mb-0 mt-3">Social media links are under <a wire:navigate href="{{ route('admin.social-media') }}">Contact → Social Media</a>.</p>@endif
    </div>

    @livewire('admin.screen-texts', ['screen' => 'contacts'], key('texts'))

    @if($open)
        <x-admin-dialog title="Contact details" description="Fields marked * are required." submit="update" size="lg" wire:key="dialog">
            <div class="row">
            <div class="col-md-6 adm-field"><label class="form-label" for="i-phone">Phone *</label><input class="form-control" type="text" id="i-phone" wire:model="phone">@error('phone')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6 adm-field"><label class="form-label" for="i-email">Email *</label><input class="form-control" type="email" id="i-email" wire:model="email">@error('email')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6 adm-field"><label class="form-label" for="i-physicalAddress">Physical address *</label><input class="form-control" type="text" id="i-physicalAddress" wire:model="physicalAddress">@error('physicalAddress')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6 adm-field"><label class="form-label" for="i-extraInfo">Extra line under the address</label><input class="form-control" type="text" id="i-extraInfo" wire:model="extraInfo">@error('extraInfo')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="col-md-6 adm-field"><label class="form-label" for="i-map">Map (Google Maps “Embed a map” code or link)</label><input class="form-control" type="text" id="i-map" wire:model="map">@error('map')<small class="text-danger">{{ $message }}</small>@enderror</div>
            </div>
        </x-admin-dialog>
    @endif
</div>
