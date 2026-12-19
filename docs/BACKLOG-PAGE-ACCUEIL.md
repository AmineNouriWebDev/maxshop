# Backlog — Page d'accueil, blocs et configuration générale

**Créé le :** 11 décembre 2026
**Origine :** demandes utilisateur (à ne pas oublier).
**Statut :** lots A à F implémentés le 11/12/2026 ; validation visuelle restante.

Ce document garde la trace des améliorations demandées pour la page d'accueil,
l'éditeur de blocs, les témoignages, le footer et la configuration générale.
Il complète [`ROADMAP.md`](./ROADMAP.md) : chaque lot ci-dessous a un ID de tâche.

---

## 0. Avancement au 11/12/2026

| Lot | Tâche | État | Détail |
|---|---|---|---|
| A | `P1-11` | ✅ Fait | `includes/site-info.php` : source unique (`site_phone()`, `site_email()`, `site_address()`, `site_whatsapp()`, `site_map_*()`, JSON-LD). Champs Paramètres regroupés + aperçu. Migration `000003`. |
| B | `P4-12` | ✅ Fait | `site_menu.id=7` retiré du navbar, conservé dans le footer. |
| B | `P4-13` | ✅ Fait | Footer et page contact branchés sur le helper ; carte responsive, lien itinéraire, adresse masquée si factice. |
| C | `P5-10` | ✅ Fait (v1) | Colonne JSON `options` (migration `000002`), helpers `bloc_options()`/`bloc_option()`/`bloc_option_classes()`, champs admin, CSS, appliqué aux types 99/9/8/1/4/6/10/11/12. |
| D | `P4-14` | ✅ Fait | Table `temoignages` (migration `000004`), CRUD admin, bloc type 11, module `temoignages`. |
| E | `P4-15` | ✅ Fait | Avis WhatsApp type 12, upload capture, lightbox, seed de démo inactif. Module `temoignages` (migration `000005`). |
| F | `P5-12` | ✅ Fait (v1) | Nouveaux blocs 13 FAQ accordéon, 14 Produits en onglets, 15 Bento, 16 Chiffres clés animés, 17 Marques/logos, 18 Compte à rebours. Migration `000006`, options JSON dédiées, champs admin conditionnels, rendu front + CSS/JS, carte produit réutilisable. |

Vérifications effectuées : `php -l` sur les fichiers touchés, `/` 200, `/contact/` 200,
admin `bloc_accueil`, `temoignages`, `mtemoignage`, `setting`, `modules`, `nbloc_accueil`,
`mbloc_accueil` en 200 ; enregistrement JSON d'options testé ; rendu temporaire des blocs
11 et 12 testé puis remis inactif ; rendu des blocs 13 à 18 testé (FAQ + JSON-LD, onglets,
bento, compteurs, marques, compte à rebours) puis blocs 47–52 remis inactifs.

Reste à faire : validation visuelle (mobile/desktop), activation des blocs par le
super admin, vraie adresse postale et éventuelles captures WhatsApp réelles.


---

## 1. Décision de priorisation (11/12/2026)

**Question :** faut-il d'abord finir l'installateur/presets (`P3-13`) ou améliorer
la page d'accueil et ses blocs ?

**Décision : la page d'accueil et les blocs d'abord.**

Raisons :

1. **Valeur visible immédiate** : c'est ce que le client final voit et juge.
2. **Le contenu précède l'automatisation** : l'installateur et les presets devront
   créer des blocs (témoignages, WhatsApp, variantes). Si on automatise avant
   d'avoir défini ces types de blocs, on devra tout refaire.
3. **Le modèle de données doit être stable** avant d'être dupliqué pour chaque client.
4. L'installateur reste important mais il est **invisible** pour le client : il peut
   attendre que la structure visuelle soit figée.

> **Exception à garder en tête :** les tâches de sécurité `P0-01` (fichiers de debug)
> et `P0-02` (`display_errors=0`) restent à faire en priorité, même si elles ne sont
> pas visibles. Elles coûtent moins d'une journée.

**Ordre recommandé :**

