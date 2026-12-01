<?php

namespace App\Livewire\Frontend;

use App\Models\Project;
use App\Support\ProjectPage;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ProjectDetails extends Component
{
    #[Locked]
    public string $slug;

    public function render()
    {
        // Signed-in admins can preview drafts.
        $project = Project::whereSlug($this->slug)->when(! auth()->check(), fn ($query) => $query->whereIn('status', ['published', 'active']))->firstOrFail();
        $page = ProjectPage::fromArchive($project);

        return view('livewire.frontend.project-page', ['page' => $page, 'edit' => route('admin.content', ['type' => 'projects', 'edit' => $project->id])])
            ->layout('components.layouts.frontend', ['title' => $project->title, 'description' => $page['summary'], 'keywords' => $project->keywords]);
    }
}
