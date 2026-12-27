<?php
/**
 * Changement rapide de l'état d'une commande depuis la liste.
 * Reproduit la logique de la page détail (details_commande.php) :
 * mise à jour de l'état, ligne d'historique, et mouvements de stock
 * journalisés lors d'une annulation (etat 4) ou d'une reprise.
 * Aucune notification client n'est envoyée depuis la liste.
 */
session_start();
include("includes/include.php");
include_once("includes/fonctions/fction_produits.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['sess_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Session expirée, reconnectez-vous.']);
    exit;
}
$sess_sql = executeRequete("SELECT editor_id FROM editor WHERE ses_id = '" . mysqli_real_escape_string($GLOBALS['connexion'], $_SESSION['sess_id']) . "'");
$sess_row = $sess_sql ? mysqli_fetch_array($sess_sql, MYSQLI_ASSOC) : null;
if (!isset($sess_row['editor_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Session invalide.']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$nouvelEtat = isset($_POST['etat']) ? intval($_POST['etat']) : 0;

if ($id <= 0 || $nouvelEtat <= 0) {
    echo json_encode(['ok' => false, 'message' => 'Paramètres invalides']);
    exit;
}

$resCmd = executeRequete("SELECT etat FROM commandes WHERE id = $id");
if (!$resCmd || mysqli_num_rows($resCmd) === 0) {
    echo json_encode(['ok' => false, 'message' => 'Commande introuvable']);
    exit;
}
$ancienEtat = intval(mysqli_fetch_assoc($resCmd)['etat']);

$resEtat = executeRequete("SELECT etat FROM etat_commandes WHERE id = $nouvelEtat");
if (!$resEtat || mysqli_num_rows($resEtat) === 0) {
    echo json_encode(['ok' => false, 'message' => 'État de commande invalide']);
    exit;
}
$labelEtat = (string) mysqli_fetch_assoc($resEtat)['etat'];

if ($ancienEtat === $nouvelEtat) {
    echo json_encode(['ok' => true, 'changed' => false, 'id' => $id, 'etat' => $nouvelEtat, 'label' => $labelEtat]);
    exit;
}

executeRequete("UPDATE commandes SET etat = $nouvelEtat WHERE id = $id");
$dateHist = date('Y-m-d H:i:s');
executeRequete("INSERT INTO historique_etat_commande (`idcommande`, `idetat`, `date`, `commentaire`, `notif_client`) VALUES ($id, $nouvelEtat, '$dateHist', 'Changement rapide depuis la liste des commandes', '0')");

// Mouvements de stock (parite avec la page detail) : annulation = restock, reprise = deduction clampee a 0
if ($nouvelEtat === 4 && $ancienEtat !== 4) {
    $resLignes = executeRequete("SELECT id_produit, quantite FROM ligne_commande WHERE idcommande = $id");
    if ($resLignes) {
        while ($ligne = mysqli_fetch_assoc($resLignes)) {
            $idpLigne = intval($ligne['id_produit']);
            $qteLigne = intval($ligne['quantite']);
            if ($idpLigne <= 0 || $qteLigne <= 0) {
                continue;
            }
            $resOld = executeRequete("SELECT quantite FROM produits WHERE id = $idpLigne");
            $ancLigne = ($resOld && ($rOld = mysqli_fetch_assoc($resOld))) ? max(0, intval($rOld['quantite'])) : 0;
            executeRequete("UPDATE produits SET quantite = quantite + $qteLigne WHERE id = $idpLigne");
            stock_enregistrer_mouvement($GLOBALS['connexion'], $idpLigne, null, $ancLigne, $ancLigne + $qteLigne, 'annulation_commande', 'Commande #' . $id, auteur_name($sess_row['editor_id']));
            stock_synchroniser_etat($GLOBALS['connexion'], $idpLigne);
        }
    }
} elseif ($ancienEtat === 4 && $nouvelEtat !== 4) {
    $resLignes = executeRequete("SELECT id_produit, quantite FROM ligne_commande WHERE idcommande = $id");
    if ($resLignes) {
        while ($ligne = mysqli_fetch_assoc($resLignes)) {
            $idpLigne = intval($ligne['id_produit']);
            $qteLigne = intval($ligne['quantite']);
            if ($idpLigne <= 0 || $qteLigne <= 0) {
                continue;
            }
            $resOld = executeRequete("SELECT quantite FROM produits WHERE id = $idpLigne");
            $ancLigne = ($resOld && ($rOld = mysqli_fetch_assoc($resOld))) ? max(0, intval($rOld['quantite'])) : 0;
            executeRequete("UPDATE produits SET quantite = GREATEST(0, quantite - $qteLigne) WHERE id = $idpLigne");
            stock_enregistrer_mouvement($GLOBALS['connexion'], $idpLigne, null, $ancLigne, max(0, $ancLigne - $qteLigne), 'reprise_commande', 'Commande #' . $id, auteur_name($sess_row['editor_id']));
            stock_synchroniser_etat($GLOBALS['connexion'], $idpLigne);
        }
    }
}

echo json_encode(['ok' => true, 'changed' => true, 'id' => $id, 'etat' => $nouvelEtat, 'label' => $labelEtat]);
