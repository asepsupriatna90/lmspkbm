@props(['title' => 'Tidak ada data', 'description' => '', 'icon' => 'fas fa-inbox'])

<div class="text-center py-5">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-muted mb-3" style="width:64px;height:64px;">
        <i class="{{ $icon }} fs-3"></i>
    </div>
    <h5 class="mb-1">{{ $title }}</h5>
    @if($description)
        <p class="text-muted small mb-3">{{ $description }}</p>
    @endif
    <div>
        {{ $slot }}
    </div>

    @if(isset($primaryAction) && \Illuminate\Support\Facades\Route::has($primaryAction['route']))
        <div class="mt-3">
            <a href="{{ route($primaryAction['route']) }}" class="btn btn-primary">{{ $primaryAction['label'] }}</a>
        </div>
    @endif
</div>
