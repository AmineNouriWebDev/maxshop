<?php

	session_start();
	include("include.php");
	
	if(isset($_GET['link']) && $_GET['link'] != '' ){	
		$link=  sanitize($_GET['link']); 	
    	$requete = "SELECT * FROM `categories_blog` WHERE `link` = '".$link."'";
        $resultat = executeRequete($requete);
        $data = mysqli_fetch_array($resultat);
        if($data['id']!=""){
            
            $id     = afficheChamp($data['id']);
            $titre  = titreCategories($data['link']);    
            $photo  = isset($data['photo']) ? afficheChamp($data['photo']) : '';	   
			$idp    = afficheChamp($data['idparent']);		   	
			$typeOg = "Category";
			$imgOg  = 'media/blog/'.$photo;
			if($idp != 0){
			    
                $titrecp  = titreCategories(linkCategBlog($idp)); 
                
    			$urlOg  = lienCategorieEquipements($link);
                if($data['titre_page'] != '') $title_page=afficheChamp1($data['titre_page']); else { $title_page = str_replace("%%SOUSCATEGORIE%%",$titre,$title_scateg); $title_page = str_replace("%%CATEGORIE%%",$titrecp,$title_page); }
                if($data['keywords'] != '') $keywords_page=afficheChamp($data['keywords']); else { $keywords_page = str_replace("%%SOUSCATEGORIE%%",$titre,$keywords_scateg); $keywords_page = str_replace("%%CATEGORIE%%",$titrecp,$keywords_page);  }
                if($data['description'] != '') $description_page=afficheChamp($data['description']); else { $description_page = str_replace("%%SOUSCATEGORIE%%",$titre,$description_scateg); $description_page = str_replace("%%CATEGORIE%%",$titrecp,$description_page); }
			}else{
    			$urlOg  = lienCategories($link);
                if($data['titre_page'] != '') $title_page=afficheChamp1($data['titre_page']); else $title_page = str_replace("%%CATEGORIE%%",$titre,$title_categ);
                if($data['keywords'] != '') $keywords_page=afficheChamp($data['keywords']); else $keywords_page = str_replace("%%CATEGORIE%%",$titre,$keywords_categ);
                if($data['description'] != '') $description_page=afficheChamp($data['description']); else $description_page = str_replace("%%CATEGORIE%%",$titre,$description_categ);
			}
        }
	}elseif(isset($_GET['promo'])){
	    
    	$requete = "SELECT * FROM `site_menu` WHERE `id` = '23'";
        $resultat = executeRequete($requete);
        $data = mysqli_fetch_array($resultat);
        if($data['id']!=""){
            
            $id=afficheChamp($data['id']);
            $titre=afficheChamp($data['titre']);		        
            $contenu=afficheChamp($data['contenu']);
            $description_page=afficheChamp($data['description']);
            $title_page=afficheChamp($data['titre_page']);
            $keywords_page=afficheChamp($data['keywords']);
        }
	}else{
	    
    	$requete = "SELECT * FROM `site_menu` WHERE `id` = '18'";
        $resultat = executeRequete($requete);
        $data = mysqli_fetch_array($resultat);
        if($data['id']!=""){
            
            $id=afficheChamp($data['id']);
            $titre=afficheChamp($data['titre']);		        
            $contenu=afficheChamp($data['contenu']);
            $description_page=afficheChamp($data['description']);
            $title_page=afficheChamp($data['titre_page']);
            $keywords_page=afficheChamp($data['keywords']);
            
        }else{
            
            $url = current_url();
            $date = timestampTD(date("d/m/Y H:i:s"));
            executeRequete("INSERT INTO `pages_introuvables`(`url_page`, `date`) VALUES ('".$url."','".$date."')");
            ?>
        	<script language="javascript">
        	<!--
        		window.location = '/error404.html';
        	-->
        	</script>
        	<?php
        	exit;
        }
	}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <?php include('includes/script-header.php'); ?>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    body { margin: 0; font-family: 'Inter', system-ui, sans-serif; background: var(--shop-bg-base); color: var(--shop-text-primary); }

    /* ── Page Container & Layout ── */
    .shop-shell {
      width: 100%;
      max-width: 1480px;
      margin: 0 auto;
      padding: 1.25rem clamp(0.75rem, 2vw, 1.75rem) 2.5rem;
    }
    .shop-hero-header {
      margin-bottom: 1.25rem;
      padding: 1.15rem 1.35rem;
      border-radius: 1.25rem;
      background:
        radial-gradient(circle at 90% 15%, color-mix(in srgb, var(--shop-primary) 12%, transparent), transparent 55%),
        var(--shop-surface);
      border: 1px solid var(--shop-border);
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }
    .shop-breadcrumb {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.35rem;
      list-style: none;
      margin: 0 0 0.65rem;
      padding: 0;
      font-size: 0.8rem;
      font-weight: 500;
      color: var(--shop-text-secondary);
    }
    .shop-breadcrumb a {
      color: var(--shop-text-secondary);
      text-decoration: none;
      transition: color 150ms ease;
    }
    .shop-breadcrumb a:hover { color: var(--shop-primary); }
    .shop-breadcrumb .sep { opacity: 0.45; font-size: 0.7rem; }
    .shop-breadcrumb .current { color: var(--shop-primary); font-weight: 700; }

    .shop-page-title-row {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .shop-page-title {
      margin: 0;
      font-size: clamp(1.35rem, 1.1rem + 1.2vw, 1.95rem);
      font-weight: 800;
      letter-spacing: -0.025em;
      color: var(--shop-text-primary);
      line-height: 1.15;
    }
    .shop-page-sub {
      margin: 0.25rem 0 0;
      font-size: 0.875rem;
      color: var(--shop-text-secondary);
    }

    /* ── Category Pills Explorer ── */
    .shop-cat-pills {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      overflow-x: auto;
      padding: 0.2rem 0 0.35rem;
      margin-top: 0.95rem;
      scrollbar-width: none;
    }
    .shop-cat-pills::-webkit-scrollbar { display: none; }
    .shop-cat-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.44rem 0.9rem;
      border-radius: 9999px;
      border: 1px solid var(--shop-border);
      background: var(--shop-bg-base);
      color: var(--shop-text-primary);
      font-size: 0.8125rem;
      font-weight: 600;
      white-space: nowrap;
      text-decoration: none;
      transition: all 180ms ease;
    }
    .shop-cat-pill:hover {
      border-color: var(--shop-primary);
      color: var(--shop-primary);
      background: color-mix(in srgb, var(--shop-primary) 7%, var(--shop-surface));
      text-decoration: none;
      transform: translateY(-1px);
    }
    .shop-cat-pill.is-active {
      background: var(--shop-primary);
      border-color: var(--shop-primary);
      color: #fff;
      box-shadow: 0 6px 16px color-mix(in srgb, var(--shop-primary) 28%, transparent);
    }

    /* ── Brands Strip on Category Pages ── */
    .shop-brands-strip {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      overflow-x: auto;
      padding: 0.25rem 0 0.5rem;
      margin-bottom: 1rem;
      scrollbar-width: thin;
    }
    .shop-brand-chip {
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 118px;
      height: 54px;
      padding: 0.4rem 0.7rem;
      border-radius: 0.85rem;
      background: #ffffff;
      border: 1px solid var(--shop-border);
      transition: transform 180ms ease, border-color 180ms ease, box-shadow 180ms ease;
    }
    .shop-brand-chip:hover {
      transform: translateY(-2px);
      border-color: var(--shop-primary);
      box-shadow: 0 8px 18px -6px color-mix(in srgb, var(--shop-primary) 26%, transparent);
    }
    .shop-brand-chip img { max-width: 100%; max-height: 100%; object-fit: contain; }

    /* ── 2-Column Main Layout ── */
    #shopMainWrapper {
      display: flex;
      align-items: flex-start;
      gap: 1.35rem;
      position: relative;
      overflow: visible;
    }
    #shopProductArea {
      flex: 1 1 0;
      min-width: 0;
    }

    /* Sidebar Desktop (Visible & Sticky by default, collapsible) */
    #shopSidebar {
      width: 280px;
      flex-shrink: 0;
      background: var(--shop-surface);
      border: 1px solid var(--shop-border);
      border-radius: 1.25rem;
      padding: 1.1rem;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
      position: sticky;
      top: 128px;
      max-height: calc(100vh - 144px);
      overflow-y: auto;
      transition: width 250ms ease, opacity 220ms ease, padding 220ms ease;
    }
    body.shop-sidebar-collapsed #shopSidebar {
      display: none;
    }
    .shop-sidebar-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      padding-bottom: 0.85rem;
      margin-bottom: 0.85rem;
      border-bottom: 1px solid var(--shop-border);
    }
    .shop-sidebar-title {
      margin: 0;
      font-size: 0.98rem;
      font-weight: 800;
      color: var(--shop-text-primary);
      display: flex;
      align-items: center;
      gap: 0.45rem;
    }
    .shop-sidebar-title i { color: var(--shop-primary); }
    .shop-reset-btn {
      border: none;
      background: color-mix(in srgb, var(--shop-primary) 10%, transparent);
      color: var(--shop-primary);
      font-size: 0.75rem;
      font-weight: 700;
      padding: 0.32rem 0.65rem;
      border-radius: 999px;
      cursor: pointer;
      transition: background 150ms ease, color 150ms ease;
    }
    .shop-reset-btn:hover { background: var(--shop-primary); color: #fff; }
    .shop-drawer-close {
      display: none;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      border: 1px solid var(--shop-border);
      background: var(--shop-bg-base);
      color: var(--shop-text-primary);
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
    .shop-sidebar-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.55);
      backdrop-filter: blur(3px);
      z-index: 9490;
    }
    .shop-sidebar-mobile-foot { display: none; }

    @media (max-width: 1023px) {
      #shopSidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: min(330px, 88vw);
        max-height: 100vh;
        border-radius: 0 1.25rem 1.25rem 0;
        z-index: 9500;
        transform: translateX(-108%);
        transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
        display: flex;
        flex-direction: column;
      }
      body.shop-sidebar-mobile-open #shopSidebar { transform: translateX(0); }
      body.shop-sidebar-mobile-open .shop-sidebar-backdrop { display: block; }
      .shop-drawer-close { display: inline-flex; }
      .shop-sidebar-area-scroll { flex: 1; overflow-y: auto; padding-right: 0.2rem; }
      .shop-sidebar-mobile-foot {
        display: block;
        padding-top: 0.85rem;
        margin-top: 0.75rem;
        border-top: 1px solid var(--shop-border);
      }
    }

    /* Accordion Filter Groups */
    .shop-filter-acc {
      border-bottom: 1px solid color-mix(in srgb, var(--shop-border) 75%, transparent);
      padding: 0.65rem 0;
    }
    .shop-filter-acc:last-child { border-bottom: none; }
    .shop-filter-acc summary {
      list-style: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 0.82rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--shop-text-primary);
      padding: 0.25rem 0;
      user-select: none;
    }
    .shop-filter-acc summary::-webkit-details-marker { display: none; }
    .shop-filter-acc summary::after {
      content: '\f107';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      font-size: 0.78rem;
      color: var(--shop-text-secondary);
      transition: transform 200ms ease;
    }
    .shop-filter-acc[open] summary::after { transform: rotate(180deg); color: var(--shop-primary); }
    .shop-filter-body { padding-top: 0.6rem; }
    .shop-filter-search {
      width: 100%;
      padding: 0.42rem 0.7rem;
      margin-bottom: 0.55rem;
      border-radius: 0.6rem;
      border: 1px solid var(--shop-border);
      background: var(--shop-bg-base);
      color: var(--shop-text-primary);
      font-size: 0.8rem;
      outline: none;
    }
    .shop-filter-search:focus { border-color: var(--shop-primary); }
    .shop-filter-list {
      max-height: 220px;
      overflow-y: auto;
      padding-right: 0.25rem;
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
    }
    .shop-filter-check {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.28rem 0.35rem;
      border-radius: 0.45rem;
      cursor: pointer;
      font-size: 0.84rem;
      color: var(--shop-text-secondary);
      transition: background 140ms ease, color 140ms ease;
      margin: 0;
    }
    .shop-filter-check:hover {
      background: color-mix(in srgb, var(--shop-primary) 7%, transparent);
      color: var(--shop-text-primary);
    }
    .shop-filter-check input[type="checkbox"] {
      accent-color: var(--shop-primary);
      width: 15px;
      height: 15px;
      flex-shrink: 0;
      cursor: pointer;
    }

    /* jQuery UI slider */
    #price_range.ui-slider { height:5px !important; background:var(--shop-border,#E0DEFF) !important; border:none !important; border-radius:3px !important; width: 92% !important; margin: 1rem auto 0.65rem auto !important; }
    #price_range .ui-slider-range { background:var(--shop-primary,#5A31F4) !important; }
    #price_range .ui-slider-handle { width:16px !important;height:16px !important;top:-6px !important;border-radius:50% !important;background:var(--shop-primary,#5A31F4) !important;border:2px solid #fff !important;box-shadow:0 2px 6px rgba(90,49,244,.4) !important;cursor:pointer !important; }
    #price_range .ui-slider-handle:focus { outline:none !important; box-shadow:0 0 0 3px rgba(90,49,244,.25) !important; }

    /* ── Product Grid & List (True CSS Grid) ── */
    .product-grid-container {
      display: grid;
      gap: 0.9rem;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      align-items: stretch;
    }
    @media (min-width: 640px) {
      .product-grid-container { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (min-width: 1280px) {
      .product-grid-container { grid-template-columns: repeat(4, minmax(0, 1fr)); }
      body.shop-sidebar-collapsed .product-grid-container { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    }
    .product-grid-container > .list-element,
    .product-list-container > .list-element {
      border: none !important;
      padding: 0 !important;
      background: transparent !important;
      margin: 0 !important;
    }
    .product-list-container {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    /* Topbar & Filter Trigger */
    .shop-topbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      background: var(--shop-surface);
      border: 1px solid var(--shop-border);
      border-radius: 1rem;
      padding: 0.75rem 1rem;
      margin-bottom: 1rem;
      box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
    }
    .shop-filter-trigger {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      height: 36px;
      padding: 0 0.9rem;
      border-radius: 0.65rem;
      border: 1.5px solid color-mix(in srgb, var(--shop-primary) 35%, var(--shop-border));
      background: color-mix(in srgb, var(--shop-primary) 8%, var(--shop-surface));
      color: var(--shop-primary);
      font-size: 0.82rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 180ms ease;
    }
    .shop-filter-trigger:hover { background: var(--shop-primary); border-color: var(--shop-primary); color: #fff; }

    /* Pagination */
    .pagination .page-item.active .page-link {
      background-color: var(--shop-primary, #5a31f4) !important;
      border-color: var(--shop-primary, #5a31f4) !important;
      color: white !important;
    }
    .pagination .page-link {
      color: var(--shop-text-primary, #111827);
      background-color: var(--shop-surface, #fff);
      border-color: var(--shop-border, #e5e7eb);
      transition: all 0.2s ease;
    }
    .pagination .page-link:hover {
      background-color: var(--shop-primary, #5a31f4) !important;
      border-color: var(--shop-primary, #5a31f4) !important;
      color: white !important;
    }

    /* Sidebar Scrollbar */
    #shopSidebar::-webkit-scrollbar,
    .shop-filter-list::-webkit-scrollbar { width: 5px; }
    #shopSidebar::-webkit-scrollbar-track,
    .shop-filter-list::-webkit-scrollbar-track { background: transparent; }
    #shopSidebar::-webkit-scrollbar-thumb,
    .shop-filter-list::-webkit-scrollbar-thumb { background: color-mix(in srgb, var(--shop-primary) 45%, transparent); border-radius: 999px; }
  </style>
</head>
<body>
  <?php include('includes/feedback.php'); ?>
  <?php include('includes/header-tw.php'); ?>

  <?php include("includes/categorie.php"); ?>

  <?php include('includes/footer-tw.php'); ?>
  <?php include('includes/script-footer.php'); ?>
  <?php include('includes/script_panier.php'); ?>

	<?php
    $categ_cond = (isset($_GET['link']) && $_GET['link'] != '') ? ' (pv.categorie="'.idCategBlog($_GET['link']).'" || pv.idparent_categ="'.idCategBlog($_GET['link']).'") ' : ' 1 ';
    $p_categ_cond = (isset($_GET['link']) && $_GET['link'] != '') ? ' (p.categorie="'.idCategBlog($_GET['link']).'" || p.idparent_categ="'.idCategBlog($_GET['link']).'") ' : ' 1 ';
    $promo_cond = (isset($_GET['promo'])) ? ' AND (pv.prix_promo > 0) ' : '';
    $p_promo_cond = (isset($_GET['promo'])) ? ' AND (v.prix_promo > 0) ' : '';

    $type_cond = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND pv.type != 'A' " : " ";
    $p_type_cond = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND p.type != 'A' " : " ";

    $reqprice = "SELECT MIN(val) as min, MAX(val) as max FROM (
        SELECT prix_vente as val FROM produits pv WHERE $categ_cond $promo_cond $type_cond AND prix_vente > 0
        UNION ALL
        SELECT prix_promo as val FROM produits pv WHERE $categ_cond $promo_cond $type_cond AND prix_promo > 0
        UNION ALL
        SELECT v.prix_vente as val FROM produit_variations v JOIN produits p ON v.idproduit = p.id WHERE $p_categ_cond $p_promo_cond $p_type_cond AND v.prix_vente > 0
        UNION ALL
        SELECT v.prix_promo as val FROM produit_variations v JOIN produits p ON v.idproduit = p.id WHERE $p_categ_cond $p_promo_cond $p_type_cond AND v.prix_promo > 0
    ) as all_prices";
    
    $resprice = executeRequete($reqprice);
    $dataprice = mysqli_fetch_array($resprice);
    if (!$dataprice['min']) $dataprice['min'] = 0;
    if (!$dataprice['max']) $dataprice['max'] = 1000;
    ?>	
	
 	<script type="text/javascript">
    window.__shopViewMode = 'grid';

    $(document).ready(function(){

        var currentPage = 1;
        var minDefault = <?php echo floatval($dataprice['min'] ?? 0); ?>;
        var maxDefault = <?php echo floatval($dataprice['max'] ?? 1000); ?>;

		filter_data(1);

		function filter_data(page)
		{
            if(typeof page === 'undefined') page = 1;
            currentPage = page;

			var action = 'fetch_data';
            var minimum_price = $('#hidden_minimum_price').val();
            var maximum_price = $('#hidden_maximum_price').val();
            var promo         = "<?php if(isset($_GET['promo'])) echo 'promo';else echo ''; ?>";
			var brand = get_filter('brand');
			var typeEl = document.getElementById('typeProd');
			var linkEl = document.getElementById('linkProd');
			var type = typeEl ? typeEl.value : '';
			var link = linkEl ? linkEl.value : '';
			var category = get_filter('category');
			var caracteristique = get_filter('caracteristique');
			var sort = $('#sort_order').length ? $('#sort_order').val() : ($('.filter_data #sort_order').length ? $('.filter_data #sort_order').val() : 'price_asc');
			var stock_only = $('#stock_only_filter').is(':checked') || $('.filter_data #stock_only_filter').is(':checked') ? '1' : '';

			$('.filter_data').html('<div style="min-height:260px;display:flex;flex-direction:column;gap:0.75rem;align-items:center;justify-content:center;color:var(--shop-text-secondary);"><i class="fa fa-spinner fa-spin fa-2x" style="color:var(--shop-primary,#5A31F4);"></i><span style="font-size:0.85rem;font-weight:600;">Chargement du catalogue...</span></div>');

			$.ajax({
				url:"<?php echo CHEMIN; ?>includes/fetch_data.php",
				method:"POST",
				data:{
                    action:action,
                    brand:brand,
                    category:category,
                    caracteristique:caracteristique,
                    type:type,
                    minimum_price:minimum_price,
                    maximum_price:maximum_price,
                    link:link,
                    promo:promo,
                    sort:sort,
                    stock_only:stock_only,
                    page:currentPage
                },
				success:function(data){
					$('.filter_data').html(data);
                    if (window.__shopViewMode === 'list') {
                        $('#list').trigger('click');
                    }
                    if(window.compareSyncButtons) window.compareSyncButtons();
                    if(window.updateFlashCountdowns) window.updateFlashCountdowns();
				}
			});
		}

        window.filter_data_page = function(page){
            filter_data(page);
            var area = document.getElementById('shopProductArea');
            if (area) {
                var y = area.getBoundingClientRect().top + window.scrollY - 90;
                window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
            }
        };
        window.filter_data = function(){ filter_data(1); };

        window.resetAllShopFilters = function() {
            $('#shopSidebar input[type="checkbox"].common_selector').prop('checked', false);
            $('#hidden_minimum_price').val(minDefault);
            $('#hidden_maximum_price').val(maxDefault);
            $('#price_show').html(minDefault + ' DT - ' + maxDefault + ' DT');
            if ($('#price_range').hasClass('ui-slider')) {
                $('#price_range').slider('values', [minDefault, maxDefault]);
            }
            $('#shopSidebar .shop-filter-search').val('').trigger('input');
            filter_data(1);
        };

		function get_filter(class_name)
		{
			var filter = [];
			$('.'+class_name+':checked').each(function(){
				filter.push($(this).val());
			});
			$('select.'+class_name).each(function(){
				if($(this).val() && $(this).val() !== '') {
					filter.push($(this).val());
				}
			});
			return filter;
		}

		$(document).on('change', '.common_selector', function(){
			filter_data(1);
		});
		$(document).on('change', '.sort_selector', function(){
            filter_data(1);
        });

        /* Quick search inside filter lists */
        $(document).on('input', '.shop-filter-search', function(){
            var q = $(this).val().toLowerCase().trim();
            var list = $(this).closest('.shop-filter-body').find('.shop-filter-check');
            list.each(function(){
                var txt = $(this).text().toLowerCase();
                $(this).toggle(txt.indexOf(q) !== -1);
            });
        });

        $('#price_range').slider({
            range:true,
            min:minDefault,
            max:maxDefault,
            values:[minDefault, maxDefault],
            format:"DT",
            step:0.001,
            unit:'DT',
            stop:function(event, ui)
            {
                $('#price_show').html(ui.values[0] + ' DT - ' + ui.values[1] +' DT');
                $('#hidden_minimum_price').val(ui.values[0]);
                $('#hidden_maximum_price').val(ui.values[1]);
                filter_data(1);
            }
        });
    });

    window.toggleShopSidebar = function(forceClose) {
        if (window.innerWidth < 1024) {
            if (forceClose === true) {
                document.body.classList.remove('shop-sidebar-mobile-open');
            } else {
                document.body.classList.toggle('shop-sidebar-mobile-open');
            }
        } else {
            document.body.classList.toggle('shop-sidebar-collapsed');
        }
    };
    </script>
	
</body>
</html>
