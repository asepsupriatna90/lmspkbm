<div class="py-12 text-center">
    <div class="max-w-md mx-auto">
        <h3 class="text-lg font-semibold">{{ $title ?? 'Belum ada data' }}</h3>
        <p class="mt-2 text-sm text-gray-500">{{ $description ?? 'Tidak ada item untuk ditampilkan saat ini.' }}</p>
        @if(isset($primaryAction) && \Illuminate\Support\Facades\Route::has($primaryAction['route']))
            <div class="mt-4">
                <a href="{{ route($primaryAction['route']) }}" class="btn btn-primary">{{ $primaryAction['label'] }}</a>
            </div>
        @endif
    </div>
</div>
