{{-- Breadcrumb Component --}}
@props([
    'items' => [],
    'homeText' => 'Dashboard',
    'homeUrl' => null,
    'separator' => 'fas fa-chevron-right'
])

@if(count($items) > 0 || $homeText)
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            {{-- Home --}}
            <li class="breadcrumb-item">
                @if(! empty($homeUrl))
                    <a href="{{ $homeUrl }}"><i class="fas fa-home me-2"></i>{{ $homeText }}</a>
                @else
                    <span><i class="fas fa-home me-2"></i>{{ $homeText }}</span>
                @endif
            </li>

            {{-- Breadcrumb Items --}}
            @foreach($items as $key => $item)
                @if(isset($item['url']) && $item['url'] && $key < count($items) - 1)
                    <li class="breadcrumb-item"><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></li>
                @elseif($loop->last)
                    <li class="breadcrumb-item active" aria-current="page">{{ $item['title'] }}</li>
                @else
                    <li class="breadcrumb-item">{{ $item['title'] }}</li>
                @endif
            @endforeach
        </ol>
    </nav>
@endif