# Architecture cible et décisions structurantes

**Objectif :** transformer une application e-commerce PHP puissante mais monolithique
en une **base installable, white-label et maintenable**, sans réécriture brutale.

---

## 1. Principe directeur : le « strangler pattern »

On ne remplace pas l'application d'un coup. On construit la nouvelle structure
**à côté** de l'ancienne, et on migre écran par écran.

```
Ancien code (fonctionne)  ──►  on l'enveloppe progressivement
Nouveau code (src/, templates/, modules)  ──►  on y déplace les fonctionnalités
```

Règle simple : **toute nouvelle fonctionnalité va dans la nouvelle structure**.
Le code ancien n'est modifié que pour être sécurisé ou branché sur les nouveaux services.

---

## 2. Faut-il passer le frontend à React ?

### Réponse courte

**Non, pas de réécriture complète en React maintenant.**
Oui à des **îlots interactifs** et, plus tard, éventuellement à un **admin React**
ou à un front « headless » si le modèle SaaS l'exige.

### Pourquoi

| Critère | Rester en PHP SSR | Îlots JS (Alpine/HTMX/React ciblé) | Réécriture React complète |
|---|---|---|---|
| SEO | Excellent | Excellent | Nécessite SSR/Next, plus complexe |
| Temps de migration | Nul | Faible | Très élevé (43 pages + checkout) |
| Risque de régression | Faible | Faible | Très élevé |
| Budget IA gratuit | Compatible | Compatible | Difficile (contexte énorme) |
| Maintenabilité | À structurer | Bonne | Bonne mais nouveau socle |
| Double maintenance | Non | Temporaire | Longue période |
| Valeur immédiate | Moyenne | Élevée sur panier/configurateur | Faible avant longtemps |

### Recommandation concrète

1. **Front public : rester en PHP rendu serveur**, mais avec :
   - un design system unique (tokens + composants PHP réutilisables),
   - la fin progressive de Bootstrap 4 / jQuery,
   - des composants interactifs isolés (panier, recherche live, configurateur,
     comparateur) en JS léger : **Alpine.js** ou **HTMX** plutôt que React,
   - React uniquement si un widget devient vraiment complexe (ex. configurateur 3D).

2. **Admin : conserver le PHP existant**, et construire un **nouveau module
   « Studio »** pour le super admin (thèmes, layouts, profils, rôles). Ce module peut
   être en React/Vite s'il est isolé, mais ce n'est pas obligatoire au début.

3. **Plus tard, option « headless »** : exposer une API JSON (`/api/v1`) et un front
   React/Next **seulement** si vous visez un produit SaaS multi-clients avec une UX
   très différenciée. Le back PHP resterait la source de vérité.

> **Décision ADR-001 :** pas de migration React globale avant la phase 5.
> Réévaluation après stabilisation sécurité + installateur + design system.

---

## 3. Architecture cible (monolithe modulaire)

```
/                         webroot (on garde la compatibilité)
├── public/               (optionnel plus tard : assets, index)
├── src/
│   ├── Core/             Config, Container, Router, View, Response
│   ├── Database/         Connection (PDO), QueryBuilder, Migration
│   ├── Auth/             Authenticator, Session, Password, Csrf, RateLimiter
│   ├── Rbac/             Role, Permission, Gate
│   ├── Site/             SiteConfig, Theme, Menu, Blocks
│   ├── Catalog/          Product, Category, Stock
│   ├── Sales/            Cart, Order, Payment
│   ├── Media/            ImagePipeline, Storage
│   ├── Mail/             Mailer, Templates
│   └── Audit/            ActivityLog
├── templates/
│   ├── layouts/          front, admin
│   ├── components/       card, button, alert, nav, form
│   └── pages/            accueil, produit, catégorie, panier…
├── admin/
│   ├── legacy/           ancien _admin_site (progressivement vidé)
│   └── modules/          studio, clients, roles, installer
├── database/
│   ├── migrations/       fichiers SQL versionnés
│   ├── seeds/            données de démo
│   └── schema.sql
├── config/
│   ├── app.php           configuration applicative
│   ├── site.php          branding par défaut
│   └── features.php      feature flags
├── storage/              logs, cache, sessions, backups (hors webroot)
├── scripts/              sitemap, images, backup, install
├── tests/                smoke tests, unitaires ciblés
└── docs/
```

### Migration progressive

