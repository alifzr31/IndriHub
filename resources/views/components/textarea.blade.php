@props(['label' => null, 'name', 'placeholder' => '', 'rows' => 4])

<div class="mb-5">
    <label for="{{ $attributes->get('id', $name) }}" class="block mb-2 text-sm font-medium text-gray-900">
        {{ $label ?? '' }}
        @if ($attributes->has('required'))
            <span class="text-red-500 ml-0.5">*</span>
        @endif
    </label>
    <div class="relative">
        @if (isset($icon))
            <div class="absolute inset-y-0 start-0 flex items-start pt-3 ps-3 pointer-events-none text-gray-500">
                {{ $icon }}
            </div>
        @endif
        <textarea name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['id' => $name])->class([
                'block p-2.5 w-full text-sm rounded-lg border transition-colors duration-200 resize-none',
                $errors->has($name)
                    ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500'
                    : 'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500',
                'ps-10' => isset($icon),
            ]) }}>{{ $slot->isEmpty() ? old($name, $attributes->get('value')) : $slot }}</textarea>
    </div>
    @error($name)
        <p class="mt-2 text-sm text-red-600"><span class="font-medium">Oops!</span> {{ $message }}</p>
    @enderror
</div>
