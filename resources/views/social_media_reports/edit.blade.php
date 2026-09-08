<x-layouts.app title="Edit Laporan Sosmed - IndriHub">
    <div class="max-w-4xl mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('social-media-reports.index') }}"
                class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                <i class="mgc mgc-arrow-left-core-regular text-2xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Laporan Sosmed</h1>
                <p class="text-sm text-slate-500">Perbarui detail laporan performa social media di bawah ini.</p>
            </div>
        </div>

        @if (session('error'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('social-media-reports.update', $socialMediaReport->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Date -->
                        <x-input type="date" name="report_date" label="Tanggal"
                            value="{{ old('report_date', $socialMediaReport->report_date->format('Y-m-d')) }}" required>
                            <x-slot name="icon"><i class="mgc mgc-calendar-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <!-- Platform -->
                        <x-select name="social_media_platform_name" label="Platform" required>
                            <x-slot name="icon"><i class="mgc mgc-thumb-up-core-regular text-xl"></i></x-slot>
                            <option selected disabled hidden>Pilih Platform Sosmed</option>
                            @foreach (\App\Enums\SocialMediaPlatform::cases() as $platform)
                                <option value="{{ $platform->value }}"
                                    {{ old('social_media_platform_name', $socialMediaReport->social_media_platform_name->value ?? $socialMediaReport->social_media_platform_name) == $platform->value ? 'selected' : '' }}>
                                    {{ $platform->label() }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <!-- Source -->
                    <div class="mt-6">
                        <x-input name="source" label="Sumber (Opsional)" placeholder="Contoh: FYP, Iklan, Organik"
                            value="{{ old('source', $socialMediaReport->source) }}">
                            <x-slot name="icon"><i class="mgc mgc-information-core-regular text-xl"></i></x-slot>
                        </x-input>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <x-input type="number" name="audiences" label="Followers" placeholder="Contoh: 1500"
                            value="{{ old('audiences', $socialMediaReport->audiences) }}" min="0" required>
                            <x-slot name="icon"><i class="mgc mgc-group-3-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-input type="number" name="visitors" label="Visitors" placeholder="Contoh: 300"
                            value="{{ old('visitors', $socialMediaReport->visitors) }}" min="0" required>
                            <x-slot name="icon"><i class="mgc mgc-user-search-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-input type="number" name="uploads" label="Uploads" placeholder="Contoh: 5"
                            value="{{ old('uploads', $socialMediaReport->uploads) }}" min="0" required>
                            <x-slot name="icon"><i class="mgc mgc-upload-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-input type="number" name="likes" label="Likes" placeholder="Contoh: 150"
                            value="{{ old('likes', $socialMediaReport->likes) }}" min="0" required>
                            <x-slot name="icon"><i class="mgc mgc-heart-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-input type="number" name="click_bio" label="Click Bio" placeholder="Contoh: 50"
                            value="{{ old('click_bio', $socialMediaReport->click_bio) }}" min="0" required>
                            <x-slot name="icon"><i class="mgc mgc-cursor-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-input type="number" name="impressions" label="Impressions" placeholder="Contoh: 5000"
                            value="{{ old('impressions', $socialMediaReport->impressions) }}" min="0" required>
                            <x-slot name="icon"><i class="mgc mgc-eye-core-regular text-xl"></i></x-slot>
                        </x-input>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
                    <a href="{{ route('social-media-reports.index') }}"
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
