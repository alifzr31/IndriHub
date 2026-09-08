<x-layouts.app title="Target KPI Sosmed - IndriHub">

    <div class="max-w-full mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-target-core-regular text-blue-600"></i>
                    Target KPI Sosmed
                </h1>
                <p class="text-sm text-slate-500">Atur target pencapaian performa sosial media Anda.</p>
            </div>
            <div>
                <a href="{{ route('social-media-targets.create') }}"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                    <i class="mgc mgc-add-core-regular text-lg"></i>
                    Tambah Target
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-emerald-50 p-4 border border-emerald-200">
                <i class="mgc mgc-check-circle-core-regular text-emerald-500 text-xl shrink-0"></i>
                <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Card Datatable -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <!-- Toolbar -->
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <!-- Filter Form -->
                <form action="{{ route('social-media-targets.index') }}" method="GET"
                    class="w-full sm:w-80 flex items-center gap-2">
                    <input type="month" name="month" value="{{ request('month') }}" onchange="this.form.submit()"
                        class="block px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @if (request()->has('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                    @endif
                    @if (request('month'))
                        <a href="{{ route('social-media-targets.index', array_merge(request()->except('month'), ['page' => 1])) }}"
                            class="text-sm text-red-600 hover:underline">Reset</a>
                    @endif
                </form>

                @can('show-social-media-report')
                    <a href="{{ route('social-media-reports.index') }}"
                        class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-back-2-core-regular text-lg"></i>
                        Kembali ke Laporan
                    </a>
                @endcan
            </div>

            <!-- Table -->
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-200 text-sm text-left text-slate-600">
                    <thead
                        class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="target_month"
                                    label="Bulan" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="social_media_platform_name"
                                    label="Platform" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="target_audiences"
                                    label="Target Followers" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="target_visitors"
                                    label="Target Visitors" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="target_uploads"
                                    label="Target Uploads" /></th>
                            <th scope="col" class="px-4 py-3"><x-table.sort-header field="target_likes"
                                    label="Target Likes" /></th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($targets as $target)
                            <tr class="bg-white hover:bg-slate-50/50 transition-colors duration-150 ease-out">
                                <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-800">
                                    {{ $target->target_month->format('M Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <i class="mgc {{ $target->social_media_platform_name->icon() }} text-lg"></i>
                                        <span>{{ $target->social_media_platform_name->label() }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ number_format($target->target_audiences, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ number_format($target->target_visitors, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ number_format($target->target_uploads, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ number_format($target->target_likes, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('social-media-targets.edit', $target->id) }}"
                                            class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                            title="Edit">
                                            <i class="mgc mgc-edit-core-regular text-lg"></i>
                                        </a>
                                        <form action="{{ route('social-media-targets.destroy', $target->id) }}"
                                            method="POST" class="inline-block"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus target ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 active:scale-95 rounded-lg transition-all duration-150 ease-out"
                                                title="Hapus">
                                                <i class="mgc mgc-delete-2-core-regular text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white">
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="mgc mgc-sad-core-regular text-4xl mb-3 text-slate-300"></i>
                                        <p>Data target KPI belum ditambahkan.</p>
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
                    Menampilkan <span class="font-bold text-slate-700">{{ $targets->firstItem() ?? 0 }}</span> sampai
                    <span class="font-bold text-slate-700">{{ $targets->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-slate-700">{{ $targets->total() }}</span> data
                </div>
                @if ($targets->hasPages())
                    <div>
                        {{ $targets->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
