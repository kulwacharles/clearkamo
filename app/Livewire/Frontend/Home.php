<?php

namespace App\Livewire\Frontend;

use App\Models\About;
use App\Models\Contact;
use App\Models\Publication;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        $about = About::first();

        return view('livewire.frontend.home', [
            'partners' => config('clearkamo.partners'),
            'projects' => config('clearkamo.projects'),
            'filters' => config('clearkamo.project_filters'),
            'publications' => Publication::where('status', 'published')->orderBy('id')->get(),
            'publicationMeta' => config('clearkamo.publications'),
            'contact' => Contact::first(),
        ])->layout('components.layouts.frontend', [
            'title' => 'CLEARKAMO | Bridging strategy and execution for measurable results',
            'description' => 'CLEARKAMO is a strategy performance firm that partners with governments, development banks, corporates and NGOs to close the gap between strategic intent and execution.',
            'keywords' => $about?->keywords,
            'image' => $about?->logo,
        ]);
    }
}