- On **ne déplace pas** immédiatement les 43 pages.
- On crée `src/` et `templates/` et on migre d'abord :
  1. l'authentification et les sessions,
  2. la configuration du site,
  3. les composants de layout (header/footer/card),
  4. le panier/checkout,
  5. les pages produit/catégorie.
- Chaque page migrée reçoit un test de fumée (`curl` + vérification de contenu).

---

## 4. Rôles et permissions

### Trois types d'utilisateurs

| Type | Table actuelle | Accès |
|---|---|---|
| **Client** | `clients` | Compte, commandes, adresses, favoris, avis |
| **Admin** (responsable du site) | `editor` | Catalogue, commandes, clients, contenus, promotions, SEO de base |
| **Super admin** (vous) | `editor` (rôle dédié) | Tout + thèmes, layouts, modules, intégrations, rôles, sauvegardes, installateur |

### Modèle RBAC proposé

```sql
roles              (id, code, label)          -- super_admin, admin, editor, viewer
permissions        (id, code, label)          -- products.edit, orders.manage, theme.edit…
role_permissions   (role_id, permission_id)
admin_users        (id, email, password_hash, role_id, status, last_login_at)
user_roles         (user_id, role_id)         -- si plusieurs rôles par user
activity_log       (id, user_id, action, entity, entity_id, ip, created_at)
```

> On peut démarrer en réutilisant `editor` avec une colonne `role` puis migrer
> vers `admin_users` sans casser l'existant.

### Permissions de départ

```
catalog.view / catalog.edit
orders.view / orders.manage
customers.view / customers.manage
content.view / content.edit
promotions.manage
seo.manage
theme.edit
layout.edit
modules.manage
integrations.manage
users.manage
settings.manage
backup.run
installer.run
```

### Application

- Un middleware `requirePermission('theme.edit')` en tête de chaque route admin.
- Le menu latéral est **filtré** selon les permissions.
- Le super admin bypass tout, mais **toutes ses actions sont journalisées**.
- Les secrets (clés API, tokens) ne sont visibles que par `super_admin`.

### Sécurité d'authentification

- `password_hash(PASSWORD_DEFAULT)` + `password_verify`.
- Migration transparente : au login, si le hash est un MD5, on vérifie puis on
  remplace par un hash moderne.
- `session_regenerate_id(true)` après login.
- Cookie : `HttpOnly`, `SameSite=Lax`, `Secure` en prod.
- Throttle : 5 tentatives / 15 min / IP + compte.
- 2FA TOTP optionnelle pour le super admin.
- Journal des connexions et des actions sensibles.

---

## 5. Configuration et personnalisation visuelle

### Problème actuel

`site_configuration` est une table « fourre-tout » de ~80 colonnes, chargée en
variables globales. `site_theme` gère les couleurs. `configuration_du_style` est vide.
Il n'y a pas de notion de brouillon/publication ni de profil exportable.

### Cible

1. **Config typée et validée**
   - Un service `SiteConfig` avec des groupes : identité, contact, commerce,
     paiements, e-mails, SEO, intégrations, apparence.
   - Validation centralisée (types, longueurs, URLs, couleurs).
   - Cache de configuration (fichier ou APCu) invalidé à l'enregistrement.

2. **Studio visuel (super admin)**
   - **Thème** : couleurs clair/sombre, typographie, rayon, espacements (déjà amorcé).
   - **Layouts** : variantes de header, footer, grille produits, page d'accueil.
   - **Blocs** : bibliothèque de sections réutilisables (hero, catégories, trust,
     carrousel, avis, CTA), ordre et visibilité.
   - **Aperçu live** avant publication.
   - **Brouillon → Publier** avec historique des versions.
   - **Export/Import JSON** du profil visuel.

3. **Feature flags**
   - Activer/désactiver un module par client (configurateur, abonnements, blog,
     comparateur, avis, WhatsApp, etc.) sans déploiement.

4. **Profils de site**
   - `site-profile.json` : branding, thème, menus, pages, blocs, réglages,
     **sans secrets**.
   - Permet de créer un nouveau client en quelques minutes.

---

## 6. White-label et installation d'un nouveau client

### Stratégie recommandée maintenant : **une instance par client**

- Un dépôt / une image Docker par client.
- Une base de données par client.
- Un domaine par client.
- Avantages : isolation, sauvegardes simples, pas de risque de fuite inter-clients,
  pas de refonte multi-tenant.
