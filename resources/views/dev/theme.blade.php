@extends('layouts.dev')

@section('title', 'Daama — système de design')

@php
    // Les codes hexadécimaux affichés sont lus dans tokens.css : ils ne peuvent
    // pas se désynchroniser de la source unique.
    $css = file_get_contents(resource_path('css/tokens.css'));
    preg_match('/^:root\s*\{(.*?)\}/ms', $css, $rootBlock);
    preg_match_all('/--([a-z0-9-]+)\s*:\s*(#[0-9a-fA-F]{6})\s*;/', $rootBlock[1] ?? '', $found, PREG_SET_ORDER);

    $hex = [];
    foreach ($found as $match) {
        $hex[$match[1]] = strtoupper($match[2]);
    }

    $swatchGroups = [
        'Surfaces et texte' => [
            ['canvas', 'Fond de page'],
            ['surface', 'Cartes et formulaires'],
            ['ink', 'Texte principal'],
            ['ink-2', 'Texte secondaire'],
            ['ink-3', 'Aides et légendes'],
            ['line', 'Contours de champs'],
            ['line-soft', 'Séparateurs'],
        ],
        'Marque et action' => [
            ['primary', 'En-têtes, navigation, totaux'],
            ['on-primary', 'Texte sur vert bouteille'],
            ['action', 'Bouton principal (un par écran)'],
            ['action-hover', 'Survol du bouton principal'],
            ['on-action', 'Texte sur terre cuite'],
            ['gold', 'Badges et mises en avant (fond)'],
            ['on-gold', 'Texte sur or mousse'],
        ],
        'États' => [
            ['success', 'Payé, confirmé'],
            ['success-bg', 'Fond succès'],
            ['warning', 'En retard, à surveiller'],
            ['warning-bg', 'Fond alerte'],
            ['danger', 'Impayé, contesté'],
            ['danger-bg', 'Fond danger'],
            ['focus', 'Anneau de focus'],
            ['link', 'Liens et états actifs'],
        ],
    ];

    $scale = [
        ['Gros chiffre', '28 px · 800 · 1,15 · −0,02 em', 'text-display', '184 500 FCFA'],
        ['Titre d’écran', '24 px · 800 · 1,2 · −0,01 em', 'text-h1', 'Tableau de bord'],
        ['Titre de section', '20 px · 700 · 1,25 · −0,01 em', 'text-h2', 'Casiers à rendre'],
        ['Titre de carte', '17 px · 700 · 1,3', 'text-h3', 'Dernières livraisons'],
        ['Corps', '16 px · 500 · 1,5', 'text-body', 'La tournée du matin est partie à 7 h 15 avec 42 casiers.'],
        ['Texte dense', '14 px · 500 · 1,45', 'text-dense', 'Buvette Chez Adjovi · 12 casiers · reste 4 500 FCFA'],
        ['Libellé, légende', '13 px · 600 · 1,3 · +0,01 em', 'text-label', 'Téléphone de la buvette'],
        ['Badge', '12 px · 600 · 1,3 · +0,01 em', 'text-badge', 'Stock bas'],
    ];
@endphp

