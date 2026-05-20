@extends('core::layouts.admin')

@section('content')
<div class="container">
    <h1>Update Manager</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>Current version:</strong> <span id="current-version">-</span></p>
            <p><strong>Latest version:</strong> <span id="latest-version">-</span></p>
            <p><strong>Update status:</strong> <span id="update-status">-</span></p>
            <div class="d-flex gap-2">
                <button id="check-btn" class="btn btn-primary">Check Update</button>
                <button id="changelog-btn" class="btn btn-outline-secondary">View Changelog</button>
                <a href="{{ route('admin.settings.update_manager.audits') }}" class="btn btn-info">View Audits</a>
                <button id="prepare-btn" class="btn btn-warning">Prepare & Stage</button>
            </div>
            <pre id="changelog" class="mt-3" style="white-space:pre-wrap"></pre>
        </div>
    </div>

    <!-- Prepare Modal -->
    <div class="modal fade" id="prepareModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Prepare Release</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2">
                <label class="form-label">Release Tag or Asset URL</label>
                <input id="release-tag" class="form-control" placeholder="e.g. v1.2.3 or https://.../asset.zip">
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="performSwap">
                <label class="form-check-label" for="performSwap">Also perform atomic swap (requires server config)</label>
            </div>
            <div class="form-text text-muted">If you choose to perform swap, you must also type <code>yes</code> in the confirmation field below.</div>
            <div class="mt-2">
                <label class="form-label">Confirmation (type <code>yes</code>)</label>
                <input id="confirmText" class="form-control" placeholder="no">
            </div>
            <div id="prepare-result" class="mt-2"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button id="btn-run-prepare" type="button" class="btn btn-primary">Run</button>
          </div>
        </div>
      </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.getElementById('check-btn').addEventListener('click', async () => {
    const res = await fetch("{{ route('admin.settings.update_manager.check') }}", { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }});
    if (! res.ok) return alert('Failed to check');
    const data = await res.json();
    document.getElementById('current-version').textContent = data.current?.version || '-';
    document.getElementById('latest-version').textContent = data.latest?.version || '-';
    document.getElementById('update-status').textContent = (data.latest && data.current && data.latest.version !== data.current.version) ? 'available' : 'up-to-date';
});

document.getElementById('changelog-btn').addEventListener('click', async () => {
    const res = await fetch("{{ route('admin.settings.update_manager.changelog') }}");
    if (! res.ok) return alert('Failed to fetch changelog');
    const data = await res.json();
    document.getElementById('changelog').textContent = data.changelog || 'No changelog available.';
});

document.getElementById('prepare-btn').addEventListener('click', () => {
    var modal = new bootstrap.Modal(document.getElementById('prepareModal'));
    modal.show();
});

document.getElementById('btn-run-prepare').addEventListener('click', async () => {
    const tag = document.getElementById('release-tag').value.trim();
    const perform = document.getElementById('performSwap').checked;
    const confirm = document.getElementById('confirmText').value.trim();
    if (! tag) return alert('Please enter a tag or URL');

    const payload = new URLSearchParams();
    payload.append('tag', tag);
    if (perform) payload.append('perform', '1');
    if (confirm) payload.append('confirm', confirm);

    const res = await fetch("{{ route('admin.settings.update_manager.run') }}", {method:'POST', body: payload, headers:{'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')}});
    const json = await res.json().catch(() => null);
    document.getElementById('prepare-result').textContent = json?.message || json?.error || JSON.stringify(json) || 'No response';
});
</script>
@endpush
