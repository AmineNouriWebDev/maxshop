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
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);"><path fill-rule="evenodd" d="M3 5.25a.75.75 0 01.75-.75h16.5a.75.75 0 01.75.75v13.5a.75.75 0 01-.75.75H3.75a.75.75 0 01-.75-.75V5.25zM8.25 9a.75.75 0 00-.75.75v4.5c0 .414.336.75.75.75h1.5a.75.75 0 00.75-.75v-4.5a.75.75 0 00-.75-.75H8.25zm5.25 0a.75.75 0 00-.75.75v4.5c0 .414.336.75.75.75h1.5a.75.75 0 00.75-.75v-4.5a.75.75 0 00-.75-.75h-1.5z" clip-rule="evenodd" /></svg>
                    Ajouter une caractéristique
                </div>
                <a href="index.php?r=caracteristiques" class="admin-btn admin-btn-ghost btn-sm"><i class="fa fa-arrow-left"></i> Retour à la liste</a>
            </div>
            <div class="admin-card-body" style="max-width:860px;">
                <?php if (!empty($caracErreur)): ?><div style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;border-radius:10px;padding:12px 16px;margin-bottom:18px;font-size:.9rem;font-weight:600;"><?php echo htmlspecialchars($caracErreur, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
                <form method="POST" novalidate="novalidate" onsubmit="return verifierCategoriesCaracteristique(this)">
                    <div class="admin-form-group">
                        <label for="caracTitre">Titre <span style="color:#dc2626;">*</span></label>
                        <input type="text" id="caracTitre" name="titre" value="<?php echo htmlspecialchars($caracTitreSaisi, ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="Ex : RAM, Taille d’écran, Couleur…" required>
                    </div>

                    <div class="admin-form-group">
                        <label>Catégories concernées <span style="color:#dc2626;">*</span>
                            <span id="caracCatCount" style="display:inline-block;background:rgba(90,49,244,.12);color:var(--color-primary);border-radius:999px;padding:2px 10px;font-size:.72rem;font-weight:700;margin-left:8px;">0 sélectionnée(s)</span>
                        </label>
                        <small style="display:block;color:var(--color-text-muted);margin-bottom:10px;">Cliquez sur une ou plusieurs catégories pour affecter cette caractéristique. Une sous-catégorie hérite des caractéristiques de sa catégorie parente.</small>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:12px;">
                            <input type="text" id="searchCaracCat" class="admin-input" style="flex:1;min-width:200px;max-width:320px;" placeholder="🔍 Rechercher une catégorie…" autocomplete="off">
                            <button type="button" class="admin-btn admin-btn-ghost btn-sm" id="caracCatCheckAll"><i class="fa fa-check-square-o"></i> Tout cocher</button>
                            <button type="button" class="admin-btn admin-btn-ghost btn-sm" id="caracCatUncheckAll"><i class="fa fa-square-o"></i> Tout décocher</button>
                        </div>
                        <div class="carac-cat-grid">
                        <?php
                        $reqCatParent = 'SELECT id, titre FROM `categories_blog` WHERE `etat`="1" AND `idparent`="0" ORDER BY `ordre` ASC, `titre` ASC';
                        $resCatParent = executeRequete($reqCatParent);
                        while ($catP = mysqli_fetch_assoc($resCatParent)) {
                            echo '<label class="carac-cat-pill lvl0"><input type="checkbox" name="categories[]" value="' . intval($catP['id']) . '"' . (in_array(intval($catP['id']), $caracLinkedCats, true) ? ' checked' : '') . '><span class="carac-cat-check">✓</span>' . htmlspecialchars(trim($catP['titre']), ENT_QUOTES, 'UTF-8') . '</label>';
                            $reqCatSub = 'SELECT id, titre FROM `categories_blog` WHERE `etat`="1" AND `idparent`="' . intval($catP['id']) . '" ORDER BY `ordre` ASC, `titre` ASC';
                            $resCatSub = executeRequete($reqCatSub);
                            while ($catS = mysqli_fetch_assoc($resCatSub)) {
                                echo '<label class="carac-cat-pill lvl1"><input type="checkbox" name="categories[]" value="' . intval($catS['id']) . '"' . (in_array(intval($catS['id']), $caracLinkedCats, true) ? ' checked' : '') . '><span class="carac-cat-check">✓</span>' . htmlspecialchars(trim($catS['titre']), ENT_QUOTES, 'UTF-8') . '</label>';
                                $reqCatGrand = 'SELECT id, titre FROM `categories_blog` WHERE `etat`="1" AND `idparent`="' . intval($catS['id']) . '" ORDER BY `ordre` ASC, `titre` ASC';
                                $resCatGrand = executeRequete($reqCatGrand);
                                while ($catG = mysqli_fetch_assoc($resCatGrand)) {
                                    echo '<label class="carac-cat-pill lvl2"><input type="checkbox" name="categories[]" value="' . intval($catG['id']) . '"' . (in_array(intval($catG['id']), $caracLinkedCats, true) ? ' checked' : '') . '><span class="carac-cat-check">✓</span>' . htmlspecialchars(trim($catG['titre']), ENT_QUOTES, 'UTF-8') . '</label>';
                                }
                            }
                        }
                        ?>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label for="caracEtat">État</label>
                        <select name="etat" id="caracEtat" class="admin-input admin-select" style="max-width:260px;">
                            <option value="1" <?php echo ($caracEtatSaisi === '1') ? 'selected' : ''; ?>>Actif</option>
                            <option value="0" <?php echo ($caracEtatSaisi === '0') ? 'selected' : ''; ?>>Inactif</option>
                        </select>
                    </div>

                    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:22px;">
                        <a href="index.php?r=caracteristiques" class="admin-btn admin-btn-ghost">Annuler</a>
                        <button type="submit" class="admin-btn admin-btn-primary"><i class="fa fa-save" style="margin-right:6px;"></i>Enregistrer</button>
                    </div>
                    <input type="hidden" name="action" value="ajout">
                </form>
            </div>
        </div>
    </div>
