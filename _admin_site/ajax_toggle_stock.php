<?php
include('../include.php');

header('Content-Type: application/json');

if (!isset($_POST['id']) || !isset($_POST['status'])) {
    echo json_encode(array('success' => false, 'message' => 'Paramètres manquants'));
    exit;
}

$id = intval($_POST['id']);
$status = intval($_POST['status']);

// Validate status
if ($status !== 0 && $status !== 1) {
    echo json_encode(array('success' => false, 'message' => 'Statut invalide'));
    exit;
}

// Verify stock if trying to set as in-stock
if ($status === 1) {
    $req = "SELECT quantite FROM produits WHERE id='".$id."'";
    $res = executeRequete($req);
    $data = mysqli_fetch_array($res);
    $total_stock = isset($data['quantite']) ? intval($data['quantite']) : 0;
    
    $req_var = "SELECT SUM(quantite) as total_var_qty FROM produit_variations WHERE idproduit='".$id."'";
    $res_var = executeRequete($req_var);
    if ($res_var && $data_var = mysqli_fetch_array($res_var)) {
        if (intval($data_var['total_var_qty']) > 0) {
            $total_stock += intval($data_var['total_var_qty']);
        }
    }
    
    if ($total_stock <= 0) {
        echo json_encode(array('success' => false, 'message' => 'Impossible : aucun stock disponible (global ou déclinaison)'));
        exit;
    }
}

// Update the database
$requete = "UPDATE `produits` SET `etat_stock` = '".$status."' WHERE `id` = '".$id."'";
$result = executeRequete($requete);

if ($result) {
    echo json_encode(array('success' => true, 'message' => 'Stock mis à jour'));
} else {
    echo json_encode(array('success' => false, 'message' => 'Erreur lors de la mise à jour de la base de données'));
}
?>
