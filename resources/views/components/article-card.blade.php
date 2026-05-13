<!-- Article Card Component -->
<article class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow overflow-hidden">
    @if(isset($image))
        <div class="h-48 bg-slate-200 overflow-hidden">
            <img src="{{ $image }}" alt="{{ $title ?? 'Article' }}" class="w-full h-full object-cover hover:scale-105 transition-transform">
        </div>
    @endif

    <div class="p-4">
        @if(isset($category))
            <span class="inline-block text-xs bg-sky-100 text-sky-700 px-2 py-1 rounded mb-2">{{ $category }}</span>
        @endif

        @if(isset($title))
            <h3 class="font-bold text-lg mb-2 line-clamp-2">{{ $title }}</h3>
        @endif

        <p class="text-slate-600 text-sm mb-3 line-clamp-3">{{ $slot }}</p>

        <div class="flex items-center justify-between text-xs text-slate-500">
            @if(isset($author))
                <span>By {{ $author }}</span>
            @endif

            @if(isset($date))
                <span>{{ $date }}</span>
            @endif
        </div>

        @if(isset($link))
            <a href="{{ $link }}" class="inline-block mt-3 text-sky-600 hover:text-sky-700 font-medium text-sm">
                Baca selengkapnya →
            </a>
        @endif
    </div>
</article>
