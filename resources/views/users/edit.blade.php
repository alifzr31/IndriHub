<x-layouts.app title="Edit User - IndriHub">

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('users.index') }}"
                class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 font-medium text-sm transition-all duration-150 ease-out mb-4">
                <i class="mgc mgc-arrow-left-core-regular text-lg"></i>
                Kembali ke Manajemen User
            </a>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Edit User</h1>
            <p class="text-sm text-slate-500">Ubah detail informasi pengguna di bawah ini.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Name -->
                    <x-input name="name" label="Nama Lengkap" placeholder="Masukkan nama lengkap"
                        value="{{ old('name', $user->name) }}" required>
                        <x-slot name="icon"><i class="mgc mgc-user-3-core-regular text-xl"></i></x-slot>
                    </x-input>

                    <!-- Username -->
                    <x-input name="username" label="Username" placeholder="Masukkan username unik"
                        value="{{ old('username', $user->username) }}" required>
                        <x-slot name="icon"><i class="mgc mgc-fingerprint-core-regular text-xl"></i></x-slot>
                    </x-input>

                    <!-- Email -->
                    <x-input type="email" name="email" label="Alamat Email" placeholder="contoh@indrihub.com"
                        value="{{ old('email', $user->email) }}" required>
                        <x-slot name="icon"><i class="mgc mgc-mail-core-regular text-xl"></i></x-slot>
                    </x-input>

                    <!-- Phone Number -->
                    <x-input type="tel" name="phone_number" label="Nomor HP" placeholder="08xxxxxxxxxx"
                        value="{{ old('phone_number', $user->phone_number) }}">
                        <x-slot name="icon"><i class="mgc mgc-phone-core-regular text-xl"></i></x-slot>
                    </x-input>
                </div>

                <!-- Address -->
                <div class="mb-6">
                    <x-textarea name="address" label="Alamat" placeholder="Masukkan alamat lengkap">
                        <x-slot name="icon"><i class="mgc mgc-location-core-regular text-xl"></i></x-slot>
                        {{ old('address', $user->address) }}
                    </x-textarea>
                </div>

                <hr class="border-slate-100 my-8">

                <div class="mb-6">
                    <h3 class="text-sm font-bold text-slate-800">Ubah Password <span
                            class="text-slate-400 font-normal">(Kosongkan jika tidak ingin mengubah password)</span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Password -->
                    <x-input type="password" name="password" label="Password Baru" placeholder="Minimal 8 karakter">
                        <x-slot name="icon"><i class="mgc mgc-lock-core-regular text-xl"></i></x-slot>
                    </x-input>

                    <!-- Confirm Password -->
                    <x-input type="password" name="password_confirmation" label="Konfirmasi Password Baru"
                        placeholder="Ulangi password">
                        <x-slot name="icon"><i class="mgc mgc-lock-core-regular text-xl"></i></x-slot>
                    </x-input>
                </div>

                <!-- Role Selection -->
                @if (count($roles) > 0)
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Pilih Role Akses</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach ($roles as $role)
                                <label
                                    class="relative flex cursor-pointer rounded-lg bg-white p-4 shadow-sm focus:outline-none ring-1 ring-inset ring-slate-200 has-[:checked]:ring-2 has-[:checked]:ring-blue-500 has-[:checked]:bg-blue-50/30 transition-all duration-150 ease-out">
                                    <input type="radio" name="role" value="{{ $role }}"
                                        class="sr-only peer" {{ old('role', $userRole) == $role ? 'checked' : '' }}>
                                    <span class="flex flex-1">
                                        <span class="flex flex-col">
                                            <span
                                                class="block text-sm font-medium text-slate-900 capitalize">{{ $role }}</span>
                                        </span>
                                    </span>
                                    <i
                                        class="mgc mgc-check-circle-core-solid text-blue-600 text-xl hidden peer-checked:block absolute right-4 top-4"></i>
                                </label>
                            @endforeach
                        </div>
                        @error('role')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('users.index') }}"
                        class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 rounded-lg transition-all duration-150 ease-out">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 active:scale-95 rounded-lg transition-all duration-150 ease-out shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</x-layouts.app>
