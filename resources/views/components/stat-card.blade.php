@props([
    'title',
    'value',
    'icon',
    'iconBg' => 'bg-blue-100',
    'iconColor' => 'text-blue-500',
    'valueColor' => 'text-slate-800',
])

<div
    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md transition-shadow duration-150 ease-out">
    <div class="w-14 h-14 rounded-xl flex items-center justify-center {{ $iconBg }} {{ $iconColor }} shrink-0">
        <i class="mgc {{ $icon }} text-2xl"></i>
    </div>
    <div class="w-full min-w-0">
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1 truncate">{{ $title }}</p>
        <div class="flex flex-wrap items-center gap-2 md:gap-3">
            <h3 class="text-2xl font-bold {{ $valueColor }}">{{ $value }}</h3>
            @if(isset($valueSuffix))
                <div class="flex flex-wrap items-center gap-1.5">
                    {{ $valueSuffix }}
                </div>
            @endif
        </div>
        {{ $slot }}
    </div>
</div>
