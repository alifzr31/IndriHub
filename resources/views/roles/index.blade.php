<x-layouts.app title="Manajemen Role - IndriHub">

    <div class="max-w-full mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-shield-core-regular text-amber-500"></i>
                    Manajemen Role User
                </h1>
                <p class="text-sm text-slate-500">Kelola peran dan daftar hak akses untuk pengguna sistem.</p>
            </div>
            @can('create-role')
                <div>
                    <a href="{{ route('roles.create') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-add-core-regular text-lg"></i>
                        Tambah Role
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
                <form action="{{ route('roles.index') }}" method="GET" class="w-full sm:w-80">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="Cari nama role...">
                        @if (request()->has('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                            <input type="hidden" name="direction" value="{{ request('direction') }}">
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[600px] text-sm text-left text-slate-600">
                    <thead
                        class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="name" label="Nama Role" /></th>
                            <th scope="col" class="px-4 py-3">Total Permissions</th>
                            <th scope="col" class="px-4 py-3">Daftar Hak Akses</th>
                            @canany(['edit-role', 'delete-role'])
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($roles as $role)
                            <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                <th scope="row" class="px-4 py-3 font-medium text-slate-800 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <i class="mgc mgc-safe-lock-core-regular text-blue-500 text-lg"></i>
                                        <span class="capitalize">{{ $role->name }}</span>
                                    </div>
                                </th>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700">
                                        {{ $role->permissions->count() }} izin
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse ($role->permissions->take(3) as $permission)
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                                {{ \App\Helpers\PermissionHelper::getFullLabel($permission->name) }}
                                            </span>
                                        @empty
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-medium bg-slate-50 text-slate-600 border border-slate-200">
                                                Tidak ada hak akses
                                            </span>
                                        @endforelse
                                        @if ($role->permissions->count() > 3)
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-medium bg-slate-50 text-slate-600 border border-slate-200">
                                                +{{ $role->permissions->count() - 3 }} lainnya
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                @canany(['edit-role', 'delete-role'])
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @can('edit-role')
                                                <a href="{{ route('roles.edit', $role->id) }}"
                                                    class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                    title="Edit">
                                                    <i class="mgc mgc-edit-core-regular text-lg"></i>
                                                </a>
                                            @endcan
                                            @can('delete-role')
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                                    class="inline-block"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini?');">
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
                                <td colspan="{{ auth()->user() &&auth()->user()->canany(['edit-role', 'delete-role'])? 4: 3 }}"
                                    class="px-4 py-8 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="mgc mgc-sad-core-regular text-4xl mb-3 text-slate-300"></i>
                                        <p>Data role tidak ditemukan.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $roles->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-700">{{ $roles->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $roles->total() }}</span> data
                </div>
                @if ($roles->hasPages())
                    <div>
                        {{ $roles->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
