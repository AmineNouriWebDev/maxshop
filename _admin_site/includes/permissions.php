<?php
/**
 * Permissions d'administration (délégation par le super admin).
 *
 * Le super admin a tous les droits. Un admin standard ne voit et n'exécute
 * que les écrans "métier" + les permissions que le super admin lui a
 * explicitement accordées.
 *
 * Ce fichier reste volontairement simple (colonne JSON `editor.permissions`)
 * en attendant la migration RBAC complète (P2-01 / P2-02).
 */

if (!function_exists('admin_permission_catalog')) {
    /**
     * Catalogue central des capacités réservées / délégables.
     * Clé => [label, group, description, routes]
     */
    function admin_permission_catalog()
    {
        return [
            // ── Système ─────────────────────────────────────────────
            'systeme.theme' => [
                'label'       => 'Thème & apparence',
                'group'       => 'Système',
                'description' => 'Modifier les couleurs, la typographie et l’identité visuelle du site.',
                'routes'      => ['theme'],
            ],
            'systeme.modules' => [
                'label'       => 'Modules du site',
                'group'       => 'Système',
                'description' => 'Activer ou désactiver les modules optionnels (configurateurs, blog, etc.).',
                'routes'      => ['modules'],
            ],
            'systeme.setting' => [
                'label'       => 'Configuration générale',
                'group'       => 'Système',
                'description' => 'Coordonnées, paiement, SEO de base et paramètres sensibles du site.',
                'routes'      => ['setting'],
            ],
            'systeme.admins' => [
                'label'       => 'Administrateurs',
                'group'       => 'Système',
                'description' => 'Créer, modifier et supprimer les comptes administrateurs.',
                'routes'      => ['admins', 'nadmin', 'madmin'],
            ],
            'systeme.social' => [
                'label'       => 'Réseaux sociaux',
                'group'       => 'Système',
                'description' => 'Gérer les liens de réseaux sociaux affichés sur le site.',
                'routes'      => ['social_network', 'nsocial_network', 'msocial_network'],
            ],
            'systeme.emails' => [
                'label'       => 'Modèles d’e-mail',
                'group'       => 'Système',
                'description' => 'Modifier les e-mails transactionnels envoyés aux clients.',
                'routes'      => ['templatesemail', 'mtemplatesemail'],
            ],
            'systeme.seo' => [
                'label'       => 'Optimisation SEO',
                'group'       => 'Système',
                'description' => 'Paramètres SEO globaux, sitemap et métadonnées.',
                'routes'      => ['optimisationSeo'],
            ],
            'systeme.observabilite' => [
                'label'       => 'Recherches & pages 404',
                'group'       => 'Système',
                'description' => 'Consulter les recherches internes et les pages introuvables.',
                'routes'      => ['recherches', 'pagesIntrouvables'],
            ],

            // ── Structure ───────────────────────────────────────────
            'structure.types_blocs' => [
                'label'       => 'Types de blocs',
                'group'       => 'Structure',
                'description' => 'Gérer la liste des types de blocs d’accueil disponibles.',
                'routes'      => ['listeSection', 'mlisteSection', 'nlisteSection'],
            ],
            'structure.icones' => [
                'label'       => 'Bibliothèque d’icônes',
                'group'       => 'Structure',
                'description' => 'Gérer les icônes réutilisables du site.',
                'routes'      => ['icones', 'micones', 'nicones'],
            ],
            'structure.applications' => [
                'label'       => 'Applications',
                'group'       => 'Structure',
                'description' => 'Gérer les applications / univers éditoriaux.',
                'routes'      => ['applications', 'mapplications', 'napplications'],
            ],
            'structure.caracteristiques' => [
                'label'       => 'Caractéristiques produit',
                'group'       => 'Structure',
                'description' => 'Gérer les caractéristiques et leurs valeurs.',
                'routes'      => ['caracteristiques', 'valeurcaracteristiques', 'ncaracteristiques', 'mcaracteristiques'],
            ],
            'structure.points_forts' => [
                'label'       => 'Points forts produit',
                'group'       => 'Structure',
                'description' => 'Gérer les points forts affichés sur les fiches produit.',
                'routes'      => ['points_forts', 'npointfort', 'mpointfort'],
            ],
            'structure.fiches' => [
                'label'       => 'Fiches techniques',
                'group'       => 'Structure',
                'description' => 'Gérer la structure des fiches techniques.',
                'routes'      => ['fichesTechniques'],
            ],
            'catalogue.configurateur' => [
                'label'       => 'Kits configurateur',
                'group'       => 'Structure',
                'description' => 'Gérer les kits du configurateur PC / caméra.',
                'routes'      => ['configurateur', 'nconfigurateur', 'mconfigurateur'],
            ],

            // ── Ventes ──────────────────────────────────────────────
            'ventes.etats' => [
                'label'       => 'États des commandes',
                'group'       => 'Ventes',
                'description' => 'Paramétrer le workflow des états de commande.',
                'routes'      => ['etat_commandes', 'netatcommande', 'metatcommande'],
            ],
            'ventes.paiement' => [
                'label'       => 'Moyens de paiement',
                'group'       => 'Ventes',
                'description' => 'Gérer les moyens de paiement et la facilité de paiement.',
                'routes'      => ['moyens_paiement', 'nmoyenpaiement', 'mmoyenpaiement', 'facilitePaiement'],
            ],
        ];
    }
}

