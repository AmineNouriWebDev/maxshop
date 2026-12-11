<?php
/**
 * Bascule l'état (actif/masqué) d'une marque depuis la liste des marques.
 * Même champ `etat` que le formulaire de modification de la marque.
 */
session_start();
include("includes/include.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['sess_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Non autorisé']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$status = (isset($_POST['status']) && $_POST['status'] === '1') ? '1' : '0';

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Marque invalide']);
    exit;
}

$res = executeRequete("SELECT id FROM marques WHERE id = $id");
if (!$res || mysqli_num_rows($res) === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Marque introuvable']);
    exit;
}

executeRequete("UPDATE marques SET etat = '$status' WHERE id = $id");

echo json_encode(['status' => 'success', 'id' => $id, 'etat' => $status]);
