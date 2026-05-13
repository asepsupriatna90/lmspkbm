@props(['title', 'description' => null])

<div class="bg-white shadow rounded-lg p-6">
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
            @if($description)
                <p class="mt-2 text-sm text-gray-500">{{ $description }}</p>
            @endif
        </div>
    </div>
</div>