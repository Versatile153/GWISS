@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 16px;">
        
        {{-- Mobile view --}}
        <div style="display: flex; justify-content: space-between; flex-grow: 1; gap: 8px;" class="sm:hidden">
            @if ($paginator->onFirstPage())
                <span style="display: inline-flex; align-items: center; padding: 8px 14px; font-size: 0.8rem; font-weight: 600; color: var(--muted); background: var(--bg-tint); border-radius: 8px; cursor: not-allowed; border: 1px solid var(--line);">
                    Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="display: inline-flex; align-items: center; padding: 8px 14px; font-size: 0.8rem; font-weight: 600; color: var(--ink); background: var(--card); border-radius: 8px; border: 1px solid var(--line); text-decoration: none; transition: all 0.2s;">
                    Previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="display: inline-flex; align-items: center; padding: 8px 14px; font-size: 0.8rem; font-weight: 600; color: var(--ink); background: var(--card); border-radius: 8px; border: 1px solid var(--line); text-decoration: none; transition: all 0.2s;">
                    Next
                </a>
            @else
                <span style="display: inline-flex; align-items: center; padding: 8px 14px; font-size: 0.8rem; font-weight: 600; color: var(--muted); background: var(--bg-tint); border-radius: 8px; cursor: not-allowed; border: 1px solid var(--line);">
                    Next
                </span>
            @endif
        </div>

        {{-- Desktop view --}}
        <div style="display: none; align-items: center; justify-content: space-between; width: 100%;" class="sm:flex">
            <div>
                <p style="font-size: 0.82rem; color: var(--muted); margin: 0;">
                    Showing <span style="font-weight: 700; color: var(--ink);">{{ $paginator->firstItem() }}</span>
                    to <span style="font-weight: 700; color: var(--ink);">{{ $paginator->lastItem() }}</span>
                    of <span style="font-weight: 700; color: var(--ink);">{{ $paginator->total() }}</span> results
                </p>
            </div>

            <div style="display: flex; gap: 6px; align-items: center;">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; background: var(--bg-tint); color: var(--muted); border: 1px solid var(--line); cursor: not-allowed;">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; background: var(--card); color: var(--ink); border: 1px solid var(--line); text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='var(--bg-tint)'" onmouseout="this.style.background='var(--card)'">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span aria-disabled="true" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; font-size: 0.85rem; font-weight: 600; color: var(--muted);">
                            {{ $element }}
                        </span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; background: var(--brand-navy); color: #fff; border: 1px solid var(--brand-navy); font-size: 0.85rem; font-weight: 700; box-shadow: 0 2px 8px -2px rgba(10,31,68,.4);">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; background: var(--card); color: var(--ink); border: 1px solid var(--line); font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='var(--bg-tint)'; this.style.borderColor='var(--line-strong)'" onmouseout="this.style.background='var(--card)'; this.style.borderColor='var(--line)'">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; background: var(--card); color: var(--ink); border: 1px solid var(--line); text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='var(--bg-tint)'" onmouseout="this.style.background='var(--card)'">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                @else
                    <span aria-disabled="true" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; background: var(--bg-tint); color: var(--muted); border: 1px solid var(--line); cursor: not-allowed;">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif