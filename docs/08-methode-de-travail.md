# 08 — Méthode de travail avec Claude

## Le cycle d'une modification
1. **Comprendre la demande.** Souvent dictée : relire avec indulgence (« queue » = cue). Si un point est ambigu, poser **une** question courte. Pour un gros sujet, proposer d'abord une mise en œuvre et attendre « OK ».
2. **Sauvegarder** : partir de la dernière version du dépôt GitHub `pandaf-code/foraccord`.
3. **Modifier** en respectant les conventions (`04-conventions-design.md`), en ASCII pur.
4. **Incrémenter la version** de Film Score (pied de page, date du jour).
5. **Tester** : chargement sans erreur JavaScript, la fonction elle-même, un cas limite ; capture d'écran si c'est visuel.
6. **Montrer** : mettre à jour l'aperçu (artifact « FOR ACCORD » pour Film Score, « FOR ACCORD Spotting » pour Spotting, ou panneau d'aperçu dans Claude Code).
7. **Rendre compte en français** : ce qui change pour lui, comment s'en servir, ce qui n'a pas pu être vérifié. Court.
8. **Envoyer sur GitHub** (commit + push sur `main`) après chaque modification livrée.
9. **Livrer le fichier** : Spotting après chaque changement ; Film Score seulement sur demande.

## Les retours de l'utilisateur
- Il laisse des **commentaires épinglés** sur l'aperçu : chacun vise un élément précis ; les traiter tous, à la lettre.
- Il réagit vite et franchement (« Remets les ronds… C'était mieux ») : revenir en arrière sans discuter.
- Il aime qu'on lui propose des idées, mais décide seul de les faire.

## Garder la mémoire du projet
- Ce dossier (`CLAUDE.md` + `docs/`) est la référence. Le mettre à jour après chaque évolution notable (nouvelle fonction → module concerné ; décision → historique ; idée reportée → feuille de route).
- Une copie des documents est rangée dans le **Projet claude.ai « Accords à l'image »**.
- Les aperçus publiés gardent l'historique des versions des deux applis : en cas de perte, repartir de la dernière version publiée.

## Tests techniques
```bash
# serveur local + test Playwright (Node)
python3 -m http.server 8765 &
NODE_PATH=$(npm root -g) node test.js
# API PHP de Spotting en local (penser à supprimer api/spots/ après)
php -S 127.0.0.1:8790 -t .
```
- YouTube, sons WebAudio réels et serveur OVH ne se vérifient pas en test automatique : le dire.
- Pour Spotting, tester la fusion avec deux contextes de navigateur distincts.
