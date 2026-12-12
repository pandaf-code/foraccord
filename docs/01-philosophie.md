# 01 — Philosophie : pourquoi FOR ACCORD existe

## Le point de départ

Laurent PINARD compose la musique de courts métrages. Composer à l'image, c'est sans cesse répondre à deux questions :

1. **Quelle couleur harmonique pour cette scène ?** (tonalité, mode, accords, cadences : ce qui fait qu'une musique sonne héroïque, nostalgique, menaçante, merveilleuse…)
2. **Où et comment la musique se place dans le film ?** (où commence une cue, où elle s'arrête, quel thème elle porte, où en est son écriture, ce qu'en pense la réalisatrice ou le réalisateur.)

Les outils existants répondent mal aux deux à la fois. Le projet est né de l'envie de reprendre les idées de **Chord Player (OneMotion)** — choisir une tonalité, entendre les accords, construire une progression — et d'y ajouter **ce qui manque pour la musique de film** : les couleurs modales expliquées en termes d'image, les emprunts « de cinéma », les cadences de film, le calage sur une durée, puis tout le volet spotting.

Il a commencé comme un **prototype jouable** (« Accords à l'image »), puis il est devenu une vraie application, renommée **FOR ACCORD**. (En dictée, le nom est souvent transcrit « fort accord » ou « faux raccord ».) La graphie « for. » façon nuance de partition a été essayée puis abandonnée.

## Les deux modules

### Film Score — trouver et écrire la musique
L'atelier : on choisit une tonalité et un mode, on écoute les accords proposés, on construit une progression, on écrit une mélodie et des pistes dans un piano roll, on organise le morceau en sections, on exporte en MIDI / WAV / MP3 pour continuer dans un vrai logiciel (FL Studio…).
**Ce n'est pas un séquenceur complet** : c'est un outil d'esquisse rapide, pédagogique, centré sur l'harmonie.

### Spotting — placer la musique dans le film
Le tableau de bord du film : la vidéo (YouTube non répertoriée), découpée en scènes, avec les cues (In/Out, thème, intention, avancement), les commentaires et repères, la possibilité d'écouter une maquette MP3 ou une progression d'accords sur l'image, de recaler tout le travail quand le montage change, et de partager le projet par un lien.
**La cue sheet sert au suivi d'avancement visuel**, pas (pour l'instant) à la déclaration SACEM.

## Principes qui guident toutes les décisions

1. **Pour un musicien, pas pour un ingénieur.** Tout est en français, avec le vocabulaire du compositeur. Chaque bloc a son aide `?`, qui explique la théorie *en termes d'effet à l'image* (« le phrygien = menace », « la cadence rompue déjoue l'attente »).
2. **Écouter d'abord.** Un clic fait entendre ; on juge à l'oreille. « C'est l'oreille qui décide. »
3. **Révéler progressivement.** À la première ouverture, l'essentiel seulement ; les outils avancés (sections, pistes, batterie, cycle des quintes, cadences, ambiances, analyse) s'activent dans les Paramètres ⚙.
4. **Simple à déployer, simple à garder.** Un fichier HTML par module, sans dépendance, qui marche hors ligne et se dépose sur n'importe quel hébergement. Le travail est gardé dans le navigateur, exportable en fichier, et en ligne quand le serveur est là.
5. **Ne jamais perdre le travail.** Annuler / rétablir partout, sauvegarde automatique locale, formats de fichier rétrocompatibles, versions précédentes gardées (recalage, enregistrement en ligne), fusion plutôt qu'écrasement quand deux personnes travaillent en même temps.
6. **Le film commande.** Timecode, cadence d'images, calage d'un tempo sur une durée, réajustement du tempo sans changer la musique, recalage sur un nouveau montage : les outils suivent la logique de la post-production.
7. **Partager avec l'équipe du film.** Lien d'écoute de Film Score (sans compte, sans modification) ; projet Spotting partagé par lien, avec fusion des modifications de chacun.
8. **Une identité visuelle commune.** Les deux modules ont la même allure, la même palette de 12 couleurs, les mêmes interrupteurs, le même bleu d'accent.

## Pour qui d'autre ?

- D'abord pour l'usage personnel de Laurent sur ses films.
- L'outil a vocation à être utilisé par d'autres (comptes utilisateurs, page de confidentialité, lien de partage).
- Il prépare aussi une **master class sur la musique de film** pour des réalisateurs débutants (déc. 2026) : la dimension pédagogique de l'outil (modes, cadences, fonctions expliqués à l'image) va dans ce sens.

## Ce qu'on ne fait pas (volontairement, pour l'instant)

- Version mobile : reportée, l'ergonomie serait trop différente de la version ordinateur (la page d'écoute partagée, elle, marche sur téléphone).
- Gestion de versions des cues : une cue modifiée remplace l'ancienne.
- Lien musical complet Film Score ↔ Spotting : prévu, pas encore fait (voir la feuille de route).
- Thèmes secondaires : une cue = un seul thème.
