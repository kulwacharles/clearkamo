<div class="col-md-6 adm-field">
    <label class="form-label" for="u-password">Password *</label>
    <div class="adm-input-group">
        <input class="form-control" type="{{ $generated ? 'text' : 'password' }}" id="u-password" wire:model="form.password" autocomplete="new-password">
        <button type="button" class="btn btn-secondary" wire:click="generate"><x-admin-icon name="repeat" size="14" /> Generate</button>
    </div>
    @if($generated)<small class="text-muted d-block">Copy this password now and give it to the user in person or by phone.</small>@else<small class="text-muted d-block">At least 8 characters.</small>@endif
    @error('form.password')<small class="text-danger d-block">{{ $message }}</small>@enderror
</div>
<div class="col-md-6 adm-field">
    <label class="form-label" for="u-password2">Repeat the password *</label>
    <input class="form-control" type="{{ $generated ? 'text' : 'password' }}" id="u-password2" wire:model="form.password_confirmation" autocomplete="new-password">
</div>
<div class="col-12 adm-field">
    <div class="form-check"><input class="form-check-input" type="checkbox" id="u-must" wire:model="form.must_change_password"><label class="form-check-label" for="u-must">Ask them to choose their own password the next time they sign in</label></div>
</div>
