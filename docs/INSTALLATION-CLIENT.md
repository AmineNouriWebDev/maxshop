# Installation d'une instance vierge pour un nouveau client

Ce document décrit **la procédure actuelle** (manuelle) et **la procédure cible**
(installateur). Tant que la phase 3 de la roadmap n'est pas terminée, utiliser la
procédure actuelle en cochant la checklist.

---

## 1. Prérequis

| Élément | Minimum |
|---|---|
| PHP | 8.6.1 recommandé (dernière version sécurisée au 19/12/2026) — compatible 8.1+ |
| Extensions | `pdo_mysql`, `mysqli`, `gd` (webp), `mbstring`, `zip`, `curl`, `intl` |
| Base | MariaDB 10.6+ / MySQL 8 |
| Serveur | Apache avec `mod_rewrite` (ou Nginx équivalent) |
| Outils | Docker + Docker Compose (recommandé), Git, Node 18+ (build Tailwind) |
| Stockage | Prévoir plusieurs Go pour les médias |

---

## 2. Procédure actuelle (manuelle)

### 2.1 Récupérer le code

```bash
git clone <repo> maxshop-client
cd maxshop-client
```

### 2.2 Configurer l'environnement

Créer `env.php` (non versionné) à partir du modèle :

```php
<?php
$conn_env = [];
$conn_env['serveur']   = "base_de_donnees"; // ou localhost
$conn_env['user_bdd']  = "maxshop_user";
$conn_env['user_pass'] = "MOT_DE_PASSE_FORT";
$conn_env['name_bdd']  = "maxshop_db";
```

