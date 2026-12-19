<?php
/**
 * scripts/catalog-slim.php — Réduction réversible du catalogue de démonstration
 *
 * Objectif : ne conserver que N produits par catégorie directe (par défaut 3)
 * pour tester l'affichage produit et les produits similaires, tout en gardant :
 *   - les produits déjà commandés (historique),
 *   - les produits utilisé dans les associations « produits similaires ».
 *
 * Par défaut : DRY-RUN, aucune modification.
 *
 * Usage (dans le conteneur) :
 *   docker exec maxshop_app php /var/www/html/scripts/catalog-slim.php
 *   docker exec maxshop_app php /var/www/html/scripts/catalog-slim.php --keep=2
 *   docker exec maxshop_app php /var/www/html/scripts/catalog-slim.php --apply
 *   docker exec maxshop_app php /var/www/html/scripts/catalog-slim.php --apply --mode=delete
 *
 * Options :
 *   --keep=N          Produits conservés par catégorie directe (défaut 3)
 *   --apply           Applique réellement (sinon dry-run)
 *   --mode=disable    Désactive les produits retirés (défaut, réversible)
 *   --mode=delete     Supprime les lignes produits retirées (archivées avant)
 *   --archive-dir=... Dossier d'archive (défaut storage/catalog-archive/<date>)
 *   --json            Sortie JSON
 *   --help            Aide
 *
 * Toute suppression est précédée d'une archive :
 *   - removed-products.sql  (INSERT des lignes retirées)
 *   - images.tar.gz         (images liées)
 *   - manifest.csv          (liste des fichiers)
 */

declare(strict_types=1);

require __DIR__ . '/lib/media-refs.php';
require __DIR__ . '/../env.php';

$root      = dirname(__DIR__);
$mediaRoot = $root . '/media';

$options = getopt('', ['keep::', 'apply', 'mode::', 'archive-dir::', 'json', 'archive-only', 'help']);
if (isset($options['help'])) {
    fwrite(STDOUT, "Options : --keep=3 --apply --mode=disable|delete --archive-dir=... --archive-only --json\n");
    exit(0);
}

$keepPerCategory = isset($options['keep']) ? max(1, (int) $options['keep']) : 3;
$apply           = isset($options['apply']);
$archiveOnly     = isset($options['archive-only']);
$mode            = isset($options['mode']) ? (string) $options['mode'] : 'disable';
if (!in_array($mode, ['disable', 'delete'], true)) {
    fwrite(STDERR, "Mode invalide : $mode (attendu : disable ou delete)\n");
    exit(1);
}
$jsonOutput = isset($options['json']);
$archiveDir = $options['archive-dir'] ?? ($root . '/storage/catalog-archive/' . date('Y-m-d_H-i-s'));

$db = @new mysqli(
    $conn_env['serveur'] ?? 'base_de_donnees',
    $conn_env['user_bdd'] ?? 'root',
    $conn_env['user_pass'] ?? 'root',
    $conn_env['name_bdd'] ?? 'maxshop_db'
);
if ($db->connect_error) {
    fwrite(STDERR, "Connexion impossible : {$db->connect_error}\n");
    exit(1);
}
$db->set_charset('utf8mb4');
$dbName = $conn_env['name_bdd'] ?? 'maxshop_db';

$fmt = static fn(int $bytes): string => number_format($bytes / 1024 / 1024, 1, ',', ' ') . ' Mo';

// ---------------------------------------------------------------------------
// 1) Déterminer les produits à conserver
// ---------------------------------------------------------------------------
$keepSql = "
WITH ranked AS (
  SELECT id, categorie,
         ROW_NUMBER() OVER (
           PARTITION BY categorie
           ORDER BY (photo <> '') DESC, (etat = '1') DESC, id DESC
         ) AS rn
  FROM produits
)
SELECT id FROM ranked WHERE rn <= $keepPerCategory
";
$keep = [];
$res = $db->query($keepSql);
if (!$res) {
    fwrite(STDERR, "Erreur SQL (classement) : {$db->error}\n");
    exit(1);
}
while ($row = $res->fetch_assoc()) {
    $keep[(int) $row['id']] = true;
}

