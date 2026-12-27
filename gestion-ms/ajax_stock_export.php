<?php
/**
 * Export Excel (.xlsx) de l'historique des mouvements de stock.
 * Mêmes filtres que la page stock_historique (paramètres GET).
 * Génère un vrai classeur OOXML (ZipArchive + XML), sans dépendance externe.
 */
ob_start();
session_start();
chdir(__DIR__); // les includes admin sont relatifs a _admin_site/
include("includes/include.php");
include_once("includes/fonctions/fction_produits.php");

if (!isset($_SESSION['sess_id'])) {
    http_response_code(401);
    exit('Session expirée');
}
$sess_sql = executeRequete("SELECT editor_id FROM editor WHERE ses_id = '" . mysqli_real_escape_string($GLOBALS['connexion'], $_SESSION['sess_id']) . "'");
$sess_row = $sess_sql ? mysqli_fetch_array($sess_sql, MYSQLI_ASSOC) : null;
if (!isset($sess_row['editor_id'])) {
    http_response_code(401);
    exit('Session invalide');
}

$params = [
    'date_debut' => trim($_GET['date_debut'] ?? ''),
    'date_fin' => trim($_GET['date_fin'] ?? ''),
    'produit_id' => intval($_GET['produit_id'] ?? 0),
    'produit' => trim($_GET['produit'] ?? ''),
    'source' => trim($_GET['source'] ?? ''),
    'sens' => trim($_GET['sens'] ?? ''),
    'auteur' => trim($_GET['auteur'] ?? ''),
];
$where = ['1'];
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $params['date_debut'])) {
    $where[] = "sm.datecreation >= '" . mysqli_real_escape_string($GLOBALS['connexion'], $params['date_debut']) . " 00:00:00'";
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $params['date_fin'])) {
    $where[] = "sm.datecreation <= '" . mysqli_real_escape_string($GLOBALS['connexion'], $params['date_fin']) . " 23:59:59'";
}
if ($params['produit_id'] > 0) {
    $where[] = "sm.idproduit = " . $params['produit_id'];
}
if ($params['produit'] !== '') {
    $s = mysqli_real_escape_string($GLOBALS['connexion'], $params['produit']);
    $where[] = "p.titre LIKE '%$s%'";
}
if ($params['source'] !== '') {
    $where[] = "sm.source = '" . mysqli_real_escape_string($GLOBALS['connexion'], $params['source']) . "'";
}
if ($params['sens'] === 'entrees') {
    $where[] = "sm.delta > 0";
} elseif ($params['sens'] === 'sorties') {
    $where[] = "sm.delta < 0";
}
if ($params['auteur'] !== '') {
    $where[] = "sm.auteur LIKE '%" . mysqli_real_escape_string($GLOBALS['connexion'], $params['auteur']) . "%'";
}
$whereSql = implode(' AND ', $where);

$smSourcesLabels = [
    'creation' => 'Création', 'creation_variation' => 'Création (variation)',
    'ajustement' => 'Ajustement stock', 'ajustement_variation' => 'Ajustement variation',
    'commande' => 'Commande', 'commande_express' => 'Commande express',
    'annulation_commande' => 'Annulation de commande', 'reprise_commande' => 'Reprise de commande',
];

$res = mysqli_query($GLOBALS['connexion'], "SELECT sm.datecreation, sm.idproduit, p.titre AS produit_titre, v.label AS variation_label, sm.ancienne_quantite, sm.nouvelle_quantite, sm.delta, sm.source, sm.motif, sm.auteur FROM stock_mouvements sm LEFT JOIN produits p ON p.id = sm.idproduit LEFT JOIN produit_variations v ON v.id = sm.idvariation WHERE $whereSql ORDER BY sm.id ASC LIMIT 10000");

