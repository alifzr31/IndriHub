<x-layouts.app title="Follow Up Konsumen - IndriHub">

    <div class="max-w-full mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-chat-3-core-regular text-emerald-600"></i>
                    Follow Up Konsumen
                </h1>
                <p class="text-sm text-slate-500">Catat dan pantau histori follow up pelanggan Anda.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-lg bg-emerald-50 p-4 border border-emerald-200">
                <i class="mgc mgc-check-circle-core-regular text-emerald-500 text-xl shrink-0"></i>
                <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <div class="text-sm text-red-700 font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Split Screen Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Left Side: Form Create Follow Up -->
            @can('create-follow-up')
                <div class="lg:col-span-4 flex flex-col gap-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="bg-blue-500 p-4">
                            <h2 class="text-white font-semibold flex items-center gap-2">
                                <i class="mgc mgc-edit-core-regular text-lg"></i>
                                Catat Follow Up Baru
                            </h2>
                        </div>
                        <div class="p-5">
                            <form action="{{ route('follow-ups.store') }}" method="POST">
                                @csrf

                                <!-- Nama Konsumen (Typeahead) -->
                                <div class="mb-4">
                                    <label class="block mb-1.5 text-sm font-medium text-slate-700">Nama Konsumen <span
                                            class="text-red-500">*</span></label>
                                    <div class="relative" id="typeahead-container">
                                        <input type="text" id="typeahead-input"
                                            class="block w-full rounded-lg border-slate-200 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm"
                                            placeholder="Cari nama konsumen..." autocomplete="off" required>
                                        <input type="hidden" name="customer_id" id="customer-id" required>

                                        <div id="typeahead-dropdown"
                                            class="absolute z-10 hidden bg-white shadow-lg rounded-lg border border-slate-100 w-full mt-1 max-h-48 overflow-y-auto">
                                            <!-- Options will be injected here -->
                                        </div>
                                    </div>
                                </div>

                                <!-- No HP / WA -->
                                <x-input type="tel" id="phone-input" name="phone_number" placeholder="Contoh: 08123456789" readonly
                                    class="bg-slate-50 text-slate-500 shadow-sm border-slate-200">
                                    <x-slot:label>
                                        No HP / WA <span class="text-slate-400 font-normal text-xs">(Otomatis terisi)</span>
                                    </x-slot:label>
                                </x-input>

                                <!-- Tanggal Follow Up -->
                                <x-input type="datetime-local" name="follow_up_date" label="Tanggal Follow Up"
                                    value="{{ date('Y-m-d\TH:i') }}" required class="shadow-sm border-slate-200" />

                                <!-- Status -->
                                <x-select name="status" label="Status" required class="shadow-sm border-slate-200">
                                    <option value="" disabled selected hidden>Pilih Status</option>
                                    @foreach (\App\Enums\FollowUpStatus::cases() as $case)
                                        <option value="{{ $case->value }}">{{ $case->label() }}</option>
                                    @endforeach
                                </x-select>

                                <!-- Permintaan Barang -->
                                <x-input name="item_request" label="Permintaan Barang" placeholder="Misal: Paket Skincare"
                                    class="shadow-sm border-slate-200" />

                                <!-- Keterangan -->
                                <x-textarea name="notes" label="Keterangan / Hasil Chat" rows="3"
                                    placeholder="Catatan percakapan..." class="shadow-sm border-slate-200"></x-textarea>

                                <button type="submit"
                                    class="w-full flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out shadow-sm">
                                    <i class="mgc mgc-save-core-regular text-lg"></i>
                                    Simpan Follow Up
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            <!-- Right Side: Table Histori -->
            <div class="@can('create-follow-up') lg:col-span-8 @else lg:col-span-12 @endcan flex flex-col gap-6">
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden h-full flex flex-col">

                    <!-- Toolbar -->
                    <div
                        class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <i class="mgc mgc-time-core-regular"></i>
                            Histori Follow Up
                        </h2>

                        <!-- Search Form -->
                        <form action="{{ route('follow-ups.index') }}" method="GET" class="w-full sm:w-64">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 shadow-sm"
                                    placeholder="Cari histori...">
                            </div>
                        </form>
                    </div>

                    <!-- Table -->
                    <div class="relative overflow-x-auto flex-1">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead
                                class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                                <tr>
                                    <th scope="col" class="px-4 py-3"><x-table.sort-header field="follow_up_date" label="Tanggal" /></th>
                                    <th scope="col" class="px-4 py-3">Konsumen</th>
                                    <th scope="col" class="px-4 py-3"><x-table.sort-header field="item_request" label="Permintaan" /></th>
                                    <th scope="col" class="px-4 py-3"><x-table.sort-header field="status" label="Status" /></th>
                                    @canany(['edit-follow-up', 'delete-follow-up'])
                                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($followUps as $item)
                                    <tr class="bg-white hover:bg-slate-50/50 transition-colors">
                                        <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                            {{ \Carbon\Carbon::parse($item->follow_up_date)->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-slate-800">{{ $item->customer->name ?? '-' }}
                                            </div>
                                            @if (optional($item->customer)->phone_number)
                                                <div class="text-xs text-slate-500 mt-0.5">
                                                    {{ $item->customer->phone_number }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-slate-600">
                                            {{ $item->item_request ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-{{ $item->status->color() }}-50 text-{{ $item->status->color() }}-600">
                                                {{ $item->status->label() }}
                                            </span>
                                        </td>
                                        @canany(['edit-follow-up', 'delete-follow-up'])
                                            <td class="px-4 py-3 text-right">
                                                <div class="flex items-center justify-end gap-2">
                                                    @can('edit-follow-up')
                                                        @if (!in_array($item->status, [\App\Enums\FollowUpStatus::CLOSED, \App\Enums\FollowUpStatus::FOLLOWED_UP]))
                                                            <form action="{{ route('follow-ups.mark-done', $item->id) }}"
                                                                method="POST" class="inline-block">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit"
                                                                    class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                                    title="Tandai Sudah Follow Up">
                                                                    <i class="mgc mgc-check-core-regular text-lg"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endcan
                                                    @can('delete-follow-up')
                                                        <form action="{{ route('follow-ups.destroy', $item->id) }}"
                                                            method="POST" class="inline-block"
                                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">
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
                                    <tr>
                                        <td colspan="5" class="px-4 py-12 text-center text-slate-500">
                                            <div class="flex flex-col items-center justify-center">
                                                <i
                                                    class="mgc mgc-folder-open-core-regular text-4xl mb-3 text-slate-300"></i>
                                                <p>Belum ada histori follow up.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $followUps->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-700">{{ $followUps->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $followUps->total() }}</span> data
                </div>
                @if ($followUps->hasPages())
                    <div>
                        {{ $followUps->links() }}
                    </div>
                @endif
            </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Script for Vanilla JS Typeahead -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('typeahead-input');
            const dropdown = document.getElementById('typeahead-dropdown');
            const hiddenId = document.getElementById('customer-id');
            const phoneInput = document.getElementById('phone-input');
            const container = document.getElementById('typeahead-container');
            let timeout = null;

            input.addEventListener('input', function() {
                clearTimeout(timeout);
                const query = this.value.trim();

                // Reset hidden values if input is cleared
                if (query.length === 0) {
                    hiddenId.value = '';
                    phoneInput.value = '';
                }

                if (query.length < 2) {
                    dropdown.classList.add('hidden');
                    return;
                }

                timeout = setTimeout(() => {
                    dropdown.classList.remove('hidden');
                    dropdown.innerHTML =
                        '<div class="p-3 text-sm text-slate-500 text-center flex items-center justify-center gap-2"><i class="mgc mgc-loading-3-core-regular animate-spin text-lg"></i> Mencari...</div>';

                    fetch(`/customers/search?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            dropdown.innerHTML = '';
                            if (data.length === 0) {
                                dropdown.innerHTML =
                                    '<div class="p-3 text-sm text-slate-500 text-center">Tidak ditemukan.</div>';
                            } else {
                                data.forEach(item => {
                                    const div = document.createElement('div');
                                    div.className =
                                        'p-3 cursor-pointer hover:bg-slate-50 border-b border-slate-50 last:border-0 text-sm transition-colors';

                                    const nameDiv = document.createElement('div');
                                    nameDiv.className = 'font-medium text-slate-800';
                                    nameDiv.textContent = item.name;
                                    div.appendChild(nameDiv);

                                    if (item.phone_number) {
                                        const phoneDiv = document.createElement('div');
                                        phoneDiv.className =
                                            'text-xs text-slate-500 mt-0.5';
                                        phoneDiv.textContent = item.phone_number;
                                        div.appendChild(phoneDiv);
                                    }

                                    div.onclick = function() {
                                        input.value = item.name;
                                        hiddenId.value = item.id;
                                        if (item.phone_number) phoneInput.value =
                                            item.phone_number;
                                        dropdown.classList.add('hidden');
                                    };

                                    dropdown.appendChild(div);
                                });
                            }
                        })
                        .catch(err => {
                            dropdown.innerHTML =
                                '<div class="p-3 text-sm text-red-500 text-center">Terjadi kesalahan jaringan.</div>';
                        });
                }, 300);
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!container.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        });
    </script>
</x-layouts.app>
