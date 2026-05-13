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
            'sm' => 'text-sm',
            'md' => 'text-sm',
            'lg' => 'text-base'
        ];

        $buttonClasses = 'relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500';

        $currentClasses = $buttonClasses . ' bg-blue-50 border-blue-500 text-blue-600 hover:bg-blue-100';
        $defaultClasses = $buttonClasses . ' bg-white text-gray-500 hover:bg-gray-50';
        $disabledClasses = $buttonClasses . ' bg-gray-100 text-gray-400 cursor-not-allowed';
    @endphp

    <div class="flex items-center justify-between {{ $class }}">
        {{-- Results Info --}}
        @if($showInfo)
            <div class="{{ $sizeClasses[$size] ?? $sizeClasses['md'] }} text-gray-700">
                Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
            </div>
        @endif

        {{-- Pagination Links --}}
        <div class="flex items-center space-x-1">
            {{-- Previous Page Link --}}
            @if($paginator->onFirstPage())
                <span class="{{ $disabledClasses }}">
                    <i class="fas fa-chevron-left mr-1"></i>
                    Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="{{ $defaultClasses }}">
                    <i class="fas fa-chevron-left mr-1"></i>
                    Previous
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if($page == $paginator->currentPage())
                    <span class="{{ $currentClasses }}" aria-current="page">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="{{ $defaultClasses }}">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="{{ $defaultClasses }}">
                    Next
                    <i class="fas fa-chevron-right ml-1"></i>
                </a>
            @else
                <span class="{{ $disabledClasses }}">
                    Next
                    <i class="fas fa-chevron-right ml-1"></i>
                </span>
            @endif
        </div>
    </div>
@endif