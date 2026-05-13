@props([
    'title' => 'Tutor Dashboard',
    'extraActions' => [
        [
            'icon' => 'fas fa-plus',
            'title' => 'Create Content',
            'onclick' => '\$dispatch(\'open-modal\', { type: \'create-content\' })'
        ],
        [
            'icon' => 'fas fa-users',
            'title' => 'Student Messages',
            'onclick' => '\$dispatch(\'open-modal\', { type: \'messages\' })'
        ]
    ]
])

<x-navbar
    :title="$title"
    :extraActions="$extraActions"
    bgColor="bg-green-50"
    borderColor="border-green-200"
/>