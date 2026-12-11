<?php
if(isset($_GET['action']) && $_GET['action'] == 'del_color_img' && isset($_GET['img_id'])) {
    $img_id = intval($_GET['img_id']);
    $prod_id = intval($_GET['id']);
    
    $q_img = executeRequete("SELECT image_path FROM produit_images_couleurs WHERE id='$img_id'");
    if($r_img = mysqli_fetch_assoc($q_img)) {
        $file_path = "../media/products/" . $r_img['image_path'];
        if(file_exists($file_path)) {
            unlink($file_path);
        }
        executeRequete("DELETE FROM produit_images_couleurs WHERE id='$img_id'");
    }
    
    // Redirect back to avoid resubmission on refresh
    phpToastRedirect("Image supprimée avec succès !", "index.php?r=mproduits&id=$prod_id&start=" . ($_GET['start'] ?? 0), "success");
    exit();
}

if(isset($_GET['action']) && $_GET['action'] == 'del_main_img' && isset($_GET['id'])) {
    $prod_id = intval($_GET['id']);
    $q_img = executeRequete("SELECT photo FROM produits WHERE id='$prod_id'");
    if($r_img = mysqli_fetch_assoc($q_img)) {
        $photo_path = $r_img['photo'];
        if(!empty($photo_path)) {
            $file_path = "../media/products/" . $photo_path;
            if(file_exists($file_path)) unlink($file_path);
        }
        executeRequete("UPDATE produits SET photo='' WHERE id='$prod_id'");
    }
    phpToastRedirect("Photo principale supprimée !", "index.php?r=mproduits&id=$prod_id&start=" . ($_GET['start'] ?? 0), "success");
    exit();
}

if(isset($_GET['action']) && $_GET['action'] == 'del_sec_img' && isset($_GET['img_id'])) {
    $img_id = intval($_GET['img_id']);
    $prod_id = intval($_GET['id']);
    include_once("includes/fonctions/fction_produits.php");
    supprimerimagessupplimentaires($img_id);
    phpToastRedirect("Image secondaire supprimée !", "index.php?r=mproduits&id=$prod_id&start=" . ($_GET['start'] ?? 0), "success");
    exit();
}

