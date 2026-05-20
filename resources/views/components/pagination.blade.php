{{-- Pagination Component --}}
@props([
    'paginator' => null,
    'showInfo' => true,
    'size' => 'md',
    'class' => ''
])

@if($paginator && $paginator->hasPages())
    @php
        $sizeClasses = [
            'sm' => 'pagination-sm',
            'md' => '',
            'lg' => 'pagination-lg'
        ];
    @endphp

    <div class="d-flex align-items-center justify-content-between {{ $class }}">
        {{-- Results Info --}}
        @if($showInfo)
            <div class="small text-muted">
                Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} hasil
            </div>
        @endif

        {{-- Pagination Links --}}
        <nav aria-label="Page navigation">
            <ul class="pagination {{ $sizeClasses[$size] ?? '' }} mb-0">
                {{-- Previous --}}
                <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}" @if($paginator->onFirstPage()) aria-disabled="true" @endif>
                    @if($paginator->onFirstPage())
                        <span class="page-link" aria-hidden="true">&laquo;</span>
                    @else
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    @endif
                </li>

                {{-- Pages --}}
                @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                {{-- Next --}}
                <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}" @if(! $paginator->hasMorePages()) aria-disabled="true" @endif>
                    @if($paginator->hasMorePages())
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    @else
                        <span class="page-link" aria-hidden="true">&raquo;</span>
                    @endif
                </li>
            </ul>
        </nav>
    </div>
@endif