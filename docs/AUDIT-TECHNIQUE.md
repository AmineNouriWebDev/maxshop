# Audit technique — MaxShop / Offipro

**Date :** 11 décembre 2026
**Périmètre :** code PHP du dépôt `maxshop`, base MariaDB `maxshop_db`, admin `_admin_site`.
**Méthode :** lecture du code, comptage statique, inspection du schéma SQL, tests HTTP sur `http://localhost:8083`.

---

## 1. Résumé exécutif

L'application est **fonctionnelle et riche** : catalogue, panier, commandes, promotions,
configurateur, blog, thèmes, blocs d'accueil, SEO, e-mails, paiements, stocks. La
configuration depuis l'admin est un vrai atout différenciant.

En revanche, le socle est **fragile** : sécurité insuffisante (mots de passe MD5,
pas de CSRF, requêtes SQL concaténées), architecture monolithique difficile à
maintenir, absence d'installateur et de rôles fins, performance média non maîtrisée.
Le projet est aujourd'hui **mono-client** dans les faits, même si l'administration
est très configurable.

**Conclusion :** il ne faut **pas** repartir de zéro ni réécrire le front en React
maintenant. Il faut **sécuriser, structurer, puis industrialiser** la configuration
et l'installation. C'est compatible avec un budget IA limité si le travail est
découpé en petites tâches vérifiables.

### Notes par domaine (sur 10)

| Domaine | Note | Commentaire |
|---|---:|---|
| Richesse fonctionnelle | 8 | Beaucoup de modules métier déjà présents |
| Configurabilité admin | 8 | Très large, mais sans garde-fous ni validation |
| Expérience front | 6 | Moderne par endroits, incohérente (Bootstrap + Tailwind) |
| SEO | 6 | URL propres, sitemap, mais perfs et métadonnées à consolider |
| Performance | 4 | 804 Mo de médias, assets lourds, cache faible |
| Architecture / maintenabilité | 4 | 116 routes, fichiers de 2 000 lignes, duplication |
| Sécurité | 2 | MD5, pas de CSRF, SQL concaténé, erreurs exposées |
| White-label / multi-client | 2 | Marques codées en dur, pas d'installateur |
| Tests / observabilité | 1 | Aucun test, aucun monitoring |

---

## 2. Chiffres clés relevés

| Indicateur | Valeur |
|---|---:|
| Lignes PHP (hors `node_modules`, `assets`, `dist`, libs CKFinder) | ~123 700 |
| Pages publiques PHP à la racine | 43 |
| Routes admin (`case` dans `_admin_site/index.php`) | 116 |
| Includes admin | 126 |
| Tables MySQL | 69 |
| Requêtes SQL avec `$_GET`/`$_POST` concaténés | 113 |
| Requêtes préparées (`prepare`) | 0 |
| Fichiers contenant `<style>` inline | 48 |
| Fichiers contenant `<script>` inline | 145 |
| Références de marque codées en dur (offipro/technoplus/maxsolving) | ~46 |
| Médias suivis par Git | 4 576 fichiers / 804 Mo |
| Taille du dépôt `.git` | 537 Mo |
| Images produits JPG / PNG / WebP | 3 058 / 841 / 131 |
| Lignes dans `pages_introuvables` | ~371 000 |
| Lignes dans `editor_state` | 2 059 |
| Thèmes en base (`site_theme`) | 16 (1 actif) |
| Tables MyISAM | `clients`, `site_configuration`, autres |

---

## 3. Architecture actuelle

```
Navigateur
   │
   ├── Pages publiques PHP (index.php, produit.php, categorie.php, cart.php, checkout.php…)
   │      └── includes/*.php  (header-tw, footer-tw, contenu-home-tw, detail_produit…)
   │
   └── Admin PHP (_admin_site/index.php)
          └── switch ($_GET['r']) → 116 routes
                 └── includes/*.php (formulaires + traitement POST + SQL dans le même fichier)
                        └── includes/fonctions/fction_*.php (accès BDD)
                               └── connec.php (mysqli, sanitize, variables globales)
                                      └── site_configuration (une seule ligne, ~80 colonnes)
```

Caractéristiques :

