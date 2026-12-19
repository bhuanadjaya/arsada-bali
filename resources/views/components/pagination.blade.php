@if ($paginator->hasPages())
    <nav class="mt-10 flex flex-wrap items-center gap-2" aria-label="Halaman">
        @if (! $paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="h-11 px-4 rounded-full bg-white border border-black/10 font-bold flex items-center hover:border-hijau-600">← Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="h-11 w-11 flex items-center justify-center text-tinta/60" aria-hidden="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="h-11 min-w-11 px-3 rounded-full bg-hijau-800 text-white font-bold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="h-11 min-w-11 px-3 rounded-full bg-white border border-black/10 font-bold flex items-center justify-center hover:border-hijau-600" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="h-11 px-4 rounded-full bg-white border border-black/10 font-bold flex items-center hover:border-hijau-600">Berikutnya →</a>
        @endif
    </nav>
@endif
