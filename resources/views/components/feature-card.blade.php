<!-- Feature Card Component -->
<div class="p-6 bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
    @if(isset($icon))
        <div class="text-4xl mb-4">{{ $icon }}</div>
    @endif

    @if(isset($title))
        <h3 class="text-lg font-semibold mb-2">{{ $title }}</h3>
    @endif

    <p class="text-slate-600 text-sm">{{ $slot }}</p>

    @if(isset($link))
        <a href="{{ $link }}" class="inline-block mt-4 text-sky-600 hover:text-sky-700 font-medium">
            Learn more →
        </a>
    @endif
</div>