// Forcer la conservation des produits déjà commandés
$forced = ['commandés' => [], 'similaires' => []];
$res = $db->query('SELECT DISTINCT id_produit FROM ligne_commande WHERE id_produit > 0');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $id = (int) $row['id_produit'];
        $keep[$id] = true;
        $forced['commandés'][$id] = true;
    }
}

// Forcer la conservation des produits liés par « produits similaires »
$res = $db->query('SELECT DISTINCT id_produit FROM produits_similaire WHERE id_produit > 0');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $keep[(int) $row['id_produit']] = true;
    }
}
$res = $db->query('SELECT DISTINCT id_prod_similaire FROM produits_similaire WHERE id_prod_similaire > 0');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $keep[(int) $row['id_prod_similaire']] = true;
    }
}

// Forcer la conservation des produits épinglés dans un bloc d'accueil
$res = $db->query('SELECT DISTINCT idproduit FROM liste_produits WHERE idproduit > 0');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $keep[(int) $row['idproduit']] = true;
    }
}

// ---------------------------------------------------------------------------
// 2) Lister tous les produits et calculer les retirés
// ---------------------------------------------------------------------------
$all = [];
$res = $db->query('SELECT id, titre, categorie, photo, etat FROM produits');
while ($row = $res->fetch_assoc()) {
    $all[(int) $row['id']] = $row;
}

$removed = [];
$kept    = [];
foreach ($all as $id => $row) {
    if (isset($keep[$id])) {
        $kept[$id] = $row;
    } else {
        $removed[$id] = $row;
    }
}

$removedIds = array_keys($removed);
$keptIds    = array_keys($kept);

// ---------------------------------------------------------------------------
// 3) Déterminer les médias réellement supprimables
// ---------------------------------------------------------------------------
// Références non-produits (contenus, blocs, code…) à préserver absolument.
$productTables = array_merge(
    ['produits', 'fichestechniques', 'imagessupplimentaires', 'images_produit', 'produit_images', 'produit_images_couleurs', 'produits_crawl', 'produits_badges', 'produits_redirects', 'liste_produits', 'produits_similaire'],
    array_keys(media_product_tables())
);
$productTables = array_values(array_unique($productTables));

$baseRefs = media_collect_refs($db, $dbName, $root, $productTables);
$safeRefs = $baseRefs['refs'];

foreach (media_product_refs($db, $keptIds, $mediaRoot) as $base => $relative) {
    $safeRefs['by_basename'][$base] = ($safeRefs['by_basename'][$base] ?? 0) + 1;
}

$removedMedia = media_product_refs($db, $removedIds, $mediaRoot);
$toDeleteMedia = [];
$keptMedia = [];
foreach ($removedMedia as $base => $relative) {
    if (isset($safeRefs['by_basename'][$base])) {
        $keptMedia[$base] = $relative;
        continue;
    }
    $abs = $mediaRoot . '/' . $relative;
    if (is_file($abs)) {
        $toDeleteMedia[$relative] = $abs;
    }
}

$mediaBytes = 0;
foreach ($toDeleteMedia as $abs) {
    $mediaBytes += (int) @filesize($abs);
}

// ---------------------------------------------------------------------------
// 4) Sortie
// ---------------------------------------------------------------------------
$summary = [
    'keep_per_category' => $keepPerCategory,
    'mode'              => $mode,
    'apply'             => $apply,
    'products_total'    => count($all),
    'products_kept'     => count($kept),
    'products_removed'  => count($removed),
    'media_candidates'  => count($toDeleteMedia),
    'media_candidates_size' => $mediaBytes,
    'media_shared_kept' => count($keptMedia),
    'archive_dir'       => $archiveDir,
];

