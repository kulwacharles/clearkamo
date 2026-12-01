@props(['search' => true, 'empty' => 'No records found.', 'size' => 10, 'label' => 'Records'])
{{-- Data table with search, paging and a phone layout. Rows carry data-row; cells carry data-label. --}}
<div {{ $attributes->class('adm-table') }} x-data="admTable({{ (int) $size }})" x-on:adm-refresh.window="apply()">
    @if($search || isset($right))
        <div class="adm-table-top">
            @if($search)<label class="adm-search"><x-admin-icon name="search" /><span class="visually-hidden">Search</span><input type="search" class="form-control" placeholder="Search..." x-model="query" x-on:input="page = 0; apply()"></label>@else<span></span>@endif
            @isset($right)<div class="adm-table-right">{{ $right }}</div>@endisset
        </div>
    @endif
    <div class="adm-table-scroll">
        <table aria-label="{{ $label }}">
            <thead><tr>{{ $head }}</tr></thead>
            <tbody x-ref="body">{{ $slot }}<tr class="adm-empty" x-show="total === 0"><td colspan="20">{{ $empty }}</td></tr></tbody>
        </table>
    </div>
    <div class="adm-table-foot" wire:ignore>
        <span>Showing <span x-text="total ? page * size + 1 : 0">0</span>–<span x-text="Math.min(total, (page + 1) * size)">0</span> of <span x-text="total">0</span></span>
        <span class="adm-pager">
            <button type="button" class="btn btn-secondary btn-sm" aria-label="Previous page" x-on:click="page--; apply()" x-bind:disabled="page === 0"><x-admin-icon name="chevron-left" /></button>
            <span x-text="(page + 1) + ' / ' + pages">1 / 1</span>
            <button type="button" class="btn btn-secondary btn-sm" aria-label="Next page" x-on:click="page++; apply()" x-bind:disabled="page >= pages - 1"><x-admin-icon name="chevron-right" /></button>
        </span>
    </div>
</div>
