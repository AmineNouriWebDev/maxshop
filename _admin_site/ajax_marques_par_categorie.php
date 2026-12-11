<?php
/**
 * Marques rattachées à une catégorie (filtre de la liste des produits).
 *
 * Source prioritaire : la liaison explicite `categories_marques`
 * (une marque peut appartenir à plusieurs catégories), gérée depuis
 * la page « Associer Marques » (?r=categoriesMarques&id=…).
 * Les marques sont affectées aux catégories parentes uniquement :
 * la catégorie sélectionnée est résolue vers sa racine, dont on
 * renvoie les marques liées (les sous-catégories en héritent).
 * Si aucune liaison n'est définie pour la catégorie (et ses
 * sous-catégories), on retombe sur les marques réellement présentes
 * dans les produits de la catégorie. Si la catégorie n'a ni liaison
 * ni produit, on renvoie toutes les marques actives.
 *
 * Réponse JSON : { status, idcategorie, source: liaison|produits|toutes, nb, marques: [{id, raison}] }
 */
session_start();
include("includes/include.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['sess_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Non autorisé']);
    exit;
}

$idcategorie = isset($_GET['idcategorie']) ? intval($_GET['idcategorie']) : 0;

if (!function_exists('ajax_marques_liste')) {
    function ajax_marques_liste($sql)
    {
        $liste = [];
        $res = executeRequete($sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $liste[] = ['id' => intval($row['id']), 'raison' => (string) $row['raison']];
            }
        }
        return $liste;
    }
}

$sqlToutes = "SELECT id, raison FROM marques WHERE etat = '1' ORDER BY raison ASC";

if ($idcategorie <= 0) {
    $marques = ajax_marques_liste($sqlToutes);
    $source = 'toutes';
    $idRoot = 0;
} else {
    // Les marques sont affectées aux catégories parentes uniquement :
    // une sous-catégorie hérite des marques de sa racine (catégorie parente).
    $idRoot = $idcategorie;
    $garde = 0;
    while ($garde++ < 10) {
        $resParent = executeRequete("SELECT idparent FROM categories_blog WHERE id = " . $idRoot);
        if (!$resParent || mysqli_num_rows($resParent) === 0) {
            break;
        }
        $rowParent = mysqli_fetch_assoc($resParent);
        $idParent = intval($rowParent['idparent']);
        if ($idParent <= 0) {
            break;
        }
        $idRoot = $idParent;
    }

    // Ensemble de la catégorie sélectionnée (pour le repli produits) :
    // elle-même + ses sous-catégories et petites-enfants.
    $ids = [$idcategorie];
    $resEnfants = executeRequete("SELECT id FROM categories_blog WHERE idparent = " . $idcategorie);
    $enfants = [];
    if ($resEnfants) {
        while ($row = mysqli_fetch_assoc($resEnfants)) {
            $enfants[] = intval($row['id']);
            $ids[] = intval($row['id']);
        }
    }
    foreach ($enfants as $idEnfant) {
        $resPetits = executeRequete("SELECT id FROM categories_blog WHERE idparent = " . $idEnfant);
        if ($resPetits) {
            while ($row = mysqli_fetch_assoc($resPetits)) {
                $ids[] = intval($row['id']);
            }
        }
    }
    $idsIn = implode(',', array_map('intval', array_unique($ids)));

    // 1) Liaisons explicites de la catégorie parente (racine) uniquement
    $marques = ajax_marques_liste(
        "SELECT DISTINCT m.id, m.raison FROM categories_marques cm
         JOIN marques m ON m.id = cm.idmarque
         WHERE cm.idcategorie = " . $idRoot . " AND m.etat = '1'
         ORDER BY m.raison ASC"
    );
    $source = 'liaison';

    // 2) Repli : marques présentes dans les produits de la catégorie
    if (empty($marques)) {
        $marques = ajax_marques_liste(
            "SELECT DISTINCT m.id, m.raison FROM produits p
             JOIN marques m ON m.id = p.marque
             WHERE (p.categorie IN (" . $idsIn . ") OR p.idparent_categ IN (" . $idsIn . "))
               AND m.etat = '1'
             ORDER BY m.raison ASC"
        );
        $source = 'produits';
    }

    // 3) Dernier repli : toutes les marques actives
    if (empty($marques)) {
        $marques = ajax_marques_liste($sqlToutes);
        $source = 'toutes';
    }
}

echo json_encode([
    'status' => 'success',
    'idcategorie' => $idcategorie,
    'idcategorie_root' => isset($idRoot) ? $idRoot : 0,
    'source' => $source,
    'nb' => count($marques),
    'marques' => $marques,
]);
