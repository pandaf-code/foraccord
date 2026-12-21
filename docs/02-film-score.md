# 02 — FOR ACCORD Film Score (`index.html`)

État de référence : **V 3.12 - 20/12/2026**.
Sous-titre : « Film Score » (remplace l'ancien « Assistant d'harmonie à l'image »).

## Ce que fait l'appli, bloc par bloc

L'écran est fait de blocs (panneaux). Certains sont masqués par défaut et s'affichent dans **Paramètres ⚙ → Blocs affichés**. Les fonctions avancées s'activent dans **Paramètres → Fonctions** : Sections, Analyse des accords, Multi-pistes (6 max), Batterie.

### En-tête et transport
- Même disposition que Spotting (V 3.09) : logo FOR ACCORD + « Film Score », puis le **nom du projet** (modifiable, le même que « Nom du projet » du bloc Sauvegarde), dessous les indications principales (durée, nombre de sections, tonalité et mode, tempo, mesure) et l'état de la sauvegarde (navigateur, compte, projet en ligne).
- Menu **Projet ▾** : Nouveau, Charger la démo.
- **Tuile de lecture** à droite du bloc Tonalité et mode : lecture, boucle, timecode `00:00:00:00`, position « Mes 1 · temps 1 · 24 i/s » et durée de ce que joue la lecture (« Morceau » ou « Section »).
- **Partager** (lien d'écoute) et **Se connecter** (compte en ligne) : n'apparaissent que si le serveur répond.
- `?` : aide de bienvenue et raccourcis.

### Tonalité et mode
- Tonalité, mode — majeur (ionien), lydien, mixolydien, dorien, mineur naturel (éolien), mineur harmonique, mineur mélodique, phrygien, locrien, mineur hongrois, lydien dominant, pentatoniques majeure et mineure, gammes japonaises (hirajōshi, iwato, kumoi, yo) — aide « Les modes et leur couleur à l'image » avec la **note caractéristique** de chaque mode.
- « Depuis la grille : Détecter » (devine la tonalité à partir des notes du piano roll), « Adapter la tonalité ».
- Gamme affichée, degrés et fonctions (T / SD / D / ★ couleur de film).
- **Note caractéristique** du mode (`MODE_CHAR`) : ligne bleutée dans le piano roll et trait bleu sur le clavier (V 3.05).

### Sections (si activées)
- Le morceau en blocs : intro, couplet, pré-refrain, refrain, pont, solo, interlude, break, outro, thème — chacun avec sa couleur (voir conventions).
- Chaque section a ses accords, son piano roll, sa tonalité, son mode, son style, son tempo. Une section peut revenir plusieurs fois ; la modifier change toutes ses occurrences.
- Tuiles glissables, `+` pour ajouter, `⋯` pour renommer / dupliquer / retirer. Largeur d'une tuile = nombre de mesures.
- **Lecture : Section éditée / Morceau entier.** En mode section, les autres tuiles sont grisées ; la tuile qui joue affiche une barre de progression (corrigé en V 2.59).
- **Couper** une section (ciseaux sous « MESURE ») et **fusionner** deux sections.
- **Transitions** (bouton ⇄ entre deux sections de tonalités différentes) : pont prêt à l'emploi (douce, note commune, élan…), 2 ou 4 accords.
- Verrous **Tempo** et **Mesure** (cadenas) : toutes les sections au même tempo / à la même mesure.

### Tempo, mesure, style, rythme
- **Tempo** (fenêtre) : curseur 30–240 BPM ; **Caler sur une durée** (le tempo qui fait durer la progression exactement X secondes) ; **Réajuster le tempo sans changer la musique** (÷ 2 / × 2 : tempo et durées des accords et notes multipliés d'autant ; section éditée, ou toutes les sections si le tempo est verrouillé ; ÷ 2 refusé si un accord a un nombre impair de temps). Ajouté en V 2.59.
- Mesure 3/4 ou 4/4.
- **Style** (écriture de l'accompagnement) : nappe tenue, accords plaqués, arpège, ostinato, valse… + **éditeur de style** (grille de rôles : Basse, Tierce, Accord… ; anticipation « push » ; vélocités) ; styles perso sauvegardables (`.styles.json`).
- Instrument des accords : Piano, Cordes, Cuivres, Harpe/célesta, Nappe synthé, Chiptune (carré / triangle). Basse : Auto, Basse ronde, Contrebasse, etc. Voicing : conduite fluide, serré + renversement, ouvert, orchestral. Swing, Pédale de tonique, Réverbération.
- **Piano rubato** (V 3.14, catégorie Arpèges et tendresse) : le seul style « humanisé ». Quand il est choisi, sans autre réglage, la lecture est interprétée : le tempo respire avec la phrase (presse jusqu'aux 2/3, s'élargit à la fin, revient en place), mélodie légèrement en avance, accords égrenés basse en premier, nuances qui suivent la phrase, pédale de sustain (piano) relevée à chaque accord. S'applique aux pistes du piano roll (sauf percussions) et à l'accompagnement ; **la batterie reste calée** (et les phrases deviennent mesure par mesure quand une batterie joue). **Non destructif** : les notes écrites ne changent jamais ; tout est calculé dans `humanize()` à la fin de `buildEvents`, avec un hasard déterministe (même interprétation à chaque écoute). Écoute, WAV/MP3 et **export MIDI** suivent le jeu humanisé, avec la pédale en CC64. Drapeau `rub` du motif (`ST(..., {rub:1})`).
- **Rythme** (batterie, si activée) : motifs Groove + Break, catégories Film (taikos, ostinato d'action, marche, battement de suspense, et depuis la V 3.05 : roulement de timbales, caisse claire militaire, tic-tac, toms tribaux, pulsation bande-annonce), Pop/rock, Électro, Danses/jazz, Jeu vidéo ; break final, crash d'entrée, volume ; **éditeur de rythme**.

### Progression et piano roll
- Ligne **Accords** : sélectionner, écouter, glisser, changer la durée, menu `⋯` (nom, enrichissement, couleur, basse, durée, silence), `+` entre deux accords, mesures vides, édition **en texte** (crayon : `Dm:2 G7 C`, notation anglaise ou française, silences `-`).
- **Piano roll** : poser / glisser / redimensionner des notes, vélocité 1-2-3, grille (noire, croche, double, triolet), cadenas « Gamme », sélection rectangle, copier-coller, flèches, octave, sélection de mesures sur la règle (copier/couper/coller accords compris, aussi vers une autre section), zoom, ampoule (surligner les notes des accords).
- **Pistes** (6 max) : nom, son, volume, mute ; piste Batterie (General MIDI) et Percussions d'orchestre (GM2).
- **Analyse** (si activée) : nomme l'accord formé par les notes, par note simultanée / temps / mesure / accord ; propose des harmonisations ; `↑` place l'accord détecté dans la progression.
- Écoute : progression + grille, grille seule, progression seule.

### Aides à l'harmonie (blocs optionnels)
- **Accords de la gamme** (tuiles : clic = écouter, `+` = ajouter, `↑` = remplacer l'accord sélectionné), ligne « couleurs de film » (emprunts ♭VI, ♭VII, iv, II…).
- **Et ensuite ?** : propositions d'accord suivant, avec le rapport (cadence, médiante, emprunt…). Placé à droite de « Accords de la gamme » (V 3.08) ; les trois blocs Cycle des quintes, Accords de la gamme et Et ensuite ? s’affichent ensemble (un seul réglage « Accords de la gamme »).
- **Cycle des quintes** (trait de la progression, rond blanc = premier accord).
- **Grille tonale (Tonnetz)** : triangles = accords, transformations néo-riemanniennes (P, R, L, S, N, H), centrage tonalité / accord en cours.
- **Progressions** (V 3.05, réunit les anciens blocs Cadences et Ambiances) : onglets selon ce que la scène demande — **Ouvrir** (les ambiances : progression + réglages + mélodie proposée ; « Remplacer : Accords / Accords + mélodie »), **Installer** (boucles), **Faire monter**, **Basculer**, **Laisser en suspens**, **Conclure** (enchaînements de `CADS`, champ `f`, plusieurs onglets possibles). Filtre **Émotion** commun (champ `e` des CADS = clés de `MOOD_CATS`), filtres Couleur (« Dans la gamme » / « Avec emprunts », sur tous les onglets, ambiances comprises) et nombre d'accords ; repère si l'enchaînement est déjà dans la progression. Depuis la V 3.06, toutes les cartes ont les mêmes actions : ▶ écoute, Remplacer (Accords, + mélodie pour les ambiances), Ajouter, Copier (texte au format de l'éditeur texte, `chordsToText`) ; une mesure par accord. Au moins un enchaînement par onglet × émotion, en majeur comme en mineur (attention : `cadList` élimine les doublons d'accords). Onglet retenu dans `PREFS.progTab` ; `PREFS.hide.prog` repris de `cad`/`moods`.

### Sauvegarde, import, export
- **Projet** : nom (sert aussi aux fichiers exportés).
- **En ligne** (avec compte) : Enregistrer en ligne, Mes projets…, synchronisation entre appareils.
- Depuis la V 3.13, plus de bouton « Mes projets » dans l'en-tête : le compte est dans le **menu Projet** (Se connecter… ; une fois connecté : adresse, Enregistrer en ligne, Enregistrer en ligne sous…, Mes projets en ligne…, Se déconnecter). Ces lignes n'apparaissent que si le serveur répond. Renommer, supprimer, supprimer le compte : dans la fenêtre Mes projets.
- **Fichier** : `.accords.json` (toute la session, avec styles et rythmes perso) ; glisser-déposer d'un `.accords.json`, `.styles.json` ou `.mid`.
- **MIDI** : export section ou morceau, multipiste `.mid` ou une piste par fichier (`.zip`) ; import d'un `.mid` dans la piste en cours.
- **Audio** : WAV ou MP3, section ou morceau entier.
- **Mes styles et rythmes** : `.styles.json`.

### Compte, partage, confidentialité
- Connexion / création de compte (e-mail + mot de passe), « rester connecté », mot de passe oublié, suppression du compte.
- **Partager** : lien d'écoute (`?e=…`), sans compte et sans modification, option « afficher le nom des notes », désactivable. La page d'écoute marche sur téléphone.
- Page `confidentialite.html`.

### Paramètres
Fonctions (sections, analyse, multipistes, batterie) ; écoute d'un clic sur un accord (simple, style, style 1 ou 2 mesures) ; volume général ; apparence (clair, sombre, auto) ; nom des notes dans le piano roll ; blocs affichés ; **Réinitialiser** (tout effacer, comme la première ouverture).

### Raccourcis
Espace lecture/arrêt (depuis l'accord sélectionné) · Espace ×2 depuis le début · Ctrl+Z / Ctrl+Y · Ctrl+C / X / V, Ctrl+Maj+V (coller avant) · Ctrl+D dupliquer · Ctrl+A · Suppr · Échap.

## Architecture du code

Un seul fichier. Le script commence par un sommaire ; chaque partie s'ouvre par un bandeau `/* ---------- Titre ---------- */` :

1. Socle — raccourcis DOM (`$`, `byId`), fenêtres (`regPop`, `wireDialog`), théorie (gammes, accords, degrés)
2. Styles — motifs sur grille (`STYLES`), tuiles, écoutes, éditeur de style
3. Batterie — rythmes (`DRUMS`), éditeur de rythme, synthé de batterie
4. Piano roll — pistes, notes, vélocité, sélection de mesures, analyse d'accords
5. Harmonie — suggestions, reconnaissance d'accords, ambiances, cadences, détection de tonalité
6. Son — voicing et événements (`buildEvents`), synthé WebAudio, volume, transport (`play` / `stop` / `tick`)
7. Rendu — affichage de l'état `S` (`renderAll`…), cycle des quintes
8. Actions — modifications de `S` + annuler/rétablir (`checkpoint`, `UNDO` / `REDO`), `save()`
9. Fichiers — exports MIDI / WAV / zip, `.accords.json`, import MIDI, styles perso
10. Morceau — sections, arrangement (`buildSong`), transitions, export du morceau
11. Appli — démarrage, paramètres (`PREFS`), Nouveau, aide
12. En ligne — compte, Mes projets, synchronisation, partage, page d'écoute

### État
- `S` : le projet (tonalité, mode, tempo, style, `prog` = accords `{root, q, ext, inv, beats…}`, `roll` = notes `{m, s, d, tr, v}` en temps, `tracks`, `sections[{id, name, kind, data}]`, `arrangement[sid…]`, `curSection`, `curBlock`, `playScope`, `tempoLock`, `meterLock`…). La section éditée est « chargée » dans `S` (`loadSection`) et réécrite dans `sections[].data` par `syncCur()`.
- `PREFS` : préférences de l'appli (thème, fonctions activées, blocs masqués).
- Stockage navigateur : `aai-draft` (projet), `aai-prefs`, `aai-sync`, `aai-cloud`, `aai-welcomed`.
- Les durées sont en **temps** (beats) ; un accord dure au moins 1 temps entier.

### API serveur (`api/api.php`, sur OVH)
Actions utilisées : `me`, `login`, `register`, `logout`, `list`, `load`, `save`, `rename`, `delete`, `state_get`, `state_put` (synchro), `share_get`, `share_on`, `share_set`, `listen` (page d'écoute), `reset_request`, `reset_confirm` (mot de passe oublié), `delete_account`. Requêtes POST avec l'en-tête `X-For-Accord: 1`. Base MySQL ; identifiants dans `config.php` (jamais dans le code ni le chat).
L'interface en ligne n'apparaît que si `api.php?action=me` répond : dans un aperçu hors serveur, rien ne change.

## Couleurs des sections (V 2.58)

| Section | Couleur |
|---|---|
| Intro | `#A11B12` |
| Couplet | `#4D759E` |
| Pré-refrain | `#679127` |
| Refrain | `#E68408` |
| Pont | `#6646A1` |
| Solo | `#CE679E` |
| Interlude | `#74B5AE` |
| Break | `#815C3D` |
| Outro | `#2E3238` |
| Thème | `#1580B4` (bleu d'accent clair, depuis la V 3.04 ; avant : bleu ciel `#6EA3DC` de la palette) |

(Intro et Thème ont été inversés à la demande de l'utilisateur.)

Couleurs des pistes `--tr1…5` — clair : `#E68408 #679127 #CE679E #74B5AE #6646A1` ; sombre : `#F0A447 #94BE5E #E08FBB #96CBC5 #9A82CC`.

Mini-claviers (gamme, transitions, piano roll) — variables `--mk-*` depuis la V 3.0, avec une version sombre :

| Variable | Rôle | Clair | Sombre |
|---|---|---|---|
| `--mk-edge` | séparation des touches | `#C6CDD6` | `#A3AEBB` |
| `--mk-label` / `--mk-label-b` | nom de note sur touche blanche / noire | `#4A5563` / `#E5EEF4` | `#3A4552` / `#C3CDD8` |
| `--mk-in` / `--mk-in-b` | note de l'accord | `#DCEFF8` / `#1F5F80` | `#B3D9EC` / `#2A7AA3` |
| `--mk-ton` / `--mk-ton-b` | tonique | `#9FD3EE` / `#1580B4` | `#7FC4E6` / `#3B9FD0` |
| `--mk-gain` / `--mk-gain-ton` / `--mk-gain-b` | note ajoutée | `#DDF1E4` / `#9FD9B5` / `#2F7F55` | `#BFE3CC` / `#86CBA0` / `#3F9A69` |
| `--mk-lost` / `--mk-lost-ton` / `--mk-lost-b` | note perdue | `#F3E6D2` / `#E6C99F` / `#8A6D3B` | `#E5D3B5` / `#D3B07E` / `#A3804A` |
| `--mk-down` | touche enfoncée | `#4DB6E6` | `#5EC3F0` |


## Batterie : rangées spéciales (V 3.05)
- `tm` / `tq` : timbales accordées sur la tonique / la quinte de la section (`drumNote`), jouées par le synthé de timbales des Percussions d'orchestre ; à l'export MIDI du morceau, piste « Timbales » (canal 16, GM Timpani) en notes réelles.
- `wh` / `wl` : wood-blocks aigu / grave (GM 76 / 77), avec leur propre son.
