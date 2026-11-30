<div class="col-12">
    <form wire:submit="save">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div><h3 class="m-0">Home Page Content</h3><p class="text-muted mb-0">Fields marked “one per line” become lists on the website.</p></div>
            <button class="btn btn-primary" type="submit" wire:loading.attr="disabled">Save changes</button>
        </div>
        @if(session('saved'))<div class="alert alert-success" role="status">{{ session('saved') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
        @foreach($groups as $group => $fields)
            <details class="white_card mb-3" wire:key="group-{{ $loop->index }}" wire:ignore.self @if($loop->iteration === 2) open @endif>
                <summary class="p-3 fw-bold" style="cursor:pointer">{{ $group }}</summary>
                <div class="px-3 pb-3 row">
                    @foreach($fields as $key => [$label, $type])
                        <div @class(['mb-3', 'col-md-6' => in_array($type, ['text', 'bool']), 'col-12' => ! in_array($type, ['text', 'bool'])])>
                            @if($type === 'bool')
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="f-{{ $key }}" wire:model="values.{{ $key }}"><label class="form-check-label" for="f-{{ $key }}">{{ $label }}</label></div>
                            @else
                                <label class="form-label" for="f-{{ $key }}">{{ $label }}@if($type === 'lines') <small class="text-muted">(one per line)</small>@endif</label>
                                @if($type === 'text')
                                    <input class="form-control" type="text" id="f-{{ $key }}" wire:model="values.{{ $key }}">
                                @else
                                    <textarea class="form-control" rows="{{ $type === 'lines' ? 5 : 3 }}" id="f-{{ $key }}" wire:model="values.{{ $key }}"></textarea>
                                @endif
                                @error('values.'.$key)<small class="text-danger">{{ $message }}</small>@enderror
                            @endif
                        </div>
                    @endforeach
                </div>
            </details>
        @endforeach
        <button class="btn btn-primary mb-4" type="submit" wire:loading.attr="disabled">Save changes</button>
    </form>
</div>
