<x-layouts.app title="Penjualan Offline - IndriHub">

    <div class="max-w-full mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-shop-core-regular text-blue-600"></i>
                    Penjualan Offline
                </h1>
                <p class="text-sm text-slate-500">Catat dan pantau transaksi penjualan offline yang menggunakan stok dari
                    Master Produk.</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 border-l-[4px] border-l-emerald-500 p-5">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Omset Offline</p>
                <h3 class="text-2xl font-bold text-emerald-500">Rp {{ number_format($totalOmset, 0, ',', '.') }}</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 border-l-[4px] border-l-blue-600 p-5">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Qty Terjual</p>
                <h3 class="text-2xl font-bold text-slate-900">{{ number_format($totalQty, 0, ',', '.') }} pcs</h3>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-lg bg-emerald-50 p-4 border border-emerald-200">
                <i class="mgc mgc-check-circle-core-regular text-emerald-500 text-xl shrink-0"></i>
                <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <div class="text-sm text-red-700 font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Split Screen Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Left Side: Form Create -->
            @can('create-offline-sale')
                <div class="lg:col-span-4 flex flex-col gap-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="bg-blue-500 p-4">
                            <h2 class="text-white font-semibold flex items-center gap-2">
                                <i class="mgc mgc-edit-core-regular text-lg"></i>
                                Catat Penjualan Baru
                            </h2>
                        </div>
                        <div class="p-5">
                            <form action="{{ route('offline-sales.store') }}" method="POST">
                                @csrf

                                <!-- Nama Konsumen (Typeahead) -->
                                <div class="mb-4">
                                    <label class="block mb-1.5 text-sm font-medium text-slate-700">Nama Konsumen <span
                                            class="text-red-500">*</span></label>
                                    <div class="relative" id="typeahead-container">
                                        <input type="text" id="typeahead-input" name="customer_name"
                                            value="{{ old('customer_name') }}"
                                            class="block w-full rounded-lg border-slate-200 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm"
                                            placeholder="Cari atau ketik nama baru..." autocomplete="off" required>
                                        <input type="hidden" name="customer_id" id="customer-id"
                                            value="{{ old('customer_id') }}">

                                        <div id="typeahead-dropdown"
                                            class="absolute z-10 hidden bg-white shadow-lg rounded-lg border border-slate-100 w-full mt-1 max-h-48 overflow-y-auto">
                                            <!-- Options will be injected here -->
                                        </div>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">Ketik nama untuk mencari, atau ketik nama
                                        baru untuk menambahkannya.</p>
                                </div>

                                <!-- No HP / WA -->
                                <x-input type="tel" id="phone-input" name="phone_number" placeholder="Contoh: 08123456789"
                                    value="{{ old('phone_number') }}" class="shadow-sm border-slate-200">
                                    <x-slot:label>
                                        No. Handphone/WhatsApp Konsumen
                                    </x-slot:label>
                                </x-input>

                                <!-- Alamat -->
                                <x-textarea id="address-input" name="customer_address" label="Alamat Konsumen"
                                    placeholder="Contoh: Jl. Wastukencana No. 123, Babakan Ciamis, Sumur Bandung, Kota Bandung, Jawa Barat 40117"
                                    class="shadow-sm border-slate-200">{{ old('customer_address') }}</x-textarea>

                                <!-- Tanggal Transaksi -->
                                <x-input type="datetime-local" name="transaction_date" label="Tanggal Transaksi"
                                    value="{{ old('transaction_date', date('Y-m-d\TH:i')) }}" required
                                    class="shadow-sm border-slate-200" />

                                <!-- Items Section -->
                                <div class="mb-4">
                                    <label class="block mb-1.5 text-sm font-medium text-slate-700">Item Pembelian <span
                                            class="text-red-500">*</span></label>
                                    <div id="items-container" class="flex flex-col gap-3">
                                        <!-- Items will be appended here -->
                                    </div>
                                    <button type="button" id="btn-add-item"
                                        class="mt-3 w-full py-2 border-2 border-dashed border-blue-200 text-blue-600 rounded-lg text-sm font-medium hover:bg-blue-50 active:scale-95 transition-all flex items-center justify-center gap-1">
                                        <i class="mgc mgc-add-core-regular text-lg"></i> Tambah Item
                                    </button>
                                </div>

                                <!-- Grand Total -->
                                <div
                                    class="mb-5 flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-100">
                                    <span class="text-sm font-semibold text-slate-600">Grand Total</span>
                                    <span class="text-lg font-bold text-slate-800" id="grand-total-display">Rp 0</span>
                                </div>

                                <!-- Status Pembayaran -->
                                <div class="mb-4">
                                    <label class="block mb-1.5 text-sm font-medium text-slate-700">Status Pembayaran <span
                                            class="text-red-500">*</span></label>
                                    <select name="payment_status" id="payment-status-select"
                                        class="block w-full rounded-lg border-slate-200 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm"
                                        required>
                                        <option value="" disabled hidden
                                            {{ old('payment_status') ? '' : 'selected' }}>Pilih Status Pembayaran...
                                        </option>
                                        <option value="{{ \App\Enums\PaymentStatus::PARTIAL->value }}"
                                            {{ old('payment_status') === \App\Enums\PaymentStatus::PARTIAL->value ? 'selected' : '' }}>
                                            Dibayar Sebagian (DP)</option>
                                        <option value="{{ \App\Enums\PaymentStatus::PAID->value }}"
                                            {{ old('payment_status') === \App\Enums\PaymentStatus::PAID->value ? 'selected' : '' }}>
                                            Lunas</option>
                                    </select>
                                </div>

                                <!-- Nominal DP (Hidden by Default) -->
                                <div class="mb-4 hidden" id="current-paid-amount-container">
                                    <label class="block mb-1.5 text-sm font-medium text-slate-700">Nominal Pembayaran (DP)
                                        <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-slate-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" name="current_paid_amount" id="current-paid-amount-input" min="0"
                                            class="pl-10 block w-full rounded-lg border-slate-200 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm"
                                            placeholder="0" value="{{ old('current_paid_amount') }}">
                                    </div>
                                    @error('current_paid_amount')
                                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Keterangan -->
                                <x-textarea name="notes" label="Catatan" rows="2" placeholder="Opsional..."
                                    class="shadow-sm border-slate-200">{{ old('notes') }}</x-textarea>

                                <button type="submit"
                                    class="w-full flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out shadow-sm mt-2">
                                    <i class="mgc mgc-save-core-regular text-lg"></i>
                                    Simpan Penjualan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            <!-- Right Side: Table Histori -->
            <div class="@can('create-offline-sale') lg:col-span-8 @else lg:col-span-12 @endcan flex flex-col gap-6">
                <!-- Card Datatable -->
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden h-full flex flex-col">
                    <!-- Toolbar -->
                    <div class="p-5 border-b border-slate-100 flex flex-col gap-4">
                        <div class="flex flex-col xl:flex-row xl:items-start justify-between gap-4">
                            <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                                <i class="mgc mgc-time-core-regular"></i>
                                Riwayat Penjualan Offline
                            </h2>

                            <div class="flex flex-col gap-3 w-full xl:w-auto sm:items-end">
                                <!-- Search Form -->
                                <form action="{{ route('offline-sales.index') }}" method="GET"
                                    class="w-full sm:w-64">
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                                        </div>
                                        <input type="text" name="search" value="{{ request('search') }}"
                                            class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500 shadow-sm"
                                            placeholder="Cari nama, no HP...">
                                        <!-- Keep existing sort params -->
                                        @if (request()->has('sort_by'))
                                            <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                                            <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                                        @endif
                                    </div>
                                </form>

                                <!-- Import/Export Actions -->
                                <div class="flex items-center gap-2 flex-wrap">
                                    @can('import-offline-sale')
                                        <a href="{{ route('offline-sales.template') }}"
                                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150 ease-out shadow-sm">
                                            <i class="mgc mgc-download-core-regular text-lg"></i> Unduh Template
                                        </a>

                                        <form action="{{ route('offline-sales.import') }}" method="POST"
                                            enctype="multipart/form-data" class="inline">
                                            @csrf
                                            <input type="file" name="file" id="import_file_offline" class="hidden"
                                                accept=".xlsx,.xls,.csv" onchange="this.form.submit()">
                                            <button type="button"
                                                onclick="document.getElementById('import_file_offline').click()"
                                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150 ease-out shadow-sm">
                                                <i class="mgc mgc-upload-core-regular text-lg"></i> Import Excel
                                            </button>
                                        </form>
                                    @endcan

                                    @can('export-offline-sale')
                                        <a href="{{ route('offline-sales.export', request()->query()) }}"
                                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150 ease-out shadow-sm">
                                            <i class="mgc mgc-download-2-core-regular text-lg"></i> Export Excel
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="relative overflow-x-auto flex-1">
                        <table class="w-full min-w-[600px] text-sm text-left text-slate-600">
                            <thead
                                class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                                <tr>
                                    <th scope="col" class="px-4 py-3"><x-table.sort-header field="transaction_date" label="Tanggal Transaksi" /></th>
                                    <th scope="col" class="px-4 py-3"><x-table.sort-header field="customer_name" label="Konsumen" /></th>
                                    <th scope="col" class="px-4 py-3">Total Item</th>
                                    <th scope="col" class="px-4 py-3"><x-table.sort-header field="grand_total" label="Grand Total" /></th>
                                    @canany(['show-offline-sale', 'edit-offline-sale', 'delete-offline-sale'])
                                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($offlineSales as $sale)
                                    <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                        <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                            {{ $sale->formatted_transaction_date_short }}
                                        </td>
                                        <th scope="row"
                                            class="px-4 py-3 font-medium text-slate-800 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs shrink-0">
                                                    {{ strtoupper(substr($sale->customer_name, 0, 1)) }}
                                                </div>
                                                <div class="flex flex-col">
                                                    <span
                                                        class="text-sm font-medium">{{ $sale->customer_name }}</span>
                                                    @if ($sale->customer_phone_number)
                                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $sale->customer_phone_number) }}"
                                                            target="_blank"
                                                            class="inline-flex items-center gap-1 text-xs text-slate-500 hover:text-blue-600 transition-colors mt-0.5">
                                                            <i class="mgc mgc-whatsapp-core-regular text-sm"></i>
                                                            {{ $sale->customer_phone_number }}
                                                        </a>
                                                    @else
                                                        <span class="text-slate-400 italic text-[11px] mt-0.5">Belum
                                                            ada nomor</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </th>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if ($sale->offlineSaleItems->count() > 0)
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-medium border border-blue-100">
                                                    <i class="mgc mgc-shopping-bag-3-core-regular"></i>
                                                    {{ $sale->offlineSaleItems->sum('qty') }} Item
                                                </span>
                                            @else
                                                <span class="text-slate-400 italic text-xs">0 Item</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex flex-col gap-1">
                                                <span
                                                    class="font-medium text-slate-800">{{ $sale->formatted_grand_total }}</span>
                                                @if ($sale->payment_status === \App\Enums\PaymentStatus::PAID)
                                                    <span
                                                        class="inline-flex items-center gap-1 w-fit px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-medium border border-emerald-200">
                                                        Lunas
                                                    </span>
                                                @elseif ($sale->payment_status === \App\Enums\PaymentStatus::PARTIAL)
                                                    <span
                                                        class="inline-flex items-center gap-1 w-fit px-2 py-0.5 rounded-full bg-orange-50 text-orange-700 text-[10px] font-medium border border-orange-200">
                                                        Dibayar Sebagian
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center gap-1 w-fit px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-[10px] font-medium border border-red-200">
                                                        Belum Lunas
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        @canany(['show-offline-sale', 'edit-offline-sale', 'delete-offline-sale'])
                                            <td class="px-4 py-3 text-right">
                                                <div class="flex items-center justify-end gap-2">
                                                    @can('show-offline-sale')
                                                        <a href="{{ route('offline-sales.show', $sale->id) }}"
                                                            class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                            title="Detail">
                                                            <i class="mgc mgc-information-core-regular text-lg"></i>
                                                        </a>
                                                    @endcan
                                                    @can('edit-offline-sale')
                                                        <!-- TODO: Route to edit page if needed -->
                                                        <a href="#"
                                                            class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out hidden"
                                                            title="Edit">
                                                            <i class="mgc mgc-edit-core-regular text-lg"></i>
                                                        </a>
                                                    @endcan
                                                    @can('delete-offline-sale')
                                                        <form action="{{ route('offline-sales.destroy', $sale->id) }}"
                                                            method="POST" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')"
                                                                class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                                title="Hapus">
                                                                <i class="mgc mgc-delete-2-core-regular text-lg"></i>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        @endcanany
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-12 text-center text-slate-500">
                                            <div class="flex flex-col items-center justify-center">
                                                <i
                                                    class="mgc mgc-folder-open-core-regular text-4xl mb-3 text-slate-300"></i>
                                                <p>Belum ada histori penjualan offline.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <!-- Pagination -->
            <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-sm text-slate-500">
                    Menampilkan <span class="font-bold text-slate-700">{{ $offlineSales->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-700">{{ $offlineSales->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $offlineSales->total() }}</span> data
                </div>
                @if ($offlineSales->hasPages())
                    <div>
                        {{ $offlineSales->links() }}
                    </div>
                @endif
            </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Hidden Template for Item Row -->
    <template id="item-template">
        <div class="item-row bg-slate-50 border border-slate-100 p-3 rounded-lg flex flex-col gap-2 relative">
            <button type="button"
                class="btn-remove-item absolute top-2 right-2 text-slate-400 hover:text-red-500 transition-colors"
                title="Hapus Item">
                <i class="mgc mgc-close-core-regular text-lg"></i>
            </button>
            <div class="pr-6">
                <label class="block text-[11px] text-slate-500 mb-1 uppercase font-semibold">Produk</label>
                <div class="relative" data-product-typeahead>
                    <input type="hidden" name="items[__INDEX__][product_id]" class="product-id" required>
                    <input type="hidden" class="product-price" value="0">
                    <input type="text"
                        class="product-search block w-full rounded-md border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm"
                        placeholder="Ketik nama atau kode produk..." autocomplete="off" required>
                    <div
                        class="product-dropdown absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-md shadow-lg hidden max-h-48 overflow-y-auto custom-scrollbar">
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-24">
                    <label
                        class="block text-[11px] text-slate-500 mb-1 uppercase font-semibold flex items-center justify-between">
                        Discount %
                    </label>
                    <input type="number" name="items[__INDEX__][discount_percent]"
                        class="item-discount block w-full rounded-md border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm"
                        value="0" min="0" max="100" step="0.01">
                </div>
                <div class="w-24">
                    <label
                        class="block text-[11px] text-slate-500 mb-1 uppercase font-semibold flex items-center justify-between">
                        Qty
                    </label>
                    <input type="number" name="items[__INDEX__][qty]"
                        class="item-qty block w-full rounded-md border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm"
                        value="1" min="1" required>
                </div>
                <div class="flex-1 text-right">
                    <label class="block text-[11px] text-slate-500 mb-1 uppercase font-semibold">Subtotal</label>
                    <span class="item-subtotal text-sm font-semibold text-slate-700">Rp 0</span>
                </div>
            </div>
        </div>
    </template>

    <!-- Scripts for dynamic functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const allProducts = @json($products);

            // Typeahead logic
            const input = document.getElementById('typeahead-input');
            const dropdown = document.getElementById('typeahead-dropdown');
            const hiddenId = document.getElementById('customer-id');
            const phoneInput = document.getElementById('phone-input');
            const addressInput = document.getElementById('address-input');
            let timeout = null;

            input.addEventListener('input', function() {
                clearTimeout(timeout);
                const query = this.value.trim();

                // If user types, we assume it's a new or manual customer until they select from dropdown
                hiddenId.value = '';

                if (query.length < 2) {
                    dropdown.classList.add('hidden');
                    return;
                }

                timeout = setTimeout(() => {
                    dropdown.classList.remove('hidden');
                    dropdown.innerHTML =
                        '<div class="p-3 text-sm text-slate-500 text-center flex items-center justify-center gap-2"><i class="mgc mgc-loading-3-core-regular animate-spin text-lg"></i> Mencari...</div>';

                    fetch(`/customers/search?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            dropdown.innerHTML = '';
                            if (data.length === 0) {
                                dropdown.innerHTML =
                                    '<div class="p-3 text-sm text-slate-500 text-center">Konsumen baru akan ditambahkan.</div>';
                            } else {
                                data.forEach(item => {
                                    const div = document.createElement('div');
                                    div.className =
                                        'p-3 cursor-pointer hover:bg-slate-50 border-b border-slate-50 last:border-0 text-sm transition-colors';

                                    const nameDiv = document.createElement('div');
                                    nameDiv.className = 'font-medium text-slate-800';
                                    nameDiv.textContent = item.name;
                                    div.appendChild(nameDiv);

                                    if (item.phone_number) {
                                        const phoneDiv = document.createElement('div');
                                        phoneDiv.className =
                                            'text-xs text-slate-500 mt-0.5';
                                        phoneDiv.textContent = item.phone_number;
                                        div.appendChild(phoneDiv);
                                    }

                                    div.onclick = function() {
                                        input.value = item.name;
                                        hiddenId.value = item.id;
                                        if (item.phone_number) phoneInput.value =
                                            item.phone_number;
                                        if (item.address) addressInput.value = item
                                            .address;
                                        dropdown.classList.add('hidden');
                                    };

                                    dropdown.appendChild(div);
                                });
                            }
                        })
                        .catch(err => {
                            dropdown.innerHTML =
                                '<div class="p-3 text-sm text-red-500 text-center">Terjadi kesalahan.</div>';
                        });
                }, 300);
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!document.getElementById('typeahead-container').contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });

            // Dynamic Form Items logic
            const container = document.getElementById('items-container');
            const template = document.getElementById('item-template').innerHTML;
            const btnAdd = document.getElementById('btn-add-item');
            const grandTotalDisplay = document.getElementById('grand-total-display');
            let itemIndex = 0;

            // Formatter for currency
            const formatter = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });

            function calculateTotals() {
                let grandTotal = 0;
                const rows = container.querySelectorAll('.item-row');

                rows.forEach(row => {
                    const priceInput = row.querySelector('.product-price');
                    const qtyInput = row.querySelector('.item-qty');
                    const discountInput = row.querySelector('.item-discount');
                    const subtotalDisplay = row.querySelector('.item-subtotal');

                    const price = parseInt(priceInput.value) || 0;
                    const qty = parseInt(qtyInput.value) || 0;
                    const discount = parseFloat(discountInput ? discountInput.value : 0) || 0;

                    const subtotal = (price - (price * (discount / 100))) * qty;

                    subtotalDisplay.textContent = formatter.format(subtotal).replace(',00', '');
                    grandTotal += subtotal;
                });

                grandTotalDisplay.textContent = formatter.format(grandTotal).replace(',00', '');
            }

            function addItem() {
                const html = template.replace(/__INDEX__/g, itemIndex);
                const div = document.createElement('div');
                div.innerHTML = html.trim();
                const row = div.firstChild;

                // Product typeahead logic
                const searchInput = row.querySelector('.product-search');
                const hiddenId = row.querySelector('.product-id');
                const hiddenPrice = row.querySelector('.product-price');
                const dropdown = row.querySelector('.product-dropdown');

                searchInput.addEventListener('input', function() {
                    const query = this.value.trim().toLowerCase();
                    hiddenId.value = ''; // Reset selection
                    hiddenPrice.value = 0;
                    calculateTotals();

                    if (query.length < 2) {
                        dropdown.classList.add('hidden');
                        return;
                    }

                    // Get all currently selected product IDs to exclude them
                    const selectedIds = Array.from(document.querySelectorAll('.product-id'))
                        .map(input => input.value)
                        .filter(id => id !== '');

                    const filtered = allProducts.filter(p =>
                        !selectedIds.includes(p.id.toString()) &&
                        ((p.name && p.name.toLowerCase().includes(query)) ||
                            (p.code && p.code.toLowerCase().includes(query)))
                    ).slice(0, 10);

                    dropdown.innerHTML = '';
                    if (filtered.length === 0) {
                        dropdown.innerHTML =
                            '<div class="p-3 text-sm text-slate-500 text-center">Produk tidak ditemukan.</div>';
                    } else {
                        filtered.forEach(p => {
                            const option = document.createElement('div');
                            option.className =
                                'p-3 cursor-pointer hover:bg-slate-50 border-b border-slate-50 last:border-0 text-sm transition-colors';

                            const formattedPrice = formatter.format(p.offline_price || 0).replace(
                                ',00', '');
                            option.innerHTML = `
                                <div class="font-medium text-slate-800">${p.name}</div>
                                <div class="text-xs text-slate-500 mt-0.5">${p.code || '-'} &bull; ${formattedPrice}</div>
                            `;

                            option.onclick = function() {
                                searchInput.value = p.name;
                                hiddenId.value = p.id;
                                hiddenPrice.value = p.offline_price || 0;
                                dropdown.classList.add('hidden');
                                calculateTotals();
                            };

                            dropdown.appendChild(option);
                        });
                    }
                    dropdown.classList.remove('hidden');
                });

                // Close dropdown on click outside
                document.addEventListener('click', function(e) {
                    if (!row.querySelector('[data-product-typeahead]').contains(e.target)) {
                        dropdown.classList.add('hidden');
                    }
                });

                // Add event listeners for this row
                row.querySelector('.btn-remove-item').addEventListener('click', function() {
                    row.remove();
                    calculateTotals();
                });

                row.querySelector('.item-qty').addEventListener('input', calculateTotals);
                row.querySelector('.item-discount').addEventListener('input', calculateTotals);

                container.appendChild(row);
                itemIndex++;
                calculateTotals();
            }

            // Initialize with one item row
            addItem();

            btnAdd.addEventListener('click', addItem);

            // Payment status toggle logic
            const paymentStatusSelect = document.getElementById('payment-status-select');
            const currentPaidAmountContainer = document.getElementById('current-paid-amount-container');
            const currentPaidAmountInput = document.getElementById('current-paid-amount-input');
            const form = paymentStatusSelect.closest('form');

            function toggleDpInput() {
                if (paymentStatusSelect.value === '{{ \App\Enums\PaymentStatus::PARTIAL->value }}') {
                    currentPaidAmountContainer.classList.remove('hidden');
                    currentPaidAmountInput.setAttribute('required', 'required');
                } else {
                    currentPaidAmountContainer.classList.add('hidden');
                    currentPaidAmountInput.removeAttribute('required');
                    currentPaidAmountInput.value = '';
                }
            }
            paymentStatusSelect.addEventListener('change', toggleDpInput);
            toggleDpInput(); // Run on init for old() values
        });
    </script>
</x-layouts.app>
