# Menus de l'administration — visibilité super admin / admin

**Créé le :** 11 décembre 2026
**Statut :** proposition à valider avant codage (tâche `P2-04` / `P2-05`).
**Objectif :** décider **quels écrans restent réservés au super admin**, puis
réorganiser les menus de l'administration en conséquence.

> Ce document décrit l'état **réel** du code. Aujourd'hui il n'existe **aucun
> contrôle de rôle par route** : tout compte `editor` avec `editor_status=1`
> accède à toutes les pages de `_admin_site/`. Le champ `editor_group` existe
> mais n'est pas exploité pour l'administration (il servait historiquement à
> distinguer des comptes clients).

---

## 1. État actuel

### 1.1 Authentification

- `_admin_site/login.php` vérifie `editor_user_name` + `editor_pass` (MD5) et
  `editor_status=1`, puis stocke `editor_id`, `editor_login`, `editor_group`,
  nom/prénom dans la session.
- `_admin_site/index.php` charge la route `?r=…` dans un **grand `switch`** sans
  contrôle de permission.
- `_admin_site/includes/left.php` affiche **tous** les menus à tout le monde.
- Il n'y a ni table `roles`/`permissions`, ni middleware `requirePermission()`,
  ni journal d'audit (voir `ROADMAP.md` phase 2).

### 1.2 Comptes

- Table `editor` : `editor_group` (varchar), `editor_status`, login, mot de passe.
- Le compte admin actuel a `editor_group=''`. Le code de `fction_admins.php`
  filtre parfois `editor_group=2` (héritage), ce qui ne correspond plus à la
  réalité : **à nettoyer** lors de la migration RBAC (`P2-02`).

### 1.3 Conséquence

Tant que le RBAC n'est pas en place, « réserver un menu » ne peut être que
**visuel** (masquer dans `left.php`). Un utilisateur qui connaît l'URL garde
l'accès. La vraie sécurité demande `P2-03` (middleware) **avant** de se reposer
sur les menus.

---

## 2. Rôles cibles

| Rôle | Public | Périmètre |
|---|---|---|
| **Client / visiteur** | Front | Navigation, compte client, commandes, panier. Aucun accès à `_admin_site/`. |
| **Admin** | Back-office | Gère le **quotidien commercial** : produits, stock, commandes, clients, promotions, contenu éditorial courant, messages. |
| **Super admin** | Back-office | Tout, **plus** la structure du site : thème, modules, paramètres sensibles, comptes admin, types de blocs, SEO global, sauvegardes/secrets. |

> Un admin ne doit **pas** pouvoir : changer le thème, activer/désactiver des
> modules, modifier les coordonnées/secrets, créer un autre admin, modifier les
> types de blocs, ni accéder aux exports complets de la base.

---

## 3. Matrice de visibilité proposée

Légende : **SA** = super admin seul · **AD** = admin et super admin · **—** =
pas d'écran dédié (route technique).

### 3.1 Contenu & apparence

| Route(s) | Écran | Visibilité | Justification |
|---|---|---|---|
| `bloc_accueil`, `nbloc_accueil`, `mbloc_accueil`, `addSectionContent`, `editSectionContent` | Blocs d'accueil | **AD** | Contenu éditorial quotidien. Les *types* de blocs restent SA. |
| `pages`, `npage`, `mpage`, `sectionpage` | Pages CMS | **AD** | Création de pages marketing. |
| `temoignages`, `ntemoignage`, `mtemoignage` | Témoignages / avis WhatsApp | **AD** | Modération au quotidien. |
| `sliders`, `nslider`, `mslider`, `carousel_config` | Médias & sliders | **AD** | Visuels d'accueil. |
| `listeSection`, `nlisteSection`, `mlisteSection` | Types de blocs (`liste_sections`) | **SA** | Structure du site, rarement modifiée. |
| `icones`, `nicones`, `micones` | Bibliothèque d'icônes | **SA** | Paramétrage transverse. |
| `applications`, `napplications`, `mapplications` | Applications / modules éditoriaux | **SA** | Structure produit. |
| `evenements`, `nevenement`, `mevenemnts` | Événements | **AD** | Contenu. |
| `categories_blog`, `ncategorie_blog`, `mcategorie_blog` | Catégories du blog | **AD** | Contenu. |
| `articles`, `narticle`, `marticle` | Articles de blog | **AD** | Contenu. |

