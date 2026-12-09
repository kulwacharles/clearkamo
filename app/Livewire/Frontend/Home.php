<?php

namespace App\Livewire\Frontend;

use App\Models\About;
use App\Models\Blog;
use App\Models\Client;
use App\Models\Contact;
use App\Models\GalleryPhoto;
use App\Models\HomeItem;
use App\Models\Publication;
use App\Models\SiteContent;
use App\Models\Slider;
use App\Models\Testimony;
use App\Models\WhoWeAre;
use App\Support\Photo;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        $about = About::first();
        $who = WhoWeAre::first();
        $projects = HomeItem::ofType('project')->published()->get();
        $hasPhoto = fn ($record) => Photo::url($record->image) !== null;
        $contact = Contact::first();
        // News on the home page can point to the social media pages instead of posts.
        $socials = SiteContent::enabled('show_news') && SiteContent::text('news_mode') === 'social' ? array_filter([
            SiteContent::text('social_linkedin') => $contact?->linkedin, SiteContent::text('social_facebook') => $contact?->facebook, SiteContent::text('social_instagram') => $contact?->instagram,
            SiteContent::text('social_twitter') => $contact?->twitter, SiteContent::text('social_youtube') => $contact?->youtube,
        ], fn ($url) => preg_match('~^https?://~', (string) $url)) : [];

        return view('livewire.frontend.home', [
            'heroPhotos' => Slider::where('status', 'published')->orderBy('sort_order')->orderBy('id')->get()->map(fn ($slide) => Photo::url($slide->image, 1600))->filter()->take(SiteContent::number('hero_count'))->values(),
            'who' => $who,
            'videoId' => SiteContent::enabled('show_story') ? $this->youTubeId($who?->youtube_url) : null,
            'principles' => HomeItem::ofType('principle')->published()->get(),
            'offerings' => HomeItem::ofType('offering')->published()->get(),
            'projects' => $projects,
            'filters' => ! SiteContent::enabled('show_project_filters') ? [] : array_values(array_intersect(SiteContent::lines('project_filters'), $projects->pluck('category')->all())),
            // Newest first; the order set in the admin decides within a year.
            'publications' => Publication::where('status', 'published')->orderByRaw('CAST(year AS UNSIGNED) DESC')->orderBy('sort_order')->orderBy('id')->get(),
            'logos' => SiteContent::enabled('show_logos') ? Client::whereIn('status', ['published', 'active'])->orderBy('sort_order')->orderBy('id')->get()->filter(fn ($client) => filled($client->name) || $hasPhoto($client)) : collect(),
            'testimonials' => SiteContent::enabled('show_testimonials') ? Testimony::where('status', 'published')->orderBy('sort_order')->orderBy('id')->get() : collect(),
            'gallery' => SiteContent::enabled('show_gallery') ? GalleryPhoto::where('status', 'published')->orderBy('sort_order')->orderBy('id')->take(SiteContent::number('gallery_count'))->get()->filter($hasPhoto) : collect(),
            'news' => SiteContent::enabled('show_news') && $socials === [] ? Blog::where('status', 'published')->whereNotNull('slug')->where('slug', '!=', '')->orderByDesc('published_on')->latest()->take(SiteContent::number('news_count'))->get() : collect(),
            'contact' => $contact,
            'socials' => $socials,
        ])->layout('components.layouts.frontend', [
            'title' => SiteContent::text('seo_title'),
            'description' => SiteContent::text('seo_description'),
            'keywords' => $about?->keywords,
            'image' => $about?->logo,
        ]);
    }

    private function youTubeId(?string $url): ?string
    {
        return preg_match('~(?:youtu\.be/|[?&]v=|/embed/|/shorts/|/live/|^)([A-Za-z0-9_-]{11})(?:[?&#/]|$)~', trim((string) $url), $match) ? $match[1] : null;
    }
}
