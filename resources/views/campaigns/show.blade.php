<x-layouts.app title="Detail Campaign - IndriHub">
    <div class="max-w-full mx-auto pb-6" x-data="{ showModal: false }">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('campaigns.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center gap-1 mb-2 transition-colors">
                    <i class="mgc mgc-arrow-left-core-regular text-base"></i> Kembali ke Daftar
                </a>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-announcement-core-regular text-orange-500"></i>
                    {{ $campaign->name }}
                </h1>
                <p class="text-sm text-slate-500 mb-2">Channel: <span
                        class="font-bold text-slate-700">{{ $campaign->marketplaceStoreChannel->store_name }}
                        {{ $campaign->marketplaceStoreChannel->marketplace_name }}</span> &bull; Tipe:
                    {{ $campaign->type->label() }}</p>
                <div class="flex items-center gap-2 bg-blue-50 px-3 py-1.5 rounded-md border border-blue-100 w-fit">
                    <i class="mgc mgc-time-core-regular text-blue-500 text-sm"></i>
                    <span
                        class="text-xs font-bold text-blue-700">{{ \Carbon\Carbon::parse($campaign->start_date)->format('d M Y') }}</span>
                    <i class="mgc mgc-arrow-right-core-regular text-blue-300 text-xs"></i>
                    <span
                        class="text-xs font-bold text-blue-700">{{ \Carbon\Carbon::parse($campaign->end_date)->format('d M Y') }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if ($campaign->status === \App\Enums\CampaignStatus::PENDING)
                    <span
                        class="inline-flex items-center px-3 py-1.5 bg-{{ $campaign->status->color() }}-50 text-{{ $campaign->status->color() }}-600 text-sm font-bold rounded-lg border border-{{ $campaign->status->color() }}-200">{{ $campaign->status->label() }}</span>
                    @can('approve-campaign')
                        <form action="{{ route('campaigns.approve', $campaign->id) }}" method="POST" class="inline-block"
                            onsubmit="return confirm('Yakin ingin menyetujui campaign ini?')">
                            @csrf
                            @method('PUT')
                            <button type="submit"
                                class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white hover:bg-blue-700 text-sm font-medium rounded-lg transition-colors shadow-sm">
                                <i class="mgc mgc-check-circle-core-regular mr-1.5"></i> Setujui
                            </button>
                        </form>
                        <form action="{{ route('campaigns.reject', $campaign->id) }}" method="POST" class="inline-block"
                            onsubmit="return confirm('Yakin ingin menolak campaign ini?')">
                            @csrf
                            @method('PUT')
                            <button type="submit"
                                class="inline-flex items-center px-3 py-1.5 bg-white border border-red-200 text-red-600 hover:bg-red-50 text-sm font-medium rounded-lg transition-colors">
                                <i class="mgc mgc-close-circle-core-regular mr-1.5"></i> Tolak
                            </button>
                        </form>
                    @endcan
                @elseif($campaign->status === \App\Enums\CampaignStatus::REJECTED)
                    <span
                        class="inline-flex items-center px-3 py-1.5 bg-{{ $campaign->status->color() }}-50 text-{{ $campaign->status->color() }}-600 text-sm font-bold rounded-lg border border-{{ $campaign->status->color() }}-200">{{ $campaign->status->label() }}</span>
                @elseif($campaign->status === \App\Enums\CampaignStatus::APPROVED)
                    @php
                        $now = now();
                        $start = \Carbon\Carbon::parse($campaign->start_date);
                        $end = \Carbon\Carbon::parse($campaign->end_date);
                    @endphp
                    @if ($now->lt($start))
                        <span
                            class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-600 text-sm font-bold rounded-lg border border-blue-200">Akan
                            Datang</span>
                    @elseif($now->between($start, $end))
                        <span
                            class="inline-flex items-center px-3 py-1.5 bg-emerald-50 text-emerald-600 text-sm font-bold rounded-lg border border-emerald-200">Berjalan</span>
                    @else
                        <span
                            class="inline-flex items-center px-3 py-1.5 bg-slate-100 text-slate-500 text-sm font-bold rounded-lg border border-slate-200">Berakhir</span>
                    @endif
                @else
                    <span
                        class="inline-flex items-center px-3 py-1.5 bg-{{ $campaign->status->color() }}-50 text-{{ $campaign->status->color() }}-600 text-sm font-bold rounded-lg border border-{{ $campaign->status->color() }}-200">{{ $campaign->status->label() }}</span>
                @endif
            </div>
        </div>

        <!-- Success/Error Messages -->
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

        <!-- Summary Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Total Produk -->
            <div
                class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-4 relative shadow-sm hover:shadow-md transition-shadow group">
                <div
                    class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <i class="mgc mgc-box-3-core-regular text-2xl"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Total Produk</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-black text-slate-800 leading-none">
                            {{ number_format($totalProductsCount, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Margin Minus -->
            <a href="{{ route('campaigns.show', ['campaign' => $campaign->id, 'margin' => 'minus']) }}"
                class="bg-red-50/50 rounded-xl border border-red-200 p-4 flex items-center gap-4 relative shadow-sm hover:shadow-md transition-shadow group">
                <div
                    class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <i class="mgc mgc-alert-core-regular text-2xl"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Margin Rendah
                        (&lt;20%)</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-black text-slate-800 leading-none">
                            {{ number_format($minusMarginProductsCount, 0, ',', '.') }}</h3>
                        <span
                            class="text-[11px] font-semibold text-red-600 group-hover:text-red-700 flex items-center gap-1">
                            Lihat Detail <i class="mgc mgc-right-core-regular"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Datatable -->
        <div
            class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col w-full min-w-0">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col gap-4">
                <!-- Top Row: Title, Add Product & Bulk Action -->
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                    <h2 class="text-lg font-bold text-slate-800 whitespace-nowrap">Daftar Produk di Campaign</h2>

                    @if (
                        $campaign->status !== 'Ditolak' &&
                            !($campaign->status === 'Disetujui' && now()->gt(\Carbon\Carbon::parse($campaign->end_date))))
                        <div class="flex items-center gap-2 flex-wrap xl:justify-end">
                            @can('edit-campaign')
                                <!-- Bulk Actions placeholder (hidden by default) -->
                                <div class="hidden items-center gap-3 animate-fade-in" id="bulk-action-container">
                                    <form id="bulk-delete-form"
                                        action="{{ route('campaign-products.bulk-delete', $campaign->id) }}" method="POST"
                                        class="hidden">
                                        @csrf
                                    </form>
                                    <button type="button" id="bulk-delete-btn"
                                        class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-red-700 transition-all duration-150 ease-out shadow-sm h-[42px] active:scale-95 whitespace-nowrap">
                                        <i class="mgc mgc-delete-core-regular text-lg"></i> Hapus Terpilih (<span
                                            id="selected-count">0</span>)
                                    </button>
                                </div>
                                <button type="button" @click="showModal = true"
                                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">
                                    <i class="mgc mgc-add-core-regular text-lg"></i> Tambah Produk
                                </button>
                            @endcan
                        </div>
                    @endif
                </div>

                <!-- Bottom Row: Search & Import/Export Actions -->
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                    <div class="flex items-center gap-2 w-full xl:w-auto">
                        <!-- Search Input -->
                        <form action="{{ route('campaigns.show', $campaign->id) }}" method="GET"
                            class="w-full sm:w-80" x-ref="searchForm">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                    placeholder="Cari nama produk, SKU, atau kode...">
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                                <input type="hidden" name="direction" value="{{ request('direction') }}">
                                @if (request('margin'))
                                    <input type="hidden" name="margin" value="{{ request('margin') }}">
                                @endif
                            </div>
                        </form>

                        @if (request('margin') === 'minus')
                            <a href="{{ route('campaigns.show', array_merge(['campaign' => $campaign->id], request()->except(['margin', 'page']))) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-sm font-medium transition-colors whitespace-nowrap active:scale-95"
                                title="Kembali (Hapus filter)">
                                Reset
                            </a>
                        @endif
                    </div>

                    @if (
                        $campaign->status !== 'Ditolak' &&
                            !($campaign->status === 'Disetujui' && now()->gt(\Carbon\Carbon::parse($campaign->end_date))))
                        <div
                            class="flex flex-col xl:flex-row xl:items-center justify-end gap-2 flex-wrap w-full xl:w-auto">
                            @can('import-campaign')
                                <a href="{{ route('campaign-products.template', $campaign->id) }}"
                                    class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out whitespace-nowrap">
                                    <i class="mgc mgc-download-core-regular text-lg"></i> Unduh Template
                                </a>
                                <form action="{{ route('campaign-products.import', $campaign->id) }}" method="POST"
                                    enctype="multipart/form-data" class="inline">
                                    @csrf
                                    <label
                                        class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out cursor-pointer whitespace-nowrap w-full xl:w-auto">
                                        <i class="mgc mgc-upload-core-regular text-lg"></i> Import Excel
                                        <input type="file" name="file" class="hidden" accept=".xlsx,.xls,.csv"
                                            onchange="this.form.submit()">
                                    </label>
                                </form>
                            @endcan
                            @can('export-campaign')
                                <a href="{{ route('campaign-products.export', $campaign->id) }}"
                                    class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out whitespace-nowrap">
                                    <i class="mgc mgc-file-export-core-regular text-lg"></i> Export Excel
                                </a>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead
                        class="bg-slate-50 text-slate-500 font-semibold text-[11px] uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-4 w-10 text-center">
                                <input type="checkbox" id="selectAllCheckbox"
                                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/50 cursor-pointer transition-all">
                            </th>
                            <th class="px-4 py-4"><x-table.sort-header field="mp_product_name"
                                    label="SKU & Nama MP" /></th>
                            <th class="px-4 py-4 text-center">Kode Produk & Variasi</th>
                            <th class="px-4 py-4"><x-table.sort-header field="initial_normal_price"
                                    label="Harga Awal" :justifyEnd="true" /></th>
                            <th class="px-4 py-4"><x-table.sort-header field="discount_percent" label="Diskon (%)"
                                    :justifyEnd="true" /></th>
                            <th class="px-4 py-4"><x-table.sort-header field="promo_price" label="Harga Promo"
                                    :justifyEnd="true" /></th>
                            <th class="px-4 py-4 text-center">
                                <div class="flex justify-center">
                                    <x-table.sort-header field="promo_margin" label="Margin Promo" />
                                </div>
                            </th>
                            <th class="px-4 py-4"><x-table.sort-header field="promo_stock" label="Stok Promo"
                                    :justifyEnd="true" /></th>
                            <th class="px-4 py-4"><x-table.sort-header field="max_purchase_qty" label="Max Beli"
                                    :justifyEnd="true" /></th>
                            <th class="px-4 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-slate-700">
                        @forelse($campaignProducts as $item)
                            @php
                                $mapping = $item->marketplaceProductMapping;
                                $product = $mapping ? $mapping->product : null;
                                $totalHpp = 0;
                                if ($mapping && $product) {
                                    $totalHpp =
                                        $product->marketplace_cost * $mapping->bundling_qty +
                                        $mapping->admin_fee +
                                        $mapping->add_cost;
                                }
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors" x-data="{ editMode: false, normalPrice: {{ $item->initial_normal_price }}, discountPercent: {{ (float) $item->discount_percent }}, promoPrice: {{ (float) $item->promo_price }}, hpp: {{ $totalHpp }} }">
                                <td class="px-5 py-4 w-10 text-center">
                                    <input type="checkbox" name="ids[]" value="{{ $item->id }}"
                                        class="row-checkbox w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/50 cursor-pointer transition-all">
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-bold text-slate-800 line-clamp-2"
                                        title="{{ $mapping->mp_product_name }}{{ $mapping->mp_variation_name ? ' - ' . $mapping->mp_variation_name : '' }}">
                                        {{ $mapping->mp_product_name }}
                                        @if ($mapping->mp_variation_name)
                                            - {{ $mapping->mp_variation_name }}
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $mapping->mp_sku }}</div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div
                                        class="inline-flex items-center px-2 py-0.5 bg-blue-50 text-blue-600 text-[11px] font-bold rounded mb-1">
                                        {{ $product ? $product->code : '-' }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Var: <span
                                            class="font-medium text-slate-700">{{ $mapping->mp_variation_code ?: '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center font-medium text-slate-600">
                                    Rp {{ number_format($item->initial_normal_price, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-center">
                                    <div x-show="!editMode" class="font-medium text-red-500"><span
                                            x-text="discountPercent"></span>%</div>
                                    <div x-show="editMode" style="display: none;">
                                        <input type="number" form="form-edit-{{ $item->id }}"
                                            name="discount_percent" x-model="discountPercent" step="0.01"
                                            min="0" max="100"
                                            @input="promoPrice = normalPrice > 0 ? Math.round((normalPrice - (normalPrice * (discountPercent / 100))) / 100) * 100 : 0"
                                            class="w-20 border border-slate-300 rounded px-2 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-center">
                                    <div x-show="!editMode" class="font-bold text-slate-800">Rp <span
                                            x-text="new Intl.NumberFormat('id-ID').format(promoPrice)"></span>
                                    </div>
                                    <div x-show="editMode" style="display: none;">
                                        <input type="number" form="form-edit-{{ $item->id }}"
                                            name="promo_price" x-model="promoPrice" min="0"
                                            @input="discountPercent = normalPrice > 0 ? Number(((normalPrice - promoPrice) / normalPrice * 100).toFixed(2)) : 0"
                                            class="w-32 border border-slate-300 rounded px-2 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-center">
                                    <div class="font-bold"
                                        :class="(promoPrice > 0 ? (((promoPrice - hpp) / promoPrice) * 100) : 0) < 20 ?
                                            'text-red-500' : 'text-emerald-500'">
                                        <span
                                            x-text="
                                            (promoPrice > 0)
? (((promoPrice - hpp) / promoPrice) * 100).toFixed(1)
                                            : 0
                                        "></span>%
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        HPP: Rp <span x-text="new Intl.NumberFormat('id-ID').format(hpp)"></span>
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-center">
                                    <div x-show="!editMode">{{ $item->promo_stock }}</div>
                                    <div x-show="editMode" style="display: none;">
                                        <input type="number" form="form-edit-{{ $item->id }}"
                                            name="promo_stock" value="{{ $item->promo_stock }}" min="0"
                                            class="w-20 border border-slate-300 rounded px-2 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-center">
                                    <div x-show="!editMode">{{ $item->max_purchase }}</div>
                                    <div x-show="editMode" style="display: none;">
                                        <input type="number" form="form-edit-{{ $item->id }}"
                                            name="max_purchase" value="{{ $item->max_purchase }}" min="0"
                                            class="w-20 border border-slate-300 rounded px-2 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-center">
                                    @if (
                                        $campaign->status !== 'Ditolak' &&
                                            !($campaign->status === 'Disetujui' && now()->gt(\Carbon\Carbon::parse($campaign->end_date))))
                                        <!-- Edit Mode Actions -->
                                        <div x-show="!editMode" class="flex items-center justify-center gap-1.5">
                                            @can('edit-campaign')
                                                <button type="button" @click="editMode = true"
                                                    class="inline-flex items-center justify-center w-7 h-7 bg-white border border-slate-200 text-slate-400 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 rounded transition-colors"
                                                    title="Edit Detail">
                                                    <i class="mgc mgc-edit-2-core-regular text-[15px]"></i>
                                                </button>

                                                <form
                                                    action="{{ route('campaign-products.destroy', [$campaign->id, $item->id]) }}"
                                                    method="POST" class="inline-block"
                                                    onsubmit="return confirm('Hapus produk ini dari campaign?')">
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

                                        <div x-show="editMode" style="display: none;"
                                            class="flex items-center justify-center gap-1.5">
                                            <form id="form-edit-{{ $item->id }}"
                                                action="{{ route('campaign-products.update', [$campaign->id, $item->id]) }}"
                                                method="POST"
                                                @submit.prevent="
                                                    fetch($el.action, {
                                                        method: 'POST',
                                                        body: new FormData($el),
                                                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                                                    }).then(res => res.json()).then(data => {
                                                        if(data.success) {
                                                            window.location.reload();
                                                        }
                                                    });
                                                ">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center w-7 h-7 bg-emerald-50 border border-emerald-200 text-emerald-600 hover:bg-emerald-100 rounded transition-colors"
                                                    title="Simpan">
                                                    <i class="mgc mgc-check-core-regular text-[15px]"></i>
                                                </button>
                                            </form>
                                            <button type="button" @click="editMode = false"
                                                class="inline-flex items-center justify-center w-7 h-7 bg-white border border-slate-200 text-slate-400 hover:bg-slate-50 rounded transition-colors"
                                                title="Batal">
                                                <i class="mgc mgc-close-core-regular text-[15px]"></i>
                                            </button>
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                            <i class="mgc mgc-box-3-core-regular text-3xl text-slate-400"></i>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-800 mb-1">Belum ada produk</h3>
                                        <p class="text-sm text-slate-500">Tambahkan produk ke dalam campaign ini.</p>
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
                    Menampilkan <span
                        class="font-bold text-slate-700">{{ $campaignProducts->firstItem() ?? 0 }}</span> sampai <span
                        class="font-bold text-slate-700">{{ $campaignProducts->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-slate-700">{{ $campaignProducts->total() }}</span> data
                </div>
                @if ($campaignProducts->hasPages())
                    <div>
                        {{ $campaignProducts->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Modal Tambah Produk -->
        <div x-show="showModal" style="display: none;" class="relative z-50" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div x-show="showModal" @click.away="showModal = false"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        class="relative transform rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 w-full max-w-2xl flex flex-col"
                        x-data="{
                            products: {{ Js::from($availableMappings) }},
                            categories: {{ Js::from($categories) }},
                            overlapping: {{ Js::from($overlappingMappings) }},
                            query: '',
                            categoryQuery: '',
                            activeTab: 'search',
                            showDropdown: false,
                            showCategoryDropdown: false,
                            selectedProducts: [],
                            get filteredProducts() {
                                if (this.query.trim() === '') return [];
                                return this.products.filter(p => {
                                    let text = (
                                        (p.mp_sku || '') + ' ' +
                                        (p.mp_product_name || '') + ' ' +
                                        (p.mp_product_code || '') + ' ' +
                                        (p.mp_variation_code || '') + ' ' +
                                        (p.product && p.product.code ? p.product.code : '')
                                    ).toLowerCase();
                                    return text.includes(this.query.toLowerCase()) && !this.selectedProducts.some(sp => sp.id === p.id);
                                }).slice(0, 15);
                            },
                            selectProduct(p) {
                                if (this.overlapping[p.id] !== undefined) return;
                                this.selectedProducts.push({
                                    ...p,
                                    discountPercent: '',
                                    promoPrice: '',
                                    promoStock: 0,
                                    maxPurchase: 0
                                });
                                this.query = '';
                                this.showDropdown = false;
                            },
                            removeProduct(index) {
                                this.selectedProducts.splice(index, 1);
                            },
                            calculatePromo(index) {
                                let sp = this.selectedProducts[index];
                                let normalPrice = parseFloat(sp.mp_normal_price);
                                let discount = parseFloat(sp.discountPercent);
                                if (!isNaN(normalPrice) && !isNaN(discount)) {
                                    sp.promoPrice = Math.round(normalPrice - (normalPrice * (discount / 100)));
                                } else {
                                    sp.promoPrice = '';
                                }
                            },
                            calculateDiscountFromPromo(index) {
                                let sp = this.selectedProducts[index];
                                let normalPrice = parseFloat(sp.mp_normal_price);
                                let promoPrice = parseFloat(sp.promoPrice);
                                if (!isNaN(normalPrice) && !isNaN(promoPrice) && normalPrice > 0) {
                                    sp.discountPercent = Number(((normalPrice - promoPrice) / normalPrice * 100).toFixed(2));
                                } else {
                                    sp.discountPercent = '';
                                }
                            },
                        
                            get filteredCategories() {
                                if (this.categoryQuery.trim() === '') return this.categories;
                                return this.categories.filter(c => c.name.toLowerCase().includes(this.categoryQuery.toLowerCase()));
                            },
                            addAllInCategory(categoryId) {
                                if (!categoryId) return;
                                let categoryProducts = this.products.filter(p => p.product && p.product.category_id === categoryId);
                        
                                categoryProducts.forEach(p => {
                                    // Skip jika sudah terpilih atau overlap
                                    if (!this.selectedProducts.some(sp => sp.id === p.id) && this.overlapping[p.id] === undefined) {
                                        this.selectedProducts.push({
                                            ...p,
                                            discountPercent: '',
                                            promoPrice: '',
                                            promoStock: 0,
                                            maxPurchase: 0
                                        });
                                    }
                                });
                                this.categoryQuery = '';
                                this.showCategoryDropdown = false;
                            }
                        }">

                        <!-- Modal Header -->
                        <div
                            class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-white shrink-0 rounded-t-2xl">
                            <h3 class="text-xl font-bold text-slate-800" id="modal-title">Tambah Produk ke Campaign
                            </h3>
                            <button type="button" @click="showModal = false"
                                class="text-slate-400 hover:text-slate-500 hover:bg-slate-100 rounded-full p-2 transition-colors focus:outline-none focus:ring-2 focus:ring-slate-300">
                                <i class="mgc mgc-close-core-regular text-xl"></i>
                            </button>
                        </div>

                        <!-- Modal Body -->
                        <form action="{{ route('campaign-products.store', $campaign->id) }}" method="POST"
                            class="flex flex-col flex-1 min-h-0">
                            @csrf
                            <div class="p-6 space-y-4 overflow-y-auto max-h-[60vh]">

                                <!-- Tabs untuk Metode Pencarian -->
                                <div class="flex items-center gap-4 border-b border-slate-200">
                                    <button type="button" @click="activeTab = 'search'"
                                        class="px-4 py-3 text-sm font-bold border-b-2 transition-colors -mb-[1px]"
                                        :class="activeTab === 'search' ? 'border-blue-500 text-blue-600' :
                                            'border-transparent text-slate-500 hover:text-slate-700'">
                                        <i class="mgc mgc-search-core-regular mr-1.5"></i> Cari Spesifik
                                    </button>
                                    <button type="button" @click="activeTab = 'category'"
                                        class="px-4 py-3 text-sm font-bold border-b-2 transition-colors -mb-[1px]"
                                        :class="activeTab === 'category' ? 'border-blue-500 text-blue-600' :
                                            'border-transparent text-slate-500 hover:text-slate-700'">
                                        <i class="mgc mgc-folder-2-core-regular mr-1.5"></i> Tarik per Kategori
                                    </button>
                                </div>

                                <!-- Tab: Cari Manual -->
                                <div x-show="activeTab === 'search'" x-transition:enter="ease-out duration-200"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    class="relative">
                                    <label class="block mb-2 text-sm font-bold text-slate-700">Ketik SKU, Nama, atau
                                        Kode Produk
                                        <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                                        </div>
                                        <input type="text" x-model="query" @focus="showDropdown = true"
                                            @input="showDropdown = true"
                                            class="w-full border border-slate-200 rounded-lg pl-10 pr-4 py-2.5 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm"
                                            placeholder="Cari SKU, Nama MP, Kode MP, Kode Master, atau Kode Var MP..."
                                            autocomplete="off">
                                    </div>

                                    <!-- Dropdown Pencarian -->
                                    <div x-show="showDropdown && query.length > 0" @click.away="showDropdown = false"
                                        style="display: none;"
                                        class="absolute z-50 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">

                                        <template x-for="p in filteredProducts" :key="p.id">
                                            <div @click="selectProduct(p)"
                                                :class="overlapping[p.id] !== undefined ?
                                                    'opacity-60 cursor-not-allowed bg-slate-50' :
                                                    'cursor-pointer hover:bg-blue-50 group'"
                                                class="px-4 py-3 border-b border-slate-50 last:border-0 transition-colors flex justify-between items-center">
                                                <div>
                                                    <div class="font-bold text-slate-800 text-sm line-clamp-2"
                                                        :title="p.mp_product_name + (p.mp_variation_name ? ' - ' + p
                                                            .mp_variation_name : '')"
                                                        x-text="p.mp_product_name + (p.mp_variation_name ? ' - ' + p.mp_variation_name : '')">
                                                    </div>
                                                    <div class="text-xs text-slate-500 mt-0.5" x-text="p.mp_sku">
                                                    </div>
                                                    <div
                                                        class="flex flex-wrap gap-x-3 gap-y-1 mt-1.5 text-[11px] text-slate-400">
                                                        <span x-show="p.product && p.product.code">Master: <span
                                                                class="font-semibold text-slate-600"
                                                                x-text="p.product.code"></span></span>
                                                        <span x-show="p.mp_product_code">MP Code: <span
                                                                class="font-semibold text-slate-600"
                                                                x-text="p.mp_product_code"></span></span>
                                                        <span x-show="p.mp_variation_code">Var Code: <span
                                                                class="font-semibold text-slate-600"
                                                                x-text="p.mp_variation_code"></span></span>
                                                    </div>
                                                    <div class="text-xs font-semibold text-blue-600 mt-1">Rp <span
                                                            x-text="new Intl.NumberFormat('id-ID').format(p.mp_normal_price)"></span>
                                                    </div>
                                                    <div x-show="overlapping[p.id] !== undefined"
                                                        class="text-[11px] font-bold text-red-500 mt-1.5 flex items-center">
                                                        <i class="mgc mgc-warning-line mr-1"></i> Terdaftar di
                                                        campaign: <span class="ml-1"
                                                            x-text="overlapping[p.id]"></span>
                                                    </div>
                                                </div>
                                                <div x-show="overlapping[p.id] === undefined"
                                                    class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <i class="mgc mgc-add-core-regular"></i>
                                                </div>
                                            </div>
                                        </template>
                                        <div x-show="filteredProducts.length === 0"
                                            class="px-4 py-6 text-sm text-slate-500 text-center flex flex-col items-center">
                                            <i class="mgc mgc-search-core-regular text-3xl mb-2 opacity-50"></i>
                                            Tidak ada produk yang cocok atau sudah dipilih.
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab: Kategori -->
                                <div x-show="activeTab === 'category'" x-transition:enter="ease-out duration-200"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    style="display: none;" class="relative">
                                    <label class="block mb-2 text-sm font-bold text-slate-700">Pilih Kategori Produk
                                        <span class="text-red-500">*</span></label>
                                    <p class="text-xs text-slate-500 mb-3">Semua produk yang termasuk dalam kategori
                                        ini akan langsung dimasukkan ke daftar Produk Terpilih di bawah.</p>

                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="mgc mgc-folder-2-core-regular text-slate-400 text-lg"></i>
                                        </div>
                                        <input type="text" x-model="categoryQuery"
                                            @focus="showCategoryDropdown = true" @input="showCategoryDropdown = true"
                                            class="w-full border border-slate-200 rounded-lg pl-10 pr-4 py-2.5 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm"
                                            placeholder="Ketik nama kategori..." autocomplete="off">
                                    </div>

                                    <!-- Dropdown Pencarian Kategori -->
                                    <div x-show="showCategoryDropdown" @click.away="showCategoryDropdown = false"
                                        style="display: none;"
                                        class="absolute z-50 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">

                                        <template x-for="c in filteredCategories" :key="c.id">
                                            <div @click="addAllInCategory(c.id)"
                                                class="px-4 py-3 cursor-pointer hover:bg-blue-50 border-b border-slate-50 last:border-0 transition-colors flex justify-between items-center group">
                                                <div>
                                                    <div class="font-bold text-slate-800 text-sm" x-text="c.name">
                                                    </div>
                                                </div>
                                                <div
                                                    class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <i class="mgc mgc-add-line"></i>
                                                </div>
                                            </div>
                                        </template>
                                        <div x-show="filteredCategories.length === 0"
                                            class="px-4 py-6 text-sm text-slate-500 text-center flex flex-col items-center">
                                            <i class="mgc mgc-search-core-regular text-3xl mb-2 opacity-50"></i>
                                            Kategori tidak ditemukan.
                                        </div>
                                    </div>
                                </div>

                                <!-- Daftar Produk Terpilih -->
                                <div>
                                    <h4
                                        class="text-sm font-bold text-slate-700 mb-3 flex items-center justify-between">
                                        <span>Produk Terpilih</span>
                                        <span class="bg-blue-100 text-blue-700 text-xs py-0.5 px-2 rounded-full"
                                            x-text="selectedProducts.length + ' Produk'"></span>
                                    </h4>

                                    <div x-show="selectedProducts.length === 0"
                                        class="border-2 border-dashed border-slate-200 rounded-xl p-8 text-center bg-slate-50">
                                        <div
                                            class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm border border-slate-100">
                                            <i class="mgc mgc-box-3-core-regular text-2xl text-slate-400"></i>
                                        </div>
                                        <p class="text-sm text-slate-500 font-medium">Belum ada produk yang dipilih</p>
                                        <p class="text-xs text-slate-400 mt-1">Gunakan kotak pencarian di atas untuk
                                            menambahkan produk.</p>
                                    </div>

                                    <div class="space-y-4">
                                        <template x-for="(sp, index) in selectedProducts" :key="sp.id">
                                            <div
                                                class="p-4 border border-slate-200 rounded-xl bg-white shadow-sm relative group hover:border-blue-200 transition-colors">
                                                <button type="button" @click="removeProduct(index)"
                                                    class="absolute top-3 right-3 text-slate-400 hover:text-red-600 bg-slate-50 hover:bg-red-50 p-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-all">
                                                    <i class="mgc mgc-delete-2-core-regular text-lg"></i>
                                                </button>

                                                <div class="mb-4 pr-10">
                                                    <div class="font-bold text-slate-800 text-sm line-clamp-2"
                                                        :title="sp.mp_product_name + (sp.mp_variation_name ? ' - ' + sp
                                                            .mp_variation_name : '')"
                                                        x-text="sp.mp_product_name + (sp.mp_variation_name ? ' - ' + sp.mp_variation_name : '')">
                                                    </div>
                                                    <div class="text-xs text-slate-500 mt-0.5" x-text="sp.mp_sku">
                                                    </div>
                                                    <div
                                                        class="text-xs font-semibold text-emerald-600 mt-1.5 bg-emerald-50 inline-block px-2 py-0.5 rounded border border-emerald-100">
                                                        Normal: Rp <span
                                                            x-text="new Intl.NumberFormat('id-ID').format(sp.mp_normal_price)"></span>
                                                    </div>
                                                </div>

                                                <input type="hidden"
                                                    :name="`products[${index}][marketplace_product_mapping_id]`"
                                                    :value="sp.id">

                                                <div
                                                    class="grid grid-cols-2 gap-4 bg-slate-50 p-3 rounded-lg border border-slate-100">
                                                    <div>
                                                        <label
                                                            class="block mb-1.5 text-xs font-bold text-slate-600">Diskon
                                                            (%) *</label>
                                                        <input type="number" step="0.01" min="0"
                                                            max="100"
                                                            :name="`products[${index}][discount_percent]`"
                                                            x-model="sp.discountPercent"
                                                            @input="calculatePromo(index)"
                                                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white"
                                                            placeholder="Misal: 15" required>
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block mb-1.5 text-xs font-bold text-slate-600">Harga
                                                            Promo (Rp)</label>
                                                        <input type="number" min="0"
                                                            :name="`products[${index}][promo_price]`"
                                                            x-model="sp.promoPrice"
                                                            @input="calculateDiscountFromPromo(index)"
                                                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white"
                                                            placeholder="0">
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block mb-1.5 text-xs font-bold text-slate-600">Stok
                                                            Promo *</label>
                                                        <input type="number" min="0"
                                                            :name="`products[${index}][promo_stock]`"
                                                            x-model="sp.promoStock"
                                                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white"
                                                            placeholder="0" required>
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block mb-1.5 text-xs font-bold text-slate-600">Max
                                                            Beli *</label>
                                                        <input type="number" min="0"
                                                            :name="`products[${index}][max_purchase]`"
                                                            x-model="sp.maxPurchase"
                                                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white"
                                                            placeholder="0" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Footer -->
                            <div
                                class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                                <button type="button" @click="showModal = false"
                                    class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 focus:ring-2 focus:outline-none focus:ring-slate-100 transition-colors">
                                    Batal
                                </button>
                                <button type="submit" :disabled="selectedProducts.length === 0"
                                    class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed focus:ring-4 focus:outline-none focus:ring-blue-300 transition-colors shadow-sm flex items-center gap-2">
                                    <i class="mgc mgc-check-circle-core-regular"></i>
                                    Simpan <span x-show="selectedProducts.length > 0"
                                        x-text="selectedProducts.length"></span> Produk
                                </button>
                            </div>
                        </form>
                    </div>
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
            const tableRows = document.querySelectorAll(
                '.hover\\:bg-slate-50\\/70, .hover\\:bg-slate-50'); // Campaign Product rows
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const bulkDeleteForm = document.getElementById('bulk-delete-form');

            function updateBulkActionUI() {
                const checkedCheckboxes = document.querySelectorAll('.row-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (selectedCount) {
                    selectedCount.textContent = count;
                }

                if (bulkActionContainer) {
                    if (count > 0) {
                        bulkActionContainer.classList.remove('hidden');
                        bulkActionContainer.classList.add('flex');
                    } else {
                        bulkActionContainer.classList.add('hidden');
                        bulkActionContainer.classList.remove('flex');
                    }
                }

                // Update select all checkbox state
                if (rowCheckboxes.length > 0 && selectAllCheckbox) {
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

            if (bulkDeleteBtn && bulkDeleteForm) {
                bulkDeleteBtn.addEventListener('click', function() {
                    if (confirm(
                            'Apakah Anda yakin ingin menghapus produk yang dipilih secara massal?'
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
                        if (tr) {
                            if (isChecked) {
                                tr.classList.add('bg-blue-50/20');
                            } else {
                                tr.classList.remove('bg-blue-50/20');
                            }
                        }
                    });

                    updateBulkActionUI();
                });
            }

            rowCheckboxes.forEach((checkbox, index) => {
                checkbox.addEventListener('change', function() {
                    const tr = tableRows[index];
                    if (tr) {
                        if (this.checked) {
                            tr.classList.add('bg-blue-50/20');
                        } else {
                            tr.classList.remove('bg-blue-50/20');
                        }
                    }
                    updateBulkActionUI();
                });
            });
        });
    </script>
</x-layouts.app>
