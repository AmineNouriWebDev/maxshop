# Feuille de route — MaxShop / Offipro

**Document vivant.** Il décrit ce qui est fait, ce qui est en cours et ce qui reste.
Chaque tâche terminée est cochée ici **et** ajoutée au journal en bas de page.

- Dernière mise à jour : **2026-12-11**
- Version applicative : `2.0.0`
- Référence audit : [`AUDIT-TECHNIQUE.md`](./AUDIT-TECHNIQUE.md)
- Référence architecture : [`ARCHITECTURE-CIBLE.md`](./ARCHITECTURE-CIBLE.md)
- Backlog accueil & config : [`BACKLOG-PAGE-ACCUEIL.md`](./BACKLOG-PAGE-ACCUEIL.md)

---

## Légende

| Statut | Signification |
|---|---|
| `TODO` | À faire |
| `WIP` | En cours |
| `DONE` | Terminé et vérifié |
| `BLOQUÉ` | En attente d'une décision ou d'un accès |
| `REPORTÉ` | Volontairement repoussé |

Priorités : **P0** critique, **P1** élevé, **P2** moyen, **P3** confort.

> Convention : `P<phase>-<numéro>` (ex. `P0-03`). Utiliser cet identifiant dans les
> commits et les demandes aux modèles IA.

---

## Vue d'ensemble

| Phase | Thème | Objectif | Durée indicative | Statut |
|---|---|---|---:|---|
| 0 | Sécuriser & stabiliser | Fermer les failles critiques | 1-2 semaines | `WIP` |
| 1 | Fondations techniques | Config, BDD, sessions, erreurs | 2-3 semaines | `TODO` |
| 2 | Rôles & permissions | super admin / admin / client | 1-2 semaines | `TODO` |
| 3 | White-label & installateur | Nouveau client en < 1 jour | 2-3 semaines | `TODO` |
| 4 | Design system & front | Cohérence, composants, perf | 3-4 semaines | `TODO` |
| 5 | Studio visuel super admin | Thèmes, layouts, blocs, preview | 3-4 semaines | `TODO` |
| 6 | Performance, SEO, observabilité | Vitesse, mesure, fiabilité | 2 semaines | `TODO` |
| 7 | Évolution SaaS (option) | Multi-tenant, API, front headless | À décider | `REPORTÉ` |

**Chemin critique :** Phase 0 → 1 → 2 → 3. Les phases 4 et 5 peuvent démarrer en
parallèle une fois la phase 2 terminée. Ne pas commencer la 7 avant d'avoir des
clients récurrents et un besoin réel.

---

## Phase 0 — Sécuriser & stabiliser (P0)

> Objectif : éliminer les risques immédiats sans changer l'expérience utilisateur.

| ID | Tâche | Priorité | Effort | Statut | Critère d'acceptation |
|---|---|---|---:|---|---|
| P0-01 | Retirer/protéger les fichiers de debug et test du webroot | P0 | 0,5 j | `TODO` | `test*.php`, `db_check.php`, `debug_*.txt`, `output.html`, `user_test.html` inaccessibles (403/404) |
| P0-02 | Désactiver l'affichage des erreurs en prod | P0 | 0,5 j | `TODO` | `display_errors=0`, logs dans `storage/logs`, aucune stack trace publique |
| P0-03 | Remplacer MD5 par `password_hash` (admin + clients) | P0 | 1-2 j | `TODO` | Nouveaux mots de passe hashés, migration au login, tests manuels OK |
| P0-04 | Supprimer le stockage en clair des mots de passe | P0 | 1 j | `TODO` | Colonnes `clients.password` et `editor.mdp` vidées puis supprimées après migration |
| P0-05 | Ajouter CSRF sur les formulaires admin critiques | P0 | 1-2 j | `TODO` | Token vérifié sur login, settings, produits, commandes ; message d'erreur clair |
| P0-06 | Durcir les sessions | P0 | 1 j | `TODO` | Cookie HttpOnly/SameSite/Secure, `session_regenerate_id` après login, expiration |
| P0-07 | Supprimer les `die(mysqli_error())` | P0 | 1 j | `TODO` | Erreurs loguées, réponse générique, aucun schéma SQL exposé |
| P0-08 | Déplacer la génération du sitemap hors de l'admin | P1 | 0,5 j | `TODO` | Plus d'appel dans `_admin_site/index.php`, tâche cron/CLI documentée |
| P0-09 | Corriger `theme.php?v=time()` | P1 | 0,5 j | `TODO` | Version basée sur `site_theme.updated_at`, cache navigateur actif |
| P0-10 | Protéger les uploads et CKFinder | P1 | 1-2 j | `TODO` | Types autorisés, taille limitée, exécution PHP bloquée dans `media/` |
| P0-11 | Rate limiting login + contact | P1 | 1 j | `TODO` | 5 tentatives/15 min, message générique, log des échecs |
| P0-12 | Purger `pages_introuvables` et `editor_state` | P2 | 0,5 j | `TODO` | Purge planifiée, volume maîtrisé, index présents |
| P0-13 | Ajouter les en-têtes de sécurité | P1 | 0,5 j | `TODO` | CSP raisonnable, HSTS, X-Frame-Options, Referrer-Policy |
| P0-14 | Retirer les marques codées en dur | P1 | 1-2 j | `TODO` | Plus de `offipro`/`technoplus`/`maxsolving` dans les vues publiques |
| P0-15 | Réduire le catalogue et nettoyer les médias orphelins (mode démo) | P1 | 0,5 j | `DONE` | 3 produits/catégorie conservés (+ commandés/similaires), orphelins archivés puis supprimés |

**Definition of Done phase 0 :** un scan manuel des pages publiques et admin ne
révèle ni erreur PHP, ni secret, ni fichier de debug ; un pentest léger de base
(CSRF, XSS, SQLi évidente) est négatif.

---

## Phase 1 — Fondations techniques (P1)

> Objectif : un socle propre pour que les prochaines fonctionnalités soient simples.

