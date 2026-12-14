@if ($paginator->hasPages())
    <nav class="paginasi" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="mati" aria-hidden="true">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="mati">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $halaman => $url)
                    @if ($halaman == $paginator->currentPage())
                        <span class="ini" aria-current="page">{{ $halaman }}</span>
                    @else
                        <a href="{{ $url }}">{{ $halaman }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
        @else
            <span class="mati" aria-hidden="true">Berikutnya</span>
        @endif
    </nav>
@endif