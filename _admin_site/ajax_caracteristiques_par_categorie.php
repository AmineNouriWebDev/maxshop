<?php
/**
 * Caractéristiques proposées pour une catégorie (page d'ajout de produit).
 *
 * Une caractéristique affectée à des catégories (table
 * caracteristiques_categories) n'est proposée que si l'une de ses
 * catégories figure dans la chaîne de la catégorie choisie
 * (elle-même + ses parentes) : une sous-catégorie hérite ainsi des
 * caractéristiques de sa catégorie parente.
 * Une caractéristique sans aucune affectation reste proposée
 * partout (comportement historique).
 *
 * Réponse JSON : { status, idcategorie, chaine: [ids], nb,
 *                  caracteristiques: [{id, titre, assignee}] }
 */
session_start();
include("includes/include.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['sess_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Non autorisé']);
    exit;
}

$idcategorie = isset($_GET['idcategorie']) ? intval($_GET['idcategorie']) : 0;

// Chaîne : catégorie choisie + ses parentes (racine incluse)
$chaine = [];
$courant = $idcategorie;
$garde = 0;
while ($courant > 0 && $garde++ < 10) {
    $chaine[] = $courant;
    $res = executeRequete("SELECT idparent FROM categories_blog WHERE id = $courant");
    if (!$res || mysqli_num_rows($res) === 0) {
        break;
    }
    $courant = intval(mysqli_fetch_assoc($res)['idparent']);
}

// Table d'affectation présente ? (migration 000009 appliquée)
$hasTable = false;
$resTable = !empty($GLOBALS['connexion']) ? mysqli_query($GLOBALS['connexion'], "SHOW TABLES LIKE 'caracteristiques_categories'") : null;
if ($resTable && mysqli_num_rows($resTable) > 0) {
    $hasTable = true;
}

$caracteristiques = [];
if (!$hasTable || $idcategorie <= 0) {
    $sql = "SELECT id, titre FROM caracteristiques WHERE etat = '1' ORDER BY titre ASC";
    $res = executeRequete($sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $caracteristiques[] = ['id' => intval($row['id']), 'titre' => (string) $row['titre'], 'assignee' => false];
        }
    }
} else {
    $idsIn = implode(',', array_map('intval', $chaine));
    $sql = "SELECT c.id, c.titre,
                   EXISTS (SELECT 1 FROM caracteristiques_categories cc WHERE cc.idcaracteristique = c.id) AS assignee
            FROM caracteristiques c
            WHERE c.etat = '1'
              AND (
                    NOT EXISTS (SELECT 1 FROM caracteristiques_categories cc2 WHERE cc2.idcaracteristique = c.id)
                    OR EXISTS (SELECT 1 FROM caracteristiques_categories cc3
                               WHERE cc3.idcaracteristique = c.id AND cc3.idcategorie IN ($idsIn))
                  )
            ORDER BY c.titre ASC";
    $res = executeRequete($sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $caracteristiques[] = [
                'id' => intval($row['id']),
                'titre' => (string) $row['titre'],
                'assignee' => intval($row['assignee']) === 1,
            ];
        }
    }
}

echo json_encode([
    'status' => 'success',
    'idcategorie' => $idcategorie,
    'chaine' => $chaine,
    'nb' => count($caracteristiques),
    'caracteristiques' => $caracteristiques,
]);
