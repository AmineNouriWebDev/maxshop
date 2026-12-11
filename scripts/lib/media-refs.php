<?php
/**
 * scripts/lib/media-refs.php
 *
 * Collecte des références de médias utilisées par la base et le code.
 * Utilisé par scripts/media-audit.php et scripts/catalog-slim.php.
 */

if (!function_exists('media_add_ref')) {
    /**
     * Enregistre une référence de média dans le tableau $refs.
     * Ignore les URLs externes, icônes FontAwesome et couleurs CSS.
     */
    function media_add_ref(array &$refs, string $raw, string $source): void
    {
        $raw = trim($raw);
        if ($raw === '') {
            return;
        }
        if (preg_match('~^https?://~i', $raw)) {
            return;
        }
        if (preg_match('~^fa[ -]~i', $raw)) {
            return;
        }
        if (preg_match('~^(#|rgb|hsl|var\()~i', $raw)) {
            return;
        }

        $path = preg_replace('~[?#].*$~', '', $raw);
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('~^\./~', '', $path);

        $parts = explode('/media/', $path);
        if (count($parts) === 2) {
            $path = $parts[1];
        } elseif (str_starts_with($path, 'media/')) {
            $path = substr($path, 6);
        } elseif (str_starts_with($path, '/')) {
            $path = ltrim($path, '/');
        } elseif (str_contains($path, '/')) {
            $path = basename($path);
        }

        $base = basename($path);
        if ($base === '' || $base === '.' || $base === '..') {
            return;
        }

        $refs['by_basename'][$base] = ($refs['by_basename'][$base] ?? 0) + 1;
        $refs['by_path'][$path] = ($refs['by_path'][$path] ?? 0) + 1;
        $refs['by_basename_source'][$base] = $source;
    }

    /** Colonnes connues comme référençant un fichier média. */
    function media_image_columns(): array
    {
        return [
            'site_configuration'      => ['logo', 'favicon'],
            'categories_blog'         => ['image'],
            'marques'                 => ['photo'],
            'sliders'                 => ['photo', 'photo_mobile', 'photo_tablet'],
            'site_popups'             => ['image_desktop', 'image_tablet', 'image_mobile'],
            'moyens_paiement'         => ['url'],
            'catalogue'               => ['file'],
            'diagnostic_options'      => ['icone'],
            'produits_badges'         => ['icone'],
            'services'                => ['photo'],
            'applications'            => ['image', 'file'],
            'articles'                => ['photo'],
            'equipements'             => ['photo'],
            'icones'                  => ['photo'],
            'partenaires'             => ['photo'],
            'conf_kits'               => ['photo'],
            'fichestechniques'        => ['fiche'],
            'produits'                => ['photo'],
            'images_produit'          => ['image'],
            'produit_images'          => ['image_path'],
            'produit_images_couleurs' => ['image_path'],
            'imagessupplimentaires'   => ['image'],
            'abonnements'             => ['photo'],
            'activites'               => ['image'],
            'evenements'              => ['photo'],
            'inventaires'             => ['image'],
            'site_menu'               => ['image'],
            'bloc_accueil'            => ['image', 'photo'],
            'liste_section_content'   => ['photo', 'photo_mobile', 'photo_tablet'],
            'produits_crawl'          => ['photo_locale'],
            'social_network'          => ['image'],
        ];
    }

    /**
     * Scanne les colonnes image explicites + les colonnes texte (HTML/JSON)
     * + les fichiers de code, et renvoie les références trouvées.
     */
    function media_collect_refs(mysqli $db, string $dbName, string $root, array $ignoreTables = []): array
    {
        $refs = ['by_basename' => [], 'by_path' => [], 'by_basename_source' => []];
        $stats = [
            'columns_scanned' => 0,
            'values_scanned' => 0,
            'text_columns_scanned' => 0,
            'text_values_scanned' => 0,
            'code_files_scanned' => 0,
        ];

        // 1) Colonnes image explicites
        foreach (media_image_columns() as $table => $columns) {
            if (in_array($table, $ignoreTables, true)) {
                continue;
            }
            foreach ($columns as $column) {
                $check = $db->query("SHOW COLUMNS FROM `$table` LIKE '" . $db->real_escape_string($column) . "'");
                if (!$check || $check->num_rows === 0) {
                    continue;
                }
                $stats['columns_scanned']++;
                $res = $db->query("SELECT DISTINCT `$column` AS v FROM `$table` WHERE `$column` IS NOT NULL AND `$column` <> ''");
                if (!$res) {
                    continue;
                }
                while ($row = $res->fetch_assoc()) {
                    $stats['values_scanned']++;
                    media_add_ref($refs, (string) $row['v'], "$table.$column");
                }
            }
        }

        // 2) Contenus texte (HTML/CSS/JSON) pouvant pointer vers un média
        $cols = $db->query(
            "SELECT table_name, column_name
             FROM information_schema.columns
             WHERE table_schema = '" . $db->real_escape_string($dbName) . "'
               AND data_type IN ('text','mediumtext','longtext','varchar')
             ORDER BY table_name, ordinal_position"
        );
        if ($cols) {
            $imageColumns = media_image_columns();
            while ($c = $cols->fetch_assoc()) {
                $table = $c['table_name'];
                $column = $c['column_name'];
                if (in_array($table, $ignoreTables, true)) {
                    continue;
                }
                if (isset($imageColumns[$table]) && in_array($column, $imageColumns[$table], true)) {
                    continue;
                }

                $stats['text_columns_scanned']++;
                $res = $db->query("SELECT `$column` AS v FROM `$table` WHERE `$column` IS NOT NULL AND `$column` <> ''");
                if (!$res) {
                    continue;
                }
                while ($row = $res->fetch_assoc()) {
                    $value = (string) $row['v'];
                    if (strlen($value) < 4) {
                        continue;
                    }
                    if (!preg_match('~\.(jpe?g|png|webp|gif|svg|pdf|jfif)~i', $value)) {
                        continue;
                    }
                    $stats['text_values_scanned']++;
                    if (preg_match_all('~[^\s"\'<>]+\.(?:jpe?g|png|webp|gif|svg|pdf|jfif)~i', $value, $m)) {
                        foreach ($m[0] as $match) {
                            media_add_ref($refs, (string) $match, "$table.$column");
                        }
                    }
                }
            }
        }

        // 3) Références codées en dur (PHP/JS/CSS/HTML/JSON)
        $codeExclude = ['/node_modules/', '/.git/', '/media/', '/ckfinder/', '/vendor/', '/assets/plugins/', '/dist/bootstrap-4.0.0/', '/dist/fontawesome', '/dist/font-awesome', '/dist/js/vendor/', '/docs/', '/storage/'];
        $codeExt = ['php', 'js', 'css', 'html', 'json', 'webmanifest', 'htaccess'];
        $itCode = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($itCode as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $path = str_replace('\\', '/', $file->getPathname());
            $skip = false;
            foreach ($codeExclude as $ex) {
                if (str_contains($path, $ex)) {
                    $skip = true;
                    break;
                }
            }
            if ($skip) {
                continue;
            }
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, $codeExt, true)) {
                continue;
            }
            $content = @file_get_contents($path);
            if ($content === false || strlen($content) < 4) {
                continue;
            }
            if (!preg_match('~\.(jpe?g|png|webp|gif|svg|pdf|jfif)~i', $content)) {
                continue;
            }
            $stats['code_files_scanned']++;
            if (preg_match_all('~[^\s"\'<>]+\.(?:jpe?g|png|webp|gif|svg|pdf|jfif)~i', $content, $m)) {
                foreach ($m[0] as $match) {
                    media_add_ref($refs, (string) $match, 'code:' . ltrim(str_replace($root, '', $path), '/'));
                }
            }
        }

        return ['refs' => $refs, 'stats' => $stats];
    }

    /**
     * Références média appartenant à une liste d'identifiants produits.
     * Renvoie [basename => chemin relatif dans media/].
     */
    function media_product_refs(mysqli $db, array $ids, string $mediaRoot): array
    {
        $out = [];
        if (empty($ids)) {
            return $out;
        }
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $in = implode(',', $ids);

        $queries = [
            "SELECT photo AS f FROM produits WHERE id IN ($in) AND photo <> ''",
            "SELECT image AS f FROM images_produit WHERE id_produit IN ($in) AND image <> ''",
            "SELECT image_path AS f FROM produit_images WHERE idproduit IN ($in) AND image_path <> ''",
            "SELECT image_path AS f FROM produit_images_couleurs WHERE idproduit IN ($in) AND image_path <> ''",
            "SELECT image AS f FROM imagessupplimentaires WHERE idproduit IN ($in) AND image <> ''",
        ];
        foreach ($queries as $sql) {
            $res = $db->query($sql);
            if (!$res) {
                continue;
            }
            while ($row = $res->fetch_assoc()) {
                $f = trim((string) $row['f']);
                if ($f === '') {
                    continue;
                }
                $base = basename(str_replace('\\', '/', $f));
                $relative = str_replace('\\', '/', $f);
                if (str_contains($relative, '/media/')) {
                    $relative = explode('/media/', $relative)[1];
                } elseif (str_starts_with($relative, 'media/')) {
                    $relative = substr($relative, 6);
                } elseif (str_contains($relative, '/')) {
                    $relative = $base;
                } else {
                    // La plupart des visuels produits sont stockés dans media/products/
                    $relative = 'products/' . $base;
                }
                $out[$base] = $relative;
            }
        }

        // Fiches techniques PDF liées aux produits
        $res = $db->query("SELECT fiche AS f FROM fichestechniques WHERE idproduit IN ($in) AND fiche <> ''");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $base = basename(str_replace('\\', '/', (string) $row['f']));
                $out[$base] = 'fiches_techniques/' . $base;
            }
        }

        return $out;
    }

    /** Liste des tables satellites d'un produit (pour l'archivage/suppression). */
    function media_product_tables(): array
    {
        return [
            'images_produit'          => 'id_produit',
            'produit_images'          => 'idproduit',
            'produit_images_couleurs' => 'idproduit',
            'produit_variations'      => 'idproduit',
            'produit_couleurs'        => 'idproduit',
            'imagessupplimentaires'   => 'idproduit',
            'fichestechniques'        => 'idproduit',
            'caracteristique_prod'    => 'idproduit',
            'avis_produits'           => 'id_produit',
            'produits_badges'         => 'id_produit',
            'facilte_paiement'        => 'idproduit',
            'inventaires'             => 'id_produit',
            'produits_redirects'      => 'id_produit',
            'liste_produits'          => 'idproduit',
            'produits_similaire'      => 'id_produit',
        ];
    }
}
