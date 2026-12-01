@props(['name'])
{{-- Three-dot menu of a table row. The menu is fixed so the table never cuts it off. --}}
<div class="adm-actions-menu" x-data="admMenu" x-on:click.outside="open = false" x-on:keydown.escape.stop="hide()" x-on:scroll.window.capture="open = false" x-on:resize.window="open = false">
    <button type="button" class="adm-iconbtn" aria-label="Actions for {{ $name }}" aria-haspopup="menu" x-bind:aria-expanded="open" x-ref="button" x-on:click="toggle()"><x-admin-icon name="ellipsis-vertical" size="18" /></button>
    <div class="adm-menu" role="menu" x-ref="menu" x-show="open" x-bind:style="place" style="display:none" x-on:click="open = false" x-on:keydown.arrow-down.prevent="step(1)" x-on:keydown.arrow-up.prevent="step(-1)" x-on:keydown.tab="open = false">{{ $slot }}</div>
</div>