> `env.php` est ignoré par Git : c'est volontaire. Il doit être fourni à chaque
> déploiement (secret manager, variable d'environnement, ou fichier protégé).

### 2.3 Lancer les services

```bash
docker compose up -d --build
```

- Application : `http://localhost:8083`
- phpMyAdmin : `http://localhost:8084` (à ne pas exposer en production)

### 2.4 Base de données

Aujourd'hui, il n'existe **pas de dump versionné** dans le dépôt (`*.sql` est ignoré).
Deux options :

1. **Base existante** : restaurer un dump fourni par l'administrateur.
2. **Base neuve** : importer le schéma + données minimales (à produire en phase 3 :
   `database/schema.sql` et `database/seed.sql`).

```bash
docker exec -i maxshop_db mysql -uroot -proot maxshop_db < dump.sql
```

### 2.5 Compte administrateur

L'admin utilise la table `editor`. Créer un compte via l'interface ou en SQL
(le mot de passe doit être hashé en phase cible ; en attendant, MD5 est utilisé) :

```sql
-- NE PAS FAIRE EN PRODUCTION APRÈS LA PHASE 0
-- Exemple de création manuelle (à remplacer par l'installateur)
```

> ⚠️ Après la phase 0, ne plus jamais insérer de mot de passe en clair ni en MD5.

### 2.6 Build des assets

```bash
npm install
npm run build          # Tailwind front
npm run build:admin    # Tailwind admin
```

### 2.7 Branding et configuration

Dans l'admin (`/_admin_site/`) :

1. **Paramètres** : nom du site, slogan, logo, favicon, contact, adresse.
2. **Modules du site** : activer uniquement les fonctionnalités utiles
   (configurateur vidéosurveillance, configurateur PC, diagnostic, abonnements,
   applications…). Les configurateurs sont **désactivés par défaut** : à activer
   seulement si le client en a besoin. Voir `docs/MODULES-ET-PRESETS.md`.
3. **Thème** : choisir/créer un thème (couleurs, typo).
4. **Menus** : catégories, pages, liens.
5. **Blocs d'accueil** : hero, carrousel, trust, catégories.
6. **SEO** : titre, description, analytics, Search Console.
7. **Paiement / e-mail / intégrations** : clés et webhooks.
8. **Livraison** : frais, zones, états de commande.

### 2.8 Vérifications

```bash
curl -I http://localhost:8083/
curl -I http://localhost:8083/_admin_site/login.php
```

- [ ] Page d'accueil 200, sans erreur PHP
- [ ] Connexion admin OK
- [ ] Création d'un produit OK
- [ ] Ajout au panier + checkout OK
- [ ] E-mail de test reçu
- [ ] Sitemap accessible (`/sitemap.xml`)

---

## 3. Procédure cible (phase 3)

L'installateur `install/` automatisera :

```
Étape 1  Prérequis (PHP, extensions, permissions)
Étape 2  Connexion BDD (test)
Étape 3  Import schema + migrations
Étape 4  Création du super admin (mot de passe fort)
Étape 5  Choix du profil : vierge / démo / import JSON
Étape 6  Choix du type de commerce (preset) + modules à activer
Étape 7  Domaine + URL de base
Étape 8  Verrouillage (install.lock) + checklist
```

À la fin :

- `.env` généré,
- `storage/installed.lock` créé,
- `install/` bloqué ou supprimé,
- page de connexion super admin prête.

---

## 4. Checklist « nouveau client »

### Identité

- [ ] Nom du site, slogan, logo (SVG/PNG), favicon
- [ ] Palette de couleurs + typographie
- [ ] Coordonnées (tél, WhatsApp, e-mail, adresse)
- [ ] Réseaux sociaux
- [ ] Mentions légales / CGV / politique de confidentialité

### Catalogue

- [ ] Catégories et sous-catégories
- [ ] Marques
- [ ] Produits (au moins 1 par catégorie)
- [ ] Images optimisées (WebP, < 200 Ko)
- [ ] Stocks et variations (taille/couleur)
- [ ] Frais de livraison et zones

### Vente

- [ ] Moyens de paiement configurés et testés
- [ ] E-mails transactionnels (confirmation, expédition)
- [ ] Numéros de commande / WhatsApp / SMS
- [ ] Conditions de retour et délais

### SEO & mesure

- [ ] Titres et descriptions par page
- [ ] Sitemap généré et soumis
- [ ] Analytics + Search Console
- [ ] Bandeau cookies / consentement
- [ ] Redirections des anciennes URLs (si migration)

### Sécurité & exploitation

- [ ] Mot de passe super admin fort + 2FA
- [ ] `display_errors=0`, logs actifs
- [ ] HTTPS + HSTS
- [ ] Sauvegarde automatique + test de restauration
- [ ] Cron sitemap / images / sauvegardes
- [ ] Accès phpMyAdmin fermé en production
- [ ] Fichiers de debug/test supprimés
- [ ] Super admin ≠ admin quotidien

### Recette

- [ ] Parcours mobile complet
- [ ] Vitesse (Lighthouse > 80 sur mobile)
- [ ] Formulaire de contact reçu
- [ ] Commande test de bout en bout
- [ ] Aucun lien mort sur les pages principales

---

## 5. Domaine et HTTPS

1. Pointer le domaine vers le serveur.
2. Configurer le vhost Apache/Nginx.
3. Installer un certificat (Let's Encrypt).
4. Forcer HTTPS + HSTS.
5. Mettre à jour `APP_URL` / `chemin_absolu`.
6. Vérifier les URLs canoniques et le sitemap.

> Ne jamais laisser `offipro.net` ou un domaine d'exemple dans la configuration
> d'un client.

---

## 6. Sauvegarde et restauration

### Base

```bash
docker exec maxshop_db mysqldump -uroot -proot maxshop_db > backup-$(date +%F).sql
```

### Médias

```bash
tar czf media-$(date +%F).tar.gz media/
```

### Bonnes pratiques

- Sauvegarde quotidienne, conservation 30 jours.
- Copie hors serveur (S3, Backblaze, autre serveur).
- **Tester la restauration** au moins une fois par mois.
- Chiffrer les sauvegardes contenant des données clients.

---

## 7. Rollback

1. Restaurer la base depuis le dernier dump.
2. Restaurer les médias.
3. Revenir au commit/tag précédent.
4. Vider les caches (`storage/cache`, OPcache).
5. Vérifier la page d'accueil et la connexion admin.

---

## 8. Ce qui reste à automatiser (phase 3)

- [ ] `database/schema.sql`
- [ ] `database/seed.sql`
- [ ] `install/` multi-étapes
- [ ] `install.lock`
- [ ] Export/import de profil de site
- [ ] Presets métier branchés dans l'installateur
- [ ] Choix des modules à l'installation
- [ ] Script `backup.sh` + `restore.sh`
- [ ] Checklist intégrée à l'admin (onboarding)
