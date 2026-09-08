<x-layouts.app title="Item Batal & Retur - IndriHub">

    <div class="max-w-full mx-auto pb-6 flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-warning-core-regular text-rose-500"></i>
                    Item Batal & Retur
                </h1>
                <p class="text-sm text-slate-500">Daftar spesifik produk (item) yang dibatalkan atau diretur dari
                    penjualan online.</p>
            </div>
        </div>

        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100 flex items-center gap-3">
                <i class="mgc mgc-check-circle-core-regular text-xl shrink-0"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl border border-red-100 flex items-center gap-3">
                <i class="mgc mgc-warning-core-regular text-xl shrink-0"></i>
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

        <!-- Card Datatable -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col gap-4">
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                    <!-- Search Input -->
                    <form action="{{ route('online-sales.returns') }}" method="GET" class="w-full sm:w-80">
                        @if (request('type'))
                            <input type="hidden" name="type" value="{{ request('type') }}">
                        @endif
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                placeholder="Cari nama produk, SKU, atau no pesanan...">
                        </div>
                    </form>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium text-slate-500 mr-2">Filter Jenis:</span>
                        <div class="flex bg-slate-100 rounded-xl p-1">
                            <a href="{{ route('online-sales.returns', array_merge(request()->except('type', 'page'))) }}"
                                class="px-4 py-1.5 text-sm font-medium rounded-lg transition-all {{ !request('type') ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                                Semua
                            </a>
                            <a href="{{ route('online-sales.returns', array_merge(request()->except('page'), ['type' => 'batal'])) }}"
                                class="px-4 py-1.5 text-sm font-medium rounded-lg transition-all {{ request('type') === 'batal' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                                Batal
                            </a>
                            <a href="{{ route('online-sales.returns', array_merge(request()->except('page'), ['type' => 'retur'])) }}"
                                class="px-4 py-1.5 text-sm font-medium rounded-lg transition-all {{ request('type') === 'retur' ? 'bg-white text-amber-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                                Retur
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="created_at"
                                    label="Tanggal" /></th>
                            <th scope="col" class="px-4 py-3">No. Pesanan</th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="mp_product_name"
                                    label="Produk" /></th>
                            <th scope="col" class="px-4 py-3">Batal</th>
                            <th scope="col" class="px-4 py-3">Retur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($returnItems as $item)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-3 align-top">
                                    <span class="text-slate-700">{{ $item->created_at->format('d M Y') }}</span>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $item->created_at->format('H:i') }}</div>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <a href="{{ route('online-sales.show', $item->onlineSale) }}"
                                        class="text-blue-600 font-medium hover:underline flex items-center gap-1.5">
                                        {{ $item->onlineSale->order_number }}
                                        <i class="mgc mgc-external-link-core-regular text-[10px]"></i>
                                    </a>
                                    <div class="flex items-center gap-1 mt-1">
                                        <i class="mgc mgc-shop-core-regular text-[11px] text-slate-400"></i>
                                        <span
                                            class="text-[11px] text-slate-500">{{ $item->onlineSale->marketplaceStoreChannel ? $item->onlineSale->marketplaceStoreChannel->store_name . ' - ' . $item->onlineSale->marketplaceStoreChannel->marketplace_name : '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-col gap-1 max-w-sm">
                                        <span
                                            class="text-slate-700 font-medium text-wrap">{{ $item->mp_product_name }}</span>
                                        <div class="flex items-center gap-2 text-[11px] text-slate-500">
                                            <span>SKU: {{ $item->sku_ref }}</span>
                                            <span>•</span>
                                            <span>Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @if ($item->cancelled_qty > 0)
                                        <span
                                            class="inline-flex items-center justify-center min-w-[2rem] px-2 py-1 rounded-lg bg-rose-50 text-rose-700 font-bold text-xs border border-rose-100">
                                            {{ $item->cancelled_qty }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center justify-center min-w-[2rem] px-2 py-1 rounded-lg bg-slate-100 text-slate-500 font-bold text-xs border border-slate-200">
                                            0
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @if ($item->returned_qty > 0)
                                        <span
                                            class="inline-flex items-center justify-center min-w-[2rem] px-2 py-1 rounded-lg bg-amber-50 text-amber-700 font-bold text-xs border border-amber-100">
                                            {{ $item->returned_qty }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center justify-center min-w-[2rem] px-2 py-1 rounded-lg bg-slate-100 text-slate-500 font-bold text-xs border border-slate-200">
                                            0
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="mgc mgc-ghost-core-regular text-4xl text-slate-300"></i>
                                        <p>Tidak ada data item batal/retur ditemukan.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $returnItems->firstItem() ?? 0 }}</span>
                    sampai <span class="font-bold text-slate-700">{{ $returnItems->lastItem() ?? 0 }}</span> dari
                    <span class="font-bold text-slate-700">{{ $returnItems->total() }}</span> data
                </div>
                @if ($returnItems->hasPages())
                    <div>
                        {{ $returnItems->links('vendor.pagination.tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
