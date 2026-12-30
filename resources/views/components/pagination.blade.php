@if ($paginator->total() > 0)
    <nav class="pagination" aria-label="Pagination">
        <p class="muted">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }} {{ Str::plural($item, $paginator->total()) }}</p>
        @if ($paginator->hasPages())
            <div class="actions">
                @if ($paginator->onFirstPage())
                    <span class="button" aria-disabled="true">Previous</span>
                @else
                    <a class="button" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
                @endif
                @if ($paginator->hasMorePages())
                    <a class="button" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
                @else
                    <span class="button" aria-disabled="true">Next</span>
                @endif
            </div>
        @endif
    </nav>
@endif
