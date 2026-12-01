<div class="col-12">
    <div class="adm-card adm-list-card mb-4">
        <h3>Texts, numbers and pictures</h3>
        <p class="text-muted">Choose a part of the website to change.</p>
        <div class="adm-list">
            @foreach($groups as $name => $fields)
                <div class="adm-list-row" wire:key="group-{{ $loop->index }}">
                    <div><strong>{{ $name }}</strong><small>{{ count($fields) }} {{ \Illuminate\Support\Str::plural('field', count($fields)) }}</small></div>
                    <button type="button" class="btn btn-secondary btn-sm" aria-label="Edit {{ $name }}" data-name="{{ $name }}" x-on:click="$wire.edit($el.dataset.name)"><x-admin-icon name="pencil" size="14" /> Edit</button>
                </div>
            @endforeach
        </div>
    </div>

    @if($group !== null)
        <x-admin-dialog :title="$group" description="Fields marked * cannot be empty." submit="save" size="lg" wire:key="texts-dialog">
            <div class="row">
                @foreach($openFields as $key => $field)
                    @php
                        [$label, $type] = $field;
                        $label .= ($field[3] ?? false) ? ' *' : '';
                        $wide = in_array($type, ['textarea', 'lines']);
                    @endphp
                    <div wire:key="field-{{ $key }}" @class(['adm-field', 'col-12' => $wide, 'col-md-6' => ! $wide])>
                        @if($type === 'bool')
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="f-{{ $key }}" wire:model="values.{{ $key }}"><label class="form-check-label" for="f-{{ $key }}">{{ $label }}</label></div>
                        @elseif($type === 'image')
                            @php
                                $url = \App\Support\Photo::url(\App\Models\SiteContent::text($key));
                            @endphp
                            <x-admin-photo :label="$label" :model="'uploads.'.$key" :file="$uploads[$key] ?? null" :current="$url" />
                            @if($url)<div class="form-check"><input class="form-check-input" type="checkbox" id="f-{{ $key }}" wire:model="removed.{{ $key }}"><label class="form-check-label" for="f-{{ $key }}">Remove picture</label></div>@endif
                        @else
                            <label class="form-label" for="f-{{ $key }}">{{ $label }}@if($type === 'lines') <small class="text-muted">(one per line)</small>@endif</label>
                            @if($type === 'number')
                                <input class="form-control" type="number" min="1" max="500" step="any" id="f-{{ $key }}" wire:model="values.{{ $key }}">
                            @elseif($type === 'select')
                                <select class="form-select" id="f-{{ $key }}" wire:model="values.{{ $key }}">@foreach($field[4] as $value => $option)<option value="{{ $value }}">{{ $option }}</option>@endforeach</select>
                            @elseif($type === 'text')
                                <input class="form-control" type="text" id="f-{{ $key }}" wire:model="values.{{ $key }}">
                            @else
                                <textarea class="form-control" rows="{{ $type === 'lines' ? 6 : 4 }}" id="f-{{ $key }}" wire:model="values.{{ $key }}"></textarea>
                            @endif
                            @error('values.'.$key)<small class="text-danger">{{ $message }}</small>@enderror
                        @endif
                    </div>
                @endforeach
            </div>
        </x-admin-dialog>
    @endif
</div>
