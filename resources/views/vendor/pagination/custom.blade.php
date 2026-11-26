@if ($paginator->hasPages())
  <nav style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; font-size:12.5px;">
    <div style="color:var(--ink-soft);">
      Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
    </div>

    <div style="display:flex; align-items:center; gap:4px; flex-wrap:wrap;">
      {{-- Tombol halaman sebelumnya --}}
      @if ($paginator->onFirstPage())
        <span style="padding:6px 12px; border:1px solid var(--line); border-radius:8px; color:var(--ink-soft);">‹ Sebelumnya</span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" style="padding:6px 12px; border:1px solid var(--line); border-radius:8px; color:var(--ink); text-decoration:none;">‹ Sebelumnya</a>
      @endif

      {{-- Nomor halaman --}}
      @foreach ($elements as $element)
        @if (is_string($element))
          <span style="padding:6px 8px; color:var(--ink-soft);">{{ $element }}</span>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <span style="padding:6px 11px; border-radius:8px; background:var(--ink); color:#fff; font-weight:600;">{{ $page }}</span>
            @else
              <a href="{{ $url }}" style="padding:6px 11px; border:1px solid var(--line); border-radius:8px; color:var(--ink); text-decoration:none;">{{ $page }}</a>
            @endif
          @endforeach
        @endif
      @endforeach

      {{-- Tombol halaman berikutnya --}}
      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" style="padding:6px 12px; border:1px solid var(--line); border-radius:8px; color:var(--ink); text-decoration:none;">Berikutnya ›</a>
      @else
        <span style="padding:6px 12px; border:1px solid var(--line); border-radius:8px; color:var(--ink-soft);">Berikutnya ›</span>
      @endif
    </div>
  </nav>
@endif
