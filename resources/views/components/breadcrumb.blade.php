{{-- Breadcrumb Component --}}
@props([
    'items' => [],
    'homeText' => 'Dashboard',
    'homeUrl' => null,
    'separator' => 'fas fa-chevron-right'
])

@if(count($items) > 0 || $homeText)
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            {{-- Home --}}
            <li class="inline-flex items-center">
                @if($homeUrl && $homeUrl !== '#')
                    <a href="{{ $homeUrl }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-2"></i>
                        {{ $homeText }}
                    </a>
                @else
                    <span class="inline-flex items-center text-sm font-medium text-gray-500">
                        <i class="fas fa-home mr-2"></i>
                        {{ $homeText }}
                    </span>
                @endif
            </li>

            {{-- Breadcrumb Items --}}
            @foreach($items as $item)
                <li>
                    <div class="flex items-center">
                        <i class="{{ $separator }} text-gray-400 mx-1"></i>
                        @if(isset($item['url']) && $item['url'])
                            <a href="{{ $item['url'] }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">
                                {{ $item['title'] }}
                            </a>
                        @else
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">
                                {{ $item['title'] }}
                            </span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </nav>
@endif