1. `P0-01` + `P0-02` (hygiène sécurité, rapide).
2. Lot A — configuration générale (source unique téléphone/adresse).
3. Lot B — footer / navbar / carte contact.
4. Lot C — options des blocs d'accueil.
5. Lot D — témoignages clients.
6. Lot E — messages WhatsApp de satisfaction.
7. Puis `P3-13` (installateur + presets) une fois les blocs stabilisés.

---

## 2. État actuel constaté

### 2.1 Blocs d'accueil

Table `bloc_accueil` + table de types `liste_sections` :

| `type_section` | Type | État actuel |
|---|---|---|
| `99` | Carousel Principal | Actif |
| `7` | Texte Topbar | Actif (un bloc produits porte aussi ce type) |
| `8` | Texte Ticker | Actif |
| `9` | Icônes Confiance (Trust) | Actif |
| `10` | Grille Catégories | Actif |
| `6` | Banière / grille produits | Actif (plusieurs blocs) |
| `1` | Carousel | Actif |
| `4` | Produits | Actif |

Le contenu texte/images des blocs vit dans `liste_section_content`.
L'ordre est déjà modifiable par glisser-déposer (`ajax_order_bloc_accueil.php`).

### 2.2 Configuration générale

Table `site_configuration` (~80 colonnes). Champs constatés :

| Champ | Problème |
|---|---|
| `tel` | Renseigné `260670672` (sans indicatif, alors que WhatsApp est `+216…`) |
| `tel2` | Vide |
| `gsm` | Vide — souvent utilisé à la place de `tel` dans le front |
| `fax` | Vide |
| `whatsapp` | Renseigné `+21626067067` |
| `cmd_num_whatsapp` | Doublon fonctionnel de `whatsapp` (commandes) |
| `adresse` | Valeur factice `ADRESSE PHYSIQUE` |
| `adresseen` | Vide (version anglaise) |
| `adresse_contact` | Contient un **e-mail** `contact@maxsolving.com` alors que le nom suggère une adresse postale — doublon de `email_contact` |
| `email_contact` | Renseigné |
| `map` | Contient un iframe Google Maps complet |

**Conséquences :**
- les téléphones s'affichent différemment selon les pages (footer : `gsm` sinon `tel` ;
  contact : `gsm` puis `tel`) ;
- l'adresse postale n'est pas fiable donc le footer n'affiche pas une vraie adresse ;
- `adresse_contact` est mal nommé et mal utilisé ;
- la carte Google Maps existe déjà mais dépend d'un iframe collé en base.

### 2.3 Navigation

- Le lien **« Contactez-nous »** du navbar vient de `site_menu` id `7`
  (`affichage_menu = 1`).
- Le footer contient **déjà** un lien « Contactez-nous » codé en dur
  (`lienContact()`), ainsi que téléphone, WhatsApp, e-mail et adresse.
- `contact.php` utilise déjà l'iframe `map` de `site_configuration` (nettoyée en
  `includes/contact.php`).

---

## 3. Lot A — Configuration générale sans doublons (`P1-11`)

> Objectif : une seule source de vérité par information, des libellés clairs.

### 3.1 Décision de modélisation

Conserver les colonnes existantes pour ne rien casser, mais définir une **priorité
de lecture unique** via `includes/site-info.php` (implémenté) :

```php
site_phone();        // gsm ?: tel ?: tel2 ?: num_appel_vocale
site_call_phone();   // num_appel_vocale ?: gsm ?: tel
site_whatsapp();     // whatsapp ?: cmd_num_whatsapp
site_email();        // email_contact, sinon adresse_contact si c'est un e-mail valide
site_address();      // adresse ?: adresseen, en ignorant les valeurs factices
site_map_embed();    // iframe/URL Google Maps, sinon carte générée depuis l'adresse
site_map_link();     // lien itinéraire
```

Une même fonction renvoie la même valeur partout : header, footer, contact,
top-bar et bloc contact de l'accueil.

### 3.2 Nettoyage de l'écran Paramètres

- Regrouper les champs dans une section « Coordonnées » :
  - **Téléphone principal** (ex-`tel`)
  - **Téléphone secondaire** (ex-`tel2`, optionnel)
  - **WhatsApp** (ex-`whatsapp`)
  - **E-mail de contact** (ex-`email_contact`)
  - **Adresse physique** (ex-`adresse`)
  - **Carte Google Maps** (ex-`map`)
