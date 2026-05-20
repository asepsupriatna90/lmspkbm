<!-- Feature Card Component (Bootstrap) -->
<div class="card mb-3">
    <div class="card-body">
        @if(isset($icon))
            <div class="mb-3 fs-2">{!! $icon !!}</div>
        @endif

        @if(isset($title))
            <h5 class="card-title">{{ $title }}</h5>
        @endif

        <p class="card-text text-muted small">{{ $slot }}</p>

        @if(isset($link))
            <a href="{{ $link }}" class="btn btn-link p-0 mt-2 d-inline-block">Learn more →</a>
        @endif
    </div>
</div>
