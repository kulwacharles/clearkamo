<?php

namespace App\Livewire\Admin;

use App\Models\SiteContent;
use Livewire\Component;

class HomeContent extends Component
{
    public array $values = [];

    public function boot(): void
    {
        abort_unless(auth()->check(), 401);
    }

    public function mount(): void
    {
        $this->values = SiteContent::values();
        foreach (SiteContent::fields() as $key => [, $type]) {
            if ($type === 'bool') {
                $this->values[$key] = $this->values[$key] === '1';
            }
        }
    }

    public function save(): void
    {
        $rules = $names = [];
        foreach (SiteContent::fields() as $key => [$label, $type]) {
            $rules["values.$key"] = match (true) {
                $type === 'bool' => ['boolean'],
                in_array($key, ['project_filters', 'inquiry_focus', 'call_focus', 'call_timeframes', 'hero_title', 'who_title', 'services_title', 'projects_title', 'resources_title', 'contacts_title', 'cta_label'], true) => ['required', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:5000'],
            };
            $names["values.$key"] = $label;
        }
        $this->validate($rules, [], $names);

        SiteContent::put($this->values);
        session()->flash('saved', 'Home page content saved.');
    }

    public function render()
    {
        return view('livewire.admin.home-content', ['groups' => config('clearkamo.content')])->layout('components.layouts.app');
    }
}
