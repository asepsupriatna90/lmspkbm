{{-- Table Component --}}
@props([
    'title' => null,
    'description' => null,
    'headers' => [],
    'rows' => [],
    'actions' => [],
    'striped' => true,
    'hover' => true,
    'bordered' => false,
    'compact' => false,
    'responsive' => true,
    'emptyMessage' => 'No data available',
    'pagination' => null
])

<div class="card mb-3 {{ $class ?? '' }}">
    {{-- Header --}}
    @if($title)
        <div class="card-header">
            <h3 class="h6 mb-0">{{ $title }}</h3>
            @if($description)
                <p class="small text-muted mb-0">{{ $description }}</p>
            @endif
        </div>
    @endif

    {{-- Table --}}
    <div class="{{ $responsive ? 'table-responsive' : '' }}">
        <table class="table mb-0 {{ $striped ? 'table-striped' : '' }} {{ $hover ? 'table-hover' : '' }} {{ $bordered ? 'table-bordered' : '' }} {{ $compact ? 'table-sm' : '' }}">
            {{-- Table Header --}}
            @if(count($headers) > 0)
                <thead class="table-light">
                    <tr>
                        @foreach($headers as $header)
                            <th scope="col">{{ $header }}</th>
                        @endforeach
                        @if(count($actions) > 0)
                            <th scope="col">Actions</th>
                        @endif
                    </tr>
                </thead>
            @endif

            {{-- Table Body --}}
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        @foreach($row as $key => $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                        @if(count($actions) > 0)
                            <td class="px-3 py-2 small">
                                <div class="d-flex align-items-center gap-2">
                                    @foreach($actions as $action)
                                            @if(isset($action['type']) && $action['type'] === 'dropdown')
                                                {{-- Dropdown Actions (Alpine) --}}
                                                <div class="position-relative" x-data="{ open: false }">
                                                    <button @click="open = !open" class="btn btn-sm btn-light p-1">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <div x-show="open" @click.outside="open = false" class="position-absolute end-0 mt-2 shadow dropdown-menu show" style="min-width:12rem; z-index:1050;">
                                                        @foreach($action['items'] ?? [] as $item)
                                                                @php
                                                                $itemUrl = $item['url'] ?? null;
                                                                $itemDisabled = ($item['disabled'] ?? false) || empty($itemUrl);
                                                            @endphp
                                                            @if($itemDisabled)
                                                                <span class="dropdown-item disabled {{ $item['class'] ?? '' }}"><i class="{{ $item['icon'] ?? '' }} me-2"></i>{{ $item['label'] ?? 'Coming Soon' }}</span>
                                                            @else
                                                                <a href="{{ $itemUrl }}" @if(isset($item['onclick'])) @click="{{ $item['onclick'] }}" @endif class="dropdown-item {{ $item['class'] ?? '' }}"><i class="{{ $item['icon'] ?? '' }} me-2"></i>{{ $item['label'] }}</a>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                        @else
                                            {{-- Single Action --}}
                                            @php
                                                $actionUrl = $action['url'] ?? null;
                                                $actionDisabled = ($action['disabled'] ?? false) || empty($actionUrl);
                                            @endphp
                                            @if($actionDisabled)
                                                <span class="text-muted {{ $action['class'] ?? '' }}" title="Coming Soon"><i class="{{ $action['icon'] ?? '' }}"></i></span>
                                            @else
                                                <a href="{{ $actionUrl }}" class="{{ $action['class'] ?? '' }}" title="{{ $action['title'] ?? '' }}"><i class="{{ $action['icon'] }}"></i></a>
                                            @endif
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="{{ count($headers) + (count($actions) > 0 ? 1 : 0) }}"
                            class="text-center py-4 text-muted"
                        >
                            <i class="fas fa-inbox text-muted fs-3 mb-2 d-block"></i>
                            {{ $emptyMessage }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($pagination)
        <div class="card-footer bg-light">
            {{ $pagination }}
        </div>
    @endif
</div>