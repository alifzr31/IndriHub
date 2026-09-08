<x-layouts.app title="Edit Master Toko - IndriHub">
    <div class="max-w-4xl mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('marketplace-store-channels.index') }}"
                class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                <i class="mgc mgc-arrow-left-core-regular text-2xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Toko</h1>
                <p class="text-sm text-slate-500">Perbarui informasi master toko marketplace</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <form action="{{ route('marketplace-store-channels.update', $marketplaceStoreChannel->id) }}" method="POST"
                class="p-6 sm:p-8">
                @csrf
                @method('PUT')
                <div class="space-y-6 mb-6">
                    <!-- Basic Info Section -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-input name="store_name" label="Nama Toko" placeholder="Contoh: Toko Maju Jaya"
                            value="{{ old('store_name', $marketplaceStoreChannel->store_name) }}" required>
                            <x-slot name="icon"><i class="mgc mgc-shop-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-select name="marketplace_name" label="Nama Marketplace">
                            <x-slot name="icon"><i class="mgc mgc-box-3-core-regular text-xl"></i></x-slot>
                            <option value="" selected disabled hidden>Pilih Marketplace (Opsional)</option>
                            <option value="Shopee"
                                {{ old('marketplace_name', $marketplaceStoreChannel->marketplace_name) == 'Shopee' ? 'selected' : '' }}>
                                Shopee</option>
                            <option value="Tokopedia"
                                {{ old('marketplace_name', $marketplaceStoreChannel->marketplace_name) == 'Tokopedia' ? 'selected' : '' }}>
                                Tokopedia</option>
                            <option value="Lazada"
                                {{ old('marketplace_name', $marketplaceStoreChannel->marketplace_name) == 'Lazada' ? 'selected' : '' }}>
                                Lazada</option>
                            <option value="Blibli"
                                {{ old('marketplace_name', $marketplaceStoreChannel->marketplace_name) == 'Blibli' ? 'selected' : '' }}>
                                Blibli</option>
                            <option value="Tokopedia Tiktok Shop"
                                {{ old('marketplace_name', $marketplaceStoreChannel->marketplace_name) == 'Tokopedia Tiktok Shop' ? 'selected' : '' }}>
                                Tokopedia Tiktok Shop</option>
                            <option value="Bukalapak"
                                {{ old('marketplace_name', $marketplaceStoreChannel->marketplace_name) == 'Bukalapak' ? 'selected' : '' }}>
                                Bukalapak</option>
                            <option value="Zalora"
                                {{ old('marketplace_name', $marketplaceStoreChannel->marketplace_name) == 'Zalora' ? 'selected' : '' }}>
                                Zalora</option>
                            <option value="Lainnya"
                                {{ old('marketplace_name', $marketplaceStoreChannel->marketplace_name) == 'Lainnya' ? 'selected' : '' }}>
                                Lainnya</option>
                        </x-select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                        <x-input name="marketplace_store_url" label="URL Toko Marketplace"
                            placeholder="Contoh: https://shopee.co.id/tokomaju (Opsional)"
                            value="{{ old('marketplace_store_url', $marketplaceStoreChannel->marketplace_store_url) }}"
                            type="url">
                            <x-slot name="icon"><i class="mgc mgc-link-core-regular text-xl"></i></x-slot>
                        </x-input>
                    </div>

                    <x-textarea name="description" label="Deskripsi Toko"
                        placeholder="Tambahkan penjelasan tentang toko ini (opsional)" :value="old('description', $marketplaceStoreChannel->description)"
                        rows="4" />
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('marketplace-store-channels.index') }}"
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
</x-layouts.app>
