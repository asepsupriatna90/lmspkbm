@php
    $subject = $subject ?? null;
    $action = $action ?? route('admin.subjects.store');
    $method = strtoupper($method ?? 'POST');
    $submitLabel = $submitLabel ?? 'Simpan';
@endphp

<form method="POST" action="{{ $action }}" class="container-sm mt-3">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <x-form-input
        name="code"
        label="Kode"
        :value="old('code', $subject->code ?? '')"
        required
    />

    <x-form-input
        name="name"
        label="Nama"
        :value="old('name', $subject->name ?? '')"
        required
    />

    <x-form-textarea
        name="description"
        label="Deskripsi"
        :value="old('description', $subject->description ?? '')"
    />

    <div class="mt-4 d-flex justify-content-end gap-2">
        <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">Batal</a>
        <x-button type="submit">{{ $submitLabel }}</x-button>
    </div>
</form>
