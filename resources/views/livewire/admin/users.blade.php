<div class="col-12">
    <x-admin-table label="Users" empty="No users yet." class="mb-4">
        <x-slot:right><button class="btn btn-primary" type="button" wire:click="create"><x-admin-icon name="user-plus" /> Add user</button></x-slot:right>
        <x-slot:head><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last sign-in</th><th class="text-end">Actions</th></x-slot:head>
        @foreach($users as $user)
            @php
                $isMe = $user->is($me);
                $canManage = $isMe || $me->covers($user->role);
            @endphp
            <tr data-row wire:key="user-{{ $user->id }}">
                <td class="adm-cell-main"><span>{{ $user->name }}@if($isMe) <small class="text-muted">(you)</small>@endif</span><button type="button" class="adm-expand" aria-expanded="false">Details</button></td>
                <td data-label="Email">{{ $user->email }}</td>
                <td data-label="Role">@if($user->role)<x-admin-badge :tone="$user->role->is_system ? 'success' : 'muted'">{{ $user->role->name }}</x-admin-badge>@else<x-admin-badge tone="danger">No role</x-admin-badge>@endif</td>
                <td data-label="Status">
                    @if(! $user->is_active)<x-admin-badge tone="danger">Disabled</x-admin-badge>
                    @elseif($user->must_change_password)<x-admin-badge tone="warning">Must change password</x-admin-badge>
                    @else<x-admin-badge tone="success">Active</x-admin-badge>@endif
                </td>
                <td data-label="Last sign-in" class="text-nowrap">{{ $user->last_login_at?->format('d M Y H:i') ?? 'Never' }}</td>
                <td data-label="Actions" class="text-end">
                    @if($canManage)
                        <x-admin-actions :name="$user->name">
                            <button type="button" role="menuitem" wire:click="edit({{ $user->id }})"><x-admin-icon name="pencil" size="15" /> Edit</button>
                            <button type="button" role="menuitem" wire:click="resetPassword({{ $user->id }})"><x-admin-icon name="key-round" size="15" /> Set new password</button>
                            @unless($isMe)
                                <button type="button" role="menuitem" wire:click="sendResetLink({{ $user->id }})"><x-admin-icon name="mail" size="15" /> Email reset link</button>
                                <button type="button" role="menuitem" wire:click="toggleActive({{ $user->id }})"><x-admin-icon name="power" size="15" /> {{ $user->is_active ? 'Disable' : 'Enable' }}</button>
                                <button type="button" role="menuitem" class="is-danger" data-name="{{ $user->name }}" x-on:click="$dispatch('ask', { title: 'Delete this user?', text: '“' + $el.dataset.name + '” will no longer be able to sign in. This cannot be undone.', button: 'Delete', run: () => $wire.delete({{ $user->id }}) })"><x-admin-icon name="trash-2" size="15" /> Delete</button>
                            @endunless
                        </x-admin-actions>
                    @else
                        <span class="text-muted small" title="This user has access you do not have.">—</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </x-admin-table>

    @if($dialog === 'user')
        <x-admin-dialog :title="$editing ? 'Edit: '.$editing->name : 'Add user'" description="Fields marked * are required." submit="save" wire:key="user-dialog-{{ $editingId ?? 'new' }}">
            <div class="row">
                <div class="col-md-6 adm-field"><label class="form-label" for="u-name">Full name *</label><input class="form-control" id="u-name" wire:model="form.name" autocomplete="off">@error('form.name')<small class="text-danger">{{ $message }}</small>@enderror</div>
                <div class="col-md-6 adm-field"><label class="form-label" for="u-email">Email (used to sign in) *</label><input class="form-control" type="email" id="u-email" wire:model="form.email" autocomplete="off">@error('form.email')<small class="text-danger">{{ $message }}</small>@enderror</div>
                <div class="col-md-6 adm-field">
                    <label class="form-label" for="u-role">Role *</label>
                    <select class="form-select" id="u-role" wire:model="form.role_id" @disabled($editing?->is($me))><option value="">Choose…</option>@foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach</select>
                    @if($editing?->is($me))<small class="text-muted">You cannot change your own role.</small>@endif
                    @error('form.role_id')<small class="text-danger d-block">{{ $message }}</small>@enderror
                    @if($me->canAccess('admin.roles'))<small class="text-muted d-block"><a wire:navigate href="{{ route('admin.roles') }}">What each role can do</a></small>@endif
                </div>
                <div class="col-md-6 adm-field d-flex align-items-end">
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="u-active" wire:model="form.is_active" @disabled($editing?->is($me))><label class="form-check-label" for="u-active">Can sign in (active)</label></div>
                </div>
                @unless($editing)
                    @include('livewire.admin.partials.password-fields')
                @endunless
            </div>
        </x-admin-dialog>
    @elseif($dialog === 'password' && $editing)
        <x-admin-dialog :title="'New password for '.$editing->name" description="They will be signed out on their other devices." submit="savePassword" wire:key="password-dialog-{{ $editingId }}">
            <div class="row">@include('livewire.admin.partials.password-fields')</div>
        </x-admin-dialog>
    @endif
</div>
