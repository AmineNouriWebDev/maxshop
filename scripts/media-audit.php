<?php
/**
 * scripts/media-audit.php — Audit des médias référencés vs orphelins
 *
 * Usage (dans le conteneur) :
 *   docker exec maxshop_app php /var/www/html/scripts/media-audit.php
 *   docker exec maxshop_app php /var/www/html/scripts/media-audit.php --json
 *   docker exec maxshop_app php /var/www/html/scripts/media-audit.php --ignore-tables=produits_crawl
 *   docker exec maxshop_app php /var/www/html/scripts/media-audit.php --apply
 *
 * Par défaut : DRY-RUN (aucune suppression).
 * --apply : déplace les orphelins dans storage/media-archive/<date>/ puis les supprime.
 *
 * Sécurité :
 *   - Ne supprime que les fichiers dont le nom n'apparaît dans AUCUNE colonne
 *     image ni dans aucun contenu texte de la base.
 *   - Crée un manifeste CSV + une archive avant suppression.
 */

declare(strict_types=1);

require __DIR__ . '/../env.php';

$root = dirname(__DIR__);
$mediaRoot = $root . '/media';

$options = getopt('', ['json', 'apply', 'ignore-tables::', 'archive-dir::', 'help']);
if (isset($options['help'])) {
    fwrite(STDOUT, "Options : --json --apply --ignore-tables=t1,t2 --archive-dir=/tmp/...\n");
    exit(0);
}
$jsonOutput = isset($options['json']);
$apply = isset($options['apply']);
$ignoreTables = [];
if (!empty($options['ignore-tables'])) {
    $ignoreTables = array_filter(array_map('trim', explode(',', (string)$options['ignore-tables'])));
}
$archiveDir = $options['archive-dir'] ?? ($root . '/storage/media-archive/' . date('Y-m-d_H-i-s'));

$host = $conn_env['serveur'] ?? 'base_de_donnees';
$user = $conn_env['user_bdd'] ?? 'root';
$pass = $conn_env['user_pass'] ?? 'root';
$name = $conn_env['name_bdd'] ?? 'maxshop_db';

$db = @new mysqli($host, $user, $pass, $name);
if ($db->connect_error) {
    fwrite(STDERR, "Connexion impossible : {$db->connect_error}\n");
    exit(1);
}
$db->set_charset('utf8mb4');

// Colonnes explicitement connues comme référençant un fichier.
$imageColumns = [
    'site_configuration'       => ['logo', 'favicon'],
    'categories_blog'          => ['image'],
    'marques'                  => ['photo'],
    'sliders'                  => ['photo', 'photo_mobile', 'photo_tablet'],
    'site_popups'              => ['image_desktop', 'image_tablet', 'image_mobile'],
    'moyens_paiement'          => ['url'],
    'catalogue'                => ['file'],
    'diagnostic_options'       => ['icone'],
    'produits_badges'          => ['icone'],
    'services'                 => ['photo'],
    'applications'             => ['image', 'file'],
    'articles'                 => ['photo'],
    'equipements'              => ['photo'],
    'icones'                   => ['photo'],
    'partenaires'              => ['photo'],
    'conf_kits'                => ['photo'],
    'fichestechniques'         => ['fiche'],
    'produits'                 => ['photo'],
    'images_produit'           => ['image'],
    'produit_images'           => ['image_path'],
    'produit_images_couleurs'  => ['image_path'],
    'imagessupplimentaires'    => ['image'],
    'abonnements'              => ['photo'],
    'activites'                => ['image'],
    'evenements'               => ['photo'],
    'inventaires'              => ['image'],
    'site_menu'                => ['image'],
    'bloc_accueil'             => ['image', 'photo'],
    'liste_section_content'    => ['photo', 'photo_mobile', 'photo_tablet'],
    'produits_crawl'           => ['photo_locale'],
    'social_network'           => ['image'],
];

/** Ajoute une référence (chemin complet + basename). */
function addRef(array &$refs, string $raw, string $source): void
{
    $raw = trim($raw);
    if ($raw === '') return;
    if (preg_match('~^https?://~i', $raw)) return;           // URL externe
    if (preg_match('~^fa[ -]~i', $raw)) return;              // icône FontAwesome
    if (preg_match('~^(#|rgb|hsl|var\()~i', $raw)) return;   // couleur CSS

    $path = $raw;
    $path = preg_replace('~[?#].*$~', '', $path);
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
        // ex. webp_image/... ou chemin absolu : on garde le basename
        $path = basename($path);
    }

    $base = basename($path);
    if ($base === '' || $base === '.' || $base === '..') return;

    $refs['by_basename'][$base] = ($refs['by_basename'][$base] ?? 0) + 1;
    $refs['by_path'][$path] = ($refs['by_path'][$path] ?? 0) + 1;
    $refs['by_basename_source'][$base] = $source;
}

$refs = ['by_basename' => [], 'by_path' => [], 'by_basename_source' => []];
$stats = ['columns_scanned' => 0, 'values_scanned' => 0, 'text_columns_scanned' => 0, 'text_values_scanned' => 0];

