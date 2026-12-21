# 07 — Feuille de route (idées en attente)

**Rien de cette liste ne doit être commencé sans le feu vert de l'utilisateur.**

## Film Score
- **Nouvelle mise en page** d'après la maquette discutée : piano roll pleine largeur ; au-dessus, 2 colonnes : à gauche une petite colonne tonalité / modes, à droite les éléments de section ; en-tête minimal commun aux modules (maquette « Homogénéisation » sur claude.ai).
- Réajustement de tempo : éventuellement ×3/2, ×2/3, ou adaptation des styles/rythmes pour garder le même groove en temps réel.
- Connexion par compte Google (évoquée).
- Version mobile (reportée).
- Propositions du 18/12/2026 (compétence « music-composition ») :
  - **Transformer le thème** (leitmotiv) et **Réharmoniser un passage** : retenues par l'utilisateur, plan présenté, **attendent son OK** avant d'être codées.
  - Plus de modulations dans les Transitions (enharmonique, modale, marche, montée d'un demi-ton, retour).
  - Courbe d'énergie / densité sous les tuiles du morceau.
  - Relecture de la conduite des voix (quintes parallèles, sensible…), présentée comme des couleurs.
  - Contre-chant automatique sur une nouvelle piste.
  - Styles / Rythmes : break toutes les 4 ou 8 mesures ; niveaux « calme / plein » ; styles pizzicato, pédale seule, ostinato minimaliste, coups d'orchestre ; doublon « Battement de cœur » (style et rythme).
  - Pédagogie : récit de la progression, écoute comparée A/B des cadences, mini-exercices pour la master class.

## Jeu humain (suite du style Piano rubato, V 3.14)
- Réglage « Jeu humain » par piste (cadenas, intensité, caractère : naturel, romantique, retenu, jazz ; pédale ; dé « autre interprétation »).
- Choix d'affichage dans le piano roll : écrit / joué / les deux.
- Export MIDI : option « notes jouées » / « notes écrites ».
- D'autres styles rubato ; rythmes de batterie qui « suivent la respiration » (timbales, percussions libres).

## Spotting
- Recalage : **comparaison A/B** ancienne / nouvelle vidéo ; **recalage automatique** par import des EDL des deux montages.
- MP3 **étape 2** : envoi sur le serveur OVH (`upload.php`) pour le partage.
- Partage avec la réalisatrice / le réalisateur : commentaires partagés, **validations nominatives**.
- Lien en lecture seule / lien d'édition séparés (idée devenue moins utile depuis que tout le monde avec le lien peut modifier).
- **Rapport complet imprimable**.
- Numéro de version affiché.

## Lien entre les deux modules
- « **Envoyer vers une cue** » depuis Film Score (rendu audio + lien vivant), puis « **Composer cette cue** » depuis Spotting.
- Ensuite, un **moteur commun** `foraccord-engine.js` (théorie, synthé, lecture) partagé par les deux modules, pour jouer un fichier Film Score dans Spotting sans format intermédiaire.
- Intégration de mélodies créées dans Film Score.

## Documentation
- Tenir `docs/` à jour à chaque fonctionnalité importante (le Projet claude.ai garde aussi une copie).
