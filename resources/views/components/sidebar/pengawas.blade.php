@php
    $safeRoute = function (string $name): string {
        return \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
    };
@endphp

@props([
    'menuItems' => [
        [
            'title' => 'Dashboard',
            'icon' => 'fas fa-home',
            'route' => 'pengawas.dashboard',
            'url' => $safeRoute('pengawas.dashboard')
        ],
        [
            'title' => 'Jadwal Pengawasan',
            'icon' => 'fas fa-calendar-check',
            'route' => 'pengawas.jadwal',
            'disabled' => true,
            'url' => null
        ],
        [
            'title' => 'Monitoring Ujian',
            'icon' => 'fas fa-desktop',
            'route' => 'pengawas.monitoring',
            'disabled' => true,
            'url' => null
        ],
        [
            'title' => 'Log Pengawasan',
            'icon' => 'fas fa-clipboard-list',
            'route' => 'pengawas.logs',
            'disabled' => true,
            'url' => null
        ]
    ]
])

<x-sidebar
    :menuItems="$menuItems"
    brand="PKBM Pengawas"
    brandIcon="fas fa-user-shield"
    brandRoute="pengawas.dashboard"
    bgColor="bg-yellow-800"
/>
