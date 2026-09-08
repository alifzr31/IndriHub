<x-layouts.app title="Online Sales - IndriHub">

    <div class="max-w-full mx-auto pb-6 flex flex-col" x-data="{ showImportModal: false }">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-shopping-cart-2-core-regular text-blue-500"></i>
                    Penjualan Online
                </h1>
                <p class="text-sm text-slate-500">Kelola data pesanan dan penjualan dari berbagai marketplace.</p>
            </div>
        </div>

        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100 flex items-center gap-3">
                <i class="mgc mgc-check-circle-core-regular text-xl"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl border border-red-100 flex items-center gap-3">
                <i class="mgc mgc-warning-core-regular text-xl"></i>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif


        <!-- Tab Navigasi -->
        <div class="flex items-center gap-2 mb-6 border-b border-slate-200">
            <a href="{{ route('online-sales.index') }}"
                class="px-5 py-3 text-sm font-semibold border-b-2 transition-colors {{ request()->routeIs('online-sales.index') ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <i class="mgc mgc-shopping-cart-2-core-regular mr-1.5 text-lg align-bottom"></i> Semua Pesanan
            </a>
            <a href="{{ route('online-sales.returns') }}"
                class="px-5 py-3 text-sm font-semibold border-b-2 transition-colors {{ request()->routeIs('online-sales.returns') ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <i class="mgc mgc-warning-core-regular mr-1.5 text-lg align-bottom"></i> Item Batal & Retur
            </a>
        </div>

        <!-- Period Filter -->
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 mb-4">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <!-- Quick Pills -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider shrink-0">Periode:</span>
                    @foreach (['all' => 'Semua', 'today' => 'Hari Ini', 'month' => 'Bulan Ini', 'year' => 'Tahun Ini'] as $val => $label)
                        @php $active = (request('period', 'all') === $val && !request('date_from')); @endphp
                        <a href="{{ route('online-sales.index', array_merge(request()->except('period', 'date_from', 'date_to', 'page'), ['period' => $val])) }}"
                            class="px-3 py-1.5 rounded-full text-xs font-medium transition-all duration-150 ease-out {{ $active ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <!-- Custom Date Range -->
                <form action="{{ route('online-sales.index') }}" method="GET"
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
                        @if (request('date_from') || (request('period') && request('period') !== 'all'))
                            <a href="{{ route('online-sales.index', array_merge(request()->except('period', 'date_from', 'date_to', 'page'))) }}"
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
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <x-stat-card title="Total Pesanan" value="{{ number_format($totalOrders, 0, ',', '.') }}"
                icon="mgc-shopping-cart-2-core-regular" iconBg="bg-blue-100" iconColor="text-blue-600">
                @if ($hasComparison)
                    <div class="flex items-center gap-1.5 text-xs mt-1.5 flex-wrap">
                        @if ($ordersChange > 0)
                            <span
                                class="inline-flex items-center gap-0.5 font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded text-[11px]">
                                <i class="mgc mgc-arrow-up-line-core-regular"></i> +{{ $ordersChange }}%
                            </span>
                        @elseif($ordersChange < 0)
                            <span
                                class="inline-flex items-center gap-0.5 font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded text-[11px]">
                                <i class="mgc mgc-arrow-down-line-core-regular"></i> {{ $ordersChange }}%
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-0.5 font-semibold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded text-[11px]">=
                                0%</span>
                        @endif
                        <span class="text-slate-400 text-[11px]">vs {{ $prevPeriodLabel }}
                            ({{ number_format($prevTotalOrders, 0, ',', '.') }})</span>
                    </div>
                @endif
            </x-stat-card>

            <x-stat-card title="Total Pendapatan" value="Rp {{ number_format($totalRevenue, 0, ',', '.') }}"
                icon="mgc-wallet-core-regular" iconBg="bg-emerald-100" iconColor="text-emerald-600">
                @if ($hasComparison)
                    <div class="flex items-center gap-1.5 text-xs mt-1.5 flex-wrap">
                        @if ($revenueChange > 0)
                            <span
                                class="inline-flex items-center gap-0.5 font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded text-[11px]">
                                <i class="mgc mgc-arrow-up-line-core-regular"></i> +{{ $revenueChange }}%
                            </span>
                        @elseif($revenueChange < 0)
                            <span
                                class="inline-flex items-center gap-0.5 font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded text-[11px]">
                                <i class="mgc mgc-arrow-down-line-core-regular"></i> {{ $revenueChange }}%
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-0.5 font-semibold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded text-[11px]">=
                                0%</span>
                        @endif
                        <span class="text-slate-400 text-[11px]">vs {{ $prevPeriodLabel }} (Rp
                            {{ number_format($prevTotalRevenue, 0, ',', '.') }})</span>
                    </div>
                @endif
            </x-stat-card>

            <x-stat-card title="Rata-rata Nilai Pesanan" value="Rp {{ number_format($avgOrderValue, 0, ',', '.') }}"
                icon="mgc-bill-core-regular" iconBg="bg-purple-100" iconColor="text-purple-600">
                @if ($hasComparison)
                    <div class="flex items-center gap-1.5 text-xs mt-1.5 flex-wrap">
                        @if ($aovChange > 0)
                            <span
                                class="inline-flex items-center gap-0.5 font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded text-[11px]">
                                <i class="mgc mgc-arrow-up-line-core-regular"></i> +{{ $aovChange }}%
                            </span>
                        @elseif($aovChange < 0)
                            <span
                                class="inline-flex items-center gap-0.5 font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded text-[11px]">
                                <i class="mgc mgc-arrow-down-line-core-regular"></i> {{ $aovChange }}%
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-0.5 font-semibold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded text-[11px]">=
                                0%</span>
                        @endif
                        <span class="text-slate-400 text-[11px]">vs {{ $prevPeriodLabel }} (Rp
                            {{ number_format($prevAvgOrderValue, 0, ',', '.') }})</span>
                    </div>
                @endif
            </x-stat-card>

            <x-stat-card title="Pesanan Batal/Retur" value="{{ number_format($totalReturnCancel, 0, ',', '.') }}"
                icon="mgc-warning-core-regular" iconBg="bg-rose-100" iconColor="text-rose-600"
                valueColor="{{ $totalReturnCancel > 0 ? 'text-rose-600' : 'text-slate-800' }}">
                @if ($hasComparison)
                    <div class="flex items-center gap-1.5 text-xs mt-1.5 flex-wrap">
                        @if ($returnCancelChange > 0)
                            <span
                                class="inline-flex items-center gap-0.5 font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded text-[11px]">
                                <i class="mgc mgc-arrow-up-line-core-regular"></i> +{{ $returnCancelChange }}%
                            </span>
                        @elseif($returnCancelChange < 0)
                            <span
                                class="inline-flex items-center gap-0.5 font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded text-[11px]">
                                <i class="mgc mgc-arrow-down-line-core-regular"></i> {{ $returnCancelChange }}%
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-0.5 font-semibold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded text-[11px]">=
                                0%</span>
                        @endif
                        <span class="text-slate-400 text-[11px]">vs {{ $prevPeriodLabel }}
                            ({{ number_format($prevTotalReturnCancel, 0, ',', '.') }})</span>
                    </div>
                @endif
            </x-stat-card>
        </div>

        <!-- Chart Section -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-800 flex items-center gap-2">
                    <i class="mgc mgc-presentation-line-core-regular text-blue-600"></i>
                    Tren Penjualan Online
                </h3>
            </div>
            <div class="w-full h-72">
                <canvas id="onlineSalesChart"></canvas>
            </div>
        </div>

        <!-- Top and Bottom Products -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Top 5 Produk Terlaris -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                        <i class="mgc mgc-up-small-core-regular text-lg"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-800">5 Produk Terlaris</h3>
                </div>
                <div class="space-y-3">
                    @forelse($bestSellingProducts as $index => $product)
                        <div
                            class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-emerald-200 hover:bg-emerald-50/50 transition-colors">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <span class="font-bold text-slate-400 text-xs w-4">{{ $index + 1 }}</span>
                                <p class="text-sm font-medium text-slate-700 truncate"
                                    title="{{ $product->mp_product_name }}">
                                    {{ $product->mp_product_name }}
                                </p>
                            </div>
                            <span class="inline-flex items-center font-bold text-emerald-600 text-sm ml-4 shrink-0">
                                {{ number_format($product->total_sold, 0, ',', '.') }} <span
                                    class="text-xs font-medium ml-1 text-slate-500">terjual</span>
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-sm">Belum ada data penjualan</div>
                    @endforelse
                </div>
            </div>

            <!-- Top 5 Produk Paling Tidak Laku -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center">
                        <i class="mgc mgc-down-small-core-regular text-lg"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-800">5 Produk Paling Kurang Laku</h3>
                </div>
                <div class="space-y-3">
                    @forelse($leastSellingProducts as $index => $product)
                        <div
                            class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-rose-200 hover:bg-rose-50/50 transition-colors">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <span class="font-bold text-slate-400 text-xs w-4">{{ $index + 1 }}</span>
                                <p class="text-sm font-medium text-slate-700 truncate"
                                    title="{{ $product->mp_product_name }}">
                                    {{ $product->mp_product_name }}
                                </p>
                            </div>
                            <span class="inline-flex items-center font-bold text-rose-600 text-sm ml-4 shrink-0">
                                {{ number_format($product->total_sold, 0, ',', '.') }} <span
                                    class="text-xs font-medium ml-1 text-slate-500">terjual</span>
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-sm">Belum ada data penjualan</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Card Datatable -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col gap-4">
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                    <!-- Search Input -->
                    <form action="{{ route('online-sales.index') }}" method="GET" class="w-full sm:w-80"
                        x-ref="searchForm">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                placeholder="Cari no. pesanan / resi...">

                            <input type="hidden" name="channel" value="{{ request('channel') }}">
                            <input type="hidden" name="status" value="{{ request('status') }}">
                            <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                            <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                            <input type="hidden" name="period" value="{{ request('period') }}">
                            <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                            <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                        </div>
                    </form>

                    <!-- Filter Dropdowns -->
                    <div class="flex items-center gap-3 flex-wrap">
                        <form action="{{ route('online-sales.index') }}" method="GET" class="relative flex gap-3">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                            <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                            <input type="hidden" name="period" value="{{ request('period') }}">
                            <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                            <input type="hidden" name="date_to" value="{{ request('date_to') }}">

                            <div class="relative">
                                <select name="status" onchange="this.form.submit()"
                                    class="appearance-none bg-white border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-40 px-4 py-2.5 pr-8 font-medium">
                                    <option value="">Semua Status</option>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}"
                                            {{ request('status') == $status->value ? 'selected' : '' }}>
                                            {{ $status->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500">
                                    <i class="mgc mgc-down-core-regular"></i>
                                </div>
                            </div>

                            <div class="relative">
                                <select name="channel" onchange="this.form.submit()"
                                    class="appearance-none bg-white border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-64 px-4 py-2.5 pr-8 font-medium">
                                    <option value="">Semua Channel</option>
                                    @foreach ($channels as $channel)
                                        <option value="{{ $channel->id }}"
                                            {{ request('channel') == $channel->id ? 'selected' : '' }}>
                                            {{ "{$channel->store_name} {$channel->marketplace_name}" }}
                                        </option>
                                    @endforeach
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500">
                                    <i class="mgc mgc-down-core-regular"></i>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Import/Export Actions -->
                    <div class="flex items-center gap-2 flex-wrap">
                        @can('import-online-sale')
                            <a href="{{ route('online-sales.template') }}"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                                <i class="mgc mgc-download-core-regular text-lg"></i> Unduh Template
                            </a>

                            <button type="button" @click="showImportModal = true"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                                <i class="mgc mgc-upload-core-regular text-lg"></i> Import Excel
                            </button>
                        @endcan

                        @can('export-online-sale')
                            <a href="{{ route('online-sales.export', request()->query()) }}"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                                <i class="mgc mgc-file-export-core-regular text-lg"></i> Export Excel
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="order_number"
                                    label="No. Pesanan" /></th>
                            <th scope="col" class="px-4 py-3">Channel Toko</th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="payment_time"
                                    label="Waktu Pembayaran" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="status"
                                    label="Status Pembayaran" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="total_amount"
                                    label="Subtotal Produk" /></th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse ($onlineSales as $sale)
                            <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                <td class="px-4 py-3">
                                    <div class="flex flex-col">
                                        <span class="text-blue-600 font-semibold">{{ $sale->order_number }}</span>
                                        @if ($sale->receipt_number)
                                            <span class="text-[11px] text-slate-500">Resi:
                                                {{ $sale->receipt_number }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold">
                                        <i class="mgc mgc-store-2-core-regular text-sm"></i>
                                        {{ $sale->marketplaceStoreChannel ? $sale->marketplaceStoreChannel->store_name . ' ' . $sale->marketplaceStoreChannel->marketplace_name : '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($sale->payment_time)
                                        <div class="flex flex-col">
                                            <span>{{ $sale->payment_time->format('d M Y') }}</span>
                                            <span
                                                class="text-[11px] text-slate-500">{{ $sale->payment_time->format('H:i') }}</span>
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center px-2 py-1 rounded-md text-xs font-semibold bg-{{ $sale->status->color() }}-100 text-{{ $sale->status->color() }}-700">
                                        {{ $sale->status->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    Rp {{ number_format($sale->items->sum('subtotal'), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('online-sales.show', $sale->id) }}"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors"
                                        title="Detail">
                                        <i class="mgc mgc-eye-core-regular text-lg"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <i class="mgc mgc-shopping-cart-2-core-regular text-4xl mb-3"></i>
                                        <p class="text-base font-medium text-slate-600 mb-1">Belum Ada Transaksi Online
                                        </p>
                                        <p class="text-sm">Gunakan fitur Import Excel untuk memasukkan data pesanan.
                                        </p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $onlineSales->firstItem() ?? 0 }}</span>
                    sampai <span class="font-bold text-slate-700">{{ $onlineSales->lastItem() ?? 0 }}</span> dari
                    <span class="font-bold text-slate-700">{{ $onlineSales->total() }}</span> data
                </div>
                @if ($onlineSales->hasPages())
                    <div>
                        {{ $onlineSales->links() }}
                    </div>
                @endif
            </div>
        </div>
        <!-- Import Modal -->
        <div x-show="showImportModal" style="display: none;" class="relative z-[60]" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">

            <!-- Backdrop -->
            <div x-show="showImportModal" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"
                @click="showImportModal = false"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">

                    <!-- Modal panel -->
                    <div x-show="showImportModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        class="relative transform rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg flex flex-col p-6">

                        <div class="flex items-start justify-between mb-5">
                            <h3 class="text-lg font-bold text-slate-800" id="modal-title">
                                Import Data Penjualan Online
                            </h3>
                            <button type="button" @click="showImportModal = false"
                                class="text-slate-400 bg-transparent hover:bg-slate-100 hover:text-slate-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                                <i class="mgc mgc-close-core-regular text-xl"></i>
                            </button>
                        </div>

                        <form action="{{ route('online-sales.import') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="space-y-1">
                                <div>
                                    <x-select name="marketplace_store_channel_id" label="Channel Toko" required>
                                        <x-slot:icon>
                                            <i class="mgc mgc-store-2-core-regular text-lg"></i>
                                        </x-slot:icon>
                                        <option value="" disabled selected hidden>-- Pilih Channel Toko --
                                        </option>
                                        @foreach ($channels as $channel)
                                            <option value="{{ $channel->id }}">
                                                {{ "{$channel->store_name} {$channel->marketplace_name}" }}
                                            </option>
                                        @endforeach
                                    </x-select>
                                </div>

                                <div class="pt-3">
                                    <x-input type="file" name="file" label="File Excel"
                                        accept=".xlsx,.xls,.csv" required
                                        class="file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 !p-1.5" />
                                    <p class="-mt-4 text-xs text-slate-500">Format yang didukung: .xlsx, .xls, .csv</p>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-end gap-3">
                                <button type="button" @click="showImportModal = false"
                                    class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:ring-4 focus:ring-slate-100 transition-colors">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition-colors">
                                    Import Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('onlineSalesChart');
                if (ctx) {
                    const chartLabels = {!! json_encode($chartLabels) !!};
                    const chartOrdersData = {!! json_encode($chartOrdersData) !!};
                    const chartRevenueData = {!! json_encode($chartRevenueData) !!};

                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: chartLabels,
                            datasets: [{
                                    label: 'Total Pendapatan (Rp)',
                                    data: chartRevenueData,
                                    borderColor: '#059669', // emerald-600
                                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#059669',
                                    yAxisID: 'y'
                                },
                                {
                                    type: 'bar',
                                    label: 'Jumlah Pesanan',
                                    data: chartOrdersData,
                                    backgroundColor: 'rgba(37, 99, 235, 0.8)', // blue-600
                                    borderWidth: 0,
                                    borderRadius: 4,
                                    yAxisID: 'y1'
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
                                            if (label) label += ': ';

                                            if (context.dataset.yAxisID === 'y') {
                                                label += new Intl.NumberFormat('id-ID', {
                                                    style: 'currency',
                                                    currency: 'IDR',
                                                    minimumFractionDigits: 0
                                                }).format(context.parsed.y);
                                            } else {
                                                label += new Intl.NumberFormat('id-ID').format(context
                                                    .parsed.y);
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
                                    type: 'linear',
                                    display: true,
                                    position: 'left',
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
                                },
                                y1: {
                                    type: 'linear',
                                    display: true,
                                    position: 'right',
                                    border: {
                                        display: false
                                    },
                                    grid: {
                                        drawOnChartArea: false
                                    },
                                    ticks: {
                                        font: {
                                            family: "'Inter', sans-serif",
                                            size: 11
                                        },
                                        color: '#64748b',
                                        precision: 0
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
