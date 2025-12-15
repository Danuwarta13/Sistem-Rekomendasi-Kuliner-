@props(['href', 'active'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => ($active ? 'menu-item-active' : 'menu-item-inactive') . ' menu-item group flex items-center gap-2']) }} aria-current="{{ $active ? 'page' : false }}">

    {{-- Slot khusus untuk ikon --}}
    <span class="menu-item-icon">
        {{ $icon ?? '' }}
    </span>

    {{-- Slot utama (teks menu) --}}
    <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
        {{ $slot }}
    </span>
</a>
