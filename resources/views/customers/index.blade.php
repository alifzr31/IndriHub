<x-layouts.app title="Database Konsumen - IndriHub">

    <div class="max-w-full mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-group-3-core-regular text-blue-600"></i>
                    Data Konsumen
                </h1>
                <p class="text-sm text-slate-500">Kelola data konsumen dan histori follow up.</p>
            </div>
            @can('create-customer')
                <div>
                    <a href="{{ route('customers.create') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-add-core-regular text-lg"></i>
                        Tambah Konsumen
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
                <form action="{{ route('customers.index') }}" method="GET" class="w-full sm:w-80">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="Cari nama atau no HP...">
                        <!-- Keep existing sort params -->
                        @if (request()->has('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                            <input type="hidden" name="direction" value="{{ request('direction') }}">
                        @endif
                    </div>
                </form>

                <!-- Action Buttons -->
                @can('import-customer')
                    <div class="flex items-center gap-2">
                        <a href="{{ route('customers.template') }}"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-download-core-regular text-lg"></i>
                            Download Template
                        </a>
                        <button type="button" onclick="document.getElementById('import-file-input').click();"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                            <i class="mgc mgc-upload-core-regular text-lg"></i>
                            Import Excel
                        </button>

                        <form id="import-form" action="{{ route('customers.import') }}" method="POST"
                            enctype="multipart/form-data" class="hidden">
                            @csrf
                            <input type="file" id="import-file-input" name="file" accept=".xlsx,.xls,.csv"
                                onchange="if(this.value) document.getElementById('import-form').submit();" class="hidden">
                        </form>
                    </div>
                @endcan
            </div>

            <!-- Table -->
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-200 text-sm text-left text-slate-600">
                    <thead
                        class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="name" label="Nama Lengkap" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="phone_number" label="No. Handphone/Whatsapp" /></th>
                            <th scope="col" class="px-4 py-3">Alamat Lengkap</th>
                            @canany(['edit-customer', 'delete-customer'])
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($customers as $customer)
                            <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                <th scope="row" class="px-4 py-3 font-medium text-slate-800 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs shrink-0">
                                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                                        </div>
                                        <span>{{ $customer->name }}</span>
                                    </div>
                                </th>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($customer->phone_number)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone_number) }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 transition-colors">
                                            <i class="mgc mgc-whatsapp-core-regular text-lg"></i>
                                            {{ $customer->phone_number }}
                                        </a>
                                    @else
                                        <span class="text-slate-400 italic text-xs">Belum ada nomor</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-500">{{ $customer->address }}</td>
                                @canany(['edit-customer', 'delete-customer'])
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @can('edit-customer')
                                                <a href="{{ route('customers.edit', $customer->id) }}"
                                                    class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                    title="Edit">
                                                    <i class="mgc mgc-edit-core-regular text-lg"></i>
                                                </a>
                                            @endcan
                                            @can('delete-customer')
                                                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                                                    class="inline-block"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus konsumen ini?');">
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
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="mgc mgc-sad-core-regular text-4xl mb-3 text-slate-300"></i>
                                        <p>Data konsumen tidak ditemukan.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $customers->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-700">{{ $customers->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $customers->total() }}</span> data
                </div>
                @if ($customers->hasPages())
                    <div>
                        {{ $customers->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    </div>
</x-layouts.app>
