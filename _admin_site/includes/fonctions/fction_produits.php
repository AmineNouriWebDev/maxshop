<?php
/*-------------------------------- Produits -------------------------------------------*/

function titreProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
    $titre = isset($data['titre']) ? afficheChamp1($data['titre']) : '';
    // Decode HTML entities (like &eacute;) to ensure correct display in cart and other places
	return html_entity_decode($titre, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
function noteAvisProduits($id)
{
    $requete  = "SELECT note_avis FROM `produits` WHERE `id` = '".intval($id)."' LIMIT 1";
    $resultat = executeRequete($requete);
    $data     = mysqli_fetch_array($resultat);
    return isset($data['note_avis']) ? floatval($data['note_avis']) : 0;
}
function nbAvisProduits($id)
{
    $requete  = "SELECT nb_avis FROM `produits` WHERE `id` = '".intval($id)."' LIMIT 1";
    $resultat = executeRequete($requete);
    $data     = mysqli_fetch_array($resultat);
    return isset($data['nb_avis']) ? intval($data['nb_avis']) : 0;
}
function prixVenteProduits($id, $raw = false)
{
    $requete  = "SELECT prix_vente FROM `produits` WHERE `id` = '" . $id . "'";
    $resultat = executeRequete($requete);
    $data     = mysqli_fetch_array($resultat);
    if (!$data) return '';
    $default_price = $data['prix_vente'];

    // Use combination-based variations table for minimum price
    // First try MIN excluding 0 values
    $reqVar = "SELECT MIN(NULLIF(prix_vente, 0)) as min_pv, MIN(prix_vente) as min_pv_any, COUNT(*) as total_var FROM `produit_variations` WHERE `idproduit` = '" . $id . "'";
    $resVar = executeRequete($reqVar);
    if ($resVar && $dataVar = mysqli_fetch_assoc($resVar)) {
        if ($dataVar['total_var'] > 0) {
            if ($dataVar['min_pv'] !== null) {
                // There's at least one variation with a non-zero price
                $default_price = $dataVar['min_pv'];
            } elseif (floatval($default_price) <= 0 && $dataVar['min_pv_any'] !== null) {
                // All variations have prix_vente=0, but the product's own price is also 0
                // => keep 0, don't override with a worse value
                $default_price = $dataVar['min_pv_any'];
            }
            // else: keep $default_price from products table (which has a valid price)
        }
    }

    if ($raw) return afficheChamp($default_price);
    return afficheChamp($default_price);
}
function prixPromoProduits($id, $raw = false)
{
    $requete  = "SELECT prix_promo, promo_end_date FROM `produits` WHERE `id` = '" . $id . "'";
    $resultat = executeRequete($requete);
    $data     = mysqli_fetch_array($resultat);
    if (!$data) return '';
    
    // Auto-expiration check
    if (!empty($data['promo_end_date']) && strtotime($data['promo_end_date']) < time()) {
        if ($raw) return '0.000';
        return '0.000';
    }

    $default_price = $data['prix_promo'];

    // Use combination-based variations table for minimum promo price
    $reqVar = "SELECT MIN(NULLIF(prix_promo, 0)) as min_pp, MIN(prix_promo) as min_pp_any, COUNT(*) as total_var FROM `produit_variations` WHERE `idproduit` = '" . $id . "'";
    $resVar = executeRequete($reqVar);
    if ($resVar && $dataVar = mysqli_fetch_assoc($resVar)) {
        if ($dataVar['total_var'] > 0) {
            if ($dataVar['min_pp'] !== null) {
                $default_price = $dataVar['min_pp'];
            } elseif (floatval($default_price) <= 0 && $dataVar['min_pp_any'] !== null) {
                $default_price = $dataVar['min_pp_any'];
            }
        }
    }

    if ($raw) return afficheChamp($default_price);
    return afficheChamp($default_price);
}

/**
 * Returns true if this product has at least one combination-based variation
 * with a non-zero prix_vente defined in produit_variations.
 */
function hasVariationPrices($id)
{
    $req = "SELECT COUNT(*) as cnt FROM `produit_variations` WHERE `idproduit` = '" . intval($id) . "' AND prix_vente > 0";
    $res = executeRequete($req);
    if ($res && $data = mysqli_fetch_assoc($res)) {
        return intval($data['cnt']) > 0;
    }
    return false;
}

/**
 * Returns the lowest price variation for a product.
 * Useful for "Add to Cart" from cards to know which variation was picked by default.
 */
function getLowestPriceVariation($id)
{
    $id = intval($id);
    // Find the one with min prix_vente (excluding 0 if possible)
    $req = "SELECT label, prix_vente, prix_promo FROM `produit_variations` 
            WHERE `idproduit` = '$id' AND prix_vente > 0 
            ORDER BY prix_vente ASC LIMIT 1";
    $res = executeRequete($req);
    if ($res && $data = mysqli_fetch_assoc($res)) {
        return $data;
    }
    return null;
}
function courtContenuProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['court_contenu']) ? afficheChamp($data['court_contenu']) : '';
}
function caracteristiqueProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['caracteristique']) ? afficheChamp($data['caracteristique']) : '';
}
function videoProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['video']) ? afficheChamp($data['video']) : '';
}
function quantiteProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['quantite']) ? afficheChamp($data['quantite']) : '';
}
function categorieProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['categorie']) ? afficheChamp($data['categorie']) : '';
}
function categorieBySearchProduits($search)
{
	$requete = "SELECT * FROM `produits` WHERE `titre` LIKE '%".$search."%' OR `link` LIKE '%".nett($search)."%'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['categorie']);
}
function marquesProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['marque']) ? afficheChamp($data['marque']) : '';
}
function typeProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['type']) ? afficheChamp($data['type']) : '';
}
function MarqueProduits($categ)
{
	$requete = "SELECT * FROM `produits` WHERE `categorie` = '".$categ."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['marque']);
}
function etatStockProduits($id) 
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	
	$total_stock = isset($data['quantite']) ? intval($data['quantite']) : 0;
	
	$req_var = "SELECT SUM(quantite) as total_var_qty FROM produit_variations WHERE idproduit='".$id."'";
	$res_var = executeRequete($req_var);
	if ($res_var && $data_var = mysqli_fetch_array($res_var)) {
	    if (intval($data_var['total_var_qty']) > 0) {
	        $total_stock += intval($data_var['total_var_qty']);
	    }
	}
	
	if ($total_stock <= 0) {
		return '0';
	}
	// Disponibilité toujours dérivée des quantités réelles (source de vérité),
	// jamais du drapeau manuel etat_stock qui peut être désynchronisé.
	return '1';
}
function stock_enregistrer_mouvement($connexion, $idproduit, $idvariation, $ancienne_quantite, $nouvelle_quantite, $source, $motif = '', $auteur = '')
{
	if (!$connexion) {
		return;
	}
	static $table_ok = null;
	if ($table_ok === null) {
		$chk = mysqli_query($connexion, "SHOW TABLES LIKE 'stock_mouvements'");
		$table_ok = ($chk && mysqli_num_rows($chk) > 0);
	}
	if (!$table_ok) {
		return;
	}
	$idproduit = intval($idproduit);
	if ($idproduit <= 0) {
		return;
	}
	$ancienne_quantite = max(0, intval($ancienne_quantite));
	$nouvelle_quantite = max(0, intval($nouvelle_quantite));
	$delta = $nouvelle_quantite - $ancienne_quantite;
	if ($delta === 0) {
		return;
	}
	$idvar_sql = ($idvariation === null || intval($idvariation) <= 0) ? 'NULL' : intval($idvariation);
	$source_esc = mysqli_real_escape_string($connexion, (string) $source);
	$motif_esc = mysqli_real_escape_string($connexion, (string) $motif);
	$auteur_esc = mysqli_real_escape_string($connexion, (string) $auteur);
	mysqli_query($connexion, "INSERT INTO stock_mouvements (`idproduit`, `idvariation`, `ancienne_quantite`, `nouvelle_quantite`, `delta`, `source`, `motif`, `auteur`, `datecreation`) VALUES ($idproduit, $idvar_sql, $ancienne_quantite, $nouvelle_quantite, $delta, '$source_esc', '$motif_esc', '$auteur_esc', NOW())");
}
function stock_synchroniser_etat($connexion, $idproduit)
{
	if (!$connexion || intval($idproduit) <= 0) {
		return;
	}
	mysqli_query($connexion, "UPDATE produits SET etat_stock = IF(quantite + COALESCE((SELECT SUM(quantite) FROM produit_variations WHERE idproduit = produits.id), 0) > 0, '1', '0') WHERE id = " . intval($idproduit));
}
function afficheAccueilProduits($id) 
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['afficher_accueil']) ? afficheChamp($data['afficher_accueil']) : '';
}
function linkProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['link']) ? afficheChamp($data['link']) : '';
}
function ancreProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['ancre']) ? afficheChamp($data['ancre']) : '';
}

function vodProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['nbr_vod']);
}
function chaineHdProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['nbr_chaine_hd']);
}
function delaiProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['delai']);
}

function ApercuProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['photo']);
}

function photoProduits($id)
{
	global $logo;
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	return '<img src="../media/products/'.afficheChamp($data['photo']).'" border="0" width="60" height="60" style="object-fit:contain" class="mr-2" />';
	}
	else{
	return '<img src="../media/site/'.$logo.'" border="0" width="60"  height="60" style="object-fit:contain" class="mr-2" />';
	}
}

function photoProduitsSite($id)
{
	global $logo;
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	return 'media/products/'.afficheChamp($data['photo']);
	} else { return 'media/site/'.$logo; }
}

function ordreProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['ordre'];
}
function statusProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['etat'];
}
function auteurProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['auteur'];
}
function rqProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['remarque'];
}
function datecreationProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return timestampTDtodate($data['datecreation']);
}
function etatProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['etat']) && $data['etat']=="1"){
	return '<img src="images/tick.gif" />';
	}
	else{
	return '<img src="images/del.png" />';
	}
}

function supprimerProduits($id)
{
    $requete = 'SELECT * FROM `produits` WHERE `id` = "'.$id.'"';
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	$image 	= afficheChamp($data['photo']);
	if($image!="") unlink("../media/products/".nett($image));
    executeRequete("DELETE FROM `produits` WHERE `id` = '".$id."'");
    return true;
}

function titrePageProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp1($data['titre_page']);
}
function keywordsProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['keywords']);
}
function descriptionProduits($id)
{
	$requete = "SELECT * FROM `produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['description']);
}

function caracteristiques_prod($idcarac,$idproduit)
{
	$requete = "SELECT * FROM `caracteristique_prod` WHERE `idproduit` = '".$idproduit."' and `idcarac` = '".$idcarac."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['id']) && $data['id']!=""){
	return true;
	}
	else{
	return false;
	}
}
function caracteristiques_val_prod($idcarac,$idproduit,$valeur)
{
	$requete = "SELECT * FROM `caracteristique_prod` WHERE `idproduit` = '".$idproduit."' and `idcarac` = '".$idcarac."' and `valeur` = '".$valeur."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['id']) && $data['id']!=""){
	return true;
	}
	else{
	return false;
	}
}

/*-------------------------------- Abonnement -------------------------------------------*/

function titreAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['titre']);
}
function prixVenteAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['prix_vente']);
}
function caracteristiqueAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['caracteristique']);
}
function quantiteAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['quantite']);
}
function categorieAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['categorie']);
}
function marqueAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['marque']);
}
function MarqueAbonnement($categ)
{
	$requete = "SELECT * FROM `abonnements` WHERE `categorie` = '".$categ."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['marque']);
}
function etatStockAbonnements($id) 
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if (isset($data['quantite']) && intval($data['quantite']) <= 0) {
		return '0';
	}
	return afficheChamp($data['etat_stock']);
}
function afficheAccueilAbonnements($id) 
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['afficher_accueil']);
}
function linkAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['link']);
}
function ancreAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['ancre']);
}

function ordreAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['ordre'];
}
function statusAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['etat'];
}

function supprimerAbonnements($id){
    $requete = 'SELECT * FROM `abonnements` WHERE `id` = "'.$id.'"';
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
    executeRequete("DELETE FROM `abonnements` WHERE `id` = '".$id."'");
    return true;
}

function vodAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['nbr_vod']);
}
function chaineHdAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['nbr_chaine_hd']);
}
function delaiAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['delai']);
}


function ApercuAbonnements($id)
{
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['photo']);
}

