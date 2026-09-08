@php
    $hideSidebar = auth()->user()->getAllPermissions()->isEmpty();
@endphp
<x-layouts.app title="Profil Saya - IndriHub" :hideSidebar="$hideSidebar">
    <div class="max-w-5xl mx-auto pb-6" x-data="{
        tab: '{{ $errors->has('current_password') || $errors->has('password') ? 'password' : 'profile' }}'
    }">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Profil Saya</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola informasi pribadi dan keamanan akun Anda.</p>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-lg flex items-start gap-3 border border-emerald-100">
                <i class="mgc mgc-check-circle-core-regular text-xl mt-0.5"></i>
                <div>
                    <h3 class="font-bold text-sm">Berhasil</h3>
                    <p class="text-sm mt-1">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            <!-- Tabs Navigation -->
            <div class="flex items-center border-b border-slate-200 px-6 gap-6">
                <button type="button" @click="tab = 'profile'"
                    :class="tab === 'profile' ? 'text-blue-600 border-blue-600 font-semibold' :
                        'text-slate-500 border-transparent hover:text-slate-700 hover:border-slate-300'"
                    class="py-4 text-sm transition-colors border-b-2 focus:outline-none flex items-center gap-2">
                    <i class="mgc mgc-user-3-core-regular text-lg"></i>
                    Informasi Pribadi
                </button>
                <button type="button" @click="tab = 'password'"
                    :class="tab === 'password' ? 'text-blue-600 border-blue-600 font-semibold' :
                        'text-slate-500 border-transparent hover:text-slate-700 hover:border-slate-300'"
                    class="py-4 text-sm transition-colors border-b-2 focus:outline-none flex items-center gap-2">
                    <i class="mgc mgc-lock-core-regular text-lg"></i>
                    Ubah Password
                </button>
            </div>

            <div class="p-6">
                <!-- Tab: Informasi Pribadi -->
                <div x-show="tab === 'profile'" x-cloak>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 mb-6">
                            <!-- Nama Lengkap -->
                            <div>
                                <x-input name="name" label="Nama Lengkap" :value="old('name', $user->name)" required />
                            </div>

                            <!-- Username -->
                            <div>
                                <x-input name="username" label="Username" :value="old('username', $user->username)" required />
                            </div>

                            <!-- Email -->
                            <div>
                                <x-input type="email" name="email" label="Email" :value="old('email', $user->email)" required />
                            </div>

                            <!-- Nomor Telepon -->
                            <div>
                                <x-input name="phone_number" label="Nomor Telepon" :value="old('phone_number', $user->phone_number)"
                                    placeholder="Contoh: 08123456789" />
                            </div>

                            <!-- Alamat -->
                            <div class="md:col-span-2">
                                <x-textarea name="address" label="Alamat"
                                    rows="3">{{ old('address', $user->address) }}</x-textarea>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-button class="w-auto">Simpan Perubahan</x-button>
                        </div>
                    </form>
                </div>

                <!-- Tab: Ubah Password -->
                <div x-show="tab === 'password'" x-cloak>
                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-2 mb-6">
                            <!-- Password Lama -->
                            <x-input type="password" name="current_password" label="Password Lama" required />

                            <hr class="border-slate-100 my-4">

                            <!-- Password Baru -->
                            <x-input type="password" name="password" label="Password Baru" required />

                            <!-- Konfirmasi Password Baru -->
                            <x-input type="password" name="password_confirmation" label="Konfirmasi Password Baru"
                                required />
                        </div>

                        <div class="flex items-center gap-3">
                            <x-button class="w-auto flex items-center justify-center gap-2">
                                <i class="mgc mgc-lock-close-line text-lg"></i>
                                Perbarui Password
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
