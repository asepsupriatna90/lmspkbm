<!-- Admin Table Component -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    @if(isset($title))
        <div class="border-b p-4">
            <h3 class="font-semibold">{{ $title }}</h3>
            @if(isset($description))
                <p class="text-sm text-slate-500">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b">
                <tr>
                    @foreach($headers ?? [] as $header)
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">{{ $header }}</th>
                    @endforeach
                    @if(isset($actions) && $actions)
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($rows ?? [] as $row)
                    <tr class="border-b hover:bg-slate-50">
                        @foreach($row as $cell)
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $cell }}</td>
                        @endforeach
                        @if(isset($actions) && $actions)
                            <td class="px-6 py-4 text-sm">
                                <div class="flex gap-2">
                                    <span class="text-gray-400 cursor-not-allowed">Edit <span class="ml-1 text-[10px] uppercase tracking-[0.2em]">Coming Soon</span></span>
                                    <span class="text-gray-400 cursor-not-allowed">Delete <span class="ml-1 text-[10px] uppercase tracking-[0.2em]">Coming Soon</span></span>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headers ?? []) + (isset($actions) && $actions ? 1 : 0) }}" class="px-6 py-4 text-center text-slate-500">
                            No data available
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
