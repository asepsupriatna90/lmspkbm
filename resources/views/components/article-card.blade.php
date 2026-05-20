<!-- Article Card Component (Bootstrap) -->
<article class="card mb-3 overflow-hidden">
    @if(isset($image))
        <img src="{{ $image }}" class="card-img-top" alt="{{ $title ?? 'Article' }}" style="object-fit:cover; height:12rem;">
    @endif

    <div class="card-body">
        @if(isset($category))
            <span class="badge bg-info text-dark mb-2">{{ $category }}</span>
        @endif

        @if(isset($title))
            <h5 class="card-title mb-2">{{ $title }}</h5>
        @endif

        <p class="card-text text-muted small mb-3">{{ $slot }}</p>

        <div class="d-flex align-items-center justify-content-between small text-muted">
            <div>
                @if(isset($author))
                    <span>By {{ $author }}</span>
                @endif
            </div>
            <div>
                @if(isset($date))
                    <span>{{ $date }}</span>
                @endif
            </div>
        </div>

        @if(isset($link))
            <a href="{{ $link }}" class="btn btn-link p-0 mt-2 small">Baca selengkapnya →</a>
        @endif
    </div>
</article>