### 3.2 Catalogue

| Route(s) | Écran | Visibilité | Justification |
|---|---|---|---|
| `produits`, `nproduits`, `mproduits`, `addproduit`, `addproduits`, `editproduits`, `addproduitssimilaire` | Produits | **AD** | Cœur du métier. |
| `stock_manager` | Gestion des stocks | **AD** | Opérationnel. |
| `demandes_produits` | Propositions de produits | **AD** | Modération. |
| `configurateur`, `nconfigurateur`, `mconfigurateur` | Kits configurateur | **SA** | Module optionnel structurant (ADR-008). |
| `marques`, `nmarque`, `mMarque`, `categoriesMarques` | Marques | **AD** | Référentiel commercial. |
| `caracteristiques`, `valeurcaracteristiques`, `ncaracteristiques`, `mcaracteristiques` | Caractéristiques | **SA** | Modèle de données produit. |
| `couleurs`, `ncouleur`, `mcouleur` | Couleurs | **AD** | Référentiel simple. |
| `etablissements`, `netablissement`, `metablissement` | Établissements | **AD** | Référentiel. |
| `points_forts`, `npointfort`, `mpointfort` | Points forts | **SA** | Structure des fiches produit. |
| `fichesTechniques` | Fiches techniques | **SA** | Structure des fiches produit. |
| `equipements`, `nequipements`, `mequipements` | Équipements | **AD** | Référentiel. |
| `abonnements`, `nabonnements`, `mabonnements` | Abonnements | **AD** | Offres commerciales. |

### 3.3 Ventes

| Route(s) | Écran | Visibilité | Justification |
|---|---|---|---|
| `commandes`, `dcommande` | Commandes | **AD** | Opérationnel. |
| `etat_commandes`, `netatcommande`, `metatcommande` | États de commande | **SA** | Paramétrage du workflow. |
| `export_ventes` | Export mensuel `.xlsx` | **AD** | Comptabilité / pilotage. |
| `promotions_articles`, `stats_promos` | Promotions & statistiques | **AD** | Commercial. |
| `codes_promo`, `ajouter_code_promo`, `modifier_code_promo` | Codes promo | **AD** | Commercial. |
| `popups`, `npopup`, `mpopup` | Pop-ups marketing | **AD** | Contenu. |
| `moyens_paiement`, `nmoyenpaiement`, `mmoyenpaiement` | Moyens de paiement | **SA** | Sensible (paiement). |
| `fraislivraison`, `nfraislivraison`, `mfraislivraison` | Frais de livraison | **AD** | Opérationnel. |
| `villes`, `nvilles`, `mvilles` | Villes | **AD** | Référentiel livraison. |
| `facilitePaiement` | Facilité de paiement | **SA** | Paramétrage paiement. |
| `diagnostic_demandes`, `diagnostic_etapes`, `ndiagnostic_etape`, `mdiagnostic_etape` | Diagnostics / réparations | **AD** | Module optionnel opérationnel. |
| `services`, `nservice`, `mservice` | Services | **AD** | Contenu. |

### 3.4 Clients

| Route(s) | Écran | Visibilité | Justification |
|---|---|---|---|
| `clients`, `nclient`, `mclient` | Clients | **AD** | Relation client. |
| `messages`, `dmessage` | Messages / contact | **AD** | Support. |

### 3.5 Système & structure (cœur super admin)

| Route(s) | Écran | Visibilité | Justification |
|---|---|---|---|
| `theme` | Thème Manager | **SA** | Identité visuelle globale, risque de casser le site. |
| `modules` | Modules du site | **SA** | Active/désactive des fonctionnalités (ADR-008). |
| `setting` | Configuration générale | **SA** | Coordonnées, secrets, paiement, SEO de base. |
| `admins`, `nadmin`, `madmin` | Administrateurs | **SA** | Gestion des accès. |
| `social_network`, `nsocial_network`, `msocial_network` | Réseaux sociaux | **SA** | Paramétrage global (aussi visible footer). |
| `templatesemail`, `mtemplatesemail` | Modèles d'e-mail | **SA** | Transactionnel, sensible. |
| `optimisationSeo` | Optimisation SEO | **SA** | Paramétrage transverse. |
| `recherches` | Recherches internes | **SA** | Observabilité. |
| `pagesIntrouvables` | Pages 404 | **SA** | Observabilité / redirections. |

