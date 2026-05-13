@props([
    'title' => 'Admin Dashboard',
    'extraActions' => [
        [
            'icon' => 'fas fa-plus',
            'title' => 'Quick Add',
            'onclick' => '\$dispatch(\'open-modal\', { type: \'quick-add\' })'
        ],
        [
            'icon' => 'fas fa-sync',
            'title' => 'Refresh',
            'onclick' => "window.location.reload()"
        ]
    ]
])

<x-navbar :title="$title" :extraActions="$extraActions" />