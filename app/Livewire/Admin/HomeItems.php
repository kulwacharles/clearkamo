<?php

namespace App\Livewire\Admin;

use App\Models\HomeItem;
use App\Models\SiteContent;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class HomeItems extends Component
{
    use WithFileUploads;

    #[Locked]
    public string $type = 'project';

    #[Locked]
    public ?int $editingId = null;

    public bool $open = false;
    public array $form = [];
    public $photo = null;
    public bool $removePhoto = false;

    public function boot(): void
    {
        abort_unless(auth()->check(), 401);
    }

    public function mount(string $type): void
    {
        abort_unless(isset(HomeItem::TYPES[$type]), 404);
        $this->type = $type;
        $this->resetForm();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->form['sort_order'] = (int) HomeItem::where('type', $this->type)->max('sort_order') + 1;
        $this->open = true;
    }

    public function edit(int $id): void
    {
        $this->resetForm();
        $item = $this->find($id);
        $this->editingId = $item->id;
        $this->form = array_merge($this->form, array_map(fn ($value) => $value ?? '', $item->only(array_keys($this->form))));
        $this->open = true;
    }

    public function save(): void
    {
        $text = ['nullable', 'string', 'max:255'];
        $long = ['nullable', 'string', 'max:3000'];
        $this->validate([
            'form.title' => ['required', 'string', 'max:255'],
            'form.tag' => $text,
            'form.client' => $text,
            'form.metric' => ['nullable', 'string', 'max:50'],
            'form.metric_label' => $text,
            'form.quote_author' => $text,
            'form.image_caption' => $text,
            'form.summary' => ['required', 'string', 'max:3000'],
            'form.bullets' => $long,
            'form.impact' => $long,
            'form.quote' => $long,
            'form.icon' => ['nullable', Rule::in(HomeItem::ICONS)],
            'form.category' => [Rule::requiredIf($this->type === 'project'), 'nullable', Rule::in(SiteContent::lines('project_filters'))],
            'form.sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'form.status' => ['required', Rule::in(['published', 'draft'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [], ['form.title' => 'title', 'form.summary' => 'summary', 'form.category' => 'category', 'form.sort_order' => 'order']);

        $item = $this->editingId ? $this->find($this->editingId) : new HomeItem(['type' => $this->type]);
        $old = $item->image;
        $item->fill(array_map(fn ($value) => $value === '' ? null : $value, $this->form));

        if ($this->photo) {
            $item->image = $this->photo->store('home', 'public');
        } elseif ($this->removePhoto) {
            $item->image = null;
        }
        $item->save();

        if ($old && $old !== $item->image) {
            $this->deletePhoto($old);
        }

        $this->resetForm();
        session()->flash('saved', 'Saved.');
    }

    public function delete(int $id): void
    {
        $item = $this->find($id);
        $item->delete();
        $this->deletePhoto($item->image);
        $this->resetForm();
        session()->flash('saved', 'Deleted.');
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function find(int $id): HomeItem
    {
        return HomeItem::where('type', $this->type)->findOrFail($id);
    }

    private function deletePhoto(?string $path): void
    {
        // Only this screen's own uploads; never another page's photo.
        if ($path && str_starts_with($path, 'home/') && ! HomeItem::where('image', $path)->exists()) {
            Storage::disk('public')->delete($path);
        }
    }

    private function resetForm(): void
    {
        $this->reset('editingId', 'open', 'photo', 'removePhoto');
        $this->resetValidation();
        $this->form = [
            'title' => '', 'tag' => '', 'icon' => '', 'client' => '', 'category' => '', 'metric' => '', 'metric_label' => '',
            'summary' => '', 'bullets' => '', 'impact' => '', 'quote' => '', 'quote_author' => '', 'image_caption' => '',
            'sort_order' => 0, 'status' => 'published',
        ];
    }

    public function render()
    {
        return view('livewire.admin.home-items', [
            'items' => HomeItem::ofType($this->type)->get(),
            'heading' => HomeItem::TYPES[$this->type],
            'categories' => SiteContent::lines('project_filters'),
            'current' => $this->editingId ? HomeItem::find($this->editingId) : null,
        ])->layout('components.layouts.app');
    }
}
