<x-layouts.auth>
    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] w-full max-w-sm p-8 sm:p-10">

        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-flex justify-center items-center mb-3">
                <img src="{{ asset('assets/images/indrihub_logo.svg') }}" alt="IndriHub Logo" class="w-12 h-12">
            </div>
            <h1 class="text-2xl font-bold text-slate-800 mb-1.5">IndriHub</h1>
            <p class="text-sm text-slate-400">Silakan login untuk mengakses sistem</p>
        </div>

        @if ($errors->has('error'))
            <div class="mb-6 flex items-start gap-3 rounded-lg bg-red-50 p-4 border border-red-200">
                <i class="mgc mgc-close-circle-core-regular text-red-500 text-xl shrink-0"></i>
                <div>
                    <h3 class="text-sm font-semibold text-red-800 mb-1">Terjadi Kesalahan</h3>
                    <p class="text-sm text-red-700">
                        {{ $errors->first('error') }}
                    </p>
                </div>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('authenticate') }}" method="post">
            @csrf

            <x-input name="login" label="Username / Email" placeholder="Masukkan username atau email">
                <x-slot name="icon">
                    <i class="mgc mgc-user-3-core-regular text-xl"></i>
                </x-slot>
            </x-input>

            <div class="mt-5">
                <x-input type="password" name="password" label="Password" placeholder="Masukkan password">
                    <x-slot name="icon">
                        <i class="mgc mgc-lock-core-regular text-xl"></i>
                    </x-slot>
                </x-input>
            </div>

            <div class="mt-8">
                <x-button>
                    Login Sekarang
                </x-button>
            </div>
        </form>
    </div>
</x-layouts.auth>
