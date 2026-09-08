<x-layouts.app title="Manajemen Kategori Produk - IndriHub">

    <div class="max-w-full mx-auto pb-6 flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-box-3-core-regular text-violet-600"></i>
                    Master Kategori Marketplace
                </h1>
                <p class="text-sm text-slate-500">Kelola master kategori marketplace secara independen.</p>
            </div>
            @can('create-product-category')
                <div>
                    <a href="{{ route('product-categories.create') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-add-core-regular text-lg"></i>
                        Tambah Kategori
                    </a>
                </div>
            @endcan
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
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <!-- Search Form -->
                <form action="{{ route('product-categories.index') }}" method="GET" class="w-full sm:w-80">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="Cari kode, nama...">

                        <!-- Keep sort params when searching -->
                        <input type="hidden" name="sort" value="{{ request('sort', 'code') }}">
                        <input type="hidden" name="direction" value="{{ request('direction', 'asc') }}">
                    </div>
                </form>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2 mt-4 sm:mt-0">
                    @can('import-product-category')
                        <a href="{{ route('product-categories.template') }}"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-download-core-regular text-lg"></i>
                            Download Template
                        </a>
                        <button type="button" onclick="document.getElementById('import-file-input').click();"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-upload-core-regular text-lg"></i>
                            Import Excel
                        </button>

                        <form id="import-form" action="{{ route('product-categories.import') }}" method="POST"
                            enctype="multipart/form-data" class="hidden">
                            @csrf
                            <input type="file" id="import-file-input" name="file" accept=".xlsx,.xls,.csv"
                                onchange="if(this.value) document.getElementById('import-form').submit();">
                        </form>
                    @endcan
                    @can('export-product-category')
                        <a href="{{ route('product-categories.export', request()->query()) }}"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-download-2-core-regular text-lg"></i>
                            Export Excel
                        </a>
                    @endcan
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-500 bg-slate-50 border-b border-slate-100 uppercase">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="code" label="Kode Kategori" /></th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="name" label="Kategori Marketplace" /></th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="description" label="Deskripsi" /></th>
                            @canany(['edit-product-category', 'delete-product-category'])
                                <th scope="col" class="px-4 py-3 text-right font-medium">Aksi</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $category)
                            <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                <td class="px-4 py-3">
                                    <span class="font-semibold text-slate-700">{{ $category->code }}</span>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $category->name }}
                                </td>
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $category->description ?? '-' }}
                                </td>
                                @canany(['edit-product-category', 'delete-product-category'])
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @can('edit-product-category')
                                                <a href="{{ route('product-categories.edit', $category->id) }}"
                                                    class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                    title="Edit">
                                                    <i class="mgc mgc-edit-core-regular text-lg"></i>
                                                </a>
                                            @endcan

                                            @can('delete-product-category')
                                                <form action="{{ route('product-categories.destroy', $category->id) }}"
                                                    method="POST" class="inline-block"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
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
                            <tr class="bg-white">
                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="mgc mgc-ghost-core-regular text-4xl mb-3 text-slate-300"></i>
                                        <p>Tidak ada data kategori yang ditemukan.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $categories->firstItem() ?? 0 }}</span>
                    sampai <span class="font-bold text-slate-700">{{ $categories->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-slate-700">{{ $categories->total() }}</span> data
                </div>
                @if ($categories->hasPages())
                    <div>
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-layouts.app>
