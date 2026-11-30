@php
    $fields = match ($type) {
        'project' => ['title' => 'Project name', 'tag' => 'Label (e.g. THINK–DO)', 'client' => 'Client and funder', 'category' => 'Category', 'metric' => 'Key figure', 'metric_label' => 'What the figure means', 'summary' => 'Summary', 'impact' => 'Strategic impact', 'quote' => 'Quote (optional, replaces impact)', 'quote_author' => 'Quote author'],
        'offering' => ['title' => 'Service name', 'tag' => 'Small heading', 'summary' => 'Summary', 'bullets' => 'Points (one per line)'],
        default => ['title' => 'Title', 'icon' => 'Icon', 'summary' => 'Text'],
    };
    $hasPhoto = $type !== 'principle';
@endphp
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="m-0">{{ $heading }}</h3>
        @unless($open)<button class="btn btn-primary" type="button" wire:click="create">Add new</button>@endunless
    </div>
    @if(session('saved'))<div class="alert alert-success" role="status">{{ session('saved') }}</div>@endif
    @if($open)
        <form class="white_card p-4 mb-4" wire:submit="save">
            <div class="row">
                @foreach($fields as $key => $label)
                    @php
                        $long = in_array($key, ['summary', 'bullets', 'impact', 'quote']);
                    @endphp
                    <div @class(['mb-3', 'col-12' => $long, 'col-md-6' => ! $long]) wire:key="field-{{ $key }}">
                        <label class="form-label" for="i-{{ $key }}">{{ $label }}</label>
                        @if($long)
                            <textarea class="form-control" rows="3" id="i-{{ $key }}" wire:model="form.{{ $key }}"></textarea>
                        @elseif(in_array($key, ['category', 'icon']))
                            <select class="form-control" id="i-{{ $key }}" wire:model="form.{{ $key }}"><option value="">Choose…</option>@foreach($key === 'icon' ? \App\Models\HomeItem::ICONS : $categories as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
                        @else
                            <input class="form-control" type="text" id="i-{{ $key }}" wire:model="form.{{ $key }}">
                        @endif
                        @error('form.'.$key)<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                @endforeach
                @if($hasPhoto)
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="i-photo">Photo (JPG, PNG or WebP, up to 10 MB)</label>
                        <input class="form-control" type="file" id="i-photo" accept=".jpg,.jpeg,.png,.webp" wire:model="photo">
                        <small wire:loading wire:target="photo">Uploading…</small>
                        @error('photo')<small class="text-danger">{{ $message }}</small>@enderror
                        @if($current && $url = \App\Support\Photo::url($current->image))
                            <div class="mt-2"><img src="{{ $url }}" alt="Current photo" style="max-height:120px;border-radius:8px"><div class="form-check mt-1"><input class="form-check-input" type="checkbox" id="i-remove" wire:model="removePhoto"><label class="form-check-label" for="i-remove">Remove photo</label></div></div>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3"><label class="form-label" for="i-caption">Photo caption (clear this when the photo shows the real project)</label><input class="form-control" type="text" id="i-caption" wire:model="form.image_caption"></div>
                @endif
                <div class="col-md-3 mb-3"><label class="form-label" for="i-order">Order</label><input class="form-control" type="number" min="0" id="i-order" wire:model="form.sort_order">@error('form.sort_order')<small class="text-danger">{{ $message }}</small>@enderror</div>
                <div class="col-md-3 mb-3"><label class="form-label" for="i-status">Status</label><select class="form-control" id="i-status" wire:model="form.status"><option value="published">Published</option><option value="draft">Draft</option></select></div>
            </div>
            <button class="btn btn-primary" type="submit" wire:loading.attr="disabled">Save</button>
            <button class="btn btn-secondary" type="button" wire:click="cancel">Cancel</button>
        </form>
    @endif
    <div class="white_card p-3 table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Order</th>@if($hasPhoto)<th>Photo</th>@endif<th>Title</th>@if($type === 'project')<th>Category</th><th>Key figure</th>@endif<th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr wire:key="item-{{ $item->id }}">
                        <td>{{ $item->sort_order }}</td>
                        @if($hasPhoto)<td>@if($url = \App\Support\Photo::url($item->image))<img src="{{ $url }}" alt="" style="width:72px;height:48px;object-fit:cover;border-radius:6px">@else<small class="text-muted">None</small>@endif</td>@endif
                        <td>{{ $item->title }}</td>
                        @if($type === 'project')<td>{{ $item->category }}</td><td>{{ $item->metric }}</td>@endif
                        <td><span class="badge {{ $item->status === 'published' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($item->status) }}</span></td>
                        <td><button class="btn btn-sm btn-primary" type="button" wire:click="edit({{ $item->id }})">Edit</button> <button class="btn btn-sm btn-outline-danger" type="button" wire:click="delete({{ $item->id }})" wire:confirm="Delete “{{ $item->title }}”? This cannot be undone.">Delete</button></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Nothing here yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