- **Masquer ou supprimer** les champs redondants : `gsm`, `fax`, `adresse_contact`,
  `adresseen`, `cmd_num_whatsapp` (ou les conserver en lecture seule le temps de la
  migration).
- Corriger le libellé « Adresse email contact » → « Adresse postale ».
- Normaliser les numéros : indicatif international obligatoire, sans espaces.
- Ajouter une aide : « Format attendu : +216 26 067 067 ».

### 3.3 Migration de données (réversible)

1. Sauvegarder `site_configuration`.
2. Recopier `gsm` dans `tel` s'il est vide, etc.
3. Vider `adresse_contact` s'il contient un `@` (e-mail) après avoir vérifié
   qu'il est identique à `email_contact`.
4. Documenter le mapping dans `storage/` ou une migration SQL.

### 3.4 Critères d'acceptation

- [x] Un seul numéro affiché sur toutes les pages (header, footer, contact, commande).
- [x] Une seule adresse e-mail publique.
- [x] L'adresse postale saisie s'affiche dans le footer et sur la page contact (masquée si valeur factice).
- [ ] Aucun champ dupliqué dans l'écran Paramètres (champs historiques conservés pour compatibilité).
- [x] `php -l` OK, page Paramètres et accueil en 200.

---

## 4. Lot B — Footer, navbar et carte (`P4-12`, `P4-13`)

### 4.1 Déplacer « Contactez-nous » du navbar vers le footer (`P4-12`)

**Constat :** le lien existe déjà dans le footer. Il suffit de le retirer du navbar.

Deux options :

- **Option immédiate (données)** : passer `site_menu.id = 7` à `affichage_menu = 0`.
  La page reste accessible, le footer garde son lien.
- **Option propre (code)** : gérer l'emplacement via `site_menu_emplacement`
  (menu / footer) plutôt qu'avec deux drapeaux.

Recommandation : option immédiate maintenant, option propre en phase 5.

### 4.2 Adresse physique + Google Maps (`P4-13`)

- Afficher `site_info('address')` dans le footer (déjà branché sur `$adresse`,
  il suffit de remplir la vraie valeur).
- Sur `contact.php` : afficher l'adresse à côté de la carte (aujourd'hui la carte
  est là mais l'adresse n'est pas mise en avant).
- Remplacer l'iframe collée en base par un champ « URL Google Maps » ou un
  « embed » validé (`<iframe>` autorisé uniquement pour Google Maps).
- Ajouter un lien « Itinéraire » vers `https://maps.google.com/?q=<adresse>`.
- Prévoir le cas mobile (carte pleine largeur, hauteur limitée).

### 4.3 Critères d'acceptation

- [x] Navbar sans « Contactez-nous » (desktop + drawer mobile).
- [x] Footer avec adresse physique, téléphone, WhatsApp, e-mail.
- [x] Page contact avec carte Google Maps + adresse + lien itinéraire.
- [x] Aucun doublon de lien contact.

---

## 5. Lot C — Options avancées des blocs d'accueil (`P5-10`)

> Objectif : enrichir l'éditeur existant sans le réécrire.

L'éditeur actuel gère : titre, contenu, image, titre affiché ou non, affichage
accueil, colonnes, lignes, type, ancre, lien, icône, badge, ordre, état.

### 5.1 Options à ajouter

| Option | Type | Effet |
|---|---|---|
| Variante d'affichage | select | `standard`, `compact`, `pleine largeur`, `carte` |
| Fond | select | `transparent`, `clair`, `sombre`, `couleur primaire`, `dégradé` |
| Espacement vertical | select | `serré`, `normal`, `aéré` |
| Alignement du titre | select | `gauche`, `centré`, `droite` |
| Nombre d'éléments | number | limite produits/slides/témoignages |
| Tri | select | `récent`, `prix asc/desc`, `aléatoire`, `populaires` |
| Défilement | checkbox | carrousel automatique oui/non + vitesse |
| Visibilité mobile | checkbox | masquer sur mobile |
| Visibilité desktop | checkbox | masquer sur desktop |
| Aperçu | bouton | ouvre l'accueil avec le bloc en surbrillance |

