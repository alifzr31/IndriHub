<x-layouts.app title="Tambah Role - IndriHub">

    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('roles.index') }}"
                class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 font-medium text-sm transition-all duration-150 ease-out mb-4">
                <i class="mgc mgc-arrow-left-core-regular text-lg"></i>
                Kembali ke Manajemen Role
            </a>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Tambah Role Baru</h1>
            <p class="text-sm text-slate-500">Tentukan nama peran dan pilih daftar hak akses yang diizinkan.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                <div class="mb-8 max-w-md">
                    <!-- Role Name -->
                    <x-input name="name" label="Nama Role" placeholder="Masukkan nama role (cth: Kasir, Gudang)"
                        value="{{ old('name') }}" required>
                        <x-slot name="icon"><i class="mgc mgc-safe-lock-core-regular text-xl"></i></x-slot>
                    </x-input>
                </div>

                <hr class="border-slate-100 my-8">

                <!-- Permissions Selection -->
                @if ($permissions->count() > 0)
                    <div class="mb-8">
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700">Daftar Hak Akses
                                (Permissions)</label>
                            <p class="text-xs text-slate-500 mt-1">Pilih satu atau lebih fitur yang dapat diakses oleh
                                peran ini.</p>
                        </div>

                        <!-- Grid Checkboxes for Permissions -->
                        @php
                            $groupedPermissions = collect($permissions)->groupBy(function($perm) {
                                return \App\Helpers\PermissionHelper::getGroup($perm->name);
                            });
                        @endphp
                        
                        <div class="space-y-5">
                            @foreach ($groupedPermissions as $group => $perms)
                                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                                    <div class="bg-slate-50 border-b border-slate-200 px-4 py-3">
                                        <h3 class="text-sm font-semibold text-slate-800">{{ $group }}</h3>
                                    </div>
                                    <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                        @foreach ($perms as $permission)
                                            <label
                                                class="relative flex cursor-pointer rounded-lg border border-slate-200 p-3 shadow-sm focus:outline-none has-[:checked]:ring-2 has-[:checked]:ring-blue-500 has-[:checked]:bg-blue-50/50 transition-all duration-150 ease-out hover:bg-slate-50">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                                    class="sr-only peer"
                                                    {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
                                                <span class="flex flex-1 items-center">
                                                    <span class="block text-sm font-medium text-slate-700 peer-checked:text-blue-700">{{ \App\Helpers\PermissionHelper::getLabel($permission->name) }}</span>
                                                </span>
                                                <i class="mgc mgc-check-circle-core-solid text-blue-600 text-lg hidden peer-checked:block absolute right-3 top-3"></i>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('permissions')
                            <span class="text-xs text-red-500 mt-2 block">{{ $message }}</span>
                        @enderror
                    </div>
                @else
                    <div
                        class="mb-8 p-4 bg-orange-50 border border-orange-200 rounded-lg text-orange-700 text-sm flex items-center gap-2">
                        <i class="mgc mgc-warning-core-regular text-xl"></i>
                        <span>Belum ada data permission di database. Silakan jalankan seeder permission terlebih
                            dahulu.</span>
                    </div>
                @endif

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('roles.index') }}"
                        class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 rounded-lg transition-all duration-150 ease-out">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 active:scale-95 rounded-lg transition-all duration-150 ease-out shadow-sm">
                        Simpan Role
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-layouts.app>
