<?php

namespace App\Livewire\Admin\Concerns;

/** For screens with one form, shown in a pop-up dialog. */
trait OpensDialog
{
    public bool $open = false;

    public function openDialog(): void
    {
        $this->refill();
        $this->open = true;
    }

    public function cancel(): void
    {
        $this->refill();
        $this->open = false;
    }

    private function saved(string $message = 'Saved.'): void
    {
        $this->refill();
        $this->open = false;
        $this->dispatch('toast', message: $message);
    }

    private function refill(): void
    {
        $this->reset();
        $this->resetValidation();
        if (method_exists($this, 'mount')) {
            $this->mount();
        }
    }
}