| ID | Tâche | Priorité | Effort | Statut | Critère d'acceptation |
|---|---|---|---:|---|---|
| P1-01 | Créer `.env.example` + chargement `.env` | P0 | 0,5 j | `TODO` | Aucun secret dans le code, `APP_URL`/`DB_*` documentés |
| P1-02 | Créer `src/` + autoload simple (sans Composer obligatoire) | P1 | 1 j | `TODO` | `src/Core/Config.php` chargé, aucune régression |
| P1-03 | Service `Database` PDO + helpers préparés | P0 | 2-3 j | `TODO` | Connexion PDO, `selectOne/selectAll/execute`, tests de fumée |
| P1-04 | Service `SiteConfig` typé et validé | P1 | 2 j | `TODO` | Lecture/écriture groupée, validation, cache invalidé |
| P1-05 | Migrations versionnées (`database/migrations`) | P1 | 2 j | `TODO` | Table `schema_migrations`, scripts idempotents |
| P1-06 | Supprimer les `ALTER TABLE` runtime | P1 | 0,5 j | `TODO` | `setting.php` n'altère plus le schéma |
| P1-07 | Passer les tables clés en InnoDB + index | P1 | 1-2 j | `TODO` | `clients`, `site_configuration`, `produits`, `categories_blog` migrés |
| P1-08 | Service de log applicatif | P1 | 1 j | `TODO` | Logs par niveau dans `storage/logs`, rotation simple |
| P1-09 | Helper CSRF/session centralisé | P1 | 0,5 j | `TODO` | Une seule API utilisée partout |
| P1-10 | Script `scripts/context.sh` pour les modèles IA | P2 | 0,5 j | `DONE` | Génère arbre + schéma + fichiers ciblés |
| P1-11 | Dédoublonner la configuration générale (téléphone, e-mail, adresse) | P1 | 1 j | `DONE` | `includes/site-info.php` (source unique), champs Paramètres regroupés, aperçu, migration `000003` |

**Definition of Done phase 1 :** nouvelle page de test qui utilise `Database`,
`SiteConfig`, `Csrf` et `Logger` sans inclure l'ancien `connec.php`.

---

## Phase 2 — Rôles & permissions (P2)

> Objectif : trois profils réels, avec des garde-fous. Base du super admin.

| ID | Tâche | Priorité | Effort | Statut | Critère d'acceptation |
|---|---|---|---:|---|---|
| P2-01 | Modèle RBAC (`roles`, `permissions`, `role_permissions`) | P0 | 1-2 j | `TODO` | Seed des 4 rôles et des permissions de départ |
| P2-02 | Migration des comptes `editor` vers `admin_users` | P0 | 2 j | `TODO` | Login inchangé pour l'utilisateur, `role_id` renseigné |
| P2-03 | Middleware `requirePermission()` | P0 | 1 j | `TODO` | Routes admin protégées, test avec un rôle limité |
| P2-04 | Filtrer le menu admin selon les permissions | P1 | 1 j | `TODO` | Un admin ne voit pas thèmes/rôles/secrets |
| P2-05 | Espace super admin (layout dédié) | P1 | 2 j | `TODO` | Accès réservé, menu distinct, badge visuel |
| P2-06 | Journal d'audit (`activity_log`) | P1 | 1-2 j | `TODO` | Login, settings, suppression, thème, rôles journalisés |
| P2-07 | Gestion des admins (CRUD + rôles) | P1 | 2 j | `TODO` | Créer/désactiver un admin, changer son rôle |
| P2-08 | 2FA TOTP super admin (option) | P2 | 2 j | `TODO` | Activation, codes de secours, désactivation |
| P2-09 | Séparer les secrets (super admin uniquement) | P0 | 1 j | `TODO` | Clés API masquées pour les admins |

**Definition of Done phase 2 :** un admin standard ne peut ni changer le thème,
ni voir les clés API, ni gérer les rôles ; toutes ses actions sensibles sont loguées.

---

## Phase 3 — White-label & installateur (P3)

> Objectif : ouvrir un nouveau client en moins d'une journée, sans duplication manuelle.

| ID | Tâche | Priorité | Effort | Statut | Critère d'acceptation |
|---|---|---|---:|---|---|
| P3-01 | `database/schema.sql` complet et à jour | P0 | 1-2 j | `TODO` | Import sur base vide sans erreur |
| P3-02 | `database/seed.sql` (données minimales + démo) | P0 | 1-2 j | `TODO` | Site vierge fonctionnel / site démo cohérent |
| P3-03 | Assistant `install/` multi-étapes | P0 | 3-4 j | `TODO` | Prérequis, DB, schéma, super admin, profil, verrouillage |
| P3-04 | Fichier de verrouillage `install.lock` | P0 | 0,5 j | `TODO` | Installateur inaccessible après installation |
| P3-05 | Profil de site JSON (export/import) | P1 | 2-3 j | `TODO` | Branding + thème + menus + blocs exportés sans secrets |
| P3-06 | Presets métier (e-commerce, catalogue, services) | P1 | 2 j | `WIP` | Fichier `config/presets.php` créé (7 presets) ; reste menus/pages/blocs |
| P3-07 | Onboarding admin (checklist) | P2 | 1 j | `TODO` | Logo, contact, paiement, SEO, premier produit |
| P3-08 | Sauvegarde/restauration documentée | P1 | 1 j | `TODO` | Script `backup.sh` + test de restauration |
| P3-09 | Procédure `INSTALLATION-CLIENT.md` | P1 | 0,5 j | `TODO` | Checklist complète et testée |
| P3-10 | Retirer les domaines codés en dur | P0 | 1 j | `TODO` | Tout passe par `APP_URL`/config |
| P3-11 | Modules optionnels par site (`site_modules`) + écran admin | P0 | 1-2 j | `DONE` | Configurateurs/diagnostic désactivés par défaut, 404 propre, gestion depuis l'admin |
| P3-12 | Presets métier par type de commerce (`config/presets.php`) | P1 | 0,5 j | `WIP` | 7 presets prêts ; reste à les brancher dans l'installateur |
| P3-13 | Super admin choisit les modules à l'installation | P0 | 1 j | `TODO` | L'installateur applique les modules du preset choisi |

**Definition of Done phase 3 :** depuis un dépôt vierge et une base vide, une
personne suit la doc et obtient un site fonctionnel avec super admin en < 1 jour.

---

## Phase 4 — Design system & front (P4)

> Objectif : cohérence visuelle, composants réutilisables, performance.

