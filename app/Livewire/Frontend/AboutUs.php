<?php

namespace App\Livewire\Frontend;

use App\Models\CeoMessage;
use App\Models\FocusArea;
use App\Models\SiteContent;
use App\Models\Team;
use App\Models\WhoWeAre;

use Livewire\Component;
use App\Models\About;
use App\Models\CoreValue;
use Illuminate\Support\Str;

class AboutUs extends Component
{
    public $title, $description, $years_of_experience, $image, $image2,$keywords,$logo;
    public $id, $imagePath, $image2Path, $about1, $about2,$about3;
    public $coreValues = [];

        public function mount()
    {
        $about = About::first();
        if ($about) {
            $this->id = $about->id;
            $this->title = $about->title;
            $this->description = $about->description;
            $this->years_of_experience = $about->ex_years;
            $this->about1 = $about->image;
            $this->about2 = $about->image2;
            $this->about3 = $about->image3;
            $this->keywords=$about->keywords;
            $this->logo=$about->logo;
        }
        $this->coreValues = CoreValue::where('status', 'published')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
    public function render()
    {
        return view('livewire.frontend.about-us', [
            'who' => WhoWeAre::first(),
            'focusAreas' => SiteContent::enabled('show_focus') ? FocusArea::where('status', 'published')->orderBy('sort_order')->orderBy('id')->get() : collect(),
            'team' => SiteContent::enabled('show_team') ? Team::where('status', 'published')->orderBy('sort_order')->orderBy('id')->get() : collect(),
            'ceo' => SiteContent::enabled('show_ceo') ? CeoMessage::where('is_active', true)->with('team')->first() : null,
        ])->layout("components.layouts.frontend", ["title"=>$this->title,"description"=>Str::limit(html_entity_decode(strip_tags($this->description)), 350, '...'),"keywords"=>$this->keywords,"image"=>$this->logo]);
    }
}
