<?php

namespace App\Livewire\Admin;

use App\Models\Role;
use App\Support\Access;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

/** Roles and the admin screens each one opens. */
class Roles extends Component
{
    #[Locked]
    public ?int $editingId = null;

    public bool $open = false;
    public bool $viewing = false; // The Administrator role can be looked at, not changed.
    public array $form = [];

    public function boot(): void
    {
        abort_unless(auth()->user()?->canAccess('admin.roles'), 403);
    }

    public function create(): void
    {
        $this->fresh();
        $this->form = ['name' => '', 'description' => '', 'permissions' => []];
        $this->open = true;
    }

    public function edit(int $id): void
    {
        $role = Role::findOrFail($id);
        $this->fresh();
        $this->editingId = $role->id;
        $this->viewing = $role->is_system || ! $this->mayChange($role);
        $this->form = ['name' => $role->name, 'description' => (string) $role->description, 'permissions' => $role->is_system ? Access::permissions() : array_values(array_intersect(Access::permissions(), $role->permissions ?? []))];
        $this->open = true;
    }

    public function save(): void
    {
        $role = $this->editingId ? Role::findOrFail($this->editingId) : null;
        abort_if($role && ! $this->mayChange($role), 403);

        $this->validate([
            'form.name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role?->id)],
            'form.description' => ['nullable', 'string', 'max:500'],
            'form.permissions' => ['required', 'array', 'min:1'],
            'form.permissions.*' => [Rule::in($this->grantable())],
        ], [
            'form.permissions.required' => 'Choose at least one screen this role can open.',
            'form.permissions.min' => 'Choose at least one screen this role can open.',
            'form.permissions.*.in' => 'You can only give access that you have yourself.',
        ], ['form.name' => 'name', 'form.description' => 'description']);

        $data = [
            'name' => trim($this->form['name']),
            'description' => trim((string) $this->form['description']) ?: null,
            'permissions' => array_values(array_intersect(Access::permissions(), $this->form['permissions'])),
        ];

        if ($role) {
            $role->update($data);
        } else {
            $role = Role::create($data);
        }
        $this->done('The role “'.$role->name.'” has been saved.');
    }

    public function delete(int $id): void
    {
        $role = Role::withCount('users')->findOrFail($id);
        abort_unless($this->mayChange($role), 403);
        if ($role->users_count > 0) {
            $this->done('“'.$role->name.'” still has '.$role->users_count.' '.str('user')->plural($role->users_count).'. Give them another role first.', 'error');

            return;
        }

        $role->delete();
        $this->done('The role “'.$role->name.'” has been removed.');
    }

    /** Tick or untick every screen in one menu heading. */
    public function toggleGroup(string $heading): void
    {
        $keys = array_intersect(array_keys(Access::catalog()[$heading] ?? []), $this->grantable());
        $chosen = $this->form['permissions'] ?? [];
        $this->form['permissions'] = array_values(array_diff($keys, $chosen) ? array_unique(array_merge($chosen, $keys)) : array_diff($chosen, $keys));
    }

    public function cancel(): void
    {
        $this->fresh();
    }

    /** Permissions the signed-in user may hand out: the ones they have. */
    private function grantable(): array
    {
        return array_values(array_filter(Access::permissions(), fn ($permission) => auth()->user()->canAccess($permission)));
    }

    /** Nobody changes the Administrator role, their own role, or a role with access they lack. */
    private function mayChange(Role $role): bool
    {
        $me = auth()->user();

        return ! $role->is_system && ($me->isAdministrator() || ($role->id !== $me->role_id && $me->covers($role)));
    }

    private function fresh(): void
    {
        $this->reset('editingId', 'open', 'viewing', 'form');
        $this->resetValidation();
    }

    private function done(string $message, string $type = 'success'): void
    {
        $this->fresh();
        $this->dispatch('toast', message: $message, type: $type);
    }

    public function render()
    {
        return view('livewire.admin.roles', [
            'roles' => Role::withCount('users')->orderByDesc('is_system')->orderBy('name')->get(),
            'catalog' => Access::catalog(),
            'total' => count(Access::permissions()),
            'grantable' => $this->grantable(),
            'editing' => $this->editingId ? Role::find($this->editingId) : null,
        ])->layout('components.layouts.app');
    }
}
