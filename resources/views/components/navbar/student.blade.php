@props([
    'title' => 'Student Dashboard',
    'extraActions' => [
        [
            'icon' => 'fas fa-question-circle',
            'title' => 'Help',
            'onclick' => '\$dispatch(\'open-modal\', { type: \'help\' })'
        ]
    ]
])

<x-navbar
    :title="$title"
    :extraActions="$extraActions"
    bgColor="bg-blue-50"
    borderColor="border-blue-200"
/>