# 03 — FOR ACCORD Spotting (`spotting.html`)

Outil séparé de Film Score, même site (`lpplus.fr/foraccord/spotting.html`), même allure.
Vidéo : YouTube **non répertoriée, intégration autorisée**, pilotée par l'API IFrame (`youtube-nocookie`).

## À quoi ça sert
Découper le film en scènes, placer les cues (In/Out), leur donner un thème, une intention, un état d'avancement, noter commentaires et repères, écouter une maquette ou une progression sur l'image, recaler le travail quand le montage change, partager le projet avec l'équipe.

## Mise en page
- **Timeline en haut** : règle, bande « Com. » (commentaires et repères), bande « Scènes », bande « Cues ». Étiquettes simples non cliquables (colonne de 54 px). Zoom au curseur bleu.
- **Vidéo à gauche** (50 % de l'écran par défaut), commentaires affichés dessous pendant 5 s.
- **Transport** : lecture, **×1 / ×2**, timecode, puis à droite le mélange (icône couper la musique, volume musique, icône film, volume vidéo).
- **Vidéo en grand** (bouton plein écran à droite du transport, ou touche **F**) : plein écran du navigateur, fond noir, vidéo la plus grande possible, une **mini-timeline** (cues aux couleurs des thèmes avec leur numéro, coupes de scènes, repères, tête de lecture ; clic ou glisser pour se déplacer) et le transport. Sortie : même bouton, **F** ou **Échap**. Si le navigateur refuse le plein écran (aperçu intégré), le mode remplit quand même la fenêtre.
- **Panneau de droite à onglets** : **Scènes | Cues | Commentaires** (Tab pour passer de l'un à l'autre). La liste défile dans le bloc : timeline et vidéo restent visibles. On édite soit les scènes, soit les cues, jamais les deux à la fois (`paneGuard`).
- Détails ouverts **dans le panneau** (pas en pop-up), avec une **flèche retour** identique pour scènes, cues et commentaires.
- En-tête : menu **Projet ▾** (depuis le 20/12/2026, ex-« Fichier ») qui contient aussi **Thèmes…** et **Réglages du film…** en tête de liste.
- Aide : bouton `?` à droite de « Projet », ou touche `?`.

## Scènes
- Liste et détail ; coupes déplaçables à la souris sur la timeline (séparateur discret : petit rond bleu transparent), début et fin, renommage.
- Renumérotation automatique des cues (sauf numérotation verrouillée).
- Dans l'onglet Scènes, les cues sont grisées et inactives.

## Cues
- Numéro, titre, In, Out (touches I / O), thème, avancement, **intention** (au-dessus des commentaires), commentaires et repères de la cue, **musique**.
- Avancement en 5 niveaux, ronds de remplissage : À écrire ○, Esquisse ¼, Maquette ½, À valider ¾, Validée ●.
- Tableau : zone numéro + état non cliquable pour l'édition, fond gris très clair ; ligne active en bleu clair.
- « ▶ Lire depuis l'In ». Bouton « cues en grand ».
- Une cue = **un seul thème** (nom, couleur parmi les 12, description), ordre des thèmes réglable (▲▼). Cue sans thème : gris très clair `#DCE1E7`. Texte en noir ou blanc selon la couleur (`inkOn`).

## Commentaires et repères
- Un **repère** est un commentaire avec l'interrupteur « Repère » activé. Commentaire = **rond** ; repère = **losange** avec un trait vertical qui touche le losange et traverse les scènes, suivi de son libellé (graisse normale, non cliquable, tronqué à l'espace disponible).
- Interrupteur **cadenas** : verrouillé = forme pleine, non déplaçable ; libre = point blanc au centre. **Activer « Repère » active aussi le cadenas.**
- Tout en **bleu des widgets** (`var(--accent)`).
- Bande **Com.** avec un petit **crayon** (même bouton que Film Score) : crayon enfoncé = mode édition, un clic sur la bande crée un commentaire ; crayon relâché, un clic sur la bande déplace seulement la tête de lecture. Les points existants restent cliquables et déplaçables dans les deux cas. **R** pose un repère verrouillé (onglets Scènes et Commentaires) ; à l'arrêt, la fenêtre s'ouvre, en lecture un simple message.
- Onglet **Commentaires** : tous les commentaires et repères, filtres Tous / Commentaires / Repères, détail dans le panneau (timecode, Lire d'ici, interrupteurs, texte, supprimer, précédent/suivant).

## Musique par cue
- **MP3** : un par cue, stocké dans le navigateur (IndexedDB) ; le JSON garde la référence ; ailleurs, « Relier le fichier… ». Lecture synchronisée In→Out, décalage « Début du MP3 à l'In », « Caler l'Out sur la fin du MP3 ».
- **Progression d'accords** : même syntaxe texte que Film Score, tempo, mesure, début après l'In, volume, répétition jusqu'à l'Out ; instrument **Piano** (plaqués) ou **Cordes** (tenus), mêmes timbres que Film Score.
- ×2 s'applique à YouTube, au MP3 et aux accords.

## Recalage sur un nouveau montage
- Lancé par « Recaler sur un nouveau montage… » (Réglages du film) ou proposé quand le lien YouTube change.
- On replace le début de chaque scène (S pendant la lecture, glisser les coupes, ou saisie du timecode) ; anciennes coupes en pointillés.
- Cues, commentaires et repères gardent leur écart au début de leur scène ; les repères verrouillés servent d'**ancres** (interpolation dans la scène).
- Rapport « À vérifier » : durées changées, débordements de coupe, hors du film, scènes < 1 s. Option : cues validées dont la durée change → « À valider ».
- Annuler ou Valider ; les 3 dernières versions sont gardées dans le JSON ; Ctrl+Z après validation.

## Réglages du film
Titre, lien YouTube, cadence (23,976 / 24 / 25 / 29,97 NDF / 30), départ du timecode (01:00:00:00 par défaut), pré-roll / post-roll, verrouillage de la numérotation.

## Menu Projet : exports, enregistrement en ligne
- Sauvegarde automatique dans le navigateur (`fa-spotting-v1`), export / import JSON.
- Exports : marqueurs **EDL pour DaVinci Resolve** (repères), liste **CSV**.
- Export **placement des musiques pour DaVinci Resolve** (`.fcpxml`, FCPXML 1.8, menu Projet) : une timeline avec un clip audio par cue, nommé d'après le numéro (`2M3.WAV`), sans les fichiers ; Resolve les relie par leur nom (fichiers déjà dans le Media Pool, ou « Relink »). Cadence et timecode de départ du film ; cues qui se chevauchent sur des pistes différentes ; si un MP3 est associé, son décalage « Début du MP3 à l'In » est repris. Le titre de la cue est dans la note du clip.
- Export **MP3 de la musique du film** (menu Projet) : toutes les cues (MP3 + progressions d'accords) mixées à leur place sur toute la timeline (avant/après compris), 48 kHz, 320 kbit/s, rendu hors ligne (`OfflineAudioContext`) puis encodage par **lamejs 1.2.1** (LGPL, intégré dans `spotting.html` en `<script type="text/plain" id="lameSrc">`, exécuté dans un Worker). Le retard de l'encodeur (1105 échantillons) est retiré pour que le fichier soit synchro à l'image ; le toast indique le timecode de départ. Exception assumée à la règle « aucune bibliothèque » (choix de l'utilisateur, 14/12/2026). Les MP3 absents du navigateur sont ignorés et signalés.
- **Enregistrement en ligne** (`api/spot.php`) : Projet → Enregistrer en ligne (ou Ctrl+S) envoie le projet sur le serveur avec un code ; l'URL devient `?p=CODE`, à partager. Pas d'enregistrement automatique en ligne : il faut enregistrer.
  - **Toute personne qui a le lien peut enregistrer sur le même projet.**
  - Chaque enregistrement crée une **révision** (la précédente est gardée en `.prev.json`).
  - Indicateur sous le titre : « Enregistré · ta version : rév. N du … » ou, en orange, « Modifications non enregistrées · … » ; « rév. M en ligne (heure) : fusionner » si quelqu'un a enregistré depuis.
  - **Fusion à trois voies** (`merge3(base, mine, theirs)`) par élément (id) puis par champ : ce que l'autre a changé est récupéré, ce que j'ai changé est gardé ; même champ modifié des deux côtés → **ma version gardée** (conflit compté) ; supprimé d'un côté et modifié de l'autre → conservé ; ajouts des deux côtés gardés. Ctrl+Z annule la fusion.
  - Vérification toutes les 60 s et au retour sur l'onglet ; Projet → « Récupérer et fusionner la version en ligne » / « Revenir à la version en ligne (abandonner mes changements) » ; avertissement en quittant la page avec des changements non enregistrés.
  - Les MP3 ne sont pas envoyés (restent dans le navigateur).
- Au rechargement, la vidéo reste en **pause** (correctif de la lecture automatique — à confirmer sur lpplus.fr).

## Raccourcis
Espace lecture/pause · ← → 1 s · Maj+← → 1 image · Tab onglet suivant · I / O début/fin de cue · S couper une scène (ou placer un début pendant un recalage) · R repère · M couper la musique · F vidéo en grand · Ctrl+S enregistrer en ligne · Ctrl+Z / Ctrl+Maj+Z · ? aide · Échap fermer/revenir · Alt en glissant : sans aimant.

## Modèle de données (JSON `for-accord-spotting`, version 1)
```
D = {
  format:'for-accord-spotting', version:1,
  film:{title, yt, fps, tcStart, duration, pre, post, numLock},
  themes:[{id, name, color, desc}],
  scenes:[{id, start, name}],            // la 1re scène commence à -1e6
  comments:[{id, t, text, mark, lock}],  // mark:true = repère
  cues:[{id, num, title, in, out, theme, status 0-4, intent, cut, audio, prog}],
  versions:[{date, yt, data}]            // 3 dernières, après recalage
}
```
Ancien tableau `marks` migré en commentaires `mark:true` par `norm`. Anciennes couleurs de thème converties vers la palette actuelle (`nearPal`).
Stockage navigateur : `fa-spotting-v1`, `fa-spotting-online`, `fa-spotting-base` (base de fusion), `fa-spotting-mix`, `fa-spotting-lw`, `fa-spotting-audio` (IndexedDB).

## `api/spot.php`
- `GET spot.php?code=XXXX[&head=1]` → `{ok, rev, saved[, data]}`
- `POST {code?, baseRev?, data}` → `{ok, code, rev, saved}` ; **409** `{error:'conflict', rev, saved, data}` si `baseRev` n'est plus la dernière révision.
- Verrou `flock`, écriture atomique (fichier temporaire + renommage), `code.json` + `code.meta.json` `{rev, created, saved}` + `code.prev.json`.
- Codes de 10 caractères (`abcdefghijkmnpqrstuvwxyz23456789`), taille max 4 Mo, dossier `api/spots/` protégé par `.htaccess` (Require all denied).
- Pas de base de données. Le dossier `api/spots/` doit être accessible en écriture par PHP (à vérifier chez OVH).
