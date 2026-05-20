<div class="modal fade" id="announcementCreateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengumuman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @include('cms::admin.announcements.partials.form', ['mode' => 'create'])
            </div>
        </div>
    </div>
</div>

@if(isset($selectedAnnouncement))
    <div class="modal fade" id="announcementEditModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pengumuman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @include('cms::admin.announcements.partials.form', ['mode' => 'edit', 'announcement' => $selectedAnnouncement])
                </div>
            </div>
        </div>
    </div>
@endif