| ID | Tâche | Priorité | Effort | Statut | Critère d'acceptation |
|---|---|---|---:|---|---|
| P4-01 | Inventaire des pages et de leur stack (Bootstrap/Tailwind) | P1 | 0,5 j | `TODO` | Tableau page → stack → priorité de migration |
| P4-02 | Composants PHP : `button`, `card`, `alert`, `nav`, `form` | P1 | 2 j | `TODO` | Utilisés sur 2 pages pilotes |
| P4-03 | Layout front unique (header/footer) | P1 | 2 j | `TODO` | Pages pilotes sans duplication |
| P4-04 | Migrer accueil + produit + catégorie | P1 | 3-4 j | `TODO` | Rendu identique ou meilleur, tests visuels |
| P4-05 | Migrer panier + checkout | P1 | 3-4 j | `TODO` | Parcours d'achat validé de bout en bout |
| P4-06 | Supprimer Bootstrap 4 des pages migrées | P2 | 2 j | `TODO` | Plus de dépendance Bootstrap sur ces pages |
| P4-07 | Îlots interactifs légers (Alpine/HTMX) | P2 | 2-3 j | `TODO` | Recherche live, panier, comparateur sans jQuery lourd |
| P4-08 | Pipeline images (WebP/AVIF + tailles) | P1 | 2-3 j | `TODO` | Images servies optimisées, lazy loading systématique |
| P4-09 | Accessibilité (contrastes, focus, labels) | P2 | 2 j | `TODO` | Audit automatisé + corrections critiques |
| P4-10 | Audit Core Web Vitals | P2 | 1 j | `TODO` | LCP/CLS/INP documentés et améliorés |
| P4-11 | Backlog page d'accueil : documenter blocs, footer, config | P2 | 0,5 j | `DONE` | `docs/BACKLOG-PAGE-ACCUEIL.md` créé et lié à la roadmap |
| P4-12 | Retirer « Contactez-nous » du navbar (déjà présent dans le footer) | P2 | 0,5 j | `DONE` | Navbar desktop + drawer sans lien contact, footer conservé |
| P4-13 | Adresse physique dans le footer + Google Maps sur la page contact | P1 | 1 j | `DONE` | Footer/contact branchés sur `site-info.php`, carte responsive, itinéraire, adresse factice masquée |
| P4-14 | Bloc « Témoignages clients » (admin CRUD + front) | P1 | 2 j | `DONE` | Table `temoignages`, consentement, bloc type 11, CRUD admin, module |
| P4-15 | Bloc « Messages WhatsApp de satisfaction » | P2 | 1-2 j | `DONE` | Type 12, capture + lightbox, seed inactif, module `temoignages` |

**Definition of Done phase 4 :** le parcours accueil → catégorie → produit → panier
→ checkout est cohérent, responsive, accessible et sans Bootstrap sur les pages migrées.

---

## Phase 5 — Studio visuel super admin (P5)

> Objectif : vous permettre de modifier l'apparence et la structure sans coder.

| ID | Tâche | Priorité | Effort | Statut | Critère d'acceptation |
|---|---|---|---:|---|---|
| P5-01 | Fusionner `site_theme` + `configuration_du_style` | P1 | 1-2 j | `TODO` | Un seul modèle de thème documenté |
| P5-02 | Éditeur de thème avec aperçu live | P1 | 3 j | `TODO` | Couleurs/typo/radius appliqués en preview |
| P5-03 | Brouillon / publication + historique | P1 | 2-3 j | `TODO` | Publier, revenir à une version antérieure |
| P5-04 | Gestion des layouts (header/footer/grille) | P2 | 3 j | `TODO` | Choix de variantes sans code |
| P5-05 | Bibliothèque de blocs réutilisables | P2 | 3-4 j | `TODO` | Ajouter/ordonner/masquer des blocs |
| P5-06 | Gestion de menus avancée | P2 | 2 j | `TODO` | Multi-emplacements, méga-menu, visibilité |
| P5-07 | Feature flags par site | P2 | 1-2 j | `TODO` | Activer/désactiver un module sans déploiement |
| P5-08 | Import/export de profil visuel | P2 | 1-2 j | `TODO` | JSON validé, réutilisable entre clients |
| P5-09 | Mode maintenance & page personnalisée | P2 | 1 j | `TODO` | Activation depuis le studio |
| P5-10 | Options avancées des blocs d'accueil (variante, fond, espacement, tri, visibilité mobile, aperçu) | P1 | 2 j | `DONE` (v1) | Colonne JSON `options`, helpers `bloc_option*()`, champs admin, CSS `hp-opt-*`, appliqué aux types 99/9/8/1/4/6/10/11/12 |
| P5-11 | Duplication / réorganisation des blocs avec aperçu | P2 | 1-2 j | `TODO` | Dupliquer un bloc, glisser-déposer, prévisualiser |
| P5-12 | Nouveaux blocs d'accueil « tendance » (FAQ, onglets produits, bento, chiffres clés, marques, compte à rebours) | P1 | 2-3 j | `DONE` (v1) | Types 13–18 en base, options JSON dédiées, champs admin conditionnels, rendu front + CSS/JS testé |

