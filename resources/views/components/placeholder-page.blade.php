<div class="py-12">
    <div class="max-w-3xl mx-auto text-center">
        <h1 class="text-2xl font-bold">{{ $title ?? 'Halaman Dalam Pengembangan' }}</h1>
        <p class="mt-4 text-gray-600">{{ $message ?? 'Fitur ini sedang dalam tahap pengembangan. Silakan kembali nanti.' }}</p>
        @if(isset($phase))
            <p class="mt-2 text-sm text-gray-400">Phase: {{ $phase }}</p>
        @endif
    </div>
</div>
