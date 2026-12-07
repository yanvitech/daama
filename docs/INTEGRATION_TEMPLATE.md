# Intégration du template ClanVent

## Ce qui a été trouvé (audit du 7 décembre 2026)

Le dossier `Bureau/templates/clanvent-full/` **n'est pas un template** : c'est un miroir
HTTrack du site de démonstration `clanvent-app.itclanproducts.com`.

| Élément | Constat |
|---|---|
| PHP / Blade / `composer.json` | 0 fichier |
| Pages HTML | 179 (44 écrans distincts) |
| Stack | Bootstrap **4.6.1** + jQuery + 20 plugins |
| Poids CSS + JS du dashboard | ~4 Mo (43 fichiers) |
| Service worker / manifest | absents |
| Écran POS | non capturé |
| Licence | aucun fichier ; statut d'achat **non vérifié** |

**Conséquence :** il n'y a pas de code à intégrer. Le miroir sert de **maquette de
référence** (mise en page, densité, structure des listes). Aucun de ses fichiers
n'entre dans le dépôt ni dans le build. Le dossier est exclu par `.gitignore`.

## Mapping des couleurs du template vers les jetons Daama

Aucune valeur du template n'est reprise telle quelle. Le tableau documente la
correspondance de rôle, pour retrouver l'esprit des écrans sans en copier le code.

| Couleur observée dans le miroir | Rôle dans le template | Jeton Daama |
|---|---|---|
| `#ec4561` (rose-rouge) | Boutons et accents principaux | `--action` (terre cuite `#B04E0F`) |
| `#2a3142` (bleu nuit) | Barre latérale, en-têtes | `--primary` (vert bouteille `#1B4332`) |
| `#42ca7f` (vert) | Badges et états positifs | `--success` / `--success-bg` |
| `#f8b425` (ambre) | Badges d'alerte | `--gold` / `--warning` |
| `#38a4f8` (bleu) | Liens, informations | `--link` / `--ink-2` |
| `#f8f9fa`, `#e9ecef` (gris bleutés) | Fonds et séparateurs | `--canvas`, `--line-soft` (gris **chauds**) |
| `#2a3142` à 7 % | Survol des lignes | `--line-soft` |

Règle appliquée : les gris bleutés du template sont remplacés par des gris chauds
(sable / charbon) pour que l'ensemble reste cohérent avec la palette.

## Ce qui a été retiré

- **Polices du template** (Karla, Sarabun, Roboto) : jamais importées, aucun
  `@font-face`, aucun lien externe.
- **Instrument Sans** du squelette Laravel : le greffon `bunny()` de
  `vite.config.js` a été supprimé — il téléchargeait la police depuis un CDN au
  build, ce qui est interdit ici.
- Aucun plugin du template (DataTables, Select2, Toastr, SweetAlert2, Chartist,
  Summernote…) n'est installé.

## Écart assumé par rapport à la palette validée

`--ink-3` est passé de `#78716C` à **`#6E6862`**.

Motif : `#78716C` sur `--canvas` donnait **4,56:1**, soit 0,06 au-dessus du seuil
AA — trop fragile face aux variations de rendu. La nouvelle valeur donne
**5,22:1** sur sable et **5,50:1** sur blanc, tout en gardant la hiérarchie
visuelle (16,6 / 7,25 / 5,22). Seuil inchangé, teinte ajustée, conformément à la
règle de l'addendum.

## Thème sombre

Piloté uniquement par `data-theme` sur `<html>` (ou sur n'importe quel conteneur).
Le sélecteur est `[data-theme='dark']` et non `html[data-theme='dark']` : cela
permet l'aperçu côte à côte de `/dev/theme` sans dupliquer une seule règle.
Aucune classe `dark:` n'est utilisée dans le projet.

## Typographie

Plus Jakarta Sans, variable (`wght` 200–800), hébergée dans `public/fonts/`.

| Fichier | Poids | Usage |
|---|---|---|
| `plus-jakarta-sans-latin-wght-normal.woff2` | 26,7 Ko | préchargé |
| `plus-jakarta-sans-latin-ext-wght-normal.woff2` | 21,2 Ko | chargé à la demande |

Total **47,9 Ko**. `font-display: swap`. Licence SIL OFL 1.1, texte dans
`public/fonts/OFL.txt`.

Chiffres tabulaires (`tnum`) confirmés dans la table `GSUB` du fichier `latin` :
tous les montants passent par l'utilitaire `.num` et le composant `<x-money>`.

## Écran de référence

`/dev/theme` (environnement `local` uniquement) : palette, échelle typographique,
graisses, montants, tableaux, boutons, champs, badges, alertes, navigation, et
comparaison clair/sombre côte à côte.
