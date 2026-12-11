<?php
/**
 * Ajout / retrait d'une liaison marque <-> catégorie (table categories_marques).
 * Une marque peut être liée à plusieurs catégories.
 * Utilisé par l'écran « Associer Marques » (?r=categoriesMarques&id=…)
 * avec les boutons Ajouter / Retirer, sans rechargement de page.
 */
session_start();
include("includes/include.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['sess_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Non autorisé']);
    exit;
}

$idcategorie = isset($_POST['idcategorie']) ? intval($_POST['idcategorie']) : 0;
$idmarque = isset($_POST['idmarque']) ? intval($_POST['idmarque']) : 0;
$action = isset($_POST['action']) ? (string) $_POST['action'] : '';

if ($idcategorie <= 0 || $idmarque <= 0 || !in_array($action, ['add', 'remove'], true)) {
    echo json_encode(['status' => 'error', 'message' => 'Paramètres invalides']);
    exit;
}

$resCat = executeRequete("SELECT id, titre FROM categories_blog WHERE id = $idcategorie");
if (!$resCat || mysqli_num_rows($resCat) === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Catégorie introuvable']);
    exit;
}

$resMarque = executeRequete("SELECT id, raison, photo FROM marques WHERE id = $idmarque");
if (!$resMarque || mysqli_num_rows($resMarque) === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Marque introuvable']);
    exit;
}
$marque = mysqli_fetch_assoc($resMarque);
$photo = !empty($marque['photo']) ? 'media/marques/' . $marque['photo'] : '';

if ($action === 'add') {
    $resExist = executeRequete("SELECT id FROM categories_marques WHERE idcategorie = $idcategorie AND idmarque = $idmarque");
    if ($resExist && mysqli_num_rows($resExist) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Cette marque est déjà liée à cette catégorie']);
        exit;
    }
    executeRequete("INSERT INTO categories_marques (`idcategorie`, `idmarque`) VALUES ($idcategorie, $idmarque)");
    echo json_encode([
        'status' => 'success',
        'action' => 'add',
        'marque' => ['id' => intval($marque['id']), 'raison' => (string) $marque['raison'], 'photo' => $photo],
    ]);
    exit;
}

// remove
executeRequete("DELETE FROM categories_marques WHERE idcategorie = $idcategorie AND idmarque = $idmarque");
echo json_encode([
    'status' => 'success',
    'action' => 'remove',
    'marque' => ['id' => intval($marque['id']), 'raison' => (string) $marque['raison'], 'photo' => $photo],
]);
