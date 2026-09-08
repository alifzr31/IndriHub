@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="inline-flex overflow-x-auto max-w-full">
        <ul class="inline-flex items-center -space-x-px text-sm">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li>
                    <span class="flex items-center justify-center px-3 h-9 ms-0 leading-tight text-slate-400 bg-slate-50 border border-e-0 border-slate-200 rounded-s-lg cursor-not-allowed">
                        <i class="mgc mgc-left-core-regular"></i>
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex items-center justify-center px-3 h-9 ms-0 leading-tight text-slate-500 bg-white border border-e-0 border-slate-200 rounded-s-lg hover:bg-slate-100 hover:text-slate-700 transition-colors" aria-label="{{ __('pagination.previous') }}">
                        <i class="mgc mgc-left-core-regular"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li>
                        <span class="flex items-center justify-center px-3 h-9 leading-tight text-slate-400 bg-white border border-slate-200 cursor-default">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span aria-current="page" class="z-10 flex items-center justify-center px-3 h-9 leading-tight text-white border border-blue-600 bg-blue-600 hover:bg-blue-700 cursor-default font-semibold">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" class="flex items-center justify-center px-3 h-9 leading-tight text-slate-500 bg-white border border-slate-200 hover:bg-slate-50 hover:text-slate-700 transition-colors" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex items-center justify-center px-3 h-9 leading-tight text-slate-500 bg-white border border-slate-200 rounded-e-lg hover:bg-slate-100 hover:text-slate-700 transition-colors" aria-label="{{ __('pagination.next') }}">
                        <i class="mgc mgc-right-core-regular"></i>
                    </a>
                </li>
            @else
                <li>
                    <span class="flex items-center justify-center px-3 h-9 leading-tight text-slate-400 bg-slate-50 border border-slate-200 rounded-e-lg cursor-not-allowed">
                        <i class="mgc mgc-right-core-regular"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