- Inconvénient : mises à jour à déployer sur chaque instance → automatisable plus tard.

### Évolution possible : multi-tenant

À envisager **seulement** si vous vendez un abonnement SaaS standardisé.
Il faudrait alors :

- `tenant_id` sur toutes les tables métier,
- résolution du tenant par sous-domaine/domaine,
- stockage média par tenant,
- isolation stricte des requêtes,
- migrations et sauvegardes par tenant.

C'est un chantier lourd. **Ne pas le faire avant d'avoir validé le modèle commercial.**

### Installateur cible

Un assistant `install/` en plusieurs étapes :

1. **Prérequis** : PHP ≥ 8.1, extensions (`pdo_mysql`, `gd`, `mbstring`, `zip`, `curl`),
   dossiers `storage/` inscriptibles.
2. **Base de données** : hôte, utilisateur, mot de passe, nom, test de connexion.
3. **Schéma** : import `database/schema.sql` + migrations.
4. **Super admin** : e-mail + mot de passe fort.
5. **Profil de site** : vierge / démo / import JSON.
6. **Domaine et URL de base**.
7. **Verrouillage** : `storage/installed.lock`, suppression ou blocage de `install/`.
8. **Checklist post-installation** : cron, e-mails, sauvegardes, SEO, paiement.

### Configuration par environnement

- `.env` (non versionné) + `.env.example` (versionné).
- Plus aucun domaine en dur (`offipro.net`, `technoplus.tn`).
- `APP_ENV`, `APP_URL`, `DB_*`, `MAIL_*`, `PAYMENT_*`.
- Secrets sensibles hors base ou chiffrés.

---

## 7. Socle de données et performances

- Migrer les tables **MyISAM → InnoDB** (transactions, intégrité).
- Ajouter les index manquants : `produits(link, etat, categorie)`,
  `categories_blog(link, etat, idparent)`, `commandes(date, etat)`,
  `pages_introuvables(date)`.
- Remplacer les `ALTER TABLE` à l'exécution par des **migrations versionnées**.
- Purger/agréger `pages_introuvables` (371 k lignes) et `editor_state`.
- Pipeline médias : upload → conversion WebP/AVIF → tailles responsives → CDN.
- Sortir `media/` de Git ; utiliser un stockage externe ou Git LFS.
- Activer OPcache, compression, HTTP/2, cache navigateur versionné.

---

## 8. Sécurité cible (checklist)

- [ ] PDO + requêtes préparées pour tout nouveau code.
- [ ] CSRF sur tous les formulaires (admin + client).
- [ ] `password_hash` / `password_verify`.
- [ ] Sessions durcies + régénération + expiration.
- [ ] Rate limiting login/contact.
- [ ] En-têtes de sécurité (CSP, HSTS, X-Frame-Options, Referrer-Policy).
- [ ] `display_errors=0` en prod, logs applicatifs.
- [ ] Uploads validés (MIME, taille, extension, pas d'exécution).
- [ ] Secrets réservés au super admin, chiffrés.
- [ ] Journal d'audit.
- [ ] Sauvegardes chiffrées + test de restauration.
- [ ] Dépendances à jour, SRI sur les CDN.

---

## 9. Décisions (ADR)

| ID | Décision | Statut | Date |
|---|---|---|---|
| ADR-001 | Pas de réécriture React globale ; îlots JS et PHP SSR | Accepté | 2026-12-11 |
| ADR-002 | Une instance par client avant tout multi-tenant | Accepté | 2026-12-11 |
| ADR-003 | Monolithe modulaire avec migration progressive (strangler) | Accepté | 2026-12-11 |
| ADR-004 | RBAC super_admin / admin / client | Accepté | 2026-12-11 |
| ADR-005 | Profil de site JSON exportable/importable | Proposé | 2026-12-11 |
| ADR-006 | Migrations versionnées, fin des ALTER à l'exécution | Proposé | 2026-12-11 |
| ADR-007 | Pipeline médias WebP/AVIF + sortie de Git | Proposé | 2026-12-11 |
| ADR-008 | Modules optionnels par site (`site_modules`), gated par `module_actif`/`module_exiger`, activés par le super admin | Accepté | 2026-12-11 |
| ADR-009 | Catalogue de démonstration réduit à 3 produits/catégorie ; toute suppression passe par une archive réversible | Accepté | 2026-12-11 |
