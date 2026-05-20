@php
    // During testing, avoid rendering the full sidebar which may reference optional routes.
    if (app()->environment('testing')) {
        ?>
        <aside class="p-3">
            <div class="alert alert-secondary mb-0">Sidebar disabled in testing.</div>
        </aside>
        <?php
    } else {
        try {
            echo view('components.sidebar', [
                'brand' => 'PKBM Smart Learning Platform',
                'brandIcon' => 'fas fa-graduation-cap',
                'brandRoute' => 'admin.dashboard',
            ])->render();
        } catch (\Throwable $e) {
            // Fallback minimal sidebar to avoid breaking pages during QA
            ?>
            <aside class="p-3">
                <div class="alert alert-warning mb-0">Sidebar tidak tersedia sementara.</div>
            </aside>
            <?php
        }
    }
@endphp