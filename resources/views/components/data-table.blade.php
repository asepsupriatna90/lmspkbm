@props([
    'headers' => [],
])

<div class="card mb-3">
    <div class="table-responsive">
        <table class="table table-hover table-striped mb-0 table-sm align-middle">
            @if(!empty($headers))
                <thead class="table-light">
                    <tr>
                        @foreach($headers as $header)
                            <th class="fw-semibold">{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody>
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
