@php
    $call = $mode === 'call';
    $label = fn (string $key) => \App\Models\SiteContent::text($key);
    $fields = [
        'full_name' => [$label($call ? 'call_name' : 'form_name'), 'text', $label('form_name_hint'), 'name'],
        'email' => [$label($call ? 'call_email' : 'form_email'), 'email', $label('form_email_hint'), 'email'],
        'company_name' => [$label('form_org'), 'text', $label('form_org_hint'), 'organization'],
    ];
@endphp
<div @if($call) x-on:open-call.window="$wire.topic = $event.detail?.topic ?? ''; $wire.submitted = false" @endif>
    @if($submitted)
        <div class="ckm-success" role="status">
            <x-ck-icon name="check" size="44" />
            <h3>{{ $label($call ? 'call_done' : 'form_done') }}</h3>
            <p>{{ \App\Models\SiteContent::text('form_thanks') }}</p>
            <button type="button" class="ckm-textbtn" wire:click="$set('submitted', false)">@txt('form_again')</button>
        </div>
    @else
        <form wire:submit="submit" class="ckm-form" novalidate>
            <div class="ckm-form-grid">
                @foreach($fields as $field => [$caption, $type, $placeholder, $autocomplete])
                    <div @class(['ckm-field', 'ckm-full' => $field === 'company_name'])>
                        <label for="{{ $mode }}-{{ $field }}">{{ $caption }}</label>
                        <input id="{{ $mode }}-{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" required @error($field) aria-invalid="true" aria-describedby="{{ $mode }}-{{ $field }}-error" @enderror>
                        @error($field)<p class="ckm-error" id="{{ $mode }}-{{ $field }}-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                @if($call)
                    <div @class(['ckm-field', 'ckm-full' => ! $focusAreas])>
                        <label for="{{ $mode }}-timeframe">@txt('call_timeframe')</label>
                        <select id="{{ $mode }}-timeframe" wire:model="timeframe">@foreach($timeframes as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
                    </div>
                @endif
                @if($focusAreas)
                <div @class(['ckm-field', 'ckm-full' => ! $call])>
                    <label for="{{ $mode }}-focus">{{ $label($call ? 'call_agenda' : 'form_focus') }}</label>
                    <select id="{{ $mode }}-focus" wire:model="focus">@foreach($focusAreas as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
                </div>
                @endif
                <div class="ckm-field ckm-full">
                    <label for="{{ $mode }}-details">{{ $label($call ? 'call_details' : 'form_details') }}</label>
                    <textarea id="{{ $mode }}-details" wire:model="details" rows="{{ $call ? 3 : 4 }}" placeholder="@txt('form_details_hint')"></textarea>
                    @error('details')<p class="ckm-error">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="ckm-hp" aria-hidden="true"><label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label></div>
            @if($call)
                <p class="ckm-note" x-show="$wire.topic" x-cloak><x-ck-icon name="target" /> <span>@txt('call_about') <strong x-text="$wire.topic"></strong></span></p>
                <p class="ckm-note"><x-ck-icon name="clock" /> <span>{{ \App\Models\SiteContent::text('call_note') }}</span></p>
            @else
                <p class="ckm-note"><x-ck-icon name="shield" /> <span>{{ \App\Models\SiteContent::text('inquiry_note') }}</span></p>
            @endif
            @error('form')<p class="ckm-error" role="alert">{{ $message }}</p>@enderror
            <button type="submit" class="ckm-btn ckm-btn-block" wire:loading.attr="disabled">
                <x-ck-icon :name="$call ? 'calendar' : 'send'" /> {{ $label($call ? 'call_submit' : 'form_submit') }}
            </button>
        </form>
    @endif
</div>
