@if ($paginator->hasPages())
    <nav role="navigation"
         aria-label="Navigasi Halaman"
         class="bg-surface-card rounded-2xl border border-outline-soft px-5 py-3.5 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-xs text-on-surface-muted">
            Menampilkan
            <span class="font-semibold text-primary">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-primary">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-primary">{{ $paginator->total() }}</span>
            {{ $itemLabel ?? 'pesanan' }}
        </p>

        <div class="flex items-center gap-1.5">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"
                      aria-label="Halaman sebelumnya"
                      class="w-9 h-9 rounded-full border border-outline-soft/70 bg-background text-on-surface-muted/40 inline-flex items-center justify-center cursor-not-allowed">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   rel="prev"
                   aria-label="Halaman sebelumnya"
                   class="w-9 h-9 rounded-full border border-outline-soft bg-surface-card text-primary hover:bg-secondary-light/70 hover:border-secondary transition-colors inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="px-2 text-xs font-semibold text-on-surface-muted">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-w-[36px] h-9 px-3 rounded-full bg-primary text-[#FAF6EF] text-xs font-bold shadow-sm inline-flex items-center justify-center">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               aria-label="Halaman {{ $page }}"
                               class="min-w-[36px] h-9 px-3 rounded-full border border-outline-soft bg-surface-card text-xs font-semibold text-primary hover:bg-secondary-light/70 hover:border-secondary transition-colors inline-flex items-center justify-center">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   rel="next"
                   aria-label="Halaman berikutnya"
                   class="w-9 h-9 rounded-full border border-outline-soft bg-surface-card text-primary hover:bg-secondary-light/70 hover:border-secondary transition-colors inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                </a>
            @else
                <span aria-disabled="true"
                      aria-label="Halaman berikutnya"
                      class="w-9 h-9 rounded-full border border-outline-soft/70 bg-background text-on-surface-muted/40 inline-flex items-center justify-center cursor-not-allowed">
                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif
