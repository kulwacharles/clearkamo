<?php

namespace App\Livewire\Admin;

use App\Models\SiteContent;
use App\Support\Photo;
use App\Support\Tawk;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

/** Texts, numbers and pictures of one admin menu screen. */
class ScreenTexts extends Component
{
    use WithFileUploads;

    public array $values = [];
    public array $uploads = [];
    public array $removed = [];

    #[Locked]
    public string $screen = 'settings';

    #[Locked]
    public ?string $group = null; // The group open in the dialog.

    public function boot(): void
    {
        abort_unless(auth()->check(), 401);
    }

    public function mount(string $screen = 'settings'): void
    {
        abort_unless(is_array(config('clearkamo.content.'.$screen)), 404);
        abort_unless(auth()->user()->canAccess(\App\Support\Access::screenPermission($screen)), 403);
        $this->screen = $screen;
        $this->load();
    }

    public function hydrate(): void
    {
        abort_unless(auth()->user()->canAccess(\App\Support\Access::screenPermission($this->screen)), 403);
    }

    #[On('edit-texts')]
    public function edit(string $group): void
    {
        abort_unless(isset($this->groups()[$group]), 404);
        $this->load();
        $this->group = $group;
    }

    public function cancel(): void
    {
        $this->load();
    }

    private function load(): void
    {
        $this->reset('uploads', 'removed', 'group');
        $this->resetValidation();
        $this->values = array_intersect_key(SiteContent::values(), $this->fields());
        foreach ($this->fields() as $key => [, $type]) {
            if ($type === 'bool') {
                $this->values[$key] = $this->values[$key] === '1';
            }
        }
    }

    public function save(): void
    {
        $rules = $names = [];
        foreach ($this->fields() as $key => $field) {
            [$label, $type] = $field;
            if ($type === 'document') {
                $rules["uploads.$key"] = ['nullable', 'file', 'mimes:pdf', 'max:20480'];
                $names["uploads.$key"] = $label;

                continue;
            }
            if ($type === 'image') {
                $rules["uploads.$key"] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
                $names["uploads.$key"] = $label;

                continue;
            }
            $rules["values.$key"] = match (true) {
                $type === 'bool' => ['boolean'],
                $key === 'tawk_code' => ['nullable', 'string', 'max:5000', fn ($name, $value, $fail) => Tawk::parse($value) ? null : $fail('Paste the Direct Chat Link from Tawk.to, such as https://tawk.to/chat/…/….')],
                $type === 'select' => ['required', Rule::in(array_keys($field[4]))],
                $type === 'number' => ['required', 'numeric', 'min:1', 'max:500'],
                $field[3] ?? false => ['required', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:5000'],
            };
            $names["values.$key"] = $label;
        }
        if (isset($rules['values.chat_mode'])) {
            // Tawk.to needs its link; a newly added link switches it on.
            $rules['values.tawk_code'][0] = ($this->values['chat_mode'] ?? '') === 'tawk' && ! config('services.tawk.enabled') ? 'required' : 'nullable';
            if (Tawk::parse($this->values['tawk_code'] ?? '') && ! Tawk::parse(SiteContent::text('tawk_code'))) {
                $this->values['chat_mode'] = 'tawk';
            }
        }
        $this->validate($rules, ['values.tawk_code.required' => 'Paste your Tawk.to Direct Chat Link to use Tawk.to.'], $names);

        if (filled($this->values['tawk_code'] ?? null)) {
            $this->values['tawk_code'] = Tawk::link($this->values['tawk_code']);
        }

        // Photo paths only ever come from an upload here, never from the browser.
        $images = array_keys(array_filter($this->fields(), fn (array $field) => in_array($field[1], ['image', 'document'], true)));
        SiteContent::put(array_diff_key(array_intersect_key($this->values, $this->fields()), array_flip($images)));
        foreach ($images as $key) {
            $this->saveImage($key);
        }
        $this->load();
        $this->dispatch('toast', message: 'Saved.');
        $this->dispatch('texts-saved');
    }

    private function saveImage(string $key): void
    {
        $upload = $this->uploads[$key] ?? null;
        if (! $upload && empty($this->removed[$key])) {
            return;
        }

        $old = SiteContent::text($key);
        if ($this->fields()[$key][1] === 'document') {
            // Keep a readable file name, e.g. documents/privacy-notice-a1b2c3.pdf.
            $name = \Illuminate\Support\Str::slug(pathinfo($upload?->getClientOriginalName() ?? '', PATHINFO_FILENAME)) ?: 'document';
            $path = $upload ? $upload->storeAs('documents', $name.'-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6)).'.pdf', 'public') : '';
            SiteContent::put([$key => $path]);
            if (str_starts_with($old, 'documents/')) {
                Storage::disk('public')->delete($old);
            }

            return;
        }
        $path = $upload ? $upload->store('site', 'public') : '';
        SiteContent::put([$key => $path]);
        Photo::resize($path);
        if (str_starts_with($old, 'site/')) {
            Storage::disk('public')->delete([$old, ...Photo::copies($old)]);
        }
    }

    private function groups(): array
    {
        return config('clearkamo.content.'.$this->screen);
    }

    /** Fields of the open group, or of the whole screen. */
    private function fields(): array
    {
        return $this->group !== null ? $this->groups()[$this->group] : array_merge(...array_values($this->groups()));
    }

    public function render()
    {
        return view('livewire.admin.screen-texts', ['groups' => $this->groups(), 'openFields' => $this->group !== null ? $this->fields() : []])->layout('components.layouts.app');
    }
}
