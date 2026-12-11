# Modules optionnels et presets métier

**Date :** 11 décembre 2026
**Statut :** en place (socle), installateur à brancher en phase 3.

---

## 1. Pourquoi des modules ?

L'application est née pour une boutique high-tech (IPTV, caméras, PC).
Pour l'adapter à **tout type de commerce**, on ne supprime pas le code : on rend
les fonctionnalités **optionnelles**.

Un module est une fonctionnalité activable site par site :

- configurateur vidéosurveillance,
- configurateur PC,
- diagnostic / devis,
- abonnements,
- applications,
- blog,
- avis clients,
- comparateur,
- promotions,
- popups,
- services,
- WhatsApp.

Le super admin choisit les modules à l'installation, puis peut les ajuster
depuis l'admin. Un module désactivé renvoie une **404 propre** et disparaît du
sitemap et des menus.

---

## 2. Fonctionnement technique

### Table `site_modules`

```sql
CREATE TABLE site_modules (
  code        VARCHAR(64) PRIMARY KEY,
  actif       TINYINT(1) NOT NULL DEFAULT 0,
  config_json JSON NULL,
  updated_at  TIMESTAMP
) ENGINE=InnoDB;
```

Migration : `database/migrations/2026_12_11_000001_create_site_modules.sql`.

### Définitions dans le code

Fichier : `includes/modules.php`.

Chaque module déclare :

```php
'configurateur_camera' => [
    'label'       => 'Configurateur vidéosurveillance',
    'description' => '…',
    'categorie'   => 'outils',
    'defaut'      => 0,
    'ordre'       => 10,
    'disponible'  => true,
],
```

La base ne stocke que l'**état**. Les libellés et valeurs par défaut restent
versionnés avec le code.

### API

```php
module_actif('configurateur_camera'); // bool
module_exiger('configurateur_camera'); // 404 si inactif
modules_tous();                        // définitions + état
module_definir('blog', true);          // écriture (requête préparée)
modules_reinitialiser();               // retour aux défauts
```

### Où c'est branché aujourd'hui

| Endroit | Comportement |
|---|---|
| `configurateur-camera.php` | `module_exiger('configurateur_camera')` |
| `applications.php` | `module_exiger('applications')` |
| `includes/header-tw.php` | liens configurateur conditionnés (desktop + mobile) |
| `includes/contenu-home-tw.php` | blocs témoignages (types 11/12) masqués si `temoignages` inactif |
| `generate_sitemap.php` | pages statiques conditionnées |
| Admin → Paramètres → Modules du site | activation / désactivation |

> Les liens du header pointaient vers `diagnostic-securite/` (page inexistante).
> Ils pointent désormais vers `configurateur-camera/` quand le module est actif.

---

## 3. Ajouter un nouveau module

1. **Déclarer** le module dans `modules_definitions()` (`includes/modules.php`).
2. **Protéger** la page ou l'action concernée :

   ```php
   include("include.php");
   module_exiger('mon_module');
   ```

3. **Conditionner** les liens/menus avec `module_actif('mon_module')`.
4. Ajouter la ligne dans la migration de seed si le module doit exister pour
   les installations existantes.
5. Tester :

   ```bash
   curl -s -o /dev/null -w '%{http_code}\n' http://localhost:8083/ma-page
   # module actif   → 200
   # module inactif → 404
   ```

---

## 4. Presets métier

Fichier : `config/presets.php`.

Chaque preset décrit :

- un libellé et une description,
- un thème indicatif,
- les modules activés par défaut,
- une arborescence de catégories suggérée.

Presets disponibles :

| Code | Usage |
|---|---|
| `high_tech` | High-tech, téléphonie, TV, informatique |
| `mode` | Vêtements, chaussures, accessoires |
| `maison_deco` | Meubles, décoration, jardin |
| `beaute` | Soins, maquillage, parfums |
| `alimentation` | Épicerie, produits frais, bio |
| `services` | Prestations, devis, formations |
| `generic` | Base neutre |

### Utilisation prévue (phase 3)

L'installateur demandera :

1. le type de commerce (preset),
2. les modules à activer,
3. les catégories à créer.

Puis il appliquera :

```php
$presets = require __DIR__ . '/config/presets.php';
$preset  = $presets[$_POST['preset']] ?? $presets['generic'];

foreach ($preset['modules'] as $code => $actif) {
    module_definir($code, (bool) $actif);
}
// création des catégories à partir de $preset['categories']
```

---

## 5. Ce qui reste à faire

- [ ] Utiliser les presets dans l'installateur (phase 3).
- [ ] Construire la page **configurateur PC** (module déclaré, page absente).
- [ ] Construire le parcours **diagnostic** côté front.
- [ ] Construire le **comparateur**.
- [ ] Conditionner `abonnements.php`, le blog, les avis et les popups.
- [ ] Restreindre la page Modules au rôle `super_admin` (phase 2).
- [ ] Ajouter les modules au profil de site exportable (JSON).

---

## 6. Vérifications effectuées

```text
GET /configurateur-camera  module actif   → 200
GET /configurateur-camera  module inactif → 404
GET /applications          module inactif → 404
GET /                     → 200, aucun lien configurateur
sitemap.xml               → aucune entrée configurateur/applications
Admin ?r=modules          → rendu 12 modules, enregistrement OK
```
