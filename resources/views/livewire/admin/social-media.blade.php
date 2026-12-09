<div class="col-12">
    <x-admin-table label="Social media" empty="No platforms." :size="20" class="mb-4">
        <x-slot:head><th>Platform</th><th>Link</th><th>On the website</th><th class="text-end">Actions</th></x-slot:head>
        @foreach($rows as $key => $row)
            <tr data-row wire:key="social-{{ $key }}">
                <td class="adm-cell-main"><span class="adm-social-name"><span class="adm-social-icon is-{{ $key }}"><x-social-icon :name="$key" size="16" /></span>{{ $row['name'] }}</span><button type="button" class="adm-expand" aria-expanded="false">Details</button></td>
                <td data-label="Link">@if($row['url'])<a href="{{ $row['url'] }}" target="_blank" rel="noopener noreferrer" class="adm-link-cut">{{ \Illuminate\Support\Str::limit($row['url'], 60) }}</a>@else<span class="text-muted">No link yet</span>@endif</td>
                <td data-label="On the website">
                    @if($row['shown'])<x-admin-badge tone="success">Shown</x-admin-badge>
                    @elseif($row['url'])<x-admin-badge tone="muted">Hidden</x-admin-badge>
                    @else<x-admin-badge tone="warning">Add a link</x-admin-badge>@endif
                </td>
                <td data-label="Actions" class="text-end">
                    <x-admin-actions :name="$row['name']">
                        <button type="button" role="menuitem" wire:click="edit('{{ $key }}')"><x-admin-icon name="pencil" size="15" /> {{ $row['url'] ? 'Edit link' : 'Add link' }}</button>
                        @if($row['url'])<button type="button" role="menuitem" wire:click="toggle('{{ $key }}')"><x-admin-icon :name="$row['shown'] ? 'eye' : 'check'" size="15" /> {{ $row['shown'] ? 'Hide from the website' : 'Show on the website' }}</button>@endif
                    </x-admin-actions>
                </td>
            </tr>
        @endforeach
    </x-admin-table>

    <div class="adm-card adm-list-card mb-4">
        <h3>Where the icons appear</h3>
        <ul class="adm-points mb-0"><li>In the News &amp; Updates section of the home page (choose what that section shows under Pages → News &amp; Updates).</li><li>In the website footer.</li><li>Only platforms that are switched on and have a link are shown, in the order of this list.</li></ul>
    </div>

    @if($platform)
        @php
            [$name, , , $example] = \App\Support\Social::PLATFORMS[$platform];
        @endphp
        <x-admin-dialog :title="$name" description="Paste the full address of your page." submit="save" size="sm" wire:key="social-dialog-{{ $platform }}">
            <div class="adm-field">
                <label class="form-label" for="s-url">Link</label>
                <input class="form-control" type="url" id="s-url" wire:model="url" placeholder="{{ $example }}" autocomplete="off">
                @error('url')<small class="text-danger d-block">{{ $message }}</small>@enderror
                <small class="text-muted d-block">For example: {{ $example }}</small>
            </div>
            <div class="form-check adm-field"><input class="form-check-input" type="checkbox" id="s-show" wire:model="show"><label class="form-check-label" for="s-show">Show the {{ $name }} icon on the website</label></div>
        </x-admin-dialog>
    @endif
</div>