// 1) Colonnes image explicites
foreach ($imageColumns as $table => $columns) {
    if (in_array($table, $ignoreTables, true)) continue;
    foreach ($columns as $column) {
        $check = $db->query("SHOW COLUMNS FROM `$table` LIKE '" . $db->real_escape_string($column) . "'");
        if (!$check || $check->num_rows === 0) continue;
        $stats['columns_scanned']++;
        $res = $db->query("SELECT DISTINCT `$column` AS v FROM `$table` WHERE `$column` IS NOT NULL AND `$column` <> ''");
        if (!$res) continue;
        while ($row = $res->fetch_assoc()) {
            $stats['values_scanned']++;
            addRef($refs, (string)$row['v'], "$table.$column");
        }
    }
}

// 2) Contenus texte (HTML/CSS/JSON) qui peuvent pointer vers un média
$textTypes = ['text', 'mediumtext', 'longtext', 'varchar'];
$cols = $db->query(
    "SELECT table_name, column_name, data_type
     FROM information_schema.columns
     WHERE table_schema = '" . $db->real_escape_string($name) . "'
       AND data_type IN ('text','mediumtext','longtext','varchar')
     ORDER BY table_name, ordinal_position"
);
if ($cols) {
    while ($c = $cols->fetch_assoc()) {
        $table = $c['table_name'];
        $column = $c['column_name'];
        if (in_array($table, $ignoreTables, true)) continue;
        // Évite de rescanner les colonnes déjà traitées
        if (isset($imageColumns[$table]) && in_array($column, $imageColumns[$table], true)) continue;

        $stats['text_columns_scanned']++;
        $res = $db->query("SELECT `$column` AS v FROM `$table` WHERE `$column` IS NOT NULL AND `$column` <> ''");
        if (!$res) continue;
        while ($row = $res->fetch_assoc()) {
            $value = (string)$row['v'];
            if (strlen($value) < 4) continue;
            // Filtre rapide : ne traite que les valeurs contenant une extension plausible
            if (!preg_match('~\.(jpe?g|png|webp|gif|svg|pdf|jfif)~i', $value)) continue;
            $stats['text_values_scanned']++;
            if (preg_match_all('~[^\s"\'<>]+\.(?:jpe?g|png|webp|gif|svg|pdf|jfif)~i', $value, $m)) {
                foreach ($m[0] as $match) {
                    addRef($refs, (string)$match, "$table.$column");
                }
            }
        }
    }
}

// 2 bis) Références codées en dur dans le code (PHP/JS/CSS/HTML/JSON)
// Protège les fichiers utilisés hors base (logos de paiement, icônes, etc.).
$codeExclude = ['/node_modules/', '/.git/', '/media/', '/ckfinder/', '/vendor/', '/assets/plugins/', '/dist/bootstrap-4.0.0/', '/dist/fontawesome', '/dist/font-awesome', '/dist/js/vendor/', '/docs/'];
$codeExt = ['php', 'js', 'css', 'html', 'json', 'webmanifest', 'htaccess'];
$codeFilesScanned = 0;
$itCode = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);
foreach ($itCode as $file) {
    if (!$file->isFile()) continue;
    $path = str_replace('\\', '/', $file->getPathname());
    $skip = false;
    foreach ($codeExclude as $ex) {
        if (str_contains($path, $ex)) { $skip = true; break; }
    }
    if ($skip) continue;
    $ext = strtolower($file->getExtension());
    if (!in_array($ext, $codeExt, true)) continue;
    $content = @file_get_contents($path);
    if ($content === false || strlen($content) < 4) continue;
    if (!preg_match('~\.(jpe?g|png|webp|gif|svg|pdf|jfif)~i', $content)) continue;
    $codeFilesScanned++;
    if (preg_match_all('~[^\s"\'<>]+\.(?:jpe?g|png|webp|gif|svg|pdf|jfif)~i', $content, $m)) {
        foreach ($m[0] as $match) {
            addRef($refs, (string)$match, 'code:' . ltrim(str_replace($root, '', $path), '/'));
        }
    }
}

// 3) Parcours du dossier media
$files = [];
$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($mediaRoot, FilesystemIterator::SKIP_DOTS)
);
foreach ($it as $file) {
    if (!$file->isFile()) continue;
    $abs = $file->getPathname();
    $rel = ltrim(str_replace($mediaRoot, '', $abs), '/');
    $base = $file->getBasename();
    $files[] = [
        'rel' => $rel,
        'base' => $base,
        'size' => $file->getSize(),
    ];
}

// 4) Classement référencé / orphelin
$byDir = [];
$orphans = [];
$referenced = 0;
$orphanSize = 0;
$refSize = 0;

