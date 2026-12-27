<div class="shop-shell">
<?php
$variable2='<li class="breadcrumb-item"><a href="'.lienCategorie().'">Catalogue</a></li>';
$variable3 = '';
$variable4 = '';
$page_heading = 'Tous nos produits';
$page_sub = 'Parcourez notre catalogue complet, filtrez par catégorie, marque ou budget.';

if (isset($_GET['promo'])) {
    $variable3 = '<li class="sep" aria-hidden="true">/</li><li class="current">En promotions</li>';
    $page_heading = 'Offres & Promotions';
    $page_sub = 'Les meilleures remises du moment sélectionnées pour vous.';
}
if (isset($_GET['linkp']) && $_GET['linkp'] != '') {
    $linkp = sanitize($_GET['linkp']);
    $variable3 = '<li class="sep" aria-hidden="true">/</li><li><a href="'.lienCategories($linkp).'">'.titreCategories($linkp).'</a></li>';
}
if (isset($_GET['link']) && $_GET['link'] != '') {
    $link = sanitize($_GET['link']);
    $page_heading = titreCategories($link);
    $page_sub = 'Découvrez notre sélection dans la catégorie ' . titreCategories($link) . '.';
    $variable4 = '<li class="sep" aria-hidden="true">/</li><li class="current">'.titreCategories($link).'</li>';
}
?>

  <!-- ═══ SHOP HEADER & CATEGORY PILLS ═══ -->
  <div class="shop-hero-header">
    <nav aria-label="Fil d'Ariane">
      <ol class="shop-breadcrumb">
        <li><a href="<?php echo lienAccueil(); ?>"><i class="fa fa-home"></i> Accueil</a></li>
        <li class="sep" aria-hidden="true">/</li>
        <?php echo $variable2 . $variable3 . $variable4; ?>
      </ol>
    </nav>
    <div class="shop-page-title-row">
      <div>
        <h1 class="shop-page-title"><?php echo htmlspecialchars($page_heading); ?></h1>
        <p class="shop-page-sub"><?php echo htmlspecialchars($page_sub); ?></p>
      </div>
    </div>

    <?php
      $type_cond_pills = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND `type` != 'A' " : "";
      $current_cat_id = (isset($_GET['link']) && $_GET['link'] != '') ? intval(idCategBlog($_GET['link'])) : 0;
      $pill_parent = 0;
      if ($current_cat_id > 0) {
          $sub_check = executeRequete("SELECT COUNT(*) AS cnt FROM `categories_blog` WHERE `etat`='1' AND `idparent`='$current_cat_id' $type_cond_pills");
          $sub_row = $sub_check ? mysqli_fetch_assoc($sub_check) : ['cnt' => 0];
          if (intval($sub_row['cnt']) > 0) {
              $pill_parent = $current_cat_id;
          } else {
              $parent_q = executeRequete("SELECT idparent FROM `categories_blog` WHERE `id`='$current_cat_id' LIMIT 1");
              $parent_r = $parent_q ? mysqli_fetch_assoc($parent_q) : null;
              $pill_parent = $parent_r ? intval($parent_r['idparent']) : 0;
          }
      }
      $res_pills = executeRequete("SELECT id, titre, link, idparent FROM `categories_blog` WHERE `etat`='1' AND `idparent`='$pill_parent' $type_cond_pills ORDER BY `ordre` ASC");
    ?>
    <div class="shop-cat-pills" aria-label="Explorer les catégories">
      <a href="<?php echo lienCategorie(); ?>" class="shop-cat-pill <?php echo ($current_cat_id === 0 && !isset($_GET['promo'])) ? 'is-active' : ''; ?>">
        <i class="fa-solid fa-border-all"></i> Tous les produits
      </a>
      <?php if ($pill_parent > 0): ?>
        <a href="<?php echo lienCategories(linkCategBlog($pill_parent)); ?>" class="shop-cat-pill <?php echo ($current_cat_id === $pill_parent) ? 'is-active' : ''; ?>">
          Tout voir dans <?php echo htmlspecialchars(titreCategories(linkCategBlog($pill_parent))); ?>
        </a>
      <?php endif; ?>
      <?php while ($res_pills && ($pill = mysqli_fetch_assoc($res_pills))): ?>
        <?php
          $pill_href = (intval($pill['idparent']) > 0) ? lienCategorieEquipements($pill['link']) : lienCategories($pill['link']);
          $is_pill_active = ($current_cat_id === intval($pill['id']));
        ?>
        <a href="<?php echo htmlspecialchars($pill_href); ?>" class="shop-cat-pill <?php echo $is_pill_active ? 'is-active' : ''; ?>">
          <?php echo htmlspecialchars($pill['titre']); ?>
        </a>
      <?php endwhile; ?>
    </div>
  </div>

  <div class="shop-sidebar-backdrop" onclick="window.toggleShopSidebar(true)"></div>

  <div class="main main-content-wrapper" id="shopMainWrapper">

    <!-- ═══ SIDEBAR FILTERS ═══ -->
    <aside class="shop_sidebar_area" id="shopSidebar" aria-label="Filtres produits">
      <div class="shop-sidebar-head">
        <h2 class="shop-sidebar-title"><i class="fa fa-sliders"></i> Filtres</h2>
        <div style="display:flex;align-items:center;gap:0.4rem;">
          <button type="button" class="shop-reset-btn" onclick="window.resetAllShopFilters()">Réinitialiser</button>
          <button type="button" class="shop-drawer-close" onclick="window.toggleShopSidebar(true)" aria-label="Fermer les filtres"><i class="fa fa-times"></i></button>
        </div>
      </div>

      <div class="shop-sidebar-area-scroll">
        <!-- Prix -->
        <details class="shop-filter-acc" open>
          <summary>Prix</summary>
          <div class="shop-filter-body">
            <?php
            $categ_cond_inc = (isset($_GET['link']) && $_GET['link'] != '') ? ' (pv.categorie IN (SELECT id FROM categories_blog WHERE idparent="'.idCategBlog($_GET['link']).'" || id="'.idCategBlog($_GET['link']).'")) ' : ' 1 ';
            $p_categ_cond_inc = (isset($_GET['link']) && $_GET['link'] != '') ? ' (p.categorie IN (SELECT id FROM categories_blog WHERE idparent="'.idCategBlog($_GET['link']).'" || id="'.idCategBlog($_GET['link']).'")) ' : ' 1 ';
            $promo_cond_inc = (isset($_GET['promo'])) ? ' AND (pv.prix_promo > 0) ' : '';
            $p_promo_cond_inc = (isset($_GET['promo'])) ? ' AND (v.prix_promo > 0) ' : '';

            $type_cond_inc = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND pv.type != 'A' " : " ";
            $p_type_cond_inc = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND p.type != 'A' " : " ";

            $reqprice_inc = "SELECT MIN(val) as min, MAX(val) as max FROM (
                SELECT prix_vente as val FROM produits pv WHERE $categ_cond_inc $promo_cond_inc $type_cond_inc AND prix_vente > 0
                UNION ALL
                SELECT prix_promo as val FROM produits pv WHERE $categ_cond_inc $promo_cond_inc $type_cond_inc AND prix_promo > 0
                UNION ALL
                SELECT v.prix_vente as val FROM produit_variations v JOIN produits p ON v.idproduit = p.id WHERE $p_categ_cond_inc $p_promo_cond_inc $p_type_cond_inc AND v.prix_vente > 0
                UNION ALL
                SELECT v.prix_promo as val FROM produit_variations v JOIN produits p ON v.idproduit = p.id WHERE $p_categ_cond_inc $p_promo_cond_inc $p_type_cond_inc AND v.prix_promo > 0
            ) as all_prices";

            $resprice = executeRequete($reqprice_inc);
            $dataprice = mysqli_fetch_array($resprice);
            if (!$dataprice['min']) $dataprice['min'] = 0;
            if (!$dataprice['max']) $dataprice['max'] = 1000;
            ?>
            <input type="hidden" id="hidden_minimum_price" value="<?php echo $dataprice['min']; ?>" />
            <input type="hidden" id="hidden_maximum_price" value="<?php echo $dataprice['max']; ?>" />
            <p id="price_show" style="margin:0;text-align:center;"><?php echo $dataprice['min']; ?> DT - <?php echo $dataprice['max']; ?> DT</p>
            <div id="price_range"></div>
          </div>
        </details>

        <!-- Catégories -->
        <?php
        $type_cond_categ = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND `type` != 'A' " : "";
        if(isset($_GET['link']) && $_GET['link'] != '' ){
            $link = sanitize($_GET['link']);
            $idc_filter = intval(idCategBlog($link));
            $req = 'SELECT DISTINCT id,titre,link,type,idparent FROM `categories_blog` WHERE `etat` = "1" AND (`link` = "'.$link.'" OR `idparent` = "'.$idc_filter.'") '.$type_cond_categ.' ORDER BY `idparent` ASC, `ordre` ASC';
        }else{
            $req = 'SELECT DISTINCT id,titre,link,type,idparent FROM `categories_blog` WHERE `etat` = "1" '.$type_cond_categ.' ORDER BY `idparent` ASC, `ordre` ASC';
        }
        $res = executeRequete($req);
        $cat_rows = [];
        while ($res && ($data1 = mysqli_fetch_array($res))) { $cat_rows[] = $data1; }
        if (!empty($cat_rows)):
        ?>
        <details class="shop-filter-acc" open>
          <summary>Catégories (<?php echo count($cat_rows); ?>)</summary>
          <div class="shop-filter-body">
            <?php if (count($cat_rows) > 8): ?>
              <input type="search" class="shop-filter-search" placeholder="Filtrer les catégories..." aria-label="Filtrer les catégories">
            <?php endif; ?>
            <div class="shop-filter-list">
              <?php foreach ($cat_rows as $data1):
                $cid = intval($data1['id']);
                $is_checked = (isset($_GET['link']) && lienCategorieEquipements($data1['link']) == lienCategorieEquipements($_GET['link']));
                $prefix = (intval($data1['idparent']) > 0 && !isset($_GET['link'])) ? '↳ ' : '';
              ?>
                <label class="shop-filter-check" for="cat-<?php echo $cid; ?>">
                  <input class="common_selector category" type="checkbox" value="<?php echo $cid; ?>" id="cat-<?php echo $cid; ?>" <?php if ($is_checked) echo 'checked'; ?>>
                  <span><?php echo $prefix . htmlspecialchars(afficheChamp1($data1['titre'])); ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </details>
        <?php endif; ?>

        <!-- Marques -->
        <input type="hidden" id="linkProd" value="<?php if(isset($_GET['link']) && $_GET['link'] != '' ){ echo idCategBlog($_GET['link']); } ?>">
        <input type="hidden" id="typeProd" value="">
        <?php
        if(isset($_GET['link']) && $_GET['link'] != '' ){
            $idCategProd = idCategBlog($_GET['link']);
            $req1 = "SELECT id,raison FROM `marques` WHERE id IN (SELECT marque FROM `produits` WHERE `categorie` IN (SELECT id FROM categories_blog WHERE idparent IN (SELECT id FROM categories_blog WHERE idparent = '".$idCategProd."') OR idparent = '".$idCategProd."' OR id = '".$idCategProd."')) AND `etat`= '1' ORDER BY `ordre` ASC";
        }else{
            $req1 = "SELECT DISTINCT id,raison FROM `marques` WHERE `etat`= '1' ORDER BY `ordre` ASC";
        }
        $res1 = executeRequete($req1);
        $brand_rows = [];
        while ($res1 && ($data2 = mysqli_fetch_array($res1))) { $brand_rows[] = $data2; }
        if (!empty($brand_rows)):
        ?>
        <details class="shop-filter-acc" open>
          <summary>Marques (<?php echo count($brand_rows); ?>)</summary>
          <div class="shop-filter-body">
            <?php if (count($brand_rows) > 8): ?>
              <input type="search" class="shop-filter-search" placeholder="Rechercher une marque..." aria-label="Rechercher une marque">
            <?php endif; ?>
            <div class="shop-filter-list">
              <?php foreach ($brand_rows as $data2): $bid = intval($data2['id']); ?>
                <label class="shop-filter-check" for="brand-<?php echo $bid; ?>">
                  <input class="common_selector brand" type="checkbox" value="<?php echo $bid; ?>" id="brand-<?php echo $bid; ?>">
                  <span><?php echo htmlspecialchars(afficheChamp($data2['raison'])); ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </details>
        <?php endif; ?>

        <!-- Caractéristiques techniques (ignore les titres vides) -->
        <?php
        if(isset($_GET['link']) && $_GET['link'] != '' ){
            $idCategProd = idCategBlog($_GET['link']);
            $req3 = "SELECT * FROM `caracteristique_prod` WHERE valeur != '0' AND `idproduit` IN (SELECT id FROM `produits` WHERE `categorie` = '".$idCategProd."' OR `idparent_categ` = '".$idCategProd."') GROUP BY idcarac ORDER BY `id` ASC";
        }else{
            $req3 = "SELECT * FROM `caracteristique_prod` WHERE valeur != '0' GROUP BY idcarac ORDER BY `id` ASC";
        }
        $res3 = executeRequete($req3);
        $carac_idx = 0;
        while ($res3 && ($data3 = mysqli_fetch_array($res3))):
            $carac_title = trim((string) titreCaracteristiques($data3['idcarac']));
            if ($carac_title === '') continue;
            $req4 = 'SELECT cp.*, vc.valeur as val_label, vc.ordre as val_ordre FROM `caracteristique_prod` cp
                    INNER JOIN `valeur_caracteristique` vc ON vc.id = cp.valeur
                    WHERE cp.valeur != "0" AND cp.`idcarac` = "'.$data3['idcarac'].'"
                    GROUP BY cp.valeur ORDER BY vc.`ordre` ASC, vc.`id` ASC';
            $res4 = executeRequete($req4);
            $vals = [];
            while ($res4 && ($data4 = mysqli_fetch_array($res4))) {
                $valLib = trim((string) valeurCaracteristiques($data4['valeur']));
                if ($valLib !== '') {
                    $vals[] = ['id' => intval($data4['id']), 'label' => $valLib];
                }
            }
            if (!empty($vals)):
              $carac_idx++;
        ?>
        <details class="shop-filter-acc" <?php if ($carac_idx <= 2) echo 'open'; ?>>
          <summary><?php echo htmlspecialchars($carac_title); ?></summary>
          <div class="shop-filter-body">
            <div class="shop-filter-list">
              <?php foreach ($vals as $valItem): ?>
                <label class="shop-filter-check" for="carac-<?php echo $valItem['id']; ?>">
                  <input class="common_selector caracteristique" type="checkbox" value="<?php echo htmlspecialchars($valItem['label']); ?>" id="carac-<?php echo $valItem['id']; ?>">
                  <span><?php echo htmlspecialchars($valItem['label']); ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </details>
        <?php endif; endwhile; ?>
      </div>

      <div class="shop-sidebar-mobile-foot">
        <button type="button" onclick="window.toggleShopSidebar(true)" style="width:100%;padding:0.75rem 1rem;border-radius:0.75rem;border:none;background:var(--shop-primary);color:#fff;font-weight:700;cursor:pointer;">
          Voir les résultats
        </button>
      </div>
    </aside>

    <!-- ═══ MAIN PRODUCT AREA ═══ -->
    <div class="amado_product_area" id="shopProductArea">

      <?php if ((isset($_GET['link']) && $_GET['link'] != '') && !(isset($_GET['linkp']))):
        $categ = sanitize($_GET['link']);
        $idc   = idCategBlog($categ);
        $req_brands_strip = "SELECT DISTINCT pr.marque FROM categories_blog ctg, produits pr WHERE (pr.categorie IN (SELECT id FROM categories_blog WHERE idparent IN (SELECT id FROM categories_blog WHERE idparent = '$idc') OR idparent = '$idc' OR id = '$idc')) && ctg.link = '$categ' AND pr.marque != '0'";
        $res_brands_strip = executeRequete($req_brands_strip);
        $strip_brands = [];
        while ($res_brands_strip && ($datactg = mysqli_fetch_array($res_brands_strip))) {
            if ($datactg['marque'] != '0') $strip_brands[] = $datactg['marque'];
        }
        if (!empty($strip_brands)):
      ?>
      <div class="shop-brands-strip" aria-label="Marques disponibles dans cette catégorie">
        <?php foreach ($strip_brands as $mid): ?>
          <a href="<?php echo lienRechercheByCM(linkMarque($mid), $categ); ?>" class="shop-brand-chip" title="<?php echo htmlspecialchars(raisonMarque($mid)); ?>">
            <img src="<?php echo photoMarqueSite($mid); ?>" alt="<?php echo htmlspecialchars(raisonMarque($mid)); ?>" loading="lazy">
          </a>
        <?php endforeach; ?>
      </div>
      <?php endif; endif; ?>

      <div class="filter_data" style="min-height:260px;">
        <div style="min-height:260px;display:flex;flex-direction:column;gap:0.75rem;align-items:center;justify-content:center;color:var(--shop-text-secondary);">
          <i class="fa fa-spinner fa-spin fa-2x" style="color:var(--shop-primary,#5A31F4);"></i>
          <span style="font-size:0.85rem;font-weight:600;">Chargement du catalogue...</span>
        </div>
      </div>

    </div>
  </div>
</div>
