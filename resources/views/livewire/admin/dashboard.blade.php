<div class="col-12">
    <style>
        .visitor-dashboard .metric-card {
            border: 1px solid var(--admin-border);
            border-radius: 14px;
            background: var(--admin-surface);
            padding: 18px;
            box-shadow: var(--admin-shadow);
            height: 100%;
        }
        .visitor-dashboard .metric-label {
            font-size: 12px;
            color: var(--admin-muted);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 6px;
        }
        .visitor-dashboard .metric-value {
            font-size: 30px;
            font-weight: 700;
            color: var(--admin-text);
            line-height: 1.1;
            margin: 0;
        }
        .visitor-dashboard .panel {
            border: 1px solid var(--admin-border);
            border-radius: 14px;
            background: var(--admin-surface);
            box-shadow: var(--admin-shadow);
            padding: 18px;
        }
        .visitor-dashboard .panel-title {
            color: var(--admin-text);
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 14px;
        }
        .visitor-dashboard .table th,
        .visitor-dashboard .table td {
            color: var(--admin-text);
            border-color: var(--admin-border);
            background: transparent;
        }
        .visitor-dashboard .filters .btn {
            border-radius: 10px;
        }
    </style>

    <div class="visitor-dashboard">
        <div class="adm-buttons mb-4">
            <span class="text-muted">{{ \Illuminate\Support\Carbon::parse($dateFrom)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($dateTo)->format('d M Y') }}</span>
            <button class="btn btn-secondary btn-sm" type="button" wire:click="setPreset('7d')">7 days</button>
            <button class="btn btn-secondary btn-sm" type="button" wire:click="setPreset('30d')">30 days</button>
            <button class="btn btn-secondary btn-sm" type="button" wire:click="setPreset('3m')">3 months</button>
            <button class="btn btn-primary btn-sm" type="button" wire:click="openDialog"><x-admin-icon name="calendar-days" size="14" /> Choose dates</button>
        </div>
        @if($open)
            <x-admin-dialog title="Choose dates" submit="applyDates" wire:key="dialog">
                <div class="row">
                    <div class="col-md-6 adm-field"><label class="form-label" for="i-from">From</label><input type="date" class="form-control" id="i-from" wire:model="pick.from">@error('pick.from')<small class="text-danger">{{ $message }}</small>@enderror</div>
                    <div class="col-md-6 adm-field"><label class="form-label" for="i-to">To</label><input type="date" class="form-control" id="i-to" wire:model="pick.to">@error('pick.to')<small class="text-danger">{{ $message }}</small>@enderror</div>
                    <div class="col-md-6 adm-field"><label class="form-label" for="i-group">Group by</label><select class="form-select" id="i-group" wire:model="pick.group"><option value="day">Day</option><option value="month">Month</option></select></div>
                </div>
            </x-admin-dialog>
        @endif

        <div class="adm-grid-4 mb-4">
            <x-admin-stat label="Total visits" :value="number_format($totalVisits)" icon="eye" />
            <x-admin-stat label="Unique visitors" :value="number_format($uniqueVisitors)" icon="users" tone="success" />
            <x-admin-stat label="Unique pages" :value="number_format($uniquePages)" icon="file-text" tone="muted" />
            <x-admin-stat label="Average daily visits" :value="number_format($avgDailyVisits)" icon="calendar-days" tone="warning" />
            <x-admin-stat label="New visitors" :value="number_format($newVisitors)" icon="user-plus" />
            <x-admin-stat label="Returning" :value="number_format($returningVisitors)" icon="repeat" tone="success" />
            <x-admin-stat label="Total searches" :value="number_format($totalSearches)" icon="search" tone="muted" />
            <x-admin-stat label="Unique search terms" :value="number_format($uniqueSearchTerms)" icon="hash" tone="warning" />
        </div>

        <div class="row">
            <div class="col-xl-8 mb_30">
                <div class="panel">
                    <h4 class="panel-title">Visitor Trend</h4>
                    <div style="height: 340px;" wire:ignore>
                        <canvas id="visitorTrendChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 mb_30">
                <div class="panel">
                    <h4 class="panel-title">Device Split</h4>
                    <div style="height: 340px;" wire:ignore>
                        <canvas id="visitorDeviceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 mb_30">
                <div class="panel">
                    <h4 class="panel-title">Hourly Traffic</h4>
                    <div style="height: 320px;" wire:ignore>
                        <canvas id="visitorHourlyChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 mb_30">
                <div class="panel">
                    <h4 class="panel-title">Top Referrers</h4>
                    <div style="height: 320px;" wire:ignore>
                        <canvas id="visitorReferrerChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 mb_30">
                <div class="panel">
                    <h4 class="panel-title">Search Trend</h4>
                    <div style="height: 300px;" wire:ignore>
                        <canvas id="searchTrendChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 mb_30">
                <div class="panel">
                    <h4 class="panel-title">Top Search Terms</h4>
                    <div style="height: 300px;" wire:ignore>
                        <canvas id="topSearchTermsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="adm-subtitle">Recent searches</h3>
        <x-admin-table label="Recent searches" class="mb-4" empty="No searches in these dates.">
            <x-slot:head><th>Term</th><th>Page</th><th>Source</th><th>IP</th><th class="text-end">Time</th></x-slot:head>
            @foreach($recentSearches as $search)
                <tr data-row><td class="adm-cell-main"><span>{{ $search['term'] }}</span><button type="button" class="adm-expand" aria-expanded="false">Details</button></td><td data-label="Page">{{ $search['path'] ?: '—' }}</td><td data-label="Source">{{ $search['source'] }}</td><td data-label="IP">{{ $search['ip_address'] ?: '—' }}</td><td data-label="Time" class="text-end text-nowrap">{{ $search['searched_at'] ?: '—' }}</td></tr>
            @endforeach
        </x-admin-table>
        <h3 class="adm-subtitle">Top pages</h3>
        <x-admin-table label="Top pages" class="mb-4" empty="No visits in these dates.">
            <x-slot:head><th>Page</th><th class="text-end">Visits</th></x-slot:head>
            @foreach($topPages as $page)
                <tr data-row><td class="adm-cell-main"><span>{{ $page['path'] }}</span><button type="button" class="adm-expand" aria-expanded="false">Details</button></td><td data-label="Visits" class="text-end">{{ number_format($page['total']) }}</td></tr>
            @endforeach
        </x-admin-table>
    </div>

    <script>
        (function () {
            let trendChart;
            let hourlyChart;
            let deviceChart;
            let referrerChart;
            let searchTrendChart;
            let topSearchTermsChart;

            const buildTrendChart = (labels, values) => {
                const el = document.getElementById('visitorTrendChart');
                if (!el || typeof Chart === 'undefined') return;

                const ctx = el.getContext('2d');
                if (trendChart) {
                    trendChart.destroy();
                }

                trendChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels || [],
                        datasets: [{
                            label: 'Visits',
                            data: values || [],
                            borderColor: '#0891b2',
                            backgroundColor: (() => { const fade = ctx.createLinearGradient(0, 0, 0, 320); fade.addColorStop(0, 'rgba(0,211,243,.45)'); fade.addColorStop(1, 'rgba(0,211,243,0)'); return fade; })(),
                            borderWidth: 2,
                            fill: true,
                            lineTension: 0.35,
                            pointRadius: 0, pointHoverRadius: 5,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                    },
                });
            };

            const buildHourlyChart = (labels, values) => {
                const el = document.getElementById('visitorHourlyChart');
                if (!el || typeof Chart === 'undefined') return;

                const ctx = el.getContext('2d');
                if (hourlyChart) hourlyChart.destroy();

                hourlyChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels || [],
                        datasets: [{
                            label: 'Visits',
                            data: values || [],
                            backgroundColor: 'rgba(6,182,212,0.7)',
                            borderColor: '#06b6d4',
                            borderWidth: 1,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                    },
                });
            };

            const buildDeviceChart = (labels, values) => {
                const el = document.getElementById('visitorDeviceChart');
                if (!el || typeof Chart === 'undefined') return;

                const ctx = el.getContext('2d');
                if (deviceChart) deviceChart.destroy();

                deviceChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels || [],
                        datasets: [{
                            data: values || [],
                            backgroundColor: ['#0891b2', '#1d293d', '#00d3f3', '#94a3b8'],
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } },
                    },
                });
            };

            const buildReferrerChart = (labels, values) => {
                const el = document.getElementById('visitorReferrerChart');
                if (!el || typeof Chart === 'undefined') return;

                const ctx = el.getContext('2d');
                if (referrerChart) referrerChart.destroy();

                referrerChart = new Chart(ctx, {
                    type: 'horizontalBar',
                    data: {
                        labels: labels || [],
                        datasets: [{
                            label: 'Visits',
                            data: values || [],
                            backgroundColor: 'rgba(8,145,178,0.7)',
                            borderColor: '#0891b2',
                            borderWidth: 1,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                    },
                });
            };

            const buildSearchTrendChart = (labels, values) => {
                const el = document.getElementById('searchTrendChart');
                if (!el || typeof Chart === 'undefined') return;

                const ctx = el.getContext('2d');
                if (searchTrendChart) searchTrendChart.destroy();

                searchTrendChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels || [],
                        datasets: [{
                            label: 'Searches',
                            data: values || [],
                            borderColor: '#1d4ed8',
                            backgroundColor: 'rgba(29, 78, 216, 0.18)',
                            borderWidth: 2,
                            fill: true,
                            lineTension: 0.35,
                            pointRadius: 0, pointHoverRadius: 5,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                    },
                });
            };

            const buildTopSearchTermsChart = (labels, values) => {
                const el = document.getElementById('topSearchTermsChart');
                if (!el || typeof Chart === 'undefined') return;

                const ctx = el.getContext('2d');
                if (topSearchTermsChart) topSearchTermsChart.destroy();

                topSearchTermsChart = new Chart(ctx, {
                    type: 'horizontalBar',
                    data: {
                        labels: labels || [],
                        datasets: [{
                            label: 'Searches',
                            data: values || [],
                            backgroundColor: 'rgba(37,99,235,0.75)',
                            borderColor: '#1d4ed8',
                            borderWidth: 1,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                    },
                });
            };

            document.addEventListener('livewire:initialized', () => {
                buildTrendChart(@json($trendLabels), @json($trendValues));
                buildHourlyChart(@json($hourlyLabels), @json($hourlyValues));
                buildDeviceChart(@json($deviceLabels), @json($deviceValues));
                buildReferrerChart(@json($referrerLabels), @json($referrerValues));
                buildSearchTrendChart(@json($searchTrendLabels), @json($searchTrendValues));
                buildTopSearchTermsChart(@json(collect($topSearchTerms)->pluck('term')->toArray()), @json(collect($topSearchTerms)->pluck('total')->map(fn ($v) => (int) $v)->toArray()));

                Livewire.on('visitor-analytics-updated', (event) => {
                    const payload = Array.isArray(event) ? event[0] : event;
                    buildTrendChart(payload?.trendLabels || [], payload?.trendValues || []);
                    buildHourlyChart(payload?.hourlyLabels || [], payload?.hourlyValues || []);
                    buildDeviceChart(payload?.deviceLabels || [], payload?.deviceValues || []);
                    buildReferrerChart(payload?.referrerLabels || [], payload?.referrerValues || []);
                    buildSearchTrendChart(payload?.searchTrendLabels || [], payload?.searchTrendValues || []);
                    buildTopSearchTermsChart(payload?.topSearchLabels || [], payload?.topSearchValues || []);
                });
            });
        })();
    </script>
</div>
