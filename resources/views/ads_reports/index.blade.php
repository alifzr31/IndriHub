<x-layouts.app title="Laporan Iklan - IndriHub">

    <div class="max-w-full mx-auto pb-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-chart-line-core-regular text-blue-600"></i>
                    Laporan Iklan
                </h1>
                <p class="text-sm text-slate-500">Kelola data metrik dan performa iklan Anda.</p>
            </div>
            @can('create-ads-report')
                <div>
                    <a href="{{ route('ads-reports.create') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-add-core-regular text-lg"></i>
                        Tambah Laporan
                    </a>
                </div>
            @endcan
        </div>


        @if (session('success'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-emerald-50 p-4 border border-emerald-200">
                <i class="mgc mgc-check-circle-core-regular text-emerald-500 text-xl shrink-0"></i>
                <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Filter Card -->
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 mb-4">
            <!-- Platform Filter Pills -->
            <div class="flex flex-wrap items-center gap-2 mb-4 pb-4 border-b border-slate-100">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider mr-1">Platform:</span>
                <a href="{{ route('ads-reports.index', array_merge(request()->except('platform', 'page'))) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition-all duration-150 ease-out {{ !$platformFilter ? 'bg-slate-800 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    <i class="mgc mgc-grid-core-regular"></i>
                    Semua
                </a>
                @foreach ($platforms as $platform)
                    <a href="{{ route('ads-reports.index', array_merge(request()->except('platform', 'page'), ['platform' => $platform->value])) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition-all duration-150 ease-out {{ $platformFilter && $platformFilter->value === $platform->value ? 'bg-blue-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                        <i class="mgc {{ $platform->icon() }}"></i>
                        {{ $platform->label() }}
                    </a>
                @endforeach
            </div>

            <!-- Period Filter -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <!-- Quick Pills -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider shrink-0">Periode:</span>
                    @foreach (['all' => 'Semua', 'today' => 'Hari Ini', 'month' => 'Bulan Ini', 'year' => 'Tahun Ini'] as $val => $label)
                        @php $active = (request('period', 'all') === $val && !request('date_from')); @endphp
                        <a href="{{ route('ads-reports.index', array_merge(request()->except('period', 'date_from', 'date_to', 'page'), ['period' => $val])) }}"
                            class="px-3 py-1.5 rounded-full text-xs font-medium transition-all duration-150 ease-out {{ $active ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <!-- Custom Date Range -->
                <form action="{{ route('ads-reports.index') }}" method="GET"
                    class="flex flex-col sm:flex-row items-center gap-2 sm:ml-auto w-full sm:w-auto mt-3 sm:mt-0">
                    @foreach (request()->except('date_from', 'date_to', 'page', 'period') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                            class="flex-1 sm:w-auto px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 min-w-0">
                        <span class="text-slate-400 text-xs shrink-0">s/d</span>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                            class="flex-1 sm:w-auto px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 min-w-0">
                    </div>
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button type="submit"
                            class="flex-1 sm:flex-none px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white text-xs font-medium rounded-lg transition-all duration-150 ease-out active:scale-95 text-center">
                            Filter
                        </button>
                        @if (request('date_from') || (request('period') && request('period') !== 'all') || request('platform'))
                            <a href="{{ route('ads-reports.index', array_merge(request()->except('period', 'date_from', 'date_to', 'platform', 'page'))) }}"
                                class="flex-1 sm:flex-none text-center px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-medium rounded-lg transition-all duration-150 ease-out">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if (request('date_from') || (request('period') && request('period') !== 'all'))
                <div class="mt-2.5 pt-2.5 border-t border-slate-100 text-xs text-slate-500">
                    Menampilkan data untuk:
                    <span class="font-semibold text-slate-700">
                        @if (request('date_from'))
                            {{ \Carbon\Carbon::parse(request('date_from'))->format('d M Y') }} s/d
                            {{ \Carbon\Carbon::parse(request('date_to', now()))->format('d M Y') }}
                        @elseif(request('period') === 'today')
                            Hari Ini ({{ now()->format('d M Y') }})
                        @elseif(request('period') === 'month')
                            Bulan {{ now()->isoFormat('MMMM YYYY') }}
                        @elseif(request('period') === 'year')
                            Tahun {{ now()->year }}
                        @endif
                    </span>
                </div>
            @endif
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
            <x-stat-card title="Total Biaya Iklan (Cost)" value="Rp {{ number_format($totalCost, 0, ',', '.') }}"
                icon="mgc-target-core-regular" iconBg="bg-rose-100" iconColor="text-rose-600" />
            <x-stat-card title="Total Pendapatan (Revenue)" value="Rp {{ number_format($totalRevenue, 0, ',', '.') }}"
                icon="mgc-wallet-core-regular" iconBg="bg-emerald-100" iconColor="text-emerald-600" />
            <x-stat-card title="Rata-rata ROAS" value="{{ number_format($avgRoas, 2, ',', '.') }}x"
                icon="mgc-percentage-core-regular" iconBg="bg-blue-100" iconColor="text-blue-600"
                valueColor="{{ $avgRoas >= 3 ? 'text-emerald-600' : 'text-amber-600' }}" />
        </div>

        <!-- Chart Section -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-800 flex items-center gap-2">
                    <i class="mgc mgc-presentation-line-core-regular text-blue-600"></i>
                    Tren Performa (Cost vs Revenue)
                </h3>
            </div>
            <div class="w-full h-72">
                <canvas id="adsPerformanceChart"></canvas>
            </div>
        </div>



        <!-- Card Datatable -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <!-- Search Form -->
                <form action="{{ route('ads-reports.index') }}" method="GET" class="w-full sm:w-80">
                    @if (request('platform'))
                        <input type="hidden" name="platform" value="{{ request('platform') }}">
                    @endif
                    @if (request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                    @endif
                    @if (request('period') && request('period') !== 'all')
                        <input type="hidden" name="period" value="{{ request('period') }}">
                    @endif
                    @if (request('date_from'))
                        <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                        <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                    @endif
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="Cari nama campaign...">
                    </div>
                </form>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2 mt-4 sm:mt-0">
                    @can('import-ads-report')
                        <a href="{{ route('ads-reports.template') }}"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-download-core-regular text-lg"></i>
                            Unduh Template
                        </a>
                        <button type="button" onclick="document.getElementById('import-file-input').click();"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-upload-core-regular text-lg"></i>
                            Import Excel
                        </button>
                    @endcan
                    @can('export-ads-report')
                        <a href="{{ route('ads-reports.export') }}"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-download-2-core-regular text-lg"></i>
                            Export Excel
                        </a>
                    @endcan

                    <form id="import-form" action="{{ route('ads-reports.import') }}" method="POST"
                        enctype="multipart/form-data" class="hidden">
                        @csrf
                        <input type="file" id="import-file-input" name="file" accept=".xlsx,.xls,.csv"
                            onchange="if(this.value) document.getElementById('import-form').submit();" class="hidden">
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-200 text-sm text-left text-slate-600">
                    <thead
                        class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="report_date" label="Tanggal" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="ads_platform_name" label="Platform" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="campaign_name" label="Campaign" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="cost" label="Biaya (Cost)" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="revenue" label="Pendapatan (Revenue)" /></th>
                            <th scope="col" class="px-4 py-3">RoAS</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($reports as $report)
                            <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $report->formatted_report_date }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span
                                        class="px-2.5 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-700">
                                        {{ $report->ads_platform_name->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $report->campaign_name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-red-600">{{ $report->formatted_cost }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-emerald-600">
                                    {{ $report->formatted_revenue }}</td>
                                <td
                                    class="px-4 py-3 whitespace-nowrap font-bold {{ $report->roas >= 3 ? 'text-emerald-500' : 'text-amber-500' }}">
                                    {{ $report->formatted_roas }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('edit-ads-report')
                                            <a href="{{ route('ads-reports.edit', $report->id) }}"
                                                class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                title="Edit">
                                                <i class="mgc mgc-edit-core-regular text-lg"></i>
                                            </a>
                                        @endcan
                                        @can('delete-ads-report')
                                            <form action="{{ route('ads-reports.destroy', $report->id) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                    title="Hapus">
                                                    <i class="mgc mgc-delete-2-core-regular text-lg"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white">
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="mgc mgc-sad-core-regular text-4xl mb-3 text-slate-300"></i>
                                        <p>Data laporan iklan tidak ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                class="p-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-sm text-slate-500">
                    Menampilkan <span class="font-bold text-slate-700">{{ $reports->firstItem() ?? 0 }}</span> sampai
                    <span class="font-bold text-slate-700">{{ $reports->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-slate-700">{{ $reports->total() }}</span> data
                </div>
                @if ($reports->hasPages())
                    <div>
                        {{ $reports->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('adsPerformanceChart');
                if (ctx) {
                    const chartLabels = {!! json_encode($chartLabels) !!};
                    const chartCostData = {!! json_encode($chartCostData) !!};
                    const chartRevenueData = {!! json_encode($chartRevenueData) !!};

                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: chartLabels,
                            datasets: [{
                                    label: 'Cost (Rp)',
                                    data: chartCostData,
                                    borderColor: '#e11d48', // rose-600
                                    backgroundColor: 'rgba(225, 29, 72, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#e11d48'
                                },
                                {
                                    label: 'Revenue (Rp)',
                                    data: chartRevenueData,
                                    borderColor: '#059669', // emerald-600
                                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#059669'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false,
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        usePointStyle: true,
                                        boxWidth: 8,
                                        font: {
                                            family: "'Inter', sans-serif",
                                            size: 12
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                                    titleFont: {
                                        family: "'Inter', sans-serif",
                                        size: 13
                                    },
                                    bodyFont: {
                                        family: "'Inter', sans-serif",
                                        size: 12
                                    },
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: function(context) {
                                            let label = context.dataset.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            if (context.parsed.y !== null) {
                                                label += new Intl.NumberFormat('id-ID', {
                                                    style: 'currency',
                                                    currency: 'IDR',
                                                    minimumFractionDigits: 0
                                                }).format(context.parsed.y);
                                            }
                                            return label;
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false,
                                        drawBorder: false
                                    },
                                    ticks: {
                                        font: {
                                            family: "'Inter', sans-serif",
                                            size: 11
                                        },
                                        color: '#64748b'
                                    }
                                },
                                y: {
                                    border: {
                                        display: false
                                    },
                                    grid: {
                                        color: '#f1f5f9',
                                        drawBorder: false
                                    },
                                    ticks: {
                                        font: {
                                            family: "'Inter', sans-serif",
                                            size: 11
                                        },
                                        color: '#64748b',
                                        callback: function(value) {
                                            return new Intl.NumberFormat('id-ID', {
                                                notation: "compact",
                                                compactDisplay: "short"
                                            }).format(value);
                                        }
                                    },
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>
