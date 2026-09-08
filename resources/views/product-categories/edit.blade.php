<x-layouts.app title="Edit Kategori Produk - IndriHub">

    <div class="max-w-4xl mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('product-categories.index') }}"
                class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 font-medium text-sm transition-all duration-150 ease-out mb-4">
                <i class="mgc mgc-arrow-left-core-regular text-lg"></i>
                Kembali ke Manajemen Kategori
            </a>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Edit Kategori Produk</h1>
            <p class="text-sm text-slate-500">Perbarui detail informasi kategori di bawah ini.</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('product-categories.update', $productCategory->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-6 mb-6">
                    <!-- Basic Info Section -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-input name="code" label="Kode Kategori" placeholder="Contoh: KTR-001"
                            value="{{ old('code', $productCategory->code) }}" required>
                            <x-slot name="icon"><i class="mgc mgc-hashtag-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-input name="name" label="Nama Kategori" placeholder="Contoh: Elektronik"
                            value="{{ old('name', $productCategory->name) }}" required>
                            <x-slot name="icon"><i class="mgc mgc-box-3-core-regular text-xl"></i></x-slot>
                        </x-input>
                    </div>

                    <x-textarea name="description" label="Deskripsi Kategori"
                        placeholder="Tambahkan penjelasan tentang kategori ini (opsional)" :value="old('description', $productCategory->description)"
                        rows="4" />
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-end gap-3 mt-8">
                    <a href="{{ route('product-categories.index') }}"
                        class="px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-slate-900 transition-colors">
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
