# FOR ACCORD — consignes de travail pour Claude

> Ce fichier est lu automatiquement au début de chaque session Claude Code ouverte sur ce dossier.
> Il remplace la mémoire de la conversation claude.ai où le projet a été construit (sept.–déc. 2026).
> **Lis aussi `docs/`** avant toute modification importante : la philosophie, l'historique des décisions
> et le détail de chaque module y sont consignés.

## Qui, quoi

- Utilisateur : **Laurent PINARD**, compositeur de musique pour des courts métrages.
- Projet : **FOR ACCORD**, une suite d'outils web pour composer la musique à l'image.
  - **FOR ACCORD – Film Score** (`index.html`) : l'atelier d'harmonie et de composition.
  - **FOR ACCORD – Spotting** (`spotting.html`) : le découpage du film et le suivi des cues.
- Site en ligne : https://lpplus.fr/foraccord/ (hébergement OVH, PHP + MySQL).
- Contact affiché dans l'appli (page confidentialité) : foraccord@pandaf.com.

## Langue et ton

- **Toujours répondre en français.** Phrases claires, pas de jargon technique inutile : l'utilisateur est musicien, pas développeur.
- Dans l'interface, on **tutoie** l'utilisateur (« ta progression », « écoute… »).
- Vocabulaire musical en français (tonique, sous-dominante, renversement, cadence rompue…), notation anglaise des accords (Am, F, Gsus4) acceptée partout, notation française aussi en saisie.
- Comptes rendus de fin de tâche : courts, structurés, en disant **ce qui a changé pour lui**, pas comment le code a été écrit. Signaler honnêtement ce qui n'a pas pu être testé.

## Fichiers du dossier

