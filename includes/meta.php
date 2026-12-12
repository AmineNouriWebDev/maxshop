	<!-- Required meta tags -->    
    <?php 
    if(!isset($developer_comment)) {
        // Fallback scope fetch if index.php lost the connec.php variable
        if(isset($connexion) && $connexion) {
            $dc_res = mysqli_query($connexion, "SELECT developer_comment FROM site_configuration LIMIT 1");
            if($dc_res && $dc_row = mysqli_fetch_assoc($dc_res)) {
                $developer_comment = $dc_row['developer_comment'];
            }
        }
    }
    if(isset($developer_comment) && $developer_comment != ''): 
    ?>
    <?php echo $developer_comment; ?>
    <?php endif; ?>
	
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Favicons Optimisés -->
    <link rel="icon" href="media/site/<?php echo $favicon; ?>" type="image/png" sizes="192x192" />
    <link rel="apple-touch-icon" href="media/site/<?php echo $favicon; ?>" />
    <link rel="icon" href="media/site/<?php echo $favicon; ?>" type="image/png" sizes="32x32" />
    <link rel="icon" href="media/site/<?php echo $favicon; ?>" type="image/png" sizes="16x16" />
    <link rel="shortcut icon" href="media/site/<?php echo $favicon; ?>" type="image/x-icon" />
    
    <!-- PWA Manifest — Permet l'installation sur mobile/desktop -->
    <link rel="manifest" href="<?php echo $chemin_absolu; ?>manifest.webmanifest.php">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="<?php echo isset($nom_site) ? htmlspecialchars($nom_site, ENT_QUOTES) : 'Offipro'; ?>">
        
    <title><?php if(isset($title_page) && $title_page !='') echo $title_page; else echo 'Accueil'; ?></title>
    <meta name="description" content="<?php echo isset($description_page) ? $description_page : ''; ?>" />
    <meta name="keywords" content="<?php echo isset($keywords_page) ? $keywords_page : ''; ?>" />
    <meta name="author" content="maxsolving.com">
    
    <?php if(isset($theme_color) && $theme_color !=''): ?>
    <meta name="theme-color" content="<?php echo $theme_color; ?>">
    <?php else: ?>
    <meta name="theme-color" content="#ffffff">
    <?php endif; ?>

    <?php if(isset($google_search_console) && $google_search_console != ''): ?>
    <meta name="google-site-verification" content="<?php echo $google_search_console; ?>" />
    <?php endif; ?>

    <?php if(isset($bing_verification) && trim((string) $bing_verification) != ''): ?>
    <meta name="msvalidate.01" content="<?php echo htmlspecialchars(trim((string) $bing_verification), ENT_QUOTES); ?>" />
    <?php endif; ?>

    <?php
    $ga4IdMeta = trim((string) ($ga4_id ?? ''));
    if ($ga4IdMeta === '' && isset($analytics) && trim((string) $analytics) !== '') { $ga4IdMeta = trim((string) $analytics); }
    $gaConsentMeta = ((($ga_consent_mode ?? '0') === '1') || (($ga_consent_mode ?? 0) === 1));
    $gtmIdMeta = trim((string) ($gtm_id ?? ''));
    ?>
    <?php if($ga4IdMeta != ''): ?>
    <!-- Google tag (gtag.js) -->
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      <?php if($gaConsentMeta): ?>
      gtag('consent', 'default', { 'analytics_storage': 'denied', 'ad_storage': 'denied', 'ad_user_data': 'denied', 'ad_personalization': 'denied', 'wait_for_update': 500 });
      <?php endif; ?>
      gtag('js', new Date());
      gtag('config', '<?php echo htmlspecialchars($ga4IdMeta, ENT_QUOTES); ?>');
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($ga4IdMeta, ENT_QUOTES); ?>"></script>
    <?php endif; ?>

    <?php if($gtmIdMeta != '' && preg_match('/^GTM-[A-Z0-9]+$/i', $gtmIdMeta)): ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo htmlspecialchars(strtoupper($gtmIdMeta), ENT_QUOTES); ?>');</script>
    <?php endif; ?>

    <?php 
        if(isset($price) && $price!="" && $price!="0.000"){
    ?>
    <meta property="product:retailer_item_id" content="<?php echo $id; ?>" />
    <?php 
        }
        
        // OpenGraph Defaults to avoid warnings
        $og_type = (isset($typeOg) && $typeOg != '') ? $typeOg : 'website';
        $og_url  = (isset($urlOg) && $urlOg != '') ? $urlOg : current_url();
        $og_img  = (isset($imgOg) && $imgOg != '') ? $chemin_absolu.$imgOg : $chemin_absolu."media/site/".(isset($logo) ? $logo : '');
        if ((isset($imgOg) && $imgOg == '') && isset($og_default_image) && trim((string) $og_default_image) != '') {
            $og_default_val = trim((string) $og_default_image);
            $og_img = preg_match('#^https?://#i', $og_default_val) ? $og_default_val : $chemin_absolu.'media/site/'.$og_default_val;
        }
    ?>
    <meta property="og:title" content="<?php if(isset($title_page) && $title_page !='') echo $title_page; else echo 'Accueil'; ?>" />
    <meta property="og:description" content="<?php echo isset($description_page) ? $description_page : ''; ?>" />
    <meta property="og:type" content="<?php echo $og_type; ?>" />
    <meta property="og:url" content="<?php echo $og_url; ?>" />
    <meta property="og:image" content="<?php echo $og_img; ?>" />
    <link rel="canonical" href="<?php echo $og_url; ?>" />
    <?php if ((($twitter_enabled ?? '1') === '1') || (($twitter_enabled ?? 1) === 1)): ?>
    <meta name="twitter:card" content="<?php echo htmlspecialchars(isset($twitter_card) && trim((string) $twitter_card) != '' ? trim((string) $twitter_card) : 'summary_large_image', ENT_QUOTES); ?>" />
    <meta name="twitter:title" content="<?php if(isset($title_page) && $title_page !='') echo $title_page; else echo 'Accueil'; ?>" />
    <meta name="twitter:description" content="<?php echo isset($description_page) ? $description_page : ''; ?>" />
    <meta name="twitter:image" content="<?php echo $og_img; ?>" />
    <?php if(isset($twitter_handle) && trim((string) $twitter_handle) != ''): ?>
    <meta name="twitter:site" content="@<?php echo htmlspecialchars(ltrim(trim((string) $twitter_handle), '@'), ENT_QUOTES); ?>" />
    <?php endif; ?>
    <?php endif; ?>
    
    <?php 
        if(isset($price) && $price!="" && $price!="0.000"){
    ?>
    <meta property="product:price:amount" content="<?php echo str_replace(".",",",$price); ?>" />
    <meta property="product:price:currency" content="TND" />
    <meta property="og:availability" content="<?php echo isset($availability) ? $availability : 'in stock'; ?>" />
    <?php 
        }
    ?> 

    <?php if(isset($facebook_pixel) && $facebook_pixel != ''): ?>
    <?php if($gaConsentMeta): ?>
    <!-- Meta Pixel Code (charge apres consentement) -->
    <script>
    window.__loadMetaPixel = function () {
        if (window.__metaPixelLoaded) { return; }
        window.__metaPixelLoaded = true;
        !function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '<?php echo $facebook_pixel; ?>');
        fbq('track', 'PageView');
    };
    try { if (localStorage.getItem('trackingConsent') === 'granted') { window.__loadMetaPixel(); } } catch (e) {}
    </script>
    <?php else: ?>
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '<?php echo $facebook_pixel; ?>');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=<?php echo $facebook_pixel; ?>&ev=PageView&noscript=1"
    /></noscript>
    <?php endif; ?>
    <!-- End Meta Pixel Code -->
    <?php endif; ?>

    <?php if ((($schema_org_enabled ?? '1') === '1' || ($schema_org_enabled ?? 1) === 1) && (($schema_organization ?? '1') === '1' || ($schema_organization ?? 1) === 1)): ?>
    <!-- JSON-LD Structured Data: Organization -->
    <?php
    $orgSameAs = [];
    if (!empty($connexion)) {
        $chkSocial = mysqli_query($connexion, "SHOW TABLES LIKE 'social_network'");
        if ($chkSocial && mysqli_num_rows($chkSocial) > 0) {
            $resSameAs = mysqli_query($connexion, "SELECT lien FROM social_network WHERE etat = '1' AND lien <> '' ORDER BY ordre ASC LIMIT 10");
            if ($resSameAs) {
                while ($rSameAs = mysqli_fetch_assoc($resSameAs)) { $orgSameAs[] = trim((string) $rSameAs['lien']); }
            }
        }
    }
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "<?php echo isset($nom_site) ? htmlspecialchars($nom_site, ENT_QUOTES) : 'Technoplus'; ?>",
      "url": "<?php echo $chemin_absolu; ?>",
      "logo": "<?php echo $chemin_absolu; ?>media/site/<?php echo isset($logo) ? $logo : ''; ?>",
      <?php if (!empty($orgSameAs)): ?>"sameAs": <?php echo json_encode($orgSameAs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,<?php endif; ?>
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?php echo isset($tel) ? $tel : ''; ?>",
        "contactType": "customer service"
      }
    }
    </script>
    <?php endif; ?>

    <?php if ((($schema_org_enabled ?? '1') === '1' || ($schema_org_enabled ?? 1) === 1) && (($schema_website ?? '1') === '1' || ($schema_website ?? 1) === 1)): ?>
    <!-- JSON-LD Structured Data: WebSite -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "<?php echo isset($nom_site) ? htmlspecialchars($nom_site, ENT_QUOTES) : 'Technoplus'; ?>",
      "url": "<?php echo $chemin_absolu; ?>"
      <?php if(isset($url_recherche)): ?>
      ,"potentialAction": {
        "@type": "SearchAction",
        "target": "<?php echo $chemin_absolu; ?>recherche.php?search={search_term_string}",
        "query-input": "required name=search_term_string"
      }
      <?php endif; ?>
    }
    </script>
    
    <?php endif; ?>

    <?php if(isset($typeOg) && $typeOg == 'Product' && isset($price) && $price != "0.000" && ((($schema_org_enabled ?? '1') === '1' || ($schema_org_enabled ?? 1) === 1) && (($schema_product ?? '1') === '1' || ($schema_product ?? 1) === 1))): ?>
    <!-- JSON-LD Structured Data: Product -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Product",
      "name": "<?php echo isset($titre) ? htmlspecialchars($titre, ENT_QUOTES) : (isset($title_page) ? htmlspecialchars($title_page, ENT_QUOTES) : ''); ?>",
      "image": "<?php echo $og_img; ?>",
      "description": "<?php echo isset($description_page) ? htmlspecialchars($description_page, ENT_QUOTES) : ''; ?>",
      "sku": "<?php echo isset($id) ? $id : ''; ?>",
      "offers": {
        "@type": "Offer",
        "url": "<?php echo $og_url; ?>",
        "priceCurrency": "TND",
        "price": "<?php echo $price; ?>",
        "availability": "http://schema.org/<?php echo (isset($availability) && $availability == 'in stock') ? 'InStock' : 'OutOfStock'; ?>",
        "seller": {
          "@type": "Organization",
          "name": "<?php echo isset($nom_site) ? htmlspecialchars($nom_site, ENT_QUOTES) : 'Technoplus'; ?>"
        }
      }
    }
    </script>
    <?php endif; ?>

    <?php
    // JSON-LD BreadcrumbList (page produit ou catégorie)
    if ((($schema_org_enabled ?? '1') === '1' || ($schema_org_enabled ?? 1) === 1) && (($schema_breadcrumb ?? '1') === '1' || ($schema_breadcrumb ?? 1) === 1) && !empty($connexion)):
        $crumbItems = [['name' => 'Accueil', 'item' => $chemin_absolu]];
        $crumbRes = null;
        if (isset($typeOg) && $typeOg == 'Product' && isset($data['categorie'])):
            $idCatCrumb = intval($data['categorie']);
            $idParentCrumb = intval($data['idparent_categ'] ?? 0);
            if ($idParentCrumb > 0) {
                $crumbRes = mysqli_query($connexion, "SELECT titre, link FROM categories_blog WHERE id = $idParentCrumb LIMIT 1");
                if ($crumbRes && ($rCrumb = mysqli_fetch_assoc($crumbRes))) {
                    $crumbItems[] = ['name' => trim((string) $rCrumb['titre']), 'item' => $chemin_absolu . 'boutique/' . trim((string) $rCrumb['link']) . '/'];
                }
            }
            if ($idCatCrumb > 0) {
                $crumbRes = mysqli_query($connexion, "SELECT titre, link FROM categories_blog WHERE id = $idCatCrumb LIMIT 1");
                if ($crumbRes && ($rCrumb = mysqli_fetch_assoc($crumbRes))) {
                    $crumbItems[] = ['name' => trim((string) $rCrumb['titre']), 'item' => $chemin_absolu . 'boutique/' . trim((string) $rCrumb['link']) . '/'];
                }
            }
            $crumbItems[] = ['name' => isset($titre) ? trim((string) $titre) : (isset($title_page) ? trim((string) $title_page) : ''), 'item' => $og_url];
        elseif (isset($_GET['link']) && trim((string) $_GET['link']) !== ''):
            $linkCrumb = mysqli_real_escape_string($connexion, trim((string) $_GET['link']));
            $crumbRes = mysqli_query($connexion, "SELECT titre, link, idparent FROM categories_blog WHERE link = '$linkCrumb' LIMIT 1");
            if ($crumbRes && ($rCrumb = mysqli_fetch_assoc($crumbRes))) {
                if (intval($rCrumb['idparent']) > 0) {
                    $idParentCrumb2 = intval($rCrumb['idparent']);
                    $crumbResP = mysqli_query($connexion, "SELECT titre, link FROM categories_blog WHERE id = $idParentCrumb2 LIMIT 1");
                    if ($crumbResP && ($rCrumbP = mysqli_fetch_assoc($crumbResP))) {
                        $crumbItems[] = ['name' => trim((string) $rCrumbP['titre']), 'item' => $chemin_absolu . 'boutique/' . trim((string) $rCrumbP['link']) . '/'];
                    }
                }
                $crumbItems[] = ['name' => trim((string) $rCrumb['titre']), 'item' => $og_url];
            }
        endif;
        if (count($crumbItems) >= 2):
            $breadcrumbLd = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => []];
            foreach ($crumbItems as $idxCrumb => $itemCrumb) {
                if ($itemCrumb['name'] === '') { continue; }
                $breadcrumbLd['itemListElement'][] = ['@type' => 'ListItem', 'position' => $idxCrumb + 1, 'name' => $itemCrumb['name'], 'item' => $itemCrumb['item']];
            }
            if (count($breadcrumbLd['itemListElement']) >= 2):
    ?>
    <script type="application/ld+json"><?php echo json_encode($breadcrumbLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
    <?php
            endif;
        endif;
    endif;
    ?>