</div>
<style>
.carac-cat-grid{display:flex;flex-wrap:wrap;gap:8px;border:1.5px dashed var(--color-border,#D1C8F0);border-radius:14px;padding:14px;background:var(--color-bg-secondary,rgba(0,0,0,.02));}
.carac-cat-pill{position:relative;display:inline-flex;align-items:center;gap:6px;border:1.5px solid var(--color-border,#D1C8F0);background:#fff;color:var(--color-text-primary,#120b2e);border-radius:999px;padding:.42rem .85rem;font-size:.83rem;font-weight:500;cursor:pointer;user-select:none;transition:background .15s,color .15s,border-color .15s,transform .1s;}
.carac-cat-pill:hover{border-color:var(--color-primary);transform:translateY(-1px);}
.carac-cat-pill:active{transform:translateY(0);}
.carac-cat-pill input{position:absolute;opacity:0;width:0;height:0;pointer-events:none;}
.carac-cat-pill .carac-cat-check{opacity:0;width:13px;font-weight:800;transition:opacity .15s;}
.carac-cat-pill:has(input:checked){background:var(--color-primary);border-color:var(--color-primary);color:#fff;box-shadow:0 4px 12px rgba(90,49,244,.35);}
.carac-cat-pill:has(input:checked) .carac-cat-check{opacity:1;}
.carac-cat-pill.lvl0{font-weight:700;}
.carac-cat-pill.lvl1{margin-left:16px;}
.carac-cat-pill.lvl2{margin-left:32px;}
html.dark .carac-cat-pill{background:#1c1930;color:#EDE9FF;}
html.dark .carac-cat-pill:has(input:checked){background:var(--color-primary);color:#fff;}
</style>
<script>
function verifierCategoriesCaracteristique(f) {
    if (!f.querySelector('input[name="categories[]"]:checked')) {
        if (typeof showToast === 'function') { showToast('Veuillez affecter cette caractéristique à au moins une catégorie.', 'error'); }
        else { alert('Veuillez affecter cette caractéristique à au moins une catégorie.'); }
        return false;
    }
    return true;
}
document.addEventListener('DOMContentLoaded', function () {
    var grid = document.querySelector('.carac-cat-grid');
    var counter = document.getElementById('caracCatCount');
    var search = document.getElementById('searchCaracCat');
    if (!grid || !counter) { return; }
    function normal(str) { return (str || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); }
    function majCompteur() {
        counter.textContent = grid.querySelectorAll('input[name="categories[]"]:checked').length + ' sélectionnée(s)';
    }
    grid.addEventListener('change', majCompteur);
    var btnAll = document.getElementById('caracCatCheckAll');
    var btnNone = document.getElementById('caracCatUncheckAll');
    if (btnAll) { btnAll.addEventListener('click', function () { grid.querySelectorAll('input[name="categories[]"]').forEach(function (c) { c.checked = true; }); majCompteur(); }); }
    if (btnNone) { btnNone.addEventListener('click', function () { grid.querySelectorAll('input[name="categories[]"]').forEach(function (c) { c.checked = false; }); majCompteur(); }); }
    if (search) {
        search.addEventListener('input', function () {
            var q = normal(search.value);
            grid.querySelectorAll('.carac-cat-pill').forEach(function (pill) {
                pill.style.display = (q === '' || normal(pill.textContent).indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }
    majCompteur();
});
</script>