function photoAbonnements($id)
{
	global $logo;
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	return '<img src="../media/products/'.afficheChamp($data['photo']).'" border="0" width="60" height="60" style="object-fit:contain" class="mr-2" />';
	}
	else{
	return '<img src="../media/site/'.$logo.'" border="0" width="60"  height="60" style="object-fit:contain" class="mr-2" />';
	}
}

function photoAbonnementsSite($id)
{
	global $logo;
	$requete = "SELECT * FROM `abonnements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	return 'media/products/'.afficheChamp($data['photo']);
	} else { return 'media/site/'.$logo; }
}

/*-------------------------------- Equipement -------------------------------------------*/
function titreEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp1($data['titre']);
}
function caracteristiqueEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp1($data['caracteristique']);
}
function quantiteEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['quantite']);
}
function linkEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['link']);
}
function PrixVenteEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['prix_vente']);
}
function etatStockEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if (isset($data['quantite']) && intval($data['quantite']) <= 0) {
		return '0';
	}
	return afficheChamp($data['etat_stock']);
}

function categorieEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['categorie']);
}

function marqueEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['marque']);
}

function MarqueEquipement($categ)
{
	$requete = "SELECT * FROM `equipements` WHERE `categorie` = '".$categ."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['marque']);
}
function ancreEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['ancre']);
}
function ApercuEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['photo']);
}

function photoEquipements($id)
{
	global $logo;
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	return '<img src="../media/products/'.afficheChamp($data['photo']).'" border="0" width="60" height="60" style="object-fit:contain" class="mr-2" />';
	}
	else{
	return '<img src="../media/site/'.$logo.'" border="0" width="60"  height="60" style="object-fit:contain" class="mr-2" />';
	}
}

function photoEquipementsSite($id)
{
	global $logo;
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	return 'media/products/'.afficheChamp($data['photo']);
	} else { return 'media/site/'.$logo; }
}
function ordreEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['ordre'];
}
function statusEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['etat'];
}
function etatEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['etat']) && $data['etat']=="1"){
	return '<img src="images/tick.gif" />';
	}
	else{
	return '<img src="images/del.png" />';
	}
}

function supprimerEquipements($id){
    $requete = 'SELECT * FROM `equipements` WHERE `id` = "'.$id.'"';
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	$image 	= afficheChamp($data['photo']);
	if($image!="") unlink("../media/products/".nett($image));
    executeRequete("DELETE FROM `equipements` WHERE `id` = '".$id."'");
    return true;
}

function titre_pageEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp1($data['titre_page']);
}
function keywordsEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['keywords']);
}
function descriptionEquipements($id)
{
	$requete = "SELECT * FROM `equipements` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['description']);
}



/*-------------------------------- Caracteristiques -------------------------------------------*/


function titreCaracteristiques($id)
{
	$requete = "SELECT * FROM `caracteristiques` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if (!$data) return '';
	return afficheChamp($data['titre']);
}
function valeurCaracteristiques($id)
{
	$requete = "SELECT * FROM `valeur_caracteristique` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if (!$data) return '';
	return afficheChamp($data['valeur']);
}
function idvaleurCaracteristiques($id)
{
	$requete = "SELECT * FROM `valeur_caracteristique` WHERE `valeur` LIKE '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if (!$data) return '';
	return afficheChamp($data['id']);
}
function idcaracCaracteristiques($id)
{
	$requete = "SELECT * FROM `valeur_caracteristique` WHERE `valeur` LIKE '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['idcarac']);
}
function linkCaracteristiques($id)
{
	$requete = "SELECT * FROM `caracteristiques` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['link']);
}

function ordreCaracteristiques($id)
{
	$requete = "SELECT * FROM `caracteristiques` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['ordre'];
}
function statusCaracteristiques($id)
{
	$requete = "SELECT * FROM `caracteristiques` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return $data['etat'];
}

function supprimerCaracteristiques($id){
    $requete = 'SELECT * FROM `caracteristiques` WHERE `id` = "'.$id.'"';
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
    // Nettoyer les affectations aux catégories (migration 000009)
    global $connexion;
    if ($connexion) {
        $chkCc = mysqli_query($connexion, "SHOW TABLES LIKE 'caracteristiques_categories'");
        if ($chkCc && mysqli_num_rows($chkCc) > 0) {
            mysqli_query($connexion, "DELETE FROM caracteristiques_categories WHERE idcaracteristique = " . intval($id));
        }
    }
    executeRequete("DELETE FROM `caracteristiques` WHERE `id` = '".$id."'");
    return true;
}
/*-------------------------------- images produit -------------------------------------------*/


