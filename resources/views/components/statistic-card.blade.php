{{-- Statistic Card Component --}}
<div class="bg-white rounded-lg shadow p-6 {{ $class ?? '' }}">
    <div class="flex items-center">
        <div class="flex-shrink-0">
            <div class="w-12 h-12 {{ $bgColor ?? 'bg-blue-500' }} rounded-lg flex items-center justify-center">
                <i class="fas {{ $icon ?? 'fa-chart-bar' }} text-white text-lg"></i>
            </div>
        </div>
        <div class="ml-4 flex-1">
            <dt class="text-sm font-medium text-gray-500 truncate">
                {{ $title ?? 'Statistic' }}
            </dt>
            <dd class="text-2xl font-semibold text-gray-900">
                {{ $value ?? '0' }}
            </dd>
            @if(isset($change))
                <div class="flex items-center mt-1">
                    <span class="text-sm {{ $changeType === 'increase' ? 'text-green-600' : 'text-red-600' }}">
                        <i class="fas fa-arrow-{{ $changeType === 'increase' ? 'up' : 'down' }} mr-1"></i>
                        {{ $change }}%
                    </span>
                    <span class="text-sm text-gray-500 ml-2">vs last month</span>
                </div>
            @endif
        </div>
    </div>
</div>