{{-- Quick Actions Component (Bootstrap) --}}
<div class="card {{ $class ?? '' }}">
    <div class="card-body">
        <h5 class="card-title mb-3">{{ $title ?? 'Quick Actions' }}</h5>
        <div class="row g-3">
            @foreach($actions ?? [] as $action)
                    @php
                    $actionUrl = $action['url'] ?? null;
                    $actionDisabled = ($action['disabled'] ?? false) || empty($actionUrl);
                    $bgClass = $action['bgColor'] ?? 'bg-primary';
                @endphp

                <div class="col-12 col-sm-6 col-lg-4">
                    @if($actionDisabled)
                        <div class="d-flex align-items-center p-3 bg-light rounded opacity-75">
                            <div class="me-3">
                                <div class="d-flex align-items-center justify-content-center rounded" style="width:40px;height:40px;" class="{{ $bgClass }}">
                                    <i class="fas {{ $action['icon'] ?? 'fa-plus' }} text-white"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 small fw-semibold text-dark">{{ $action['title'] ?? 'Action' }}</p>
                                <p class="mb-0 small text-muted">Segera</p>
                            </div>
                        </div>
                    @else
                        <a href="{{ $actionUrl }}" class="d-flex align-items-center p-3 bg-light rounded text-decoration-none hover-shadow">
                            <div class="me-3">
                                <div class="d-flex align-items-center justify-content-center rounded {{ $bgClass }}" style="width:40px;height:40px;">
                                    <i class="fas {{ $action['icon'] ?? 'fa-plus' }} text-white"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 small fw-semibold text-dark">{{ $action['title'] ?? 'Action' }}</p>
                                <p class="mb-0 small text-muted">{{ $action['description'] ?? 'Description' }}</p>
                            </div>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>