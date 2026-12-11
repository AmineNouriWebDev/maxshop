<!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- Row -->
<?php

// Affectations caractéristique <-> catégories (migration 000009)
if (!function_exists('carac_sauver_categories')) {
    function carac_sauver_categories($idcarac, $idsCat)
    {
        global $connexion;
        if (!$connexion || intval($idcarac) <= 0) { return; }
        $chk = mysqli_query($connexion, "SHOW TABLES LIKE 'caracteristiques_categories'");
        if (!$chk || mysqli_num_rows($chk) === 0) { return; }
        mysqli_query($connexion, "DELETE FROM caracteristiques_categories WHERE idcaracteristique = " . intval($idcarac));
        foreach (array_unique(array_map('intval', (array) $idsCat)) as $idcat) {
            if ($idcat > 0) {
                mysqli_query($connexion, "INSERT IGNORE INTO caracteristiques_categories (`idcaracteristique`, `idcategorie`) VALUES (" . intval($idcarac) . ", $idcat)");
            }
        }
    }
}
if (!function_exists('carac_categories_liees')) {
    function carac_categories_liees($idcarac)
    {
        global $connexion;
        $ids = [];
        if ($connexion && intval($idcarac) > 0) {
            $chk = mysqli_query($connexion, "SHOW TABLES LIKE 'caracteristiques_categories'");
            if ($chk && mysqli_num_rows($chk) > 0) {
                $res = mysqli_query($connexion, "SELECT idcategorie FROM caracteristiques_categories WHERE idcaracteristique = " . intval($idcarac));
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) { $ids[] = intval($row['idcategorie']); }
                }
            }
        }
        return $ids;
    }
}
$caracLinkedCats = [];
$caracErreur = '';
$caracTitreSaisi = '';
$caracEtatSaisi = '1';
if (isset($_POST['action']) && $_POST['action'] == 'ajout' )
{
	$titre  	  = formReception($_POST['titre']);
	$ordre 		  = afficheMaxOrdre('caracteristiques', 1); // champ Ordre retire du formulaire
	$etat 		  = formReception($_POST['etat']);	
	
	$link    	  = nett(formReception($_POST['titre']));

	$caracTitreSaisi = isset($_POST['titre']) ? (string) $_POST['titre'] : '';
	$caracEtatSaisi = isset($_POST['etat']) ? (string) $_POST['etat'] : '1';
	$caracLinkedCats = (isset($_POST['categories']) && is_array($_POST['categories'])) ? array_values(array_unique(array_map('intval', $_POST['categories']))) : [];
	if (empty($caracLinkedCats)) {
		$caracErreur = 'Veuillez affecter cette caractéristique à au moins une catégorie.';
	} else {
	$datec        = timestampTD(date("d/m/Y H:i:s"));
	$auteur       = auteur_id();
	
		$requete  = 'INSERT INTO `caracteristiques` ( `titre`,`link`, `ordre`, `etat`, `auteur`, `datecreation`) VALUES ("'. $titre .'", "'. $link .'","'. $ordre .'", "'. $etat .'","'. $auteur .'","'. $datec .'")';
		
		$result   = executeRequete($requete);
		if (isset($GLOBALS['connexion']) && $GLOBALS['connexion']) { carac_sauver_categories(intval(mysqli_insert_id($GLOBALS['connexion'])), $caracLinkedCats); }
		$caracLinkedCats = [];


	?>
	<script language="javascript">
	<!--
		window.location = 'index.php?r=caracteristiques';
	-->
	</script>
	<?php
	//echo $strSQL
	}
}
?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Ajouter une caractéristique </h4>
                                <?php if (!empty($caracErreur)): ?><div style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;border-radius:6px;padding:10px 14px;margin-bottom:14px;font-size:.9rem;"><?php echo htmlspecialchars($caracErreur, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
                                
								
                                <script>function verifierCategoriesCaracteristique(f){if(!f.querySelector('input[name="categories[]"]:checked')){alert('Veuillez affecter cette caractéristique à au moins une catégorie.');return false;}return true;}</script>
                                <form method="POST" enctype="multipart/form-data" novalidate="novalidate" onsubmit="return verifierCategoriesCaracteristique(this)">
                                    <div class="form-group">
                                        <h5>Titre <span class="text-danger">*</span></h5>
                                        <div class="controls">
                                            <input type="text" name="titre" value="<?php echo htmlspecialchars($caracTitreSaisi, ENT_QUOTES, 'UTF-8'); ?>" class="form-control" required data-validation-required-message="Ce champ est obligatoire"> </div>
                                    </div>    
									

                                    <div class="row">
                                     <div class="col-md-12">
                                      <div class="form-group">
                                        <h5>Catégories concernées</h5>
                                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:4px 14px;max-height:240px;overflow-y:auto;border:1px solid #ddd;border-radius:6px;padding:10px 12px;">
                                        <?php
                                        $reqCatParent = 'SELECT id, titre FROM `categories_blog` WHERE `etat`="1" AND `idparent`="0" ORDER BY `ordre` ASC, `titre` ASC';
                                        $resCatParent = executeRequete($reqCatParent);
                                        while ($catP = mysqli_fetch_assoc($resCatParent)) {
                                            echo '<label style="display:flex;gap:6px;align-items:center;font-weight:600;"><input type="checkbox" name="categories[]" value="' . intval($catP['id']) . '"' . (in_array(intval($catP['id']), $caracLinkedCats, true) ? ' checked' : '') . '> ' . htmlspecialchars(trim($catP['titre']), ENT_QUOTES, 'UTF-8') . '</label>';
                                            $reqCatSub = 'SELECT id, titre FROM `categories_blog` WHERE `etat`="1" AND `idparent`="' . intval($catP['id']) . '" ORDER BY `ordre` ASC, `titre` ASC';
                                            $resCatSub = executeRequete($reqCatSub);
                                            while ($catS = mysqli_fetch_assoc($resCatSub)) {
                                                echo '<label style="display:flex;gap:6px;align-items:center;padding-left:14px;"><input type="checkbox" name="categories[]" value="' . intval($catS['id']) . '"' . (in_array(intval($catS['id']), $caracLinkedCats, true) ? ' checked' : '') . '> &#8618; ' . htmlspecialchars(trim($catS['titre']), ENT_QUOTES, 'UTF-8') . '</label>';
                                                $reqCatGrand = 'SELECT id, titre FROM `categories_blog` WHERE `etat`="1" AND `idparent`="' . intval($catS['id']) . '" ORDER BY `ordre` ASC, `titre` ASC';
                                                $resCatGrand = executeRequete($reqCatGrand);
                                                while ($catG = mysqli_fetch_assoc($resCatGrand)) {
                                                    echo '<label style="display:flex;gap:6px;align-items:center;padding-left:28px;"><input type="checkbox" name="categories[]" value="' . intval($catG['id']) . '"' . (in_array(intval($catG['id']), $caracLinkedCats, true) ? ' checked' : '') . '> &#8618; ' . htmlspecialchars(trim($catG['titre']), ENT_QUOTES, 'UTF-8') . '</label>';
                                                }
                                            }
                                        }
                                        ?>
                                        </div>
                                        <small style="color:#64748b;"><strong>Affectation obligatoire :</strong> cochez au moins une catégorie. Une sous-catégorie hérite des caractéristiques de sa catégorie parente.</small>
                                      </div>
                                     </div>
                                    </div>
                                    <div class="row">
                                     <div class="col-md-6">
                                       <div class="form-group">
                                        <h5>Etat</h5>
                                        <div class="controls">
                                            <select name="etat" id="select" class="form-control">
                                                <option value="1" <?php echo ($caracEtatSaisi === '1') ? 'selected' : ''; ?>>Actif</option>
                                                <option value="0" <?php echo ($caracEtatSaisi === '0') ? 'selected' : ''; ?>>Inactif</option>
                                            </select>
                                        </div>
                                    </div>
                                     </div>
                                    </div>
                                    
                                    <div class="text-xs-right">
                                        <button type="submit" class="btn btn-info">Enregistrer</button>
                                        <button type="reset" class="btn btn-inverse" onclick="location.href='index.php?r=caracteristiques'">Annuler</button>
                                        <input name="action" type="hidden" id="action" value="ajout">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>