if (isset($_POST['action']) && $_POST['action'] == "mod") {
    // START DEBUG
    file_put_contents('debug_post_log.txt', date('Y-m-d H:i:s') . "\n" . print_r($_POST, true) . "\n", FILE_APPEND);
    file_put_contents('debug_html_state.txt', $_POST['debug_html_container_state'] ?? 'MISSING');
    // END DEBUG
    
    $id                  = intval($_POST['id']);
    $titre               = FormChampSpeciaux(formReception($_POST['titre']));
    $court_contenu       = formReception($_POST['court_contenu']);
    $contenu             = formReception($_POST['contenu']);
    $categorie           = intval($_POST['categorie']);
    $prix_vente          = (float)str_replace(',', '.', formReception($_POST['prix_vente']));
    $prix_promo          = (float)str_replace(',', '.', formReception($_POST['prix_promo']));
    // Stock : quantite et etat_stock ne sont plus modifies ici (gestionnaire de stock uniquement).
    $marque              = intval($_POST['marque']);
    $duree               = formReception($_POST['duree']);
    $afficher_accueil    = intval($_POST['afficher_accueil']);
    $remarque            = formReception($_POST['remarque']);
    $video               = formReception($_POST['video']);
    $nbr_vod             = formReception($_POST['nbr_vod']);
    $nbr_chaine_hd       = formReception($_POST['nbr_chaine_hd']);
    $type                = formReception($_POST['type']);
    $ordre               = intval($_POST['ordre']);
    $etat                = intval($_POST['etat']);
    $titre_page          = FormChampSpeciaux(formReception($_POST['titre_page']));
    $keywords            = formReception($_POST['keywords']);
    $description         = formReception($_POST['description']);
    $ancre               = isset($_POST['ancre']) ? formReception($_POST['ancre']) : 'Commander';
    $note_avis           = round(min(5, max(0, floatval(str_replace(',','.',$_POST['note_avis'] ?? 0)))), 2);
    $nb_avis             = intval($_POST['nb_avis'] ?? 0);
    
    // SEO: Handle link change and archive old one for 301 redirection
    $q_old = executeRequete("SELECT `link`, `link_old` FROM `produits` WHERE `id` = '$id'");
    $r_old = mysqli_fetch_assoc($q_old);
    $old_link_db = $r_old['link'];
    
    $link = nett($_POST['titre']);
    
    if ($link !== $old_link_db && !empty($old_link_db)) {
        // Archive the current link as 'old' before it gets overwritten
        executeRequete("UPDATE `produits` SET `link_old` = '$old_link_db' WHERE `id` = '$id'");
        // Also add to the secondary redirect table for unlimited history
        $old_link_esc = mysqli_real_escape_string($connexion, $old_link_db);
        executeRequete("INSERT INTO `produits_redirects` (`id_produit`, `old_link`) VALUES ('$id', '$old_link_esc')");
    }
    
    // Single optimized update query
    $query = "UPDATE `produits` SET 
                `titre` = '$titre', 
                `court_contenu` = '$court_contenu', 
                `categorie` = '$categorie', 
                `prix_vente` = '$prix_vente', 
                `prix_promo` = '$prix_promo',
                `nbr_vod` = '$nbr_vod',
                `nbr_chaine_hd` = '$nbr_chaine_hd',
                `delai` = '$duree',
                `afficher_accueil` = '$afficher_accueil',
                `marque` = '$marque',
                `type` = '$type', 
                `caracteristique` = '$contenu', 
                `ordre` = '$ordre', 
                `ancre` = '$ancre', 
                `etat` = '$etat', 
                `link` = '$link', 
                `titre_page` = '$titre_page', 
                `keywords` = '$keywords', 
                `description` = '$description', 
                `remarque` = '$remarque', 
                `video` = '$video',
                `note_avis` = '$note_avis',
                `nb_avis` = '$nb_avis'
              WHERE `id` = '$id'";
    
    executeRequete($query);
    
    // Convert Image to WebP Helper
    if (!function_exists('convertAndSaveWebP')) {
        function convertAndSaveWebP($source, $destination_base) {
            $info = @getimagesize($source);
            if ($info === false) return false;
            $mime = $info['mime'];
            $image = false;
            if ($mime == 'image/jpeg' && function_exists('imagecreatefromjpeg')) $image = @imagecreatefromjpeg($source);
            elseif ($mime == 'image/png' && function_exists('imagecreatefrompng')) {
                $image = @imagecreatefrompng($source);
                if($image) {
                    imagepalettetotruecolor($image);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                }
            } elseif ($mime == 'image/webp' && function_exists('imagecreatefromwebp')) $image = @imagecreatefromwebp($source);
            elseif ($mime == 'image/gif' && function_exists('imagecreatefromgif')) $image = @imagecreatefromgif($source);
            
            if ($image !== false && function_exists('imagewebp')) {
                $final_dest = $destination_base . '.webp';
                imagewebp($image, $final_dest, 80);
                imagedestroy($image);
                return basename($final_dest);
            }
            return false;
        }
    }

    // Galerie unifiée : l'ordre est défini par glisser-déposer sur la page
    // (photos_order = JSON [{t:main} | {t:sec,id} | {t:new,i}]).
    // La reconstruction ci-dessous garantit que l'ordre affiche dans
    // l'administration est exactement celui de la page produit publique :
    // 1re image = produits.photo (principale), suivantes = images_produit dans l'ordre.
    $first_image_replaced = false;
    $photosOrder = (isset($_POST['photos_order']) && $_POST['photos_order'] !== '') ? json_decode($_POST['photos_order'], true) : null;
    if (is_array($photosOrder)) {
        $resOldMain = executeRequete("SELECT photo FROM produits WHERE id = '$id'");
        $oldMain = ($resOldMain && ($rOldMain = mysqli_fetch_assoc($resOldMain))) ? (string) $rOldMain['photo'] : '';
        $oldSecs = [];
        $resOldSecs = executeRequete("SELECT id, image FROM images_produit WHERE id_produit = '$id' ORDER BY id ASC");
        if ($resOldSecs) {
            while ($rOldSec = mysqli_fetch_assoc($resOldSecs)) {
                $oldSecs[intval($rOldSec['id'])] = (string) $rOldSec['image'];
            }
        }

        // Convertir les nouveaux fichiers dans l'ordre du champ d'upload
        $uploadedNames = [];
        if (isset($_FILES['photos'])) {
            $file_count = count($_FILES['photos']['name']);
            for ($i = 0; $i < $file_count; $i++) {
                if ($_FILES['photos']['error'][$i] == 0 && $_FILES['photos']['size'][$i] > 0) {
                    $tmp_name = $_FILES['photos']['tmp_name'][$i];
                    $orig_name = pathinfo($_FILES['photos']['name'][$i], PATHINFO_FILENAME);
                    $base_name = preg_replace('/[^A-Za-z0-9\-]/', '', $id . "-produits-" . time() . "-" . $i . "-" . $orig_name);
                    $dest_base = "../media/products/" . $base_name;
                    $webp_name = convertAndSaveWebP($tmp_name, $dest_base);
                    if ($webp_name) {
                        $uploadedNames[] = $webp_name;
                    } else {
                        $ext = pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION);
                        copy($tmp_name, $dest_base . "." . $ext);
                        $uploadedNames[] = $base_name . "." . $ext;
                    }
                }
            }
        }

        $finalImages = [];
        $usedUploads = [];
        foreach ($photosOrder as $tok) {
            if (!is_array($tok) || !isset($tok['t'])) {
                continue;
            }
            if ($tok['t'] === 'main' && $oldMain !== '') {
                $finalImages[] = $oldMain;
            } elseif ($tok['t'] === 'sec' && isset($oldSecs[intval($tok['id'] ?? 0)])) {
                $finalImages[] = $oldSecs[intval($tok['id'])];
            } elseif ($tok['t'] === 'new' && isset($uploadedNames[intval($tok['i'] ?? -1)])) {
                $finalImages[] = $uploadedNames[intval($tok['i'])];
                $usedUploads[intval($tok['i'])] = true;
            }
        }
        // Fichiers envoyes sans passer par la galerie JS : ajoutes a la fin
        foreach ($uploadedNames as $idxUp => $nameUp) {
            if (!isset($usedUploads[$idxUp])) {
                $finalImages[] = $nameUp;
            }
        }

        // Supprimer les fichiers retires de la galerie
        foreach (array_merge([$oldMain], array_values($oldSecs)) as $oldFile) {
            if ($oldFile !== '' && !in_array($oldFile, $finalImages, true)) {
                $oldPath = "../media/products/" . $oldFile;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        executeRequete("DELETE FROM images_produit WHERE id_produit = '$id'");
        $mainEsc = mysqli_real_escape_string($connexion, $finalImages[0] ?? '');
        executeRequete("UPDATE produits SET photo = '$mainEsc' WHERE id = '$id'");
        foreach (array_slice($finalImages, 1) as $imgName) {
            $imgEsc = mysqli_real_escape_string($connexion, $imgName);
            mysqli_query($connexion, "INSERT INTO images_produit (id_produit, image) VALUES ('$id', '$imgEsc')");
        }
        $first_image_replaced = !empty($finalImages);
    } elseif (isset($_FILES['photos'])) {
        // Repli historique (sans galerie JS) : 1re image = principale, suivantes ajoutees
	    $file_count = count($_FILES['photos']['name']);
        for($i = 0; $i < $file_count; $i++) {
            if($_FILES['photos']['error'][$i] == 0 && $_FILES['photos']['size'][$i] > 0) {
                $tmp_name = $_FILES['photos']['tmp_name'][$i];
                $orig_name = pathinfo($_FILES['photos']['name'][$i], PATHINFO_FILENAME);
                $base_name = preg_replace('/[^A-Za-z0-9\-]/', '', $id."-produits-".time()."-".$i."-".$orig_name);
                $dest_base = "../media/products/" . $base_name;
                
                $webp_name = convertAndSaveWebP($tmp_name, $dest_base);
                $final_name = "";
                if($webp_name) {
                    $final_name = $webp_name;
                } else {
                    $ext = pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION);
                    copy($tmp_name, $dest_base . "." . $ext);
                    $final_name = $base_name.".".$ext;
                }
                
                if (!$first_image_replaced) {
                    executeRequete("UPDATE `produits` SET `photo` = '$final_name' WHERE `id` = '$id'");
                    $first_image_replaced = true;
                } else {
                    mysqli_query($connexion, "INSERT INTO images_produit (id_produit, image) VALUES ('$id', '$final_name')");
                }
            }
        }
	}
    
    // Couleurs & Multi Uploads WebP
    if(isset($_POST['couleurs_selected'])) {
        $couleurs_selected = $_POST['couleurs_selected'];
        executeRequete("DELETE FROM `produit_couleurs` WHERE `idproduit` = '$id'");
        foreach($couleurs_selected as $idcouleur) {
            $idcouleur = intval($idcouleur);
            mysqli_query($connexion, "INSERT INTO produit_couleurs (idproduit, idcouleur) VALUES ('$id', '$idcouleur')");
            
            $input_name = "photos_couleur_" . $idcouleur;
            if(isset($_FILES[$input_name])) {
                $file_count = count($_FILES[$input_name]['name']);
                for($i=0; $i<$file_count; $i++) {
                    if($_FILES[$input_name]['error'][$i] == 0 && $_FILES[$input_name]['size'][$i] > 0) {
                        $tmp_name = $_FILES[$input_name]['tmp_name'][$i];
                        $orig_name = pathinfo($_FILES[$input_name]['name'][$i], PATHINFO_FILENAME);
                        $base_name = preg_replace('/[^A-Za-z0-9\-]/', '', $id."-c".$idcouleur."-".time()."-".$i."-".$orig_name);
                        $dest_base = "../media/products/" . $base_name;
                        
                        $webp_name = convertAndSaveWebP($tmp_name, $dest_base);
                        $final_name = "";
                        if($webp_name) {
                            $final_name = $webp_name;
                        } else {
                            $ext = pathinfo($_FILES[$input_name]['name'][$i], PATHINFO_EXTENSION);
                            copy($tmp_name, $dest_base . "." . $ext);
                            $final_name = $base_name.".".$ext;
                        }

                        if($final_name) {
                            mysqli_query($connexion, "INSERT INTO produit_images_couleurs (idproduit, idcouleur, image_path) VALUES ('$id', '$idcouleur', '$final_name')");
                            if (!isset($first_image_replaced) || !$first_image_replaced) {
                                $check_photo = mysqli_fetch_array(executeRequete("SELECT photo FROM produits WHERE id='$id'"));
                                if (empty($check_photo['photo']) || $check_photo['photo'] == 'image_non_dispo.jpg') {
                                    executeRequete("UPDATE `produits` SET `photo` = '$final_name' WHERE `id` = '$id'");
                                    $first_image_replaced = true;
                                }
                            }
                        }
                    }
                }
            }
        }
    } else {
        executeRequete("DELETE FROM `produit_couleurs` WHERE `idproduit` = '$id'");
    }

    // ── Save Characteristics and Variations ONLY IF data is confirmed as loaded in UI ──
    if (isset($_POST['variation_data_loaded']) && $_POST['variation_data_loaded'] == '1') {
        // Characteristics — save selected values
        $valeurs = isset($_POST['valeurs']) ? $_POST['valeurs'] : [];
        
        // Safety: if valeurs is empty but product had characteristics before, check if this is a real clear
        // We rely on the 'carac_cleared_confirmed' flag for intentional clears
        $carac_cleared = isset($_POST['carac_cleared_confirmed']) && $_POST['carac_cleared_confirmed'] == '1';
        $existing_caracs = mysqli_query($connexion, "SELECT COUNT(*) as cnt FROM `caracteristique_prod` WHERE `idproduit` = '$id'");
        $existing_carac_count = ($r = mysqli_fetch_assoc($existing_caracs)) ? intval($r['cnt']) : 0;
        
        if (!empty($valeurs) || $carac_cleared || $existing_carac_count == 0) {
            executeRequete("DELETE FROM `caracteristique_prod` WHERE `idproduit` = '$id'");
            foreach ($valeurs as $valId) {
                $valId = intval($valId);
                $q = mysqli_query($connexion, "SELECT idcarac FROM valeur_caracteristique WHERE id='$valId'");
                if ($row = mysqli_fetch_assoc($q)) {
                    $idcarac = $row['idcarac'];
                    $req1 = "INSERT INTO `caracteristique_prod` (`idproduit`,`idcarac`,`valeur`) VALUES ('$id', '$idcarac', '$valId')";
                    mysqli_query($connexion, $req1);
                }
            }
        }
        
        // Combination-based prices (produit_variations)
        $all_variations = [];
        
        // From JS-rendered price table (using JSON to bypass browser parser quirks)
        $variations_submitted = [];
        if (!empty($_POST['variations_json'])) {
            $variations_submitted = json_decode($_POST['variations_json'], true);
        } elseif (isset($_POST['variations']) && is_array($_POST['variations'])) {
            $variations_submitted = $_POST['variations'];
        }

        if (!empty($variations_submitted)) {
            foreach ($variations_submitted as $postKey => $var) {
                // Determine original key from the hidden format, or fall back to key mapping
                $vids_raw = isset($var['valeurs_ids']) ? trim($var['valeurs_ids']) : '';
                if ($vids_raw === '') {
                    $vids_raw = str_replace('_', ',', trim((string)$postKey));
                }
                if ($vids_raw === '') continue;
                
                $vids_arr = explode(',', $vids_raw);
                // We map them to string because color IDs have 'c_' prefix
                $vids_arr = array_map('trim', $vids_arr);
                sort($vids_arr, SORT_STRING);
                $vids = implode(',', $vids_arr);
                
                $pv = isset($var['prix_vente']) && $var['prix_vente'] !== '' ? floatval($var['prix_vente']) : 0;
                $pp = isset($var['prix_promo']) && $var['prix_promo'] !== '' ? floatval($var['prix_promo']) : 0;
                $qty = isset($var['quantite']) && $var['quantite'] !== '' ? intval($var['quantite']) : 0;
                $vlabel = isset($var['label']) ? $var['label'] : '';
                
                if ($pv > 0 || $pp > 0 || $qty > 0 || isset($var['quantite'])) {
                    $all_variations[$vids] = ['pv' => $pv, 'pp' => $pp, 'label' => $vlabel, 'qty' => $qty];
                }
            }
        }
        
        // From hidden fallback fields (pre-populated from DB on page load)
        // Safety: only use fallback if JS UI failed to load and render
        if ($_POST['variation_data_loaded'] != '1' && isset($_POST['var_fallback']) && is_array($_POST['var_fallback'])) {
            foreach ($_POST['var_fallback'] as $fb) {
                // Read vids from the dedicated hidden field (not the array key)
                $vids = isset($fb['vids']) ? trim($fb['vids']) : '';
                if ($vids === '') continue;
                
                // Normalize the key (sort IDs) for consistency
                $vids_arr = explode(',', $vids);
                $vids_arr = array_map('trim', $vids_arr);
                sort($vids_arr, SORT_STRING);
                $vids = implode(',', $vids_arr);
                
                // Use fallback only to restore existing data if JS failed
                if (!isset($all_variations[$vids])) {
                    $pv = isset($fb['pv']) && $fb['pv'] !== '' ? floatval($fb['pv']) : 0;
                    $pp = isset($fb['pp']) && $fb['pp'] !== '' ? floatval($fb['pp']) : 0;
                    $qty = isset($fb['qty']) && $fb['qty'] !== '' ? intval($fb['qty']) : 0;
                    $vlabel = isset($fb['label']) ? $fb['label'] : '';
                    if ($pv > 0 || $pp > 0 || $qty > 0 || isset($fb['qty'])) {
                        $all_variations[$vids] = ['pv' => $pv, 'pp' => $pp, 'label' => $vlabel, 'qty' => $qty];
                    }
                }
            }
        }
        
        // Check existing variations in DB
        $existing_vars_q = mysqli_query($connexion, "SELECT COUNT(*) as cnt FROM `produit_variations` WHERE `idproduit` = '$id'");
        $existing_vars_count = ($rv = mysqli_fetch_assoc($existing_vars_q)) ? intval($rv['cnt']) : 0;
        $var_cleared = isset($_POST['var_cleared_confirmed']) && $_POST['var_cleared_confirmed'] == '1';
        
        // Stock des variations : conserve tel quel (modification uniquement
        // depuis le gestionnaire de stock, avec journalisation).
        $existingQtyByVids = [];
        $resExVar = mysqli_query($connexion, "SELECT valeurs_ids, quantite FROM produit_variations WHERE idproduit = '$id'");
        if ($resExVar) {
            while ($rExVar = mysqli_fetch_assoc($resExVar)) {
                $existingQtyByVids[(string) $rExVar['valeurs_ids']] = max(0, intval($rExVar['quantite']));
            }
        }

        // Only update variations if we have new data OR user explicitly cleared them
        if (!empty($all_variations) || $var_cleared || $existing_vars_count == 0) {
            executeRequete("DELETE FROM `produit_variations` WHERE `idproduit` = '$id'");
            foreach ($all_variations as $vids => $var) {
                $vids_esc = mysqli_real_escape_string($connexion, (string)$vids);
                $pv_val = ($var['pv'] > 0) ? "'" . floatval($var['pv']) . "'" : '0';
                $pp_val = ($var['pp'] > 0) ? "'" . floatval($var['pp']) . "'" : '0';
                $qty_val = "'" . (isset($existingQtyByVids[(string) $vids]) ? $existingQtyByVids[(string) $vids] : 0) . "'";
                $vlabel_esc = mysqli_real_escape_string($connexion, $var['label']);
                $q_var = "INSERT INTO `produit_variations` (`idproduit`,`valeurs_ids`,`label`,`prix_vente`,`prix_promo`,`quantite`) VALUES ('$id','$vids_esc','$vlabel_esc',$pv_val,$pp_val,$qty_val)";
                mysqli_query($connexion, $q_var);
            }

            // Sync main product price with the lowest variation
            $resMin = mysqli_query($connexion, "SELECT MIN(NULLIF(prix_vente, 0)) as min_v, MIN(NULLIF(prix_promo, 0)) as min_p FROM produit_variations WHERE idproduit = '$id'");
            if ($rowMin = mysqli_fetch_assoc($resMin)) {
                if ($rowMin['min_v'] > 0) {
                    $min_v = floatval($rowMin['min_v']);
                    $min_p = floatval($rowMin['min_p'] ?: 0);
                    executeRequete("UPDATE `produits` SET `prix_vente` = '$min_v', `prix_promo` = '$min_p' WHERE `id` = '$id'");
                }
            }
        }
    }

    stock_synchroniser_etat($connexion, $id);

    // ── Badges de garantie (Mise à jour) ────────────────────────────
    executeRequete("DELETE FROM `produits_badges` WHERE `id_produit` = '$id'");
    if (isset($_POST['badges']) && is_array($_POST['badges'])) {
        foreach ($_POST['badges'] as $badge) {
            $b_txt = trim(formReception($badge['texte']));
            $b_ico = trim(formReception($badge['icone']));
            if ($b_txt !== '') {
                $b_txt_esc = mysqli_real_escape_string($connexion, $b_txt);
                $b_ico_esc = mysqli_real_escape_string($connexion, $b_ico);
                mysqli_query($connexion, "INSERT INTO `produits_badges` (`id_produit`, `texte`, `icone`) VALUES ('$id', '$b_txt_esc', '$b_ico_esc')");
            }
        }
    }
    
    // Success notification and redirect
    phpToastRedirect("Produit modifié avec succès !", 'index.php?r=produits&start=' . ($_GET['start'] ?? 0), 'success');
    exit();
}
?>

                <div class="row">
                    <div class="col-12">
                        <div class="admin-card">
                            <div class="admin-card-header">
								<div class="admin-card-title">
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;color:var(--color-primary);">
										<path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.158 3.71 3.71 1.159-1.159a2.625 2.625 0 0 0 0-3.71ZM19.513 8.199l-3.71-3.71-12.15 12.152a3 3 0 0 0-.853 1.5l-1.09 4.364a.75.75 0 0 0 .907.908l4.365-1.09a3 3 0 0 0 1.5-.853L19.513 8.2Z"/>
									</svg>
									Modifier le produit
								</div>
                            </div>
                            <div class="admin-card-body">
                                <form method="POST" enctype="multipart/form-data" novalidate="novalidate" onsubmit="return prepareVariationsSubmit();">
                                    <input type="hidden" name="variations_json" id="variations_json" value="">
                                    <script>
                                    function prepareVariationsSubmit() {
                                        var variations = {};
                                        $('#carac-prices-container input[data-field="pv"]').each(function() {
                                            var key = $(this).attr('data-combo-key');
                                            var postKey = key.replace(/,/g, '_');
                                            if (!variations[postKey]) variations[postKey] = {};
                                            variations[postKey]['prix_vente'] = $(this).val();
                                            variations[postKey]['valeurs_ids'] = key;
                                            var labelInput = $(this).closest('div').parent().find('input[name*="[label]"]');
                                            variations[postKey]['label'] = labelInput.length ? labelInput.val() : '';
                                        });
                                        $('#carac-prices-container input[data-field="pp"]').each(function() {
                                            var key = $(this).attr('data-combo-key');
                                            var postKey = key.replace(/,/g, '_');
                                            if (!variations[postKey]) variations[postKey] = {};
                                            variations[postKey]['prix_promo'] = $(this).val();
                                        });
                                        $('#carac-prices-container input[data-field="qty"]').each(function() {
                                            var key = $(this).attr('data-combo-key');
                                            var postKey = key.replace(/,/g, '_');
                                            if (!variations[postKey]) variations[postKey] = {};
                                            variations[postKey]['quantite'] = $(this).val();
                                        });
                                        $('#variations_json').val(JSON.stringify(variations));
                                        
                                        return true;
                                    }
                                    </script>
                                    <div class="admin-form-group">
                                        <label>Titre <span class="text-danger">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="titre" value="<?php echo titreProduits($_GET['id']); ?>" class="admin-input" required data-validation-required-message="Ce champ est obligatoire"> </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>Prix vente </label>
                                                <div class="controls">
                                                    <input type="text" name="prix_vente" value="<?php echo prixVenteProduits($_GET['id'], true); ?>" class="admin-input"> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6" style="display:none;">
                                            <div class="admin-form-group">
                                                <label>Prix promo </label>
                                                <div class="controls">
                                                    <input type="text" name="prix_promo" value="<?php echo prixPromoProduits($_GET['id'], true); ?>" class="admin-input"> </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>⭐ Note des avis <small style="color:var(--color-text-muted);font-weight:400;">(0 à 5, ex: 4.8)</small></label>
                                                <div class="controls">
                                                    <input type="number" name="note_avis" value="<?php echo noteAvisProduits($_GET['id']); ?>" min="0" max="5" step="0.1" class="admin-input" placeholder="ex: 4.8">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>💬 Nombre d'avis <small style="color:var(--color-text-muted);font-weight:400;">(visiteurs)</small></label>
                                                <div class="controls">
                                                    <input type="number" name="nb_avis" value="<?php echo nbAvisProduits($_GET['id']); ?>" min="0" class="admin-input" placeholder="ex: 124">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                                                        
                                    <div class="admin-form-group">
                                        <label>Court contenu</label>
                                        <div class="controls">
                                          <textarea id="editor1" name="court_contenu" value="" class="admin-input" rows="3"><?php echo courtContenuProduits($_GET['id']); ?></textarea>
                                        </div>
                                    </div>  
                                    
                                    <div class="admin-form-group">
                                        <label>Contenu</label>
                                        <div class="controls">
                                          <textarea id="editor2" name="contenu" value="" class="admin-input" rows="5"><?php echo caracteristiqueProduits($_GET['id']); ?></textarea>
                                        </div>
                                    </div>                             
                                    <div class="admin-form-group">
                                        <label>Remarque / Référence (Recherchable)</label>
                                        <div class="controls">
                                          <textarea name="remarque" value="" class="admin-input" rows="3"><?php echo rqProduits($_GET['id']); ?></textarea>
                                        </div>
                                    </div>

                                    <!-- ── Section Badges de garantie ── -->
                                    <div class="admin-card mb-4" style="border: 1px solid rgba(0,0,0,0.1); background: rgba(0,0,0,0.02);">
                                        <div class="admin-card-header" style="background: rgba(0,0,0,0.05); padding: 10px 15px; border-bottom: 1px solid rgba(0,0,0,0.1);">
                                            <div class="admin-card-title" style="font-size: 0.95rem; font-weight: 600; color: inherit; display: flex; align-items: center; gap: 8px;">
                                                <i class="fa fa-shield" style="color: var(--color-primary);"></i>
                                                Badges de garantie (icône FontAwesome + texte)
                                            </div>
                                        </div>
                                        <div class="admin-card-body" style="padding: 15px;">
                                            <div id="badges-container">
                                                <?php
                                                $id_p = intval($_GET['id']);
                                                $q_badges = executeRequete("SELECT * FROM produits_badges WHERE id_produit='$id_p' ORDER BY id ASC");
                                                $b_idx = 0;
                                                while($b_row = mysqli_fetch_assoc($q_badges)) {
                                                ?>
                                                <div class="badge-row row mb-2 align-items-center">
                                                    <div class="col-md-4">
                                                        <input type="text" name="badges[<?php echo $b_idx; ?>][icone]" value="<?php echo afficheChamp($b_row['icone']); ?>" class="admin-input" placeholder="ex: fa fa-lock">
                                                    </div>
                                                    <div class="col-md-7">
                                                        <input type="text" name="badges[<?php echo $b_idx; ?>][texte]" value="<?php echo afficheChamp($b_row['texte']); ?>" class="admin-input" placeholder="Texte du badge">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button" class="btn btn-sm btn-danger remove-badge" onclick="this.closest('.badge-row').remove()"><i class="fa fa-close"></i></button>
                                                    </div>
                                                </div>
                                                <?php
                                                    $b_idx++;
                                                }
                                                // If no badges exist, show the 3 default ones for ease of use
                                                if ($b_idx === 0) {
                                                    $defaults = [
                                                        ['ico' => 'fa fa-rotate-left', 'txt' => 'Satisfait ou remboursé 30 jours'],
                                                        ['ico' => 'fa fa-truck', 'txt' => 'Livraison suivie et sécurisée'],
                                                        ['ico' => 'fa fa-headphones', 'txt' => 'Support client réactif 7j/7']
                                                    ];
                                                    foreach($defaults as $di => $dv) {
                                                ?>
                                                <div class="badge-row row mb-2 align-items-center">
                                                    <div class="col-md-4">
                                                        <input type="text" name="badges[<?php echo $di; ?>][icone]" value="<?php echo $dv['ico']; ?>" class="admin-input" placeholder="ex: fa fa-lock">
                                                    </div>
                                                    <div class="col-md-7">
                                                        <input type="text" name="badges[<?php echo $di; ?>][texte]" value="<?php echo $dv['txt']; ?>" class="admin-input" placeholder="Texte du badge">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button" class="btn btn-sm btn-danger remove-badge" onclick="this.closest('.badge-row').remove()"><i class="fa fa-close"></i></button>
                                                    </div>
                                                </div>
                                                <?php
                                                    }
                                                    $b_idx = 3;
                                                }
                                                ?>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addBadgeRow()">
                                                <i class="fa fa-plus"></i> Ajouter un badge
                                            </button>
                                            <script>
                                                let badgeIndex = <?php echo $b_idx; ?>;
                                                function addBadgeRow() {
                                                    const container = document.getElementById('badges-container');
                                                    const div = document.createElement('div');
                                                    div.className = 'badge-row row mb-2 align-items-center';
                                                    div.innerHTML = `
                                                        <div class="col-md-4">
                                                            <input type="text" name="badges[${badgeIndex}][icone]" class="admin-input" placeholder="Icone (ex: fa fa-star)">
                                                        </div>
                                                        <div class="col-md-7">
                                                            <input type="text" name="badges[${badgeIndex}][texte]" class="admin-input" placeholder="Texte du badge">
                                                        </div>
                                                        <div class="col-md-1">
                                                            <button type="button" class="btn btn-sm btn-danger remove-badge" onclick="this.closest('.badge-row').remove()"><i class="fa fa-close"></i></button>
                                                        </div>
                                                    `;
                                                    container.appendChild(div);
                                                    badgeIndex++;
                                                }
                                            </script>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                      <div class="col-md-12">
                                        <div class="admin-form-group">
                                            <label>Couleurs disponibles</label>
                                            <div class="controls">
                                                <div id="couleurs-container" style="display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 10px;">
                                                <?php
                                                // Fetch existing colors for this product
                                                $selected_colors = [];
                                                $q_sel_c = executeRequete("SELECT idcouleur FROM produit_couleurs WHERE idproduit='".$_GET['id']."'");
                                                while($r_sel = mysqli_fetch_assoc($q_sel_c)) {
                                                    $selected_colors[] = $r_sel['idcouleur'];
                                                }
                                                
                                                $q_colors = executeRequete("SELECT * FROM couleurs ORDER BY nom ASC");
                                                while($color = mysqli_fetch_assoc($q_colors)) {
                                                    $checked = in_array($color['id'], $selected_colors) ? 'checked' : '';
                                                    echo '<label style="display: flex; align-items: center; gap: 8px; cursor: pointer; background: rgba(0,0,0,0.05); padding: 5px 15px; border-radius: 20px; border: 1px solid rgba(0,0,0,0.1);">
                                                            <input type="checkbox" name="couleurs_selected[]" value="'.$color['id'].'" onchange="toggleColorUploads()" '.$checked.'>
                                                            <span style="display:inline-block; width:16px; height:16px; border-radius:50%; background-color:'.$color['code'].'; box-shadow: 0 0 0 1px rgba(0,0,0,0.2);"></span>
                                                            <span style="font-size: 0.9rem; font-weight: 500; color: inherit;">'.$color['nom'].'</span>
                                                          </label>';
                                                }
                                                ?>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <div id="couleurs-uploads-container"></div>
                                        <?php
                                        $existing_color_imgs = [];
                                        $q_img_c = executeRequete("SELECT * FROM produit_images_couleurs WHERE idproduit='".$_GET['id']."'");
                                        while($img_c = mysqli_fetch_assoc($q_img_c)) {
                                            if(!isset($existing_color_imgs[$img_c['idcouleur']])) {
                                                $existing_color_imgs[$img_c['idcouleur']] = [];
                                            }
                                            $existing_color_imgs[$img_c['idcouleur']][] = [
                                                'id' => $img_c['id'], 
                                                'path' => "media/products/" . $img_c['image_path']
                                            ];
                                        }
                                        ?>
                                        <script>
                                        const existingColorImages = <?php echo json_encode($existing_color_imgs); ?>;
                                        const prodId = <?php echo intval($_GET['id']); ?>;
                                        const startParam = "<?php echo isset($_GET['start']) ? intval($_GET['start']) : 0; ?>";
                                        function toggleColorUploads() {
                                            const container = document.getElementById('couleurs-uploads-container');
                                            container.innerHTML = '';
                                            const checkboxes = document.querySelectorAll('input[name="couleurs_selected[]"]:checked');
                                            checkboxes.forEach(cb => {
                                                const colorName = cb.nextElementSibling.nextElementSibling.textContent.trim();
                                                const colorId = cb.value;
                                                
                                                let existingHtml = '';
                                                if (existingColorImages[colorId] && existingColorImages[colorId].length > 0) {
                                                    existingHtml += '<div style="margin-bottom: 15px;">';
                                                    existingHtml += '<p style="font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 8px;">Images actuelles :</p>';
                                                    existingHtml += '<div style="display: flex; gap: 10px; flex-wrap: wrap;">';
                                                    existingColorImages[colorId].forEach(img => {
                                                        existingHtml += `<div style="position:relative; width: 70px; height: 70px;">
                                                            <img src="../${img.path}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                                            <a href="index.php?r=mproduits&id=${prodId}&start=${startParam}&action=del_color_img&img_id=${img.id}" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette image ?');" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 12px; font-weight: bold; box-shadow: 0 1px 3px rgba(0,0,0,0.3);">&times;</a>
                                                        </div>`;
                                                    });
                                                    existingHtml += '</div></div>';
                                                }
                                                
                                                container.innerHTML += `<div class="admin-form-group" style="padding: 15px; border-left: 4px solid var(--color-primary); background: rgba(0,0,0,0.05); border-radius: 4px; margin-bottom: 10px;">
                                                    <label style="font-weight: 600; color: inherit; margin-bottom: 8px;">Images pour la couleur <span style="color: var(--color-primary);">${colorName}</span></label>
                                                    ${existingHtml}
                                                    <div class="controls">
                                                        <label style="font-size: 0.85rem; font-weight: 500; color: #475569;">Ajouter/Remplacer (<small>Laissez vide pour garder vos images actuelles</small>)</label>
                                                        <input type="file" name="photos_couleur_${colorId}[]" multiple class="admin-input" accept="image/jpeg, image/png, image/webp" style="margin-top: 5px;">
                                                    </div>
                                                </div>`;
                                            });
                                        }
                                        document.addEventListener("DOMContentLoaded", toggleColorUploads);
                                        </script>
                                      </div>
                                    
                                    <div class="row">
                                     <div class="col-md-12">
                                      <div class="admin-form-group">
                                        <label>Images du produit (glisser-déposer pour réorganiser)</label>
                                        <div id="editGallery" style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:12px;padding:10px 0;">
                                            <?php
                                            $main_photo_edit = ApercuProduits($_GET['id']);
                                            if (!empty($main_photo_edit)) {
                                            ?>
                                            <div class="edit-gallery-card" data-kind="main" data-name="<?php echo htmlspecialchars($main_photo_edit, ENT_QUOTES, 'UTF-8'); ?>" data-url="../media/products/<?php echo htmlspecialchars($main_photo_edit, ENT_QUOTES, 'UTF-8'); ?>"><img src="../media/products/<?php echo htmlspecialchars($main_photo_edit, ENT_QUOTES, 'UTF-8'); ?>" alt=""></div>
                                            <?php } ?>
                                            <?php
                                            $q_sec_edit = executeRequete("SELECT * FROM images_produit WHERE id_produit='".intval($_GET['id'])."' ORDER BY id ASC");
                                            while ($r_sec_edit = mysqli_fetch_assoc($q_sec_edit)) {
                                            ?>
                                            <div class="edit-gallery-card" data-kind="sec" data-id="<?php echo intval($r_sec_edit['id']); ?>" data-name="<?php echo htmlspecialchars($r_sec_edit['image'], ENT_QUOTES, 'UTF-8'); ?>" data-url="../media/products/<?php echo htmlspecialchars($r_sec_edit['image'], ENT_QUOTES, 'UTF-8'); ?>"><img src="../media/products/<?php echo htmlspecialchars($r_sec_edit['image'], ENT_QUOTES, 'UTF-8'); ?>" alt=""></div>
                                            <?php } ?>
                                        </div>
                                        <input type="hidden" name="photos_order" id="photosOrderInput" value="">
                                        <div class="controls">
                                            <label style="font-size: 0.85rem; font-weight: 600; color: inherit; margin-bottom: 8px; display: block;">
                                                <i class="fa fa-cloud-upload" style="margin-right: 5px; color: var(--color-primary);"></i>
                                                Ajouter de nouvelles photos
                                            </label>
                                            <input type="file" name="photos[]" id="photosProduitEditInput" multiple class="admin-input" accept="image/jpeg, image/png, image/webp">
                                            <small style="display: block; margin-top: 5px; color: var(--color-text-muted); opacity: 0.8;">Les nouvelles images apparaissent dans la galerie ci-dessus : glissez les miniatures pour définir l'ordre (la première sera l'image principale affichée sur la page produit), × pour retirer. Elles seront optimisées (WebP) à l'enregistrement.</small>
                                        </div>
                                    </div>
                                     </div>
                                    </div>
