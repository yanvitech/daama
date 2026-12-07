<?php

/*
 * Structure de navigation de Daama.
 *
 * `route` à null = écran pas encore construit : l'entrée est affichée mais
 * désactivée, pour que la forme du produit reste lisible sans créer de lien mort.
 */
return [
    'nav' => [
        ['label' => 'Tableau de bord', 'short' => 'Bord', 'icon' => 'crate', 'route' => 'dashboard', 'mobile' => true],
        ['label' => 'Ventes', 'short' => 'Ventes', 'icon' => 'bottle', 'route' => null, 'mobile' => true],
        ['label' => 'Livraisons', 'short' => 'Livrer', 'icon' => 'truck', 'route' => null, 'mobile' => true],
        ['label' => 'Casiers', 'short' => 'Casiers', 'icon' => 'stack', 'route' => null, 'mobile' => true],
        ['label' => 'Créances', 'icon' => 'wallet', 'route' => null, 'mobile' => false],
        ['label' => 'Buvettes', 'icon' => 'users', 'route' => null, 'mobile' => false],
        ['label' => 'Produits', 'icon' => 'box', 'route' => null, 'mobile' => false],
        ['label' => 'Stock', 'icon' => 'layers', 'route' => null, 'mobile' => false],
        ['label' => 'Achats', 'icon' => 'cart', 'route' => null, 'mobile' => false],
        ['label' => 'Dépenses', 'icon' => 'receipt', 'route' => null, 'mobile' => false],
        ['label' => 'Employés', 'icon' => 'badge', 'route' => null, 'mobile' => false],
        ['label' => 'Rapports', 'icon' => 'chart', 'route' => null, 'mobile' => false],
    ],

    'secondary_nav' => [
        ['label' => 'Réglages', 'icon' => 'sliders', 'route' => null],
    ],
];
