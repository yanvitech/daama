@extends('layouts.app')

@section('title', 'Tableau de bord — Daama')
@section('breadcrumb', 'Tableau de bord')

@section('content')
    {{-- 1. Chiffres du jour ---------------------------------------------------- --}}
    <section aria-labelledby="titre-du-jour">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h1 id="titre-du-jour" class="text-h1 text-ink">Aujourd’hui</h1>
                <p class="mt-1 text-dense text-ink-2">Dépôt Cotonou · tournée du matin</p>
            </div>

            <p class="text-right">
                <span class="block text-badge font-semibold text-ink-3">Recette prévue</span>
                <x-money :amount="$today['expected']" size="dense" />
            </p>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <x-stat label="Encaissé" icon="wallet">
                <p><x-money :amount="$today['collected']" size="h3" /></p>
                <p class="mt-1 flex items-center gap-1 text-badge font-semibold text-ink-3">
                    <x-icon name="check" :size="12" />
                    <span>{{ $today['collected_ratio'] }} % du prévu</span>
                </p>
            </x-stat>

            <x-stat label="Livraisons" icon="truck">
                <p class="num text-h2 text-ink">{{ $today['deliveries'] }}</p>
                <p class="mt-1 text-badge font-semibold text-ink-3">{{ $today['shops'] }} buvettes</p>
            </x-stat>

            <x-stat label="Reste à recouvrer" icon="receipt">
                <p><x-money :amount="$today['outstanding']" size="h3" /></p>
                <p class="mt-1 text-badge font-semibold text-ink-3">à encaisser ce soir</p>
            </x-stat>

            <x-stat
                label="Casiers dehors"
                icon="crate"
                :hint="'plus ancien : '.$crates['oldest_days'].' jours'"
                :hint-icon="$crates['oldest_days'] > 14 ? 'alert' : null"
                :tone="$crates['oldest_days'] > 14 ? 'danger' : 'neutral'"
            >
                <p class="num text-h2 text-ink">{{ $crates['out'] }}</p>
            </x-stat>
        </div>
    </section>

    <div class="mt-8 grid items-start gap-4 lg:grid-cols-[1.35fr_1fr]">

        {{-- 2. Dernières livraisons -------------------------------------------- --}}
        <section class="card min-w-0 overflow-hidden" aria-labelledby="titre-livraisons">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line-soft px-4 py-3">
                <h2 id="titre-livraisons" class="text-h3 text-ink">Dernières livraisons</h2>
                <span class="text-badge font-semibold text-ink-3">{{ count($deliveries) }} sur {{ $today['deliveries'] }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="table-daama">
                    <thead>
                        <tr>
                            <th scope="col">Buvette</th>
                            <th scope="col" class="hidden sm:table-cell">Livreur</th>
                            <th scope="col" class="hidden text-right sm:table-cell">Casiers</th>
                            <th scope="col" class="text-right">Montant</th>
                            <th scope="col" class="text-right sm:text-left">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($deliveries as $row)
                            <tr>
                                <td class="font-semibold text-ink">
                                    {{ $row['shop'] }}
                                    <span class="num block text-badge font-medium text-ink-3">{{ $row['ref'] }} · {{ $row['time'] }}</span>
                                </td>
                                <td class="hidden text-ink-2 sm:table-cell">{{ $row['driver'] }}</td>
                                <td class="num hidden text-right sm:table-cell">{{ $row['crates'] }}</td>
                                <td class="text-right"><x-money :amount="$row['amount']" size="dense" /></td>
                                <td class="text-right sm:text-left">
                                    <span class="badge badge-{{ $row['tone'] }}">
                                        <x-icon :name="$row['icon']" :size="12" />
                                        {{ $row['label'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 3. À surveiller ---------------------------------------------------- --}}
        <section class="card min-w-0 p-4" aria-labelledby="titre-alertes">
            <h2 id="titre-alertes" class="text-h3 text-ink">À surveiller</h2>
            <p class="mt-1 text-badge font-semibold text-ink-3">Ce qui coûte de l’argent si on ne s’en occupe pas</p>

            <ul class="mt-3 space-y-2">
                @foreach ($alerts as $alert)
                    <li class="alert alert-{{ $alert['tone'] }}">
                        <x-icon :name="$alert['icon']" />
                        <span>
                            <strong class="block font-bold">{{ $alert['title'] }}</strong>
                            <span class="font-medium">{{ $alert['detail'] }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>

            {{-- Casiers : quatre états, jamais une seule couleur. --}}
            <div class="mt-4 border-t border-line-soft pt-3">
                <h3 class="text-label text-ink-2">Où sont les casiers</h3>
                <ul class="mt-2 space-y-1.5 text-dense">
                    <li class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2 text-ink-2"><x-icon name="box" :size="16" /> Au dépôt</span>
                        <span class="num font-bold text-ink">{{ $crates['at_depot'] }}</span>
                    </li>
                    <li class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2 text-ink-2"><x-icon name="users" :size="16" /> Chez les buvettes</span>
                        <span class="num font-bold text-ink">{{ $crates['out'] }}</span>
                    </li>
                    <li class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2 text-ink-2"><x-icon name="truck" :size="16" /> Avec les livreurs</span>
                        <span class="num font-bold text-ink">{{ $crates['with_driver'] }}</span>
                    </li>
                    <li class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2 text-ink-2"><x-icon name="alert" :size="16" /> Cassés ce mois</span>
                        <span class="num font-bold text-danger">{{ $crates['broken_this_month'] }}</span>
                    </li>
                </ul>
            </div>
        </section>
    </div>

    {{-- 4. Créances ------------------------------------------------------------ --}}
    <section class="mt-4 card overflow-hidden" aria-labelledby="titre-creances">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line-soft px-4 py-3">
            <div>
                <h2 id="titre-creances" class="text-h3 text-ink">Créances en cours</h2>
                <p class="mt-0.5 text-badge font-semibold text-ink-3">
                    {{ $receivables['overdue'] }} buvettes en retard · {{ $receivables['settled_ratio'] }} % réglé ce mois
                </p>
            </div>

            <p class="text-left">
                <span class="block text-badge font-semibold text-ink-3">Total dû</span>
                <x-money :amount="$receivables['total']" size="h2" />
            </p>
        </div>

        <ul class="divide-y divide-line-soft">
            @foreach ($receivables['rows'] as $row)
                <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <div class="min-w-0">
                        <p class="text-dense font-semibold text-ink">{{ $row['shop'] }}</p>
                        <p class="num text-badge font-medium text-ink-3">depuis {{ $row['days'] }} jours</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-money :amount="$row['amount']" size="dense" />
                        <span class="badge badge-{{ $row['status'] }}">
                            <x-icon name="clock" :size="12" />
                            {{ $row['label'] }}
                        </span>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