@section('content')
    <header class="border-b border-line-soft bg-surface">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-5">
            <div>
                <p class="text-badge font-semibold tracking-wide text-ink-3">Système de design</p>
                <h1 class="text-h1 text-ink">Daama</h1>
                <p class="mt-1 text-dense text-ink-2">
                    Palette « Terre et bouteille » · Plus Jakarta Sans · contrastes AA vérifiés par test
                </p>
            </div>

            <div class="flex items-center gap-2" role="group" aria-label="Thème d’aperçu">
                <button type="button" data-set-theme="light" aria-pressed="true" class="btn btn-outline text-dense">Clair</button>
                <button type="button" data-set-theme="dark" aria-pressed="false" class="btn btn-outline text-dense">Sombre</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-14 px-4 py-10">

        {{-- 1. Palette ------------------------------------------------------ --}}
        <section aria-labelledby="titre-palette">
            <div class="mb-4">
                <h2 id="titre-palette" class="text-h2 text-ink">Palette</h2>
                <p class="mt-1 max-w-2xl text-dense text-ink-2">
                    Bascule l’aperçu en haut de page : chaque composant ci-dessous suit le thème sans une seule classe
                    <code class="num text-badge">dark:</code> dupliquée.
                </p>
            </div>

            @foreach ($swatchGroups as $groupTitle => $tokens)
                <h3 class="mb-2 mt-6 text-h3 text-ink">{{ $groupTitle }}</h3>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($tokens as [$token, $role])
                        <div class="card overflow-hidden">
                            <div class="h-14 w-full border-b border-line-soft" style="background-color: var(--{{ $token }})"></div>
                            <div class="p-3">
                                <p class="text-label text-ink">--{{ $token }}</p>
                                <p class="num text-badge text-ink-3">{{ $hex[$token] ?? '—' }}</p>
                                <p class="mt-1 text-badge font-medium text-ink-2">{{ $role }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <div class="alert alert-warning">
                    <x-icon name="alert" />
                    <span><strong class="font-bold">Or mousse : fond uniquement.</strong> En texte sur fond clair, le
                        contraste tombe à 2,04:1 — l’addendum l’interdit, le test le vérifie.</span>
                </div>
                <div class="alert alert-success">
                    <x-icon name="check" />
                    <span><strong class="font-bold">Un seul bouton terre cuite par écran.</strong> Tout le reste est
                        contour ou texte : l’action principale reste identifiable d’un coup d’œil.</span>
                </div>
            </div>
        </section>

        {{-- 2. Échelle typographique ---------------------------------------- --}}
        <section aria-labelledby="titre-echelle">
            <div class="mb-4">
                <h2 id="titre-echelle" class="text-h2 text-ink">Échelle typographique</h2>
                <p class="mt-1 max-w-2xl text-dense text-ink-2">
                    Une seule famille, cinq graisses. Aucun texte de contenu sous 14 px ; les libellés à 12–13 px
                    restent en 600 minimum.
                </p>
            </div>

            <div class="card divide-y divide-line-soft">
                @foreach ($scale as [$role, $spec, $class, $sample])
                    <div class="grid gap-2 p-4 sm:grid-cols-[11rem_1fr] sm:items-baseline sm:gap-6">
                        <div>
                            <p class="text-label text-ink">{{ $role }}</p>
                            <p class="num text-badge text-ink-3">{{ $spec }}</p>
                        </div>
                        <p class="{{ $class }} text-ink">{{ $sample }}</p>
                    </div>
                @endforeach
            </div>

            <h3 class="mb-2 mt-6 text-h3 text-ink">Graisses utilisées</h3>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                @foreach ([400, 500, 600, 700, 800] as $weight)
                    <div class="card p-3">
                        <p class="text-badge text-ink-3">{{ $weight }}</p>
                        <p class="num text-h3 text-ink" style="font-weight: {{ $weight }}">1 234 567</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-2 text-label text-ink-3">
                Les graisses 300 et moins, ainsi que l’italique, ne sont ni chargées ni utilisées.
            </p>
        </section>

        {{-- 3. Montants et tableaux ----------------------------------------- --}}
        <section aria-labelledby="titre-montants">
            <div class="mb-4">
                <h2 id="titre-montants" class="text-h2 text-ink">Montants et tableaux</h2>
                <p class="mt-1 max-w-2xl text-dense text-ink-2">
                    Chiffres tabulaires partout, unité FCFA plus petite et secondaire, alignement à droite.
                </p>
            </div>

            <div class="grid gap-3 lg:grid-cols-[1fr_1.6fr]">
                <div class="card bg-primary p-5 text-on-primary">
                    <p class="text-label opacity-80">Encaissé aujourd’hui</p>
                    <p class="mt-2"><x-money :amount="184500" /></p>
                    <p class="mt-2 text-dense opacity-80">
                        23 livraisons · 12 buvettes · reste 34 000 FCFA à recouvrer
                    </p>
                </div>

                <div class="card overflow-hidden">
                    <table class="table-daama">
                        <thead>
                            <tr>
                                <th scope="col">Buvette</th>
                                <th scope="col" class="text-right">Casiers</th>
                                <th scope="col" class="text-right">Montant</th>
                                <th scope="col">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Chez Adjovi</td>
                                <td class="num text-right">12</td>
                                <td class="text-right"><x-money :amount="184500" size="dense" /></td>
                                <td><span class="badge badge-success"><x-icon name="check" :size="12" /> Payé</span></td>
                            </tr>
                            <tr>
                                <td>Buvette Le Palmier</td>
                                <td class="num text-right">24</td>
                                <td class="text-right"><x-money :amount="96000" size="dense" /></td>
                                <td><span class="badge badge-warning"><x-icon name="clock" :size="12" /> En retard</span></td>
                            </tr>
                            <tr>
                                <td>Chez Sika</td>
                                <td class="num text-right">6</td>
                                <td class="text-right"><x-money :amount="34500" size="dense" /></td>
                                <td><span class="badge badge-danger"><x-icon name="alert" :size="12" /> Impayé</span></td>
                            </tr>
                            <tr>
                                <td>Dépôt Relais Zongo</td>
                                <td class="num text-right">3</td>
                                <td class="text-right"><x-money :amount="12000" size="dense" /></td>
                                <td><span class="badge badge-gold"><x-icon name="crate" :size="12" /> Stock bas</span></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-line">
                                <td colspan="2" class="px-3 py-3 text-right text-label text-ink-2">Total de la tournée</td>
                                <td class="px-3 py-3 text-right"><x-money :amount="327000" size="dense" /></td>
                                <td class="px-3 py-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </section>

        {{-- 4. Boutons ------------------------------------------------------ --}}
        <section aria-labelledby="titre-boutons">
            <div class="mb-4">
                <h2 id="titre-boutons" class="text-h2 text-ink">Boutons</h2>
                <p class="mt-1 max-w-2xl text-dense text-ink-2">
                    Hauteur 44 px minimum pour le pouce. Le survol change aussi le contour, pas seulement la couleur.
                </p>
            </div>

            <div class="card p-5">
                <div class="flex flex-wrap items-end gap-4">
                    <div>
                        <p class="mb-1 text-badge text-ink-3">Action</p>
                        <button type="button" class="btn btn-action"><x-icon name="check" /> Encaisser</button>
                    </div>
                    <div>
                        <p class="mb-1 text-badge text-ink-3">Contour</p>
                        <button type="button" class="btn btn-outline">Annuler</button>
                    </div>
                    <div>
                        <p class="mb-1 text-badge text-ink-3">Discret</p>
                        <button type="button" class="btn btn-ghost">Détails</button>
                    </div>
                    <div>
                        <p class="mb-1 text-badge text-ink-3">Survol (forcé)</p>
                        <button type="button" class="btn btn-action" style="background-color: var(--action-hover); border-color: var(--ink)">Encaisser</button>
                    </div>
                    <div>
                        <p class="mb-1 text-badge text-ink-3">Désactivé</p>
                        <button type="button" class="btn btn-action" disabled>Encaisser</button>
                    </div>
                    <div>
                        <p class="mb-1 text-badge text-ink-3">Chargement</p>
                        <button type="button" class="btn btn-action" aria-busy="true" disabled>
                            <span class="h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent"></span>
                            Enregistrement…
                        </button>
                    </div>
                    <div>
                        <p class="mb-1 text-badge text-ink-3">Focus (clavier)</p>
                        <button type="button" class="btn btn-outline" style="outline: 3px solid var(--focus); outline-offset: 2px">Annuler</button>
                    </div>
                </div>
            </div>
        </section>

        {{-- 5. Champs ------------------------------------------------------- --}}
        <section aria-labelledby="titre-champs">
            <div class="mb-4">
                <h2 id="titre-champs" class="text-h2 text-ink">Champs</h2>
                <p class="mt-1 max-w-2xl text-dense text-ink-2">
                    16 px minimum : le clavier mobile ne zoome pas. L’erreur s’exprime par une bordure et un texte,
                    jamais par la couleur seule.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="champ-defaut" class="mb-1 block text-label text-ink">Nom de la buvette</label>
                    <input id="champ-defaut" class="field" type="text" placeholder="Chez Adjovi">
                    <p class="field-hint mt-1">Nom utilisé sur les reçus.</p>
                </div>

                <div>
                    <label for="champ-focus" class="mb-1 block text-label text-ink">Focus (forcé)</label>
                    <input id="champ-focus" class="field" type="text" value="01 97 00 00 00"
                        style="border-color: var(--focus); outline: 3px solid var(--focus); outline-offset: 2px">
                    <p class="field-hint mt-1">Dix chiffres, indicatif +229.</p>
                </div>

                <div>
                    <label for="champ-erreur" class="mb-1 block text-label text-ink">Casiers rendus</label>
                    <input id="champ-erreur" class="field" type="text" value="-3" aria-invalid="true" aria-describedby="erreur-casiers">
                    <p id="erreur-casiers" class="field-error mt-1">Le nombre de casiers ne peut pas être négatif.</p>
                </div>

                <div>
                    <label for="champ-montant" class="mb-1 block text-label text-ink">Montant reçu</label>
                    <div class="flex items-stretch">
                        <input id="champ-montant" class="field rounded-r-none border-r-0" type="text" value="184 500" inputmode="numeric">
                        <span class="flex items-center rounded-r-sm border border-l-0 border-line bg-canvas px-3 text-dense font-bold text-ink-3">FCFA</span>
                    </div>
                    <p class="field-hint mt-1">Entier, sans décimale.</p>
                </div>
            </div>
        </section>

        {{-- 6. Badges et alertes -------------------------------------------- --}}
        <section aria-labelledby="titre-badges">
            <div class="mb-4">
                <h2 id="titre-badges" class="text-h2 text-ink">Badges et alertes</h2>
                <p class="mt-1 max-w-2xl text-dense text-ink-2">
                    Toujours une icône et un mot : la couleur ne porte jamais l’information seule.
                </p>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div class="card space-y-4 p-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="badge badge-gold"><x-icon name="crate" :size="12" /> Stock bas</span>
                        <span class="badge badge-success"><x-icon name="check" :size="12" /> Payé</span>
                        <span class="badge badge-warning"><x-icon name="clock" :size="12" /> En retard</span>
                        <span class="badge badge-danger"><x-icon name="alert" :size="12" /> Impayé</span>
                        <span class="badge badge-neutral">Brouillon</span>
                    </div>

                    <div class="space-y-2">
                        <div class="alert alert-success">
                            <x-icon name="check" />
                            <span>Livraison confirmée par la buvette à 8 h 42.</span>
                        </div>
                        <div class="alert alert-warning">
                            <x-icon name="clock" />
                            <span>3 casiers non rendus depuis 12 jours chez Le Palmier.</span>
                        </div>
                        <div class="alert alert-danger">
                            <x-icon name="alert" />
                            <span>Écart de caisse de 4 500 FCFA sur la tournée de hier.</span>
                        </div>
                    </div>
                </div>

                <div class="card overflow-hidden">
                    <div class="flex items-center justify-between bg-primary px-4 py-3 text-on-primary">
                        <span class="text-h3">Daama</span>
                        <span class="text-badge opacity-80">Dépôt Cotonou</span>
                    </div>
                    <nav class="space-y-1 bg-primary p-2 text-on-primary" aria-label="Navigation d’exemple">
                        <a href="#" class="flex items-center gap-2 rounded-sm bg-on-primary/10 px-3 py-2 text-dense font-semibold">
                            <x-icon name="crate" :size="16" /> Tableau de bord
                        </a>
                        <a href="#" class="flex items-center gap-2 rounded-sm px-3 py-2 text-dense font-medium opacity-80">
                            <x-icon name="bottle" :size="16" /> Ventes
                        </a>
                        <a href="#" class="flex items-center gap-2 rounded-sm px-3 py-2 text-dense font-medium opacity-80">
                            <x-icon name="clock" :size="16" /> Livraisons
                        </a>
                        <a href="#" class="flex items-center gap-2 rounded-sm px-3 py-2 text-dense font-medium opacity-80">
                            <x-icon name="crate" :size="16" /> Casiers
                        </a>
                    </nav>
                </div>
            </div>
        </section>

        {{-- 7. Comparaison côte à côte -------------------------------------- --}}
        <section aria-labelledby="titre-comparaison">
            <div class="mb-4">
                <h2 id="titre-comparaison" class="text-h2 text-ink">Clair et sombre, côte à côte</h2>
                <p class="mt-1 max-w-2xl text-dense text-ink-2">
                    Les mêmes composants, sans une ligne de CSS supplémentaire : seul <code class="num text-badge">data-theme</code>
                    change.
                </p>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                @foreach (['light' => 'Clair', 'dark' => 'Sombre'] as $theme => $label)
                    <div data-theme="{{ $theme }}" class="rounded-md border border-line-soft bg-canvas p-4">
                        <p class="mb-3 text-label text-ink-3">{{ $label }}</p>

                        <div class="card p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-label text-ink-3">Tournée du jour</p>
                                    <h3 class="text-h3 text-ink">Livraison #248</h3>
                                </div>
                                <span class="badge badge-gold"><x-icon name="crate" :size="12" /> Stock bas</span>
                            </div>

                            <p class="mt-3"><x-money :amount="184500" /></p>
                            <p class="mt-1 text-dense text-ink-2">Chez Adjovi · 12 casiers · 2 cartons</p>

                            <div class="mt-4">
                                <label for="champ-{{ $theme }}" class="mb-1 block text-label text-ink">Code de confirmation</label>
                                <input id="champ-{{ $theme }}" class="field" type="text" inputmode="numeric" placeholder="4 chiffres">
                            </div>

                            <div class="mt-4 flex gap-2">
                                <button type="button" class="btn btn-action flex-1">Valider</button>
                                <button type="button" class="btn btn-outline">Contester</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <footer class="border-t border-line-soft pt-6 text-label text-ink-3">
            <p>
                Plus Jakarta Sans (SIL OFL 1.1, fichier de licence dans <code class="num text-badge">public/fonts/OFL.txt</code>) ·
                47,9 Ko de polices · chiffres tabulaires vérifiés ·
                <code class="num text-badge">tests/Unit/ContrastTest.php</code> couvre les 38 paires AA des deux thèmes.
            </p>
            <p class="mt-1">Page de développement : inaccessible en production, non indexée.</p>
        </footer>
    </main>

    <script>
        (() => {
            const root = document.documentElement;
            const buttons = document.querySelectorAll('[data-set-theme]');

            buttons.forEach((button) => {
                button.addEventListener('click', () => {
                    root.dataset.theme = button.dataset.setTheme;

                    buttons.forEach((other) => {
                        other.setAttribute('aria-pressed', String(other === button));
                    });
                });
            });
        })();
    </script>
@endsection