<script>
// Galerie unifiée de la page de modification : principale + secondaires + nouveaux
// fichiers, réordonnables par glisser-déposer. L'ordre final est envoyé dans
// photos_order et reconstruit côté serveur (1re image = principale).
(function () {
    var strip = document.getElementById('editGallery');
    var input = document.getElementById('photosProduitEditInput');
    var hidden = document.getElementById('photosOrderInput');
    if (!strip || !input || !hidden) { return; }
    var items = [];
    var newFiles = [];
    strip.querySelectorAll('.edit-gallery-card').forEach(function (c) {
        items.push({
            kind: c.getAttribute('data-kind'),
            id: c.getAttribute('data-id') ? parseInt(c.getAttribute('data-id'), 10) : null,
            fileIdx: null,
            url: c.getAttribute('data-url'),
            name: c.getAttribute('data-name') || ''
        });
    });
    function syncInputFiles() {
        var dt = new DataTransfer();
        newFiles.forEach(function (f) { dt.items.add(f); });
        input.files = dt.files;
    }
    function serialize() {
        hidden.value = JSON.stringify(items.map(function (it) {
            if (it.kind === 'main') { return { t: 'main' }; }
            if (it.kind === 'sec') { return { t: 'sec', id: it.id }; }
            return { t: 'new', i: it.fileIdx };
        }));
    }
    function removeItem(idx) {
        var it = items[idx];
        if (it.kind === 'new') {
            newFiles.splice(it.fileIdx, 1);
            items.forEach(function (o) {
                if (o.kind === 'new' && o.fileIdx > it.fileIdx) { o.fileIdx--; }
            });
        }
        items.splice(idx, 1);
        render();
    }
    function render() {
        strip.innerHTML = '';
        items.forEach(function (it, idx) {
            var card = document.createElement('div');
            card.className = 'edit-gallery-card';
            card.draggable = true;
            card.title = it.name;
            card.style.cssText = 'position:relative;width:112px;height:112px;border:' + (idx === 0 ? '2px solid var(--color-primary)' : '1px solid #cbd5e1') + ';border-radius:8px;overflow:hidden;background:#fff;cursor:grab;';
            var img = document.createElement('img');
            img.src = it.url;
            img.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;pointer-events:none;';
            card.appendChild(img);
            var num = document.createElement('span');
            num.textContent = String(idx + 1);
            num.style.cssText = 'position:absolute;top:4px;left:4px;background:rgba(0,0,0,.65);color:#fff;font-size:11px;font-weight:700;min-width:20px;height:20px;line-height:20px;text-align:center;border-radius:10px;padding:0 5px;pointer-events:none;';
            card.appendChild(num);
            if (idx === 0) {
                var badge = document.createElement('span');
                badge.textContent = 'Principale';
                badge.style.cssText = 'position:absolute;left:0;bottom:0;background:var(--color-primary,#5a31f4);color:#fff;font-size:10px;padding:2px 6px;border-radius:0 8px 0 0;pointer-events:none;';
                card.appendChild(badge);
            }
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = '\u00d7';
            btn.title = 'Retirer cette image';
            btn.style.cssText = 'position:absolute;top:4px;right:4px;width:22px;height:22px;border:none;border-radius:50%;background:rgba(220,38,38,.92);color:#fff;font-size:15px;line-height:1;cursor:pointer;z-index:2;';
            btn.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); removeItem(idx); });
            card.appendChild(btn);
            card.addEventListener('dragstart', function (e) {
                e.dataTransfer.setData('text/plain', String(idx));
                e.dataTransfer.effectAllowed = 'move';
                card.style.opacity = '.5';
            });
            card.addEventListener('dragend', function () { card.style.opacity = ''; });
            card.addEventListener('dragover', function (e) { e.preventDefault(); card.style.outline = '2px dashed var(--color-primary,#5a31f4)'; });
            card.addEventListener('dragleave', function () { card.style.outline = ''; });
            card.addEventListener('drop', function (e) {
                e.preventDefault();
                card.style.outline = '';
                var from = parseInt(e.dataTransfer.getData('text/plain'), 10);
                if (isNaN(from) || from === idx || from < 0 || from >= items.length) { return; }
                var moved = items.splice(from, 1)[0];
                items.splice(idx, 0, moved);
                render();
            });
            strip.appendChild(card);
        });
        syncInputFiles();
        serialize();
    }
    input.addEventListener('change', function () {
        Array.prototype.forEach.call(input.files, function (f) {
            items.push({ kind: 'new', id: null, fileIdx: newFiles.length, url: URL.createObjectURL(f), name: f.name });
            newFiles.push(f);
        });
        render();
    });
    render();
})();
</script>
                                    
									<div class="row">
										<div class="col-md-6">
											<div class="admin-form-group">
											<label>Catégorie</label>
											<div class="controls">
												<select name="categorie" id="select1" class="admin-input">
												
													
													<option value="0">-- Selectionner --</option>
												
												<?php
            	                                 $req = 'SELECT * FROM `categories_blog` WHERE `idparent` = "0" ORDER BY `ordre` ASC';
            	                                 $res = executeRequete($req);
            	                                  while ($data = mysqli_fetch_array($res)) { ?>
        	                                    <option value="<?php echo $data['id']; ?>"><?php echo afficheChamp1($data['titre']); ?></option>
                                                 <?php
        	                                      $req1 = 'SELECT * FROM `categories_blog` WHERE `idparent` = "'.$data['id'].'" ORDER BY `ordre` ASC';
        	                                      $res1 = executeRequete($req1);
        	                                       while ($data1 = mysqli_fetch_array($res1)) { ?>
        	                                      <option value="<?php echo $data1['id']; ?>" <?php if( categorieProduits($_GET['id']) == $data1['id']) echo "selected"; ?> >--> <?php echo afficheChamp1($data1['titre']); ?></option>
                                                  <?php
        	                                      $req2 = 'SELECT * FROM `categories_blog` WHERE `idparent` = "'.$data1['id'].'" AND `type` = "E" ORDER BY `ordre` ASC';
        	                                      $res2 = executeRequete($req2);
        	                                       while ($data2 = mysqli_fetch_array($res2)) { ?>
        	                                      <option value="<?php echo $data2['id']; ?>" <?php if( categorieProduits($_GET['id']) == $data2['id']) echo "selected"; ?> >----> <?php echo afficheChamp1($data2['titre']); ?></option>
        	                                      <?php 
        	                                       } 
        	                                       } 
        	                                     } 
        	                                     ?> 
												</select>
											</div>
											</div>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-6">
											<div class="admin-form-group">
											<label>Marque</label>
											<div class="controls">
												<select name="marque" id="select2" class="admin-input">
												
													
													<option value="0">-- Selectionner --</option>
												
												<?php
            	                                 $req = 'SELECT * FROM `marques` WHERE `etat` = "1" ORDER BY `ordre` ASC';
            	                                 $res = executeRequete($req);
            	                                  while ($data = mysqli_fetch_array($res)) { ?>
													<option value="<?php echo $data['id']; ?>"  <?php if( marquesProduits($_GET['id']) == $data['id']) echo "selected"; ?>><?php echo afficheChamp($data['raison']); ?></option>
                                                <?php 
        	                                        } 
        	                                     ?> 
												</select>
											</div>
											</div>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-6">
                                            <div class="admin-form-group">
                								
                								<label>Caractéristiques</label>
                								<div class="controls">
                								    <select name="caracteristiques[]" class="select2 form-control custom-select" id="mySelect2" onChange="getCaracteristique()" multiple>
                								     <?php		
                                                    $req5 = "SELECT c.* FROM `caracteristiques` c WHERE c.etat='1' AND (EXISTS (SELECT 1 FROM caracteristiques_categories cc WHERE cc.idcaracteristique = c.id) OR c.id IN (SELECT DISTINCT idcarac FROM caracteristique_prod WHERE idproduit = " . intval($_GET['id']) . ")) ORDER BY `id`";
                                                    $res5 = mysqli_query($connexion, $req5);
                                                    if (!$res5) { $res5 = executeRequete("SELECT * FROM `caracteristiques` WHERE `etat`='1' ORDER BY `id`"); }
                                                    while ($data5 = mysqli_fetch_array($res5))
                                                    {		
                                                      $idc=afficheChamp($data5['id']);
                                                      $titre=afficheChamp($data5['titre']);  
                                                    ?> 
                                                    <option value="<?php echo $idc; ?>"  <?php if(caracteristiques_prod($idc,$_GET['id'])==true) echo "selected";?>><?php echo $titre; ?></option>
                                                    <?php
                                                    }
                                                     ?>
                								    </select>
                								</div>
                							</div>
        							    </div>
        							</div>
        							               
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                            <label>Valeurs</label>
                                            <div class="controls">
                                                <select name="valeurs[]" multiple class="select2 form-control custom-select" id="list-carac" style="width: 100%;">
                                                </select>
                                                <!-- Safety flag to prevent data loss on slow loads -->
                                                <input type="hidden" name="variation_data_loaded" id="variation_data_loaded" value="0">
                                                <!-- Explicit clear flags (set by JS when user intentionally removes all values) -->
                                                <input type="hidden" name="carac_cleared_confirmed" id="carac_cleared_confirmed" value="0">
                                                <input type="hidden" name="var_cleared_confirmed" id="var_cleared_confirmed" value="0">
                                            </div>
                                            </div>
                                            <div id="carac-prices-container" style="margin-top: 15px; display: none;"></div>
                                        </div>
                                    </div> 
                                    <?php
                                    // Load existing combination variations for this product
                                    // MUST be defined BEFORE the fallback container HTML below
                                    $existingVariations = [];
                                    $q_vars = mysqli_query($connexion, "SELECT valeurs_ids, prix_vente, prix_promo, label, quantite FROM produit_variations WHERE idproduit='".$_GET['id']."'");
                                    while($row_v = mysqli_fetch_assoc($q_vars)) {
                                        $existingVariations[$row_v['valeurs_ids']] = [
                                            'pv'    => $row_v['prix_vente'],
                                            'pp'    => $row_v['prix_promo'],
                                            'label' => $row_v['label'],
                                            'qty'   => $row_v['quantite']
                                        ];
                                    }
                                    ?>
                                    <!-- Hidden fallback fields: pre-filled from DB so variations survive even if JS table isn't rendered -->
                                    <!-- Use numeric index to avoid PHP comma-key parsing issues -->
                                    <div id="var-fallback-container">
                                    <?php
                                    $fb_idx = 0;
                                    foreach ($existingVariations as $vids => $varData) {
                                        $vids_safe  = htmlspecialchars($vids, ENT_QUOTES);
                                        $pv_safe    = htmlspecialchars($varData['pv']    ?? '', ENT_QUOTES);
                                        $pp_safe    = htmlspecialchars($varData['pp']    ?? '', ENT_QUOTES);
                                        $label_safe = htmlspecialchars($varData['label'] ?? '', ENT_QUOTES);
                                        $qty_safe   = htmlspecialchars($varData['qty'] ?? '', ENT_QUOTES);
                                    ?>
                                    <input type="hidden" name="var_fallback[<?php echo $fb_idx; ?>][vids]"  value="<?php echo $vids_safe; ?>"  class="var-fallback-field">
                                    <input type="hidden" name="var_fallback[<?php echo $fb_idx; ?>][pv]"    value="<?php echo $pv_safe; ?>"    class="var-fallback-field">
                                    <input type="hidden" name="var_fallback[<?php echo $fb_idx; ?>][pp]"    value="<?php echo $pp_safe; ?>"    class="var-fallback-field">
                                    <input type="hidden" name="var_fallback[<?php echo $fb_idx; ?>][qty]"   value="<?php echo $qty_safe; ?>"   class="var-fallback-field">
                                    <input type="hidden" name="var_fallback[<?php echo $fb_idx; ?>][label]" value="<?php echo $label_safe; ?>" class="var-fallback-field">
                                    <?php $fb_idx++; } ?>
                                    </div>
                                    <script>
                                    var savedVariations = <?php echo json_encode($existingVariations); ?>;

                                    // ── Combination-based pricing UI ──
                                    var caracGroups = {};

                                    function buildCaracGroups(selectedOptions) {
                                        caracGroups = {};
                                        selectedOptions.each(function() {
                                            var opt = $(this);
                                            var fullText = opt.text();
                                            var valId = opt.val();
                                            // Use .attr() for reliable data extraction on AJAX-injected HTML
                                            var idcarac = opt.attr('data-idcarac') || 0;
                                            var caracTitre = opt.attr('data-caractitre') || (fullText.indexOf(':') !== -1 ? fullText.split(':')[0].trim() : 'Valeur');
                                            var valText = opt.attr('data-valtext') || (fullText.indexOf(':') !== -1 ? fullText.split(':').slice(1).join(':').trim() : fullText);
                                            if (!caracGroups[idcarac]) {
                                                caracGroups[idcarac] = { titre: caracTitre, values: [] };
                                            }
                                            caracGroups[idcarac].values.push({ id: valId, text: valText });
                                        });

                                        // Also add colors to groups if any selected
                                        var checkedColors = $('input[name="couleurs_selected[]"]:checked');
                                        if (checkedColors.length > 0) {
                                            caracGroups['color'] = { titre: 'Couleur', values: [] };
                                            checkedColors.each(function() {
                                                var valId = 'c_' + $(this).val();
                                                var valText = $(this).next().next().text().trim();
                                                caracGroups['color'].values.push({ id: valId, text: valText });
                                            });
                                        }
                                    }

                                    function cartesianProduct(groups) {
                                        var keys = Object.keys(groups);
                                        if (keys.length === 0) return [];
                                        var result = [[]];
                                        keys.forEach(function(key) {
                                            var newResult = [];
                                            result.forEach(function(existing) {
                                                groups[key].values.forEach(function(val) {
                                                    newResult.push(existing.concat([{ idcarac: key, titre: groups[key].titre, id: val.id, text: val.text }]));
                                                });
                                            });
                                            result = newResult;
                                        });
                                        return result;
                                    }

                                    function makeCombinationKey(combo) {
                                        var ids = combo.map(function(item) { return item.id; });
                                        ids.sort(function(a, b) { 
                                            // Handle prefixed color IDs (e.g., 'c_1') and numbers
                                            return a.toString().localeCompare(b.toString()); 
                                        });
                                        return ids.join(',');
                                    }

                                    function makeCombinationLabel(combo) {
                                        return combo.map(function(item) { return item.titre + ': ' + item.text; }).join(' / ');
                                    }

                                    var hasLoadedInitial = false;

                                    function updateCaracPrices() {
                                        var $select = $('#list-carac');
                                        var container = $('#carac-prices-container');

                                        // CRITICAL: Read ALL options that are marked [selected] in the native select.
                                        // This works even before Select2 finishes its visual initialization.
                                        // We read the native DOM, not jQuery's Select2 state.
                                        var selectedOptions = $select.find('option:selected');

                                        // 1. If the list hasn't loaded yet (empty), show spinner
                                        if ($select.children().length === 0) {
                                            container.show().html('<div style="padding:15px; color:#64748b; font-style:italic;"><i class="fa fa-spinner fa-spin"></i> Chargement des caractéristiques...</div>');
                                            return;
                                        }

                                        // 2. Preserve current user input before rebuilding
                                        var currentValues = {};
                                        container.find('input[data-combo-key]').each(function() {
                                            var key = $(this).data('combo-key');
                                            var field = $(this).data('field');
                                            if (!currentValues[key]) currentValues[key] = {};
                                            currentValues[key][field] = $(this).val();
                                        });

                                        var anySaved = Object.keys(savedVariations).length > 0;
                                        
                                        var checkedColors = $('input[name="couleurs_selected[]"]:checked');

                                        // 3. If nothing selected but DB has saved variations: wait (AJAX still catching up)
                                        if (selectedOptions.length === 0 && checkedColors.length === 0 && anySaved && !hasLoadedInitial) {
                                            container.show().html('<div style="padding:15px; color:#64748b; font-style:italic;"><i class="fa fa-spinner fa-spin"></i> Finalisation des combinaisons...</div>');
                                            return;
                                        }

                                        // 4. Handle truly empty selection (user cleared everything, or new product w/ no carac)
                                        if (selectedOptions.length === 0 && checkedColors.length === 0) {
                                            container.hide().empty();
                                            if (!anySaved || hasLoadedInitial) {
                                                $('#variation_data_loaded').val('1');
                                            }
                                            return;
                                        }

                                        // 5. Build combinations from selected options
                                        buildCaracGroups(selectedOptions);
                                        var combinations = cartesianProduct(caracGroups);

                                        if (combinations.length === 0) {
                                            container.hide();
                                            if (!anySaved || hasLoadedInitial) {
                                                $('#variation_data_loaded').val('1');
                                            }
                                            return;
                                        }

                                        // 6. Render the price table
                                        container.show();
                                        var html = '<div style="background: rgba(0,0,0,0.05); padding: 15px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.1);">';
                                        html += '<h6 style="font-weight: 600; margin-bottom: 5px; color: var(--color-primary);">Prix par combinaison</h6>';
                                        html += '<p style="font-size: 0.82rem; color: var(--color-text-muted); margin-bottom: 12px; opacity: 0.8;">Chaque ligne = une configuration précise du produit. Le stock de chaque combinaison se gère dans le Gestionnaire de stock.</p>';
                                        html += '<div style="display: grid; grid-template-columns: minmax(150px, 1fr) 120px 100px; gap: 10px; border-bottom: 2px solid rgba(0,0,0,0.1); padding-bottom: 5px; margin-bottom: 10px; font-weight: bold; font-size: 0.85rem;">';
                                        html += '<div>Combinaison</div><div>Prix vente</div><div>Stock (lecture seule)</div><div style="display:none;">Prix promo</div></div>';

                                        combinations.forEach(function(combo) {
                                            var key = makeCombinationKey(combo);
                                            var label = makeCombinationLabel(combo);
                                            var saved = savedVariations[key] || {};
                                            
                                            // Replace comma with underscore for reliable PHP POST parsing
                                            var postKey = key.replace(/,/g, '_');

                                            // Priority: current user input > DB saved value > empty
                                            var pv = (currentValues[key] && currentValues[key].pv !== undefined) ? currentValues[key].pv : (saved.pv != null ? saved.pv : '');
                                            var pp = (currentValues[key] && currentValues[key].pp !== undefined) ? currentValues[key].pp : (saved.pp != null ? saved.pp : '');
                                            var qty = (currentValues[key] && currentValues[key].qty !== undefined) ? currentValues[key].qty : (saved.qty != null ? saved.qty : '');

                                            html += '<div style="display: grid; grid-template-columns: minmax(150px, 1fr) 120px 100px; gap: 10px; margin-bottom: 10px; align-items: center; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 10px;">';
                                            html += '<div style="font-weight: 500; font-size:0.85rem;">' + label + '</div>';
                                            html += '<div><input type="number" step="0.001" min="0" name="variations[' + postKey + '][prix_vente]" data-combo-key="' + key + '" data-field="pv" class="admin-input" value="' + (pv || '') + '" placeholder="Prix" style="width: 100%; padding: 6px;"></div>';
                                            html += '<div><span style="font-weight:600;">' + (qty !== '' ? qty : '0') + '</span><input type="hidden" name="variations[' + postKey + '][quantite]" data-combo-key="' + key + '" data-field="qty" value="' + (qty !== '' ? qty : '0') + '"></div>';
                                            html += '<div style="display:none;"><input type="number" step="0.001" min="0" name="variations[' + postKey + '][prix_promo]" data-combo-key="' + key + '" data-field="pp" class="admin-input" value="' + (pp || '') + '" placeholder="Promo" style="width: 100%; padding: 6px;"></div>';
                                            html += '<div style="display:none;">';
                                            html += '<input type="hidden" name="variations[' + postKey + '][valeurs_ids]" value="' + key + '">';
                                            html += '<input type="hidden" name="variations[' + postKey + '][label]" value="' + label.replace(/"/g, '&quot;') + '">';
                                            html += '</div></div>';
                                        });

                                        html += '</div>';
                                        container.html(html);

                                        // 7. Mark as fully loaded and ready to save
                                        $('#variation_data_loaded').val('1');
                                        hasLoadedInitial = true;
                                    }

                                    function initVariationLogic() {
                                        if (!window.jQuery) return setTimeout(initVariationLogic, 50);

                                        // Disable submit button until variations are loaded
                                        var $submitBtn = $('button[type="submit"]');
                                        $submitBtn.prop('disabled', true).attr('data-original-text', $submitBtn.text());
                                        $submitBtn.html('<i class="fa fa-spinner fa-spin" style="margin-right:6px;"></i> Chargement...');

                                        function enableSubmit() {
                                            $submitBtn.prop('disabled', false).html('<i class="fa fa-save" style="margin-right:6px;"></i> Enregistrer');
                                        }

                                        // Rebuild table when user changes selection
                                        $('#list-carac').on('change', function() {
                                            // When user changes selection, mark as intentional change
                                            if (hasLoadedInitial) {
                                                // Only set cleared flags if user removed everything
                                                var selectedCount = $(this).find('option:selected').length;
                                                if (selectedCount === 0) {
                                                    $('#carac_cleared_confirmed').val('1');
                                                    $('#var_cleared_confirmed').val('1');
                                                } else {
                                                    $('#carac_cleared_confirmed').val('0');
                                                    $('#var_cleared_confirmed').val('0');
                                                }
                                            }
                                            updateCaracPrices();
                                        });

                                        // Triggered by scripts_footer.php after AJAX completes
                                        document.addEventListener('carac-list-ready', function() {
                                            updateCaracPrices();
                                            enableSubmit();
                                        });

                                        // Fallback timers in case events fire before listener is registered
                                        setTimeout(updateCaracPrices, 600);
                                        setTimeout(function() {
                                            updateCaracPrices();
                                            // Safety: re-enable submit after 3s no matter what
                                            enableSubmit();
                                        }, 3000);
                                        
                                        // Bind colors checkbox change to rebuild combinations
                                        $(document).on('change', 'input[name="couleurs_selected[]"]', function() {
                                            if (hasLoadedInitial) {
                                                // Check clearing
                                                var selectedCount = $('#list-carac').find('option:selected').length;
                                                var checkedColors = $('input[name="couleurs_selected[]"]:checked').length;
                                                if (selectedCount === 0 && checkedColors === 0) {
                                                    $('#carac_cleared_confirmed').val('1');
                                                    $('#var_cleared_confirmed').val('1');
                                                } else {
                                                    $('#carac_cleared_confirmed').val('0');
                                                    $('#var_cleared_confirmed').val('0');
                                                }
                                            }
                                            updateCaracPrices();
                                        });
                                    }

                                    initVariationLogic();
                                    </script>
									
									<div class="row">
										<div class="col-md-6">
											<div class="admin-form-group">
											<label>Type</label>
											<div class="controls">
												<select name="type" class="admin-input" id="Type" onchange = "ShowHideDiv()">
													<option value="">-- Selectionner --</option>
													<option value="E" <?php if( typeProduits($_GET['id']) == "E") echo "selected"; ?>>Equipement</option>
													<option value="A" <?php if( typeProduits($_GET['id']) == "A") echo "selected"; ?>>Abonnement</option>
												</select>
											</div>
											</div>
										</div>
									</div>
									
									<div id="selectAbonnement" style="display:none;">
									    
                                    <div class="admin-form-group">
                                        <label>Durée </label>
										<div class="controls">
                                          <input type="text" name="duree" value="<?php echo delaiProduits($_GET['id']); ?>" class="admin-input" placeholder="Exp : Par 6 mois,...">
                                        </div>
                                    </div>
									<div class="admin-form-group">
                                        <label class="control-label">Afficher accueil</label>
                                        <div class="form-check">
                                            <label class="custom-control custom-radio">
                                                <input id="radio1" name="afficher_accueil" type="radio" <?php if( afficheAccueilProduits($_GET['id']) == '1' ) echo "checked"; ?> value="1" class="custom-control-input">
                                                <span class="custom-control-indicator"></span>
                                                <span class="custom-control-description">Oui</span>
                                            </label>
                                            <label class="custom-control custom-radio">
                                                <input id="radio2" name="afficher_accueil" type="radio" <?php if( afficheAccueilProduits($_GET['id']) == '0' ) echo "checked"; ?> value="0" class="custom-control-input">
                                                <span class="custom-control-indicator"></span>
                                                <span class="custom-control-description">Non</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Nombre VOD</label>
                                        <div class="controls">
                                          <input type="text" name="nbr_vod" value="<?php echo vodProduits($_GET['id']); ?>" class="admin-input">
                                        </div>
                                    </div>
                                    
                                    <div class="admin-form-group">
                                        <label>Nombre Chaine HD</label>
                                        <div class="controls">
                                          <input type="text" name="nbr_chaine_hd" value="<?php echo chaineHdProduits($_GET['id']); ?>" class="admin-input">
                                        </div>
                                    </div>
                                    
                                    </div>
									
                                    <div class="admin-form-group">
                                        <label>Video</label>
                                        <div class="controls">
                                          <textarea name="video" class="admin-input" rows="5"><?php echo videoProduits($_GET['id']); ?></textarea>
                                        </div>
                                    </div>
									
<div class="admin-form-group">
                                        <label>Stock</label>
                                        <div class="controls" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                                            <?php
                                            $qteGlobaleEdit = max(0, intval(quantiteProduits($_GET['id'])));
                                            $resQVarsEdit = mysqli_query($connexion, "SELECT COALESCE(SUM(quantite),0) AS tot FROM produit_variations WHERE idproduit = " . intval($_GET['id']));
                                            $qteVarsEdit = $resQVarsEdit ? max(0, intval(mysqli_fetch_assoc($resQVarsEdit)['tot'])) : 0;
                                            $qteTotaleEdit = $qteGlobaleEdit + $qteVarsEdit;
                                            ?>
                                            <span style="font-weight:600;">En stock : <?= $qteTotaleEdit ?> unité(s)</span>
                                            <span style="color:var(--color-text-muted);font-size:.82rem;">(global <?= $qteGlobaleEdit ?> · variations <?= $qteVarsEdit ?>) — <?= ($qteTotaleEdit > 0) ? 'En stock' : '<span style="color:#dc2626;font-weight:600;">Épuisé</span>' ?></span>
                                            <a href="index.php?r=stock_manager&amp;produit=<?= intval($_GET['id']) ?>" class="admin-btn admin-btn-primary btn-sm"><i class="fa fa-cubes"></i> Gérer le stock</a>
                                            <small style="display:block;width:100%;color:var(--color-text-muted);">Le stock se modifie uniquement depuis le gestionnaire de stock, afin de conserver la traçabilité des mouvements.</small>
                                        </div>
                                    </div>
                                                                        <div class="row">
                                     <div class="col-md-6">
                                      <div class="admin-form-group">
                                        <label>Ancre</label>
                                        <div class="controls">
                                            <input type="text" name="ancre" value="<?php echo ancreProduits($_GET['id']); ?>" class="admin-input"> 
                                        </div>
                                    </div>
                                     </div>
                                    </div>
                                    <div class="row">
                                     <div class="col-md-2">
                                      <div class="admin-form-group">
                                        <label>Ordre</label>
                                        <div class="controls">
                                            <input type="text" name="ordre" value="<?php echo ordreProduits($_GET['id']); ?>" class="admin-input"> 
                                        </div>
                                    </div>
                                     </div>
                                    </div>
                                    
                                    <div class="row">
                                     <div class="col-md-6">
                                       <div class="admin-form-group">
                                        <label>Etat</label>
                                        <div class="controls">
                                            <select name="etat" id="select" class="admin-input">
                                                <option value="1" <?php if(statusProduits($_GET['id'])=="1") echo "selected"; ?>>Actif</option>
                                                <option value="0" <?php if(statusProduits($_GET['id'])=="0") echo "selected"; ?>>Inactif</option>
                                            </select>
                                        </div>
                                    </div>
                                     </div>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Titre de la page </label>
                                        <div class="controls">
                                            <input type="text" name="titre_page" value="<?php echo titrePageProduits($_GET['id']); ?>" class="admin-input"> </div>
                                    </div>
                                    
                                    <div class="admin-form-group">
                                        <label>Description</label>
                                        <div class="controls">
                                          <textarea name="description" class="admin-input" rows="5"><?php echo descriptionProduits($_GET['id']); ?></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="admin-form-group">
                                        <label>Keywords</label>
                                        <div class="controls">
                                          <textarea name="keywords" class="admin-input" rows="5"><?php echo keywordsProduits($_GET['id']); ?></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="text-xs-right">
                                        <button type="submit" class="admin-btn admin-btn-primary">Enregistrer</button>
                                        <button type="reset" class="admin-btn admin-btn-ghost" onclick="location.href='index.php?r=produits&start=<?php echo $_GET['start']; ?>'">Annuler</button>
                                        <input name="action" type="hidden" id="action" value="mod">
                                        <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" />
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


