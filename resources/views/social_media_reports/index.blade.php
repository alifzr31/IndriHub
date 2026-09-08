<x-layouts.app title="Laporan Sosmed - IndriHub">

    <div class="max-w-full mx-auto pb-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-thumb-up-core-regular text-blue-600"></i>
                    Laporan Sosmed
                </h1>
                <p class="text-sm text-slate-500">Pantau performa konten dan engagement social media.</p>
            </div>
            @can('create-social-media-report')
                <div>
                    <a href="{{ route('social-media-reports.create') }}"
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
                <a href="{{ route('social-media-reports.index', array_merge(request()->except('platform', 'page'))) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition-all duration-150 ease-out {{ !$platformFilter ? 'bg-slate-800 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    <i class="mgc mgc-grid-core-regular"></i>
                    Semua
                </a>
                @foreach ($platforms as $platform)
                    <a href="{{ route('social-media-reports.index', array_merge(request()->except('platform', 'page'), ['platform' => $platform->value])) }}"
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
                        <a href="{{ route('social-media-reports.index', array_merge(request()->except('period', 'date_from', 'date_to', 'page'), ['period' => $val])) }}"
                            class="px-3 py-1.5 rounded-full text-xs font-medium transition-all duration-150 ease-out {{ $active ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <!-- Custom Date Range -->
                <form action="{{ route('social-media-reports.index') }}" method="GET"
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
                            <a href="{{ route('social-media-reports.index', array_merge(request()->except('period', 'date_from', 'date_to', 'platform', 'page'))) }}"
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
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <x-stat-card title="Total Followers / Subscribers"
                value="{{ number_format($totalAudiences, 0, ',', '.') }}" icon="mgc-group-3-core-regular"
                iconBg="bg-blue-100" iconColor="text-blue-600">

                <x-slot name="valueSuffix">
                    @if ($totalNewFollowers > 0)
                        <span
                            class="inline-flex items-center gap-1 text-[10px] font-medium text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">
                            <i class="mgc mgc-arrow-up-right-core-regular"></i>
                            +{{ number_format($totalNewFollowers, 0, ',', '.') }} New
                        </span>
                    @endif
                    @if ($totalUnfollowers > 0)
                        <span
                            class="inline-flex items-center gap-1 text-[10px] font-medium text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded">
                            <i class="mgc mgc-arrow-down-right-core-regular"></i>
                            -{{ number_format($totalUnfollowers, 0, ',', '.') }} Unfollow
                        </span>
                    @endif
                </x-slot>

                @if ($targetAudiences > 0)
                    @php
                        $percentage = min(100, round(($totalAudiences / $targetAudiences) * 100));
                    @endphp
                    <div class="mt-2 w-full">
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span>Target: {{ number_format($targetAudiences, 0, ',', '.') }}</span>
                            <span
                                class="font-medium {{ $percentage >= 100 ? 'text-emerald-600' : 'text-blue-600' }}">{{ $percentage }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full {{ $percentage >= 100 ? 'bg-emerald-500' : 'bg-blue-500' }}"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endif
            </x-stat-card>

            <x-stat-card title="Total Visitors" value="{{ number_format($totalVisitors, 0, ',', '.') }}"
                icon="mgc-user-search-core-regular" iconBg="bg-purple-100" iconColor="text-purple-600">
                @if ($targetVisitors > 0)
                    @php
                        $percentage = min(100, round(($totalVisitors / $targetVisitors) * 100));
                    @endphp
                    <div class="mt-2 w-full">
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span>Target: {{ number_format($targetVisitors, 0, ',', '.') }}</span>
                            <span
                                class="font-medium {{ $percentage >= 100 ? 'text-emerald-600' : 'text-purple-600' }}">{{ $percentage }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full {{ $percentage >= 100 ? 'bg-emerald-500' : 'bg-purple-500' }}"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endif
            </x-stat-card>

            <x-stat-card title="Total Uploads / Posts" value="{{ number_format($totalUploads, 0, ',', '.') }}"
                icon="mgc-upload-core-regular" iconBg="bg-pink-100" iconColor="text-pink-600">
                @if ($targetUploads > 0)
                    @php
                        $percentage = min(100, round(($totalUploads / $targetUploads) * 100));
                    @endphp
                    <div class="mt-2 w-full">
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span>Target: {{ number_format($targetUploads, 0, ',', '.') }}</span>
                            <span
                                class="font-medium {{ $percentage >= 100 ? 'text-emerald-600' : 'text-pink-600' }}">{{ $percentage }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full {{ $percentage >= 100 ? 'bg-emerald-500' : 'bg-pink-500' }}"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endif
            </x-stat-card>

            <x-stat-card title="Total Likes" value="{{ number_format($totalLikes, 0, ',', '.') }}"
                icon="mgc-heart-core-regular" iconBg="bg-rose-100" iconColor="text-rose-600">
                @if ($targetLikes > 0)
                    @php
                        $percentage = min(100, round(($totalLikes / $targetLikes) * 100));
                    @endphp
                    <div class="mt-2 w-full">
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span>Target: {{ number_format($targetLikes, 0, ',', '.') }}</span>
                            <span
                                class="font-medium {{ $percentage >= 100 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $percentage }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full {{ $percentage >= 100 ? 'bg-emerald-500' : 'bg-rose-500' }}"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endif
            </x-stat-card>

            <div
                class="md:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow duration-150 ease-out">
                <div class="flex items-center gap-5">
                    <div
                        class="w-14 h-14 rounded-xl flex items-center justify-center bg-amber-100 text-amber-600 shrink-0">
                        <i class="mgc mgc-percentage-core-regular text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Rata-rata CTR</p>
                        <h3 class="text-2xl font-bold text-emerald-600">{{ number_format($avgCtr, 2, ',', '.') }}%
                        </h3>
                    </div>
                </div>

                <!-- Breakdown on the right -->
                <div
                    class="flex items-center gap-6 bg-slate-50 px-5 py-3 rounded-xl border border-slate-100 w-full md:w-auto justify-between md:justify-end">
                    <div class="flex flex-col">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-0.5">Total
                            Impressions</span>
                        <div class="flex items-center gap-1.5 text-slate-700">
                            <i class="mgc mgc-eye-core-regular text-slate-400"></i>
                            <span class="font-bold text-lg">{{ number_format($totalImpressions, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="w-px h-10 bg-slate-200 hidden sm:block"></div>

                    <div class="flex flex-col">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-0.5">Total
                            Link Clicks</span>
                        <div class="flex items-center gap-1.5 text-slate-700">
                            <i class="mgc mgc-link-core-regular text-slate-400"></i>
                            <span class="font-bold text-lg">{{ number_format($totalClickBio, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-800 flex items-center gap-2">
                    <i class="mgc mgc-presentation-line-core-regular text-blue-600"></i>
                    Tren Performa Sosial Media
                </h3>
            </div>
            <div class="w-full h-72">
                <canvas id="sosmedPerformanceChart"></canvas>
            </div>
        </div>



        <!-- Card Datatable -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <!-- Search Form -->
                <form action="{{ route('social-media-reports.index') }}" method="GET" class="w-full sm:w-80">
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
                            placeholder="Cari sumber (source)...">
                    </div>
                </form>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2 mt-4 sm:mt-0">
                    @can('create-social-media-target')
                        <a href="{{ route('social-media-targets.index') }}"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-target-core-regular text-lg"></i>
                            Atur Target KPI
                        </a>
                    @endcan

                    @can('import-social-media-report')
                        <a href="{{ route('social-media-reports.template') }}"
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

                    @can('export-social-media-report')
                        <a href="{{ route('social-media-reports.export') }}"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-file-export-core-regular text-lg"></i>
                            Export Excel
                        </a>
                    @endcan

                    <form id="import-form" action="{{ route('social-media-reports.import') }}" method="POST"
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
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="report_date"
                                    label="Tanggal" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header
                                    field="social_media_platform_name" label="Platform" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="source"
                                    label="Sumber" /></th>
                            <th scope="col" class="px-4 py-3 text-right"><x-table.sort-header field="audiences"
                                    label="Followers" /></th>
                            <th scope="col" class="px-4 py-3 text-right"><x-table.sort-header field="visitors"
                                    label="Visitors" /></th>
                            <th scope="col" class="px-4 py-3 text-right"><x-table.sort-header field="uploads"
                                    label="Uploads" /></th>
                            <th scope="col" class="px-4 py-3 text-right"><x-table.sort-header field="likes"
                                    label="Likes" /></th>
                            <th scope="col" class="px-4 py-3 text-right"><x-table.sort-header field="click_bio"
                                    label="Click Bio" /></th>
                            <th scope="col" class="px-4 py-3 text-right"><x-table.sort-header field="impressions"
                                    label="Impressions" /></th>
                            <th scope="col" class="px-4 py-3 text-right">CTR</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($reports as $report)
                            <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $report->formatted_report_date }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <i class="mgc {{ $report->social_media_platform_name->icon() }} text-lg"></i>
                                        <span
                                            class="font-medium">{{ $report->social_media_platform_name->label() }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $report->source ?? '-' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap font-medium">
                                    {{ $report->formatted_audiences }}</td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    {{ $report->formatted_visitors }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    {{ $report->formatted_uploads }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    {{ $report->formatted_likes }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    {{ $report->formatted_click_bio }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    {{ $report->formatted_impressions }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap font-bold text-blue-600">
                                    {{ $report->ctr }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('edit-social-media-report')
                                            <a href="{{ route('social-media-reports.edit', $report->id) }}"
                                                class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                title="Edit">
                                                <i class="mgc mgc-edit-core-regular text-lg"></i>
                                            </a>
                                        @endcan
                                        @can('delete-social-media-report')
                                            <form action="{{ route('social-media-reports.destroy', $report->id) }}"
                                                method="POST" class="inline-block"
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
                                <td colspan="13" class="px-4 py-8 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="mgc mgc-sad-core-regular text-4xl mb-3 text-slate-300"></i>
                                        <p>Data laporan sosmed tidak ditemukan.</p>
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
                const ctx = document.getElementById('sosmedPerformanceChart');

                if (ctx) {
                    const chartLabels = {!! json_encode($chartLabels) !!};
                    const chartAudiencesData = {!! json_encode($chartAudiencesData) !!};
                    const chartVisitorsData = {!! json_encode($chartVisitorsData) !!};
                    const chartUploadsData = {!! json_encode($chartUploadsData) !!};
                    const chartLikesData = {!! json_encode($chartLikesData) !!};
                    const chartClickBioData = {!! json_encode($chartClickBioData) !!};
                    const chartImpressionsData = {!! json_encode($chartImpressionsData) !!};

                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: chartLabels,
                            datasets: [{
                                    label: 'Followers',
                                    data: chartAudiencesData,
                                    borderColor: '#2563eb', // blue-600
                                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#2563eb',
                                    hidden: false
                                },
                                {
                                    label: 'Visitors',
                                    data: chartVisitorsData,
                                    borderColor: '#9333ea', // purple-600
                                    backgroundColor: 'rgba(147, 51, 234, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#9333ea',
                                    hidden: false
                                },
                                {
                                    label: 'Uploads',
                                    data: chartUploadsData,
                                    borderColor: '#f59e0b', // amber-500
                                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#f59e0b',
                                    hidden: false
                                },
                                {
                                    label: 'Likes',
                                    data: chartLikesData,
                                    borderColor: '#ef4444',
                                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#ef4444',
                                    hidden: false
                                },
                                {
                                    label: 'Click Bio',
                                    data: chartClickBioData,
                                    borderColor: '#ffa6c9',
                                    backgroundColor: 'rgba(255, 166, 201, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#ffa6c9',
                                    hidden: false
                                },
                                {
                                    label: 'Impressions',
                                    data: chartImpressionsData,
                                    borderColor: '#059669', // emerald-600
                                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#059669',
                                    hidden: false // Sembunyikan default karena angkanya bisa sangat besar dan mendistorsi grafik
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
                                                    notation: "compact",
                                                    compactDisplay: "short"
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
