<?php
include('../include.php');

// Reading value
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$rowstr = isset($_POST['start']) ? intval($_POST['start']) : 0;
$rowperpage = isset($_POST['length']) ? intval($_POST['length']) : 10;
$columnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$columnSortOrder = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc';
$searchValue = isset($_POST['search']['value']) ? mysqli_real_escape_string(ouvrirCnx(), $_POST['search']['value']) : '';

// Map DataTables column index back to DB fields
$columns_map = array(
    0 => 'id',
    1 => 'id',
    2 => 'id', // N° Commande
    3 => 'client_name',
    4 => 'id', // Produits (non triable)
    5 => 'total',
    6 => 'etat',
    7 => 'id'
);
$columnName = isset($columns_map[$columnIndex]) ? $columns_map[$columnIndex] : 'id';

// For client-specific listing
$idclient = isset($_POST['idclient']) ? intval($_POST['idclient']) : 0;
$clientFilter = ($idclient > 0) ? " AND c.idclient = $idclient " : "";

// Filtre par etat (select de la page commandes)
$etatFilter = isset($_POST['etat']) ? intval($_POST['etat']) : 0;
$etatFilterSql = ($etatFilter > 0) ? " AND c.etat = $etatFilter " : "";

// Total records without filtering
$totalSel = executeRequete("SELECT COUNT(*) AS allcount FROM commandes c WHERE 1 $clientFilter");
$totalRecords = mysqli_fetch_assoc($totalSel)['allcount'];

// Search Filter
$searchFilter = "";
if($searchValue != ''){
    $searchFilter = " AND (c.id LIKE '%".$searchValue."%' OR 
                          cl.nom LIKE '%".$searchValue."%' OR 
                          cl.prenom LIKE '%".$searchValue."%' OR 
                          cl.email LIKE '%".$searchValue."%' OR
                          c.total LIKE '%".$searchValue."%') ";
}

// Total records with filtering
$sel = executeRequete("SELECT COUNT(*) AS allcount FROM commandes c LEFT JOIN clients cl ON c.idclient = cl.id WHERE 1 $clientFilter $etatFilterSql $searchFilter");
$totalRecordwithFilter = mysqli_fetch_assoc($sel)['allcount'];

// Optimized main query
$empQuery = "SELECT c.*, 
                    cl.nom as client_nom, cl.prenom as client_prenom, cl.email as client_email,
                    e.etat as etat_label
             FROM commandes c 
             LEFT JOIN clients cl ON c.idclient = cl.id
             LEFT JOIN etat_commandes e ON c.etat = e.id
             WHERE 1 $clientFilter $etatFilterSql $searchFilter";

// Sorting
$empQuery .= " ORDER BY c.$columnName $columnSortOrder ";

// Pagination
if($rowperpage != -1){
    $empQuery .= " LIMIT $rowstr, $rowperpage";
}

// Options des etats de commande + styles des badges/selects
$etatsCmdOptions = [];
$resEtatsCmd = executeRequete("SELECT id, etat FROM etat_commandes ORDER BY id ASC");
if ($resEtatsCmd) {
    while ($rEtatCmd = mysqli_fetch_assoc($resEtatsCmd)) {
        $etatsCmdOptions[intval($rEtatCmd['id'])] = (string) $rEtatCmd['etat'];
    }
}
$etatCmdStyles = [
    1 => ['#FEF3C7', '#92400E', '#F59E0B'],
    2 => ['#D1FAE5', '#065F46', '#10B981'],
    3 => ['#DBEAFE', '#1E40AF', '#3B82F6'],
    4 => ['#FEE2E2', '#991B1B', '#EF4444'],
    8 => ['#FEE2E2', '#991B1B', '#EF4444'],
    9 => ['#D1FAE5', '#065F46', '#059669'],
];

