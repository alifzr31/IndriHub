<x-layouts.app title="Edit Target KPI Sosmed - IndriHub">
    <div class="max-w-4xl mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('social-media-targets.index') }}"
                class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
                <i class="mgc mgc-arrow-left-core-regular text-2xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Target KPI Sosmed</h1>
                <p class="text-sm text-slate-500">Bulan: {{ $socialMediaTarget->target_month->format('M Y') }} |
                    Platform: {{ $socialMediaTarget->social_media_platform_name->label() }}</p>
            </div>
        </div>

        @if (session('error'))
            <div class="mb-4 flex items-center gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
            <form action="{{ route('social-media-targets.update', $socialMediaTarget->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-input type="number" name="target_audiences" label="Target Followers / Subs" min="0"
                            required value="{{ old('target_audiences', $socialMediaTarget->target_audiences) }}">
                            <x-slot name="icon"><i class="mgc mgc-group-3-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-input type="number" name="target_visitors" label="Target Visitors" min="0" required
                            value="{{ old('target_visitors', $socialMediaTarget->target_visitors) }}">
                            <x-slot name="icon"><i class="mgc mgc-user-search-core-regular text-xl"></i></x-slot>
                        </x-input>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-input type="number" name="target_uploads" label="Target Uploads / Posts" min="0"
                            required value="{{ old('target_uploads', $socialMediaTarget->target_uploads) }}">
                            <x-slot name="icon"><i class="mgc mgc-upload-core-regular text-xl"></i></x-slot>
                        </x-input>

                        <x-input type="number" name="target_likes" label="Target Likes" min="0" required
                            value="{{ old('target_likes', $socialMediaTarget->target_likes) }}">
                            <x-slot name="icon"><i class="mgc mgc-heart-core-regular text-xl"></i></x-slot>
                        </x-input>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
                    <a href="{{ route('social-media-targets.index') }}"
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