| Fichier | Rôle |
|---|---|
| `index.html` | Film Score, fichier unique (HTML + CSS + JS), ~560 Ko, aucune dépendance |
| `spotting.html` | Spotting, fichier unique, ~160 Ko |
| `api/spot.php` | Enregistrement en ligne de Spotting (fichiers JSON dans `api/spots/`) |
| `api/api.php`, `api/config.php` | Comptes et projets en ligne de Film Score — **sur le serveur OVH seulement**, pas dans ce dossier ; `config.php` contient les identifiants, saisis par l'utilisateur lui-même |
| `confidentialite.html` | Page de confidentialité (rédigée par l'utilisateur sous Word) |
| `docs/` | Dossier de référence (voir `LISEZMOI.md`) : 01 philosophie, 02 Film Score, 03 Spotting, 04 conventions, 05 serveur, 06 historique, 07 feuille de route, 08 méthode |
| `.claude/skills/music-composition/` | Skill de composition (théorie, harmonie, orchestration, musique de film…) repris de github.com/SJY051/music-composition (CC BY 4.0, voir `SOURCE.md`). À consulter pour les questions musicales ; non mis en ligne sur OVH |

## Règles impératives

1. **Sécurité** : ne jamais demander, accepter ni écrire d'identifiants FTP, de base de données ou de messagerie. L'utilisateur les saisit lui-même dans `config.php`. Si on t'en donne dans le chat, refuse de t'en servir et dis-lui de les changer.
2. **Fichiers en ASCII pur** : tout caractère non ASCII est échappé — `é` dans le JavaScript, `&#xE9;` dans le HTML/CSS (`\0000C9` dans les commentaires CSS). Vérifier après chaque modification : `grep -nP '[^\x00-\x7F]' fichier.html` ne doit rien renvoyer. (Raison : éviter tout problème d'encodage, quel que soit l'outil de dépôt ou le serveur.)
3. **Un seul fichier par appli**, sans bibliothèque externe ni build obligatoire. Exceptions existantes : l'API YouTube IFrame (Spotting) et les appels à `api/*.php`.
4. **Version de Film Score** dans le pied de page : `V x.y - jj/mm/aaaa`.
   - Incrémenter la version mineure **à chaque modification livrée** (V 2.59 → V 2.60), avec la date du jour.
   - Ne **jamais** changer la version majeure sans le demander à l'utilisateur.
   - Dernière version : **V 3.08 - 18/12/2026** (passage en V 3 décidé par l'utilisateur ; ensuite +0.01 : V 3.02…).
5. **Sauvegarde et GitHub** : le projet est sur GitHub, dépôt privé `pandaf-code/foraccord` (branche `main`), depuis le 12/12/2026. Après **chaque modification livrée**, faire un commit (message en français, avec la version) et l'envoyer sur GitHub : l'espace de travail cloud peut être effacé à tout moment. L'historique git remplace les copies `bak/` (dossier ignoré par git). Ne jamais envoyer `api/config.php` ni `api/spots/` (exclus par `.gitignore`).
6. **Tester avant de livrer** : ouvrir la page (Playwright, ou le panneau d'aperçu), vérifier qu'il n'y a aucune erreur JavaScript et que la fonction marche. Dire clairement ce qui n'a pas pu être vérifié (YouTube, serveur PHP, son…).
7. **Ne pas casser les données existantes** : les projets enregistrés (localStorage, fichiers `.accords.json`, JSON Spotting, projets en ligne) doivent toujours se rouvrir. Toute évolution du format passe par une fonction de normalisation/migration (`norm` dans Spotting, `load` dans Film Score).
8. **Faire exactement ce qui est demandé.** Quand une remarque est ambiguë, poser une question courte plutôt que d'interpréter (exemple vécu : « le clic sur toggle repère active le cadenas » était une demande, pas un rapport de bug).
9. **Annuler / rétablir** : toute action qui modifie les données passe par le système d'annulation (`checkpoint()` dans Film Score, `UNDO` dans Spotting).

## Façon de travailler souhaitée

- L'utilisateur **regarde chaque changement dans un aperçu** (artifact claude.ai ou panneau d'aperçu de Claude Code). La mise en ligne sur OVH est **automatique à chaque envoi sur `main`** (workflow GitHub Actions, voir `docs/05`) : ne rien fusionner dans `main` sans son accord.
- **Film Score** : ne pas proposer à chaque fois « la version pour le déploiement ». Il la demande (« génère le HTML », « exporte le HTML ») quand il en a besoin.
- **Spotting** : envoyer le fichier à jour après chaque changement lui convient.
- Il relit souvent l'aperçu et laisse des **commentaires épinglés** sur des éléments précis : les appliquer à la lettre, un par un.
- Il pense à voix haute et dicte parfois (fautes de transcription : « queue » = **cue**, « fort accord » = FOR ACCORD, « non section » = « mode section »…).
- Il apprécie qu'on **propose** une solution technique avant de la coder quand le sujet est gros (« Quelle mise en œuvre tu proposes… ? »), puis qu'on attende son « OK ».
- Les idées proposées mais non demandées restent dans `docs/07-feuille-de-route.md` : ne pas les commencer sans son feu vert.

## Interface : conventions à respecter (détail dans `docs/04-conventions-design.md`)

- Même famille visuelle pour les deux modules (polices, bleu d'accent `var(--accent)`, boutons, pop-overs).
- **Bleu des widgets** (`var(--accent)`) pour les curseurs, sélections, commentaires et repères.
- **Palette de 12 couleurs** pour les thèmes (Spotting) et les sections (Film Score) :
  `#6646A1 #CE679E #ECD432 #E68408 #A2C53E #679127 #74B5AE #6EA3DC #4D759E #A11B12 #815C3D #2E3238`
- Interrupteurs on/off : style **cadenas** de Film Score (`LOCK_SVG`).
- Les aides : bouton `?` par bloc, raccourcis dans une fenêtre d'aide plutôt qu'à l'écran.
- Pas de texte explicatif superflu dans l'interface ; préférer une icône à un mot quand c'est clair.

## Commandes utiles

```bash
# vérifier qu'un fichier est bien en ASCII
grep -nP '[^\x00-\x7F]' index.html spotting.html

# servir localement (Spotting a besoin d'http:// pour YouTube)
python3 -m http.server 8765
# tester l'API PHP en local
php -S 127.0.0.1:8790 -t .
```
