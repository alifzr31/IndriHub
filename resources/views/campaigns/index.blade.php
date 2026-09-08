<x-layouts.app title="Event & Campaign - IndriHub">

    <div class="max-w-full mx-auto pb-6 flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-announcement-core-regular text-orange-500"></i>
                    Event & Campaign
                </h1>
                <p class="text-sm text-slate-500">Kelola event promosi dan produk yang didaftarkan.</p>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" x-data @click="$dispatch('open-calendar')"
                    class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                    <i class="mgc mgc-calendar-core-regular text-lg"></i>
                    Kalender Promo
                </button>
                @can('create-campaign')
                    <a href="{{ route('campaigns.create') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-add-core-regular text-lg"></i>
                        Tambah Campaign
                    </a>
                @endcan
            </div>
        </div>

        <!-- Card Datatable -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col gap-4">
                <!-- Top Row: Search & Bulk Action -->
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                    <!-- Search Input -->
                    <form action="{{ route('campaigns.index') }}" method="GET" class="w-full sm:w-80"
                        x-ref="searchForm">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                placeholder="Cari nama campaign...">

                            <!-- Preserve channel & status param -->
                            <input type="hidden" name="channel" value="{{ request('channel') }}">
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        </div>
                    </form>

                    <!-- Bulk Actions placeholder (hidden by default) -->
                    @can('delete-campaign')
                        <div class="hidden items-center gap-3 animate-fade-in" id="bulk-action-container">
                            <form id="bulk-delete-form" action="{{ route('campaigns.bulk-delete') }}"
                                method="POST" class="hidden">
                                @csrf
                            </form>
                            <button type="button" id="bulk-delete-btn"
                                class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-red-700 transition-all duration-150 ease-out shadow-sm h-[42px] active:scale-95 whitespace-nowrap">
                                <i class="mgc mgc-delete-core-regular text-lg"></i> Hapus Terpilih (<span
                                    id="selected-count">0</span>)
                            </button>
                        </div>
                    @endcan
                </div>

                <!-- Bottom Row: Filter & Action Buttons -->
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                    <!-- Filter Dropdowns -->
                    <div class="flex items-center gap-3 flex-wrap">
                        <form action="{{ route('campaigns.index') }}" method="GET" class="relative flex gap-3 flex-wrap"
                            x-ref="filterForm">
                            <!-- Preserve search param -->
                            <input type="hidden" name="search" value="{{ request('search') }}">

                            <div class="relative">
                                <select name="status" onchange="this.form.submit()"
                                    class="appearance-none bg-white border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-40 px-4 py-2.5 pr-8 font-medium">
                                    <option value="">Semua Status</option>
                                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="Berjalan" {{ request('status') == 'Berjalan' ? 'selected' : '' }}>
                                        Berjalan</option>
                                    <option value="Berakhir" {{ request('status') == 'Berakhir' ? 'selected' : '' }}>
                                        Berakhir</option>
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500">
                                    <i class="mgc mgc-down-core-regular"></i>
                                </div>
                            </div>

                            <div class="relative">
                                <select name="channel" onchange="this.form.submit()"
                                    class="appearance-none bg-white border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-64 px-4 py-2.5 pr-8 font-medium">
                                    <option value="">Semua Channel</option>
                                    @foreach ($channels as $channel)
                                        <option value="{{ $channel->id }}"
                                            {{ request('channel') == $channel->id ? 'selected' : '' }}>
                                            {{ "{$channel->store_name} {$channel->marketplace_name}" }}
                                        </option>
                                    @endforeach
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500">
                                    <i class="mgc mgc-down-core-regular"></i>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Import/Export Actions -->
                    <div class="flex items-center gap-2 flex-wrap">
                        @can('import-campaign')
                            <a href="{{ route('campaigns.template') }}"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out whitespace-nowrap">
                                <i class="mgc mgc-download-core-regular text-lg"></i> Unduh Template
                            </a>

                            <form action="{{ route('campaigns.import') }}" method="POST" enctype="multipart/form-data"
                                class="inline">
                                @csrf
                                <label
                                    class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out cursor-pointer whitespace-nowrap">
                                    <i class="mgc mgc-upload-core-regular text-lg"></i> Import Excel
                                    <input type="file" name="file" class="hidden" accept=".xlsx,.xls,.csv"
                                        onchange="this.form.submit()">
                                </label>
                            </form>
                        @endcan

                        @can('export-campaign')
                            <a href="{{ route('campaigns.export') }}"
                                class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out whitespace-nowrap">
                                <i class="mgc mgc-file-export-core-regular text-lg"></i> Export Excel
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead
                        class="bg-slate-50 text-slate-500 font-semibold text-[11px] uppercase tracking-wider border-b border-slate-200">
                        <tr class="text-left">
                            <th class="px-5 py-4 w-10 text-center">
                                <input type="checkbox" id="selectAllCheckbox"
                                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/50 cursor-pointer transition-all">
                            </th>
                            <th class="px-5 py-4 font-semibold"><x-table.sort-header field="name"
                                    label="Nama Event Campaign" /></th>
                            <th class="px-5 py-4 font-semibold"><x-table.sort-header field="type"
                                    label="Tipe Event" /></th>
                            <th class="px-5 py-4 font-semibold"><x-table.sort-header
                                    field="marketplace_store_channel_id" label="Target Store Channel" /></th>
                            <th class="px-5 py-4 font-semibold"><x-table.sort-header field="start_date"
                                    label="Periode Tanggal" /></th>
                            <th class="px-5 py-4 font-semibold"><x-table.sort-header field="import_deadline"
                                    label="Batas Import" /></th>
                            <th class="px-5 py-4 text-center font-semibold">Total SKU Terdaftar</th>
                            <th class="px-5 py-4 text-center font-semibold">Status Approval</th>
                            <th class="px-5 py-4 text-center font-semibold">Status Berjalan</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($campaigns as $campaign)
                            <tr class="hover:bg-slate-50/70 transition-all duration-200 group">
                                <td class="px-5 py-4 text-center">
                                    <input type="checkbox" value="{{ $campaign->id }}"
                                        class="row-checkbox w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/50 cursor-pointer transition-all">
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 group-hover:scale-110 transition-transform duration-300">
                                            <i class="mgc mgc-announcement-core-regular text-lg"></i>
                                        </div>
                                        <a href="{{ route('campaigns.show', $campaign->id) }}"
                                            class="font-bold text-slate-800 hover:text-orange-600 transition-colors">
                                            {{ $campaign->name }}
                                        </a>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        {{ $campaign->type->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-600/20">
                                        <i class="mgc mgc-store-2-core-regular text-sm"></i>
                                        {{ "{$campaign->marketplaceStoreChannel->store_name} {$campaign->marketplaceStoreChannel->marketplace_name}" }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-[12px] text-slate-600 font-medium">
                                    <div
                                        class="flex items-center gap-2 bg-slate-50 px-2.5 py-1.5 rounded-md border border-slate-100 w-fit">
                                        <i class="mgc mgc-time-core-regular text-slate-400 text-sm"></i>
                                        <span>{{ \Carbon\Carbon::parse($campaign->start_date)->format('d M Y') }}</span>
                                        <i class="mgc mgc-arrow-right-core-regular text-slate-300 text-xs"></i>
                                        <span>{{ \Carbon\Carbon::parse($campaign->end_date)->format('d M Y') }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-[12px]">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-7 h-7 rounded bg-red-50 flex items-center justify-center text-red-500">
                                            <i class="mgc mgc-file-download-core-regular text-base"></i>
                                        </div>
                                        <span
                                            class="font-bold text-red-600">{{ $campaign->import_deadline ? \Carbon\Carbon::parse($campaign->import_deadline)->format('d/m/Y') : '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-[12px] text-slate-600 text-center">
                                    <span
                                        class="font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">{{ $campaign->campaignProducts()->count() }}
                                        SKU</span> Terdaftar
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 bg-{{ $campaign->status->color() }}-50 text-{{ $campaign->status->color() }}-700 text-[11px] font-bold rounded ring-1 ring-inset ring-{{ $campaign->status->color() }}-600/20">{{ $campaign->status->label() }}</span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @php
                                        $now = now();
                                        $start = \Carbon\Carbon::parse($campaign->start_date);
                                        $end = \Carbon\Carbon::parse($campaign->end_date);
                                    @endphp
                                    @if ($campaign->status === \App\Enums\CampaignStatus::APPROVED)
                                        @if ($now->lt($start))
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-50 text-slate-600 text-[11px] font-bold rounded-full ring-1 ring-inset ring-slate-500/20">
                                                <i class="mgc mgc-time-core-regular text-sm"></i> Akan Datang
                                            </span>
                                        @elseif($now->between($start, $end))
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-[11px] font-bold rounded-full ring-1 ring-inset ring-emerald-600/20">
                                                <i class="mgc mgc-play-circle-core-regular text-sm"></i> Berjalan
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-50 text-slate-600 text-[11px] font-bold rounded-full ring-1 ring-inset ring-slate-500/20">
                                                <i class="mgc mgc-calendar-x-core-regular text-sm"></i> Berakhir
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-slate-400 text-[12px] font-medium">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <div
                                        class="flex items-center justify-center gap-2 opacity-80 group-hover:opacity-100 transition-opacity duration-200">
                                        <a href="{{ route('campaigns.show', $campaign->id) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-orange-500 to-[#e87a00] hover:from-orange-600 hover:to-orange-700 text-white text-xs font-bold rounded-lg transition-all duration-200 shadow shadow-orange-500/30 hover:shadow-orange-500/50">
                                            <i class="mgc mgc-folder-2-core-regular text-sm"></i> Kelola SKU <span
                                                class="bg-white/20 px-1.5 py-0.5 rounded-md ml-0.5">{{ $campaign->campaignProducts()->count() }}</span>
                                        </a>
                                        @can('edit-campaign')
                                            <a href="{{ route('campaigns.edit', $campaign->id) }}"
                                                class="inline-flex items-center justify-center w-8 h-8 bg-white border border-slate-200 text-slate-500 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 rounded-lg transition-all duration-200 shadow-sm hover:shadow"
                                                title="Edit">
                                                <i class="mgc mgc-edit-2-core-regular text-[15px]"></i>
                                            </a>
                                        @endcan
                                        @can('delete-campaign')
                                            <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Yakin ingin menghapus campaign ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center w-8 h-8 bg-white border border-slate-200 text-slate-500 hover:text-red-600 hover:border-red-300 hover:bg-red-50 rounded-lg transition-all duration-200 shadow-sm hover:shadow"
                                                    title="Hapus">
                                                    <i class="mgc mgc-delete-2-core-regular text-[15px]"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                            <i class="mgc mgc-announcement-core-regular text-3xl text-slate-400"></i>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-800 mb-1">Belum ada Campaign
                                        </h3>
                                        <p class="text-sm text-slate-500">Data event/campaign promosi akan muncul di
                                            sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div
                class="p-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-sm text-slate-500">
                    Menampilkan <span class="font-bold text-slate-700">{{ $campaigns->firstItem() ?? 0 }}</span>
                    sampai <span class="font-bold text-slate-700">{{ $campaigns->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-slate-700">{{ $campaigns->total() }}</span> data
                </div>
                @if ($campaigns->hasPages())
                    <div>
                        {{ $campaigns->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('campaigns._calendar_modal')

    <!-- Vanilla JS logic for checkboxes and bulk actions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkActionContainer = document.getElementById('bulk-action-container');
            const selectedCount = document.getElementById('selected-count');
            const tableRows = document.querySelectorAll('.hover\\:bg-slate-50\\/70'); // Campaign rows
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const bulkDeleteForm = document.getElementById('bulk-delete-form');

            function updateBulkActionUI() {
                const checkedCheckboxes = document.querySelectorAll('.row-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (selectedCount) {
                    selectedCount.textContent = count;
                }

                if (bulkActionContainer) {
                    if (count > 0) {
                        bulkActionContainer.classList.remove('hidden');
                        bulkActionContainer.classList.add('flex');
                    } else {
                        bulkActionContainer.classList.add('hidden');
                        bulkActionContainer.classList.remove('flex');
                    }
                }

                // Update select all checkbox state
                if (rowCheckboxes.length > 0 && selectAllCheckbox) {
                    selectAllCheckbox.checked = count === rowCheckboxes.length;
                }
            }

            function appendIdsToForm(form) {
                // remove existing hidden inputs
                form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
                const checkedCheckboxes = document.querySelectorAll('.row-checkbox:checked');
                checkedCheckboxes.forEach(checkbox => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = checkbox.value;
                    form.appendChild(input);
                });
            }

            if (bulkDeleteBtn && bulkDeleteForm) {
                bulkDeleteBtn.addEventListener('click', function() {
                    if (confirm(
                            'Apakah Anda yakin ingin menghapus campaign yang dipilih secara massal?'
                        )) {
                        appendIdsToForm(bulkDeleteForm);
                        bulkDeleteForm.submit();
                    }
                });
            }

            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    const isChecked = this.checked;

                    rowCheckboxes.forEach((checkbox, index) => {
                        checkbox.checked = isChecked;
                        const tr = tableRows[index];
                        if (tr) {
                            if (isChecked) {
                                tr.classList.add('bg-blue-50/20');
                            } else {
                                tr.classList.remove('bg-blue-50/20');
                            }
                        }
                    });

                    updateBulkActionUI();
                });
            }

            rowCheckboxes.forEach((checkbox, index) => {
                checkbox.addEventListener('change', function() {
                    const tr = tableRows[index];
                    if (tr) {
                        if (this.checked) {
                            tr.classList.add('bg-blue-50/20');
                        } else {
                            tr.classList.remove('bg-blue-50/20');
                        }
                    }
                    updateBulkActionUI();
                });
            });
        });
    </script>

</x-layouts.app>
