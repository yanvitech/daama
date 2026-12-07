{{--
    Jeu d'icônes minimal, tracé 1,75 px, courant de couleur hérité.
    Toujours accompagné d'un texte : aucune information portée par l'icône seule.
--}}
@props(['name' => 'check', 'size' => 18])

@php
    $paths = [
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'alert' => '<path d="M12 9v4m0 4h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 8h.01"/>',
        'crate' => '<path d="M3 7h18v10H3z"/><path d="M3 12h18M8 7v10M16 7v10"/>',
        'bottle' => '<path d="M10 2h4v3l1.5 2.5a4 4 0 0 1 .5 2V20a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2V9.5a4 4 0 0 1 .5-2L10 5z"/><path d="M8 13h8"/>',
    ];
@endphp

<svg
    {{ $attributes->merge(['class' => 'shrink-0']) }}
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.75"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    focusable="false"
>{!! $paths[$name] ?? $paths['info'] !!}</svg>
