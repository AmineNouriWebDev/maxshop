<?php
/**
 * Gestionnaire AJAX dédié au stock
 * Appelé uniquement en POST depuis stock_manager.php
 */
session_start();
include("includes/include.php");

// Bloquer tout accès non-POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

// Vérification de session — retourner JSON au lieu d'une redirection HTML
if (!isset($_SESSION['sess_id'])) {
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(401);
    echo json_encode(['ok' => false, 'err' => 'Session expirée, reconnectez-vous.']);
    exit;
}
$sess_sql = executeRequete("SELECT editor_id FROM editor WHERE ses_id='" . $_SESSION['sess_id'] . "'");
$sess_row = mysqli_fetch_array($sess_sql, MYSQLI_ASSOC);
if (!isset($sess_row['editor_id'])) {
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(401);
    echo json_encode(['ok' => false, 'err' => 'Session invalide.']);
    exit;
}

// Vider tout output PHP précédent (warnings, BOM, etc.)
ob_clean();
header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? '';

if ($action === 'update_stock_ajax') {
    $id  = intval($_POST['produit_id'] ?? 0);
    $qty = intval($_POST['quantite']   ?? 0);
    if ($id > 0) {
        executeRequete("UPDATE `produits` SET `quantite`='$qty' WHERE `id`='$id'");
        echo json_encode(['ok' => true, 'qty' => $qty]);
    } else {
        echo json_encode(['ok' => false, 'err' => 'ID produit invalide']);
    }

} elseif ($action === 'update_variation_stock_ajax') {
    $var_id = intval($_POST['variation_id'] ?? 0);
    $qty    = intval($_POST['quantite']     ?? 0);
    if ($var_id > 0) {
        executeRequete("UPDATE `produit_variations` SET `quantite`='$qty' WHERE `id`='$var_id'");
        echo json_encode(['ok' => true, 'qty' => $qty]);
    } else {
        echo json_encode(['ok' => false, 'err' => 'ID variation invalide']);
    }

} else {
    echo json_encode(['ok' => false, 'err' => 'Action inconnue : ' . htmlspecialchars($action)]);
}
exit;
