<x-layouts.app title="Edit Mapping Produk - IndriHub">
    <div class="max-w-4xl mx-auto pb-6">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('marketplace-mappings.index') }}"
                class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                <i class="mgc mgc-arrow-left-core-regular text-2xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Mapping Baru</h1>
                <p class="text-sm text-slate-500">Edit pemetaan baru antara master produk dengan SKU marketplace.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <form method="POST" action="{{ route('marketplace-mappings.update', $marketplace_mapping->id) }}">
                @csrf
                @method('PUT')
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Left Column: Master Data -->
                        <div>
                            <!-- Product Typeahead -->
                            <div class="mb-5">
                                <label class="block mb-2 text-sm font-medium text-gray-900">
                                    Pilih Master Produk <span class="text-red-500 ml-0.5">*</span>
                                </label>
                                <div class="relative" id="product-typeahead-container">
                                    <input type="text" id="product_search" autocomplete="off" required
                                        class="border bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                        placeholder="Ketik nama atau kode produk...">
                                    <input type="hidden" name="product_id" id="product_id" required
                                        value="{{ old('product_id', $marketplace_mapping->product_id) }}">

                                    <div id="product-dropdown"
                                        class="hidden absolute z-50 w-full mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                    </div>
                                </div>
                                @error('product_id')
                                    <p class="mt-2 text-sm text-red-600"><span class="font-medium">Oops!</span>
                                        {{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Channel Typeahead -->
                            <div class="mb-5">
                                <label class="block mb-2 text-sm font-semibold text-gray-900">
                                    Channel Toko Marketplace <span class="text-red-500 ml-0.5">*</span>
                                </label>
                                <div class="relative" id="channel-typeahead-container">
                                    <input type="text" id="channel_search" autocomplete="off" required
                                        class="border bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                        placeholder="Ketik nama toko...">
                                    <input type="hidden" name="marketplace_store_channel_id"
                                        id="marketplace_store_channel_id" required
                                        value="{{ old('marketplace_store_channel_id', $marketplace_mapping->marketplace_store_channel_id) }}">

                                    <div id="channel-dropdown"
                                        class="hidden absolute z-50 w-full mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                    </div>
                                </div>
                                @error('marketplace_store_channel_id')
                                    <p class="mt-2 text-sm text-red-600"><span class="font-medium">Oops!</span>
                                        {{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div><x-input name="mp_product_code" label="Kode Produk MP"
                                        placeholder="Contoh: PRD-001" required
                                        value="{{ old('mp_product_code', $marketplace_mapping->mp_product_code) }}" />
                                </div>
                                <div><x-input name="mp_variation_code" label="Kode Varian MP"
                                        placeholder="Contoh: VAR-001" required
                                        value="{{ old('mp_variation_code', $marketplace_mapping->mp_variation_code) }}" />
                                </div>
                            </div>

                            <x-input name="mp_product_name" label="Nama Produk MP"
                                placeholder="Ketik nama produk sesuai di marketplace..." required
                                value="{{ old('mp_product_name', $marketplace_mapping->mp_product_name) }}" />

                            <div class="grid grid-cols-2 gap-4">
                                <div><x-input name="mp_variation_rules" label="Aturan Varian"
                                        placeholder="Contoh: Hitam / L"
                                        value="{{ old('mp_variation_rules', $marketplace_mapping->mp_variation_rules) }}" />
                                </div>
                                <div><x-input name="mp_sku" label="SKU Marketplace" placeholder="Contoh: SKU-001"
                                        value="{{ old('mp_sku', $marketplace_mapping->mp_sku) }}" /></div>
                            </div>
                        </div>

                        <!-- Right Column: Price Calc -->
                        <div class="bg-slate-50 p-5 rounded-xl border border-slate-100">
                            <h4
                                class="font-bold text-slate-800 flex items-center gap-2 mb-4 border-b border-slate-200 pb-2">
                                <i class="mgc mgc-calculator-core-regular text-emerald-600"></i>
                                Kalkulator Harga MP
                            </h4>

                            <div class="grid grid-cols-2 gap-4">
                                <div><x-input type="number" name="bundling_qty" label="Total Qty (Bundling)"
                                        placeholder="1"
                                        value="{{ old('bundling_qty', $marketplace_mapping->bundling_qty) }}"
                                        min="1" required oninput="calculatePrices()" /></div>
                                <div><x-input type="number" name="minimum_purchase" label="Min. Pembelian"
                                        placeholder="1"
                                        value="{{ old('minimum_purchase', $marketplace_mapping->minimum_purchase) }}"
                                        min="1" required oninput="calculatePrices()" /></div>
                            </div>

                            <div class="gap-4">
                                <x-input type="number" name="mp_normal_price" label="Harga Normal MP" placeholder="0"
                                    value="{{ old('mp_normal_price', round($marketplace_mapping->mp_normal_price)) }}"
                                    min="0" required>
                                    <x-slot name="icon"><span class="text-sm font-medium">Rp</span></x-slot>
                                </x-input>
                            </div>



                            <div class="gap-4">
                                <div>
                                    <x-input type="number" name="add_cost" label="Add Cost (Manual)" placeholder="0"
                                        value="{{ old('add_cost', round($marketplace_mapping->add_cost)) }}"
                                        min="0" required oninput="calculatePrices()">
                                        <x-slot name="icon"><span class="text-sm font-medium">Rp</span></x-slot>
                                    </x-input>
                                </div>
                            </div>

                            <!-- Kalkulasi Result Box -->
                            <div class="mt-4 p-4 bg-white border border-emerald-100 rounded-xl shadow-sm mb-2">
                                <h5 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Ringkasan
                                    Kalkulasi Harga</h5>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between items-center text-slate-600">
                                        <span>HPP Satuan:</span>
                                        <span id="display_hpp" class="font-medium text-slate-800">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between items-center text-slate-600">
                                        <span>Admin Fee (Otomatis):</span>
                                        <span id="display_admin_fee" class="font-medium text-slate-800">Rp
                                            1.250</span>
                                    </div>
                                    <div
                                        class="flex justify-between items-center text-slate-600 pb-2 border-b border-slate-100">
                                        <span>Total HPP Bundling (x<span id="display_bundle_qty">1</span>):</span>
                                        <span id="display_total_hpp" class="font-bold text-slate-800">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between items-center text-slate-600 pt-1 hidden">
                                        <span>Saran Harga Normal:</span>
                                        <span id="display_target_normal" class="font-medium text-slate-800">Rp
                                            0</span>
                                    </div>
                                    <div class="flex justify-between items-center text-slate-600 pt-1 hidden">
                                        <span>Saran Harga Promo:</span>
                                        <span id="display_target_promo">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between items-center text-slate-600 font-semibold pt-1 border-t border-slate-100 mt-2"
                                        id="margin_indicator">
                                        <span>Margin Normal:</span>
                                        <span class="text-slate-500">0%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3 rounded-b-2xl">
                    <a href="{{ route('marketplace-mappings.index') }}"
                        class="px-5 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 rounded-lg text-sm font-medium transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white rounded-lg text-sm font-medium transition-all shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const allProducts = @json($products);
            const allChannels = @json($channels);

            let selectedProductHpp = 0;

            function formatRp(num) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0
                }).format(num);
            }

            document.addEventListener('DOMContentLoaded', () => {
                // Product Typeahead
                const prodInput = document.getElementById('product_search');
                const prodDropdown = document.getElementById('product-dropdown');
                const prodHiddenId = document.getElementById('product_id');

                // Set initial HPP if old value exists
                if (prodHiddenId.value) {
                    const initProd = allProducts.find(p => p.id === prodHiddenId.value);
                    if (initProd) {
                        prodInput.value = initProd.name;
                        selectedProductHpp = parseInt(initProd.marketplace_cost) || 0;
                    }
                }

                prodInput.addEventListener('input', function() {
                    const query = this.value.trim().toLowerCase();
                    prodHiddenId.value = '';
                    selectedProductHpp = 0;
                    calculatePrices();

                    if (query.length < 2) {
                        prodDropdown.classList.add('hidden');
                        return;
                    }

                    const filtered = allProducts.filter(p =>
                        (p.name && p.name.toLowerCase().includes(query)) ||
                        (p.code && p.code.toLowerCase().includes(query))
                    ).slice(0, 20);

                    prodDropdown.innerHTML = '';
                    if (filtered.length === 0) {
                        prodDropdown.innerHTML =
                            '<div class="p-3 text-sm text-slate-500 text-center">Produk tidak ditemukan.</div>';
                    } else {
                        filtered.forEach(p => {
                            const div = document.createElement('div');
                            div.className =
                                'p-3 cursor-pointer hover:bg-slate-50 border-b border-slate-50 last:border-0 text-sm transition-colors';

                            const hpp = formatRp(p.marketplace_cost || 0);
                            div.innerHTML = `
                            <div class="font-medium text-slate-800">${p.name}</div>
                            <div class="text-xs text-slate-500 mt-0.5">Kode: <span class="font-medium text-slate-700">${p.code || '-'}</span> &bull; HPP: <span class="font-medium text-emerald-600">${hpp}</span></div>
                        `;

                            div.onclick = function() {
                                prodInput.value = p.name;
                                prodHiddenId.value = p.id;
                                selectedProductHpp = parseInt(p.marketplace_cost) || 0;
                                prodDropdown.classList.add('hidden');
                                calculatePrices();
                            };

                            prodDropdown.appendChild(div);
                        });
                    }
                    prodDropdown.classList.remove('hidden');
                });

                // Channel Typeahead
                const chanInput = document.getElementById('channel_search');
                const chanDropdown = document.getElementById('channel-dropdown');
                const chanHiddenId = document.getElementById('marketplace_store_channel_id');

                if (chanHiddenId.value) {
                    const initChan = allChannels.find(c => c.id === chanHiddenId.value);
                    if (initChan) chanInput.value = initChan.store_name + (initChan.marketplace_name ? ' ' + initChan
                        .marketplace_name : '');
                }

                chanInput.addEventListener('input', function() {
                    const query = this.value.trim().toLowerCase();
                    chanHiddenId.value = '';

                    if (query.length < 1) {
                        chanDropdown.classList.add('hidden');
                        return;
                    }

                    const filtered = allChannels.filter(c =>
                        (c.store_name && c.store_name.toLowerCase().includes(query)) ||
                        (c.marketplace_name && c.marketplace_name.toLowerCase().includes(query))
                    ).slice(0, 20);

                    chanDropdown.innerHTML = '';
                    if (filtered.length === 0) {
                        chanDropdown.innerHTML =
                            '<div class="p-3 text-sm text-slate-500 text-center">Toko tidak ditemukan.</div>';
                    } else {
                        filtered.forEach(c => {
                            const div = document.createElement('div');
                            const displayName = c.store_name + (c.marketplace_name ? ' ' + c
                                .marketplace_name : '');
                            div.className =
                                'p-3 cursor-pointer hover:bg-slate-50 border-b border-slate-50 last:border-0 text-sm transition-colors';
                            div.innerHTML =
                                `<div class="font-medium text-slate-800">${displayName}</div>`;

                            div.onclick = function() {
                                chanInput.value = displayName;
                                chanHiddenId.value = c.id;
                                chanDropdown.classList.add('hidden');
                            };

                            chanDropdown.appendChild(div);
                        });
                    }
                    chanDropdown.classList.remove('hidden');
                });

                // Focus events to show dropdown if there's text
                prodInput.addEventListener('focus', function() {
                    if (this.value.trim().length >= 2) prodInput.dispatchEvent(new Event('input'));
                });
                chanInput.addEventListener('focus', function() {
                    if (this.value.trim().length >= 1) chanInput.dispatchEvent(new Event('input'));
                });

                document.addEventListener('click', function(e) {
                    if (!document.getElementById('product-typeahead-container').contains(e.target)) {
                        prodDropdown.classList.add('hidden');
                    }
                    if (!document.getElementById('channel-typeahead-container').contains(e.target)) {
                        chanDropdown.classList.add('hidden');
                    }
                });

                calculatePrices();
            });

            function calculatePrices() {
                const hppSatuan = selectedProductHpp;
                const bundlingQty = parseInt(document.getElementById('bundling_qty').value) || 1;
                const minBeli = parseInt(document.getElementById('minimum_purchase').value) || 1;
                const addCost = parseFloat(document.getElementById('add_cost').value) || 0;

                const adminFee = 1250 / minBeli;
                const totalHpp = (hppSatuan * bundlingQty) + addCost + adminFee;

                const targetPromo = totalHpp * 1.15; // Contoh 15% margin
                const targetNormal = targetPromo / (1 - 0); // Assuming 0 discount

                document.getElementById('display_hpp').innerText = formatRp(hppSatuan);
                document.getElementById('display_admin_fee').innerText = formatRp(adminFee);
                document.getElementById('display_bundle_qty').innerText = bundlingQty;
                document.getElementById('display_total_hpp').innerText = formatRp(totalHpp);

                document.getElementById('display_target_promo').innerText = formatRp(targetPromo);
                document.getElementById('display_target_normal').innerText = formatRp(targetNormal);

                calculateMargin(totalHpp);
            }

            function calculateMargin(totalHpp = null) {
                if (totalHpp === null) {
                    const hppSatuan = selectedProductHpp;
                    const bundlingQty = parseInt(document.getElementById('bundling_qty').value) || 1;
                    const minBeli = parseInt(document.getElementById('minimum_purchase').value) || 1;
                    const addCost = parseFloat(document.getElementById('add_cost').value) || 0;
                    const adminFee = 1250 / minBeli;
                    totalHpp = (hppSatuan * bundlingQty) + addCost + adminFee;
                }

                const marginIndicator = document.getElementById('margin_indicator');
                const normalPrice = parseFloat(document.getElementById('mp_normal_price').value) || 0;

                if (normalPrice > 0 && totalHpp > 0) {
                    const profit = normalPrice - totalHpp;
                    const marginPercent = (profit / normalPrice) * 100;

                    let colorClass = 'text-emerald-600';
                    if (marginPercent < 20) colorClass = 'text-red-600';

                    marginIndicator.innerHTML =
                        `<span>Margin Normal:</span> <span class="font-bold ${colorClass}">${marginPercent.toFixed(1)}%</span>`;
                } else {
                    marginIndicator.innerHTML = `<span>Margin Normal:</span> <span class="text-slate-500">0%</span>`;
                }
            }

            // Initialize event listeners
            document.getElementById('bundling_qty').addEventListener('input', calculatePrices);
            document.getElementById('minimum_purchase').addEventListener('input', calculatePrices);
            document.getElementById('add_cost').addEventListener('input', calculatePrices);

            document.getElementById('mp_normal_price').addEventListener('input', calculatePrices);
        </script>
    @endpush
</x-layouts.app>
