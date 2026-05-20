@php
    $featureGate = app(\Modules\License\Services\FeatureGate::class);
@endphp

@if(! $featureGate->check('branding_removable'))
    <footer class="border-top bg-white py-3 text-center small text-muted">
        Produk ini menggunakan paket Free. Branding PKBM Smart Learning Platform wajib muncul pada versi Free.
    </footer>
@endif
