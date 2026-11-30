@php
    $call = $mode === 'call';
    $fields = [
        'full_name' => [$call ? 'Your Full Name & Title *' : 'Your Name & Title *', 'text', 'e.g. Dr. Amani Mwita, Director', 'name'],
        'email' => [$call ? 'Work Email *' : 'Institutional Email *', 'email', 'name@organization.org', 'email'],
        'company_name' => ['Organisation / Ministry *', 'text', 'e.g. Ministry of Health', 'organization'],
    ];
@endphp
<div @if($call) x-on:open-call.window="$wire.topic = $event.detail?.topic ?? ''; $wire.submitted = false" @endif>
    @if($submitted)
        <div class="ckm-success" role="status">
            <x-ck-icon name="check" size="44" />
            <h3>{{ $call ? 'Call requested' : 'Inquiry received' }}</h3>
            <p>Thank you. Our team in Dar es Salaam will review your request and reply by email.</p>
            <button type="button" class="ckm-textbtn" wire:click="$set('submitted', false)">Submit another</button>
        </div>
    @else
        <form wire:submit="submit" class="ckm-form" novalidate>
            <div class="ckm-form-grid">
                @foreach($fields as $field => [$label, $type, $placeholder, $autocomplete])
                    <div @class(['ckm-field', 'ckm-full' => $field === 'company_name'])>
                        <label for="{{ $mode }}-{{ $field }}">{{ $label }}</label>
                        <input id="{{ $mode }}-{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" required @error($field) aria-invalid="true" aria-describedby="{{ $mode }}-{{ $field }}-error" @enderror>
                        @error($field)<p class="ckm-error" id="{{ $mode }}-{{ $field }}-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                @if($call)
                    <div class="ckm-field">
                        <label for="{{ $mode }}-timeframe">Preferred Timeframe</label>
                        <select id="{{ $mode }}-timeframe" wire:model="timeframe">@foreach($timeframes as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
                    </div>
                @endif
                <div @class(['ckm-field', 'ckm-full' => ! $call])>
                    <label for="{{ $mode }}-focus">{{ $call ? 'Call Agenda Focus' : 'Program Focus Area *' }}</label>
                    <select id="{{ $mode }}-focus" wire:model="focus">@foreach($focusAreas as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
                </div>
                <div class="ckm-field ckm-full">
                    <label for="{{ $mode }}-details">{{ $call ? 'Specific Context or Challenge' : 'Program Scope, Challenge or Quotation Requirements' }}</label>
                    <textarea id="{{ $mode }}-details" wire:model="details" rows="{{ $call ? 3 : 4 }}" placeholder="Briefly describe the initiative, target districts, timeline, and whether you are requesting an introductory discussion or short proposal..."></textarea>
                    @error('details')<p class="ckm-error">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="ckm-hp" aria-hidden="true"><label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label></div>
            @if($call)
                <p class="ckm-note" x-show="$wire.topic" x-cloak><x-ck-icon name="target" /> <span>About: <strong x-text="$wire.topic"></strong></span></p>
                <p class="ckm-note"><x-ck-icon name="clock" /> <span>We accommodate East Africa Time (EAT), GMT, and EST timezones.</span></p>
            @else
                <p class="ckm-note"><x-ck-icon name="shield" /> <span>Confidentiality guaranteed. Direct oversight by Dar es Salaam leadership.</span></p>
            @endif
            @error('form')<p class="ckm-error" role="alert">{{ $message }}</p>@enderror
            <button type="submit" class="ckm-btn ckm-btn-block" wire:loading.attr="disabled">
                <x-ck-icon :name="$call ? 'calendar' : 'send'" /> {{ $call ? 'Confirm Scoping Call Request' : 'Submit Inquiry / Request Quotation' }}
            </button>
        </form>
    @endif
</div>
