@props(['field', 'label', 'sortField' => request()->input('sort'), 'sortDirection' => request()->input('direction'), 'justifyEnd' => false])

@php
    $isSorted = $sortField === $field;
    $isAsc = $isSorted && $sortDirection === 'asc';
    $nextDirection = $isAsc ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $field, 'direction' => $nextDirection, 'page' => 1]);
@endphp

<a href="{{ $url }}" class="flex items-center gap-2 hover:text-blue-600 transition-colors duration-200 group {{ $justifyEnd ? 'justify-end' : '' }}">
    <span>{{ $label }}</span>
    <div class="flex flex-col items-center">
        @if($isSorted)
            <i class="mgc {{ $isAsc ? 'mgc-sort-ascending-core-regular' : 'mgc-sort-descending-core-regular' }} text-blue-600 text-lg"></i>
        @else
            <i class="mgc mgc-sort-ascending-core-regular text-slate-300 group-hover:text-blue-400 transition-colors duration-200 text-lg"></i>
        @endif
    </div>
</a>
