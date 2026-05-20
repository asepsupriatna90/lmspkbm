<!-- Admin Table Component (Bootstrap) -->
<div class="card">
    @if(isset($title))
        <div class="card-header">
            <h5 class="mb-0">{{ $title }}</h5>
            @if(isset($description))
                <small class="text-muted">{{ $description }}</small>
            @endif
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-light">
                <tr>
                    @foreach($headers ?? [] as $header)
                        <th scope="col" class="small text-secondary">{{ $header }}</th>
                    @endforeach
                    @if(isset($actions) && $actions)
                        <th scope="col" class="small">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($rows ?? [] as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td class="small text-secondary">{{ $cell }}</td>
                        @endforeach
                        @if(isset($actions) && $actions)
                            <td class="small">
                                <div class="d-flex gap-2">
                                    <span class="text-muted">Edit <small class="text-uppercase">Coming Soon</small></span>
                                    <span class="text-muted">Delete <small class="text-uppercase">Coming Soon</small></span>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headers ?? []) + (isset($actions) && $actions ? 1 : 0) }}" class="text-center text-muted py-3">
                            Tidak ada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