function supprimerimagessupplimentaires($id){
	$requete = 'SELECT * FROM `images_produit` WHERE `id` = "'.$id.'"';
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	
	$image 	= $data['image'];
	if($image!="") unlink("../media/products/".nett($image));
	executeRequete("DELETE FROM `images_produit` WHERE `id` = '".$id."'");
    return true;
}

function imagesproduit($id)
{
	$requete = "SELECT * FROM `images_produit` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['image']);
}

function imagesproduitSite($id)
{
	global $logo;
	$requete = "SELECT * FROM `images_produit` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['image']) && $data['image']!=""){
	return 'media/products/'.afficheChamp($data['image']);
	}else {
	return 'media/site/'.$logo;
	}
}

function imgproduit($id)
{
	$requete = "SELECT * FROM `images_produit` WHERE `id_produit` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return isset($data['image']) ? afficheChamp($data['image']) : '';
}

/*-------------------------------------------------------------------------*/


function countProduits($perPage){
	
	$per_page=$perPage;
	
	$requete  = "SELECT COUNT(id) AS NBP FROM `equipements` WHERE `etat` = 1 ";
	
	$res      = executeRequete($requete);	
	
	$data  	  = mysqli_fetch_array($res);
	
	$requete1 = "SELECT COUNT(id) AS NBP FROM `abonnements` WHERE `etat` = 1 ";
	
	$res1     = executeRequete($requete1);	
	
	$data1 	  = mysqli_fetch_array($res1);
	
	$nbTotalPage	= $data["NBP"] + $data1["NBP"];
	
	$nbPage= ceil($nbTotalPage / $per_page);
	
	return $nbPage;
}

function limitCount_1($count,$PerPage){
	
	$per_page=$PerPage;
	
	$nbPage= $count;
	
	$limit_starting = ($nbPage - 1 )* $per_page;
	
	return $limit_starting;
}
function limitCount_2($count,$PerPage){
	
	$per_page=$PerPage;
	
	$nbPage= $count;
	
	$limit_Ending = ($per_page )* $nbPage;
	
	return $limit_Ending;
}
/*--------------------------------- Marques -----------------------------------*/



/*-------------------------------- Fiche technique produit -------------------------------------------*/

function supprimerFichesTechniques($id){
	$requete = 'SELECT * FROM `fichestechniques` WHERE `id` = "'.$id.'"';
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	
	$fiche 	= $data['fiche'];
	if($fiche!="") unlink("../media/fiches_techniques/".nett($fiche));
	executeRequete("DELETE FROM `fichestechniques` WHERE `id` = '".$id."'");
    return true;
}

function fichesTechniques($id)
{
	$requete = "SELECT * FROM `fichestechniques` WHERE `idproduit` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['fiche']);
}
function detailfichesTechniques($id)
{
	$requete = "SELECT * FROM `fichestechniques` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['detail']);
}
function detailfichesTechniquesSite($id)
{
	$requete = "SELECT * FROM `fichestechniques` WHERE `idproduit` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['detail']);
}

function fichesTechniquesSite($id)
{
	$requete = "SELECT * FROM `fichestechniques` WHERE `idproduit` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['fiche']) && $data['fiche']!=""){
	return '../media/fiches_techniques/'.afficheChamp($data['fiche']);
	}else {
	return '';
	}
}

/*-------------------------------- Fiche technique produit -------------------------------------------*/

function supprimerfacilitePaiement($id){
	executeRequete("DELETE FROM `facilte_paiement` WHERE `id` = '".$id."'");
    return true;
}

function facilitePaiement($id)
{
	$requete = "SELECT * FROM `facilte_paiement` WHERE `idproduit` = '".$id."'";
	$resultat = executeRequete($requete);
	$numRows = mysqli_num_rows($resultat);
	return $numRows;
}
function detailfacilitePaiement($id)
{
	$requete = "SELECT * FROM `facilte_paiement` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['detail']);
}
function rqfacilitePaiement($id)
{
	$requete = "SELECT * FROM `facilte_paiement` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['remarque']);
}
function prixfacilitePaiement($id)
{
	$requete = "SELECT * FROM `facilte_paiement` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['prix']);
}




?>