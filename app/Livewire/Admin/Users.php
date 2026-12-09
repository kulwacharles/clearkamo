<?php

namespace App\Livewire\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

/** People who can sign in to the admin. */
class Users extends Component
{
    #[Locked]
    public ?int $editingId = null;

    public ?string $dialog = null; // 'user' or 'password'
    public array $form = [];
    public bool $generated = false; // Show the password so it can be copied.

    public function boot(): void
    {
        abort_unless(auth()->user()?->canAccess('admin.users'), 403);
    }

    public function create(): void
    {
        $this->fresh();
        $this->form = ['name' => '', 'email' => '', 'role_id' => '', 'is_active' => true, 'password' => '', 'password_confirmation' => '', 'must_change_password' => true];
        $this->dialog = 'user';
    }

    public function edit(int $id): void
    {
        $user = $this->manageable($id);
        $this->fresh();
        $this->editingId = $user->id;
        $this->form = ['name' => $user->name, 'email' => $user->email, 'role_id' => (string) $user->role_id, 'is_active' => (bool) $user->is_active];
        $this->dialog = 'user';
    }

    public function save(): void
    {
        $user = $this->editingId ? $this->manageable($this->editingId) : null;
        $rules = [
            'form.name' => ['required', 'string', 'max:255'],
            'form.email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'form.role_id' => ['required', Rule::in($this->roles()->pluck('id')->map(fn ($id) => (string) $id)->all())],
            'form.is_active' => ['boolean'],
        ];
        if (! $user) {
            $rules += ['form.password' => ['required', 'string', 'min:8', 'confirmed'], 'form.must_change_password' => ['boolean']];
        }
        $this->validate($rules, ['form.role_id.in' => 'Choose a role you are allowed to give.'], ['form.name' => 'name', 'form.email' => 'email', 'form.role_id' => 'role', 'form.password' => 'password']);

        $role = Role::find((int) $this->form['role_id']);
        $active = (bool) $this->form['is_active'];

        if ($user?->is(auth()->user()) && (! $active || $user->role_id !== $role->id)) {
            $this->addError('form.role_id', 'You cannot change the role or status of your own account. Ask another administrator.');

            return;
        }
        if ($user?->isLastAdministrator() && (! $active || ! $role->is_system)) {
            $this->addError('form.role_id', 'This is the only active Administrator. Give another user the Administrator role first.');

            return;
        }

        $data = ['name' => trim($this->form['name']), 'email' => Str::lower(trim($this->form['email'])), 'role_id' => $role->id, 'is_active' => $active];
        if ($user) {
            $user->forceFill($data)->save();
            if (! $active) {
                $this->signOut($user);
            }
            $this->done('“'.$user->name.'” has been updated.');
        } else {
            $user = User::forceCreate($data + ['password' => Hash::make($this->form['password']), 'must_change_password' => (bool) ($this->form['must_change_password'] ?? true)]);
            $this->done('“'.$user->name.'” can now sign in at '.route('login').'.');
        }
    }

    public function resetPassword(int $id): void
    {
        $user = $this->manageable($id);
        $this->fresh();
        $this->editingId = $user->id;
        $this->form = ['password' => '', 'password_confirmation' => '', 'must_change_password' => ! $user->is(auth()->user())];
        $this->dialog = 'password';
    }

    public function generate(): void
    {
        $password = Str::password(14, symbols: false);
        $this->form['password'] = $this->form['password_confirmation'] = $password;
        $this->generated = true;
        $this->resetValidation('form.password');
    }

    public function savePassword(): void
    {
        $user = $this->manageable((int) $this->editingId);
        $this->validate(['form.password' => ['required', 'string', 'min:8', 'confirmed'], 'form.must_change_password' => ['boolean']], [], ['form.password' => 'password']);

        $user->forceFill([
            'password' => Hash::make($this->form['password']),
            'must_change_password' => (bool) $this->form['must_change_password'],
        ])->save();

        if ($user->is(auth()->user())) {
            session()->put('password_hash_'.auth()->getDefaultDriver(), $user->getAuthPassword());
        } else {
            $this->signOut($user);
        }
        $this->done('The password of “'.$user->name.'” has been changed. Give it to them in person or by phone, not by email.');
    }

    /** Email the user a link to choose a new password themselves. */
    public function sendResetLink(int $id): void
    {
        $user = $this->manageable($id);
        try {
            $status = Password::broker()->sendResetLink(['email' => $user->email]);
        } catch (\Throwable $e) {
            report($e);
            $status = 'failed';
        }

        $this->done(
            $status === Password::RESET_LINK_SENT ? 'A link to choose a new password was emailed to '.$user->email.'.'
                : ($status === Password::RESET_THROTTLED ? 'A link was sent a moment ago. Wait a minute before sending another.' : 'The email could not be sent. Check the mail settings, or set a new password instead.'),
            $status === Password::RESET_LINK_SENT ? 'success' : 'error',
        );
    }

    public function toggleActive(int $id): void
    {
        $user = $this->manageable($id);
        if ($user->is(auth()->user())) {
            $this->done('You cannot disable your own account.', 'error');

            return;
        }
        if ($user->isLastAdministrator()) {
            $this->done('This is the only active Administrator, so it cannot be disabled.', 'error');

            return;
        }

        $user->forceFill(['is_active' => ! $user->is_active])->save();
        if (! $user->is_active) {
            $this->signOut($user);
        }
        $this->done($user->is_active ? '“'.$user->name.'” can sign in again.' : '“'.$user->name.'” can no longer sign in.');
    }

    public function delete(int $id): void
    {
        $user = $this->manageable($id);
        if ($user->is(auth()->user())) {
            $this->done('You cannot delete your own account.', 'error');

            return;
        }
        if ($user->isLastAdministrator()) {
            $this->done('This is the only active Administrator, so it cannot be deleted.', 'error');

            return;
        }

        $name = $user->name;
        $this->signOut($user);
        $user->delete();
        $this->done('“'.$name.'” has been removed.');
    }

    public function cancel(): void
    {
        $this->fresh();
    }

    /** A user the signed-in user may change: they must hold every permission of that user's role. */
    private function manageable(int $id): User
    {
        $user = User::with('role')->findOrFail($id);
        abort_unless($user->is(auth()->user()) || auth()->user()->covers($user->role), 403, 'This user has access you do not have.');

        return $user;
    }

    /** Roles the signed-in user may give. */
    private function roles()
    {
        return Role::orderByDesc('is_system')->orderBy('name')->get()->filter(fn (Role $role) => auth()->user()->covers($role) || $role->id === User::find($this->editingId)?->role_id)->values();
    }

    /** Ends the user's other sessions: remember-me cookies stop working and open pages sign out. */
    private function signOut(User $user): void
    {
        $user->forceFill(['remember_token' => Str::random(60)])->saveQuietly();
        if (config('session.driver') === 'database') {
            \Illuminate\Support\Facades\DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }

    private function fresh(): void
    {
        $this->reset('editingId', 'dialog', 'form', 'generated');
        $this->resetValidation();
    }

    private function done(string $message, string $type = 'success'): void
    {
        $this->fresh();
        $this->dispatch('toast', message: $message, type: $type);
    }

    public function render()
    {
        $me = auth()->user();

        return view('livewire.admin.users', [
            'users' => User::with('role')->orderBy('name')->get(),
            'roles' => $this->roles(),
            'editing' => $this->editingId ? User::find($this->editingId) : null,
            'me' => $me,
        ])->layout('components.layouts.app');
    }
}