- **Rendu serveur** : chaque page assemble des includes et exécute des requêtes SQL.
- **Pas de couche métier** : le SQL, le HTML et le traitement des formulaires sont mélangés.
- **Configuration globale** : `site_configuration` est chargée dans `connec.php` puis
  exposée en variables globales via `$$key` (variables variables).
- **Thème** : `site_theme` + `dist/css/theme.php` + `dist/css/design-tokens.css`.
- **Assets** : Bootstrap 4, Tailwind 4 compilé, jQuery 3.5, FontAwesome, CKEditor,
  Select2, DataTables, Slick, plugins divers.

### Points forts à conserver

- Modèle de données e-commerce complet (produits, variations, couleurs, stocks,
  commandes, promotions, avis, fiches techniques, marques, catégories).
- Blocs d'accueil configurables et ordonnables (`bloc_accueil`).
- Gestion de thèmes avec presets (`site_theme`).
- URL propres et sitemap déjà en place.
- SEO partiellement structuré (`optimisation_seo`, métadonnées dynamiques).
- Intégrations déjà amorcées : Google/Facebook login, Cloudflare Turnstile,
  Telegram, n8n, paiement, e-mails.

---

## 4. Risques de sécurité (priorité absolue)

> Ces points doivent être traités **avant** toute nouvelle fonctionnalité visible.

### P0 — Critique

1. **Mots de passe non sécurisés**
   - Admin : `md5()` dans `_admin_site/login.php:36`.
   - Clients : `md5()` dans `inscription.php`, `reset-password.php`, `modifier_client.php`.
   - Stockage en clair : colonnes `clients.password` et `editor.mdp`
     (ex. un client a un mot de passe de 6 caractères en clair, `mpc` vide).
   - **Action :** `password_hash()` / `password_verify()`, migration progressive au login,
     suppression des colonnes en clair.

2. **Injections SQL massives**
   - 113 requêtes concatènent directement des superglobales.
   - `executeRequete()` fait `OR die(mysqli_error(...))` (`fction_db.php:12`),
     ce qui expose les erreurs SQL.
   - `mysqli_report(MYSQLI_REPORT_OFF)` et `sql_mode = ''` masquent les problèmes.
   - **Action :** couche PDO + requêtes préparées, ou à défaut `sanitize()` systématique
     et suppression des `die(mysqli_error())`.

3. **Absence de protection CSRF**
   - Aucun token sur les formulaires admin ni sur les formulaires client.
   - **Action :** helper `csrf_token()` / `csrf_check()` et middleware global.

4. **Sessions non durcies**
   - Aucun `session_set_cookie_params` (HttpOnly, SameSite, Secure).
   - `session_regenerate_id()` absent après login.
   - Identifiants de session stockés en base (`sess_id`, `ses_id`) sans rotation.
   - **Action :** cookie HttpOnly + SameSite=Lax + Secure en prod, régénération,
     expiration, stockage serveur.

5. **Erreurs exposées**
   - `payment_webhook.php` active `display_errors`.
   - `OR die(mysqli_error(...))` sur de nombreux chemins.
   - **Action :** `display_errors=0` en prod, logs applicatifs, pages d'erreur propres.

### P1 — Élevé

6. **Absence d'en-têtes de sécurité**
   - Pas de CSP, `X-Frame-Options`, `Referrer-Policy`, HSTS.
7. **Fichiers de debug/tests accessibles**
   - `test_db.php`, `_admin_site/test*.php`, `db_check.php`, `output.html`,
     `user_test.html`, `_admin_site/debug_post_log.txt`…
   - **Action :** suppression du webroot ou blocage `.htaccess`.
8. **Contrôle d'accès admin incomplet**
   - `_admin_site/includes/security_admin.php` est du code mort : il interroge une table
     `utilisateurs` inexistante et une variable `$_SESSION['admin_group']` jamais posée.
   - Le contrôle réel est dans `security.php` (table `editor`), sans permissions fines.
   - **Action :** un seul système d'auth, rôles + permissions, contrôle par route.
9. **Secrets stockés en base**
   - Clés API, tokens Telegram, secrets OAuth, clés de paiement dans `site_configuration`.
   - Accessibles à tout admin connecté.
   - **Action :** réservés au super admin, chiffrés ou déplacés en `.env`.
