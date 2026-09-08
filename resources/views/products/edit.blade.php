<x-layouts.app title="Edit Produk - IndriHub">
    <div class="max-w-4xl mx-auto pb-6">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('products.index') }}"
                class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                <i class="mgc mgc-arrow-left-core-regular text-2xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Master Produk</h1>
                <p class="text-sm text-slate-500">Ubah data produk yang sudah ada.</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <form action="{{ route('products.update', $product->id) }}" method="POST" class="p-6 sm:p-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8">
                    <!-- Row 1 -->
                    <x-input label="Kode Barang" name="code" value="{{ old('code', $product->code) }}" required
                        placeholder="Contoh: 01560005" />
                    <x-input label="Nama Barang" name="name" value="{{ old('name', $product->name) }}" required
                        placeholder="Contoh: WAJAN ALK TAIWAN NO 42" />

                    <!-- Row 2 -->
                    <x-input label="HPP DASAR (Rp)" name="base_cost" id="base_cost" type="number" min="0"
                        value="{{ old('base_cost', $product->base_cost) }}" required placeholder="Contoh: 79000" />
                    <x-input label="Up HPP Marketplace (%)" name="marketplace_markup_percent"
                        id="marketplace_markup_percent" type="number" step="0.01" min="0"
                        value="{{ old('marketplace_markup_percent', rtrim(rtrim(number_format($product->marketplace_markup_percent, 2, '.', ''), '0'), '.')) }}"
                        placeholder="Contoh: 100" />

                    <!-- Row 3 -->
                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium text-slate-400">
                            HPP Marketplace (Rp)
                        </label>
                        <input type="text" id="calculated_marketplace_cost" disabled readonly value="Rp 0"
                            class="bg-slate-50 border border-slate-200 text-blue-600 font-bold text-sm rounded-lg block w-full p-2.5 cursor-not-allowed">
                        <p class="mt-1.5 text-xs text-slate-400">Dihitung otomatis (HPP Dasar + Up %)</p>
                    </div>
                    <x-input label="Sat" name="unit" value="{{ old('unit', $product->unit) }}" required
                        placeholder="Contoh: PCS" />
                </div>

                <!-- Row 3.5 (Harga Jual) -->
                <x-input label="Harga Offline (Rp)" name="offline_price" type="number" min="0"
                    value="{{ old('offline_price', $product->offline_price) }}" placeholder="Contoh: 85000" />

                <!-- Row 4 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8">
                    <x-input label="Supplier" name="supplier" value="{{ old('supplier', $product->supplier) }}"
                        placeholder="Contoh: AGUNG JAYA" />
                    <x-input label="Kelompok" name="product_group"
                        value="{{ old('product_group', $product->product_group) }}" placeholder="Contoh: ALUMINIUM" />
                </div>

                <!-- Row 5 (Full Width) -->
                <x-select label="Kategori Produk (Hubungkan ke Kode Kategori Marketplace)" name="category_id">
                    <option value="">Pilih Kategori...</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </x-select>

                <!-- Row 6 (Full Width) -->
                <x-input label="Link Foto" name="product_image_url"
                    value="{{ old('product_image_url', $product->product_image_url) }}"
                    placeholder="Contoh: https://shopee.co.id/..." />

                <!-- Row 7 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8">
                    <x-input label="QtySaldo" name="stock_qty" type="number" min="0"
                        value="{{ old('stock_qty', $product->stock_qty) }}" required placeholder="Contoh: 3" />
                    <x-input label="Tgl Beli" name="purchase_date" type="datetime-local"
                        value="{{ old('purchase_date', $product->purchase_date ? $product->purchase_date->format('Y-m-d\TH:i') : '') }}"
                        required />
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 mt-2 border-t border-slate-100">
                    <a href="{{ route('products.index') }}"
                        class="px-4 py-2.5 text-sm font-medium text-slate-600 bg-slate-50 border border-slate-200 rounded-lg hover:bg-slate-100 hover:text-slate-900 active:scale-95 transition-all duration-150 ease-out">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 active:scale-95 transition-all duration-150 ease-out">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const baseCostInput = document.getElementById('base_cost');
            const markupInput = document.getElementById('marketplace_markup_percent');
            const resultInput = document.getElementById('calculated_marketplace_cost');

            function calculateHPP() {
                let cost = parseFloat(baseCostInput.value) || 0;
                let percent = parseFloat(markupInput.value) || 0;
                let total = cost + (cost * (percent / 100));

                if (total === 0) {
                    resultInput.value = 'Rp 0';
                } else {
                    resultInput.value = new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        maximumFractionDigits: 0
                    }).format(total);
                }
            }

            // Listeners
            baseCostInput.addEventListener('input', calculateHPP);
            markupInput.addEventListener('input', calculateHPP);

            // Initial calculate on load (to handle old() values)
            calculateHPP();
        });
    </script>
</x-layouts.app>