### 5.2 Implémentation

**Implémenté (v1) :** colonne JSON `bloc_accueil.options` (migration
`2026_12_11_000002_add_bloc_options.sql`), helpers `bloc_options_defaults()`,
`bloc_options()`, `bloc_option()`, `bloc_option_classes()`, `bloc_options_from_post()`
dans `_admin_site/includes/fonctions/fction_bloc_accueil.php`.

Options disponibles aujourd'hui : `bg` (default/alt/soft/dark/primary/image),
`bg_image`, `padding` (none/sm/md/lg), `title_align`, `title_size`, `columns`,
`limit`, `layout` (grid/carousel), `mobile_hidden`, `desktop_hidden`.

**Options spécifiques par type de bloc (ajoutées avec le lot F) :**

| Clé | Types | Valeurs | Effet |
|---|---|---|---|
| `faq_open` | 13 | `0`/`1` | Ouvrir la 1re question par défaut |
| `tabs` | 14 | `recent`, `best`, `promo`, `featured`, `random` | Onglets produits affichés (coche multiple) |
| `bento_layout` | 15 | `feature`, `mosaic` | Grande carte + mosaïque, ou mosaïque alternée |
| `brands_source` | 17 | `auto`, `custom` | Logos du catalogue ou contenu du bloc |
| `countdown_end` | 18 | date/heure locale | Fin de l'offre ; bloc masqué si vide/dépassé |
| `countdown_text` | 18 | texte | Description de l'offre |
| `countdown_cta` | 18 | texte | Libellé du bouton |
| `countdown_link` | 18 | URL/slug | Cible du bouton |
| `countdown_coupon` | 18 | texte | Code promo affiché en pointillés |

Ces champs sont regroupés dans `bloc_options_fields.php` et **masqués/affiches
automatiquement** selon le type sélectionné (`data-opt-types` + JS `type_section_select`).

Les options sont éditables dans un partial commun :
`_admin_site/includes/bloc_options_fields.php` (ajout et modification de bloc).
Le front applique les classes CSS `hp-opt-*` et un style inline pour l'image de fond.

Exemple de JSON stocké :

  ```json
  {
    "bg": "soft",
    "bg_image": "",
    "padding": "md",
    "title_align": "center",
    "title_size": "md",
    "columns": 3,
    "limit": 9,
    "layout": "grid",
    "mobile_hidden": "0",
    "desktop_hidden": "0"
  }
  ```

- L'éditeur lit/écrit ce JSON.
- Le front lit les options avec des valeurs par défaut (compatibilité totale).

### 5.3 Critères d'acceptation

- [x] Chaque bloc existant se comporte exactement comme avant sans options.
- [x] 2 blocs pilotes utilisent une variante et un fond (blocs 45 « Témoignages clients » → `bg=soft`, `padding=lg` ; 46 « Avis WhatsApp » → `bg=alt` ; laissés inactifs en attendant validation).
- [x] L'ordre et l'activation restent fonctionnels.
- [x] Aucune régression sur les pages hors accueil.

---

## 5 bis. Lot F — Blocs d'accueil avancés (`P5-12`)

> Objectif : proposer des mises en page « tendance 2026 » prêtes à activer, sans
> réécrire l'éditeur. Les types sont créés en base mais les blocs de démonstration
> restent **inactifs** : le super admin choisit ce qu'il affiche.

### 5 bis.1 Nouveaux types

| `type_section` | Bloc | Rendu |
|---|---|---|
| `13` | FAQ accordéon | `<details>` natif accessible, icône +/− animée, 1re question ouverte selon `faq_open`, JSON-LD `FAQPage` |
| `14` | Produits en onglets | Onglets ARIA (Nouveautés / Mieux notés / Promotions / Coups de cœur / Sélection), cartes produit réutilisables, navigation clavier ←/→ |
| `15` | Bento éditorial | Grille 4 colonnes, carte « feature » + carte « wide », overlays dégradés, `feature` ou `mosaic` |
| `16` | Chiffres clés animés | Compteurs au scroll (`IntersectionObserver`), valeurs `12 000`, `4,9/5`, `24h`, `15 ans` |
| `17` | Marques / logos | Source automatique (`marques`) ou manuelle, grille ou bandeau défilant avec pause au survol |
| `18` | Compte à rebours | Jours/heures/min/sec, code promo, bouton CTA, masqué si date dépassée |

