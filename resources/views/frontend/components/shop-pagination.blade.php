@if ($paginator->hasPages())
    <nav class="flex items-center gap-2" role="navigation" aria-label="Pagination">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="w-10 h-10 border border-stroke rounded flex items-center justify-center text-gray-300 cursor-not-allowed">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m15 6-6 6 6 6"/></svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="w-10 h-10 border border-stroke rounded flex items-center justify-center hover:bg-secondary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m15 6-6 6 6 6"/></svg>
            </a>
        @endif

        {{-- Page numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="w-10 h-10 border border-stroke rounded flex items-center justify-center text-sm text-text-2">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="w-10 h-10 border border-exclusive-red bg-exclusive-red text-white rounded flex items-center justify-center text-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           class="w-10 h-10 border border-stroke rounded flex items-center justify-center text-sm hover:bg-secondary">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="w-10 h-10 border border-stroke rounded flex items-center justify-center hover:bg-secondary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m9 6 6 6-6 6"/></svg>
            </a>
        @else
            <span class="w-10 h-10 border border-stroke rounded flex items-center justify-center text-gray-300 cursor-not-allowed">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="m9 6 6 6-6 6"/></svg>
            </span>
        @endif
    </nav>
@endif