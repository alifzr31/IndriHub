<x-layouts.app title="Master Produk - IndriHub">

    <div class="max-w-full mx-auto pb-6 flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-box-3-core-regular text-violet-600"></i>
                    Master Produk
                </h1>
                <p class="text-sm text-slate-500">Kelola master data produk dan status integrasinya.</p>
            </div>
            @can('create-product')
                <div>
                    <a href="{{ route('products.create') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-add-core-regular text-lg"></i>
                        Tambah Produk
                    </a>
                </div>
            @endcan
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4 mb-6">
            <!-- Total Master PRODUK -->
            <div
                class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i class="mgc mgc-box-3-core-regular text-2xl"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Total Master PRODUK
                    </p>
                    <h3 class="text-2xl font-black text-slate-800 leading-none">
                        {{ number_format($totalProducts, 0, ',', '.') }}</h3>
                </div>
            </div>

            <!-- Terintegrasi di MP -->
            <div
                class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-shadow">
                <div
                    class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i class="mgc mgc-link-core-regular text-2xl"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Terintegrasi di MP
                    </p>
                    <h3 class="text-2xl font-black text-slate-800 leading-none">
                        {{ number_format($integratedProducts, 0, ',', '.') }}</h3>
                </div>
            </div>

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

        <!-- Card Datatable -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">

            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col gap-4">

                <!-- Top Row: Search & Bulk Actions -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <!-- Search Input -->
                    <form action="{{ route('products.index') }}" method="GET" class="w-full sm:w-80">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                placeholder="Cari kode, nama, supplier...">


                            <!-- Preserve other query params -->
                            <input type="hidden" name="integration_status"
                                value="{{ request('integration_status') }}">
                            <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                            <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                        </div>
                    </form>

                    <!-- Bulk Actions (Visible when checked) -->
                    @canany(['edit-product', 'delete-product'])
                        <div class="hidden items-center gap-3 animate-fade-in" id="bulk-action-container">
                            @can('edit-product')
                                <!-- Set UP % Box -->
                                <div
                                    class="flex items-center bg-blue-50 border border-blue-200 rounded-lg overflow-hidden h-[42px] shadow-sm">
                                    <span class="px-3 text-sm font-medium text-blue-700 whitespace-nowrap bg-blue-50">
                                        <span id="selected-count-up">0</span> Terpilih:
                                    </span>
                                    <input type="number" id="bulk-up-input"
                                        class="w-24 px-3 py-2 text-sm focus:outline-none text-center bg-white border-l border-blue-200"
                                        placeholder="UP %">
                                    <button type="button" id="bulk-up-btn"
                                        class="bg-blue-600 text-white px-4 py-2 text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-1.5 h-full">
                                        <i class="mgc mgc-check-core-regular text-lg"></i> Set UP %
                                    </button>
                                </div>
                            @endcan

                            @can('delete-product')
                                <!-- Bulk Delete -->
                                <button type="button" id="bulk-delete-btn"
                                    class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-red-700 transition-all duration-150 ease-out shadow-sm h-[42px] active:scale-95">
                                    <i class="mgc mgc-delete-core-regular text-lg"></i> Hapus Terpilih (<span
                                        id="selected-count">0</span>)
                                </button>
                            @endcan
                        </div>
                    @endcanany
                </div>

                <!-- Bottom Row: Filter & Action Buttons -->
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">

                    <!-- Filter Dropdown -->
                    <form action="{{ route('products.index') }}" method="GET" class="relative">
                        <!-- Preserve other query params -->
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">

                        <select name="integration_status" onchange="this.form.submit()"
                            class="appearance-none bg-white border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-56 px-4 py-2.5 pr-8 font-medium">
                            <option value="semua" {{ request('integration_status') == 'semua' ? 'selected' : '' }}>
                                Semua Status Integrasi</option>
                            <option value="terintegrasi"
                                {{ request('integration_status') == 'terintegrasi' ? 'selected' : '' }}>Terintegrasi
                            </option>
                            <option value="sebagian"
                                {{ request('integration_status') == 'sebagian' ? 'selected' : '' }}>Belum Terintegrasi
                                Semua (hanya sebagian)</option>
                            <option value="belum_terintegrasi"
                                {{ request('integration_status') == 'belum_terintegrasi' ? 'selected' : '' }}>Belum
                                Terintegrasi</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500">
                            <i class="mgc mgc-down-core-regular"></i>
                        </div>
                    </form>

                    <!-- Import/Export Actions -->
                    <div class="flex items-center gap-2 flex-wrap">
                        @can('import-product')
                            <a href="{{ route('products.template') }}"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                                <i class="mgc mgc-download-core-regular text-lg"></i> Download Template
                            </a>

                            <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data"
                                class="inline">
                                @csrf
                                <input type="file" name="file" id="import_file" class="hidden"
                                    accept=".xlsx,.xls,.csv" onchange="this.form.submit()">
                                <button type="button" onclick="document.getElementById('import_file').click()"
                                    class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                                    <i class="mgc mgc-upload-core-regular text-lg"></i> Import Excel
                                </button>
                            </form>
                        @endcan

                        @can('export-product')
                            <a href="{{ route('products.export', request()->query()) }}"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                                <i class="mgc mgc-download-2-core-regular text-lg"></i> Export Excel
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">
                    <thead class="text-xs text-slate-500 bg-slate-50 border-b border-slate-100 uppercase">
                        <tr>
                            @canany(['edit-product', 'delete-product'])
                                <th scope="col" class="px-4 py-3 font-medium w-12 text-center">
                                    <div class="flex items-center justify-center">
                                        <input type="checkbox" id="selectAllCheckbox"
                                            class="w-4 h-4 text-blue-600 bg-white border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                                    </div>
                                </th>
                            @endcanany
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="code" label="KODE PRODUK" /></th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="name" label="NAMA PRODUK" /></th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="base_cost" label="HPP DASAR" /></th>
                            <th scope="col" class="px-4 py-3 font-medium">UP (%)</th>
                            <th scope="col" class="px-4 py-3 font-medium">HPP MARKETPLACE</th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="offline_price" label="HARGA OFFLINE" /></th>
                            <th scope="col" class="px-4 py-3 font-medium text-center">SAT</th>
                            <th scope="col" class="px-4 py-3 font-medium">SUPPLIER</th>
                            <th scope="col" class="px-4 py-3 font-medium">KELOMPOK</th>
                            <th scope="col" class="px-4 py-3 font-medium">KATEGORI PRODUK</th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="stock_qty" label="QTY" /></th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="purchase_date" label="TGL BELI" /></th>
                            <th scope="col" class="px-4 py-3 font-medium">CHANNEL</th>
                            <th scope="col" class="px-4 py-3 font-medium text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($products as $product)
                            <tr
                                class="bg-white hover:bg-slate-50 transition-colors duration-150 ease-out table-row-item">
                                @canany(['edit-product', 'delete-product'])
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center">
                                            <input type="checkbox" value="{{ $product->id }}"
                                                class="row-checkbox w-4 h-4 text-blue-600 bg-white border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                                        </div>
                                    </td>
                                @endcanany
                                <td class="px-4 py-3 font-medium">
                                    <span
                                        class="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-md text-xs font-bold">{{ $product->code }}</span>
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-800 text-[13px]">
                                            {{ strtoupper($product->name) }}
                                        </span>
                                        @if ($product->product_image_url)
                                            <a href="{{ $product->product_image_url }}" target="_blank"
                                                class="text-blue-600 hover:text-blue-700 flex items-center gap-1 text-[11px] mt-0.5 w-fit hover:underline">
                                                <i class="mgc mgc-external-link-core-regular text-[12px]"></i>
                                                Lihat Gambar
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    <span
                                        class="text-orange-500 font-bold text-[13px]">{{ $product->formatted_base_cost }}</span>
                                </td>
                                <td class="px-4 py-3 font-medium relative">
                                    <button type="button" onclick="toggleUpPopover('{{ $product->id }}')"
                                        id="btn-popover-{{ $product->id }}"
                                        class="inline-flex items-center gap-1.5 border border-dashed border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs font-bold transition-colors cursor-pointer">
                                        +{{ $product->formatted_marketplace_markup_percent }}%
                                        <i class="mgc mgc-edit-core-regular text-[10px]"></i>
                                    </button>

                                    <!-- Popover -->
                                    <div id="popover-{{ $product->id }}"
                                        class="hidden fixed mt-1 w-56 bg-white rounded-xl shadow-xl border border-slate-200 z-[9999] p-4 up-popover">
                                        <div class="flex justify-between items-center mb-3">
                                            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-1.5">
                                                <span class="text-lg leading-none">&percnt;</span> Ubah Up HPP
                                            </h4>
                                            <button type="button" onclick="closeUpPopover('{{ $product->id }}')"
                                                class="text-slate-400 hover:text-slate-600">
                                                <i class="mgc mgc-close-core-regular text-lg"></i>
                                            </button>
                                        </div>

                                        <form action="{{ route('products.inline-up', $product->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div
                                                class="flex items-center bg-white border border-slate-200 focus-within:border-blue-500 focus-within:ring-1 focus-within:ring-blue-500 rounded-lg overflow-hidden mb-3 transition-all">
                                                <input type="number" name="up_percentage"
                                                    id="input-up-{{ $product->id }}"
                                                    value="{{ $product->formatted_marketplace_markup_percent }}"
                                                    step="0.01" min="0" required
                                                    oninput="updateHppMp('{{ $product->id }}', {{ $product->base_cost }})"
                                                    class="w-full px-3 py-2 text-sm text-blue-600 font-bold focus:outline-none bg-transparent">
                                                <span
                                                    class="px-3 text-sm font-bold text-blue-600 bg-transparent border-l border-slate-200">
                                                    %
                                                </span>
                                            </div>

                                            <div class="flex justify-between items-center mb-4 text-[13px]">
                                                <span class="text-slate-500">HPP MP:</span>
                                                <span class="text-blue-600 font-bold"
                                                    id="text-hppmp-{{ $product->id }}">{{ $product->formatted_marketplace_cost }}</span>
                                            </div>

                                            <button type="submit"
                                                class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors active:scale-95">
                                                Simpan
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    <span
                                        class="text-blue-600 font-bold text-[13px]">{{ $product->formatted_marketplace_cost }}</span>
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    @if ($product->offline_price)
                                        <span class="text-emerald-600 font-bold text-[13px]">Rp
                                            {{ number_format($product->offline_price, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-[13px]">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-center">
                                    <span
                                        class="bg-slate-100 border border-slate-200 text-slate-600 px-2.5 py-1 rounded-full text-[11px] font-bold">{{ $product->unit }}</span>
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    @if ($product->supplier)
                                        <span
                                            class="border border-emerald-200 text-emerald-600 bg-emerald-50/50 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide">{{ $product->supplier }}</span>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    @if ($product->product_group)
                                        <span
                                            class="border border-orange-200 text-orange-500 bg-orange-50/50 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide">{{ $product->product_group }}</span>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    @if ($product->category)
                                        <span
                                            class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-600 px-2.5 py-1 rounded-md text-[11px] font-bold">
                                            <i class="mgc mgc-box-3-core-regular text-sm"></i>
                                            {{ $product->category->name }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    <span class="text-emerald-600 font-bold text-[13px]">{{ $product->stock_qty }}
                                        {{ $product->unit }}</span>
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    @if ($product->purchase_date)
                                        <div class="flex flex-col gap-0.5">
                                            <span
                                                class="text-slate-600 text-[11px] font-bold flex items-center gap-1.5">
                                                <i class="mgc mgc-calendar-core-regular text-sm"></i>
                                                {{ $product->purchase_date->format('Y-m-d H:i') }}
                                            </span>
                                            <span class="text-red-500 text-[10px] font-bold flex items-center gap-1.5">
                                                <i class="mgc mgc-history-core-regular text-sm"></i>
                                                {{ round(now()->diffInDays($product->purchase_date)) }} Hari
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    @if ($product->marketplaceProductMapping->count() > 0)
                                        <div class="flex flex-wrap gap-1.5 items-center">
                                            @foreach ($product->marketplaceProductMapping->take(2) as $mapping)
                                                <span
                                                    class="bg-indigo-50 border border-indigo-200 text-indigo-600 px-2 py-0.5 rounded-full text-[10px] font-bold shadow-sm whitespace-nowrap">
                                                    {{ "{$mapping->marketplaceStoreChannel->store_name} {$mapping->marketplaceStoreChannel->marketplace_name}" }}
                                                </span>
                                            @endforeach

                                            @if ($product->marketplaceProductMapping->count() > 2)
                                                <span class="text-slate-400 text-[10px] font-bold">
                                                    +{{ $product->marketplaceProductMapping->count() - 2 }} lainnya
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-[11px] font-medium italic">Belum
                                            terintegrasi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('edit-product')
                                            <a href="{{ route('products.edit', $product->id) }}"
                                                class="text-slate-400 hover:text-blue-600 transition-colors tooltip"
                                                data-tip="Edit">
                                                <i class="mgc mgc-edit-core-regular text-lg"></i>
                                            </a>
                                        @endcan
                                        @can('delete-product')
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-slate-400 hover:text-red-600 transition-colors tooltip"
                                                    data-tip="Hapus">
                                                    <i class="mgc mgc-delete-core-regular text-lg"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="px-4 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                            <i class="mgc mgc-box-3-core-regular text-3xl text-slate-400"></i>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-800 mb-1">Belum ada Master Produk
                                        </h3>
                                        <p class="text-sm text-slate-500">Data Master Produk akan muncul di sini.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $products->firstItem() ?? 0 }}</span> sampai
                    <span class="font-bold text-slate-700">{{ $products->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-slate-700">{{ $products->total() }}</span> data
                </div>
                @if ($products->hasPages())
                    <div>
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Hidden Forms for Bulk Actions -->
    <form id="bulk-delete-form" action="{{ route('products.bulk-delete') }}" method="POST" class="hidden">
        @csrf
    </form>

    <form id="bulk-up-form" action="{{ route('products.bulk-up') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="up_percentage" id="bulk-up-hidden-input">
    </form>

    <!-- Vanilla JS logic for checkboxes and bulk actions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkActionContainer = document.getElementById('bulk-action-container');
            const selectedCount = document.getElementById('selected-count');
            const selectedCountUp = document.getElementById('selected-count-up');
            const tableRows = document.querySelectorAll('.table-row-item');

            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const bulkUpBtn = document.getElementById('bulk-up-btn');
            const bulkUpInput = document.getElementById('bulk-up-input');
            const bulkDeleteForm = document.getElementById('bulk-delete-form');
            const bulkUpForm = document.getElementById('bulk-up-form');
            const bulkUpHiddenInput = document.getElementById('bulk-up-hidden-input');

            function updateBulkActionUI() {
                const checkedCheckboxes = document.querySelectorAll('.row-checkbox:checked');
                const count = checkedCheckboxes.length;

                selectedCount.textContent = count;
                selectedCountUp.textContent = count;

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
                    if (confirm('Apakah Anda yakin ingin menghapus produk yang dipilih secara massal?')) {
                        appendIdsToForm(bulkDeleteForm);
                        bulkDeleteForm.submit();
                    }
                });
            }

            if (bulkUpBtn) {
                bulkUpBtn.addEventListener('click', function() {
                    const upVal = bulkUpInput.value;
                    if (upVal === '' || isNaN(upVal) || upVal < 0) {
                        alert('Silakan masukkan nilai persentase UP yang valid (minimal 0).');
                        return;
                    }
                    if (confirm(
                            `Apakah Anda yakin ingin mengatur UP ke ${upVal}% untuk produk yang dipilih?`
                        )) {
                        bulkUpHiddenInput.value = upVal;
                        appendIdsToForm(bulkUpForm);
                        bulkUpForm.submit();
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
            // Close popovers when clicking outside
            document.addEventListener('click', function(event) {
                const isClickInsidePopover = event.target.closest('.up-popover');
                const isClickOnButton = event.target.closest('button[id^="btn-popover-"]');

                if (!isClickInsidePopover && !isClickOnButton) {
                    document.querySelectorAll('.up-popover:not(.hidden)').forEach(el => {
                        el.classList.add('hidden');
                    });
                }
            });

            // Close popovers on scroll to keep them attached to the button
            window.addEventListener('scroll', function() {
                document.querySelectorAll('.up-popover:not(.hidden)').forEach(el => {
                    el.classList.add('hidden');
                });
            }, true);
        });

        // Inline Popover Functions
        function toggleUpPopover(id) {
            // Close others first
            document.querySelectorAll('.up-popover').forEach(el => {
                if (el.id !== 'popover-' + id) {
                    el.classList.add('hidden');
                }
            });
            const popover = document.getElementById('popover-' + id);
            const btn = document.getElementById('btn-popover-' + id);

            if (popover.classList.contains('hidden')) {
                // Show temporarily to calculate height
                popover.style.opacity = '0';
                popover.classList.remove('hidden');

                const rect = btn.getBoundingClientRect();
                const popoverHeight = popover.offsetHeight;
                const popoverWidth = 224; // w-56 is 224px

                let topPos = rect.bottom + 8;
                let leftPos = rect.left;

                // Adjust if goes beyond bottom of viewport
                if (topPos + popoverHeight > window.innerHeight) {
                    topPos = rect.top - popoverHeight - 8;
                }

                // Adjust if goes beyond right of viewport
                if (leftPos + popoverWidth > window.innerWidth) {
                    leftPos = window.innerWidth - popoverWidth - 16;
                }

                popover.style.top = topPos + 'px';
                popover.style.left = leftPos + 'px';
                popover.style.opacity = '1';
            } else {
                popover.classList.add('hidden');
            }
        }

        function closeUpPopover(id) {
            document.getElementById('popover-' + id).classList.add('hidden');
        }

        function updateHppMp(id, baseCost) {
            const upVal = parseFloat(document.getElementById('input-up-' + id).value) || 0;
            const hppMp = baseCost + (baseCost * (upVal / 100));

            const formatRupiah = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(hppMp);

            document.getElementById('text-hppmp-' + id).textContent = formatRupiah;
        }
    </script>
</x-layouts.app>
