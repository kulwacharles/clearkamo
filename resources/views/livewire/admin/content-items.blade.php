<div class="col-12">
    <x-admin-table :label="$heading" class="mb-4">
        <x-slot:right><button class="btn btn-primary" type="button" wire:click="create"><x-admin-icon name="plus" /> Add new</button></x-slot:right>
        <x-slot:head>
            <th>Name</th>
            @if($photoRequired !== null)<th>Photo</th>@endif
            @isset($fields['category'])<th>Category</th>@endisset
            @isset($fields['metric'])<th>Key figure</th>@endisset
            @if($type === 'related-links')<th>Address</th>@endif
            <th>Status</th>
            @if($sortable)<th>Order</th>@endif
            <th class="text-end">Actions</th>
        </x-slot:head>
        @foreach($items as $item)
            @php
                $name = $item->title ?? $item->name ?? $item->caption ?? \Illuminate\Support\Str::limit((string) $item->message, 60);
                $name = $name ?: 'Untitled';
                $state = $hasStatus ? ucfirst((string) $item->status) : ($item->is_active ? 'Shown' : 'Hidden');
            @endphp
            <tr data-row wire:key="item-{{ $item->id }}">
                <td class="adm-cell-main"><span>{{ $name }}</span><button type="button" class="adm-expand" aria-expanded="false">Details</button></td>
                @if($photoRequired !== null)<td data-label="Photo">@if($url = \App\Support\Photo::url($item->image))<img class="adm-thumb" src="{{ $url }}" alt="" loading="lazy">@else<span class="text-muted">None</span>@endif</td>@endif
                @isset($fields['category'])<td data-label="Category">{{ $item->category }}</td>@endisset
                @isset($fields['metric'])<td data-label="Key figure">{{ $item->metric }}</td>@endisset
                @if($type === 'related-links')<td data-label="Address"><code>{{ \Illuminate\Support\Str::limit($item->url, 60) }}</code></td>@endif
                <td data-label="Status"><x-admin-badge :tone="in_array($state, ['Published', 'Active', 'Shown']) ? 'success' : 'muted'">{{ $state }}</x-admin-badge></td>
                @if($sortable)<td data-label="Order">{{ $loop->iteration }}</td>@endif
                <td data-label="Actions" class="text-end">
                    <x-admin-actions :name="$name">
                        <button type="button" role="menuitem" wire:click="edit({{ $item->id }})"><x-admin-icon name="pencil" size="15" /> Edit</button>
                        @if($sortable)
                            <button type="button" role="menuitem" wire:click="move({{ $item->id }}, -1)" @disabled($loop->first)><x-admin-icon name="arrow-up" size="15" /> Move up</button>
                            <button type="button" role="menuitem" wire:click="move({{ $item->id }}, 1)" @disabled($loop->last)><x-admin-icon name="arrow-down" size="15" /> Move down</button>
                        @endif
                        <button type="button" role="menuitem" class="is-danger" data-name="{{ $name }}" x-on:click="$dispatch('ask', { title: 'Delete this item?', text: '“' + $el.dataset.name + '” will be removed from the website. This cannot be undone.', button: 'Delete', run: () => $wire.delete({{ $item->id }}) })"><x-admin-icon name="trash-2" size="15" /> Delete</button>
                    </x-admin-actions>
                </td>
            </tr>
        @endforeach
    </x-admin-table>

    @if(config('clearkamo.content.'.$type))
        @livewire('admin.screen-texts', ['screen' => $type], key('texts'))
    @endif

    @if($open)
        <x-admin-dialog :title="($current ? 'Edit: ' : 'Add to ').($current ? ($current->title ?? $current->name ?? $heading) : $heading)" description="Fields marked * are required." submit="save" size="lg" wire:key="dialog-{{ $formKey }}">
            <div class="row">
                @foreach($fields as $key => [$label, $input, $required])
                    <div @class(['adm-field', 'col-12' => in_array($input, ['textarea', 'rich', 'check']), 'col-md-6' => ! in_array($input, ['textarea', 'rich', 'check'])]) wire:key="field-{{ $formKey }}-{{ $key }}">
                        @if($input === 'check')
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="i-{{ $key }}" wire:model="form.{{ $key }}"><label class="form-check-label" for="i-{{ $key }}">{{ $label }}</label></div>
                        @else
                            <label class="form-label" for="i-{{ $key }}">{{ $label }}{{ $required ? ' *' : '' }}</label>
                            @if($input === 'rich')
                                <x-admin-rich :model="'form.'.$key" :id="'i-'.$key" />
                            @elseif($input === 'textarea')
                                <textarea class="form-control" rows="4" id="i-{{ $key }}" wire:model="form.{{ $key }}"></textarea>
                            @elseif($input === 'select')
                                <select class="form-select" id="i-{{ $key }}" wire:model="form.{{ $key }}"><option value="">Choose…</option>@foreach(\App\Support\AdminContent::choices($this->type, $key) as $value => $option)<option value="{{ $value }}">{{ $option }}</option>@endforeach</select>
                            @else
                                <input class="form-control" type="{{ $input === 'link' ? 'text' : $input }}" id="i-{{ $key }}" wire:model="form.{{ $key }}" @if(in_array($input, ['url', 'link'])) placeholder="https://" @endif>
                            @endif
                        @endif
                        @error('form.'.$key)<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                @endforeach
                @if($photoRequired !== null)
                    <div class="col-md-6">
                        <x-admin-photo :label="'Photo'.($photoRequired ? ' *' : '').' (JPG, PNG or WebP, up to 10 MB)'" model="photo" :file="$photo" :current="$current ? \App\Support\Photo::url($current->image) : null" />
                        @if($photoRequired === false && $current?->image)<div class="form-check adm-field"><input class="form-check-input" type="checkbox" id="i-remove" wire:model="removePhoto"><label class="form-check-label" for="i-remove">Remove photo</label></div>@endif
                    </div>
                @endif
                @if($sortable)<div class="col-md-3 adm-field"><label class="form-label" for="i-order">Order</label><input class="form-control" type="number" min="0" id="i-order" wire:model="form.sort_order">@error('form.sort_order')<small class="text-danger">{{ $message }}</small>@enderror</div>@endif
                @if($hasStatus)<div class="col-md-3 adm-field"><label class="form-label" for="i-status">Status</label><select class="form-select" id="i-status" wire:model="form.status"><option value="published">Published</option><option value="draft">Draft (hidden)</option><option value="archived">Archived (hidden)</option></select>@error('form.status')<small class="text-danger">{{ $message }}</small>@enderror</div>@endif
            </div>
        </x-admin-dialog>
    @endif
</div>
