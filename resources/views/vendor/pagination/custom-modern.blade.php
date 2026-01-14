@if ($paginator->hasPages())
    <nav aria-label="Students pagination">
        <ul class="pagination pagination-sm" style="gap: 6px;">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link rounded-circle d-flex align-items-center justify-content-center" 
                          style="width: 38px; height: 38px; background: #f1f5f9; color: #aaa;">
                        <i class="bi bi-chevron-left" style="font-size: 0.9rem;"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center shadow-sm hover-lift" 
                       href="{{ $paginator->previousPageUrl() }}" 
                       style="width: 38px; height: 38px; background: white; color: var(--primary-color);">
                        <i class="bi bi-chevron-left" style="font-size: 0.9rem;"></i>
                    </a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @php
                // Show exactly 2 pages
                $pagesToShow = 5;
                $last = $paginator->lastPage();
                $current = $paginator->currentPage();
                
                // Determine which 2 pages to show
                if ($last <= $pagesToShow) {
                    // If total pages is 2 or less, show all
                    $start = 1;
                    $end = $last;
                } else {
                    // Always show 2 pages, prioritize showing current page
                    if ($current <= 1) {
                        // On first page, show 1 and 2
                        $start = 1;
                        $end = 2;
                    } elseif ($current >= $last) {
                        // On last page, show last-1 and last
                        $start = $last - 1;
                        $end = $last;
                    } else {
                        // In middle, show current and next page
                        $start = $current;
                        $end = min($current + 1, $last);
                    }
                }
            @endphp

            {{-- Show only the 2 pages --}}
            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $current)
                    <li class="page-item active">
                        <span class="page-link rounded-circle d-flex align-items-center justify-content-center text-white shadow" 
                              style="width: 38px; height: 38px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); font-weight: bold;">
                            {{ $page }}
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link rounded-circle d-flex align-items-center justify-content-center shadow-sm hover-lift" 
                           href="{{ $paginator->url($page) }}" 
                           style="width: 38px; height: 38px; background: white; color: var(--primary-color);">
                            {{ $page }}
                        </a>
                    </li>
                @endif
            @endfor

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center shadow-sm hover-lift" 
                       href="{{ $paginator->nextPageUrl() }}" 
                       style="width: 38px; height: 38px; background: white; color: var(--primary-color);">
                        <i class="bi bi-chevron-right" style="font-size: 0.9rem;"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link rounded-circle d-flex align-items-center justify-content-center" 
                          style="width: 38px; height: 38px; background: #f1f5f9; color: #aaa;">
                        <i class="bi bi-chevron-right" style="font-size: 0.9rem;"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif

<style>
    .hover-lift {
        transition: all 0.2s ease;
    }
    .hover-lift:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(67, 97, 238, 0.25) !important;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
        color: white !important;
    }
</style>