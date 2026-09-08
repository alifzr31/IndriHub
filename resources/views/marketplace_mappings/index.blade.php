<x-layouts.app title="Marketplace Mapping - IndriHub">

    <div x-data="{ showImportModal: false }" class="max-w-full mx-auto pb-6 flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-link-core-regular text-blue-600"></i>
                    Marketplace Mapping
                </h1>
                <p class="text-sm text-slate-500">Petakan master produk ke SKU Marketplace Anda.</p>
            </div>
            @can('create-marketplace-mapping')
                <div>
                    <a href="{{ route('marketplace-mappings.create') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-add-core-regular text-lg"></i>
                        Tambah Mapping
                    </a>
                </div>
            @endcan
        </div>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-green-50 p-4 border border-green-200">
                <i class="mgc mgc-check-circle-core-regular text-green-500 text-xl shrink-0"></i>
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <!-- Total Mapping -->
            <div
                class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i class="mgc mgc-link-core-regular text-2xl"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Total Mapping
                    </p>
                    <h3 class="text-2xl font-black text-slate-800 leading-none">
                        {{ number_format($totalMappings, 0, ',', '.') }}</h3>
                </div>
            </div>

            <!-- Event Campaign -->
            <div
                class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-4 relative shadow-sm hover:shadow-md transition-shadow">
                <div
                    class="w-12 h-12 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                    <i class="mgc mgc-announcement-core-regular text-2xl"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Event Campaign</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-black text-slate-800 leading-none">
                            {{ number_format($eventCampaigns, 0, ',', '.') }}</h3>
                        <a href="{{ route('marketplace-mappings.index', ['event_campaign' => 'true']) }}"
                            class="text-[11px] font-semibold text-orange-600 hover:text-orange-700 hover:underline flex items-center gap-1 after:absolute after:inset-0">
                            Lihat Detail <i class="mgc mgc-right-core-regular"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Margin Minus -->
            <div
                class="bg-red-50/50 rounded-xl border border-red-200 p-4 flex items-center gap-4 relative shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <i class="mgc mgc-alert-core-regular text-2xl"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Margin Rendah
                        (&lt;20%)</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-black text-slate-800 leading-none">
                            {{ number_format($minusMarginMappings, 0, ',', '.') }}</h3>
                        <a href="{{ route('marketplace-mappings.index', ['margin' => 'minus']) }}"
                            class="text-[11px] font-semibold text-red-600 hover:text-red-700 hover:underline flex items-center gap-1 after:absolute after:inset-0">
                            Lihat Detail <i class="mgc mgc-right-core-regular"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Datatable -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col gap-4">
                <!-- Top Row: Search & Bulk Actions -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <!-- Search Input & Back Button -->
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <form action="{{ route('marketplace-mappings.index') }}" method="GET" class="w-full sm:w-80"
                            x-ref="searchForm">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                    placeholder="Cari SKU, nama MP, produk...">

                                <!-- Preserve channel and sort params -->
                                <input type="hidden" name="channel" value="{{ request('channel') }}">
                                @if (request('margin'))
                                    <input type="hidden" name="margin" value="{{ request('margin') }}">
                                @endif
                                @if (request('event_campaign'))
                                    <input type="hidden" name="event_campaign"
                                        value="{{ request('event_campaign') }}">
                                @endif
                                <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                                <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                            </div>
                        </form>

                        @if (request('margin') === 'minus' || request('event_campaign') === 'true')
                            <a href="{{ route('marketplace-mappings.index', request()->except(['margin', 'event_campaign', 'page'])) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-sm font-medium transition-colors whitespace-nowrap active:scale-95"
                                title="Kembali (Hapus filter)">
                                Reset
                            </a>
                        @endif
                    </div>

                    <!-- Bulk Actions placeholder (hidden by default) -->
                    @can('delete-marketplace-mapping')
                        <div class="hidden items-center gap-3 animate-fade-in" id="bulk-action-container">
                            <form id="bulk-delete-form" action="{{ route('marketplace-mappings.bulk-delete') }}"
                                method="POST" class="hidden">
                                @csrf
                            </form>
                            <button type="button" id="bulk-delete-btn"
                                class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-red-700 transition-all duration-150 ease-out shadow-sm h-[42px] active:scale-95">
                                <i class="mgc mgc-delete-core-regular text-lg"></i> Hapus Terpilih (<span
                                    id="selected-count">0</span>)
                            </button>
                        </div>
                    @endcan
                </div>

                <!-- Bottom Row: Filter & Action Buttons -->
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                    <!-- Filter Dropdown -->
                    <form action="{{ route('marketplace-mappings.index') }}" method="GET" class="relative"
                        x-ref="filterForm">
                        <!-- Preserve search and sort params -->
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        @if (request('margin'))
                            <input type="hidden" name="margin" value="{{ request('margin') }}">
                        @endif
                        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">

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
                    </form>

                    <!-- Import/Export Actions -->
                    <div class="flex items-center gap-2 flex-wrap">
                        @can('import-marketplace-mapping')
                            <a href="{{ route('marketplace-mappings.template') }}"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                                <i class="mgc mgc-download-core-regular text-lg"></i> Unduh Template
                            </a>

                            <button type="button" @click="showImportModal = true"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                                <i class="mgc mgc-upload-core-regular text-lg"></i> Import Excel
                            </button>
                        @endcan

                        @can('export-marketplace-mapping')
                            <a href="{{ route('marketplace-mappings.export', request()->all()) }}"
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
                        class="bg-slate-50 text-slate-500 font-semibold text-[11px] uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            @can('delete-marketplace-mapping')
                                <th class="px-4 py-4 w-10 text-center">
                                    <input type="checkbox" id="selectAllCheckbox"
                                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                </th>
                            @endcan
                            <th class="px-4 py-4">Channel Toko</th>
                            <th class="px-4 py-4 text-center">Kode Barang Master</th>
                            <th class="px-4 py-4 text-center">Stok Master</th>
                            <th class="px-4 py-4"><x-table.sort-header field="mp_product_name"
                                    label="Nama Produk MP" /></th>
                            <th class="px-4 py-4"><x-table.sort-header field="mp_variation_code"
                                    label="Kode Variasi MP" /></th>
                            <th class="px-4 py-4">Aturan Penjualan</th>
                            <th class="px-4 py-4">Promo Terdaftar</th>
                            <th class="px-4 py-4"><x-table.sort-header field="total_hpp" label="HPP Total" /></th>
                            <th class="px-4 py-4"><x-table.sort-header field="mp_normal_price" label="Harga Normal"
                                    :justify-end="true" /></th>
                            <th class="px-4 py-4"><x-table.sort-header field="normal_margin" label="Margin Normal"
                                    :justify-end="true" /></th>

                            <th class="px-4 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-slate-700">
                        @forelse($mappings as $mapping)
                            @php
                                $total_hpp =
                                    $mapping->product->marketplace_cost * $mapping->bundling_qty +
                                    $mapping->admin_fee +
                                    $mapping->add_cost;
                                $margin_normal_pct =
                                    $mapping->mp_normal_price > 0
                                        ? (($mapping->mp_normal_price - $total_hpp) / $mapping->mp_normal_price) * 100
                                        : 0;

                                $marginColor = 'text-emerald-500';
                                if ($margin_normal_pct < 20) {
                                    $marginColor = 'text-red-500';
                                }
                            @endphp
                            <tr class="table-row-item hover:bg-slate-50 transition-colors">
                                @can('delete-marketplace-mapping')
                                    <td class="px-4 py-4 text-center">
                                        <input type="checkbox" value="{{ $mapping->id }}"
                                            class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                    </td>
                                @endcan
                                <td class="px-4 py-4">
                                    <div class="font-bold text-blue-500 text-[12px]">
                                        {{ $mapping->marketplaceStoreChannel->store_name }}
                                        {{ $mapping->marketplaceStoreChannel->marketplace_name }}</div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div
                                        class="inline-flex items-center px-2 py-0.5 bg-blue-50 text-blue-600 text-[11px] font-bold rounded mb-1">
                                        {{ $mapping->product->code }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 uppercase tracking-tight max-w-[150px] truncate"
                                        title="{{ $mapping->product->name }}">
                                        {{ $mapping->product->name }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="font-bold text-emerald-500 text-[12px]">
                                        {{ $mapping->product->stock_qty }} PCS</div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-bold text-slate-800 text-[12px] max-w-[180px] whitespace-normal line-clamp-2 leading-tight"
                                        title="{{ $mapping->mp_product_name }}">
                                        {{ $mapping->mp_product_name }}
                                    </div>
                                    <div class="text-[10px] text-slate-500 mt-1">Kode: <span
                                            class="font-medium text-slate-700">{{ $mapping->mp_product_code }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div
                                        class="inline-flex items-center px-2 py-0.5 bg-emerald-50 text-emerald-600 text-[11px] font-bold rounded mb-1">
                                        {{ $mapping->mp_variation_code }}
                                    </div>
                                    <div class="text-[10px] items-center text-slate-500 max-w-[150px] whitespace-normal leading-tight"
                                        title="Varian: {{ $mapping->mp_variation_rules }} | SKU: {{ $mapping->mp_sku }}">
                                        Varian: {{ $mapping->mp_variation_rules }} | SKU: {{ $mapping->mp_sku }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-1.5 mb-1 max-w-[120px]">
                                        <div
                                            class="inline-flex items-center px-1.5 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-bold rounded border border-blue-100">
                                            <i class="mgc mgc-user-add-core-regular text-[12px] mr-1"></i>
                                            {{ $mapping->bundling_qty }}x
                                        </div>
                                        <div
                                            class="inline-flex items-center px-1.5 py-0.5 bg-emerald-50 text-emerald-600 text-[10px] font-bold rounded border border-emerald-100">
                                            <i class="mgc mgc-shopping-bag-3-core-regular text-[12px] mr-1"></i> Min
                                            {{ $mapping->minimum_purchase }}
                                        </div>
                                    </div>
                                    @if ($mapping->add_cost > 0)
                                        <div
                                            class="inline-flex items-center px-1.5 py-0.5 bg-orange-50 text-orange-600 text-[10px] font-bold rounded border border-orange-100">
                                            <i class="mgc mgc-box-core-regular text-[12px] mr-1"></i> Rp
                                            {{ number_format($mapping->add_cost, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    @if ($mapping->campaignProducts->isNotEmpty())
                                        <div class="flex flex-col items-start gap-1.5 max-w-[150px]">
                                            @foreach ($mapping->campaignProducts->take(2) as $cp)
                                                @if ($cp->campaign)
                                                    <a href="{{ route('campaigns.show', $cp->campaign->id) }}"
                                                        class="inline-flex items-center px-1.5 py-0.5 bg-fuchsia-50 hover:bg-fuchsia-100 text-fuchsia-600 text-[10px] font-bold rounded border border-fuchsia-100 transition-colors"
                                                        title="{{ $cp->campaign->name }}">
                                                        <i class="mgc mgc-flash-core-regular text-[12px] mr-1"></i>
                                                        <span
                                                            class="truncate max-w-[120px]">{{ $cp->campaign->name }}</span>
                                                    </a>
                                                @endif
                                            @endforeach

                                            @if ($mapping->campaignProducts->count() > 2)
                                                <div class="inline-flex items-center justify-center px-1.5 py-0.5 bg-slate-100 text-slate-600 text-[10px] font-bold rounded border border-slate-200 cursor-help"
                                                    title="Tergabung di {{ $mapping->campaignProducts->count() - 2 }} campaign lainnya">
                                                    +{{ $mapping->campaignProducts->count() - 2 }} promo lainnya
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-slate-400 text-sm">-</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-left">
                                    <div class="flex items-center gap-2">
                                        <div>
                                            <div class="font-bold text-amber-600 text-[13px]">Rp
                                                {{ number_format($total_hpp, 0, ',', '.') }}</div>
                                            <div class="text-[9px] text-slate-400">(HPP MP + Admin + Pack)</div>
                                        </div>
                                        <button data-popover-target="popover-hpp-{{ $mapping->id }}"
                                            data-popover-trigger="click" data-popover-placement="bottom"
                                            type="button"
                                            class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors shrink-0">
                                            <i class="mgc mgc-information-core-regular text-[14px]"></i>
                                        </button>
                                    </div>

                                    <!-- Popover -->
                                    <div data-popover id="popover-hpp-{{ $mapping->id }}" role="tooltip"
                                        class="absolute z-10 invisible inline-block w-56 text-sm text-slate-500 transition-opacity duration-300 bg-white border border-slate-200 rounded-xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.1)] opacity-0">
                                        <div
                                            class="px-3 py-2.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 rounded-t-xl">
                                            <div
                                                class="font-bold text-slate-700 text-[11px] flex items-center gap-1.5">
                                                <i
                                                    class="mgc mgc-file-new-core-regular text-slate-400 text-[14px]"></i>
                                                Rincian HPP Akhir
                                            </div>
                                        </div>
                                        <div class="p-3">
                                            <div class="flex justify-between items-center mb-1.5">
                                                <span class="text-[11px] text-slate-500">HPP MP Base:</span>
                                                <span class="text-[11px] font-bold text-slate-800">Rp
                                                    {{ number_format($mapping->product->marketplace_cost ?? 0, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="flex justify-between items-center mb-1.5">
                                                <span class="text-[11px] text-slate-500">HPP Bundling:</span>
                                                <span class="text-[11px] font-bold text-slate-800">Rp
                                                    {{ number_format(($mapping->product->marketplace_cost ?? 0) * $mapping->bundling_qty, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="flex justify-between items-center mb-1.5">
                                                <span class="text-[11px] text-slate-500">Biaya Admin:</span>
                                                <span class="text-[11px] font-bold text-slate-800">Rp
                                                    {{ number_format($mapping->admin_fee, 0, ',', '.') }}</span>
                                            </div>
                                            <div
                                                class="flex justify-between items-center mb-2 pb-2 border-b border-slate-100">
                                                <span class="text-[11px] text-slate-500">Add Cost:</span>
                                                <span class="text-[11px] font-bold text-slate-800">Rp
                                                    {{ number_format($mapping->add_cost, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="flex justify-between items-center">
                                                <span class="text-[11px] text-blue-600 font-bold">Total:</span>
                                                <span class="text-[11px] font-bold text-blue-600">Rp
                                                    {{ number_format($total_hpp, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <div data-popper-arrow></div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center font-bold text-slate-800 text-[12px]">
                                    Rp {{ number_format($mapping->mp_normal_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-center font-bold {{ $marginColor }} text-[12px]">
                                    {{ number_format($margin_normal_pct, 1, ',', '.') }}%
                                </td>

                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @can('edit-marketplace-mapping')
                                            <a href="{{ route('marketplace-mappings.edit', $mapping->id) }}"
                                                class="inline-flex items-center justify-center w-7 h-7 bg-white border border-slate-200 text-slate-400 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 rounded transition-colors"
                                                title="Edit">
                                                <i class="mgc mgc-edit-2-core-regular text-[15px]"></i>
                                            </a>
                                        @endcan
                                        @can('delete-marketplace-mapping')
                                            <form action="{{ route('marketplace-mappings.destroy', $mapping->id) }}"
                                                method="POST" class="inline-block"
                                                onsubmit="return confirm('Yakin ingin menghapus mapping ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center w-7 h-7 bg-white border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-300 hover:bg-red-50 rounded transition-colors"
                                                    title="Hapus">
                                                    <i class="mgc mgc-delete-2-core-regular text-[15px]"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="16" class="px-4 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                            <i class="mgc mgc-link-core-regular text-3xl text-slate-400"></i>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-800 mb-1">Belum ada Mapping Produk
                                        </h3>
                                        <p class="text-sm text-slate-500">Data Mapping Produk akan muncul di sini.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $mappings->firstItem() ?? 0 }}</span> sampai
                    <span class="font-bold text-slate-700">{{ $mappings->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-slate-700">{{ $mappings->total() }}</span> data
                </div>
                @if ($mappings->hasPages())
                    <div>
                        {{ $mappings->links() }}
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
                                Import Data Marketplace Mapping
                            </h3>
                            <button type="button" @click="showImportModal = false"
                                class="text-slate-400 bg-transparent hover:bg-slate-100 hover:text-slate-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                                <i class="mgc mgc-close-core-regular text-xl"></i>
                            </button>
                        </div>

                        <form action="{{ route('marketplace-mappings.import') }}" method="POST"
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
                                                {{ $channel->store_name }} {{ $channel->marketplace_name }}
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

        <!-- Vanilla JS logic for checkboxes and bulk actions -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const selectAllCheckbox = document.getElementById('selectAllCheckbox');
                const rowCheckboxes = document.querySelectorAll('.row-checkbox');
                const bulkActionContainer = document.getElementById('bulk-action-container');
                const selectedCount = document.getElementById('selected-count');
                const tableRows = document.querySelectorAll('.table-row-item');
                const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
                const bulkDeleteForm = document.getElementById('bulk-delete-form');

                function updateBulkActionUI() {
                    const checkedCheckboxes = document.querySelectorAll('.row-checkbox:checked');
                    const count = checkedCheckboxes.length;

                    selectedCount.textContent = count;

                    if (count > 0) {
                        bulkActionContainer.classList.remove('hidden');
                        bulkActionContainer.classList.add('flex');
                    } else {
                        bulkActionContainer.classList.add('hidden');
                        bulkActionContainer.classList.remove('flex');
                    }

                    // Update select all checkbox state
                    if (rowCheckboxes.length > 0) {
                        selectAllCheckbox.checked = count === rowCheckboxes.length;
                    }
                }

                function appendIdsToForm(form) {
                    // remove existing hidden inputs
                    form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
                    const checkedCheckboxes = document.querySelectorAll('.row-checkbox:checked');
                    checkedCheckboxes.forEach(checkbox => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = checkbox.value;
                        form.appendChild(input);
                    });
                }

                if (bulkDeleteBtn) {
                    bulkDeleteBtn.addEventListener('click', function() {
                        if (confirm(
                                'Apakah Anda yakin ingin menghapus mapping produk yang dipilih secara massal?'
                            )) {
                            appendIdsToForm(bulkDeleteForm);
                            bulkDeleteForm.submit();
                        }
                    });
                }

                if (selectAllCheckbox) {
                    selectAllCheckbox.addEventListener('change', function() {
                        const isChecked = this.checked;

                        rowCheckboxes.forEach((checkbox, index) => {
                            checkbox.checked = isChecked;
                            const tr = tableRows[index];
                            if (isChecked) {
                                tr.classList.add('bg-blue-50/20');
                            } else {
                                tr.classList.remove('bg-blue-50/20');
                            }
                        });

                        updateBulkActionUI();
                    });
                }

                rowCheckboxes.forEach((checkbox, index) => {
                    checkbox.addEventListener('change', function() {
                        const tr = tableRows[index];
                        if (this.checked) {
                            tr.classList.add('bg-blue-50/20');
                        } else {
                            tr.classList.remove('bg-blue-50/20');
                        }

                        updateBulkActionUI();
                    });
                });
            });
        </script>
</x-layouts.app>
