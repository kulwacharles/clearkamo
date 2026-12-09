<?php

namespace App\Livewire\Admin;

use App\Models\SiteContent;
use App\Support\Social;
use Livewire\Attributes\Locked;
use Livewire\Component;

/** Social media pages: a link for each platform and whether its icon shows on the website. */
class SocialMedia extends Component
{
    #[Locked]
    public ?string $platform = null; // The platform open in the dialog.

    public string $url = '';
    public bool $show = false;

    public function boot(): void
    {
        abort_unless(auth()->user()?->canAccess('admin.social-media'), 403);
    }

    public function edit(string $platform): void
    {
        abort_unless(isset(Social::PLATFORMS[$platform]), 404);
        [, $url, $show] = Social::PLATFORMS[$platform];
        $this->resetValidation();
        $this->platform = $platform;
        $this->url = SiteContent::text($url);
        $this->show = SiteContent::enabled($show) || $this->url === '';
    }

    public function save(): void
    {
        abort_unless(isset(Social::PLATFORMS[$this->platform]), 404);
        [$name, $urlKey, $showKey] = Social::PLATFORMS[$this->platform];
        $this->url = trim($this->url);

        $this->validate([
            'url' => ['nullable', 'string', 'max:500', fn ($attribute, $value, $fail) => $value === '' || Social::valid($value) ? null : $fail('Paste the full address, starting with https://')],
        ]);
        if ($this->show && $this->url === '') {
            $this->addError('url', 'Add the link to show '.$name.' on the website.');

            return;
        }

        SiteContent::put([$urlKey => $this->url, $showKey => $this->show && $this->url !== '' ? '1' : '0']);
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
        $this->reset('platform', 'url', 'show');
        $this->resetValidation();
    }

    public function render()
    {
        $rows = [];
        foreach (Social::PLATFORMS as $key => [$name, $url, $show]) {
            $link = SiteContent::text($url);
            $rows[$key] = ['name' => $name, 'url' => $link, 'shown' => SiteContent::enabled($show) && Social::valid($link)];
        }

        return view('livewire.admin.social-media', ['rows' => $rows])->layout('components.layouts.app');
    }
}
