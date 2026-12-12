# 04 — Conventions d'interface et de code

## Identité
- Nom : **FOR ACCORD** (majuscules), modules « Film Score » et « Spotting ».
- Les deux modules partagent polices, couleurs, boutons, pop-overs, interrupteurs. Une maquette d'en-tête commun minimal a été dessinée (canvas « Homogénéisation » sur claude.ai), non implémentée.

## Couleurs
- **Bleu d'accent** `var(--accent)` = « le bleu des widgets » : curseurs (`input[type=range]{accent-color:var(--accent)}`), sélections, ligne active, commentaires et repères de Spotting. Quand l'utilisateur dit « mets le même bleu que le reste », c'est celui-là.
- **Palette de 12 couleurs** (thèmes Spotting, sections Film Score) :

| # | Couleur | | # | Couleur |
|---|---|---|---|---|
| 1 | `#6646A1` violet | | 7 | `#74B5AE` vert d'eau |
| 2 | `#CE679E` rose | | 8 | `#6EA3DC` bleu ciel |
| 3 | `#ECD432` jaune | | 9 | `#4D759E` bleu acier |
| 4 | `#E68408` orange | | 10 | `#A11B12` rouge |
| 5 | `#A2C53E` vert clair | | 11 | `#815C3D` brun |
| 6 | `#679127` vert | | 12 | `#2E3238` anthracite (ajouté à la demande) |

  Ordre d'attribution des nouveaux thèmes dans Spotting (`PAL_NEW`) : `#4D759E #A11B12 #679127 #E68408 #6646A1 #74B5AE #CE679E #ECD432 #6EA3DC #A2C53E #815C3D #2E3238`.
  Une feuille « Palette FOR ACCORD – couleurs Film Score » (artifact claude.ai) récapitule anciennes / nouvelles couleurs.
- Élément sans couleur (cue sans thème) : gris très clair `#DCE1E7`.
- Texte sur fond coloré : noir ou blanc selon la luminance (`inkOn`).
- Mode sombre dans Film Score (clair / sombre / auto) : prévoir les deux à chaque nouvelle couleur.

## Composants
- **Interrupteur cadenas** (`LOCK_SVG` de Film Score) pour les on/off importants (verrou tempo, verrou mesure, repère, verrouillage d'un commentaire).
- **Bouton `?`** d'aide par bloc ; les raccourcis vont dans une fenêtre d'aide, pas sous forme de bandeau permanent.
- **Flèche retour** unique (`.btn.back`) pour revenir d'un détail à une liste.
- Pop-over : clic à côté ou Échap pour fermer ; fenêtres modales : Entrée = OK, Échap = Annuler.
- Messages d'état en bas (`setStatus`) : phrase courte, avec « (Ctrl+Z pour revenir) » après une action lourde.
- Pas d'indication de raccourci dans les boutons (« Enregistrer », pas « Enregistrer (Ctrl+S) »).
- Pas de texte d'explication superflu dans les fenêtres ; préférer une **icône** à un mot (ex. bouton couper le son).
- Formes sur une timeline : **ronds** pour les commentaires (essai d'icône bulle rejeté : « remets les ronds, c'était mieux »), **losanges** pour les repères.

## Textes
- Français, tutoiement, typographie française : espace avant `: ; ? !`, guillemets « », apostrophe typographique ’, points de suspension …
- Libellés courts et concrets (« ▶ Lire depuis l'In », « Caler sur la durée »).
- Explications théoriques orientées image et émotion.

## Code
- **Un fichier par module**, HTML + CSS + JS, sans dépendance ni framework.
- **ASCII pur** : `é` en JS, `&#xE9;` en HTML. Vérifier avec `grep -nP '[^\x00-\x7F]'`.
- Commentaires de code en français.
- Film Score : sommaire en tête du script, bandeaux `/* ---------- Titre ---------- */`.
- Toute modification de données → `checkpoint()` (Film Score) ou pile `UNDO` (Spotting), puis `save()`.
- Formats de fichier versionnés (`format`, `version`) avec normalisation au chargement ; ne jamais casser l'ouverture d'anciens fichiers.
- L'interface serveur s'efface quand le serveur ne répond pas (aperçu, hors ligne).

## Versions
- Film Score : `V x.y - jj/mm/aaaa` dans le pied de page ; +0.01 à chaque livraison ; version majeure sur décision de l'utilisateur. V 1.0 le 12/10/2026, V 2.59 le 12/12/2026.
- Spotting : pas encore de numéro de version affiché.
