<div class="pager">
  <span>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }}</span>
  <span>
    <a class="btn btn-sm {{ $rows->onFirstPage() ? 'off' : '' }}" href="{{ $rows->previousPageUrl() ?? '#' }}">← Prev</a>
    Page {{ $rows->currentPage() }} / {{ $rows->lastPage() }}
    <a class="btn btn-sm {{ $rows->hasMorePages() ? '' : 'off' }}" href="{{ $rows->nextPageUrl() ?? '#' }}">Next →</a>
  </span>
</div>
