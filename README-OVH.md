# Guide de Déploiement OVH — KTK Designed 🚀

Ce document explique comment déployer le CMS custom KTK Designed sur votre hébergement mutualisé OVH.

## 1. Préparation Locale (Laragon)

Assurez-vous que toutes les dépendances Composer sont bien installées dans `vendor/` :
```bash
composer install --no-dev --optimize-autoloader
```

## 2. Base de Données OVH

1. Connectez-vous au Manager OVH.
2. Allez dans Web Cloud > Hébergements > *votre-domaine* > Bases de données.
3. Créez une nouvelle base de données (ex: `ktkdesign_db`). Notez les identifiants : Serveur, Nom de la base, Utilisateur, Mot de passe.
4. Accédez à phpMyAdmin via OVH et **importez le fichier `schema.sql`** qui se trouve à la racine du projet.

## 3. Configuration de l'Environnement (.env)

Avant d'envoyer les fichiers sur OVH, modifiez le fichier `.env` local (NE JAMAIS l'ajouter à Git) avec les identifiants OVH :

```env
# Base de données OVH
DB_HOST=votre-serveur-db.mysql.db
DB_NAME=ktkdesign_db
DB_USER=votre-utilisateur-db
DB_PASS=votre-mot-de-passe-db

# App
APP_ENV=production
APP_URL=https://votre-domaine.com
APP_SECRET=GénérerUneCléComplexeDe32CaractèresIci

# ... Le reste ne change pas ...
```

## 4. Transfert FTP

Ouvrez FileZilla (ou Cyberduck) et connectez-vous à votre FTP OVH :

1. Naviguez jusqu'au dossier **`www`** ou le dossier racine de votre domaine.
2. IMPORTANT : OVH pointe souvent vers `/www`. Le projet utilise le dossier `public/` comme racine sécurisée.
3. Deux solutions pour gérer ça sur OVH mutualisé :
   - **Solution A (Recommandée - Multisite)** : Dans le Manager OVH, modifiez la cible Multisite pour qu'elle pointe vers `www/public`. Ensuite, uploadez *absolument tout* le contenu du dossier `ktkdesign` dans `www/`.
   - **Solution B (Via .htaccess OVH racine)** : Uploadez `ktkdesign` dans `/www/ktkdesign`. Puis à la racine de `/www`, créez un `.htaccess` qui redirige vers `public/`.

## 5. Dossiers et Droits d'Accès

Assurez-vous que les dossiers suivants ont les permissions d'écriture (CHMOD 755) pour que les uploads PHP fonctionnent :
- `uploads/projects/`
- `uploads/blog/`

## 6. Connexion Back-office

Une fois en ligne, allez sur `https://votre-domaine.com/admin/login`
- Identifiant par défaut : `ktkadmin`
- Mot de passe par défaut : `admin`

**⚠️ IMPORTANT : Changez immédiatement ce mot de passe en base de données (générez un nouveau hash bcrypt).**

---
*Généré par Antigravity pour KTK Designed ©️ 2026*
