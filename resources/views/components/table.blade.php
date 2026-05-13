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

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    {{-- Header --}}
    @if($title)
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
            @if($description)
                <p class="mt-1 text-sm text-gray-600">{{ $description }}</p>
            @endif
        </div>
    @endif

    {{-- Table --}}
    <div class="{{ $responsive ? 'overflow-x-auto' : '' }}">
        <table class="w-full {{ $compact ? 'text-sm' : '' }}">
            {{-- Table Header --}}
            @if(count($headers) > 0)
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        @foreach($headers as $header)
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $header }}
                            </th>
                        @endforeach
                        @if(count($actions) > 0)
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        @endif
                    </tr>
                </thead>
            @endif

            {{-- Table Body --}}
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($rows as $row)
                    <tr class="{{ $hover ? 'hover:bg-gray-50' : '' }} {{ $striped && $loop->even ? 'bg-gray-50' : '' }}">
                        @foreach($row as $key => $cell)
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $cell }}
                            </td>
                        @endforeach
                        @if(count($actions) > 0)
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-3">
                                    @foreach($actions as $action)
                                        @if(isset($action['type']) && $action['type'] === 'dropdown')
                                            {{-- Dropdown Actions --}}
                                            <div class="relative" x-data="{ open: false }">
                                                <button
                                                    @click="open = !open"
                                                    class="text-gray-400 hover:text-gray-600 p-1 rounded-full hover:bg-gray-100"
                                                >
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <div
                                                    x-show="open"
                                                    @click.away="open = false"
                                                    x-transition
                                                    class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 border border-gray-200"
                                                >
                                                    <div class="py-1">
                                                        @foreach($action['items'] ?? [] as $item)
                                                            @php
                                                                $itemUrl = $item['url'] ?? null;
                                                                $itemDisabled = ($item['disabled'] ?? false) || empty($itemUrl) || $itemUrl === '#';
                                                            @endphp
                                                            @if($itemDisabled)
                                                                <span class="block px-4 py-2 text-sm text-gray-400 cursor-not-allowed {{ $item['class'] ?? '' }}">
                                                                    <i class="{{ $item['icon'] ?? '' }} mr-2"></i>
                                                                    {{ $item['label'] ?? 'Coming Soon' }}
                                                                </span>
                                                            @else
                                                                <a
                                                                    href="{{ $itemUrl }}"
                                                                    @if(isset($item['onclick'])) @click="{{ $item['onclick'] }}" @endif
                                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $item['class'] ?? '' }}"
                                                                >
                                                                    <i class="{{ $item['icon'] ?? '' }} mr-2"></i>
                                                                    {{ $item['label'] }}
                                                                </a>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            {{-- Single Action --}}
                                            @php
                                                $actionUrl = $action['url'] ?? null;
                                                $actionDisabled = ($action['disabled'] ?? false) || empty($actionUrl) || $actionUrl === '#';
                                            @endphp
                                            @if($actionDisabled)
                                                <span
                                                    class="text-gray-400 cursor-not-allowed {{ $action['class'] ?? '' }}"
                                                    title="Coming Soon"
                                                >
                                                    <i class="{{ $action['icon'] ?? '' }}"></i>
                                                </span>
                                            @else
                                                <a
                                                    href="{{ $actionUrl }}"
                                                    @if(isset($action['onclick'])) @click="{{ $action['onclick'] }}" @endif
                                                    class="text-{{ $action['color'] ?? 'blue' }}-600 hover:text-{{ $action['color'] ?? 'blue' }}-900 {{ $action['class'] ?? '' }}"
                                                    title="{{ $action['title'] ?? '' }}"
                                                >
                                                    <i class="{{ $action['icon'] }}"></i>
                                                </a>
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
                            class="px-6 py-12 text-center text-sm text-gray-500"
                        >
                            <i class="fas fa-inbox text-gray-400 text-2xl mb-2 block"></i>
                            {{ $emptyMessage }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($pagination)
        <div class="border-t border-gray-200 px-6 py-3 bg-gray-50">
            {{ $pagination }}
        </div>
    @endif
</div>