<?php
/**
 * Admin Sidebar — left.php
 * Refonte Tailwind CSS + Heroicons SVG inline
 * Palette : dark violet sidebar (#1E1646)
 */

// Récupérer l'état actif du menu
$current_route = $_GET['r'] ?? '';

// Helper : classe active pour les items
function navActive($route, $current) {
    return $route === $current ? ' active' : '';
}

// Helper : classe active pour groupes (sous-menus)
function navGroupOpen($routes, $current) {
    return in_array($current, $routes) ? ' open' : '';
}
function navGroupActive($routes, $current) {
    return in_array($current, $routes) ? ' active' : '';
}
?>
<!-- Overlay mobile -->
<div class="admin-sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- ========================================
     SIDEBAR
     ======================================== -->
<aside class="admin-sidebar" id="adminSidebar" aria-label="Navigation administration">

    <!-- Logo + Nom du site -->
    <a href="index.php" class="admin-sidebar-logo">
        <!-- Icône / Logo -->
        <?php if(!empty($favicon)): ?>
        <img src="../media/site/<?php echo htmlspecialchars($favicon); ?>" alt="Logo" style="width:32px;height:32px;object-fit:contain;flex-shrink:0;border-radius:6px;">
        <?php else: ?>
        <!-- Icône générique si pas de favicon -->
        <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#5A31F4,#0EA5E9);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;color:white">
                <path d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                <path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
            </svg>
        </div>
        <?php endif; ?>
        <span class="admin-sidebar-logo-text"><?php echo htmlspecialchars($nom_site ?? 'Admin'); ?></span>
    </a>

    <!-- Navigation -->
    <nav class="admin-sidebar-nav" id="adminSidebarNav">

        <!-- ─── TABLEAU DE BORD ─── -->
        <div class="admin-nav-section">Principal</div>

        <a href="index.php" class="admin-nav-item<?php echo navActive('', $current_route); navActive('home', $current_route); ?>
            <?php echo ($current_route === '' || $current_route === 'home') ? ' active' : ''; ?>">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                <path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
            </svg>
            <span class="admin-nav-item-text">Tableau de bord</span>
        </a>

        <!-- ─── CATALOGUE ─── -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Catalogue</div>

        <!-- Gestion produits -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['produits','nproduits','mproduits','addproduit','addproduits','editproduits','addproduitssimilaire','demandes_produits','configurateur','nconfigurateur','mconfigurateur','stock_manager'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-produits', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087ZM12 10.5a.75.75 0 0 1 .75.75v4.94l1.72-1.72a.75.75 0 1 1 1.06 1.06l-3 3a.75.75 0 0 1-1.06 0l-3-3a.75.75 0 1 1 1.06-1.06l1.72 1.72v-4.94a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
            </svg>
            <span class="admin-nav-item-text">Produits</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['produits','nproduits','mproduits','addproduit','addproduits','editproduits','addproduitssimilaire','demandes_produits','configurateur','nconfigurateur','mconfigurateur','stock_manager','stock_historique'], $current_route); ?>" id="submenu-produits">
            <a href="index.php?r=produits" class="admin-subnav-item<?php echo navActive('produits', $current_route); ?>">Liste des produits</a>
            <a href="index.php?r=nproduits" class="admin-subnav-item<?php echo navActive('nproduits', $current_route); ?>">Ajouter un produit</a>
            <a href="index.php?r=stock_manager" class="admin-subnav-item<?php echo navActive('stock_manager', $current_route); ?>">📦 Gestion des Stocks</a>
            <a href="index.php?r=stock_historique" class="admin-subnav-item<?php echo navActive('stock_historique', $current_route); ?>">📜 Historique de stock</a>
            <a href="index.php?r=demandes_produits" class="admin-subnav-item<?php echo navActive('demandes_produits', $current_route); ?>">Propositions Produits <span class="admin-nav-badge" id="badge-demandes" style="display:none;">0</span></a>
            <?php if (admin_can('catalogue.configurateur')): ?>
            <a href="index.php?r=configurateur" class="admin-subnav-item<?php echo navActive('configurateur', $current_route); ?>">🛠️ Kits Configurateur</a>
            <?php endif; ?>
        </div>


        <!-- Catégories / Marques -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['categories_blog','ncategorie_blog','mcategorie_blog','marques','nmarque','mMarque','categoriesMarques','caracteristiques','ncaracteristiques','mcaracteristiques','couleurs','ncouleur','mcouleur'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-categ', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M5.25 2.25a3 3 0 0 0-3 3v4.318a3 3 0 0 0 .879 2.121l9.58 9.581c.92.92 2.39 1.186 3.548.608a18.166 18.166 0 0 0 5.198-3.86 3.398 3.398 0 0 0-.608-5.198L11.27 3.24a3 3 0 0 0-2.12-.879H5.25ZM6.375 7.5a1.125 1.125 0 1 0 0-2.25 1.125 1.125 0 0 0 0 2.25Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Catégories & Marques</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['categories_blog','ncategorie_blog','mcategorie_blog','marques','nmarque','mMarque','categoriesMarques','caracteristiques','ncaracteristiques','mcaracteristiques','couleurs','ncouleur','mcouleur'], $current_route); ?>" id="submenu-categ">
            <a href="index.php?r=categories_blog" class="admin-subnav-item<?php echo navActive('categories_blog', $current_route); ?>">Catégories</a>
            <a href="index.php?r=ncategorie_blog" class="admin-subnav-item<?php echo navActive('ncategorie_blog', $current_route); ?>">Nouvelle catégorie</a>
            <a href="index.php?r=marques" class="admin-subnav-item<?php echo navActive('marques', $current_route); ?>">Marques</a>
            <a href="index.php?r=nmarque" class="admin-subnav-item<?php echo navActive('nmarque', $current_route); ?>">Nouvelle marque</a>
            <?php if (admin_can('structure.caracteristiques')): ?>
            <a href="index.php?r=caracteristiques" class="admin-subnav-item<?php echo navActive('caracteristiques', $current_route); ?>">Caractéristiques</a>
            <?php endif; ?>
            <a href="index.php?r=couleurs" class="admin-subnav-item<?php echo navActive('couleurs', $current_route); ?>">🎨 Couleurs</a>
            <a href="index.php?r=ncouleur" class="admin-subnav-item<?php echo navActive('ncouleur', $current_route); ?>">+ Nouvelle couleur</a>
        </div>

        <!-- ─── VENTES ─── -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Ventes</div>

        <!-- Commandes -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['commandes','dcommande','etat_commandes','netatcommande','metatcommande','diagnostic_demandes','diagnostic_etapes','ndiagnostic_etape','mdiagnostic_etape'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-cmds', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M2.25 2.25a.75.75 0 0 0 0 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 0 0-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 0 0 0-1.5H5.378A2.25 2.25 0 0 1 7.5 15h11.218a.75.75 0 0 0 .674-.421 60.358 60.358 0 0 0 2.96-7.228.75.75 0 0 0-.525-.965A60.864 60.864 0 0 0 5.68 4.509l-.232-.867A1.875 1.875 0 0 0 3.636 2.25H2.25ZM3.75 20.25a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0ZM16.5 20.25a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z"/>
            </svg>
            <span class="admin-nav-item-text">Commandes</span>
            <span class="admin-nav-badge" id="badge-commandes" style="display:none;">0</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['commandes','dcommande','etat_commandes','netatcommande','metatcommande','diagnostic_demandes','diagnostic_etapes','ndiagnostic_etape','mdiagnostic_etape'], $current_route); ?>" id="submenu-cmds">
            <a href="index.php?r=commandes" class="admin-subnav-item<?php echo navActive('commandes', $current_route); ?>">Liste des commandes</a>
            <?php if (admin_can('ventes.etats')): ?>
            <a href="index.php?r=etat_commandes" class="admin-subnav-item<?php echo navActive('etat_commandes', $current_route); ?>">États des commandes</a>
            <?php endif; ?>
            <a href="index.php?r=export_ventes" class="admin-subnav-item<?php echo navActive('export_ventes', $current_route); ?>" style="display:flex;align-items:center;gap:0.375rem;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:12px;height:12px;opacity:0.7;flex-shrink:0;">
                    <path fill-rule="evenodd" d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 0-1.5 0v2.25H4.5V16.5a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd"/>
                </svg>
                Export mensuel .xlsx
            </a>
            <a href="index.php?r=diagnostic_demandes" class="admin-subnav-item<?php echo navActive('diagnostic_demandes', $current_route); ?>">📋 Demandes Diagnostics</a>
            <a href="index.php?r=diagnostic_etapes" class="admin-subnav-item<?php echo navActive('diagnostic_etapes', $current_route); ?>">🛠️ Config. Diagnostics</a>
        </div>

        <!-- Paiement & Livraison -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['moyens_paiement','fraislivraison','facilitePaiement'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-paiement', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z"/>
                <path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Paiement & Livraison</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['moyens_paiement','fraislivraison','facilitePaiement'], $current_route); ?>" id="submenu-paiement">
            <?php if (admin_can('ventes.paiement')): ?>
            <a href="index.php?r=moyens_paiement" class="admin-subnav-item<?php echo navActive('moyens_paiement', $current_route); ?>">Moyens de paiement</a>
            <?php endif; ?>
            <a href="index.php?r=fraislivraison" class="admin-subnav-item<?php echo navActive('fraislivraison', $current_route); ?>">Frais de livraison</a>
            <?php if (admin_can('ventes.paiement')): ?>
            <a href="index.php?r=facilitePaiement" class="admin-subnav-item<?php echo navActive('facilitePaiement', $current_route); ?>">Facilité paiement</a>
            <?php endif; ?>
        </div>

        <!-- Gestion des promotions -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['promotions_articles','codes_promo','ajouter_code_promo','modifier_code_promo','popups','npopup','mpopup','stats_promos'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-promos', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M5.25 2.25a3 3 0 0 0-3 3v4.318a3 3 0 0 0 .879 2.121l9.58 9.581c.92.92 2.39 1.186 3.548.608a18.166 18.166 0 0 0 5.198-3.86 3.398 3.398 0 0 0-.608-5.198L11.27 3.24a3 3 0 0 0-2.12-.879H5.25ZM6.375 7.5a1.125 1.125 0 1 0 0-2.25 1.125 1.125 0 0 0 0 2.25Z" clip-rule="evenodd" />
            </svg>
            <span class="admin-nav-item-text">Gestion des promotions</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['promotions_articles','codes_promo','ajouter_code_promo','modifier_code_promo','popups','npopup','mpopup','stats_promos'], $current_route); ?>" id="submenu-promos">
            <a href="index.php?r=promotions_articles" class="admin-subnav-item<?php echo navActive('promotions_articles', $current_route); ?>">🏷️ Promotions Articles</a>
            <a href="index.php?r=codes_promo" class="admin-subnav-item<?php echo navActive('codes_promo', $current_route); navActive('ajouter_code_promo', $current_route); navActive('modifier_code_promo', $current_route); ?>">🎫 Codes Promo</a>
            <a href="index.php?r=popups" class="admin-subnav-item<?php echo navActive('popups', $current_route); navActive('npopup', $current_route); navActive('mpopup', $current_route); ?>">🎇 PopUps Marketing</a>
            <a href="index.php?r=stats_promos" class="admin-subnav-item<?php echo navActive('stats_promos', $current_route); ?>" style="display:flex; align-items:center; gap:6px;">📊 Statistiques Promos</a>
        </div>

        <!-- ─── CLIENTS ─── -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Clients</div>

        <button type="button" class="admin-nav-item<?php echo navGroupActive(['clients','nclient','mclient'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-clients', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.06-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-6.957-4.611 8.586 8.586 0 0 1 1.71 5.157v.003Z"/>
            </svg>
            <span class="admin-nav-item-text">Clients</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['clients','nclient','mclient'], $current_route); ?>" id="submenu-clients">
            <a href="index.php?r=clients" class="admin-subnav-item<?php echo navActive('clients', $current_route); ?>">Liste des clients</a>
            <a href="index.php?r=nclient" class="admin-subnav-item<?php echo navActive('nclient', $current_route); ?>">Ajouter un client</a>
        </div>

        <!-- ─── CONTENU ─── -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Contenu</div>

        <!-- Pages -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['pages','npage','mpage','sectionpage','bloc_accueil','mbloc_accueil','nbloc_accueil','temoignages','ntemoignage','mtemoignage'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-pages', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z"/>
                <path d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z"/>
            </svg>
            <span class="admin-nav-item-text">Pages & Blocs</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['pages','npage','mpage','sectionpage','bloc_accueil','mbloc_accueil','nbloc_accueil','temoignages','ntemoignage','mtemoignage'], $current_route); ?>" id="submenu-pages">
            <a href="index.php?r=pages" class="admin-subnav-item<?php echo navActive('pages', $current_route); ?>">Liste des pages</a>
            <a href="index.php?r=npage" class="admin-subnav-item<?php echo navActive('npage', $current_route); ?>">Nouvelle page</a>
            <a href="index.php?r=bloc_accueil" class="admin-subnav-item<?php echo navActive('bloc_accueil', $current_route); ?>">Blocs accueil</a>
            <a href="index.php?r=temoignages" class="admin-subnav-item<?php echo navActive('temoignages', $current_route); ?>">⭐ Témoignages</a>
        </div>

        <!-- Médias -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['sliders','nslider','mslider'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-medias', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Médias & Sliders</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['sliders','nslider','mslider'], $current_route); ?>" id="submenu-medias">
            <a href="index.php?r=sliders" class="admin-subnav-item<?php echo navActive('sliders', $current_route); ?>">Animations accueil</a>
            <a href="index.php?r=nslider" class="admin-subnav-item<?php echo navActive('nslider', $current_route); ?>">Nouvelle image</a>
        </div>


        <!-- ─── SYSTÈME ─── -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Système</div>

        <!-- Messages -->
        <a href="index.php?r=messages" class="admin-nav-item<?php echo navActive('messages', $current_route); ?>">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M4.848 2.771A49.144 49.144 0 0 1 12 2.25c2.43 0 4.817.178 7.152.52 1.978.292 3.348 2.024 3.348 3.97v6.02c0 1.946-1.37 3.678-3.348 3.97a48.901 48.901 0 0 1-3.476.383.39.39 0 0 0-.297.17l-2.755 4.133a.75.75 0 0 1-1.248 0l-2.755-4.133a.39.39 0 0 0-.297-.17 48.9 48.9 0 0 1-3.476-.384c-1.978-.29-3.348-2.024-3.348-3.97V6.741c0-1.946 1.37-3.68 3.348-3.97Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Messages</span>
            <span class="admin-nav-badge" id="badge-messages" style="display:none;">0</span>
        </a>

        <?php if (admin_can_any(['structure.types_blocs','structure.icones','structure.applications','structure.points_forts','structure.fiches','systeme.observabilite'])): ?>
        <!-- Structure du site -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['listeSection','mlisteSection','nlisteSection','icones','micones','nicones','applications','mapplications','napplications','points_forts','npointfort','mpointfort','fichesTechniques','recherches','pagesIntrouvables'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-structure', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M11.644 1.59a.75.75 0 0 1 .712 0l9.75 5.25a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.712 0l-9.75-5.25a.75.75 0 0 1 0-1.32l9.75-5.25Z"/>
                <path d="m3.265 10.602 7.668 4.129a2.25 2.25 0 0 0 2.134 0l7.668-4.13 1.37.739a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.71 0l-9.75-5.25a.75.75 0 0 1 0-1.32l1.37-.738Z"/>
                <path d="m10.933 19.231-7.668-4.13-1.37.739a.75.75 0 0 0 0 1.32l9.75 5.25c.221.12.489.12.71 0l9.75-5.25a.75.75 0 0 0 0-1.32l-1.37-.738-7.668 4.13a2.25 2.25 0 0 1-2.134-.001Z"/>
            </svg>
            <span class="admin-nav-item-text">Structure du site</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['listeSection','mlisteSection','nlisteSection','icones','micones','nicones','applications','mapplications','napplications','points_forts','npointfort','mpointfort','fichesTechniques','recherches','pagesIntrouvables'], $current_route); ?>" id="submenu-structure">
            <?php if (admin_can('structure.types_blocs')): ?>
            <a href="index.php?r=listeSection" class="admin-subnav-item<?php echo navActive('listeSection', $current_route); ?>">Types de blocs</a>
            <?php endif; ?>
            <?php if (admin_can('structure.icones')): ?>
            <a href="index.php?r=icones" class="admin-subnav-item<?php echo navActive('icones', $current_route); ?>">Icônes</a>
            <?php endif; ?>
            <?php if (admin_can('structure.applications')): ?>
            <a href="index.php?r=applications" class="admin-subnav-item<?php echo navActive('applications', $current_route); ?>">Applications</a>
            <?php endif; ?>
            <?php if (admin_can('structure.points_forts')): ?>
            <a href="index.php?r=points_forts" class="admin-subnav-item<?php echo navActive('points_forts', $current_route); ?>">Points forts</a>
            <?php endif; ?>
            <?php if (admin_can('structure.fiches')): ?>
            <a href="index.php?r=fichesTechniques" class="admin-subnav-item<?php echo navActive('fichesTechniques', $current_route); ?>">Fiches techniques</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.observabilite')): ?>
            <a href="index.php?r=recherches" class="admin-subnav-item<?php echo navActive('recherches', $current_route); ?>">Recherches internes</a>
            <a href="index.php?r=pagesIntrouvables" class="admin-subnav-item<?php echo navActive('pagesIntrouvables', $current_route); ?>">Pages 404</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (admin_can('systeme.seo')): ?>
        <!-- SEO -->
        <a href="index.php?r=optimisationSeo" class="admin-nav-item<?php echo navActive('optimisationSeo', $current_route); ?>">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Optimisation SEO</span>
        </a>
        <a href="index.php?r=seoHub" class="admin-nav-item<?php echo navActive('seoHub', $current_route); ?>">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
            </svg>
            <span class="admin-nav-item-text">Suivi, Schema &amp; PWA</span>
        </a>
        <?php endif; ?>

        <?php if (admin_can('systeme.theme')): ?>
        <!-- Thème Manager -->
        <a href="index.php?r=theme" class="admin-nav-item<?php echo navActive('theme', $current_route); ?>">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M20.599 1.5c-.376 0-.743.111-1.055.32l-5.08 3.385a18.747 18.747 0 0 0-3.471 2.987 10.04 10.04 0 0 1 4.815 4.815 18.748 18.748 0 0 0 2.987-3.472l3.386-5.079A1.902 1.902 0 0 0 20.599 1.5Zm-8.3 14.025a18.76 18.76 0 0 0 1.896-1.207 8.026 8.026 0 0 0-4.513-4.513A18.75 18.75 0 0 0 8.475 11.7l-.278.5a5.26 5.26 0 0 1 3.601 3.602l.502-.278ZM6.75 13.5A3.75 3.75 0 0 0 3 17.25a1.5 1.5 0 0 1-1.601 1.497.75.75 0 0 0-.7 1.123 5.25 5.25 0 0 0 9.8-2.62 3.75 3.75 0 0 0-3.75-3.75Z" clip-rule="evenodd" />
            </svg>
            <span class="admin-nav-item-text">🎨 Thème Manager</span>
        </a>
        <?php endif; ?>

        <?php if (admin_can_any(['systeme.setting','systeme.modules','systeme.admins','systeme.social','systeme.emails'])): ?>
        <!-- Paramètres -->
        <button type="button" class="admin-nav-item<?php echo navGroupActive(['setting','modules','admins','nadmin','social_network','nsocial_network','msocial_network','templatesemail'], $current_route); ?>"
                onclick="toggleSubmenu('submenu-settings', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 0 0-.986.57c-.166.115-.334.126-.45.083L6.3 5.508a1.875 1.875 0 0 0-2.282.819l-.922 1.597a1.875 1.875 0 0 0 .432 2.385l.84.692c.095.078.17.229.154.43a7.598 7.598 0 0 0 0 1.139c.015.2-.059.352-.153.43l-.841.692a1.875 1.875 0 0 0-.432 2.385l.922 1.597a1.875 1.875 0 0 0 2.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 0 0 2.28-.819l.923-1.597a1.875 1.875 0 0 0-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 0 0 0-1.139c-.016-.2.059-.352.153-.43l.84-.692c.708-.582.891-1.59.433-2.385l-.922-1.597a1.875 1.875 0 0 0-2.282-.818l-1.02.382c-.114.043-.282.031-.449-.083a7.49 7.49 0 0 0-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 0 0-1.85-1.567h-1.843ZM12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Paramètres</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen(['setting','modules','admins','nadmin','social_network','nsocial_network','msocial_network','templatesemail'], $current_route); ?>" id="submenu-settings">
            <?php if (admin_can('systeme.setting')): ?>
            <a href="index.php?r=setting" class="admin-subnav-item<?php echo navActive('setting', $current_route); ?>">Config générale</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.modules')): ?>
            <a href="index.php?r=modules" class="admin-subnav-item<?php echo navActive('modules', $current_route); ?>">🧩 Modules du site</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.admins')): ?>
            <a href="index.php?r=admins" class="admin-subnav-item<?php echo navActive('admins', $current_route); ?>">Administrateurs</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.social')): ?>
            <a href="index.php?r=social_network" class="admin-subnav-item<?php echo navActive('social_network', $current_route); ?>">Réseaux sociaux</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.emails')): ?>
            <a href="index.php?r=templatesemail" class="admin-subnav-item<?php echo navActive('templatesemail', $current_route); ?>">Modèles email</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </nav>

    <!-- Footer sidebar — Profil admin + déconnexion -->
    <div class="admin-sidebar-footer">
        <!-- Avatar initiales -->
        <div class="admin-avatar">
            <?php
            $prenom = '';
            $nom = '';
            if (isset($_SESSION['editor_id'])) {
                $prenom = prenomClt($_SESSION['editor_id']);
                $nom = nomClt($_SESSION['editor_id']);
            }
            echo strtoupper(mb_substr($prenom, 0, 1) . mb_substr($nom, 0, 1));
            ?>
        </div>
        <!-- Infos admin -->
        <div class="admin-sidebar-logo-text" style="flex:1;min-width:0;">
            <div style="font-size:0.8125rem;font-weight:600;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                <?php echo htmlspecialchars(trim($prenom . ' ' . $nom)); ?>
            </div>
            <div style="font-size:0.7rem;color:#A89FC5;margin-top:1px;">Administrateur</div>
        </div>
        <!-- Bouton déconnexion -->
        <a href="logout.php" data-tippy-content="Déconnexion"
           style="width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#A89FC5;transition:all 200ms;text-decoration:none;flex-shrink:0;"
           onmouseover="this.style.color='#F43F5E';this.style.background='rgba(244,63,94,0.1)'"
           onmouseout="this.style.color='#A89FC5';this.style.background='transparent'">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:16px;height:16px;">
                <path fill-rule="evenodd" d="M16.5 3.75a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5h-6a1.5 1.5 0 0 1-1.5-1.5V15a.75.75 0 0 0-1.5 0v3.75a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3V5.25a3 3 0 0 0-3-3h-6a3 3 0 0 0-3 3V9A.75.75 0 0 0 9 9V5.25a1.5 1.5 0 0 1 1.5-1.5h6ZM5.78 8.47a.75.75 0 0 0-1.06 0l-3 3a.75.75 0 0 0 0 1.06l3 3a.75.75 0 0 0 1.06-1.06l-1.72-1.72H15a.75.75 0 0 0 0-1.5H4.06l1.72-1.72a.75.75 0 0 0 0-1.06Z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>

</aside>