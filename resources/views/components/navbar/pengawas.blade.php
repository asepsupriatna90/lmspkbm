@props([
    'title' => 'Pengawas Dashboard',
    'extraActions' => []
])

<x-navbar
    :title="$title"
    :extraActions="$extraActions"
    bgColor="bg-yellow-50"
    borderColor="border-yellow-200"
/>
