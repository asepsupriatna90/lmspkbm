{{-- ================================================================
    RESPONSIVE TABLE WRAPPER — Mobile-Friendly Table
    
    Usage:
    <x-table-responsive>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><x-badge status="success">Aktif</x-badge></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-table-responsive>
    ================================================================ --}}

@props([
    'striped' => true,
    'hoverable' => true,
    'class' => '',
])

<div class="table-responsive {{ $class }}">
    <table class="table {{ $striped ? 'table-striped' : '' }} {{ $hoverable ? 'table-hover' : '' }} mb-0 text-sm">
        <thead class="table-light">
            <tr>
                <th>{{ $slot }}</th>
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>

    {{-- Mobile-Specific Styles --}}
    <style>
        @media (max-width: 640px) {
            table {
                display: block;
            }

            thead {
                display: none;
            }

            tbody {
                display: block;
            }

            tbody tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #e2e8f0;
                border-radius: 0.5rem;
                padding: 1rem;
            }

            tbody td {
                display: block;
                text-align: right;
                padding-left: 6rem;
                position: relative;
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }

            tbody td:before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                font-weight: 600;
                text-transform: uppercase;
                font-size: 0.75rem;
                color: #475569;
            }
        }
    </style>
</div>
