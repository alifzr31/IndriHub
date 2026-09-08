<x-layouts.app title="Edit Campaign - IndriHub">
    <div class="max-w-4xl mx-auto pb-6">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('campaigns.index') }}"
                class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                <i class="mgc mgc-arrow-left-core-regular text-2xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Campaign</h1>
                <p class="text-sm text-slate-500">Ubah informasi event/campaign promo.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <form method="POST" action="{{ route('campaigns.update', $campaign->id) }}">
                @csrf
                @method('PUT')
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">

                        <!-- Nama Campaign -->
                        <div class="md:col-span-2">
                            <x-input name="name" label="Nama Campaign / Event"
                                value="{{ old('name', $campaign->name) }}"
                                placeholder="Contoh: Promo Gajian 25 - 31 Mei" required />
                        </div>

                        <!-- Channel Toko -->
                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-medium text-gray-900">
                                Channel Toko <span class="text-red-500 ml-0.5">*</span>
                            </label>
                            <div class="relative" id="channel-typeahead-container">
                                <input type="text" id="channel_search" autocomplete="off" required
                                    class="border bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Ketik nama toko...">
                                <input type="hidden" name="marketplace_store_channel_id"
                                    id="marketplace_store_channel_id" required
                                    value="{{ old('marketplace_store_channel_id', $campaign->marketplace_store_channel_id) }}">

                                <div id="channel-dropdown"
                                    class="hidden absolute z-50 w-full mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                </div>
                            </div>
                            @error('marketplace_store_channel_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipe Event -->
                        <x-select name="type" label="Tipe Event" required>
                            <option value="" disabled {{ old('type', $campaign->type) ? '' : 'selected' }}>Pilih
                                Tipe Event</option>
                            @foreach (\App\Enums\CampaignType::cases() as $case)
                                <option value="{{ $case->value }}" {{ old('type', $campaign->type?->value ?? $campaign->type) === $case->value ? 'selected' : '' }}>{{ $case->label() }}</option>
                            @endforeach
                        </x-select>

                        <!-- Tanggal Mulai -->
                        <x-input type="datetime-local" name="start_date" label="Tanggal & Waktu Mulai"
                            value="{{ old('start_date', date('Y-m-d\TH:i', strtotime($campaign->start_date))) }}"
                            required />

                        <!-- Tanggal Selesai -->
                        <x-input type="datetime-local" name="end_date" label="Tanggal & Waktu Selesai"
                            value="{{ old('end_date', date('Y-m-d\TH:i', strtotime($campaign->end_date))) }}"
                            required />

                        <!-- Batas Import / Pendaftaran -->
                        <div class="md:col-span-2">
                            <x-input type="date" name="import_deadline" label="Batas Import Excel (Opsional)"
                                value="{{ old('import_deadline', $campaign->import_deadline ? date('Y-m-d', strtotime($campaign->import_deadline)) : '') }}" />
                        </div>

                    </div>
                </div>

                <!-- Footer / Action Buttons -->
                <div
                    class="px-6 py-4 bg-gray-50 border-t border-slate-200 flex items-center justify-end gap-3 rounded-b-2xl">
                    <a href="{{ route('campaigns.index') }}"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-gray-200 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @push('scripts')
        <script>
            const allChannels = @json($channels);

            document.addEventListener('DOMContentLoaded', () => {
                const chanInput = document.getElementById('channel_search');
                const chanDropdown = document.getElementById('channel-dropdown');
                const chanHiddenId = document.getElementById('marketplace_store_channel_id');

                if (chanHiddenId.value) {
                    const initChan = allChannels.find(c => c.id == chanHiddenId.value);
                    if (initChan) chanInput.value = initChan.store_name + (initChan.marketplace_name ? ' ' + initChan
                        .marketplace_name : '');
                }

                chanInput.addEventListener('input', function() {
                    const query = this.value.trim().toLowerCase();
                    chanHiddenId.value = '';

                    if (query.length < 1) {
                        chanDropdown.classList.add('hidden');
                        return;
                    }

                    const filtered = allChannels.filter(c =>
                        (c.store_name && c.store_name.toLowerCase().includes(query)) ||
                        (c.marketplace_name && c.marketplace_name.toLowerCase().includes(query))
                    ).slice(0, 20);

                    chanDropdown.innerHTML = '';
                    if (filtered.length === 0) {
                        chanDropdown.innerHTML =
                            '<div class="p-3 text-sm text-slate-500 text-center">Toko tidak ditemukan.</div>';
                    } else {
                        filtered.forEach(c => {
                            const div = document.createElement('div');
                            const displayName = c.store_name + (c.marketplace_name ? ' ' + c
                                .marketplace_name : '');
                            div.className =
                                'p-3 cursor-pointer hover:bg-slate-50 border-b border-slate-50 last:border-0 text-sm transition-colors';
                            div.innerHTML =
                                `<div class="font-medium text-slate-800">${displayName}</div>`;

                            div.onclick = function() {
                                chanInput.value = displayName;
                                chanHiddenId.value = c.id;
                                chanDropdown.classList.add('hidden');
                            };

                            chanDropdown.appendChild(div);
                        });
                    }
                    chanDropdown.classList.remove('hidden');
                });

                chanInput.addEventListener('focus', function() {
                    if (this.value.trim().length >= 1) chanInput.dispatchEvent(new Event('input'));
                });

                document.addEventListener('click', function(e) {
                    if (!document.getElementById('channel-typeahead-container').contains(e.target)) {
                        chanDropdown.classList.add('hidden');
                    }
                });
            });
        </script>
    @endpush
</x-layouts.app>
