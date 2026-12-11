<?php 
session_start();
include("include.php");

//... Ton code inchangé jusqu'à :

if(isset($_POST['action']) && $_POST['action']=="cmd_express" ){

    $turnstile_valid = true;
    if (!empty($cloudflare_secret_key)) {
        $turnstile_response = $_POST['cf-turnstile-response'] ?? '';
        $verify_url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
        $data_cf = [
            'secret' => $cloudflare_secret_key,
            'response' => $turnstile_response,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $verify_url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data_cf));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $result = curl_exec($curl);
        curl_close($curl);
        $response_keys = json_decode($result, true);
        if(empty($response_keys) || empty($response_keys['success'])) {
            $turnstile_valid = false;
        }
    }

    if (!$turnstile_valid) {
        die("La vérification anti-spam a échoué. Veuillez réessayer.");
    }
    
    $_SESSION['panier']['typeCMD'] = 'cmd_express';
    $moyen_livraison   = sanitize($_SESSION['shipping']);
    $moyen_paiement    = sanitize($_POST['paymentMethod']);
    $datec             = timestampTD(date("d/m/Y H:i:s"));
    $montant_globale   = str_replace(' ','',sanitize($_POST['soustotal']));
    $globale           = str_replace(' ','',sanitize($_POST['total']));
    $nom               = sanitize($_POST['nom']);
    $prenom            = sanitize($_POST['prenom']);
    $email             = sanitize($_POST['email']);
    $adresse           = sanitize($_POST['adresse']);
    $ville             = sanitize($_POST['ville']);
    $cp                = sanitize($_POST['cp']);
    $phone             = sanitize($_POST['tel']);
    $commentaire       = sanitize($_POST['commentaire']);
    $frais_livraison   = sanitize($_POST['frais_livraison']);
    $prod_cmd          = sanitize($_POST['prod_cmd']);
    $qte_cmd           = sanitize($_POST['qte_cmd']);
    $etat              = '1';
    $descriptionCmd    ='';

    $nbArticles=count($_SESSION['panier']['idcart']);
    if($nbArticles > 0){
        for ($i=0 ;$i < $nbArticles ; $i++) {
            $subGlobal = $montant_globale + $_SESSION['panier']['price'][$i];
            $subGlobal = str_replace(' ','',$subGlobal);
        }
    }else{
        $subGlobal = $montant_globale;
    }

    $requete = 'INSERT INTO `commandes` 
    ( `date`, `sous_total`, `total`, `moyen_paiement`,`frais_livraison`,`nom`,`prenom`,`email`, `adresse`, `ville`, `cp`, `tel`, `commentaire`,  `etat`,`cmd_express`) 
    VALUES
    ( "'. $datec .'", "'. $subGlobal .'", "'. $globale .'", "'. $moyen_paiement .'","'.$frais_livraison.'", "'. $nom .'","'. $prenom .'","'. $email .'","'. $adresse .'", "'. $ville .'", "'. $cp .'","'. $phone .'", "'. $commentaire .'", "'.$etat.'","'.$_SESSION['panier']['typeCMD'].'")';
    $connexion = ouvrirCnx() or die("erreur cnx");
    $resultat  = mysqli_query($connexion, $requete);    
    $id_cmd    = mysqli_insert_id($connexion);
    $nombre_cmd =  sprintf("%05d", $id_cmd);
    $code_cmd  = date("y").date("m").$nombre_cmd;

    $cmd = $id_cmd;

    $client = $nom.' '.$prenom;

    $sender_email = envoiEmail(9);
    $headersMail .= 'From:'.$nom_site.' <'.$sender_email.'>'. "\r\n";
    $sujet    = sujetEmail(9);
    $sujet    = str_replace('%%NCMD%%',$cmd,$sujet);
    $contenumsg =  messageEmail(9);
    $contenumsg =  str_replace('%%NOMCLT%%',$client,$contenumsg);
    $contenumsg =  str_replace('%%MNTCMD%%',totalCommande($cmd),$contenumsg);
    $contenumsg =  str_replace('%%DETAILSCMD%%',detailsCommande($cmd),$contenumsg);
    $contenumsg .= '<br/> Commentaire : '.$commentaire;
    mail($email_contact, $sujet, $contenumsg, $headersMail, "-f ".$sender_email);

    $requete_cmd = 'UPDATE `commandes` set `code`="'.$code_cmd.'" WHERE `id`="'.$id_cmd.'"';
    $resultat_cmd = executeRequete($requete_cmd); 

    $totalLCMD = $qte_cmd * $montant_globale;

    $requete_ligneExp  =  "INSERT INTO `ligne_commande` 
    (`idcommande`, `id_produit`, `quantite`, `prix`, `prix_promo`, `total`, `etat`)
    VALUES
    ('". $id_cmd ."', '". $prod_cmd ."', '". $qte_cmd ."', '". $montant_globale ."', '". $montant_globale ."', '". $totalLCMD ."',  '".$etat."')";
    $resultat_ligneExp = executeRequete($requete_ligneExp);

    $descriptionCmd.=$qte_cmd.' x '.titreProduits($prod_cmd);

    $nbArticles=count($_SESSION['panier']['idcart']);
    if($nbArticles > 0){
        $total_globale ="";
        for ($i=0 ;$i < $nbArticles ; $i++) {
            if($_SESSION['panier']['promo'][$i]) {
                $prix1 = $_SESSION['panier']['promo'][$i];
                $totalProduit = $_SESSION['panier']['promo'][$i]*$_SESSION['panier']['qte_prd'][$i];
            } else {
                $prix1 = $_SESSION['panier']['price'][$i];
                $totalProduit = $_SESSION['panier']['price'][$i]*$_SESSION['panier']['qte_prd'][$i];
            }
            $prix  = $_SESSION['panier']['promo'][$i];
            $total = $_SESSION['panier']['qte_prd'][$i] * $prix1;

            $descriptionCmd .= $_SESSION['panier']['qte_prd'][$i].' x '.titreProduits($_SESSION['panier']['idcart'][$i]);

            $total_globale = $total_globale + $total;

            $requete_ligne  =  "INSERT INTO `ligne_commande` 
            (`idcommande`, `id_produit`, `quantite`, `prix`, `prix_promo`, `total`, `etat`)
            VALUES
            ('". $id_cmd ."', '". $_SESSION['panier']['idcart'][$i] ."', '". $_SESSION['panier']['qte_prd'][$i] ."', '". $_SESSION['panier']['price'][$i] ."', '". $_SESSION['panier']['promo'][$i] ."', '". $totalProduit ."',  '".$etat."')";
            $resultat_ligne = executeRequete($requete_ligne);

            $cnxStock = ouvrirCnx();
            $pidStock = intval($_SESSION['panier']['idcart'][$i]);
            $qteStock = intval($_SESSION['panier']['qte_prd'][$i]);
            $ancienneQteStock = max(0, intval(quantiteProduits($pidStock)));
            $quantite_produit = max(0, $ancienneQteStock - $qteStock);
            $requete2 = 'UPDATE `produits` set `quantite`="'. $quantite_produit .'" WHERE `id`="'.$pidStock.'"';
            $result2  = executeRequete($requete2);
            stock_enregistrer_mouvement($cnxStock, $pidStock, null, $ancienneQteStock, $quantite_produit, 'commande_express', 'Commande #'.$id_cmd, 'client');
            if (!empty($_SESSION['panier']['vids'][$i])) {
                $vids_esc = mysqli_real_escape_string($cnxStock, $_SESSION['panier']['vids'][$i]);
                $resVarStock = mysqli_query($cnxStock, "SELECT id, quantite FROM produit_variations WHERE idproduit = $pidStock AND valeurs_ids = '$vids_esc' LIMIT 1");
                $rowVarStock = $resVarStock ? mysqli_fetch_assoc($resVarStock) : null;
                $reqVarUpdate = "UPDATE `produit_variations` set `quantite` = GREATEST(0, quantite - $qteStock) WHERE `idproduit`='$pidStock' AND `valeurs_ids`='".$vids_esc."'";
                executeRequete($reqVarUpdate);
                if ($rowVarStock) {
                    stock_enregistrer_mouvement($cnxStock, $pidStock, intval($rowVarStock['id']), max(0, intval($rowVarStock['quantite'])), max(0, intval($rowVarStock['quantite']) - $qteStock), 'commande_express', 'Commande #'.$id_cmd, 'client');
                }
            }
            stock_synchroniser_etat($cnxStock, $pidStock);
        } 
    }

    // Gestion des modes de paiement
    if($moyen_paiement == 10){
        $urlOg .= $descriptionCmd;
        $urlOg = rtrim($urlOg," / ");
        $payment_link = "https://wa.me/".$cmd_num_whatsapp."?text=".urlencode("Commande Express Paiement en ligne:".$urlOg);
        
        // ... Partie paiement en ligne (commentée) ...

    }

    if($moyen_paiement == 11){
        $urlOg .= $descriptionCmd;
        $urlOg = rtrim($urlOg," / ");
        $payment_link = "https://wa.me/".$cmd_num_whatsapp."?text=".urlencode("Commande Express / Paiement D17:".$urlOg);
    }

    if($moyen_paiement == 12){
        $urlOg .= $descriptionCmd;
        $urlOg = rtrim($urlOg," / ");
        $payment_link = "https://wa.me/".$cmd_num_whatsapp."?text=".urlencode("Commande Express / Paiement Paypal:".$urlOg);
    }

    // *** Ajout Western Union ***
    if($moyen_paiement == 13){
        $urlOg .= $descriptionCmd;
        $urlOg = rtrim($urlOg," / ");
        $payment_link = "https://wa.me/".$cmd_num_whatsapp."?text=".urlencode("Commande Express / Paiement Western Union : ".$urlOg);
    }

    // ──────────────────────────────────────────────────────────
    // Confiva Logistics API - Création du colis
    // ──────────────────────────────────────────────────────────
    $confiva_key = !empty($confiva_api_key) ? $confiva_api_key : '';
    if(!empty($confiva_key)) {
        $clean_contenu = strip_tags(str_replace(' x ', 'x', $descriptionCmd));
        
        $confiva_data = [
            'nom_client' => $nom . ' ' . $prenom,
            'adresse'    => $adresse,
            'gouvernorat'=> ucfirst(strtolower($ville)),
            'city'       => $ville,
            'telephone'  => $phone,
            'prix'       => $globale,
            'contenu'    => substr($clean_contenu, 0, 100) . ' (Express)',
            'echange'    => "0",
            'autoriser_ouverture' => "0"
        ];
        
        $chConf = curl_init('https://expediteur.confiva-logistics.com/api/client/colis/create');
        curl_setopt($chConf, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($chConf, CURLOPT_POST, true);
        curl_setopt($chConf, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'x-api-key: ' . $confiva_key
        ]);
        curl_setopt($chConf, CURLOPT_POSTFIELDS, json_encode($confiva_data));
        curl_setopt($chConf, CURLOPT_TIMEOUT, 5); 
        curl_setopt($chConf, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($chConf, CURLOPT_SSL_VERIFYHOST, false);
        
        $confiva_resp = curl_exec($chConf);
        $confiva_code = curl_getinfo($chConf, CURLINFO_HTTP_CODE);
        curl_close($chConf);
        
        if ($confiva_code == 200 || $confiva_code == 201) {
            $c_res = json_decode($confiva_resp, true);
            if(isset($c_res['code_barres']) && !empty($c_res['code_barres'])) {
                $barcode = sanitize($c_res['code_barres']);
                executeRequete("UPDATE `commandes` SET `code_envoi`='".$barcode."' WHERE `id`='".$id_cmd."'");
            }
        }
    }
    // ──────────────────────────────────────────────────────────

    $msg="Votre commande a été bien enregistrée.";

    unset($_SESSION['panier']);
    
    // Redirection propre vers la page de confirmation sans bloquage de popup
    ?>
        <script language="javascript">
         <!--
          window.location = '<?php echo lienConfirm($cmd); ?>';
         //-->
        </script>
    <?php 
} ?>
