{{-- Upgrade Banner Component --}}
@props(['feature', 'message' => null])

<div class="alert alert-primary rounded shadow mb-4 position-relative overflow-hidden">
    <div class="d-flex align-items-center justify-content-between">
        <div class="flex-grow-1 me-3">
            <h5 class="mb-1">🚀 Upgrade untuk Fitur Lengkap</h5>
            <p class="mb-0 text-white-50">
                @if($message)
                    {{ $message }}
                @else
                    Fitur <strong>{{ $feature }}</strong> tersedia di paket Premium dan Enterprise.
                @endif
            </p>
        </div>

        <div>
            <a href="{{ route('license.upgrade') }}" class="btn btn-light btn-sm">
                <i class="fas fa-rocket me-1"></i> Upgrade Sekarang
            </a>
        </div>
    </div>
</div>