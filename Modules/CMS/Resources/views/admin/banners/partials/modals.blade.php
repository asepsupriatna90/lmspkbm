<div class="modal fade" id="bannerCreateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @include('cms::admin.banners.partials.form', ['mode' => 'create'])
            </div>
        </div>
    </div>
</div>

@if(isset($selectedBanner))
    <div class="modal fade" id="bannerEditModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @include('cms::admin.banners.partials.form', ['mode' => 'edit', 'banner' => $selectedBanner])
                </div>
            </div>
        </div>
    </div>
@endif
