<x-layouts.app title="Dashboard - IndriHub">

    <div class="max-w-full mx-auto pb-10 space-y-8" x-data="{
        confirmModal: false,
        confirmAction: '',
        confirmTitle: '',
        confirmMessage: '',
        confirmType: 'approve',
        confirmBtnText: '',
        openConfirm(actionUrl, title, message, type, btnText) {
            this.confirmAction = actionUrl;
            this.confirmTitle = title;
            this.confirmMessage = message;
            this.confirmType = type;
            this.confirmBtnText = btnText;
            this.confirmModal = true;
        }
    }">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-dashboard-3-core-regular text-blue-500"></i>
                    Dashboard
                </h1>
                <p class="text-sm text-slate-500">Pantau seluruh aktivitas modul dari satu tempat</p>
            </div>
            
            <!-- Period Toggle Switch -->
            <div class="flex bg-slate-100 p-1 rounded-xl shadow-inner shrink-0">
                <a href="{{ route('dashboard', ['period' => 'daily']) }}" 
                   class="px-4 py-1.5 text-sm font-semibold rounded-lg transition-all {{ $period === 'daily' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                   Hari Ini
                </a>
                <a href="{{ route('dashboard', ['period' => 'monthly']) }}" 
                   class="px-4 py-1.5 text-sm font-semibold rounded-lg transition-all {{ $period === 'monthly' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                   Bulan Ini
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100 flex items-center gap-3">
                <i class="mgc mgc-check-circle-core-regular text-xl"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-red-50 text-red-700 rounded-xl border border-red-100 flex items-center gap-3">
                <i class="mgc mgc-warning-core-regular text-xl"></i>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <x-stat-card title="Total Master SKU" value="{{ number_format($totalMasterSku, 0, ',', '.') }}" icon="mgc-box-3-core-regular" iconBg="bg-blue-100"
                iconColor="text-blue-600" />

            <x-stat-card title="SKU Ter-Mapping" value="{{ number_format($mappedSku, 0, ',', '.') }}" icon="mgc-store-2-core-regular" iconBg="bg-emerald-100"
                iconColor="text-emerald-600" />

            <x-stat-card title="Event Aktif" value="{{ number_format($activeEvents, 0, ',', '.') }}" icon="mgc-announcement-core-regular" iconBg="bg-amber-100"
                iconColor="text-amber-600" />

            <!-- Omset Online: MoM Comparison -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Omset Online ({{ $periodLabel }})</p>
                        <p class="text-2xl font-bold text-slate-800 mt-1">Rp {{ number_format($totalOnlineSales, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <i class="mgc mgc-shopping-cart-2-core-regular text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    @if($onlineSalesMomChange > 0)
                        <span class="flex items-center gap-1 font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                            <i class="mgc mgc-arrow-up-line-core-regular"></i> {{ $onlineSalesMomChange }}%
                        </span>
                    @elseif($onlineSalesMomChange < 0)
                        <span class="flex items-center gap-1 font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full">
                            <i class="mgc mgc-arrow-down-line-core-regular"></i> {{ abs($onlineSalesMomChange) }}%
                        </span>
                    @else
                        <span class="flex items-center gap-1 font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">= 0%</span>
                    @endif
                    <span class="text-slate-400">vs {{ $lastPeriodLabel }}</span>
                    <span class="text-slate-400 ml-auto">Rp {{ number_format($totalOnlineSalesLastMonth, 0, ',', '.') }}</span>
                </div>
            </div>
                
            <!-- Omset Offline: MoM Comparison -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Omset Offline ({{ $periodLabel }})</p>
                        <p class="text-2xl font-bold text-slate-800 mt-1">Rp {{ number_format($totalOfflineSales, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                        <i class="mgc mgc-shop-core-regular text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    @if($offlineSalesMomChange > 0)
                        <span class="flex items-center gap-1 font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                            <i class="mgc mgc-arrow-up-line-core-regular"></i> {{ $offlineSalesMomChange }}%
                        </span>
                    @elseif($offlineSalesMomChange < 0)
                        <span class="flex items-center gap-1 font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full">
                            <i class="mgc mgc-arrow-down-line-core-regular"></i> {{ abs($offlineSalesMomChange) }}%
                        </span>
                    @else
                        <span class="flex items-center gap-1 font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">= 0%</span>
                    @endif
                    <span class="text-slate-400">vs {{ $lastPeriodLabel }}</span>
                    <span class="text-slate-400 ml-auto">Rp {{ number_format($totalOfflineSalesLastMonth, 0, ',', '.') }}</span>
                </div>
            </div>

            <x-stat-card title="Biaya Iklan ({{ $periodLabel }})" value="Rp {{ number_format($biayaIklan, 0, ',', '.') }}" icon="mgc-target-core-regular"
                iconBg="bg-cyan-100" iconColor="text-cyan-600" />

            <x-stat-card title="Task Pending" value="{{ number_format($taskPending, 0, ',', '.') }}" icon="mgc-task-2-core-regular" iconBg="bg-purple-100"
                iconColor="text-purple-600" />

            <x-stat-card title="ROAS (Return On Ad Spend)" value="{{ number_format($roas, 2, ',', '.') }}x" icon="mgc-percentage-core-regular"
                iconBg="bg-pink-100" iconColor="text-pink-600" valueColor="{{ $roas >= 3 ? 'text-emerald-500' : ($roas > 0 ? 'text-amber-500' : 'text-slate-500') }}" />

        </div>

        {{-- Alert: SKU Belum Ter-Mapping --}}
        @if($unmappedSku > 0)
            <div class="flex items-center gap-4 bg-amber-50 border border-amber-200 rounded-2xl px-5 py-4">
                <div class="w-10 h-10 rounded-xl bg-amber-400 text-white flex items-center justify-center shrink-0">
                    <i class="mgc mgc-warning-core-regular text-xl"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-amber-900">{{ number_format($unmappedSku, 0, ',', '.') }} SKU Belum Ter-Mapping ke Marketplace</p>
                    <p class="text-xs text-amber-700 mt-0.5">Produk yang belum di-mapping tidak akan tampil di event campaign. Segera mapping agar tidak tertinggal promo.</p>
                </div>
                <a href="{{ route('products.index') }}" class="shrink-0 text-xs font-semibold text-amber-800 bg-amber-100 hover:bg-amber-200 px-3.5 py-2 rounded-xl transition-colors border border-amber-300 flex items-center gap-1.5">
                    <i class="mgc mgc-external-link-core-regular"></i> Kelola SKU
                </a>
            </div>
        @endif

        @can('approve-campaign')
            @if (isset($pendingCampaignsList) && $pendingCampaignsList->count() > 0)
                <!-- Panel Persetujuan Event / Campaign -->
                <div class="bg-white rounded-2xl border border-amber-300 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-amber-500/10 border-b border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-xs shrink-0">
                                <i class="mgc mgc-announcement-core-regular text-xl"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h2 class="text-base font-bold text-slate-800">Menunggu Persetujuan Event & Promo</h2>
                                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-amber-200 text-amber-900 border border-amber-300">
                                        {{ $pendingCampaignsList->count() }} Event Baru
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">Event promosi berikut diajukan oleh tim dan membutuhkan persetujuan Owner untuk aktif</p>
                            </div>
                        </div>
                        <a href="{{ route('campaigns.index', ['status' => 'Pending']) }}" class="text-xs font-semibold text-amber-800 hover:text-amber-900 flex items-center gap-1 shrink-0">
                            Lihat di Modul Campaign <i class="mgc mgc-arrow-right-core-regular"></i>
                        </a>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @foreach ($pendingCampaignsList as $camp)
                            <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5 hover:bg-amber-50/20 transition-colors">
                                <div class="flex items-start sm:items-center gap-4 min-w-0">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200/60">
                                        <i class="mgc mgc-store-2-core-regular text-2xl"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                                            <h3 class="font-bold text-slate-800 text-base">
                                                {{ $camp->name }}
                                            </h3>
                                            <span class="px-2.5 py-0.5 text-xs font-bold rounded bg-blue-50 text-blue-700 border border-blue-100">
                                                {{ $camp->type->label() }}
                                            </span>
                                            <span class="px-2.5 py-0.5 text-xs font-medium rounded bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ $camp->marketplaceStoreChannel ? $camp->marketplaceStoreChannel->store_name . ' ' . $camp->marketplaceStoreChannel->marketplace_name : '-' }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-5 text-xs text-slate-500 flex-wrap">
                                            <span class="flex items-center gap-1.5">
                                                <i class="mgc mgc-calendar-core-regular text-slate-400 text-sm"></i>
                                                Periode: <strong class="text-slate-700">{{ \Carbon\Carbon::parse($camp->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($camp->end_date)->format('d M Y') }}</strong>
                                            </span>
                                            <span class="flex items-center gap-1.5 text-indigo-600 font-bold">
                                                <i class="mgc mgc-box-3-core-regular text-indigo-400 text-sm"></i>
                                                {{ $camp->campaignProducts->count() }} SKU Didaftarkan
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2.5 shrink-0 self-end lg:self-center">
                                    <a href="{{ route('campaigns.show', $camp->id) }}" 
                                        class="px-3.5 py-2.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors flex items-center gap-1.5">
                                        <i class="mgc mgc-eye-core-regular text-sm"></i> Lihat SKU
                                    </a>

                                    <button type="button" 
                                        @click="openConfirm('{{ route('campaigns.reject', $camp->id) }}', 'Tolak Event & Promo', 'Apakah Anda yakin ingin menolak event {{ addslashes($camp->name) }}? Event yang ditolak tidak akan diaktifkan.', 'reject', 'Ya, Tolak Event')"
                                        class="px-4 py-2.5 text-xs font-semibold text-rose-600 bg-white hover:bg-rose-50 border border-rose-200 rounded-xl transition-colors flex items-center gap-1 active:scale-95 shadow-2xs">
                                        <i class="mgc mgc-close-line-core-regular text-sm"></i> Tolak
                                    </button>

                                    <button type="button" 
                                        @click="openConfirm('{{ route('campaigns.approve', $camp->id) }}', 'Setujui Event & Promo', 'Apakah Anda yakin ingin menyetujui event {{ addslashes($camp->name) }}? Event akan langsung dijadwalkan aktif.', 'approve', 'Ya, Setujui Sekarang')"
                                        class="px-5 py-2.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:scale-95 rounded-xl transition-all shadow-xs flex items-center gap-1.5">
                                        <i class="mgc mgc-check-line-core-regular text-base"></i> Setujui Event
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endcan

        <!-- Section Manajemen & Delegasi Tugas Owner -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mb-8">
            <!-- Form Delegasi Tugas Baru (Spacious & Prominent) -->
            <div class="xl:col-span-7 bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/60 rounded-bl-full -z-0 pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-xs">
                            <i class="mgc mgc-flash-core-regular text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-800">Delegasikan Tugas ke Tim</h2>
                            <p class="text-xs text-slate-500">Berikan instruksi atau penugasan langsung ke anggota tim dari dashboard</p>
                        </div>
                    </div>

                    <form action="{{ route('todos.store') }}" method="POST" class="flex flex-col gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi / Judul Tugas <span class="text-rose-500">*</span></label>
                            <input type="text" name="task" required placeholder="Contoh: Buat laporan closing bulanan, follow up customer retur, dll..." 
                                class="w-full text-sm rounded-xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-3.5 shadow-xs placeholder:text-slate-400">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tugaskan Kepada <span class="text-rose-500">*</span></label>
                                <select name="user_id" required class="w-full text-sm rounded-xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-3 shadow-xs text-slate-700">
                                    <option value="">Pilih Anggota Tim...</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Prioritas <span class="text-rose-500">*</span></label>
                                <select name="priority" required class="w-full text-sm rounded-xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-3 shadow-xs text-slate-700">
                                    @foreach(\App\Enums\TodoPriority::cases() as $priority)
                                        <option value="{{ $priority->value }}" {{ $priority->value === 'medium' ? 'selected' : '' }}>
                                            {{ $priority->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tenggat Waktu</label>
                                <input type="date" name="due_date" 
                                    class="w-full text-sm rounded-xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 py-2 px-3 shadow-xs text-slate-700">
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:scale-98 text-white text-sm font-semibold rounded-xl transition-all shadow-sm">
                                <i class="mgc mgc-send-core-regular text-lg"></i> Kirim & Tugaskan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Pantau Tugas Aktif Tim (Right Column) -->
            <div class="xl:col-span-5 bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <i class="mgc mgc-time-core-regular text-indigo-600 text-lg"></i>
                            <h3 class="text-sm font-bold text-slate-800">Tugas Tim Berjalan</h3>
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-purple-50 text-purple-700 border border-purple-200">
                                {{ $taskPending }} Pending
                            </span>
                        </div>
                        <a href="{{ route('todos.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-0.5">
                            Lihat Semua <i class="mgc mgc-arrow-right-core-regular"></i>
                        </a>
                    </div>

                    <div class="flex flex-col gap-2.5">
                        @forelse($recentTodos as $todo)
                            <div class="p-3 rounded-xl bg-slate-50/70 border border-slate-100 hover:bg-slate-50 transition-colors flex items-start justify-between gap-3">
                                <div class="flex items-start gap-2.5 min-w-0 flex-1">
                                    <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                        {{ strtoupper(substr($todo->user->name ?? 'T', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-medium text-slate-800 truncate" title="{{ $todo->task }}">{{ $todo->task }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-xs text-slate-500">{{ $todo->user->name ?? '-' }}</span>
                                            @if($todo->due_date)
                                                <span class="text-[11px] {{ $todo->is_overdue ? 'text-rose-600 font-bold' : 'text-slate-400' }} flex items-center gap-1">
                                                    <i class="mgc mgc-calendar-core-regular"></i> {{ $todo->translated_due_date }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md shrink-0 border
                                    {{ $todo->priority->value === 'high' ? 'bg-rose-50 text-rose-700 border-rose-200' : ($todo->priority->value === 'medium' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200') }}">
                                    {{ $todo->priority->label() }}
                                </span>
                            </div>
                        @empty
                            <div class="py-8 text-center flex flex-col items-center justify-center text-slate-400">
                                <i class="mgc mgc-check-circle-core-regular text-3xl mb-1 text-emerald-500"></i>
                                <p class="text-xs font-medium text-slate-600">Tidak ada tugas tertunda</p>
                                <p class="text-[11px] text-slate-400">Semua tugas tim telah diselesaikan dengan baik.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                    <span>Manajemen tugas tim real-time</span>
                    <a href="{{ route('todos.index') }}" class="text-indigo-600 font-semibold hover:underline">Buka modul To-Do &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Kalender Mini & Top 5 Produk -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <!-- Kalender Event Minggu Ini -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                            <i class="mgc mgc-calendar-core-regular text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Event Aktif Minggu Ini</h3>
                            <p class="text-xs text-slate-400">{{ now()->format('d M') }} — {{ now()->addDays(6)->format('d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('campaigns.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                        Semua <i class="mgc mgc-arrow-right-core-regular"></i>
                    </a>
                </div>
                <div class="divide-y divide-slate-50">
                    @forelse($upcomingCampaigns as $uc)
                        <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
                            <!-- Day indicator -->
                            <div class="text-center shrink-0 w-11">
                                <div class="text-xl font-black leading-none text-indigo-600">{{ \Carbon\Carbon::parse($uc->start_date)->format('d') }}</div>
                                <div class="text-[10px] font-semibold uppercase text-slate-400 tracking-wide">{{ \Carbon\Carbon::parse($uc->start_date)->isoFormat('MMM') }}</div>
                            </div>
                            <div class="w-px h-8 bg-indigo-100 shrink-0"></div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ $uc->name }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs text-slate-400">{{ $uc->marketplaceStoreChannel?->store_name ?? '-' }}</span>
                                    <span class="text-slate-300">·</span>
                                    <span class="text-xs text-slate-400">s/d {{ \Carbon\Carbon::parse($uc->end_date)->format('d M') }}</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 shrink-0">{{ $uc->type->label() }}</span>
                        </div>
                    @empty
                        <div class="py-12 flex flex-col items-center justify-center text-slate-400">
                            <i class="mgc mgc-calendar-core-regular text-4xl mb-2 text-slate-200"></i>
                            <p class="text-sm font-medium text-slate-500">Tidak ada event minggu ini</p>
                            <p class="text-xs text-slate-400 mt-1">Semua event aktif sedang di luar rentang 7 hari ke depan</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Top 5 Produk Terlaris Bulan Ini -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                            <i class="mgc mgc-fire-core-regular text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Top 5 Produk Terlaris</h3>
                            <p class="text-xs text-slate-400">Bulan {{ now()->isoFormat('MMMM YYYY') }}, online + offline</p>
                        </div>
                    </div>
                </div>
                <div class="divide-y divide-slate-50">
                    @forelse($topProducts as $i => $product)
                        <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
                            <div class="w-7 h-7 rounded-lg shrink-0 flex items-center justify-center text-xs font-black
                                {{ $i === 0 ? 'bg-amber-100 text-amber-700' : ($i === 1 ? 'bg-slate-200 text-slate-600' : ($i === 2 ? 'bg-orange-100 text-orange-600' : 'bg-slate-100 text-slate-500')) }}">
                                {{ $i + 1 }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-800 truncate" title="{{ $product['name'] }}">{{ $product['name'] }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs {{ $product['channel'] === 'Online' ? 'text-blue-600' : 'text-orange-600' }} font-semibold">
                                        {{ $product['channel'] }}
                                    </span>
                                    <span class="text-slate-300">·</span>
                                    <span class="text-xs text-slate-400">{{ number_format($product['qty'], 0, ',', '.') }} pcs terjual</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold text-slate-800">Rp {{ number_format($product['revenue'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 flex flex-col items-center justify-center text-slate-400">
                            <i class="mgc mgc-box-3-core-regular text-4xl mb-2 text-slate-200"></i>
                            <p class="text-sm font-medium text-slate-500">Belum ada data penjualan</p>
                            <p class="text-xs text-slate-400 mt-1">Data penjualan bulan ini belum tersedia</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Line Chart -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm lg:col-span-2">
                <h3 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="mgc mgc-chart-line-core-regular text-blue-500"></i> Tren Omset & Biaya Iklan (30 Hari)
                </h3>
                <div class="h-72 w-full relative">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <!-- Pie Chart -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col">
                <h3 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="mgc mgc-chart-pie-2-core-regular text-purple-500"></i> Distribusi Kategori Produk
                </h3>
                <div class="h-64 w-full relative flex-1 flex items-center justify-center">
                    @if(count($pieData) > 0)
                        <canvas id="categoryChart"></canvas>
                    @else
                        <div class="text-center text-slate-400">
                            <i class="mgc mgc-ghost-line-core-regular text-4xl mb-2"></i>
                            <p class="text-sm">Belum ada data produk</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- Custom Modern Confirmation Modal -->
        <div x-show="confirmModal" style="display: none;" 
            class="fixed inset-0 z-50 overflow-y-auto" 
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            
            <!-- Backdrop with Blur -->
            <div x-show="confirmModal" 
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
                @click="confirmModal = false"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="confirmModal" 
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                    
                    <div class="p-6 sm:p-7">
                        <div class="flex items-start gap-4">
                            <!-- Icon -->
                            <div :class="confirmType === 'approve' ? 'bg-emerald-100 text-emerald-600 ring-8 ring-emerald-50' : 'bg-rose-100 text-rose-600 ring-8 ring-rose-50'" 
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl transition-colors">
                                <template x-if="confirmType === 'approve'">
                                    <i class="mgc mgc-check-circle-core-regular text-2xl"></i>
                                </template>
                                <template x-if="confirmType === 'reject'">
                                    <i class="mgc mgc-warning-core-regular text-2xl"></i>
                                </template>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-bold text-slate-800" id="modal-title" x-text="confirmTitle"></h3>
                                <p class="mt-2 text-xs text-slate-500 leading-relaxed" x-text="confirmMessage"></p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 pt-4 border-t border-slate-100">
                            <button type="button" @click="confirmModal = false" 
                                class="inline-flex justify-center rounded-xl bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs border border-slate-300 hover:bg-slate-50 transition-all sm:w-auto">
                                Batal
                            </button>
                            <form :action="confirmAction" method="POST" class="inline-block">
                                @csrf
                                @method('PUT')
                                <button type="submit" 
                                    :class="confirmType === 'approve' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20' : 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/20'"
                                    class="w-full sm:w-auto inline-flex justify-center items-center gap-2 rounded-xl px-5 py-2.5 text-xs font-semibold text-white shadow-md transition-all active:scale-98"
                                    x-text="confirmBtnText">
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Konfigurasi Umum
                Chart.defaults.font.family = "'Inter', 'sans-serif'";
                Chart.defaults.color = '#64748b';

                // --- Trend Chart (Line) ---
                const trendCtx = document.getElementById('trendChart');
                if (trendCtx) {
                    new Chart(trendCtx, {
                        type: 'line',
                        data: {
                            labels: {!! json_encode($trendLabels) !!},
                            datasets: [
                                {
                                    label: 'Omset Online (Rp)',
                                    data: {!! json_encode($trendOnlineData) !!},
                                    borderColor: '#3b82f6',
                                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                    borderWidth: 2,
                                    tension: 0.4,
                                    fill: true,
                                    pointRadius: 0,
                                    pointHoverRadius: 6
                                },
                                {
                                    label: 'Omset Offline (Rp)',
                                    data: {!! json_encode($trendOfflineData) !!},
                                    borderColor: '#f97316',
                                    backgroundColor: 'rgba(249, 115, 22, 0.1)',
                                    borderWidth: 2,
                                    tension: 0.4,
                                    fill: true,
                                    pointRadius: 0,
                                    pointHoverRadius: 6
                                },
                                {
                                    label: 'Biaya Iklan (Rp)',
                                    data: {!! json_encode($trendAdsData) !!},
                                    borderColor: '#06b6d4',
                                    borderWidth: 2,
                                    borderDash: [5, 5],
                                    tension: 0.4,
                                    fill: false,
                                    pointRadius: 0,
                                    pointHoverRadius: 6
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false,
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        usePointStyle: true,
                                        boxWidth: 8,
                                        padding: 20,
                                        font: { size: 12 }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                    titleColor: '#0f172a',
                                    bodyColor: '#475569',
                                    borderColor: '#e2e8f0',
                                    borderWidth: 1,
                                    padding: 12,
                                    boxPadding: 6,
                                    usePointStyle: true,
                                    callbacks: {
                                        label: function(context) {
                                            let label = context.dataset.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            if (context.parsed.y !== null) {
                                                label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                            }
                                            return label;
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: { display: false, drawBorder: false },
                                    ticks: { maxTicksLimit: 7 }
                                },
                                y: {
                                    border: { display: false },
                                    grid: { color: '#f1f5f9' },
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            if (value >= 1000000) {
                                                return 'Rp ' + (value / 1000000).toFixed(0) + ' Jt';
                                            } else if (value >= 1000) {
                                                return 'Rp ' + (value / 1000).toFixed(0) + ' Rb';
                                            }
                                            return 'Rp ' + value;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // --- Category Chart (Pie) ---
                const categoryCtx = document.getElementById('categoryChart');
                const pieLabels = {!! json_encode($pieLabels) !!};
                const pieData = {!! json_encode($pieData) !!};

                if (categoryCtx && pieData.length > 0) {
                    new Chart(categoryCtx, {
                        type: 'doughnut',
                        data: {
                            labels: pieLabels,
                            datasets: [{
                                data: pieData,
                                backgroundColor: [
                                    '#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', 
                                    '#ec4899', '#06b6d4', '#6366f1', '#14b8a6', '#f97316'
                                ],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '70%',
                            plugins: {
                                legend: {
                                    position: 'right',
                                    labels: {
                                        usePointStyle: true,
                                        padding: 15,
                                        font: { size: 11 }
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush

</x-layouts.app>