> **Règle de lecture :** tout ce qui touche `site_configuration`, `site_modules`,
> `site_theme`, les comptes `editor`, les *types* de blocs et les moyens de
> paiement est **super admin**.

---

## 4. Menu cible (réorganisation)

Proposition de sidebar, du plus opérationnel au plus structurel :

| Section | Entrées | Visibilité |
|---|---|---|
| **Principal** | Tableau de bord | AD |
| **Catalogue** | Produits · Stock · Demandes · Catégories & Marques · Couleurs · Équipements · Abonnements | AD |
| | Configurateur · Caractéristiques · Points forts · Fiches techniques | SA |
| **Ventes** | Commandes · Export · Promotions · Codes promo · Pop-ups · Livraison · Villes · Diagnostics · Services | AD |
| | États de commande · Moyens de paiement · Facilité paiement | SA |
| **Clients** | Clients · Messages | AD |
| **Contenu** | Pages · Blocs accueil · Témoignages · Médias/Sliders · Blog · Événements | AD |
| | Types de blocs · Icônes · Applications | SA |
| **Système** | — (réservé) | |
| | Configuration générale · Modules · Thème · Administrateurs · Réseaux sociaux · Modèles e-mail · SEO · Recherches · 404 | SA |

Un **séparateur visuel** « Super admin » (couleur d'accent + badge) distingue les
entrées réservées, pour éviter les clics inutiles côté admin.

---

## 5. Implémentation recommandée

Ordre conseillé (déjà présent dans `ROADMAP.md` phase 2) :

1. **`P2-01`** — Tables `roles`, `permissions`, `role_permissions`.
   - Rôles : `super_admin`, `admin`, `client`.
   - Permissions par domaine : `catalogue.*`, `ventes.*`, `contenu.*`,
     `clients.*`, `systeme.*`, `structure.*`.
2. **`P2-02`** — Migration des comptes `editor` vers `admin_users` avec
   `role_id`. Nettoyer `editor_group` et le filtre `editor_group=2`.
3. **`P2-03`** — `requirePermission('systeme.theme')` en tête de chaque route
   sensible dans `_admin_site/index.php`. **Sécurité réelle**, pas seulement
   visuelle.
4. **`P2-04`** — `left.php` : n'afficher que les entrées autorisées
   (`can('ventes.commandes')`, etc.). Garder le menu stable et lisible.
5. **`P2-05`** — Layout / badge super admin, accès réservé, éventuel écran
   « Studio » distinct.
6. **`P2-06`** — Journal d'audit : login, settings, modules, thème, suppression,
   changement de rôle.

### 5.1 Garde-fous minimaux en attendant le RBAC

En attendant `P2-03`, au minimum :

- masquer les entrées SA dans `left.php` (confort, **pas** sécurité) ;
- ne jamais exposer de secrets dans les pages accessibles aux admins ;
- vérifier `$_SESSION['editor_group']` pour un premier filtre grossier ;
- documenter clairement que l'accès URL reste ouvert jusqu'à `P2-03`.

---

## 6. Décisions à valider

- [ ] Le **thème** est-il réservé au super admin, ou un admin peut-il changer les
      couleurs sans toucher aux layouts ? *(proposition : SA seul)*
- [ ] Les **types de blocs** (`liste_sections`) restent-ils SA ? *(proposition : oui)*
- [ ] Les **moyens de paiement** sont-ils SA ou admin ? *(proposition : SA)*
- [ ] Un admin peut-il **exporter les ventes** ? *(proposition : oui)*
- [ ] Faut-il un **rôle supplémentaire** (ex. `editeur` limité au contenu) ?
      *(proposition : plus tard, garder 3 rôles pour l'instant)*
- [ ] Le menu doit-il être **identique** mais grisé, ou **complètement masqué**
      pour les entrées SA ? *(proposition : masqué + badge dans le profil)*

Une fois ces points tranchés, créer les permissions et brancher `P2-03`/`P2-04`.
