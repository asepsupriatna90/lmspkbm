@extends('core::layouts.admin')

@section('content')
<div class="container">
    <h1>System Update Audit</h1>

    <div class="card">
        <div class="card-body">
            @if(isset($audits) && method_exists($audits, 'count') && $audits->count())
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Event</th>
                            <th>User</th>
                            <th>Data</th>
                            <th>At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($audits as $a)
                        <tr>
                            <td>{{ $a->id }}</td>
                            <td>{{ $a->event }}</td>
                            <td>{{ $a->user_id ?? '-' }}</td>
                            <td><pre style="white-space:pre-wrap">{{ json_encode($a->data, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre></td>
                            <td>{{ $a->created_at }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-2">{{ $audits->links() }}</div>
            @else
            <p class="text-muted">No audit records found.</p>
            @endif
        </div>
    </div>
</div>
@endsection
