<div class="col-12">
    <x-admin-table label="Business inquiries" empty="No business inquiries yet." class="mb-4">
        <x-slot:head><th>Name</th><th>Organisation</th><th>Email</th><th>Status</th><th>Submitted</th><th class="text-end">Actions</th></x-slot:head>
        @foreach($inquiries as $inquiry)
            <tr data-row wire:key="inquiry-{{ $inquiry->id }}">
                <td class="adm-cell-main"><span>{{ $inquiry->full_name }}</span><button type="button" class="adm-expand" aria-expanded="false">Details</button></td>
                <td data-label="Organisation">{{ $inquiry->company_name }}</td>
                <td data-label="Email">{{ $inquiry->email }}</td>
                <td data-label="Status"><x-admin-badge :tone="$inquiry->status === 'reviewed' ? 'success' : 'warning'">{{ ucfirst($inquiry->status) }}</x-admin-badge></td>
                <td data-label="Submitted" class="text-nowrap">{{ optional($inquiry->created_at)->format('d M Y H:i') }}</td>
                <td data-label="Actions" class="text-end">
                    <x-admin-actions :name="$inquiry->full_name">
                        <button type="button" role="menuitem" wire:click="viewInquiry({{ $inquiry->id }})"><x-admin-icon name="eye" size="15" /> View</button>
                        @if($inquiry->status !== 'reviewed')<button type="button" role="menuitem" wire:click="markReviewed({{ $inquiry->id }})"><x-admin-icon name="check" size="15" /> Mark reviewed</button>@endif
                    </x-admin-actions>
                </td>
            </tr>
        @endforeach
    </x-admin-table>

    @livewire('admin.screen-texts', ['screen' => 'business-inquiries'], key('texts'))

    @if($selectedInquiry)
        <x-admin-dialog title="Inquiry details" :description="optional($selectedInquiry->created_at)->format('d M Y H:i')" wire:key="inquiry-dialog-{{ $selectedId }}">
            <dl class="adm-dl">
                <div><dt>Name</dt><dd>{{ $selectedInquiry->full_name }}</dd></div>
                <div><dt>Organisation</dt><dd>{{ $selectedInquiry->company_name }}</dd></div>
                <div><dt>Email</dt><dd><a href="mailto:{{ $selectedInquiry->email }}">{{ $selectedInquiry->email }}</a></dd></div>
                <div><dt>Phone</dt><dd>{{ $selectedInquiry->phone ?: '—' }}</dd></div>
                <div class="is-wide"><dt>Message</dt><dd class="adm-pre">{{ $selectedInquiry->business_summary }}</dd></div>
            </dl>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" x-on:click="leave()">Close</button>
                @if($selectedInquiry->status !== 'reviewed')<button type="button" class="btn btn-primary" wire:click="markReviewed({{ $selectedId }})"><x-admin-icon name="check" /> Mark reviewed</button>@endif
            </x-slot:footer>
        </x-admin-dialog>
    @endif
</div>