### 5 bis.2 Fichiers

| Fichier | Rôle |
|---|---|
| `database/migrations/2026_12_11_000006_home_blocks_advanced.sql` | Types 13–18, blocs de démo inactifs, contenus FAQ/Bento/Chiffres |
| `_admin_site/includes/fonctions/fction_bloc_accueil.php` | Défauts, normalisation et lecture POST des options |
| `_admin_site/includes/bloc_options_fields.php` | Champs conditionnels par type |
| `includes/contenu-home-tw.php` | Rendu front + CSS/JS (onglets, compteurs, countdown, marquee) |
| `includes/home-product-card.php` | Carte produit réutilisable pour l'onglet Produits |

### 5 bis.3 Critères d'acceptation

- [x] Les 6 types apparaissent dans le select « Type section » de l'admin.
- [x] Les options spécifiques s'affichent/masquent selon le type choisi.
- [x] Les blocs de démonstration sont créés **inactifs** (`etat=0`, `affichage_accueil=0`).
- [x] Rendu front testé pour chaque type, 0 erreur, puis remis inactif.
- [x] FAQ expose un JSON-LD `FAQPage` valide.
- [x] Aucune régression sur les blocs existants.
- [ ] Validation visuelle mobile/desktop et activation par le super admin.

---

## 6. Lot D — Témoignages clients (`P4-14`)

### 6.1 Modèle de données implémenté

Une seule table `temoignages`, réutilisable pour les avis site et WhatsApp
(migration `2026_12_11_000004_create_temoignages.sql`) :

