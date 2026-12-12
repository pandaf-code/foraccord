# 05 — Serveur et déploiement

## Hébergement
- **OVH**, PHP + MySQL. Site : https://lpplus.fr/foraccord/
- Choix fait : comptes et projets en ligne **chez OVH en PHP + MySQL** (Supabase envisagé puis écarté). La connexion par compte Google avait été évoquée, non faite.

## Arborescence sur le serveur
```
/foraccord/
  index.html            Film Score
  spotting.html         Spotting
  confidentialite.html  Page de confidentialité
  api/
    api.php             Comptes + projets Film Score (MySQL)
    config.php          Identifiants (base, e-mail) — rempli par l'utilisateur, jamais partagé
    spot.php            Enregistrement en ligne de Spotting (fichiers JSON)
    spots/              Projets Spotting (créé par spot.php, protégé par .htaccess)
```

## Déploiement
- **Automatique depuis le 12/12/2026** : chaque envoi sur la branche `main` de GitHub déclenche le workflow `.github/workflows/deploiement-ovh.yml`, qui copie par FTP sur `/www/lpplus/foraccord/` (utilisateur FTP dédié dont la racine est `/www/lpplus/`, d'où `server-dir: foraccord/`) les fichiers du site qui ont changé (index.html, spotting.html, confidentialite.html, api/spot.php). Lancement manuel possible : GitHub > Actions > « Deploiement OVH » > Run workflow.
- Identifiants lus dans les secrets GitHub `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, saisis par l'utilisateur lui-même. Jamais dans le code.
- Le workflow ne touche jamais `api/api.php`, `api/config.php` ni `api/spots/` (exclus). Il garde sur le serveur un fichier `.ftp-deploy-sync-state.json` pour savoir ce qui a déjà été envoyé : ne pas le supprimer (sinon tout est renvoyé au passage suivant, sans autre conséquence).
- Conséquence : **fusionner dans `main` = mettre en ligne**. Les essais se font sur une branche à part.
- Il reste possible de publier soi-même par FTP.
- Claude prépare les fichiers ; pour Film Score, **seulement quand il le demande** (« génère le HTML »).
- Après dépôt de `spot.php` : vérifier que `api/spots/` peut être créé et écrit par PHP (droits OVH).

## Sécurité
- **Aucun identifiant dans la conversation, le code ou les fichiers de ce dossier.** `config.php` est rempli par l'utilisateur directement sur le serveur.
- `api/spots/.htaccess` : `Require all denied` (les JSON ne sont pas lisibles directement).
- Spotting en ligne : quiconque a le lien `?p=CODE` peut lire **et modifier** → ne transmettre le lien qu'aux bonnes personnes. (Un modèle « clé de propriétaire » a existé, puis a été retiré pour permettre le travail à plusieurs.)
- Film Score : le lien d'écoute ne permet pas de modifier ; il est désactivable.

## Ce qui ne marche pas dans les aperçus (artifacts claude.ai)
Comptes, enregistrement en ligne, lien d'écoute, et selon les cas YouTube, téléchargements et stockage local. Ces fonctions ne se testent que sur lpplus.fr ou avec un serveur PHP local (`php -S 127.0.0.1:8790 -t .`).

## Points à vérifier sur lpplus.fr (au 12/12/2026)
- Spotting : la vidéo reste en pause au rechargement (correctif autoplay).
- Spotting : ×2 sur YouTube.
- `spot.php` : droits d'écriture de `api/spots/`, enregistrement / conflit / fusion entre deux navigateurs.
