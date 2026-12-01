<?php

namespace App\Livewire\Frontend;

use App\Models\HomeItem;
use App\Support\ProjectPage;
use Livewire\Attributes\Locked;
use Livewire\Component;

class HighlightDetails extends Component
{
    #[Locked]
    public string $slug;

    public function render()
    {
        // Signed-in admins can preview drafts.
        $item = HomeItem::where(['type' => 'project', 'slug' => $this->slug])->when(! auth()->check(), fn ($query) => $query->published())->firstOrFail();
        $page = ProjectPage::fromHighlight($item);

        return view('livewire.frontend.project-page', ['page' => $page, 'edit' => route('admin.content', ['type' => 'project', 'edit' => $item->id])])
            ->layout('components.layouts.frontend', ['title' => $item->title, 'description' => $item->summary]);
    }
}
