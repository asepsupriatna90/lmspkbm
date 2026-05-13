{{-- Quick Actions Component --}}
<div class="bg-white rounded-lg shadow p-6 {{ $class ?? '' }}">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $title ?? 'Quick Actions' }}</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($actions ?? [] as $action)
            @php
                $actionUrl = $action['url'] ?? null;
                $actionDisabled = ($action['disabled'] ?? false) || empty($actionUrl) || $actionUrl === '#';
            @endphp
            @if($actionDisabled)
                <div class="flex items-center p-4 bg-gray-50 rounded-lg opacity-70 cursor-not-allowed">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 {{ $action['bgColor'] ?? 'bg-blue-500' }} rounded-lg flex items-center justify-center">
                            <i class="fas {{ $action['icon'] ?? 'fa-plus' }} text-white"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">{{ $action['title'] ?? 'Action' }}</p>
                        <p class="text-xs text-gray-500">Coming Soon</p>
                    </div>
                </div>
            @else
                <a href="{{ $actionUrl }}"
                   class="flex items-center p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors group">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 {{ $action['bgColor'] ?? 'bg-blue-500' }} rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas {{ $action['icon'] ?? 'fa-plus' }} text-white"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">{{ $action['title'] ?? 'Action' }}</p>
                        <p class="text-xs text-gray-500">{{ $action['description'] ?? 'Description' }}</p>
                    </div>
                </a>
            @endif
        @endforeach
    </div>
</div>