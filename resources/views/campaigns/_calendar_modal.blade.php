<!-- Modal Kalender Promo -->
<div x-data="calendarModal({{ Js::from($allCampaigns) }})" x-show="show" @open-calendar.window="show = true; initCalendar()" style="display: none;"
    class="relative z-[60]" aria-labelledby="modal-title" role="dialog" aria-modal="true">

    <!-- Backdrop -->
    <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <!-- Modal Panel -->
            <div x-show="show" @click.away="show = false" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 w-full max-w-6xl flex flex-col h-[90vh]">

                <!-- Header -->
                <div
                    class="px-4 sm:px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shrink-0">
                    <div class="flex items-center gap-4 sm:gap-6 justify-between sm:justify-start w-full sm:w-auto">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-800 flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600">
                                <i class="mgc mgc-calendar-core-regular text-xl"></i>
                            </div>
                            Kalender Promo
                        </h2>

                        <!-- Month Navigation -->
                        <div class="flex items-center bg-slate-50 rounded-lg p-1 border border-slate-200">
                            <button type="button" @click="prevMonth()"
                                class="p-1.5 rounded hover:bg-white hover:shadow-sm text-slate-600 transition-all">
                                <i class="mgc mgc-left-core-regular"></i>
                            </button>
                            <div class="px-4 font-bold text-slate-700 min-w-[140px] text-center"
                                x-text="monthYearString"></div>
                            <button type="button" @click="nextMonth()"
                                class="p-1.5 rounded hover:bg-white hover:shadow-sm text-slate-600 transition-all">
                                <i class="mgc mgc-right-core-regular"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                        <button type="button" @click="goToCurrentMonth()"
                            class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-bold rounded-lg hover:bg-slate-50 transition-colors">
                            Bulan Ini
                        </button>
                        <button type="button" @click="show = false"
                            class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition-colors">
                            <i class="mgc mgc-close-core-regular text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Body (2 Columns) -->
                <div class="flex-1 flex flex-col lg:flex-row min-h-0 bg-slate-50/50">
                    <!-- Left Column: Calendar Grid -->
                    <div class="flex-1 p-2 sm:p-6 overflow-y-auto">
                        <div class="grid grid-cols-7 gap-1 sm:gap-4">
                            <!-- Days of week -->
                            <template
                                x-for="(day, index) in ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU']"
                                :key="index">
                                <div class="text-center text-[9px] sm:text-[11px] font-bold text-slate-400 mb-1 sm:mb-2 truncate"
                                    :class="{ 'text-red-500': index === 0, 'text-blue-500': index === 6 }"
                                    x-text="day">
                                </div>
                            </template>

                            <!-- Empty slots for days before 1st of month -->
                            <template x-for="blank in blanks" :key="'blank-' + blank">
                                <div class="min-h-[80px] sm:min-h-[120px] rounded-xl border border-transparent"></div>
                            </template>

                            <!-- Days in month -->
                            <template x-for="date in daysInMonth" :key="'date-' + date">
                                <div class="min-h-[80px] sm:min-h-[120px] bg-white rounded-lg sm:rounded-xl border border-slate-200 p-1 sm:p-2 flex flex-col shadow-sm transition-all hover:border-blue-300"
                                    :class="{ 'ring-2 ring-blue-500 border-blue-500 bg-blue-50/30': isToday(date) }">
                                    <div class="flex justify-between items-start mb-2">
                                        <span
                                            class="text-sm font-bold w-7 h-7 flex items-center justify-center rounded-full"
                                            :class="isToday(date) ? 'bg-blue-600 text-white' : 'text-slate-700'"
                                            x-text="date"></span>
                                    </div>

                                    <!-- Events for this day -->
                                    <div class="flex flex-col gap-1.5 flex-1 overflow-y-auto">
                                        <template x-for="event in getEventsForDate(date)" :key="event.id">
                                            <div class="px-2 py-1 rounded border text-[10px] font-bold truncate flex items-center gap-1 cursor-pointer hover:opacity-80 transition-opacity"
                                                :class="getEventColorClasses(event)" :title="event.name">
                                                <i class="mgc mgc-tag-core-solid text-[10px]"></i>
                                                <span x-text="event.name"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Right Column: Event List -->
                    <div
                        class="w-full lg:w-80 shrink-0 border-t lg:border-t-0 lg:border-l border-slate-200 bg-white flex flex-col h-[300px] lg:h-full rounded-b-2xl lg:rounded-bl-none lg:rounded-br-2xl">
                        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                                <i class="mgc mgc-list-check-core-regular text-blue-500"></i>
                                Daftar Event
                            </h3>
                        </div>
                        <div class="flex-1 overflow-y-auto p-4 space-y-4">
                            <template x-if="eventsInMonth.length === 0">
                                <div class="text-center py-8 text-slate-500 text-sm">
                                    <i class="mgc mgc-sleep-core-regular text-3xl mb-2 text-slate-300"></i>
                                    <p>Tidak ada event di bulan ini.</p>
                                </div>
                            </template>

                            <template x-for="event in eventsInMonth" :key="'list-' + event.id">
                                <div
                                    class="bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:border-blue-300 transition-colors">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-bold text-slate-800 text-sm" x-text="event.name"></h4>
                                        <span class="px-2 py-0.5 rounded text-[9px] font-bold border uppercase"
                                            :class="getStatusBadgeClasses(event.status)" x-text="event.status"></span>
                                    </div>

                                    <div class="space-y-1.5">
                                        <div class="flex items-center gap-2 text-[11px] text-slate-500">
                                            <i class="mgc mgc-calendar-core-regular text-slate-400"></i>
                                            <span x-text="formatDateRange(event.start_date, event.end_date)"></span>
                                        </div>
                                        <div class="flex items-center gap-2 text-[11px] font-medium"
                                            :class="event.status === 'Berjalan' || event.status === 'Disetujui' ?
                                                'text-emerald-600' : 'text-slate-500'">
                                            <i class="mgc mgc-box-core-regular"></i>
                                            <span>Batas Import: <span
                                                    x-text="formatDate(event.import_deadline)"></span></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('calendarModal', (campaignsData) => ({
            show: false,
            campaigns: campaignsData,
            month: new Date().getMonth(),
            year: new Date().getFullYear(),
            daysInMonth: [],
            blanks: [],

            initCalendar() {
                this.calculateDays();
            },

            calculateDays() {
                let daysInMonth = new Date(this.year, this.month + 1, 0).getDate();
                let dayOfWeek = new Date(this.year, this.month, 1).getDay();

                let blankdaysArray = [];
                for (var i = 0; i < dayOfWeek; i++) {
                    blankdaysArray.push(i);
                }

                let daysArray = [];
                for (var i = 1; i <= daysInMonth; i++) {
                    daysArray.push(i);
                }

                this.blanks = blankdaysArray;
                this.daysInMonth = daysArray;
            },

            get monthYearString() {
                const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                return `${monthNames[this.month]} ${this.year}`;
            },

            isToday(date) {
                const today = new Date();
                const d = new Date(this.year, this.month, date);
                return today.toDateString() === d.toDateString();
            },

            nextMonth() {
                if (this.month === 11) {
                    this.month = 0;
                    this.year++;
                } else {
                    this.month++;
                }
                this.calculateDays();
            },

            prevMonth() {
                if (this.month === 0) {
                    this.month = 11;
                    this.year--;
                } else {
                    this.month--;
                }
                this.calculateDays();
            },

            goToCurrentMonth() {
                this.month = new Date().getMonth();
                this.year = new Date().getFullYear();
                this.calculateDays();
            },

            get eventsInMonth() {
                return this.campaigns.filter(c => {
                    const start = new Date(c.start_date);
                    const end = new Date(c.end_date);
                    const calendarStart = new Date(this.year, this.month, 1);
                    const calendarEnd = new Date(this.year, this.month + 1, 0);

                    return (start <= calendarEnd && end >= calendarStart);
                }).sort((a, b) => new Date(a.start_date) - new Date(b.start_date));
            },

            getEventsForDate(date) {
                const checkDate = new Date(this.year, this.month, date);
                checkDate.setHours(0, 0, 0, 0);

                return this.campaigns.filter(c => {
                    const start = new Date(c.start_date);
                    start.setHours(0, 0, 0, 0);

                    const end = new Date(c.end_date);
                    end.setHours(23, 59, 59, 999);

                    return checkDate >= start && checkDate <= end;
                });
            },

            getEventColorClasses(event) {
                switch (event.status) {
                    case 'Berjalan':
                        return 'bg-emerald-50 text-emerald-600 border-emerald-200';
                    case 'Disetujui':
                        return 'bg-blue-50 text-blue-600 border-blue-200';
                    case 'Ditolak':
                        return 'bg-red-50 text-red-600 border-red-200';
                    case 'Menunggu Persetujuan':
                        return 'bg-amber-50 text-amber-600 border-amber-200';
                    default:
                        return 'bg-slate-50 text-slate-500 border-slate-200';
                }
            },

            getStatusBadgeClasses(status) {
                switch (status) {
                    case 'Berjalan':
                        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    case 'Disetujui':
                        return 'bg-blue-50 text-blue-700 border-blue-200';
                    case 'Ditolak':
                        return 'bg-red-50 text-red-700 border-red-200';
                    case 'Menunggu Persetujuan':
                        return 'bg-amber-50 text-amber-700 border-amber-200';
                    default:
                        return 'bg-slate-50 text-slate-700 border-slate-200';
                }
            },

            formatDate(dateStr) {
                if (!dateStr) return '-';
                return new Date(dateStr).toISOString().split('T')[0];
            },

            formatDateRange(start, end) {
                return `${this.formatDate(start)} s.d ${this.formatDate(end)}`;
            }
        }));
    });
</script>
