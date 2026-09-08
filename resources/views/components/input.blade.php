@props(['label' => null, 'type' => 'text', 'name', 'placeholder' => ''])

<div class="mb-5">
    <label for="{{ $attributes->get('id', $name) }}" class="block mb-2 text-sm font-medium text-gray-900">
        {{ $label ?? '' }}
        @if ($attributes->has('required'))
            <span class="text-red-500 ml-0.5">*</span>
        @endif
    </label>
    <div class="relative">
        @if (isset($icon))
            <div class="absolute inset-y-0 inset-s-0 flex items-center ps-3 pointer-events-none text-gray-500">
                {{ $icon }}
            </div>
        @endif
        <input type="{{ $type }}" name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['id' => $name])->class([
                'border text-sm rounded-lg block w-full p-2.5 transition-colors duration-200',
                $errors->has($name)
                    ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500'
                    : 'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500',
                'ps-10' => isset($icon),
                'pe-10' => $type === 'password',
            ]) }}>

        @if ($type === 'password')
            <button type="button" tabindex="-1"
                onclick="const input = document.getElementById('{{ $name }}'); const iconEye = this.querySelector('.eye-icon'); const iconEyeSlash = this.querySelector('.eye-slash-icon'); if (input.type === 'password') { input.type = 'text'; iconEye.style.display = 'none'; iconEyeSlash.style.display = 'inline-block'; } else { input.type = 'password'; iconEye.style.display = 'inline-block'; iconEyeSlash.style.display = 'none'; }"
                class="absolute inset-y-0 inset-e-0 flex items-center pe-3 text-gray-500 hover:text-gray-900 focus:outline-none">
                <!-- Eye Icon -->
                <i class="mgc mgc-eye-2-core-regular text-xl eye-icon" style="display: inline-block;"></i>
                <!-- Eye Slash Icon (hidden initially) -->
                <i class="mgc mgc-eye-close-core-regular text-xl eye-slash-icon" style="display: none;"></i>
            </button>
        @endif
    </div>
    @error($name)
        <p class="mt-2 text-sm text-red-600"><span class="font-medium">Oops!</span> {{ $message }}</p>
    @enderror
</div>