if ($jsonOutput) {
    echo json_encode([
        'summary' => $summary,
        'removed_ids' => $removedIds,
        'media' => array_keys($toDeleteMedia),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit(0);
}

echo "=== CATALOGUE — RÉDUCTION DE DÉMONSTRATION ===\n";
echo "Produits conservés par catégorie : $keepPerCategory\n";
echo "Mode : $mode" . ($apply ? ' (APPLIQUÉ)' : ' (DRY-RUN)') . "\n\n";
echo "Produits total      : {$summary['products_total']}\n";
echo "Produits conservés  : {$summary['products_kept']}\n";
echo "Produits retirés    : {$summary['products_removed']}\n";
echo "Médias à retirer    : {$summary['media_candidates']} (" . $fmt($mediaBytes) . ")\n";
echo "Médias partagés     : {$summary['media_shared_kept']} (conservés)\n\n";

echo "Exemples de produits retirés (15) :\n";
$i = 0;
foreach ($removed as $id => $row) {
    if ($i++ >= 15) break;
    echo "  - #$id [cat {$row['categorie']}] " . mb_substr((string) $row['titre'], 0, 60) . "\n";
}

echo "\nExemples de médias retirés (15) :\n";
$i = 0;
foreach ($toDeleteMedia as $relative => $abs) {
    if ($i++ >= 15) break;
    echo "  - $relative\n";
}

if (!$apply && !$archiveOnly) {
    echo "\nDRY-RUN : aucune modification. Ajouter --apply pour exécuter.\n";
    exit(0);
}

// ---------------------------------------------------------------------------
// 5) Archive
// ---------------------------------------------------------------------------
if (empty($removedIds)) {
    echo "Aucun produit à retirer.\n";
    exit(0);
}

if (!is_dir($archiveDir) && !mkdir($archiveDir, 0775, true) && !is_dir($archiveDir)) {
    fwrite(STDERR, "Impossible de créer le dossier d'archive : $archiveDir\n");
    exit(1);
}

/** Échappe une valeur pour un INSERT SQL. */
function slim_sql_value(mysqli $db, $value): string
{
    if ($value === null) {
        return 'NULL';
    }
    return "'" . $db->real_escape_string((string) $value) . "'";
}

/** Génère les INSERT d'une table pour une liste d'ids. */
function slim_dump_table(mysqli $db, string $table, array $whereParts): string
{
    $sql = "SELECT * FROM `$table` WHERE " . implode(' OR ', $whereParts);
    $res = $db->query($sql);
    if (!$res || $res->num_rows === 0) {
        return '';
    }

    $out = "\n-- $table\n";
    $batch = [];
    $count = 0;
    while ($row = $res->fetch_assoc()) {
        $cols = array_keys($row);
        if ($count === 0) {
            $out .= "INSERT INTO `$table` (`" . implode('`,`', $cols) . "`) VALUES\n";
        }
        $values = array_map(static fn($v) => slim_sql_value($db, $v), array_values($row));
        $batch[] = '(' . implode(',', $values) . ')';
        $count++;
        if ($count % 100 === 0) {
            $out .= implode(",\n", $batch) . ";\nINSERT INTO `$table` (`" . implode('`,`', $cols) . "`) VALUES\n";
            $batch = [];
        }
    }
    if ($batch) {
        $out .= implode(",\n", $batch) . ";\n";
    }
    return $out;
}

$in = implode(',', $removedIds);
$sqlDump = "-- Archive catalogue du " . date('c') . "\n";
$sqlDump .= "-- Produits retirés : " . count($removedIds) . " (conservés par catégorie : $keepPerCategory)\n";
$sqlDump .= "SET NAMES utf8mb4;\n";

$sqlDump .= slim_dump_table($db, 'produits', ["`id` IN ($in)"]);
foreach (media_product_tables() as $table => $col) {
    if ($table === 'produits_similaire') {
        $sqlDump .= slim_dump_table($db, $table, ["`id_produit` IN ($in)", "`id_prod_similaire` IN ($in)"]);
    } else {
        $sqlDump .= slim_dump_table($db, $table, ["`$col` IN ($in)"]);
    }
}

$sqlPath = $archiveDir . '/removed-products.sql';
if (file_put_contents($sqlPath, $sqlDump) === false) {
    fwrite(STDERR, "Impossible d'écrire l'archive SQL.\n");
    exit(1);
}

// Archive des médias
$tarPath = $archiveDir . '/images.tar.gz';
$manifestPath = $archiveDir . '/manifest.csv';
$listPath = $archiveDir . '/images-files.txt';

$fp = fopen($manifestPath, 'w');
fputcsv($fp, ['relative_path', 'size_bytes', 'status'], escape: '');
foreach ($toDeleteMedia as $relative => $abs) {
    fputcsv($fp, [$relative, (int) @filesize($abs), 'archived'], escape: '');
}
fclose($fp);

if ($toDeleteMedia) {
    file_put_contents($listPath, implode("\n", array_keys($toDeleteMedia)) . "\n");
    $cmd = 'tar -czf ' . escapeshellarg($tarPath) . ' -C ' . escapeshellarg($mediaRoot)
        . ' --files-from=' . escapeshellarg($listPath);
    exec($cmd, $out, $code);
    if ($code !== 0) {
        fwrite(STDERR, "Échec de l'archive tar (code $code). Aucune modification effectuée.\n");
        exit(1);
    }
}

echo "\nArchive créée :\n  - $sqlPath\n  - " . ($toDeleteMedia ? $tarPath : '(aucune image)') . "\n  - $manifestPath\n";

if ($archiveOnly) {
    echo "\nARCHIVE-ONLY : base et fichiers inchangés.\n";
    exit(0);
}

// ---------------------------------------------------------------------------
// 6) Application en base
// ---------------------------------------------------------------------------
error_reporting(E_ALL & ~E_DEPRECATED);

if ($mode === 'delete') {
    foreach (media_product_tables() as $table => $col) {
        if ($table === 'liste_produits') {
            // Ne pas casser la configuration d'un bloc : on détache seulement le produit.
            continue;
        }
        if ($table === 'produits_similaire') {
            $db->query("DELETE FROM `$table` WHERE `id_produit` IN ($in) OR `id_prod_similaire` IN ($in)");
        } else {
            $db->query("DELETE FROM `$table` WHERE `$col` IN ($in)");
        }
    }
    // Détacher les références éventuelles dans les blocs d'accueil (sans supprimer le bloc)
    $db->query("UPDATE `liste_produits` SET `idproduit` = 0 WHERE `idproduit` IN ($in)");
    $db->query("UPDATE `produits_similaire` SET `id_prod_similaire` = 0 WHERE `id_prod_similaire` IN ($in)");
    $db->query("DELETE FROM `produits` WHERE `id` IN ($in)");
    echo "Lignes produits supprimées : " . $db->affected_rows . "\n";
} else {
    $db->query("UPDATE `produits` SET `etat` = '0', `afficher_accueil` = '0' WHERE `id` IN ($in)");
    echo "Produits désactivés : " . $db->affected_rows . "\n";
}

// ---------------------------------------------------------------------------
// 7) Suppression des fichiers
// ---------------------------------------------------------------------------
$deleted = 0;
$freed = 0;
foreach ($toDeleteMedia as $relative => $abs) {
    $size = (int) @filesize($abs);
    if (is_file($abs) && @unlink($abs)) {
        $deleted++;
        $freed += $size;
    }
}

echo "Fichiers supprimés : $deleted / " . count($toDeleteMedia) . " (" . $fmt($freed) . ")\n";
echo "\nTerminé. Pour nettoyer les autres orphelins : php scripts/media-audit.php --apply\n";