```sql
CREATE TABLE temoignages (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  type          ENUM('avis','whatsapp') DEFAULT 'avis',
  nom           VARCHAR(120) NOT NULL,
  ville         VARCHAR(120) DEFAULT '',
  note          TINYINT DEFAULT 5,
  message       TEXT NOT NULL,
  photo         VARCHAR(255) DEFAULT '',
  capture       VARCHAR(255) DEFAULT '',
  produit_id    INT DEFAULT 0,
  source_url    VARCHAR(255) DEFAULT '',
  consentement  ENUM('0','1') DEFAULT '0',
  etat          ENUM('0','1') DEFAULT '1',
  ordre         INT DEFAULT 0,
  datecreation  VARCHAR(20) DEFAULT '',
  auteur        VARCHAR(50) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 6.2 Admin

- CRUD simple (liste, ajouter, modifier, activer/désactiver, ordre).
- Upload photo client + capture WhatsApp (WebP automatique).
- Champ **consentement** obligatoire pour publier (RGPD).
- Aperçu de la note en étoiles.

Routes : `index.php?r=temoignages`, `r=ntemoignage`, `r=mtemoignage&id=`.
Fichiers : `_admin_site/includes/temoignages.php`,
`ajouter_temoignage.php`, `modifier_temoignage.php`,
`fonctions/fction_temoignages.php`.

### 6.3 Front

- Nouveau `type_section` `11` (« Témoignages clients ») et `12` (« Avis WhatsApp »).
- Affichage en carrousel ou grille (via les options du Lot C).
- Étoiles, nom + ville, extrait du message, lien produit éventuel.
- Blocs seedés **inactifs** par défaut.

### 6.4 Module

Déclaré `temoignages` dans `includes/modules.php` (défaut : actif) et seedé par
`2026_12_11_000005_seed_module_temoignages.sql`.

### 6.5 Critères d'acceptation

- [x] Ajout d'un témoignage depuis l'admin en < 2 min.
- [x] Bloc affiché sur l'accueil, responsive.
- [x] Seuls les témoignages `etat = 1` et `consentement = 1` sont publics.
- [x] Module désactivable → bloc masqué (page dédiée non créée).

---

## 7. Lot E — Messages WhatsApp de satisfaction (`P4-15`)

> Afficher des preuves sociales : captures de conversations WhatsApp (numéros
> masqués) ou verbatims.

### 7.1 Principe

Réutiliser la table `temoignages` avec `type = 'whatsapp'` et `capture` rempli.

- Admin : upload de la capture, saisie du verbatim, anonymisation du numéro,
  case de consentement.
- Front : bloc « Avis WhatsApp » (type 12) avec captures en grille/carrousel
  (lightbox au clic) ou citations.
- **Ne jamais publier un numéro de téléphone ou un nom complet sans consentement.**
- Les captures sont des images : WebP + lazy loading.

### 7.2 Critères d'acceptation

- [x] Upload + publication d'une capture.
- [x] Affichage en carrousel, clic → lightbox.
- [x] Données personnelles masquées par défaut (consigne admin + consentement).
- [x] Module `temoignages` désactivable (bloc masqué).

---

## 8. Notes techniques transverses

- **Migrations** : `database/migrations/2026_12_11_000002_add_bloc_options.sql`,
  `..._000003_clean_contact_config.sql`, `..._000004_create_temoignages.sql`,
  `..._000005_seed_module_temoignages.sql`,
  `..._000006_home_blocks_advanced.sql`,
  `..._2026_12_19_000015_homepage_display_settings.sql`,
  `..._2026_12_19_000016_homepage_full_width.sql`. Ne jamais modifier le schéma à l'exécution.
- **Compatibilité** : tout nouveau champ doit avoir une valeur par défaut, le front
  doit fonctionner si la colonne n'existe pas encore (déploiement progressif).
- **Sécurité** : les nouveaux formulaires admin doivent utiliser le CSRF local déjà
  présent dans l'admin ; les uploads doivent être validés (type, taille).
- **Performance** : images en WebP, `loading="lazy"`, pas de requête N+1 dans les blocs.
- **White-label** : aucun nom de marque en dur (`maxsolving`, `offipro`) dans les
  nouveaux blocs.

---

## 9. À ne pas oublier (liste brute)

- [ ] `P0-01` : retirer/protéger les fichiers de debug (`test_contact.php`, etc.).
- [ ] `P0-02` : `display_errors=0` + logs.
- [x] `P1-11` : dédoublonner téléphone / e-mail / adresse dans `site_configuration`.
- [x] `P4-12` : retirer « Contactez-nous » du navbar (footer déjà OK).
- [x] `P4-13` : vraie adresse dans le footer + Google Maps sur la page contact.
- [x] `P4-14` : bloc témoignages clients.
- [x] `P4-15` : bloc messages WhatsApp de satisfaction.
- [x] `P5-10` : options avancées des blocs (v1 : fond, espacement, colonnes, visibilité).
- [x] `P5-12` : nouveaux blocs d'accueil 13–18 (FAQ, onglets, bento, chiffres, marques, countdown).
- [ ] `P5-11` : duplication et réorganisation des blocs avec aperçu.
- [ ] `P3-13` : installateur + presets **après** stabilisation des blocs.

---

## 10. Refonte visuelle et animations de la page d'accueil (19/12/2026)

Objectif : rythmer la page comme les grandes plateformes e-commerce — moins
d'air perdu, blocs enchaînés, plusieurs façons d'afficher les produits, tout
paramétrable depuis l'admin, avec de vraies animations d'apparition.

### 10.1 Réglages globaux (Thème Manager)

Nouvelles colonnes `site_theme` (migration `2026_12_19_000015`) :

- `home_spacing` : `compact` (défaut) | `normal` | `airy` → variable CSS `--hp-section-pad`.
- `home_container` : `boxed` (1240 px) | `wide` (1440 px) | `full` (défaut, 100 %)
  → variable CSS `--hp-container-max` (`none` pour `full`).
- `home_anim` : `slide` (défaut) | `fade` | `zoom` | `none`.
- `home_dividers` : `0` (défaut) | `1` → affiche les séparateurs entre blocs.

### 10.2 Options par bloc (`bloc_accueil.options`)

- `layout` étendu aux produits (type 4) et onglets (type 14) :
  `grid` | `carousel` (flèches + scroll-snap) | `list` (2 colonnes horizontales)
  | `compact` (grille dense) | `spotlight` (1er produit en avant).
- `gap` : `sm` (défaut) | `md` | `lg` (espacement des cartes).
- `padding` : ajout de `xs`.
- `anim` : `inherit` (défaut, suit le thème) | `slide` | `fade` | `zoom` | `none`.

### 10.3 Rendu front

- Espacement vertical compact par défaut, conteneur en pleine largeur par défaut
  (migration `2026_12_19_000016`), alternance de fonds supprimée par défaut
  (chaque bloc choisit son fond via `bg`).
- Carte produit mutualisée (`hp_render_product_card`) pour les blocs Produits.
- Révélation au scroll (`.hp-reveal` + IntersectionObserver), cascade des cartes,
  reflet au survol des cartes, respect de `prefers-reduced-motion`.
- Carrousels produits accessibles (flèches masquées en bout de piste).
- Liens « Voir tout » des blocs Produits branchés sur le lien du bloc (`lienBloc`).

### 10.4 Critères d'acceptation

- [x] `php -l` OK sur les fichiers modifiés.
- [x] `/` 200 sans erreur PHP, cartes produites par le helper mutualisé.
- [x] Admin `bloc_accueil` (`nbloc_accueil`, `mbloc_accueil`) 200 avec nouveaux champs.
- [x] `--hp-section-pad` / `--hp-container-max` émis par `dist/css/theme.php`.
- [x] Migration SQL appliquée et colonnes `site_theme` vérifiées.
- [x] Validation visuelle finale desktop (1920/1440/1024 px), tablette (768 px)
  et mobile (390 px), sans débordement horizontal.
- [x] Mode sombre vérifié (variables de thème inchangées, sections pleine largeur).

---

## 11. Pleine largeur accueil & compatibilité PHP 8.6.1 (19/12/2026)

### 11.1 Page d'accueil pleine largeur

- `home_container = full` mappe désormais sur `max-width: none` (100 % de la
  largeur disponible) ; le conteneur `.hp-container` occupe toute la largeur
  avec les marges internes responsives existantes.
- Valeur par défaut `full` dans `fction_theme.php`, `fction_bloc_accueil.php`,
  `dist/css/theme.php` et le Thème Manager (libellé « Pleine largeur — 100 % »).
- Migration `2026_12_19_000016_homepage_full_width.sql` : colonne par défaut
  `full` et bascule des thèmes existants `wide` → `full` (`boxed` et `wide`
  restent disponibles).
- Le plafond de 920 px de la FAQ d'accueil est supprimé ; les barres de
  confiance s'étendent sur toute la largeur.
- Sur la page d'accueil uniquement (`.page-home`), header (topbar, header,
  navbar) et footer (grille, barre basse) s'alignent sur la pleine largeur ;
  les autres pages conservent leur largeur maximale de 1400 px.
- Correctif mobile footer : les logos de paiement passent à la ligne au lieu de
  déborder sur les petits écrans.

### 11.2 Compatibilité PHP 8.6.1

- Runtime local passé à `php:8.6-apache` (image Docker locale, non versionnée)
  avec extensions `gd`, `mysqli`, `pdo`, `pdo_mysql`, `zip`, `mbstring`.
- Suppression des appels obsolètes/supprimés : `curl_close()`, `imagedestroy()`,
  `utf8_decode()`, `E_STRICT`, cast `(double)` → `(float)`, `fputcsv()` avec
  paramètre `escape` explicite.
- Correction de deux erreurs de parsing préexistantes (`includes/bloc_accueil.php`,
  `_admin_site/includes/topbar.php`) et de warnings PHP 8.6 (`$type_cond_rech`,
  `$type_cond_categ`, accès tableau nul dans `titreCaracteristiques()` et
  filtre équipements admin).
- Validation : `php -l` OK sur 312 fichiers, pages publiques et admin testées en
  200 sous PHP 8.6.1 avec `E_ALL` et journalisation.

### 11.3 Critères d'acceptation

- [x] Sections d'accueil à 100 % de la largeur à 1920, 1440 et 1024 px.
- [x] Aucun débordement horizontal à 768 et 390 px.
- [x] Thème Manager affiche et enregistre `full` par défaut.
- [x] `php -l` et tests runtime PHP 8.6.1 sans warning applicatif.
