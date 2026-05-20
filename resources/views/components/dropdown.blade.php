@props([
    'label' => 'Menu',
])

<div x-data="{ open: false }" class="position-relative d-inline-block text-start">
    <button type="button" @click="open = !open" :aria-expanded="open" class="btn btn-light btn-sm d-inline-flex align-items-center">
        {{ $label }}
    </button>

    <div x-show="open" x-cloak @click.outside="open = false" role="menu" class="position-absolute end-0 mt-2 shadow dropdown-menu show" style="min-width:12rem;">
        {{ $slot }}
    </div>
</div>
