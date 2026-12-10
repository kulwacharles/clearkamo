<?php

namespace App\Livewire\Admin;

use App\Models\SiteContent;
use App\Support\Photo;
use App\Support\Social;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

/** Social media pages: a link for each platform and whether its icon shows on the website. */
class SocialMedia extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?string $platform = null; // The platform open in the dialog.

    public string $url = '';
    public bool $show = false;
    public string $post = '';  // Short text on the News & Updates card.
    public $photo = null;      // New card photo.
    public bool $removePhoto = false;

    public function boot(): void
    {
        abort_unless(auth()->user()?->canAccess('admin.social-media'), 403);
    }

    public function edit(string $platform): void
    {
        abort_unless(isset(Social::PLATFORMS[$platform]), 404);
        [, $url, $show, , , $post] = Social::PLATFORMS[$platform];
        $this->resetValidation();
        $this->reset('photo', 'removePhoto');
        $this->platform = $platform;
        $this->url = SiteContent::text($url);
        $this->post = SiteContent::text($post);
        $this->show = SiteContent::enabled($show) || $this->url === '';
    }

    public function save(): void
    {
        abort_unless(isset(Social::PLATFORMS[$this->platform]), 404);
        [$name, $urlKey, $showKey, , $photoKey, $postKey] = Social::PLATFORMS[$this->platform];
        $this->url = trim($this->url);
        $this->post = trim($this->post);

        $this->validate([
            'url' => ['nullable', 'string', 'max:500', fn ($attribute, $value, $fail) => $value === '' || Social::valid($value) ? null : $fail('Paste the full address, starting with https://')],
            'post' => ['nullable', 'string', 'max:160'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [], ['post' => 'card text', 'photo' => 'card photo']);
        if ($this->show && $this->url === '') {
            $this->addError('url', 'Add the link to show '.$name.' on the website.');

            return;
        }

        SiteContent::put([$urlKey => $this->url, $showKey => $this->show && $this->url !== '' ? '1' : '0', $postKey => $this->post]);
        if ($this->photo || $this->removePhoto) {
            $old = SiteContent::text($photoKey);
            $path = $this->photo ? $this->photo->store('social', 'public') : '';
            SiteContent::put([$photoKey => $path]);
            Photo::resize($path);
            if (str_starts_with($old, 'social/')) {
                Storage::disk('public')->delete([$old, ...Photo::copies($old)]);
            }
        }
        $this->cancel();
        $this->dispatch('toast', message: $name.' has been saved.');
    }

    /** Show or hide the icon without opening the dialog. */
    public function toggle(string $platform): void
    {
        abort_unless(isset(Social::PLATFORMS[$platform]), 404);
        [$name, $urlKey, $showKey] = Social::PLATFORMS[$platform];
        if (! Social::valid(SiteContent::text($urlKey))) {
            $this->edit($platform);

            return;
        }

        $shown = ! SiteContent::enabled($showKey);
        SiteContent::put([$showKey => $shown ? '1' : '0']);
        $this->dispatch('toast', message: $name.($shown ? ' is now shown on the website.' : ' is now hidden from the website.'));
    }

    public function cancel(): void
    {
        $this->reset('platform', 'url', 'show', 'post', 'photo', 'removePhoto');
        $this->resetValidation();
    }

    public function render()
    {
        $rows = [];
        foreach (Social::PLATFORMS as $key => [$name, $url, $show, , $photo]) {
            $link = SiteContent::text($url);
            $rows[$key] = ['name' => $name, 'url' => $link, 'shown' => SiteContent::enabled($show) && Social::valid($link), 'photo' => Photo::url(SiteContent::text($photo))];
        }

        return view('livewire.admin.social-media', ['rows' => $rows])->layout('components.layouts.app');
    }
}