**Definition of Done phase 5 :** vous créez un nouveau look complet (couleurs,
typo, header, sections d'accueil) et le publiez sans toucher au code.

---

## Phase 6 — Performance, SEO, observabilité (P6)

| ID | Tâche | Priorité | Effort | Statut | Critère d'acceptation |
|---|---|---|---:|---|---|
| P6-01 | Sortir `media/` de Git + stockage externe/CDN | P1 | 2-3 j | `TODO` | Dépôt < 100 Mo, médias servis par CDN |
| P6-02 | Cache navigateur versionné + compression | P1 | 1 j | `TODO` | Assets `?v=hash`, gzip/brotli |
| P6-03 | OPcache + cache config | P1 | 0,5 j | `TODO` | Activé en prod, mesuré |
| P6-04 | Sitemap/robots automatisés | P1 | 0,5 j | `TODO` | Cron quotidien, pas d'impact admin |
| P6-05 | Canonical, OpenGraph, Twitter cards | P2 | 1-2 j | `TODO` | Toutes les pages publiques |
| P6-06 | Surveillance uptime + erreurs | P1 | 1 j | `TODO` | Alerte e-mail/Telegram |
| P6-07 | Sauvegardes automatiques testées | P1 | 1 j | `TODO` | Restauration vérifiée mensuellement |
| P6-08 | Tableau de bord KPI admin | P2 | 2 j | `TODO` | CA, commandes, stock, conversion |
| P6-09 | Consentement cookies / RGPD | P1 | 1 j | `TODO` | Analytics conditionné au consentement |

---

## Phase 7 — Évolution SaaS (option, P7) — `REPORTÉ`

> À ne lancer que si le modèle commercial le justifie.

| ID | Tâche | Statut |
|---|---|---|
| P7-01 | API JSON `/api/v1` (produits, catégories, panier, commandes) | `REPORTÉ` |
| P7-02 | Front headless React/Next (option) | `REPORTÉ` |
| P7-03 | Multi-tenant (`tenant_id`, résolution par domaine) | `REPORTÉ` |
| P7-04 | Facturation/abonnements SaaS | `REPORTÉ` |
| P7-05 | Marketplace de thèmes/profils | `REPORTÉ` |

---

## Quick wins (à faire cette semaine)

- [ ] Supprimer/protéger les fichiers de test et debug (`P0-01`)
- [ ] `display_errors=0` + logs (`P0-02`)
- [ ] Remplacer MD5 par `password_hash` (`P0-03`, `P0-04`)
- [ ] CSRF sur login/settings/produits (`P0-05`)
- [ ] Cookies de session durcis (`P0-06`)
- [ ] Sitemap hors admin (`P0-08`)
- [ ] `theme.php` cache versionné (`P0-09`)
- [ ] Purger `pages_introuvables` (`P0-12`)
- [ ] `.env.example` + doc d'installation (`P1-01`, `P3-09`)
- [x] Dédoublonner téléphone / e-mail / adresse (`P1-11`)
- [x] Vraie adresse dans le footer + carte Google Maps sur contact (`P4-13`)
- [x] Bloc témoignages clients (`P4-14`)

---

## Journal des réalisations

> Ajouter une ligne à chaque tâche terminée. Format : date, ID, description,
> fichiers touchés, commit, vérification.

| Date | ID | Réalisation | Fichiers | Commit | Vérifié par |
|---|---|---|---|---|---|
| 2026-12-11 | — | Audit technique complet et feuille de route créés | `docs/*` | — | Revue manuelle |
| 2026-12-11 | P1-10 | Script de contexte pour IA (détection PHP via Docker) | `scripts/context.sh` | — | Exécution réelle |
| 2026-12-11 | P0-15 | Outil d'audit médias (référencés/orphelins, archive tar + manifeste) | `scripts/media-audit.php`, `scripts/lib/media-refs.php` | — | 3 passages, 0 orphelin restant |
| 2026-12-11 | P0-15 | Slim catalogue : 790 → 240 produits (3/catégorie), 550 retirés, archive SQL + images | `scripts/catalog-slim.php` | — | Pages `/`, `/boutique/`, produit en 200 |
| 2026-12-11 | P0-15 | Nettoyage médias : 648 fichiers orphelins archivés (252,6 Mo), médias 794 → 411 Mo | `storage/media-archive/*` | — | Audit final : 0 orphelin |
| 2026-12-11 | P3-11 | Modules optionnels par site (`site_modules`, `module_actif`/`module_exiger`), écran admin, 404 propre | `includes/modules.php`, `_admin_site/includes/modules.php`, `_admin_site/includes/left.php`, `database/migrations/*`, `configurateur-camera.php`, `applications.php`, `includes/header-tw.php`, `generate_sitemap.php` | — | 200/404 selon état, 12 modules rendus |
| 2026-12-11 | P3-12 | 7 presets métier (high-tech, mode, maison, beauté, alimentation, services, générique) | `config/presets.php`, `docs/MODULES-ET-PRESETS.md` | — | `php -l` OK |
| 2026-12-11 | P4-11 | Backlog détaillé page d'accueil, blocs, footer et config générale | `docs/BACKLOG-PAGE-ACCUEIL.md`, `docs/README.md`, `docs/ROADMAP.md` | — | Revue manuelle |
| 2026-12-11 | P4-12 | Lien « Contactez-nous » retiré du navbar (déjà présent dans le footer) | Données `site_menu` id 7 (`affichage_menu=0`, `affichage_footer=1`) | — | Accueil : 0 lien navbar, footer OK, page 200 |
| 2026-12-11 | P1-11 | Source unique des coordonnées (`site_phone`, `site_email`, `site_address`, `site_whatsapp`, `site_map_*`), JSON-LD local, champs Paramètres regroupés + aperçu | `includes/site-info.php`, `include.php`, `_admin_site/includes/include.php`, `includes/footer-tw.php`, `includes/contact.php`, `includes/header-tw.php`, `includes/top-bar.php`, `includes/categ-contact-accueil.php`, `_admin_site/includes/setting.php`, migrations `000003` | — | `php -l` OK, `/` et `/contact/` 200, aucune erreur |
| 2026-12-11 | P4-13 | Footer + page contact reliés à la carte Google Maps, lien itinéraire, adresse factice masquée | `includes/site-info.php`, `includes/footer-tw.php`, `includes/contact.php` | — | Carte + itinéraire présents, JSON-LD `Store` valide |
| 2026-12-11 | P5-10 | Options d'affichage des blocs en JSON : fond, image, espacement, titre, colonnes, limite, disposition, visibilité | Migration `000002`, `fction_bloc_accueil.php`, `bloc_options_fields.php`, `ajouter_bloc_accueil.php`, `modifier_bloc_accueil.php`, `contenu-home-tw.php` | — | Enregistrement JSON testé, rendu inchangé par défaut |
| 2026-12-11 | P4-14 | Module témoignages clients : table, CRUD admin, bloc type 11, module activable | Migration `000004`, `fction_temoignages.php`, `temoignages.php`, `ajouter_temoignage.php`, `modifier_temoignage.php`, `contenu-home-tw.php`, `includes/modules.php`, `left.php`, `index.php` | — | Admin 200, rendu temporaire testé, seed inactif |
| 2026-12-11 | P4-15 | Avis WhatsApp : type 12, capture + lightbox, seed de démo inactif, migration module `000005` | Migration `000004`/`000005`, `contenu-home-tw.php`, admin témoignages | — | Rendu temporaire testé puis remis inactif |
| 2026-12-11 | P4-13 | Footer legacy (`includes/footer.php`) branché sur `site_phone()`/`site_email()` | `includes/footer.php` | — | `php -l` OK |
| 2026-12-11 | P5-10 | Options pilotes appliquées aux blocs 45 (`bg=soft`, `padding=lg`) et 46 (`bg=alt`) ; classes `hp-opt-*` vérifiées sur le front | `bloc_accueil.options` (données) | — | Rendu temporaire : `hp-opt-bg-soft`, `hp-opt-bg-alt`, `hp-opt-pad-lg` présents, 0 erreur |
| 2026-12-11 | P5-12 | Nouveaux blocs d'accueil : 13 FAQ accordéon, 14 Produits en onglets, 15 Bento, 16 Chiffres clés animés, 17 Marques, 18 Compte à rebours. Options JSON dédiées, champs admin conditionnels, carte produit réutilisable | Migration `000006`, `fction_bloc_accueil.php`, `bloc_options_fields.php`, `contenu-home-tw.php`, `includes/home-product-card.php`, `docs/BACKLOG-PAGE-ACCUEIL.md` | — | `php -l` OK, blocs 47–52 rendus en 200, 0 erreur, puis remis inactifs ; JSON-LD `FAQPage` présent |
| 2026-12-16 | Admin | Pages introuvables et écrans admin réparés : la page 404 statique (sans design, bouton accueil) est remplacée par une vraie page not-found designée (recherche intégrée, boutons accueil/boutique) désormais **versionnée** — elle était ignorée par Git, absente du staging, ce qui bouclait avec `contenu.php` à l'infini ; `ErrorDocument 404` ajouté au `.htaccess` ; tables manquantes `points_forts` et `recherches` créées (migration `000014` — leurs pages mouraient sur une erreur SQL en plein rendu) ; écrans Points forts / Recherches / Pages introuvables modernisés et **paginés** (les introuvables sont regroupées par URL avec occurrences, recherche, suppression par URL et purge globale) | `error404.html`, `.htaccess`, `.gitignore`, `_admin_site/includes/points_forts.php`, `_admin_site/includes/recherches.php`, `_admin_site/includes/pages_introuvables.php`, migration `000014` | — | Navigateur réel : URL fausse → nouvelle 404 designée instantanée ; les 3 pages admin chargent (états vides pour les tables recréées, 25 lignes paginées pour les introuvables locales) ; déploiement staging vérifié par curl authentifié (404 designée, login admin, pages 200) |
| 2026-12-14 | Admin | Certificat HTTPS du staging émis et vérifié : l'enregistrement DNS A `maxshop` ajouté dans la zone OVH après le premier déploiement (les tentatives ACME du 12/12 avaient échoué en NXDOMAIN puis atteint la limite de tentatives) — réinscription du routeur par recréation du conteneur applicatif, certificat Let's Encrypt obtenu (valide jusqu'au 14/03/2027, renouvellement automatique Traefik), endpoint Traefik rafraîchi après un 504 transitoire (ancienne IP de conteneur) ; accès public réel vérifié : 401 sans identifiants, 200 avec staging (accueil et page de login admin), en-tête `X-Robots-Tag` présent, `robots.txt` en `Disallow: /` | (aucun changement de code — exploitation serveur) | — | `openssl s_client` : issuer Let's Encrypt, CN=maxshop.maxsolving.com ; curl réel : sans auth 401 (TLS vérifié OK), avec staging 200 en ~0,5 s, HTTP 308 vers HTTPS |
| 2026-12-11 | Admin | Déploiement staging sur le VPS OVH (Traefik + Docker, conteneurs `maxshop-app`/`maxshop-db` isolés sur `traefik-network`, base importée depuis le développement local) : accès protégé par authentification HTTP basique staging (middleware Traefik), `X-Robots-Tag: noindex, nofollow, noarchive` + `robots.txt` en `Disallow: /`, redirection HTTP→HTTPS, correction de la boucle de redirection forcée derrière proxy TLS (`X-Forwarded-Proto` dans `.htaccess`), `env.php` de production généré sur le serveur (hors Git), `chemin_absolu` adapté au sous-domaine, fichier `configurationVPS*.txt` explicitement ignoré par Git | `.htaccess`, `robots.txt`, `.gitignore` (+ configuration serveur hors dépôt : `/opt/docker/sites/maxshop/docker-compose.yml`, `/opt/sites/maxshop/env.php`) | — | Vérifié par curl via résolution forcée (DNS en attente) : HTTP 308, HTTPS sans identifiants 401, avec staging → accueil 200 (titre MaxShop) avec en-tête `X-Robots-Tag`, `robots.txt` en `Disallow: /`, page de login admin 200 derrière l'auth ; certificat par défaut Traefik en attendant l'enregistrement DNS A `maxshop` (Let's Encrypt automatique ensuite) |
| 2026-12-11 | Admin | Lisibilité des titres blancs du bloc Bannière au survol (styles fondu bas et zoom latéral) : dégradé du fondu densifié en bas de carte avec ombres portées sur titre et texte ; le zoom latéral reçoit un panneau dégradé localisé derrière le texte (fondu vers la droite) au lieu d'un texte posé directement sur l'image | `includes/contenu-home-tw.php` | — | Captures headless Chrome 1366 px avec souris simulée : titre et texte lisibles sur le fondu bas et sur le zoom (zone claire incluse), panneau à opacité 1 ; bloc 19 restauré (options NULL) |
| 2026-12-11 | Admin | Bloc Bannière : choix du style d'affichage du titre et du bouton au survol (mode « sur l'image au survol »), réglable dans le formulaire du bloc — Ruban (existant), Fondu bas (panneau qui monte), Centré (voile central), Zoom latéral (image qui zoome, texte qui glisse) et Carte vitrée (carte translucide bas-gauche) ; les nouveaux styles incluent aussi le texte descriptif si activé et zoomment légèrement l'image | `_admin_site/includes/fonctions/fction_bloc_accueil.php`, `_admin_site/includes/bloc_options_fields.php`, `includes/contenu-home-tw.php` | — | Réglage « centré » enregistré depuis l'écran Modifier le bloc puis vérifié en headless Chrome 1366 px avec souris simulée : les 5 styles passent à opacité 1 au survol (ruban inclus, en régression) ; bloc 19 restauré à ses options d'origine (NULL) |
| 2026-12-11 | Admin | Correctif bloc Bannière « Produits » (id 12) invisible après enregistrement : ses options contenaient les deux masquages cochés (mobile + desktop) malgré un état actif — valeurs réparées en base (`mobile_hidden`/`desktop_hidden` à 0, ratio 4/3 et espacement serré conservés) et garde-fou ajouté au formulaire des blocs (avertissement affiché + confirmation avant d'enregistrer avec les deux masquages) | `_admin_site/includes/bloc_options_fields.php` (+ données `bloc_accueil` id 12) | — | Vérifié : bloc de nouveau visible sur la page d'accueil (12 cartes, ratio 4/3 appliqué), formulaire rouvert avec les deux cases décochées et l'avertissement présent ; aucun autre bloc dans ce cas |
| 2026-12-12 | Admin | Hub super admin « SEO, Suivi & PWA » (route `seoHub`, permission `systeme.seo`, lien depuis Optimisation SEO et le menu latéral) : identifiants GA4 et GTM dédiés (validation des formats, snippets générés automatiquement, GA4 prioritaire sur l'ancien champ analytics), vérifications Google Search Console et Bing, pixel Meta, **mode consentement** optionnel (balises en attente + bandeau Tout accepter/Refuser, pixel chargé seulement après acceptation), image de partage OG par défaut (upload ou URL) et cartes Twitter, **portes d'activation Schema.org par type** (général, WebSite, Organization enrichie sameAs, Store, Product, BreadcrumbList émis sur produit/catégorie, FAQ), PWA complète et réglable (activation, nom/court, description, couleurs, affichage, orientation, icônes 192/512/maskable recadrées auto) avec manifeste dynamique branché sur ces réglages, nouveau service worker (réseau d'abord pour les pages, cache assets, admin exclu du cache) et invitation à l'installation ; migration `000013` appliquée | `_admin_site/includes/seo_hub.php`, `_admin_site/index.php`, `_admin_site/includes/left.php`, `_admin_site/includes/optimisation_seo.php`, `includes/meta.php`, `includes/header-tw.php`, `includes/footer-tw.php`, `includes/contenu-home-tw.php`, `includes/script-footer.php`, `manifest.webmanifest.php`, `sw.js`, migration `000013` | — | Tests réels : sauvegarde depuis le hub (GA4/GTM/Bing/Pixel/consentement/PWA + upload icône 192) visible en base et dans le head du site (gtag, consentement par défaut denied, msvalidate, manifeste au nom « MaxShop Test » avec l'icône uploadée, sw.js en 200) ; bandeau de consentement du clic jusqu'au chargement du pixel Meta (fbq défini après acceptation seulement, bug de balise parasite corrigé au passage) ; porte Organization vérifiée OFF=0/ON=1 ; valeurs de test restaurées (identifiants vidés, icône supprimée) |
| 2026-12-11 | Admin | Compteur de la cloche passé en mode « non lus » : les ids de demandes/commandes/messages affichés sont mémorisés au clic (localStorage), le compteur s'efface et ne revient qu'à l'arrivée d'un nouvel élément ; bloc Bannière (type 6) amélioré des deux côtés — backend : nouvelles options (espacement desktop serré/normal/large, ratio 16/9-4/3-1/1-auto, colonnes desktop explicites, position des textes overlay/overlay_always/désormais texte sous l'image, affichage du texte descriptif et du bouton) ; frontend : grille resserrée sur desktop (défaut serré), hauteurs uniformes par ratio, modes de texte overlay au survol / toujours visible sur dégradé / sous l'image, ordre des bannières aligné sur l'ordre du bloc (ordre ASC, id ASC) | `_admin_site/api/badges.php`, `_admin_site/includes/scripts_footer.php`, `_admin_site/includes/fonctions/fction_bloc_accueil.php`, `_admin_site/includes/bloc_options_fields.php`, `includes/contenu-home-tw.php` | — | Tests navigateur réels + headless Chrome 1366 px : cloche 2 → clic → effacée, persistante après rechargement, nouvelle demande → badge 1 → clic → effacée ; options Bannière réglées depuis l'écran Modifier le bloc (textes sous l'image vérifiés sur le front : titre, contenu, bouton), overlay permanent vérifié, défauts restaurés (options NULL) et gap desktop mesuré à 8 px sans débordement |
| 2026-12-11 | Admin | Barre verticale du menu affinée : logo retiré (doublon avec l'en-tête), bouton « Réduire le menu » remplacé par une icône seule centrée, mode réduit limité aux images des catégories parentes (sous-catégories et pages masquées) ; images de catégories cadrées automatiquement en carré 256×256 (WebP, recadrage centré) à l'upload (ajout + modification) pour un rendu propre en icônes circulaires du menu vertical | `includes/header-tw.php`, `_admin_site/includes/fonctions/fction_db.php`, `_admin_site/includes/ajouter_categorie_blog.php`, `_admin_site/includes/modifier_categorie_blog.php` | — | Headless Chrome 1366 px : logo absent de la barre, bouton icône seule, réduit = 10 liens affichés (parents uniquement) avec persistance ; upload image large 600×300 sur Consoles → fichier 256×256 en base et 11e icône dans la barre, puis restauré (image NULL, fichiers de test supprimés) |
| 2026-12-11 | Admin | Correctif débordement horizontal du menu principal en mode classique (diagnostic 1366 px : les dropdowns invisibles du dernier item dépassaient de 43 px) — alignement à droite des dropdowns en bordure droite mesuré en JS + `overflow-x: clip` de protection ; barre verticale enrichie : icônes des catégories (images uploadées ou initiale colorée), bouton « Réduire le menu » basculant en mode icônes seules (80 px, sous-catégories masquées) avec préférence visiteur persistée (localStorage), défaut déplié/réduit réglable en administration (migration `000012`) | `includes/header-tw.php`, `_admin_site/includes/setting.php`, migration `000012` | — | Mesures headless Chrome 1366 px : classique scrollWidth 1409 → 1360 (≤ viewport) ; vertical 238px ↔ 80px au clic, persistance après rechargement dans les 2 sens, défaut « réduit » appliqué sans préférence visiteur puis restauré ; réglages remis à classique/déplié en base |
| 2026-12-11 | Admin | Historique complet des mouvements de stock : page dédiée filtrable (période, produit, source, sens, auteur) avec statistiques de la sélection et pagination, export Excel .xlsx réel (générateur OOXML sans dépendance) de la sélection ou de tout l'historique, liens depuis le gestionnaire et le menu latéral ; menu principal du site configurable depuis Paramètres généraux (migration `000011`) avec 4 modes : classique protégé contre le débordement horizontal (retour à la ligne + resserrement sous 1600 px), compact (5 catégories + méga-menu « Toutes les catégories »), burger (panneau latéral aussi sur desktop), vertical (barre latérale fixe ≥1200 px, repli burger en dessous) | `_admin_site/includes/stock_historique.php`, `_admin_site/ajax_stock_export.php`, `_admin_site/includes/stock_manager.php`, `_admin_site/index.php`, `_admin_site/includes/left.php`, `_admin_site/includes/setting.php`, `includes/header-tw.php`, migration `000011` | — | Tests navigateur réels : historique filtré (date+source, 18 lignes) et export .xlsx téléchargé puis validé (structure OOXML, 19 lignes = en-tête + 18 mouvements filtrés) ; modes nav vérifiés dans le DOM pour compact (5 inline + méga-menu 65 liens qui s'ouvre), burger (panneau latéral ouvert) et vertical (aside 65 liens), réglage changé via l'écran Paramètres (retour classique en base) ; fenêtre de test 800px (media queries desktop revues en CSS) |
| 2026-12-11 | Admin | Notifications topbar : l'endpoint badges (en 500 et sans les demandes) est réécrit — compteur de la cloche (demandes non traitées + commandes en attente + messages non lus, affiché dès le rendu serveur), sections « Demandes de produits » et « Commandes récentes » dans le dropdown, badge dédié dans le menu latéral, actualisation 60 s ; page Commandes refondue : KPI (total, en attente, CA hors annulées, aujourd'hui), filtre par état, colonne produits commandés (miniatures + noms des articles), détail dépliable par commande (miniature, nom, quantité, prix, total par ligne) et changement d'état rapide en liste via `ajax_commande_etat.php` (historique + mouvements de stock journalisés comme sur la page détail, confirmation pour annulation/reprise) | `_admin_site/api/badges.php`, `_admin_site/includes/header.php`, `_admin_site/includes/left.php`, `_admin_site/includes/scripts_footer.php`, `_admin_site/includes/commandes.php`, `_admin_site/arrays_commandes.php`, `_admin_site/ajax_commande_etat.php` | — | Tests navigateur réels : badge cloche=8 (5 demandes + 1 commande + 2 messages), dropdown listant la demande de test, badge menu demandes=5 ; commande #15 dépliée (article visible), état 1→4 (stock 3928 : 3→4, journal annulation) puis 4→1 (stock restauré, journal reprise), filtre « annulées » vide puis retour ; demande de test nettoyée |
| 2026-12-11 | Admin | Demandes produits : formulaire front réaffiché dans les 3 branches « aucun résultat » de la recherche (produit souhaité + téléphone, envoi AJAX vers l'endpoint existant avec notifications) et écran admin modernisé (filtres Toutes/Nouvelles/Traitées, recherche, badges d'état, téléphone cliquable) ; Couleurs : liste en grille de cartes (aperçu, code copiable au clic, nombre de produits), formulaires ajouter/modifier modernisés avec sélecteur + aperçu synchronisés en direct, champ Ordre retiré (code normalisé hex/nom CSS) | `includes/fetch_data.php`, `includes/script-footer.php`, `_admin_site/includes/demandes_produits.php`, `_admin_site/includes/couleurs.php`, `_admin_site/includes/ajouter_couleur.php`, `_admin_site/includes/modifier_couleur.php` | — | Tests navigateur réels : recherche sans résultat → formulaire pré-rempli, envoi → « Merci » + ligne en base, administration (badge Nouveau, marquage Traité, suppression test) ; couleurs : synchro sélecteur↔code↔aperçu dans les 2 sens, ajout TESTCOULEUR2 puis suppression, Bleu restauré à l'identique ; 0 erreur console |
| 2026-12-11 | Admin | Section Caractéristiques refaite en design admin moderne (fin des boutons Bootstrap) : liste en cartes avec badges de catégories, compteur de valeurs et bouton œil activer/désactiver ; formulaires ajouter/modifier avec sélecteur de catégories en pastilles cliquables (recherche, compteur, tout cocher/décocher, états visuels) — l'affectation aux catégories ne se faisait pas au clic sur les anciennes cases natives ; nettoyage des affectations à la suppression d'une caractéristique | `_admin_site/includes/caracteristiques.php`, `_admin_site/includes/ajouter_caracteristiques.php`, `_admin_site/includes/modifier_caracteristiques.php`, `_admin_site/ajax_toggle_caracteristique_status.php`, `_admin_site/includes/fonctions/fction_produits.php` | — | Tests navigateur réels : clic pastille Téléphonie (fond violet, compteur) + sauvegarde visible en liste ; création TESTDESIGN affectée Informatique puis supprimée (0 orphelin) ; œil hunter 1→0→1 ; Ram restaurée non assignée comme à l'origine |
| 2026-12-11 | Admin | Affectation obligatoire des caractéristiques à au moins une catégorie (validation serveur + client, rejet sans catégorie, endpoint strict sans repli « partout », colonne « ⚠️ Non assignée » dans la liste) ; galerie produit en modification : miniatures numérotées déplaçables par glisser-déposer (principale + secondaires + nouveaux uploads, suppression ×, ordre reconstruit au serveur) et correction d'un `</div>` en trop qui sortait le bouton Enregistrer du formulaire ; ordre des images forcé côté page produit (`ORDER BY id ASC`, l'image 2 s'affichait en 3e) ; stock : modification uniquement via le gestionnaire (champs quantité/état retirés des formulaires d'ajout (création journalisée) et de modification, quantités de variations conservées en édition), journal des mouvements (migration `000010`), compteur bloqué à 0 partout (gestionnaire, commandes, express, annulations), badge quantité dans la liste produits remplaçant la bascule manuelle, libellé « Épuisé » au lieu de « Rupture » sur le front | `_admin_site/includes/ajouter_caracteristiques.php`, `_admin_site/includes/modifier_caracteristiques.php`, `_admin_site/ajax_caracteristiques_par_categorie.php`, `_admin_site/includes/caracteristiques.php`, `_admin_site/includes/modifier_produits.php`, `_admin_site/includes/ajouter_produits.php`, `_admin_site/includes/stock_manager.php`, `_admin_site/ajax_stock.php`, `_admin_site/includes/fonctions/fction_produits.php`, `_admin_site/arrays.php`, `_admin_site/includes/scripts_footer.php`, `includes/checkout.php`, `commande-express.php`, `_admin_site/includes/details_commande.php`, `includes/detail_produit.php`, libellés front `includes/home-product-card.php`/`contenu-home-tw.php`/`fetch_data.php`/`compare-*.php`/`bloc_accueil.php`, migration `000010` | — | Tests navigateur réels : drag galerie 4188 enregistré et relu sur la page publique (ordre restauré ensuite) ; nouvel upload aperçu+retrait sans sauvegarde ; stock 4188 : 10→7→4 (motif)→3 (stepper)→-5 clampé à 0 (état Épuisé front)→10 restauré, variation 3847 : 0→3→-2 clampée à 0, mouvements journalisés ; caractéristique sans catégorie rejetée en ajout et modification (serveur), Ram→Téléphonie seule filtrée puis restaurée non assignée ; 0 erreur console (hors 500 ajax_stock corrigée : inclusion fction_produits) |
| 2026-12-11 | Admin | Marques rattachées aux catégories parentes uniquement (migration `000008` : liaisons remontées sur les racines + clé unique, bouton « Associer Marques » réservé aux parents, sous-catégories héritent) ; page Ajouter produit : miniatures des images envoyées avec suppression et glisser-déposer pour l'ordre, marque en cascade selon la catégorie parente, caractéristiques filtrées selon la catégorie (affectations gérées dans les fiches caractéristiques, migration `000009`), champs Ancre/Ordre retirés des formulaires produit et caractéristiques (valeurs par défaut serveur) | `_admin_site/includes/ajouter_produits.php`, `_admin_site/includes/scripts_footer.php`, `_admin_site/ajax_marques_par_categorie.php`, `_admin_site/ajax_caracteristiques_par_categorie.php`, `_admin_site/includes/categories_marques.php`, `_admin_site/includes/categories_blog.php`, `_admin_site/includes/ajouter_caracteristiques.php`, `_admin_site/includes/modifier_caracteristiques.php`, `_admin_site/includes/caracteristiques.php`, migrations `000008`/`000009` | — | Tests navigateur réels : sous-catégorie → marques de la racine ; Ram affectée à Téléphonie seule (absente pour Téléviseurs, présente pour Téléphone Portable) puis restaurée ; 2 images → miniatures, drag inversé, suppression, ordre synchronisé avec l'input ; création caractéristique test validée puis supprimée ; 0 erreur console |
| 2026-12-11 | Admin | Écran « Associer Marques » refait (deux panneaux, bouton Ajouter/Retirer en AJAX sans rechargement, recherche de marque) ; bouton œil afficher/masquer dans les listes Marques et Catégories ; bascule catégorie par ligne (le menu nav masque automatiquement l'arbre d'un parent masqué, les masquages individuels de sous-catégories sont conservés) | `_admin_site/includes/categories_marques.php`, `_admin_site/includes/marques.php`, `_admin_site/includes/categories_blog.php`, `_admin_site/ajax_categories_marques.php`, `_admin_site/ajax_toggle_marque_status.php`, `_admin_site/ajax_toggle_category_status.php` | — | Tests navigateur réels (compte admin) : ajout/retrait liaison 4↔5↔4 restauré ; œil marque Sony 1→0→1 en base ; œil Tv Smart seule masquée dans le nav, parent masqué puis réaffiché avec Tv Smart toujours masquée, tout restauré ; 0 erreur console |
| 2026-12-11 | Admin | Filtres liste produits : catégorie et marque en menus déroulants (hiérarchie + compteurs), marque filtrée en cascade selon la liaison `categories_marques` (repli sur les marques des produits de la catégorie), filtrage serveur par identifiants, bouton « Réinitialiser les filtres » | `_admin_site/includes/produits.php`, `_admin_site/arrays.php`, `_admin_site/includes/scripts_footer.php`, `_admin_site/ajax_marques_par_categorie.php` | — | `php -l` OK ; `arrays.php` : catégorie 1 = 13 produits, Samsung = 3, combiné = 1 ; endpoint testé sans session = rejeté |
| 2026-12-11 | P2-04 | Matrice de visibilité des menus super admin / admin, inventaire des routes et réorganisation cible | `docs/SUPER-ADMIN-MENUS.md`, `docs/README.md` | — | Revue manuelle, décisions à valider |

*(Ajouter les lignes au fur et à mesure.)*

---

## Backlog d'idées (non planifiées)

- Chatbot support entraîné sur la FAQ.
- Recommandations produits (IA locale ou API gratuite).
- Génération automatique de fiches produit à partir d'une photo.
- Multi-devises / multi-langues.
- Programme de fidélité.
- Abonnements récurrents.
- Application mobile (PWA renforcée).
- Place de marché multi-vendeurs.
- Connecteur WhatsApp Business API.
- Tableau de bord logistique.

> Toute idée doit d'abord être qualifiée (valeur, effort, risque) avant d'entrer
> dans une phase.

---

## Rituel de mise à jour

1. Choisir **une** tâche du chemin critique.
2. Écrire le contexte dans `AI-WORKFLOW.md` (fichiers, schéma, critère).
3. Implémenter, tester, commiter (`feat:`, `fix:`, `chore:` + ID).
4. Cocher la tâche, remplir le journal.
5. Mettre à jour la date en haut du document.
