@php
    $down = collect($routes)->where('is_active', true)->count();
@endphp
<div class="col-12">
    <div class="adm-grid-3 mb-4">
        <x-admin-stat label="Pages" :value="count($routes)" icon="list" />
        <x-admin-stat label="Live" :value="count($routes) - $down" icon="circle-check" tone="success" />
        <x-admin-stat label="In maintenance" :value="$down" icon="construction" :tone="$down ? 'danger' : 'muted'" />
    </div>

    <div class="adm-card adm-list-card mb-4">
        <div class="adm-card-head">
            <div><h3>Whole website <x-admin-badge :tone="$globalActive ? 'danger' : 'success'">{{ $globalActive ? 'In maintenance' : 'Live' }}</x-admin-badge></h3><p class="text-muted m-0">{{ $globalMessage ?: 'Visitors see the standard maintenance message.' }}</p></div>
            <div class="adm-buttons">
                <button type="button" class="btn btn-secondary" wire:click="editGlobal"><x-admin-icon name="pencil" size="14" /> Message</button>
                @if($globalActive)
                    <button type="button" class="btn btn-primary" wire:click="toggleGlobal">Put website back online</button>
                @else
                    <button type="button" class="btn btn-danger" x-on:click="$dispatch('ask', { title: 'Take the whole website offline?', text: 'Every visitor will see the maintenance page until you put it back online.', button: 'Take offline', run: () => $wire.toggleGlobal() })"><x-admin-icon name="power" size="14" /> Take website offline</button>
                @endif
            </div>
        </div>
    </div>

    <x-admin-table label="Pages" :size="20" class="mb-4" empty="No pages found. Run php artisan db:seed --class=MaintenanceRoutesSeeder.">
        <x-slot:right>
            <button type="button" class="btn btn-secondary" x-on:click="$dispatch('ask', { title: 'Put every page in maintenance?', text: 'The whole website will show the maintenance page.', button: 'Put in maintenance', run: () => $wire.enableAll() })">All in maintenance</button>
            <button type="button" class="btn btn-secondary" x-on:click="$dispatch('ask', { title: 'Put every page back online?', text: 'All pages and the whole website become live again.', button: 'Put online', run: () => $wire.disableAll() })">All live</button>
        </x-slot:right>
        <x-slot:head><th>Page</th><th>Address</th><th>Status</th><th>Message</th><th class="text-end">Actions</th></x-slot:head>
        @foreach($routes as $route)
            <tr data-row wire:key="route-{{ $route['id'] }}">
                <td class="adm-cell-main"><span>{{ $route['name'] }}</span><button type="button" class="adm-expand" aria-expanded="false">Details</button></td>
                <td data-label="Address"><code>{{ $route['path'] }}</code></td>
                <td data-label="Status"><x-admin-badge :tone="$route['is_active'] ? 'danger' : 'success'">{{ $route['is_active'] ? 'Maintenance' : 'Live' }}</x-admin-badge></td>
                <td data-label="Message">{{ $route['message'] ?: '—' }}</td>
                <td data-label="Actions" class="text-end">
                    <x-admin-actions :name="$route['name']">
                        <button type="button" role="menuitem" wire:click="toggleRoute({{ $route['id'] }})"><x-admin-icon name="power" size="15" /> {{ $route['is_active'] ? 'Put online' : 'Put in maintenance' }}</button>
                        <button type="button" role="menuitem" wire:click="startEdit({{ $route['id'] }})"><x-admin-icon name="pencil" size="15" /> Edit message</button>
                    </x-admin-actions>
                </td>
            </tr>
        @endforeach
    </x-admin-table>

    @livewire('admin.screen-texts', ['screen' => 'maintenance'], key('texts'))

    @if($editingGlobal)
        <x-admin-dialog title="Message for the whole website" description="Leave empty for the standard message." submit="saveGlobalMessage" close="cancelEdit" wire:key="dialog-global">
            <label class="form-label" for="i-global">Message</label><textarea class="form-control" rows="4" id="i-global" wire:model="globalMessage"></textarea>
        </x-admin-dialog>
    @elseif($editingId)
        <x-admin-dialog :title="'Message: '.(collect($routes)->firstWhere('id', $editingId)['name'] ?? '')" description="Leave empty for the standard message." submit="saveMessage" close="cancelEdit" wire:key="dialog-{{ $editingId }}">
            <label class="form-label" for="i-message">Message</label><textarea class="form-control" rows="4" id="i-message" wire:model="editingMessage"></textarea>
        </x-admin-dialog>
    @endif
</div>
