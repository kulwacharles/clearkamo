<div class="col-12">
    <x-admin-table label="Roles" empty="No roles yet." class="mb-4">
        <x-slot:right><button class="btn btn-primary" type="button" wire:click="create"><x-admin-icon name="plus" /> Add role</button></x-slot:right>
        <x-slot:head><th>Role</th><th>What it is for</th><th>Screens</th><th>Users</th><th class="text-end">Actions</th></x-slot:head>
        @foreach($roles as $role)
            @php($granted = $role->is_system ? $total : count(array_intersect(array_keys(array_merge(...array_values($catalog))), $role->permissions ?? [])))
            <tr data-row wire:key="role-{{ $role->id }}">
                <td class="adm-cell-main"><span>{{ $role->name }}</span><button type="button" class="adm-expand" aria-expanded="false">Details</button></td>
                <td data-label="What it is for">{{ \Illuminate\Support\Str::limit((string) $role->description, 90) ?: '—' }}</td>
                <td data-label="Screens">@if($role->is_system)<x-admin-badge tone="success">All screens</x-admin-badge>@else<x-admin-badge :tone="$granted ? 'muted' : 'danger'">{{ $granted }} of {{ $total }}</x-admin-badge>@endif</td>
                <td data-label="Users">{{ $role->users_count }}</td>
                <td data-label="Actions" class="text-end">
                    <x-admin-actions :name="$role->name">
                        @if($role->is_system)
                            <button type="button" role="menuitem" wire:click="edit({{ $role->id }})"><x-admin-icon name="eye" size="15" /> View</button>
                        @else
                            <button type="button" role="menuitem" wire:click="edit({{ $role->id }})"><x-admin-icon name="pencil" size="15" /> Edit permissions</button>
                            <button type="button" role="menuitem" class="is-danger" data-name="{{ $role->name }}" x-on:click="$dispatch('ask', { title: 'Delete this role?', text: 'The role “' + $el.dataset.name + '” will be removed. This cannot be undone.', button: 'Delete', run: () => $wire.delete({{ $role->id }}) })" @disabled($role->users_count > 0) @if($role->users_count) title="Give its users another role first" @endif><x-admin-icon name="trash-2" size="15" /> Delete</button>
                        @endif
                    </x-admin-actions>
                </td>
            </tr>
        @endforeach
    </x-admin-table>

    @if($open)
        <x-admin-dialog :title="$editing ? ($viewing ? $editing->name : 'Edit: '.$editing->name) : 'Add role'" :description="$viewing ? ($editing?->is_system ? 'The Administrator role always has every permission and cannot be changed.' : 'You cannot change this role.') : 'Tick the admin screens people with this role can open and change.'" :submit="$viewing ? null : 'save'" size="lg" wire:key="role-dialog-{{ $editingId ?? 'new' }}">
            <fieldset @disabled($viewing)>
                <div class="row">
                    <div class="col-md-5 adm-field"><label class="form-label" for="r-name">Role name *</label><input class="form-control" id="r-name" wire:model="form.name" placeholder="For example: Content editor" autocomplete="off">@error('form.name')<small class="text-danger">{{ $message }}</small>@enderror</div>
                    <div class="col-md-7 adm-field"><label class="form-label" for="r-description">What it is for</label><input class="form-control" id="r-description" wire:model="form.description" placeholder="For example: Updates news, projects and photos" autocomplete="off">@error('form.description')<small class="text-danger">{{ $message }}</small>@enderror</div>
                </div>
                <p class="form-label mb-2">Permissions *</p>
                @error('form.permissions')<p class="text-danger small mb-2">{{ $message }}</p>@enderror
                @error('form.permissions.*')<p class="text-danger small mb-2">{{ $message }}</p>@enderror
                <div class="adm-perms">
                    @foreach($catalog as $heading => $permissions)
                        @php($ids = array_keys($permissions))
                        <section class="adm-perm-group" wire:key="perm-group-{{ \Illuminate\Support\Str::slug($heading) }}">
                            <div class="adm-perm-head">
                                <h3>{{ $heading }}</h3>
                                @unless($viewing)<button type="button" class="adm-linkbtn" x-on:click="dirty = true" wire:click="toggleGroup(@js($heading))">{{ array_diff(array_intersect($ids, $grantable), $form['permissions'] ?? []) ? 'Select all' : 'Clear' }}</button>@endunless
                            </div>
                            @foreach($permissions as $key => $label)
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="p-{{ $key }}" value="{{ $key }}" wire:model.live="form.permissions" @disabled(! in_array($key, $grantable, true))><label class="form-check-label" for="p-{{ $key }}">{{ $label }}</label></div>
                            @endforeach
                        </section>
                    @endforeach
                </div>
                <p class="text-muted small mt-3 mb-0">Every user can always change their own password. Users and Roles screens let people manage access, so give them only to people you trust.</p>
            </fieldset>
        </x-admin-dialog>
    @endif
</div>
