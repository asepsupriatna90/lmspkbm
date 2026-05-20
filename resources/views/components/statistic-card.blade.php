{{-- Statistic Card Component --}}
<div class="card {{ $class ?? '' }}">
    <div class="card-body d-flex align-items-center">
        <div class="flex-shrink-0">
            <div class="d-flex align-items-center justify-content-center rounded me-3" style="width:48px;height:48px; background:var(--bs-primary);">
                <i class="fas {{ $icon ?? 'fa-chart-bar' }} text-white"></i>
            </div>
        </div>
        <div class="flex-grow-1">
            <dt class="small text-muted mb-0">{{ $title ?? 'Statistic' }}</dt>
            <dd class="h4 mb-0">{{ $value ?? '0' }}</dd>
            @if(isset($change))
                <div class="mt-1 small">
                    <span class="{{ $changeType === 'increase' ? 'text-success' : 'text-danger' }}">
                        <i class="fas fa-arrow-{{ $changeType === 'increase' ? 'up' : 'down' }} me-1"></i>
                        {{ $change }}%
                    </span>
                    <span class="text-muted ms-2">vs last month</span>
                </div>
            @endif
        </div>
    </div>
</div>