10. **Uploads / CKFinder**
    - Vérifier les types autorisés, la taille, l'exécution PHP dans `media/`,
      et restreindre CKFinder à l'admin authentifié.
11. **Absence de limitation de tentatives**
    - Login admin et contact sans rate limiting (Turnstile partiel côté login).
    - **Action :** throttle par IP + compte, verrouillage temporaire.

### P2 — Moyen

12. Pas de journal d'audit des actions admin.
13. Pas de politique de mot de passe ni de 2FA pour le super admin.
14. `robots.txt`, sauvegardes et exports exposés potentiellement.
15. Dépendances front chargées depuis des CDN sans SRI systématique.

---

## 5. Dette technique et maintenabilité

### Constats

- **Fichiers géants** : `includes/detail_produit.php` (2 014 lignes),
  `_admin_site/includes/modifier_produits.php` (1 187),
  `includes/header-tw.php` (1 161), `includes/contenu-home-tw.php` (1 114),
  `_admin_site/includes/setting.php` (937).
- **Duplication** : formulaires `ajouter_*` / `modifier_*` très similaires ;
  chaque page refait son HTML, son SQL et ses contrôles.
- **Routage central** : un `switch` de 116 cas dans `_admin_site/index.php`.
- **Pas d'autoload / Composer / namespaces**.
- **Pas de séparation** contrôleur / service / vue.
- **Pas de migrations** : `setting.php` fait des `ALTER TABLE` à l'exécution
  (`$columns_to_check`, lignes 24-33), ce qui crée une dérive du schéma.
- **Code mort** : `security_admin.php`, anciens fichiers Bootstrap, scripts de test.
- **Assets redondants** : Bootstrap 4 + Tailwind 4 + CSS custom + `main-style.css`
  + `style.css` + `shop-cards.css`, plusieurs polices chargées.
- **Cache** : `dist/css/theme.php?v=<?php echo time(); ?>` casse le cache à chaque requête.
- **Sitemap** : `generateSitemap(true)` est appelé à **chaque chargement de l'admin**
  (`_admin_site/index.php:9-12`), alors qu'il parcourt produits + catégories + pages.

### Conséquences

- Chaque évolution est risquée et lente.
- Impossible de tester automatiquement.
- Un modèle IA gratuit perd le fil sur des fichiers de 1 000+ lignes : il faut
  **extraire des unités petites** avant de demander des modifications.

---

## 6. Performance

| Problème | Impact | Action |
|---|---|---|
| 804 Mo de médias, 677 Mo de produits | Temps de build, sauvegardes, déploiement | Sortir du Git, CDN/object storage, WebP/AVIF |
| 3 058 JPG + 841 PNG non convertis | LCP élevé, poids mobile | Pipeline de conversion + tailles responsives |
| Seulement 8 `loading="lazy"` | Chargement inutile | Lazy loading systématique hors above-the-fold |
| Assets CSS/JS nombreux, CDN | Requêtes, blocage du rendu | Bundle, defer, self-host, suppression Bootstrap si possible |
| `theme.php?v=time()` | Aucun cache navigateur | Version issue de `site_theme.updated_at` |
| Sitemap régénéré dans l'admin | Ralentit chaque page admin | Tâche cron / commande CLI |
| `pages_introuvables` 371 k lignes | Table qui grossit sans limite | Purge planifiée, agrégation, index |
| MyISAM | Pas de transactions, verrous table | Migration InnoDB |
| Pas d'index explicites visibles | Requêtes lentes à volume | Index sur `link`, `etat`, `categorie`, `date` |
| Pas d'OPcache/cache objet | CPU inutile | Activer OPcache, cache de configuration |

---

## 7. SEO et expérience utilisateur

### Acquis

- URL propres (`/produit/...`, `/boutique/...`), redirections, sitemap.
- Métadonnées dynamiques, `optimisation_seo`, données structurées partielles.
- Fil d'Ariane, recherche, filtres, comparateur.

### À améliorer

