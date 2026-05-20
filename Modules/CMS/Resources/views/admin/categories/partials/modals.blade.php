@php $open = $openModal ?? null; @endphp

<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $open === 'edit' ? 'Edit Kategori' : 'Tambah Kategori' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('cms::admin.categories.partials.form')
            </div>
        </div>
    </div>
</div>

@if(!empty($open))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var el = document.getElementById('categoryModal');
            if (el) {
                var modal = new bootstrap.Modal(el);
                modal.show();
            }
        });
    </script>
@endif