function xlsx_str($ref, $txt, $style = 0)
{
    $s = $style ? ' s="' . intval($style) . '"' : '';
    return '<c r="' . $ref . '"' . $s . ' t="inlineStr"><is><t xml:space="preserve">'
        . htmlspecialchars((string) $txt, ENT_QUOTES | ENT_XML1, 'UTF-8') . '</t></is></c>';
}
function xlsx_num($ref, $num, $style = 0)
{
    $s = $style ? ' s="' . intval($style) . '"' : '';
    return '<c r="' . $ref . '"' . $s . '><v>' . intval($num) . '</v></c>';
}

$cols = ['Date', 'Produit', 'Variation', 'Source', 'Stock avant', 'Stock après', 'Delta', 'Motif', 'Auteur'];
$colLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];
$sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
    . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><dimension ref="A1:I1"/>'
    . '<sheetViews><sheetView workbookViewId="0"/></sheetViews><sheetFormatPr defaultRowHeight="15"/>'
    . '<cols>'
    . '<col min="1" max="1" width="18"/><col min="2" max="2" width="34"/><col min="3" max="3" width="30"/>'
    . '<col min="4" max="4" width="20"/><col min="5" max="7" width="12"/><col min="8" max="8" width="28"/><col min="9" max="9" width="16"/>'
    . '</cols><sheetData>';
$sheet .= '<row r="1">';
foreach ($cols as $iCol => $labelCol) {
    $sheet .= xlsx_str($colLetters[$iCol] . '1', $labelCol, 1);
}
$sheet .= '</row>';

$rowNum = 1;
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $rowNum++;
        $ts = strtotime((string) $row['datecreation']);
        $sheet .= '<row r="' . $rowNum . '">'
            . xlsx_str('A' . $rowNum, $ts ? date('d/m/Y H:i', $ts) : (string) $row['datecreation'])
            . xlsx_str('B' . $rowNum, $row['produit_titre'] ?? ('Produit #' . intval($row['idproduit'])))
            . xlsx_str('C' . $rowNum, $row['variation_label'] ?? '')
            . xlsx_str('D' . $rowNum, $smSourcesLabels[$row['source']] ?? str_replace('_', ' ', (string) $row['source']))
            . xlsx_num('E' . $rowNum, $row['ancienne_quantite'])
            . xlsx_num('F' . $rowNum, $row['nouvelle_quantite'])
            . xlsx_num('G' . $rowNum, $row['delta'])
            . xlsx_str('H' . $rowNum, $row['motif'] ?? '')
            . xlsx_str('I' . $rowNum, $row['auteur'] ?? '')
            . '</row>';
    }
}
$sheet .= '</sheetData></worksheet>';

$contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
    . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
    . '<Default Extension="xml" ContentType="application/xml"/>'
    . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
    . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
    . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
    . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
    . '</Types>';
$rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
    . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
    . '</Relationships>';
$workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
    . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
    . '<sheets><sheet name="Historique stock" sheetId="1" r:id="rId1"/></sheets></workbook>';
$workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
    . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
    . '</Relationships>';
$styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
    . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
    . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
    . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF5A31F4"/><bgColor indexed="64"/></patternFill></fill></fills>'
    . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
    . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
    . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
    . '</styleSheet>';
$core = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
    . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/"><dc:title>Historique des mouvements de stock</dc:title><dc:creator>MaxShop Admin</dc:creator></cp:coreProperties>';

$tmpFile = tempnam(sys_get_temp_dir(), 'stock_hist_') . '.xlsx';
$zip = new ZipArchive();
if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    http_response_code(500);
    exit('Export impossible (zip)');
}
$zip->addFromString('[Content_Types].xml', $contentTypes);
$zip->addFromString('_rels/.rels', $rels);
$zip->addFromString('xl/workbook.xml', $workbook);
$zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
$zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
$zip->addFromString('xl/styles.xml', $styles);
$zip->addFromString('docProps/core.xml', $core);
$zip->close();

if (ob_get_level() > 0) {
    ob_clean();
}
$fileName = 'historique-stock-' . date('Ymd-His') . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Content-Length: ' . filesize($tmpFile));
header('Cache-Control: no-store');
readfile($tmpFile);
unlink($tmpFile);
exit;
