<?php
/**
 * Badges + aperçu des notifications de la topbar admin.
 * Appelé par loadBadges() dans scripts_footer.php (toutes les 60 s).
 * Réponse : { commandes, messages, demandes, recent_commandes[], recent_demandes[] }
 */
session_start();
chdir(dirname(__DIR__)); // les includes admin sont relatifs a _admin_site/
include("includes/include.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['sess_id'])) {
    http_response_code(401);
    echo json_encode(['commandes' => 0, 'messages' => 0, 'demandes' => 0, 'recent_commandes' => [], 'recent_demandes' => []]);
    exit;
}
$sess_sql = executeRequete("SELECT editor_id FROM editor WHERE ses_id = '" . mysqli_real_escape_string($GLOBALS['connexion'], $_SESSION['sess_id']) . "'");
$sess_row = $sess_sql ? mysqli_fetch_array($sess_sql, MYSQLI_ASSOC) : null;
if (!isset($sess_row['editor_id'])) {
    http_response_code(401);
    echo json_encode(['commandes' => 0, 'messages' => 0, 'demandes' => 0, 'recent_commandes' => [], 'recent_demandes' => []]);
    exit;
}

function badges_count($sql)
{
    $res = mysqli_query($GLOBALS['connexion'], $sql);
    if (!$res) {
        return 0;
    }
    $row = mysqli_fetch_row($res);
    return $row ? intval($row[0]) : 0;
}

$nbCommandes = badges_count("SELECT COUNT(*) FROM commandes WHERE etat = 1");
$nbMessages = badges_count("SELECT COUNT(*) FROM messages WHERE lu = '0'");
$nbDemandes = badges_count("SELECT COUNT(*) FROM demandes_produits WHERE traite = 0");

$recentCommandes = [];
$resCmd = mysqli_query($GLOBALS['connexion'], "SELECT id, nom, prenom, total, date FROM commandes ORDER BY id DESC LIMIT 5");
if ($resCmd) {
    while ($row = mysqli_fetch_assoc($resCmd)) {
        $clientNom = trim(((string) ($row['prenom'] ?? '')) . ' ' . ((string) ($row['nom'] ?? '')));
        $recentCommandes[] = [
            'id' => intval($row['id']),
            'client' => $clientNom !== '' ? $clientNom : 'Client',
            'total' => rtrim(rtrim(number_format(floatval($row['total']), 3, '.', ''), '0'), '.'),
            'date' => timestampTDtodate($row['date']),
        ];
    }
}

$recentDemandes = [];
$resDem = mysqli_query($GLOBALS['connexion'], "SELECT id, recherche, nom_client, telephone, date_demande FROM demandes_produits WHERE traite = 0 ORDER BY id DESC LIMIT 5");
if ($resDem) {
    while ($row = mysqli_fetch_assoc($resDem)) {
        $tsDem = strtotime((string) $row['date_demande']);
        $recentDemandes[] = [
            'id' => intval($row['id']),
            'produit' => (string) $row['nom_client'],
            'telephone' => (string) $row['telephone'],
            'recherche' => (string) $row['recherche'],
            'date' => $tsDem ? date('d/m/Y H:i', $tsDem) : (string) $row['date_demande'],
        ];
    }
}

function badges_ids($sql)
{
    $ids = [];
    $res = mysqli_query($GLOBALS['connexion'], $sql);
    if ($res) {
        while ($r = mysqli_fetch_row($res)) {
            $ids[] = intval($r[0]);
        }
    }
    return $ids;
}

echo json_encode([
    'commandes' => $nbCommandes,
    'messages' => $nbMessages,
    'demandes' => $nbDemandes,
    'demande_ids' => badges_ids("SELECT id FROM demandes_produits WHERE traite = 0 ORDER BY id ASC"),
    'commande_ids' => badges_ids("SELECT id FROM commandes WHERE etat = 1 ORDER BY id ASC"),
    'message_ids' => badges_ids("SELECT id FROM messages WHERE lu = '0' ORDER BY id ASC"),
    'recent_commandes' => $recentCommandes,
    'recent_demandes' => $recentDemandes,
]);
