{{-- Glassmorphism Upgrade Modal (Bootstrap-styled) --}}
<div x-data="{ open: @entangle('showUpgradeModal').live }" x-show="open" x-cloak class="d-flex align-items-center justify-content-center" style="position:fixed; inset:0; z-index:1050; background: rgba(0,0,0,0.5);">
    <div class="card" style="max-width:560px;">
        <div class="card-body">
            <div class="d-flex align-items-start">
                <div class="me-3">
                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;"><i class="fas fa-gem"></i></div>
                </div>
                <div>
                    <h5 class="card-title">Fitur Premium Tersedia</h5>
                    <p class="card-text small text-muted">Fitur <strong>{{ $feature ?? 'ini' }}</strong> hanya tersedia di paket Premium dan Enterprise. Upgrade sekarang untuk mengakses fitur lengkap dan meningkatkan pengalaman belajar siswa Anda.</p>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light d-flex justify-content-end gap-2">
            <a href="{{ route('license.upgrade') }}" class="btn btn-primary">Upgrade Sekarang</a>
            <button type="button" @click="open = false" class="btn btn-secondary">Nanti Saja</button>
        </div>
    </div>
</div>