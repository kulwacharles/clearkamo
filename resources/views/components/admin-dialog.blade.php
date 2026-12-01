@props(['title', 'description' => null, 'close' => 'cancel', 'submit' => null, 'size' => 'md'])
{{-- Pop-up dialog. Shown while rendered; "close" is the Livewire method that hides it. --}}
<div class="adm-dialog" x-data="admDialog(@js($close))" x-on:keydown.escape.window="leave()" x-on:keydown.tab="trap($event)" x-on:input="dirty = true" x-on:change="dirty = true" x-on:keydown="if ($event.target.isContentEditable && $event.key.length === 1) dirty = true" {{ $attributes }}>
    <{{ $submit ? 'form' : 'div' }} @if($submit) wire:submit="{{ $submit }}" novalidate @endif class="adm-dialog-box is-{{ $size }}" role="dialog" aria-modal="true" aria-label="{{ $title }}" tabindex="-1" x-ref="box">
        <header>
            <h2>{{ $title }}</h2>
            @if($description)<p>{{ $description }}</p>@endif
            <button type="button" class="adm-dialog-x" aria-label="Close" x-on:click="leave()"><x-admin-icon name="x" /></button>
        </header>
        <div class="adm-dialog-body">{{ $slot }}</div>
        <footer>
            @isset($footer)
                {{ $footer }}
            @else
                <button type="button" class="btn btn-secondary" x-on:click="leave()">{{ $submit ? 'Cancel' : 'Close' }}</button>
                @if($submit)<button type="submit" class="btn btn-primary" wire:loading.attr="disabled"><span wire:loading.remove wire:target="{{ $submit }}">Save changes</span><span wire:loading wire:target="{{ $submit }}">Saving…</span></button>@endif
            @endisset
        </footer>
    </{{ $submit ? 'form' : 'div' }}>
</div>
