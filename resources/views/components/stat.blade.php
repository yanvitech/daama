@props(['label', 'icon' => 'crate', 'hint' => null, 'hintIcon' => null, 'tone' => 'neutral'])

@php
    $toneClass = match ($tone) {
        'warning' => 'text-warning',
        'danger' => 'text-danger',
        'success' => 'text-success',
        default => 'text-ink-3',
    };
@endphp

<article class="card min-w-0 p-4">
    <div class="flex items-start justify-between gap-2">
        <p class="min-w-0 text-label text-ink-2">{{ $label }}</p>
        <span class="text-ink-3" aria-hidden="true"><x-icon :name="$icon" :size="18" /></span>
    </div>

    <div class="mt-2">{{ $slot }}</div>

    @if ($hint)
        <p class="mt-1 flex items-center gap-1 text-badge font-semibold {{ $toneClass }}">
            @if ($hintIcon)
                <x-icon :name="$hintIcon" :size="12" />
            @endif
            <span>{{ $hint }}</span>
        </p>
    @endif
</article>
