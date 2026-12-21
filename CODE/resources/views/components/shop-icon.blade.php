@props(['name'])
@php
    $paths = [
        'home' => 'M3 10 12 3l9 7v10H15v-6H9v6H3z',
        'smartphones' => 'M7 2h10q2 0 2 2v16q0 2-2 2H7q-2 0-2-2V4q0-2 2-2z M10 18h4',
        'laptops' => 'M4 17V5h16v12M2 17h20l-2 3H4z',
        'accessories' => 'M3 16v-4a9 9 0 0 1 18 0v4M3 13h5v8H5q-2 0-2-2zM21 13h-5v8h3q2 0 2-2z',
        'grid' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'user' => 'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M4 21a8 7 0 0 1 16 0',
        'orders' => 'M5 3h14v18l-3.5-2-3.5 2-3.5-2L5 21zM9 8h6M9 12h6',
        'cart' => 'M2 3h3l3 12h11l3-9H6M11 20a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0M20 20a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0',
        'filter' => 'M3 7h4m4 0h10M3 17h10m4 0h4M11 7a2 2 0 1 1-4 0 2 2 0 0 1 4 0M17 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0',
    ];
@endphp
<svg class="shop-icon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="{{ $paths[$name] }}"/>
</svg>
