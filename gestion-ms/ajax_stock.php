<?php
/**
 * Gestionnaire AJAX dédié au stock
 * Appelé uniquement en POST depuis stock_manager.php
 */
session_start();
include("includes/include.php");
include_once("includes/fonctions/fction_produits.php"); // stock_enregistrer_mouvement, stock_synchroniser_etat, etatStockProduits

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
    $qty = max(0, intval($_POST['quantite'] ?? 0)); // le compteur s'arrête toujours à 0
    $motif = isset($_POST['motif']) ? trim((string) $_POST['motif']) : '';
    if ($id > 0) {
        $resOld = executeRequete("SELECT quantite FROM `produits` WHERE `id` = $id");
        if (!$resOld || mysqli_num_rows($resOld) === 0) {
            echo json_encode(['ok' => false, 'err' => 'Produit introuvable']);
            exit;
        }
        $ancienne = max(0, intval(mysqli_fetch_assoc($resOld)['quantite']));
        executeRequete("UPDATE `produits` SET `quantite` = $qty WHERE `id` = $id");
        stock_synchroniser_etat($GLOBALS['connexion'], $id);
        stock_enregistrer_mouvement($GLOBALS['connexion'], $id, null, $ancienne, $qty, 'ajustement', $motif, auteur_name($sess_row['editor_id']));
        echo json_encode(['ok' => true, 'qty' => $qty, 'etat' => etatStockProduits($id)]);
    } else {
        echo json_encode(['ok' => false, 'err' => 'ID produit invalide']);
    }

} elseif ($action === 'update_variation_stock_ajax') {
    $var_id = intval($_POST['variation_id'] ?? 0);
    $qty    = max(0, intval($_POST['quantite'] ?? 0)); // le compteur s'arrête toujours à 0
    $motif = isset($_POST['motif']) ? trim((string) $_POST['motif']) : '';
    if ($var_id > 0) {
        $resOld = executeRequete("SELECT quantite, idproduit FROM `produit_variations` WHERE `id` = $var_id");
        if (!$resOld || mysqli_num_rows($resOld) === 0) {
            echo json_encode(['ok' => false, 'err' => 'Variation introuvable']);
            exit;
        }
        $rowOld = mysqli_fetch_assoc($resOld);
        $ancienne = max(0, intval($rowOld['quantite']));
        $idproduit = intval($rowOld['idproduit']);
        executeRequete("UPDATE `produit_variations` SET `quantite` = $qty WHERE `id` = $var_id");
        stock_synchroniser_etat($GLOBALS['connexion'], $idproduit);
        stock_enregistrer_mouvement($GLOBALS['connexion'], $idproduit, $var_id, $ancienne, $qty, 'ajustement_variation', $motif, auteur_name($sess_row['editor_id']));
        echo json_encode(['ok' => true, 'qty' => $qty, 'etat' => etatStockProduits($idproduit)]);
    } else {
        echo json_encode(['ok' => false, 'err' => 'ID variation invalide']);
    }

} else {
    echo json_encode(['ok' => false, 'err' => 'Action inconnue : ' . htmlspecialchars($action)]);
}
exit;
