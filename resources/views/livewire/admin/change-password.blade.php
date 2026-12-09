<div class="col-12">
    @if(auth()->user()->must_change_password)
        <div class="adm-notice is-warning mb-4" role="alert"><x-admin-icon name="circle-alert" size="18" /><p><strong>Choose your own password to continue.</strong> An administrator set your current password. Change it before opening other screens.</p></div>
    @endif
    <div class="adm-card adm-list-card mb-4">
        <div class="adm-card-head"><h3>Password</h3><button type="button" class="btn btn-primary" wire:click="openDialog"><x-admin-icon name="key-round" size="14" /> Change password</button></div>
        <ul class="adm-points"><li>Use at least 8 characters.</li><li>Do not reuse your current password.</li><li>The change applies as soon as you save.</li></ul>
    </div>

    @if($open)
        <x-admin-dialog title="Change password" submit="updatePassword" size="sm" wire:key="dialog">
            <div class="adm-field"><label class="form-label" for="i-current_password">Current password *</label><input class="form-control" type="password" id="i-current_password" wire:model="current_password" autocomplete="current-password">@error('current_password')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="adm-field"><label class="form-label" for="i-password">New password *</label><input class="form-control" type="password" id="i-password" wire:model="password" autocomplete="new-password">@error('password')<small class="text-danger">{{ $message }}</small>@enderror</div>
            <div class="adm-field"><label class="form-label" for="i-password_confirmation">Repeat the new password *</label><input class="form-control" type="password" id="i-password_confirmation" wire:model="password_confirmation" autocomplete="new-password">@error('password_confirmation')<small class="text-danger">{{ $message }}</small>@enderror</div>
        </x-admin-dialog>
    @endif
</div>