if (!function_exists('admin_permission_keys')) {
    function admin_permission_keys()
    {
        return array_keys(admin_permission_catalog());
    }
}

if (!function_exists('admin_permission_groups')) {
    /**
     * Regroupe le catalogue par groupe pour l'affichage du formulaire.
     */
    function admin_permission_groups()
    {
        $groups = [];
        foreach (admin_permission_catalog() as $key => $meta) {
            $groups[$meta['group']][$key] = $meta;
        }
        return $groups;
    }
}

if (!function_exists('admin_current_id')) {
    function admin_current_id()
    {
        return intval($_SESSION['editor_id'] ?? 0);
    }
}

if (!function_exists('admin_row')) {
    /**
     * Récupère un compte admin (avec cache mémoire).
     */
    function admin_row($id = null)
    {
        static $cache = [];
        $id = $id === null ? admin_current_id() : intval($id);
        if ($id <= 0) {
            return null;
        }
        if (!array_key_exists($id, $cache)) {
            $res = executeRequete("SELECT * FROM `editor` WHERE `editor_id` = '" . $id . "' LIMIT 1");
            $cache[$id] = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : null;
        }
        return $cache[$id];
    }
}

if (!function_exists('admin_is_super')) {
    function admin_is_super($id = null)
    {
        $row = admin_row($id);
        if (!$row) {
            return false;
        }
        return (string) ($row['editor_group'] ?? '') === 'super_admin';
    }
}

if (!function_exists('admin_permissions')) {
    /**
     * Liste blanche des permissions accordées à un compte.
     */
    function admin_permissions($id = null)
    {
        $row = admin_row($id);
        if (!$row) {
            return [];
        }
        $raw = trim((string) ($row['permissions'] ?? ''));
        if ($raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        return array_values(array_intersect(admin_permission_keys(), array_map('strval', $decoded)));
    }
}

if (!function_exists('admin_can')) {
    /**
     * Vrai si le compte courant (ou $id) possède la permission.
     * Le super admin possède tout.
     */
    function admin_can($permission, $id = null)
    {
        if (admin_is_super($id)) {
            return true;
        }
        return in_array((string) $permission, admin_permissions($id), true);
    }
}

if (!function_exists('admin_can_any')) {
    function admin_can_any(array $permissions, $id = null)
    {
        foreach ($permissions as $permission) {
            if (admin_can($permission, $id)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('admin_normalize_permissions')) {
    /**
     * Nettoie une liste de permissions reçue d'un formulaire.
     */
    function admin_normalize_permissions($raw)
    {
        if (!is_array($raw)) {
            return [];
        }
        $raw = array_map('strval', $raw);
        return array_values(array_unique(array_intersect(admin_permission_keys(), $raw)));
    }
}

if (!function_exists('admin_permissions_from_post')) {
    function admin_permissions_from_post()
    {
        return admin_normalize_permissions($_POST['permissions'] ?? []);
    }
}

if (!function_exists('admin_role_from_post')) {
    /**
     * Rôle demandé, limité aux deux rôles back-office.
     */
    function admin_role_from_post()
    {
        $role = (string) ($_POST['editor_role'] ?? 'admin');
        return in_array($role, ['admin', 'super_admin'], true) ? $role : 'admin';
    }
}

if (!function_exists('admin_require')) {
    /**
     * Garde de route : bloque l'accès si la permission manque.
     */
    function admin_require($permission)
    {
        if (admin_can($permission)) {
            return true;
        }

        http_response_code(403);
        if (function_exists('phpToastRedirect')) {
            phpToastRedirect(
                "Accès refusé : cette section est réservée au super administrateur.",
                'index.php',
                'error'
            );
        }
        echo "Accès refusé.";
        exit;
    }
}