$empRecords = executeRequete($empQuery);
$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
    // Client display
    $client_display = "";
    if (!empty($row['nom']) || !empty($row['prenom'])) {
        $client_display = afficheChamp($row['nom']) . ' ' . afficheChamp($row['prenom']) . '<br/>' . afficheChamp($row['email']);
    } else {
        $client_display = afficheChamp($row['client_nom']) . ' ' . afficheChamp($row['client_prenom']) . '<br/>' . afficheChamp($row['client_email']);
    }

    $whatsapp_num = trim($row['whatsapp'] ?? '');
    if (!empty($whatsapp_num)) {
        $clean_wa = preg_replace('/[^0-9+]/', '', $whatsapp_num);
        if ($clean_wa != '') {
            $client_display .= '<br/><a href="https://wa.me/' . ltrim($clean_wa, '+') . '" target="_blank" style="display:inline-flex; align-items:center; gap:4px; margin-top:4px; padding:2px 6px; background:color-mix(in srgb, #25D366 10%, transparent); border-radius:4px; color:#1ea952; font-weight:600; font-size:0.85rem; text-decoration:none;"><i class="fa fa-whatsapp" style="font-size:1.1em;"></i> ' . htmlspecialchars($whatsapp_num) . '</a>';
        }
    }

    // Lignes de la commande : miniatures + noms (cellule) et détail dépliable
    $lignesCmd = [];
    $resLignesCmd = executeRequete("SELECT l.id_produit, l.nom_produit, l.quantite, l.prix, l.prix_promo, l.total, p.photo, p.titre AS produit_titre FROM ligne_commande l LEFT JOIN produits p ON p.id = l.id_produit WHERE l.idcommande = " . intval($row['id']) . " ORDER BY l.id ASC");
    if ($resLignesCmd) {
        while ($rLigneCmd = mysqli_fetch_assoc($resLignesCmd)) {
            $lignesCmd[] = $rLigneCmd;
        }
    }
    $produits_html = '';
    $details_html = '<div style="padding:6px 4px;">';
    if (!empty($lignesCmd)) {
        $thumbsHtml = '';
        foreach (array_slice($lignesCmd, 0, 3) as $idxThumb => $lgThumb) {
            $thumbUrl = !empty($lgThumb['photo']) ? '../media/products/' . $lgThumb['photo'] : '';
            $thumbNom = !empty($lgThumb['nom_produit']) ? $lgThumb['nom_produit'] : (!empty($lgThumb['produit_titre']) ? $lgThumb['produit_titre'] : ('Produit #' . intval($lgThumb['id_produit'])));
            if ($thumbUrl !== '') {
                $thumbsHtml .= '<img src="' . htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8') . '" alt="" title="' . htmlspecialchars($thumbNom, ENT_QUOTES, 'UTF-8') . '" style="width:36px;height:36px;object-fit:cover;border-radius:50%;border:2px solid #fff;box-shadow:0 1px 4px rgba(15,23,42,.25);' . ($idxThumb > 0 ? 'margin-left:-10px;' : '') . '">';
            }
        }
        $premierNomCmd = !empty($lignesCmd[0]['nom_produit']) ? $lignesCmd[0]['nom_produit'] : (!empty($lignesCmd[0]['produit_titre']) ? $lignesCmd[0]['produit_titre'] : ('Produit #' . intval($lignesCmd[0]['id_produit'])));
        $nbArticlesCmd = count($lignesCmd);
        $produits_html = '<div style="display:flex;align-items:center;gap:8px;min-width:170px;">'
            . ($thumbsHtml !== '' ? '<div style="display:flex;flex-shrink:0;">' . $thumbsHtml . '</div>' : '')
            . '<div style="min-width:0;"><div style="font-weight:600;font-size:.85rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;" title="' . htmlspecialchars($premierNomCmd, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($premierNomCmd) . '</div>'
            . ($nbArticlesCmd > 1 ? '<div style="font-size:.75rem;color:var(--color-text-muted);">+' . ($nbArticlesCmd - 1) . ' article(s) — cliquer le chevron</div>' : '')
            . '</div></div>';

        foreach ($lignesCmd as $lgCmd) {
            $nomLigneCmd = !empty($lgCmd['nom_produit']) ? $lgCmd['nom_produit'] : (!empty($lgCmd['produit_titre']) ? $lgCmd['produit_titre'] : ('Produit #' . intval($lgCmd['id_produit'])));
            $prixUnitCmd = (floatval($lgCmd['prix_promo']) > 0) ? floatval($lgCmd['prix_promo']) : floatval($lgCmd['prix']);
            $details_html .= '<div style="display:flex;align-items:center;gap:10px;padding:6px 8px;border-bottom:1px solid var(--color-border);">'
                . (!empty($lgCmd['photo']) ? '<img src="../media/products/' . htmlspecialchars($lgCmd['photo'], ENT_QUOTES, 'UTF-8') . '" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:8px;flex-shrink:0;">' : '<div style="width:44px;height:44px;border-radius:8px;background:var(--color-bg-secondary);display:flex;align-items:center;justify-content:center;color:var(--color-text-muted);flex-shrink:0;"><i class="fa fa-image"></i></div>')
                . '<div style="flex:1;min-width:0;font-weight:600;font-size:.88rem;">' . htmlspecialchars($nomLigneCmd) . '</div>'
                . '<div style="color:var(--color-text-muted);font-size:.82rem;white-space:nowrap;">× ' . intval($lgCmd['quantite']) . '</div>'
                . '<div style="font-size:.82rem;white-space:nowrap;">' . number_format($prixUnitCmd, 3, '.', '') . ' DT</div>'
                . '<div style="font-weight:700;font-size:.88rem;white-space:nowrap;min-width:80px;text-align:right;">' . number_format(floatval($lgCmd['total']), 3, '.', '') . ' DT</div>'
                . '</div>';
        }
        $details_html .= '</div>';
    } else {
        $produits_html = '<span style="color:var(--color-text-muted);font-size:.82rem;">Aucun article</span>';
        $details_html = '<div style="padding:10px;color:var(--color-text-muted);font-size:.85rem;">Aucun article dans cette commande.</div>';
    }

    // État : select rapide (changement sans ouvrir le détail, logique stock incluse)
    $etatIdCmd = intval($row['etat']);
    $styleEtatCmd = $etatCmdStyles[$etatIdCmd] ?? ['#F3F4F6', '#374151', '#9CA3AF'];
    $status_html = '<select class="cmd-etat-select" data-id="' . intval($row['id']) . '" data-current="' . $etatIdCmd . '" onchange="changerEtatCommande(this)" style="padding:4px 8px;border-radius:999px;border:1.5px solid ' . $styleEtatCmd[2] . ';background:' . $styleEtatCmd[0] . ';color:' . $styleEtatCmd[1] . ';font-size:.78rem;font-weight:700;cursor:pointer;max-width:190px;">';
    foreach ($etatsCmdOptions as $idEtatCmd => $labelEtatCmd) {
        $status_html .= '<option value="' . intval($idEtatCmd) . '"' . ($idEtatCmd === $etatIdCmd ? ' selected' : '') . '>' . htmlspecialchars($labelEtatCmd) . '</option>';
    }
    $status_html .= '</select>';
    if($row['cmd_express'] != '') {
        $status_html .= " <span class='badge badge-success' style='background:#28a745!important'>Commande express</span>";
    }
    $toggle_html = '<button type="button" class="btn-expand-cmd" data-id="' . intval($row['id']) . '" title="Voir les articles commandés" style="background:none;border:none;cursor:pointer;color:var(--color-primary);font-size:.85rem;padding:4px;"><i class="fa fa-chevron-right cmd-chevron"></i></button>';

    $data[] = array(
        "" => '<input type="checkbox" class="sub_chk_cmd" data-id="'.$row['id'].'" style="position:relative;left:0;opacity:1">',
        "id" => $row['id'],
        "num" => "#" . $row['id'] . "<br/>" . timestampTDtodate($row['date']),
        "client" => $client_display,
        "produits" => $produits_html,
        "details" => $details_html,
        "toggle" => $toggle_html,
        "montant" => afficheChamp($row['total']) . " TND",
        "etat" => $status_html,
        "action" => '<div class="action-buttons">
                        <a href="index.php?r=dcommande&id='.$row['id'].($idclient > 0 ? '&idc='.$idclient : '').'" class="action-btn view-btn" data-tippy-content="Consulter les détails">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </a>
                        <a href="javascript:void(0)" onclick="confirmDeleteCmd('.$row['id'].')" class="action-btn delete-btn" data-tippy-content="Supprimer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                        </a>
                    </div>'
    );
}

// Final Response
$response = array(
    "draw" => $draw,
    "iTotalRecords" => intval($totalRecords),
    "iTotalDisplayRecords" => intval($totalRecordwithFilter),
    "data" => $data
);

header('Content-Type: application/json');
echo json_encode($response);
?>