foreach ($files as $f) {
    $isRef = isset($refs['by_basename'][$f['base']]) || isset($refs['by_path'][$f['rel']]);
    $dir = explode('/', $f['rel'])[0] ?: '(racine)';
    if (!isset($byDir[$dir])) {
        $byDir[$dir] = ['files' => 0, 'size' => 0, 'orphans' => 0, 'orphan_size' => 0, 'ref' => 0, 'ref_size' => 0];
    }
    $byDir[$dir]['files']++;
    $byDir[$dir]['size'] += $f['size'];
    if ($isRef) {
        $referenced++;
        $refSize += $f['size'];
        $byDir[$dir]['ref']++;
        $byDir[$dir]['ref_size'] += $f['size'];
    } else {
        $orphans[] = $f;
        $orphanSize += $f['size'];
        $byDir[$dir]['orphans']++;
        $byDir[$dir]['orphan_size'] += $f['size'];
    }
}

$totalFiles = count($files);
$totalSize = array_sum(array_column($files, 'size'));

// 5) Sortie
if ($jsonOutput) {
    echo json_encode([
        'generated_at' => date('c'),
        'media_root' => $mediaRoot,
        'ignore_tables' => $ignoreTables,
        'stats' => $stats,
        'totals' => [
            'files' => $totalFiles,
            'size' => $totalSize,
            'referenced' => $referenced,
            'referenced_size' => $refSize,
            'orphans' => count($orphans),
            'orphan_size' => $orphanSize,
        ],
        'by_dir' => $byDir,
        'orphans' => $orphans,
        'referenced_basenames' => count($refs['by_basename']),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit(0);
}

$fmt = static fn(int $bytes): string => number_format($bytes / 1024 / 1024, 1, ',', ' ') . ' Mo';

echo "=== AUDIT MÉDIAS ===\n";
echo "Racine       : $mediaRoot\n";
echo "Tables ignorées : " . ($ignoreTables ? implode(', ', $ignoreTables) : '(aucune)') . "\n";
echo "Colonnes image scannées : {$stats['columns_scanned']} ({$stats['values_scanned']} valeurs)\n";
echo "Colonnes texte scannées : {$stats['text_columns_scanned']} ({$stats['text_values_scanned']} valeurs avec extension)\n";
echo "Références uniques (basename) : " . count($refs['by_basename']) . "\n\n";

echo "Total fichiers : $totalFiles (" . $fmt($totalSize) . ")\n";
echo "Référencés     : $referenced (" . $fmt($refSize) . ")\n";
echo "Orphelins      : " . count($orphans) . " (" . $fmt($orphanSize) . ")\n\n";

echo "Détail par dossier :\n";
printf("%-22s %8s %12s %10s %12s\n", 'Dossier', 'Fichiers', 'Taille', 'Orphelins', 'Taille orph.');
foreach ($byDir as $dir => $d) {
    printf(
        "%-22s %8d %12s %10d %12s\n",
        $dir,
        $d['files'],
        $fmt($d['size']),
        $d['orphans'],
        $fmt($d['orphan_size'])
    );
}

echo "\nExemples d'orphelins (20) :\n";
foreach (array_slice($orphans, 0, 20) as $o) {
    echo "  - {$o['rel']} (" . $fmt($o['size']) . ")\n";
}

if (!$apply) {
    echo "\nDRY-RUN : aucune suppression. Utiliser --apply pour archiver puis supprimer.\n";
    exit(0);
}

// 6) Application : archive + suppression
if (empty($orphans)) {
    echo "Aucun orphelin à supprimer.\n";
    exit(0);
}

if (!is_dir($archiveDir) && !mkdir($archiveDir, 0775, true) && !is_dir($archiveDir)) {
    fwrite(STDERR, "Impossible de créer le dossier d'archive : $archiveDir\n");
    exit(1);
}

$manifest = $archiveDir . '/manifest.csv';
$fp = fopen($manifest, 'w');
fputcsv($fp, ['relative_path', 'size_bytes', 'deleted_at'], escape: '');
foreach ($orphans as $o) {
    fputcsv($fp, [$o['rel'], $o['size'], date('c')], escape: '');
}
fclose($fp);

$tar = $archiveDir . '/orphans-media.tar.gz';
$cmd = 'tar -czf ' . escapeshellarg($tar) . ' -C ' . escapeshellarg($mediaRoot) . ' --files-from=' . escapeshellarg($manifest) . ' 2>/dev/null';
// tar attend une liste de chemins, pas un CSV : on génère une liste simple
$listFile = $archiveDir . '/orphans-files.txt';
file_put_contents($listFile, implode("\n", array_map(static fn($o) => $o['rel'], $orphans)) . "\n");
$cmd = 'tar -czf ' . escapeshellarg($tar) . ' -C ' . escapeshellarg($mediaRoot) . ' --files-from=' . escapeshellarg($listFile);
exec($cmd, $out, $code);
if ($code !== 0) {
    fwrite(STDERR, "Échec de l'archive tar (code $code). Aucune suppression effectuée.\n");
    exit(1);
}

$deleted = 0;
foreach ($orphans as $o) {
    $abs = $mediaRoot . '/' . $o['rel'];
    if (is_file($abs) && @unlink($abs)) {
        $deleted++;
    }
}

echo "\nArchive créée : $tar\n";
echo "Manifeste     : $manifest\n";
echo "Fichiers supprimés : $deleted / " . count($orphans) . "\n";
echo "Espace libéré : " . $fmt($orphanSize) . "\n";
