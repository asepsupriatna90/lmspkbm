@props(['action' => '#', 'method' => 'POST', 'formId' => 'paketForm', 'paket' => null])
<form method="POST" action="{{ $action }}" id="{{ $formId }}">
    @csrf
    @if(strtoupper($method) !== 'POST')
        @method($method)
    @endif

    @include('academic::admin.partials.form-errors')

    <div class="mb-3">
        <label class="form-label">Nama Paket</label>
        <input name="nama" value="{{ old('nama', optional($paket)->nama) }}" class="form-control @error('nama') is-invalid @enderror">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kode</label>
        <input name="kode" value="{{ old('kode', optional($paket)->kode) }}" class="form-control @error('kode') is-invalid @enderror">
        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    @include('academic::admin.partials.form-actions')
</form>