<?php

namespace App\Livewire\Admin;

use App\Support\ContentSnapshot;
use App\Support\AdminContent;
use App\Support\Photo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class ContentItems extends Component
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
    public int $formKey = 0; // A new form gets a new text editor.

    public function boot(): void
    {
        abort_unless(auth()->check(), 401);
    }

    public function mount(string $type): void
    {
        abort_unless(isset(AdminContent::types()[$type]), 404);
        abort_unless(auth()->user()->canAccess('content.'.$type), 403);
        $this->type = $type;
        $this->resetForm();
        if ($id = (int) request('edit')) {
            $this->edit($id);
        }
    }

    public function hydrate(): void
    {
        abort_unless(auth()->user()->canAccess('content.'.$this->type), 403);
    }

    public function create(): void
    {
        $this->resetForm();
        if ($this->has('sort_order')) {
            $this->form['sort_order'] = (int) $this->query()->max('sort_order') + 1;
        }
        if (isset($this->form['published_on'])) {
            $this->form['published_on'] = now()->toDateString();
        }
        $this->open = true;
    }

    public function edit(int $id): void
    {
        $this->resetForm();
        $item = $this->find($id);
        $this->editingId = $item->id;
        foreach ($this->form as $key => $empty) {
            $value = $item->getAttribute($key);
            $this->form[$key] = match (true) {
                $value instanceof \DateTimeInterface => $value->format('Y-m-d'),
                is_bool($empty) => (bool) $value,
                default => (string) $value,
            };
        }
        if ($this->type === 'testimony') {
            $this->form['description'] = trim(html_entity_decode(strip_tags(str_replace('</p>', "\n", $this->form['description']))));
        }
        if (($this->form['status'] ?? '') === 'active') {
            $this->form['status'] = 'published';
        }
        $this->open = true;
    }

    public function save(): void
    {
        $item = $this->editingId ? $this->find($this->editingId) : new ($this->model());
        $rules = $names = [];
        if ($this->has('sort_order')) {
            $rules['form.sort_order'] = ['required', 'integer', 'min:0', 'max:9999'];
            $names['form.sort_order'] = 'order';
        }
        if ($this->has('status')) {
            $rules['form.status'] = ['required', Rule::in(['published', 'draft', 'archived'])];
        }
        if ($this->photoRequired() !== null) {
            $rules['photo'] = [$this->photoRequired() && blank($item->image) ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
        }
        foreach ($this->fields() as $key => [$label, $input, $required, $max]) {
            $rules["form.$key"] = [$required ? 'required' : 'nullable', ...match ($input) {
                'select' => [Rule::in(array_keys(AdminContent::choices($this->type, $key)))],
                'url' => ['url:http,https', "max:$max"],
                'link' => ['string', "max:$max", 'regex:~^(https?://[^\s]+\.[^\s]+|/(?!/)\S*)$~i'],
                'email' => ['email', "max:$max"],
                'date' => ['date_format:Y-m-d'],
                'number' => ['integer', 'min:1', "max:$max"],
                'check' => ['boolean'],
                'rich' => ['string', "max:$max", fn ($name, $value, $fail) => trim(html_entity_decode(strip_tags($value, '<img><iframe>')), " \n\r\t\u{A0}") === '' ? $fail('The '.strtolower($label).' field is required.') : null],
                default => ['string', "max:$max"],
            }];
            $names["form.$key"] = strtolower($label);
        }
        $this->validate($rules, ['form.url.regex' => 'Start with https:// or with / for a page of this website.'], $names);

        $old = $item->getAttribute('image');
        $keys = array_keys($this->form);
        $values = array_map(fn ($value) => $value === '' ? null : $value, array_intersect_key($this->form, array_flip($keys)));
        // Columns that cannot be empty in the database.
        foreach (['client' => 'url', 'team' => 'email'] as $type => $column) {
            if ($this->type === $type) {
                $values[$column] ??= '';
            }
        }
        if ($this->type === 'testimony') {
            $values['description'] = '<p>'.nl2br(e($values['description']), false).'</p>';
        }
        $item->forceFill($values + ($item->exists ? [] : AdminContent::fixed($this->type)));

        if ($this->photo) {
            $item->image = $this->photo->store('home', 'public');
        } elseif ($this->removePhoto && $this->photoRequired() === false) {
            $item->image = null;
        }
        $item->save();
        if ($this->type === 'ceo-message' && $item->is_active) {
            $this->query()->whereKeyNot($item->id)->update(['is_active' => false]);
        }

        if ($old && $old !== $item->getAttribute('image')) {
            $this->deletePhoto($old);
        }

        $this->resetForm();
        $this->dispatch('toast', message: 'Saved.');
    }

    public function delete(int $id): void
    {
        $item = $this->find($id);
        $item->delete();
        $this->deletePhoto($item->getAttribute('image'));
        $this->resetForm();
        $this->dispatch('toast', message: 'Deleted.');
    }

    /** Swaps an item with the one above (-1) or below (1) it. */
    public function move(int $id, int $step): void
    {
        abort_unless($this->has('sort_order'), 404);
        $ids = $this->query()->pluck('id')->all();
        $at = array_search($id, $ids, true);
        $to = $at === false ? null : $at + ($step < 0 ? -1 : 1);
        if ($to === null || ! isset($ids[$to])) {
            return;
        }
        [$ids[$at], $ids[$to]] = [$ids[$to], $ids[$at]];
        foreach ($ids as $i => $itemId) {
            $this->query()->whereKey($itemId)->update(['sort_order' => $i + 1]);
        }
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function section(): array
    {
        return AdminContent::types()[$this->type];
    }

    /** @return class-string<Model> */
    private function model(): string
    {
        return $this->section()[1];
    }

    private function fields(): array
    {
        return $this->section()[2];
    }

    private function has(string $column): bool
    {
        return Schema::hasColumn((new ($this->model()))->getTable(), $column);
    }

    /** Null when this list has no photos. */
    private function photoRequired(): ?bool
    {
        return $this->section()[3];
    }

    private function query(): Builder
    {
        $fixed = array_intersect_key(AdminContent::fixed($this->type), ['type' => 1]);

        $query = $this->model()::query()->where($fixed);
        if ($this->has('sort_order')) {
            return $query->orderBy('sort_order')->orderBy('id');
        }

        return $this->type === 'blogs' ? $query->orderByDesc('published_on')->orderByDesc('id') : $query->orderByDesc('id');
    }

    private function find(int $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    private function deletePhoto(?string $path): void
    {
        // Only this screen's own uploads, and only when nothing else shows them.
        if (! $path || ! str_starts_with($path, 'home/')) {
            return;
        }
        foreach (array_keys(ContentSnapshot::TABLES) as $table) {
            if (Schema::hasColumn($table, 'image') && DB::table($table)->where('image', $path)->exists()) {
                return;
            }
        }
        Storage::disk('public')->delete([$path, ...Photo::copies($path)]);
    }

    private function resetForm(): void
    {
        $this->reset('editingId', 'open', 'photo', 'removePhoto');
        $this->resetValidation();
        $this->form = array_map(fn (array $field) => $field[1] === 'check' ? false : '', $this->fields());
        $this->form += array_filter(['sort_order' => 0, 'status' => 'published'], fn (string $column) => $this->has($column), ARRAY_FILTER_USE_KEY);
        $this->formKey++;
    }

    public function render()
    {
        return view('livewire.admin.content-items', [
            'items' => $this->query()->get(),
            'heading' => $this->section()[0],
            'fields' => $this->fields(),
            'photoRequired' => $this->photoRequired(),
            'sortable' => $this->has('sort_order'),
            'hasStatus' => $this->has('status'),
            'current' => $this->editingId ? $this->find($this->editingId) : null,
        ])->layout('components.layouts.app');
    }
}
