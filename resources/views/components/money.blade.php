{{--
    Montant FCFA — l'unité est toujours plus petite et secondaire,
    le nombre reste en chiffres tabulaires pour l'alignement en colonne.
--}}
@props(['amount', 'size' => 'display'])

@php
    $value = (int) $amount;

    $amountClasses = match ($size) {
        'display' => 'text-display',
        'h2' => 'text-h2',
        'h3' => 'text-h3',
        'dense' => 'text-dense',
        default => 'text-body',
    };

    $unitClasses = in_array($size, ['display', 'h2', 'h3'], true) ? 'text-dense' : 'text-badge';
@endphp

<span {{ $attributes->class(['num whitespace-nowrap', $amountClasses]) }}>{{ \App\Support\Money::amount($value) }}<span class="ml-1 font-bold text-ink-3 {{ $unitClasses }}">{{ \App\Support\Money::CURRENCY }}</span></span>
