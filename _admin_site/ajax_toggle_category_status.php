<?php
session_start();
include("includes/include.php");
include("includes/security.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['status'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status'] === '1' ? '1' : '0';

    // Bascule d'une seule catégorie (comme le champ « état » de sa fiche) :
    // le menu public masque déjà tout l'arbre d'une catégorie parente
    // masquée, et une sous-catégorie masquée se masque seule dans le menu.
    // On ne force donc plus l'état des sous-catégories en base.
    $query = "UPDATE categories_blog SET etat = '$status' WHERE id = $id";
    if (mysqli_query($connexion, $query)) {
        echo json_encode(['status' => 'success', 'subs' => []]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($connexion)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Requête invalide']);
}
?>
