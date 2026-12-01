<?php

namespace App\Livewire\Frontend;

use App\Models\SiteContent;
use Livewire\Component;
use App\Models\Publication;

class PublicationDetails extends Component
{
    public $publication, $teams, $otherPublications;

    public function mount($slug){
        $this->publication = Publication::whereSlug($slug)->firstOrFail();

        $this->otherPublications = Publication::where('id', '!=', $this->publication->id)
            ->where('status', 'published')
            ->latest('updated_at')
            ->take(SiteContent::number('pub_related'))
            ->get();
    }
    public function render()
    {
        return view('livewire.frontend.publication-details')->layout("components.layouts.frontend", [
            "title" => $this->publication->title,
            "description" => SiteContent::text('pub_detail_seo'),
            "keywords" => $this->publication->keywords,
            "image" => $this->publication->image
        ]);
    }
}
