# 06 — Historique et décisions

Reconstitué le 12/12/2026 à partir de la conversation claude.ai (projet « Accords à l'image »), de la mémoire du projet et du code. Les étapes d'avant décembre sont résumées : le détail fin des premiers échanges n'est plus disponible.

## Automne 2026 — naissance
- Idée : une application d'assistance musicale reprenant **Chord Player (OneMotion)**, en ajoutant des fonctions de composition **à l'image**. Choix de commencer par un **prototype jouable** (premiers fichiers : `harmonie.html`, puis `accords-a-l-image.html`).
- Nom de travail : **« Accords à l'image »**, sous-titre « Assistant d'harmonie à l'image ».
- **12/10/2026 : V 1.0.** Règle : +0.01 à chaque modification, version majeure sur décision de l'utilisateur.

## Octobre–novembre 2026 — l'atelier se construit (versions 1.x → 2.x)
Fonctions ajoutées au fil des versions (ordre approximatif) : accords de la gamme et couleurs de film, « Et ensuite ? », cycle des quintes, Tonnetz, cadences, ambiances, styles d'écriture et éditeur de style, piano roll et analyse d'accords, multipistes, batterie et éditeur de rythme, sections / arrangement / transitions, exports MIDI / WAV / MP3, import MIDI, fichiers `.accords.json` et `.styles.json`, thème sombre, paramètres et blocs masquables, aide de bienvenue.

## Novembre 2026 — en ligne
- Déploiement sur **OVH** : https://lpplus.fr/foraccord/
- Comptes et projets en ligne en **PHP + MySQL chez OVH** (plutôt que Supabase) : `api/api.php`, synchronisation entre appareils, « Mes projets ».
- **Lien d'écoute** partageable (sans compte, sans modification).
- Page de **confidentialité** (01/11/2026), contact foraccord@pandaf.com.
- **Version mobile reportée** (ergonomie trop différente).
- Règle de sécurité : jamais d'identifiants dans le chat ; l'utilisateur remplit `config.php`.

## Renommage
- « Accords à l'image » devient **FOR ACCORD**. Essai de graphie « for. » (nuance de partition) abandonné.
- Le module de composition devient **« FOR ACCORD – Film Score »**, à côté du futur module **« Spotting »**.

## Début décembre 2026 — cadrage de Spotting
Décisions de l'utilisateur :
- Cue sheet sur vidéo (scènes, cues, thèmes, commentaires, avancement, validations) ; vidéo sur **YouTube**.
- Un projet Spotting peut regrouper plusieurs projets FOR ACCORD ; une cue n'est reliée qu'à un seul morceau (à revoir).
- La cue sheet = **suivi d'avancement visuel**, pas une déclaration SACEM pour l'instant.
- **Pas de versions de cues** : une cue modifiée remplace l'ancienne. Modifier une cue validée peut obliger à la revalider.
- **Un seul thème par cue** ; les thèmes reviennent sur plusieurs cues.
- **Première étape sans lien musical** avec Film Score : uniquement le descriptif et le suivi.

## 06/12/2026 — Spotting V1 et palette
- Spotting V1 publié (artifact « FOR ACCORD Spotting ») : timeline, vidéo 50 %, panneau à droite, puis **onglets** Scènes / Cues (plus compacts qu'un interrupteur), scènes déplaçables à la souris, séparateur discret.
- Tableau des cues : zone numéro + état non cliquable en gris très clair ; ligne active en bleu clair.
- **MP3 par cue – étape 1** (stockage dans le navigateur). Pas d'icône note sur la timeline ; l'info est dans le tableau.
- **Progression d'accords par cue** (Piano plaqué / Cordes tenues, libellés cohérents avec Film Score).
- Nouvelle **palette de 12 couleurs** (fournie en image par l'utilisateur, + anthracite) pour les thèmes, appliquée aussi aux sections et pistes de Film Score (**V 2.58**), intro et thème inversés ; feuille récapitulative créée.
- Cue sans thème : gris très léger. Thèmes réordonnables ▲▼.
- Question « faut-il passer sur Claude Code ? » posée une première fois.

## 07/12/2026 — commentaires, recalage, en ligne
- Bande **Commentaires** sur la timeline ; commentaires sous la vidéo pendant 5 s.
- **Repères = commentaires avec l'interrupteur « Repère »** (losange), commentaires en rond ; cadenas (point blanc = libre, plein = verrouillé) ; activer Repère verrouille ; libellé après le losange ; tout en bleu des widgets (après essais rouge puis bleu acier).
- Raccourcis déplacés dans une **fenêtre d'aide** (`?`) ; mélange son compact avec icônes à droite du timecode ; **×1/×2**.
- Retrait des boutons « + Commentaire / + Repère » ; Intention au-dessus des commentaires ; « ▶ Lire depuis l'In ».
- 3e onglet **Commentaires** ; détails ouverts dans le panneau avec une **flèche retour** commune.
- **Recalage sur un nouveau montage** (proposé par Claude, validé « OK »).
- **Enregistrement en ligne** (`spot.php`, code, `?p=`), puis **lecture en pause au rechargement**, puis **fusion à plusieurs** avec révisions et heure de ma version. Tout le monde avec le lien peut modifier.

## 12/12/2026
- Film Score **V 2.59** : barre de progression de la section en lecture « Section éditée » ; **Réajuster le tempo sans changer la musique** (÷ 2 / × 2).
- Réinitialisation de l'espace de travail cloud de Claude : la source lisible et les scripts de build ont été perdus ; reprise depuis le dernier `index.html` exporté (même code, accents échappés). Leçon : **garder une copie de référence hors de l'espace de Claude** (aperçus publiés, ce dossier, Projet claude.ai).
- Décision : **rester sur claude.ai avec les aperçus**, publier soi-même ; GitHub écarté. Création de ce dossier et de `CLAUDE.md` pour pouvoir passer sur Claude Code sans rien perdre.

- **Passage sur Claude Code** (session cloud), dossier versionné localement avec git ; GitHub toujours écarté.
- Film Score **V 3.0** (version majeure décidée par l'utilisateur) : **rationalisation des couleurs**. Socle de variables identique dans Film Score et Spotting (bleu clair de sélection unifié sur `#DCEFF8` / `#143244`, `--danger`, `--ok`, `--warn`, 4 niveaux d'ombre/voile au lieu de 11), plus aucune couleur écrite en dur, mini-claviers et clavier du piano roll avec une vraie version sombre. Spotting en sombre : texte des boutons bleus en foncé, comme Film Score.
- Film Score **V 3.01** : couleurs des fonctions harmoniques homogénéisées avec les statuts et les pistes (T orange `#E68408`, SD vert `#679127`, D rouge `#B0412B`, ★ violet `#6646A1`, au lieu de l'ocre, du vert sapin et du violet d'avant).

- Film Score **V 3.02** et Spotting : ménage. Retrait du code mort (ancien export MIDI d'une seule section, ancien export WAV, fonction d'annulation vide, styles d'éléments disparus ; dans Spotting : ancien interrupteur, anciennes lignes de scène, étiquettes Scènes/Cues de la timeline, deux fonctions jamais appelées), retrait de vérifications de prudence inutiles, thème sombre écrit une seule fois par fichier. Aucun changement visible (captures avant / après identiques).
- Film Score **V 3.03** : tonique en bleu d'accent ; l'ampoule (notes des accords allumées) a sa propre couleur, jaune `#ECD432`, au lieu de reprendre la couleur de la tonique (orange).
- Film Score **V 3.04** : la section **Thème** prend le bleu d'accent `#1580B4` (le bleu de la sélection dans le piano roll) au lieu du bleu ciel `#6EA3DC`. Couleur fixe, la même en clair et en sombre, comme les autres sections.
- Film Score **V 3.05** (18/12/2026) : bloc **Progressions** (Cadences + Ambiances réunies, rangées par besoin de la scène : Ouvrir, Installer, Faire monter, Basculer, Laisser en suspens, Conclure ; filtre Émotion commun) ; 5 rythmes Film (timbales accordées sur la tonique, caisse claire militaire, tic-tac aux wood-blocks, toms tribaux, pulsation bande-annonce) ; cadence à la sixte augmentée ; 6 ambiances modales (dorien ×2, mixolydien, phrygien, lydien, mineur mélodique) ; note caractéristique du mode surlignée dans le piano roll.
- Film Score **V 3.06** (18/12/2026) : Progressions — filtre « Dans la gamme » sur tous les onglets, mêmes actions sur toutes les cartes (écouter, remplacer, ajouter, copier en texte), 14 enchaînements ajoutés pour couvrir chaque onglet × émotion en majeur et en mineur.
- Film Score **V 3.07** (18/12/2026) : mise en page pleine largeur comme Spotting — en-tête en barre blanche collée en haut (trait en dessous), plus de limite de 1320 px, marges de 20 px (16 px sous 640 px).
- Film Score **V 3.08** (18/12/2026) : « Et ensuite ? » placé à droite de « Accords de la gamme » (sous les deux entre 921 et 1500 px) ; Cycle des quintes, Accords de la gamme et Et ensuite ? réunis sous un seul réglage d’affichage « Accords de la gamme » (clé `hide.harm`, affiché si l’un des trois l’était).
- Film Score **V 3.09** et Spotting (20/12/2026) : en-têtes homogènes. Film Score : nom du projet + indications + état de la sauvegarde sous le titre, menu « Projet » (Nouveau, Charger la démo), lecture et timecode déplacés dans une tuile à droite du bloc Tonalité et mode. Spotting : menu « Fichier » renommé « Projet », Thèmes et Réglages du film rangés dedans.
- Film Score **V 3.10** et Spotting (20/12/2026) : titre « FOR ACCORD » à la même taille dans les deux modules (22 px, comme Film Score).
- Film Score **V 3.11** et Spotting (20/12/2026) : titre « FOR ACCORD » ramené à 19 px dans les deux modules ; bandeau du haut de Film Score à la hauteur de celui de Spotting (indications et sauvegarde sur une ligne, boutons ronds de 36 px).
- Film Score **V 3.12** (20/12/2026) : titre de l'onglet comme Spotting, « Nom du projet · Film Score » (ou « FOR ACCORD Film Score » sans nom), mis à jour quand on renomme le projet. Page d'écoute inchangée (« Nom · FOR ACCORD »).
- Spotting (19/12/2026) : **vidéo en grand** — bouton plein écran dans le transport (touche F), vidéo seule avec mini-timeline (cues, coupes, repères, tête de lecture) et transport.
- **GitHub adopté** finalement : dépôt privé `pandaf-code/foraccord`, créé par l'utilisateur ; tout l'historique depuis la V 2.59 y est envoyé, puis un envoi après chaque modification.

## 21/12/2026 — jeu humain (V 3.14)
- Demande : un rubato de piano réaliste, **non destructif** (on continue d'éditer ses notes), exporté en MIDI.
- Discussion : réglage par piste, puis rubato comme propriété d'un style. Décision de l'utilisateur pour une première version simple : **un seul style « Piano rubato »** ; s'il est choisi, le rubato piano + accords s'active sans autre réglage ; la batterie n'est pas affectée.
- Laissés pour plus tard (voir feuille de route) : réglages par piste (intensité, caractère), choix d'affichage écrit / joué dans le piano roll, option d'export « notes écrites ».

## Ce qui a été essayé puis abandonné (pour ne pas le reproposer)
- Graphie « for. ».
- Icône bulle pour les commentaires sur la timeline (retour aux ronds).
- Repères en rouge, puis en bleu acier (→ bleu des widgets).
- Libellés de repères en gras, cliquables.
- Bandeau de raccourcis sous la vidéo (→ fenêtre d'aide).
- Interrupteur Scènes/Cues (→ onglets).
- Étiquettes cliquables « Scènes » / « Cues » sur la timeline.
- Clé de propriétaire pour l'enregistrement Spotting (→ tout le monde avec le lien peut enregistrer, avec fusion).
- Supabase (→ PHP + MySQL OVH). GitHub (d'abord écarté, puis adopté le 12/12/2026).
