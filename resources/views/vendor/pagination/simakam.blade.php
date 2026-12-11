@if ($paginator->hasPages())
  <nav class="simakam-pagination" role="navigation" aria-label="Navigasi halaman">
    <div class="pg-info">
      @if ($paginator->firstItem())
        Menampilkan <b>{{ number_format($paginator->firstItem(), 0, ',', '.') }}</b>–<b>{{ number_format($paginator->lastItem(), 0, ',', '.') }}</b>
        dari <b>{{ number_format($paginator->total(), 0, ',', '.') }}</b> data
      @endif
    </div>
    <div class="pg-links">
      @if ($paginator->onFirstPage())
        <span class="pg-btn disabled" aria-disabled="true">&lsaquo; Sebelumnya</span>
      @else
        <a class="pg-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Sebelumnya</a>
      @endif

      @if (isset($elements) && is_array($elements))
        @foreach ($elements as $element)
          @if (is_string($element))
            <span class="pg-dots">{{ $element }}</span>
          @endif

          @if (is_array($element))
            @foreach ($element as $page => $url)
              @if ($page == $paginator->currentPage())
                <span class="pg-num active" aria-current="page">{{ $page }}</span>
              @else
                <a class="pg-num" href="{{ $url }}">{{ $page }}</a>
              @endif
            @endforeach
          @endif
        @endforeach
      @endif

      @if ($paginator->hasMorePages())
        <a class="pg-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &rsaquo;</a>
      @else
        <span class="pg-btn disabled" aria-disabled="true">Berikutnya &rsaquo;</span>
      @endif
    </div>
  </nav>
@endif
