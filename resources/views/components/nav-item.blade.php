{{-- Entrée de navigation : lien réel si la route existe, sinon entrée désactivée. --}}
@props(['label', 'icon', 'route' => null, 'active' => false])

@if ($route && Route::has($route))
    <a
        href="{{ route($route) }}"
        @if ($active) aria-current="page" @endif
        {{ $attributes->class([
            'flex items-center gap-2.5 rounded-sm px-3 py-2 text-dense font-semibold transition-colors',
            'bg-on-primary/10 text-on-primary' => $active,
            'text-on-primary/75 hover:bg-on-primary/10 hover:text-on-primary' => ! $active,
        ]) }}
    >
        <x-icon :name="$icon" :size="18" />
        <span>{{ $label }}</span>
    </a>
@else
    <span
        {{ $attributes->class('flex cursor-not-allowed items-center gap-2.5 rounded-sm px-3 py-2 text-dense font-medium text-on-primary/40') }}
        aria-disabled="true"
        title="{{ $label }} — bientôt disponible"
    >
        <x-icon :name="$icon" :size="18" />
        <span>{{ $label }}</span>
        <span class="sr-only">(bientôt disponible)</span>
    </span>
@endif
