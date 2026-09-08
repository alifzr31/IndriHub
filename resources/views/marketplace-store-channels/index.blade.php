<x-layouts.app title="Master Toko - IndriHub">

    <div class="max-w-full mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-shop-core-regular text-violet-600"></i>
                    Master Toko
                </h1>
                <p class="text-sm text-slate-500">Kelola master toko marketplace.</p>
            </div>
            @can('create-store-channel')
                <div>
                    <a href="{{ route('marketplace-store-channels.create') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-add-core-regular text-lg"></i>
                        Tambah Toko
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
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex-1 flex flex-col">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <!-- Search Form -->
                <form action="{{ route('marketplace-store-channels.index') }}" method="GET" class="w-full sm:w-80">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="Cari nama toko...">

                        <!-- Keep sort params when searching -->
                        <input type="hidden" name="sort" value="{{ request('sort', 'created_at') }}">
                        <input type="hidden" name="direction" value="{{ request('direction', 'desc') }}">
                    </div>
                </form>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2 mt-4 sm:mt-0">
                    @can('import-store-channel')
                        <a href="{{ route('marketplace-store-channels.template') }}"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-download-core-regular text-lg"></i>
                            Download Template
                        </a>
                        <button type="button" onclick="document.getElementById('import-file-input').click();"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-upload-core-regular text-lg"></i>
                            Import Excel
                        </button>

                        <form id="import-form" action="{{ route('marketplace-store-channels.import') }}" method="POST"
                            enctype="multipart/form-data" class="hidden">
                            @csrf
                            <input type="file" id="import-file-input" name="file" accept=".xlsx,.xls,.csv"
                                onchange="if(this.value) document.getElementById('import-form').submit();">
                        </form>
                    @endcan
                    @can('export-store-channel')
                        <a href="{{ route('marketplace-store-channels.export', request()->query()) }}"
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
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="store_name" label="Nama Toko" /></th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="marketplace_name" label="Marketplace" /></th>
                            <th scope="col" class="px-4 py-3 font-medium"><x-table.sort-header field="description" label="Deskripsi" /></th>
                            @canany(['edit-store-channel', 'delete-store-channel'])
                                <th scope="col" class="px-4 py-3 text-right font-medium">Aksi</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($stores as $store)
                            <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                <td class="px-4 py-3">
                                    <span class="font-semibold text-slate-700">{{ $store->store_name }}</span>
                                    @if ($store->marketplace_store_url)
                                        <div class="mt-1">
                                            <a href="{{ $store->marketplace_store_url }}" target="_blank"
                                                class="text-xs text-blue-600 hover:underline">
                                                <i class="mgc mgc-external-link-core-regular"></i> Buka Link
                                            </a>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $store->marketplace_name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $store->description ?? '-' }}
                                </td>
                                @canany(['edit-store-channel', 'delete-store-channel'])
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @can('edit-store-channel')
                                                <a href="{{ route('marketplace-store-channels.edit', $store->id) }}"
                                                    class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                    title="Edit">
                                                    <i class="mgc mgc-edit-core-regular text-lg"></i>
                                                </a>
                                            @endcan

                                            @can('delete-store-channel')
                                                <form action="{{ route('marketplace-store-channels.destroy', $store->id) }}"
                                                    method="POST" class="inline-block"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus toko ini?');">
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
                                        <p>Tidak ada data toko yang ditemukan.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $stores->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-700">{{ $stores->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $stores->total() }}</span> data
                </div>
                @if ($stores->hasPages())
                    <div>
                        {{ $stores->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-layouts.app>
