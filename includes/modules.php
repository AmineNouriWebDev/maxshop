<?php
/**
 * Gestion des modules optionnels du site.
 *
 * Un module est une fonctionnalité activable/désactivable par site
 * (configurateur caméra, configurateur PC, blog, abonnements…).
 *
 * - Les DÉFINITIONS vivent dans ce fichier (versionnées avec le code).
 * - L'ÉTAT vit dans la table `site_modules` (une ligne par module).
 * - Les modules absents de la table prennent leur valeur par défaut.
 *
 * Utilisation :
 *   module_actif('configurateur_camera')  → bool
 *   module_exiger('configurateur_camera') → 404 si désactivé
 *   modules_tous()                        → définitions + état
 */

if (!function_exists('modules_definitions')) {
    /**
     * Catalogue des modules connus.
     *
     * Clés :
     *   label       Libellé affiché dans l'admin
     *   description Courte description
     *   categorie   Groupe d'affichage (catalogue, marketing, contenu, outils)
     *   defaut      Valeur par défaut pour un nouveau site
     *   ordre       Ordre d'affichage
     *   disponible  false si le module n'est pas encore implémenté côté front
     */
    function modules_definitions(): array
    {
        return [
            'configurateur_camera' => [
                'label'       => 'Configurateur vidéosurveillance',
                'description' => 'Assistant de composition de kits caméras (DVR/NVR, WiFi, photovoltaïque).',
                'categorie'   => 'outils',
                'defaut'      => 0,
                'ordre'       => 10,
                'disponible'  => true,
            ],
            'configurateur_pc' => [
                'label'       => 'Configurateur PC',
                'description' => 'Assistant de composition d\'un PC sur mesure (boîtier, carte mère, CPU, RAM…).',
                'categorie'   => 'outils',
                'defaut'      => 0,
                'ordre'       => 20,
                'disponible'  => true,
            ],
            'diagnostic' => [
                'label'       => 'Diagnostic / demande de devis',
                'description' => 'Parcours de diagnostic technique / besoins client et collecte de demandes (affichable en bloc d\'accueil).',
                'categorie'   => 'outils',
                'defaut'      => 0,
                'ordre'       => 30,
                'disponible'  => true,
            ],
            'abonnements' => [
                'label'       => 'Abonnements',
                'description' => 'Offres récurrentes (IPTV, services, licences…).',
                'categorie'   => 'catalogue',
                'defaut'      => 0,
                'ordre'       => 40,
                'disponible'  => true,
            ],
            'applications' => [
                'label'       => 'Applications',
                'description' => 'Catalogue d\'applications et de logiciels à télécharger.',
                'categorie'   => 'catalogue',
                'defaut'      => 0,
                'ordre'       => 50,
                'disponible'  => true,
            ],
            'blog' => [
                'label'       => 'Blog / actualités',
                'description' => 'Articles, guides et actualités du commerce.',
                'categorie'   => 'contenu',
                'defaut'      => 1,
                'ordre'       => 60,
                'disponible'  => true,
            ],
            'avis_clients' => [
                'label'       => 'Avis clients',
                'description' => 'Affichage et modération des avis sur les produits.',
                'categorie'   => 'marketing',
                'defaut'      => 1,
                'ordre'       => 70,
                'disponible'  => true,
            ],
            'temoignages' => [
                'label'       => 'Témoignages & avis WhatsApp',
                'description' => 'Avis clients mis en avant sur la page d\'accueil, dont captures WhatsApp.',
                'categorie'   => 'marketing',
                'defaut'      => 1,
                'ordre'       => 75,
                'disponible'  => true,
            ],
            'comparateur' => [
                'label'       => 'Comparateur de produits',
                'description' => 'Comparaison côte à côte de plusieurs produits.',
                'categorie'   => 'marketing',
                'defaut'      => 1,
                'ordre'       => 80,
                'disponible'  => true,
            ],
            'promotions' => [
                'label'       => 'Promotions & codes promo',
                'description' => 'Promotions articles, codes de réduction et statistiques.',
                'categorie'   => 'marketing',
                'defaut'      => 1,
                'ordre'       => 90,
                'disponible'  => true,
            ],
            'popups' => [
                'label'       => 'Popups marketing',
                'description' => 'Fenêtres promotionnelles desktop / tablette / mobile.',
                'categorie'   => 'marketing',
                'defaut'      => 1,
                'ordre'       => 100,
                'disponible'  => true,
            ],
            'services' => [
                'label'       => 'Services',
                'description' => 'Pages de services (livraison, installation, support…).',
                'categorie'   => 'contenu',
                'defaut'      => 1,
                'ordre'       => 110,
                'disponible'  => true,
            ],
            'whatsapp' => [
                'label'       => 'Bouton WhatsApp',
                'description' => 'Contact rapide via WhatsApp sur le front.',
                'categorie'   => 'marketing',
                'defaut'      => 1,
                'ordre'       => 120,
                'disponible'  => true,
            ],
        ];
    }

    /** Charge l'état des modules (une seule requête, cache statique). */
    function modules_etats(): array
    {
        static $etats = null;
        if ($etats !== null) {
            return $etats;
        }

        $etats = [];
        global $connexion, $configurateur_actif;
        if ($connexion instanceof mysqli) {
            $res = @mysqli_query($connexion, 'SELECT `code`, `actif`, `config_json` FROM `site_modules`');
            if ($res) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $etats[$row['code']] = [
                        'actif'       => (int) $row['actif'] === 1,
                        'config_json' => $row['config_json'],
                    ];
                }
            }

            // Synchronisation unique des modules désormais prêts (n'écrase jamais les choix admin ultérieurs).
            if (!array_key_exists('__v2_modules_sync', $etats) && $res !== false) {
                $camVal = (isset($configurateur_actif) && (int) $configurateur_actif === 0) ? 0 : 1;
                $seed = [
                    'comparateur'          => 1,
                    'configurateur_pc'     => 1,
                    'diagnostic'           => 1,
                    'configurateur_camera' => $camVal,
                    '__v2_modules_sync'    => 1,
                ];
                foreach ($seed as $scode => $sval) {
                    $stmt = @mysqli_prepare(
                        $connexion,
                        'INSERT INTO `site_modules` (`code`, `actif`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `actif` = VALUES(`actif`)'
                    );
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'si', $scode, $sval);
                        @mysqli_stmt_execute($stmt);
                        mysqli_stmt_close($stmt);
                    }
                    $etats[$scode] = ['actif' => ($sval === 1), 'config_json' => null];
                }
            }
            unset($etats['__v2_modules_sync']);
        }

        return $etats;
    }

    /** Indique si un module est actif pour ce site. */
    function module_actif(string $code): bool
    {
        $definitions = modules_definitions();
        $defaut = isset($definitions[$code]) ? (bool) $definitions[$code]['defaut'] : false;

        $etats = modules_etats();
        if (array_key_exists($code, $etats)) {
            return (bool) $etats[$code]['actif'];
        }

        // Compatibilité transitoire : ancien réglage `configurateur_actif`.
        if ($code === 'configurateur_camera') {
            global $configurateur_actif;
            if (isset($configurateur_actif)) {
                return (int) $configurateur_actif === 1;
            }
        }

        return $defaut;
    }

    /** Renvoie toutes les définitions enrichies de leur état. */
    function modules_tous(): array
    {
        $definitions = modules_definitions();
        $etats = modules_etats();

        foreach ($definitions as $code => &$def) {
            $def['code']  = $code;
            $def['actif'] = array_key_exists($code, $etats)
                ? (bool) $etats[$code]['actif']
                : (bool) $def['defaut'];
        }
        unset($def);

        uasort($definitions, static fn($a, $b) => $a['ordre'] <=> $b['ordre']);
        return $definitions;
    }

    /** Enregistre l'état d'un module (bool). */
    function module_definir(string $code, bool $actif): bool
    {
        global $connexion;
        if (!$connexion instanceof mysqli) {
            return false;
        }
        if (!array_key_exists($code, modules_definitions())) {
            return false;
        }
        $stmt = mysqli_prepare(
            $connexion,
            'INSERT INTO `site_modules` (`code`, `actif`) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE `actif` = VALUES(`actif`)'
        );
        if (!$stmt) {
            return false;
        }
        $v = $actif ? 1 : 0;
        mysqli_stmt_bind_param($stmt, 'si', $code, $v);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return (bool) $ok;
    }

    /** Réinitialise tous les modules à leurs valeurs par défaut. */
    function modules_reinitialiser(): void
    {
        foreach (modules_definitions() as $code => $def) {
            module_definir($code, (bool) $def['defaut']);
        }
    }

    /**
     * Coupe l'accès à une page si le module n'est pas actif.
     * Affiche une 404 minimale (sans recharger include.php ni fuiter d'info).
     */
    function module_exiger(string $code): void
    {
        if (module_actif($code)) {
            return;
        }

        http_response_code(404);
        header('Content-Type: text/html; charset=UTF-8');

        global $chemin_absolu, $nom_site;
        $base = isset($chemin_absolu) ? rtrim($chemin_absolu, '/') . '/' : '/';
        $site = isset($nom_site) && $nom_site !== '' ? $nom_site : 'Boutique en ligne';

        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<meta name="robots" content="noindex">'
            . '<title>Page introuvable — ' . htmlspecialchars($site, ENT_QUOTES, 'UTF-8') . '</title>'
            . '<style>body{font-family:system-ui,sans-serif;display:flex;min-height:100vh;'
            . 'align-items:center;justify-content:center;margin:0;background:#f8fafc;color:#0f172a}'
            . 'main{text-align:center;padding:2rem}h1{font-size:4rem;margin:0 0 .5rem;color:#6366f1}'
            . 'p{color:#475569;margin:.5rem 0 1.5rem}a{display:inline-block;padding:.7rem 1.4rem;'
            . 'border-radius:999px;background:#6366f1;color:#fff;text-decoration:none;font-weight:600}'
            . '</style></head><body><main><h1>404</h1>'
            . '<p>Cette page n\'est pas disponible pour ce site.</p>'
            . '<a href="' . htmlspecialchars($base, ENT_QUOTES, 'UTF-8') . '">Retour à l\'accueil</a>'
            . '</main></body></html>';
        exit;
    }
}
