# Hypothèses et points ouverts

Toute hypothèse prise faute d'information certaine est consignée ici. Une ligne
par point, avec la décision retenue et ce qu'il faudrait pour la lever.

## 1. Licence ClanVent — **non vérifié**

Le miroir présent sur la machine ne contient aucun fichier de licence. L'achat de
la licence Extended (575 $) n'est pas confirmé. Ce point ne bloque pas le
développement : aucun fichier du template n'est copié, le miroir sert uniquement
de référence visuelle. À lever avant toute mise en production si une partie du
design s'avère dérivée du template.

## 2. `docs/FONCTIONNALITES.md` — absent

Le fichier n'existait pas sur la machine au démarrage du projet. Le plan utilise
donc une numérotation provisoire des étapes. À réaligner dès que le fichier est
fourni.

## 3. Caractères béninois dans Plus Jakarta Sans

`ɖ`, `Ɖ`, `ɛ`, `Ɛ`, `ɔ`, `Ɔ` sont **absents** de la police, y compris du fichier
source complet (721 caractères). `ŋ` et `Ŋ` sont présents.

Aucun libellé actuel n'utilise ces caractères (le nom « Daama » n'en contient
pas), donc aucun impact en P0. Si des noms de produits ou de localités en waama
apparaissent plus tard, deux options : graphie française approchante (`d`, `e`,
`o`) ou police de complément limitée à ces six caractères. **Aucune décision
prise sans accord explicite.**

## 4. Coquille PWA — reportée à l'étape suivante

Cette étape livre le socle, les jetons, la police et la galerie de validation.
Le manifest, le service worker et la page hors-ligne arrivent à l'étape 2, avec
le pré-cache du fichier de police.

## 5. Choix d'implémentation non spécifié

- Rayons : 8 px (champs, boutons) et 12 px (cartes) — non imposés par l'addendum.
- Ombres : `0 1px 2px` à 4 % (clair) et 45 % (sombre), conformes à la consigne
  « ombres sèches, bordures fines ».
- Hauteur des contrôles : 44 px, cible tactile recommandée sur mobile.
- Le sélecteur du thème sombre est `[data-theme='dark']` au lieu de
  `html[data-theme='dark']`, uniquement pour permettre l'aperçu côte à côte.
