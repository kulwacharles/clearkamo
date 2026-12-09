<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class ChangePassword extends Component
{
    use \App\Livewire\Admin\Concerns\OpensDialog;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected function rules(): array
    {
        return [
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed|different:current_password',
        ];
    }

    protected array $messages = [
        'current_password.current_password' => 'The current password is not correct.',
        'password.different' => 'The new password must be different from the current password.',
    ];

    public function updatePassword()
    {
        $validated = $this->validate();

        $user = auth()->user();
        $wasRequired = $user->must_change_password;
        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
        ])->save();
        // Stay signed in here; other devices using the old password are signed out.
        session()->put('password_hash_'.auth()->getDefaultDriver(), $user->getAuthPassword());

        if ($wasRequired) {
            session()->flash('status', 'Your password has been changed.');

            return $this->redirect(\App\Support\Access::home($user));
        }

        $this->saved('Your password has been changed.');
    }

    public function render()
    {
        return view('livewire.admin.change-password')
            ->layout('components.layouts.app');
    }
}
