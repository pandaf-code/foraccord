# 04 — Conventions d'interface et de code

## Identité
- Nom : **FOR ACCORD** (majuscules), modules « Film Score » et « Spotting ».
- Les deux modules partagent polices, couleurs, boutons, pop-overs, interrupteurs. Depuis Film Score V 3.07, même mise en page pleine largeur : en-tête en barre collée en haut, marges de 20 px. Une maquette d’en-tête commun minimal (avec passage d’un module à l’autre) a été dessinée (canvas « Homogénéisation » sur claude.ai), non implémentée.

## Couleurs

### Socle commun (Film Score V 3.0 et Spotting, 12/12/2026)
Les deux fichiers commencent par **le même bloc de variables**, recopié à l'identique (commentaire « Socle commun FOR ACCORD »). Toute modification du socle se fait **dans les deux fichiers**. Aucune couleur écrite en dur dans le CSS : toujours passer par une variable (seules exceptions : blanc des boutons ronds d'interrupteur, texte des cues sur couleur de thème, masque de fondu `#000` de la bande d'écoute).

| Variable | Rôle | Clair | Sombre |
|---|---|---|---|
| `--bg` | fond de page | `#E9EDF1` | `#0F141B` |
| `--surface` | fond des blocs | `#FFFFFF` | `#171F29` |
| `--surface-2` | fond secondaire | `#F3F5F8` | `#1E2833` |
| `--ink` | texte | `#17202B` | `#E5E9EF` |
| `--muted` | texte discret | `#5B6777` | `#94A1B1` |
| `--line` | traits, bordures | `#D2D9E2` | `#2B3644` |
| `--accent` | bleu des widgets | `#1580B4` | `#4DB6E6` |
| `--accent-soft` | bleu clair de sélection | `#DCEFF8` | `#143244` |
| `--on-accent` | texte sur le bleu | `#FFFFFF` | `#05131B` |
| `--danger` | alerte, suppression, erreur | `#B0412B` | `#EC8064` |
| `--ok` | enregistré, validé | `#679127` | `#94BE5E` |
| `--warn` | modifié, en attente | `#E68408` | `#F0A447` |
| `--shade-1` | ombre légère (onglets, pastilles, élément déplacé) | `rgba(10,16,24,.14)` | idem |
| `--shade-2` | ombre des pop-overs, fenêtres, messages, boutons ronds | `rgba(10,16,24,.25)` | idem |
| `--veil` | voile derrière une fenêtre | `rgba(10,16,24,.45)` | idem |
| `--video` | fond de la vidéo | `#0B0F14` | idem |
| `--veil-video` | étiquette posée sur la vidéo | `rgba(0,0,0,.62)` | idem |
| `--on-video` / `--on-video-muted` | texte sur la vidéo | `#FFFFFF` / `#94A1B1` | idem |

Propres à Film Score : fonctions harmoniques `--fn-*`, clavier `--key-*`, lignes de gamme `--row-*`, pistes `--tr1…5`, mini-claviers `--mk-*` (voir `02-film-score.md`). Depuis la V 3.01, les **fonctions harmoniques** sont de la même famille que les statuts et les pistes : `--fn-t` = `--accent` (bleu des widgets, depuis la V 3.03), `--fn-sd` = `--ok` (vert, piste 2), `--fn-d` = `--danger` (rouge), `--fn-c` = `--tr5` (violet). Ampoule (notes des accords allumées dans la grille) : `--lit` jaune `#ECD432` de la palette, bouton allumé en jaune avec icône foncée `--on-lit` (V 3.03). Elles sont écrites comme des renvois (`var(--warn)`…), donc une seule valeur à changer.

### Autres règles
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
- Mode sombre (clair / sombre / auto) : prévoir les deux valeurs à chaque nouvelle variable. Les valeurs sombres sont écrites **une seule fois** par fichier :
  - Film Score : bloc `:root[data-dark]` ; l'attribut `data-dark` est posé par la petite fonction `syncDark()` (en tête de fichier) quand le choix est « sombre », ou « auto » avec un système en sombre. `readTokens()` l'appelle avant de lire les couleurs.
  - Spotting (pas de choix de thème, toujours « auto ») : un seul bloc `@media (prefers-color-scheme:dark)`.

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
