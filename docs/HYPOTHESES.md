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

## 6. Connexion : e-mail + mot de passe (provisoire)

L'addendum prévoit un accès **téléphone + PIN** pour le patron comme pour le livreur.
L'écran livré utilise `email` + `mot de passe`, faute du module « employés » (téléphone,
PIN, rôles) qui arrive plus tard. La route, le contrôleur et la vue sont déjà en place :
le passage au téléphone + PIN ne touchera que le formulaire et la requête d'authentification.

## 7. Compte de démonstration

`database/seeders/DatabaseSeeder.php` crée `patron@daama.bj` / `daama2026` en local.
Ce compte n'est **pas** destiné à la production : il sera supprimé quand la création de
dépôt (inscription du patron) sera livrée.

## 8. Tableau de bord : données de démonstration

Les chiffres affichés viennent de `Owner\DashboardController`, dans des méthodes
explicitement nommées « demo ». Ils servent à juger la mise en page ; ils ne proviennent
d'aucune table et ne doivent pas être lus comme les chiffres d'un vrai dépôt. Ils seront
remplacés par les requêtes réelles à l'étape « domaines métier ».

## 9. Multi-dépôts : `depot_id` pas encore présent

L'écran affiche « Dépôt Cotonou » en dur. La colonne `depot_id` et le scoping strict
arrivent avec les premières tables métier ; aucun écran livré ici ne lit de données
partagées entre dépôts.
