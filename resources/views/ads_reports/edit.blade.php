<x-layouts.app title="Edit Laporan Iklan - IndriHub">
    <div class="max-w-4xl mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('ads-reports.index') }}"
                class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                <i class="mgc mgc-arrow-left-core-regular text-2xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Laporan Iklan</h1>
                <p class="text-sm text-slate-500">Perbarui informasi laporan performa iklan di bawah ini.</p>
            </div>
        </div>

        @if (session('error'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('ads-reports.update', $adsReport->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Date -->
                        <x-input type="date" name="date" label="Tanggal"
                            value="{{ old('date', \Carbon\Carbon::parse($adsReport->report_date)->format('Y-m-d')) }}"
                            required>
                            <x-slot name="icon"><i class="mgc mgc-calendar-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <!-- Platform -->
                        <x-select name="ads_platform_name" label="Platform" required>
                            <x-slot name="icon"><i class="mgc mgc-target-core-regular text-xl"></i></x-slot>
                            <option selected disabled hidden>Pilih Platform Iklan</option>
                            @foreach (\App\Enums\AdsPlatform::cases() as $platform)
                                <option value="{{ $platform->value }}"
                                    {{ old('ads_platform_name', $adsReport->ads_platform_name->value) == $platform->value ? 'selected' : '' }}>
                                    {{ $platform->label() }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <!-- Campaign Name -->
                    <x-input name="campaign_name" label="Nama Campaign" placeholder="Contoh: Promo Gajian"
                        value="{{ old('campaign_name', $adsReport->campaign_name) }}" required>
                        <x-slot name="icon"><i class="mgc mgc-announcement-core-regular text-xl"></i></x-slot>
                    </x-input>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Cost -->
                        <x-input type="number" name="cost" label="Biaya (Cost)" placeholder="Contoh: 150000"
                            value="{{ old('cost', $adsReport->cost) }}" min="0" required>
                            <x-slot name="icon"><i class="mgc mgc-currency-dollar-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <!-- Revenue -->
                        <x-input type="number" name="revenue" label="Pendapatan (Revenue)"
                            placeholder="Contoh: 1500000" value="{{ old('revenue', $adsReport->revenue) }}"
                            min="0" required>
                            <x-slot name="icon"><i class="mgc mgc-currency-dollar-core-regular text-xl"></i></x-slot>
                        </x-input>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
                    <a href="{{ route('ads-reports.index') }}"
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
