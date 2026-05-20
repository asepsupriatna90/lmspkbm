@php($attributes = $attributes ?? new \Illuminate\View\ComponentAttributeBag)
@props([
    'title' => 'Admin Dashboard',
    'extraActions' => [
        [
            'icon' => 'fas fa-plus',
            'title' => 'Quick Add',
            'onclick' => "\$dispatch('open-modal', { type: 'quick-add' })"
        ],
        [
            'icon' => 'fas fa-sync',
            'title' => 'Refresh',
            'onclick' => "window.location.reload()"
        ]
    ],
    'class' => ''
])

{{-- Ensure $attributes is always defined for Blade components --}}
<x-navbar :title="$title" :extraActions="$extraActions" :class="$class" {{$attributes}} />