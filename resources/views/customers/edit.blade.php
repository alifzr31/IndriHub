<x-layouts.app title="Edit Konsumen - IndriHub">

    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('customers.index') }}"
                class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 font-medium text-sm transition-all duration-150 ease-out mb-4">
                <i class="mgc mgc-arrow-left-core-regular text-lg"></i>
                Kembali ke Data Konsumen
            </a>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Edit Konsumen</h1>
            <p class="text-sm text-slate-500">Ubah detail informasi konsumen di bawah ini.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Name -->
                    <x-input name="name" label="Nama Lengkap" placeholder="Contoh: Budi Santoso"
                        value="{{ old('name', $customer->name) }}" required>
                        <x-slot name="icon"><i class="mgc mgc-user-3-core-regular text-xl"></i></x-slot>
                    </x-input>

                    <!-- Name -->
                    <x-input name="phone_number" label="No. Handphone/Whatsapp" placeholder="Contoh: 081234567890"
                        value="{{ old('phone_number', $customer->phone_number) }}">
                        <x-slot:icon>
                            <i class="mgc mgc-phone-core-regular text-xl"></i>
                        </x-slot:icon>
                    </x-input>

                </div>

                {{-- Address --}}
                <div class="mb-6">
                    <x-textarea name="address" label="Alamat Lengkap"
                        placeholder="Contoh: Contoh: Jl. Wastukencana No. 123, Babakan Ciamis, Sumur Bandung, Kota Bandung, Jawa Barat 40117">
                        <x-slot:icon>
                            <i class="mgc mgc-location-core-regular text-xl"></i>
                        </x-slot:icon>
                        {{ old('address', $customer->address) }}
                    </x-textarea>
                </div>

                {{-- Description --}}
                <div class="mb-6">
                    <x-textarea name="description" label="Keterangan" placeholder="Contoh: Pelanggan offline">
                        <x-slot:icon>
                            <i class="mgc mgc-align-left-core-regular text-xl"></i>
                        </x-slot:icon>
                        {{ old('description', $customer->description) }}
                    </x-textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('customers.index') }}"
                        class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 rounded-lg transition-all duration-150 ease-out">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 active:scale-95 rounded-lg transition-all duration-150 ease-out shadow-sm">
                        Simpan Konsumen
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-layouts.app>