- **Cohérence visuelle** : pages migrées en Tailwind, d'autres encore en Bootstrap 4.
- **Core Web Vitals** : images lourdes, JS bloquant, polices multiples.
- **Métadonnées** : canonical, OpenGraph/Twitter cards, `hreflang` si multilingue.
- **Accessibilité** : contrastes, focus, labels, navigation clavier à auditer.
- **404** : exploiter `pages_introuvables` pour créer des redirections utiles.
- **Mobile** : vérifier les parcours panier/checkout sur petits écrans.
- **Consentement cookies** : analytics/pixel chargés sans bandeau visible.

---

## 8. Administration et configuration

### Forces

- `site_configuration` couvre l'identité, le contact, les réseaux, le paiement,
  les e-mails, le SEO, les intégrations, les options du carrousel, etc.
- Gestion de thèmes (16), presets, blocs d'accueil, menus, popups, top bar.
- Modules métier complets (stocks, promotions, commandes, clients).

### Faiblesses

- **Pas de validation centralisée** : chaque formulaire valide à sa manière.
- **Pas de permissions** : tout admin peut tout modifier, y compris les secrets.
- **Pas de brouillon/publication** pour les modifications visuelles.
- **Pas de prévisualisation** avant application d'un thème.
- **Pas d'export/import de profil de site** pour dupliquer un client.
- **Pas d'onboarding** : installation manuelle, données de démo absentes.
- **Table `configuration_du_style` vide** : ancien système de style abandonné,
  à supprimer ou fusionner avec `site_theme`.
- **`$$key`** : pratique dangereuse (collision de variables, lisibilité).

---

## 9. Préparation « nouveau client / white-label »

Le code est aujourd'hui lié à des marques :

- `offipro.net`, `technoplus.tn`, `maxsolving.com` dans le code, les métadonnées,
  les URLs de paiement, les placeholders, les e-mails par défaut.
- `connec.php` détecte l'environnement par le host et force `offipro.net`.
- Aucun installateur, aucun seed, aucun profil de site.
- Un seul site par base : pas de notion de tenant.

**Conséquence :** ouvrir un nouveau client demande aujourd'hui une duplication
manuelle risquée. C'est le point qui rapporte le plus à industrialiser.

---

## 10. Plan de priorisation recommandé

### Avant tout (semaine 1-2) — « stop the bleeding »

1. Supprimer/protéger les fichiers de debug et de test.
2. Désactiver l'affichage des erreurs en production, logger proprement.
3. Remplacer MD5 par `password_hash`, migrer au login, supprimer le clair.
4. Ajouter CSRF sur les formulaires admin critiques.
5. Durcir les cookies de session.
6. Déplacer la génération du sitemap hors de l'admin.
7. Corriger `theme.php?v=time()`.

### Ensuite (mois 1) — « fondations »

8. Couche BDD préparée (PDO) progressive.
9. Rôles + permissions (super admin / admin / client).
10. Journal d'audit.
11. Nettoyage des fichiers morts et des marques codées en dur.

### Puis (mois 2-3) — « industrialisation »

12. Installateur + migrations + seed + profil de site.
13. Export/import de configuration (JSON, sans secrets).
14. Studio visuel super admin (thèmes, layouts, blocs, preview).
15. Design system front unifié.

### Enfin (mois 4+) — « scale »

16. Pipeline médias (WebP/AVIF, CDN).
17. Tests de fumée + CI.
18. Option multi-tenant si le modèle SaaS le justifie.

---

## 11. Ce qu'il ne faut PAS faire

- Réécrire tout le front en React d'un coup.
- Ajouter des fonctionnalités visibles avant la sécurité de base.
- Laisser des modèles IA modifier des fichiers de 1 000+ lignes sans extraction préalable.
- Stocker les médias et secrets dans Git.
- Introduire un framework lourd sans besoin réel.

---

## 12. Conclusion

Le produit a de la valeur et une base métier solide. Le meilleur investissement
n'est pas une réécriture, mais une **professionnalisation progressive** :

1. sécuriser,
2. poser des fondations (BDD, rôles, config),
3. industrialiser l'installation et le white-label,
4. moderniser le front par composants,
5. seulement ensuite envisager du React ciblé.

La suite est détaillée dans [`ARCHITECTURE-CIBLE.md`](./ARCHITECTURE-CIBLE.md) et
[`ROADMAP.md`](./ROADMAP.md).
