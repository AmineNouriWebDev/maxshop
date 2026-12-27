<?php
/**
 * Admin Sidebar — left.php
 * Organisation hiérarchique par fréquence d'utilisation et importance métier
 * Palette : dark violet sidebar (#1E1646)
 */

$current_route = $_GET['r'] ?? '';

function navActive($route, $current) {
    return $route === $current ? ' active' : '';
}

function navGroupOpen($routes, $current) {
    return in_array($current, $routes, true) ? ' open' : '';
}

function navGroupActive($routes, $current) {
    return in_array($current, $routes, true) ? ' active' : '';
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
        <?php if (!empty($favicon)): ?>
        <img src="../media/site/<?php echo htmlspecialchars($favicon); ?>" alt="Logo" style="width:32px;height:32px;object-fit:contain;flex-shrink:0;border-radius:6px;">
        <?php else: ?>
        <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#5A31F4,#0EA5E9);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;color:white">
                <path d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                <path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
            </svg>
        </div>
        <?php endif; ?>
        <span class="admin-sidebar-logo-text"><?php echo htmlspecialchars($nom_site ?? 'Admin'); ?></span>
    </a>

    <!-- Navigation hiérarchique -->
    <nav class="admin-sidebar-nav" id="adminSidebarNav">

        <!-- ═══════════════════════════════════════════════
             1. PILOTAGE QUOTIDIEN (Ventes, Leads, Clients)
             ═══════════════════════════════════════════════ -->
        <div class="admin-nav-section">Quotidien — Ventes</div>

        <a href="index.php" class="admin-nav-item<?php echo ($current_route === '' || $current_route === 'home') ? ' active' : ''; ?>">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                <path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
            </svg>
            <span class="admin-nav-item-text">Tableau de bord</span>
        </a>

        <?php $cmdsRoutes = ['commandes','dcommande','etat_commandes','netatcommande','metatcommande','export_ventes']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($cmdsRoutes, $current_route); ?>"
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
        <div class="admin-nav-submenu<?php echo navGroupOpen($cmdsRoutes, $current_route); ?>" id="submenu-cmds">
            <a href="index.php?r=commandes" class="admin-subnav-item<?php echo navActive('commandes', $current_route); navActive('dcommande', $current_route); ?>">Liste des commandes</a>
            <a href="index.php?r=export_ventes" class="admin-subnav-item<?php echo navActive('export_ventes', $current_route); ?>">Export mensuel .xlsx</a>
            <?php if (admin_can('ventes.etats')): ?>
            <a href="index.php?r=etat_commandes" class="admin-subnav-item<?php echo navActive('etat_commandes', $current_route); navActive('netatcommande', $current_route); navActive('metatcommande', $current_route); ?>">États des commandes</a>
            <?php endif; ?>
        </div>

        <?php $demandesRoutes = ['messages','diagnostic_demandes','demandes_produits']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($demandesRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-demandes', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M4.848 2.771A49.144 49.144 0 0 1 12 2.25c2.43 0 4.817.178 7.152.52 1.978.292 3.348 2.024 3.348 3.97v6.02c0 1.946-1.37 3.678-3.348 3.97a48.901 48.901 0 0 1-3.476.383.39.39 0 0 0-.297.17l-2.755 4.133a.75.75 0 0 1-1.248 0l-2.755-4.133a.39.39 0 0 0-.297-.17 48.9 48.9 0 0 1-3.476-.384c-1.978-.29-3.348-2.024-3.348-3.97V6.741c0-1.946 1.37-3.68 3.348-3.97Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Demandes &amp; Messages</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($demandesRoutes, $current_route); ?>" id="submenu-demandes">
            <a href="index.php?r=messages" class="admin-subnav-item<?php echo navActive('messages', $current_route); ?>">Messages contact <span class="admin-nav-badge" id="badge-messages" style="display:none;">0</span></a>
            <a href="index.php?r=diagnostic_demandes" class="admin-subnav-item<?php echo navActive('diagnostic_demandes', $current_route); ?>">Demandes Diagnostics</a>
            <a href="index.php?r=demandes_produits" class="admin-subnav-item<?php echo navActive('demandes_produits', $current_route); ?>">Propositions Produits <span class="admin-nav-badge" id="badge-demandes" style="display:none;">0</span></a>
        </div>

        <?php $clientsRoutes = ['clients','nclient','mclient']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($clientsRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-clients', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.06-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-6.957-4.611 8.586 8.586 0 0 1 1.71 5.157v.003Z"/>
            </svg>
            <span class="admin-nav-item-text">Clients</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($clientsRoutes, $current_route); ?>" id="submenu-clients">
            <a href="index.php?r=clients" class="admin-subnav-item<?php echo navActive('clients', $current_route); navActive('mclient', $current_route); ?>">Liste des clients</a>
            <a href="index.php?r=nclient" class="admin-subnav-item<?php echo navActive('nclient', $current_route); ?>">Ajouter un client</a>
        </div>


        <!-- ═══════════════════════════════════════════════
             2. CATALOGUE & STOCKS (Gestion fréquente)
             ═══════════════════════════════════════════════ -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Catalogue &amp; Stocks</div>

        <?php $prodRoutes = ['produits','nproduits','mproduits','addproduit','addproduits','editproduits','addproduitssimilaire','stock_manager','stock_historique','fichesTechniques']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($prodRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-produits', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087ZM12 10.5a.75.75 0 0 1 .75.75v4.94l1.72-1.72a.75.75 0 1 1 1.06 1.06l-3 3a.75.75 0 0 1-1.06 0l-3-3a.75.75 0 1 1 1.06-1.06l1.72 1.72v-4.94a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
            </svg>
            <span class="admin-nav-item-text">Produits &amp; Stocks</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($prodRoutes, $current_route); ?>" id="submenu-produits">
            <a href="index.php?r=produits" class="admin-subnav-item<?php echo navActive('produits', $current_route); navActive('mproduits', $current_route); ?>">Liste des produits</a>
            <a href="index.php?r=nproduits" class="admin-subnav-item<?php echo navActive('nproduits', $current_route); ?>">+ Ajouter un produit</a>
            <a href="index.php?r=stock_manager" class="admin-subnav-item<?php echo navActive('stock_manager', $current_route); ?>">Gestion des stocks</a>
            <a href="index.php?r=stock_historique" class="admin-subnav-item<?php echo navActive('stock_historique', $current_route); ?>">Historique de stock</a>
            <?php if (admin_can('structure.fiches')): ?>
            <a href="index.php?r=fichesTechniques" class="admin-subnav-item<?php echo navActive('fichesTechniques', $current_route); ?>">Fiches techniques</a>
            <?php endif; ?>
        </div>

        <?php $taxoRoutes = ['categories_blog','ncategorie_blog','mcategorie_blog','marques','nmarque','mMarque','categoriesMarques','caracteristiques','ncaracteristiques','mcaracteristiques','valeurcaracteristiques','couleurs','ncouleur','mcouleur']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($taxoRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-categ', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M5.25 2.25a3 3 0 0 0-3 3v4.318a3 3 0 0 0 .879 2.121l9.58 9.581c.92.92 2.39 1.186 3.548.608a18.166 18.166 0 0 0 5.198-3.86 3.398 3.398 0 0 0-.608-5.198L11.27 3.24a3 3 0 0 0-2.12-.879H5.25ZM6.375 7.5a1.125 1.125 0 1 0 0-2.25 1.125 1.125 0 0 0 0 2.25Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Catégories &amp; Attributs</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($taxoRoutes, $current_route); ?>" id="submenu-categ">
            <a href="index.php?r=categories_blog" class="admin-subnav-item<?php echo navActive('categories_blog', $current_route); navActive('ncategorie_blog', $current_route); navActive('mcategorie_blog', $current_route); ?>">Catégories</a>
            <a href="index.php?r=marques" class="admin-subnav-item<?php echo navActive('marques', $current_route); navActive('nmarque', $current_route); navActive('mMarque', $current_route); ?>">Marques</a>
            <?php if (admin_can('structure.caracteristiques')): ?>
            <a href="index.php?r=caracteristiques" class="admin-subnav-item<?php echo navActive('caracteristiques', $current_route); navActive('ncaracteristiques', $current_route); navActive('mcaracteristiques', $current_route); ?>">Caractéristiques</a>
            <?php endif; ?>
            <a href="index.php?r=couleurs" class="admin-subnav-item<?php echo navActive('couleurs', $current_route); navActive('ncouleur', $current_route); navActive('mcouleur', $current_route); ?>">Couleurs</a>
        </div>


        <!-- ═══════════════════════════════════════════════
             3. CROISSANCE & OUTILS DE VENTE
             ═══════════════════════════════════════════════ -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Marketing &amp; Outils</div>

        <?php $promoRoutes = ['promotions_articles','codes_promo','ajouter_code_promo','modifier_code_promo','popups','npopup','mpopup','stats_promos']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($promoRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-promos', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z" clip-rule="evenodd" />
            </svg>
            <span class="admin-nav-item-text">Promotions &amp; Marketing</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($promoRoutes, $current_route); ?>" id="submenu-promos">
            <a href="index.php?r=promotions_articles" class="admin-subnav-item<?php echo navActive('promotions_articles', $current_route); ?>">Promotions Articles</a>
            <a href="index.php?r=codes_promo" class="admin-subnav-item<?php echo navActive('codes_promo', $current_route); navActive('ajouter_code_promo', $current_route); navActive('modifier_code_promo', $current_route); ?>">Codes Promo</a>
            <a href="index.php?r=popups" class="admin-subnav-item<?php echo navActive('popups', $current_route); navActive('npopup', $current_route); navActive('mpopup', $current_route); ?>">PopUps Marketing</a>
            <a href="index.php?r=stats_promos" class="admin-subnav-item<?php echo navActive('stats_promos', $current_route); ?>">Statistiques Promos</a>
        </div>

        <?php $outilsRoutes = ['configurateur','nconfigurateur','mconfigurateur','diagnostic_etapes','ndiagnostic_etape','mdiagnostic_etape','applications','mapplications','napplications']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($outilsRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-outils', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M12 6.75a5.25 5.25 0 0 1 6.775-5.025.75.75 0 0 1 .313 1.248l-3.32 3.319c.063.475.276.934.641 1.299.365.365.824.578 1.3.64l3.318-3.319a.75.75 0 0 1 1.248.313 5.25 5.25 0 0 1-5.472 6.756c-1.018-.086-1.87.1-2.309.634L7.344 21.3A3.298 3.298 0 1 1 2.7 16.657l8.684-7.151c.533-.44.72-1.291.634-2.309A5.342 5.342 0 0 1 12 6.75ZM4.117 19.125a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75h-.008a.75.75 0 0 1-.75-.75v-.008Z" clip-rule="evenodd" />
            </svg>
            <span class="admin-nav-item-text">Configurateurs &amp; Conseillers</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($outilsRoutes, $current_route); ?>" id="submenu-outils">
            <?php if (admin_can('catalogue.configurateur')): ?>
            <a href="index.php?r=configurateur" class="admin-subnav-item<?php echo navActive('configurateur', $current_route); navActive('nconfigurateur', $current_route); navActive('mconfigurateur', $current_route); ?>">Kits Configurateur (PC / Cam)</a>
            <?php endif; ?>
            <a href="index.php?r=diagnostic_etapes" class="admin-subnav-item<?php echo navActive('diagnostic_etapes', $current_route); navActive('ndiagnostic_etape', $current_route); navActive('mdiagnostic_etape', $current_route); ?>">Questionnaires &amp; Reco</a>
            <?php if (admin_can('structure.applications')): ?>
            <a href="index.php?r=applications" class="admin-subnav-item<?php echo navActive('applications', $current_route); navActive('napplications', $current_route); navActive('mapplications', $current_route); ?>">Applications</a>
            <?php endif; ?>
        </div>


        <!-- ═══════════════════════════════════════════════
             4. VITRINE & CONTENU (Mise en page)
             ═══════════════════════════════════════════════ -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Vitrine &amp; Contenu</div>

        <?php $vitrineRoutes = ['bloc_accueil','mbloc_accueil','nbloc_accueil','sliders','nslider','mslider','theme']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($vitrineRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-vitrine', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M20.599 1.5c-.376 0-.743.111-1.055.32l-5.08 3.385a18.747 18.747 0 0 0-3.471 2.987 10.04 10.04 0 0 1 4.815 4.815 18.748 18.748 0 0 0 2.987-3.472l3.386-5.079A1.902 1.902 0 0 0 20.599 1.5Zm-8.3 14.025a18.76 18.76 0 0 0 1.896-1.207 8.026 8.026 0 0 0-4.513-4.513A18.75 18.75 0 0 0 8.475 11.7l-.278.5a5.26 5.26 0 0 1 3.601 3.602l.502-.278ZM6.75 13.5A3.75 3.75 0 0 0 3 17.25a1.5 1.5 0 0 1-1.601 1.497.75.75 0 0 0-.7 1.123 5.25 5.25 0 0 0 9.8-2.62 3.75 3.75 0 0 0-3.75-3.75Z" clip-rule="evenodd" />
            </svg>
            <span class="admin-nav-item-text">Accueil &amp; Design</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($vitrineRoutes, $current_route); ?>" id="submenu-vitrine">
            <a href="index.php?r=bloc_accueil" class="admin-subnav-item<?php echo navActive('bloc_accueil', $current_route); navActive('nbloc_accueil', $current_route); navActive('mbloc_accueil', $current_route); ?>">Blocs page d'accueil</a>
            <a href="index.php?r=sliders" class="admin-subnav-item<?php echo navActive('sliders', $current_route); navActive('nslider', $current_route); navActive('mslider', $current_route); ?>">Sliders / Bannières</a>
            <?php if (admin_can('systeme.theme')): ?>
            <a href="index.php?r=theme" class="admin-subnav-item<?php echo navActive('theme', $current_route); ?>">Thème &amp; Couleurs</a>
            <?php endif; ?>
        </div>

        <?php $contenuRoutes = ['pages','npage','mpage','sectionpage','temoignages','ntemoignage','mtemoignage','points_forts','npointfort','mpointfort']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($contenuRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-pages', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z"/>
                <path d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z"/>
            </svg>
            <span class="admin-nav-item-text">Pages &amp; Avis</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($contenuRoutes, $current_route); ?>" id="submenu-pages">
            <a href="index.php?r=pages" class="admin-subnav-item<?php echo navActive('pages', $current_route); navActive('npage', $current_route); navActive('mpage', $current_route); ?>">Pages éditoriales</a>
            <a href="index.php?r=temoignages" class="admin-subnav-item<?php echo navActive('temoignages', $current_route); navActive('ntemoignage', $current_route); navActive('mtemoignage', $current_route); ?>">Témoignages &amp; Avis</a>
            <?php if (admin_can('structure.points_forts')): ?>
            <a href="index.php?r=points_forts" class="admin-subnav-item<?php echo navActive('points_forts', $current_route); navActive('npointfort', $current_route); navActive('mpointfort', $current_route); ?>">Points forts produits</a>
            <?php endif; ?>
        </div>


        <!-- ═══════════════════════════════════════════════
             5. CONFIGURATION & SEO (Réglages rares)
             ═══════════════════════════════════════════════ -->
        <div class="admin-nav-section" style="margin-top:0.5rem;">Configuration &amp; SEO</div>

        <?php $paiementRoutes = ['moyens_paiement','nmoyenpaiement','mmoyenpaiement','fraislivraison','facilitePaiement']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($paiementRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-paiement', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z"/>
                <path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Paiement &amp; Livraison</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($paiementRoutes, $current_route); ?>" id="submenu-paiement">
            <?php if (admin_can('ventes.paiement')): ?>
            <a href="index.php?r=moyens_paiement" class="admin-subnav-item<?php echo navActive('moyens_paiement', $current_route); ?>">Moyens de paiement</a>
            <a href="index.php?r=facilitePaiement" class="admin-subnav-item<?php echo navActive('facilitePaiement', $current_route); ?>">Facilité paiement</a>
            <?php endif; ?>
            <a href="index.php?r=fraislivraison" class="admin-subnav-item<?php echo navActive('fraislivraison', $current_route); ?>">Frais de livraison</a>
        </div>

        <?php if (admin_can_any(['systeme.seo','systeme.observabilite'])): ?>
        <?php $seoRoutes = ['optimisationSeo','seoHub','recherches','pagesIntrouvables']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($seoRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-seo', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">SEO &amp; Visibilité</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($seoRoutes, $current_route); ?>" id="submenu-seo">
            <?php if (admin_can('systeme.seo')): ?>
            <a href="index.php?r=optimisationSeo" class="admin-subnav-item<?php echo navActive('optimisationSeo', $current_route); ?>">Optimisation SEO</a>
            <a href="index.php?r=seoHub" class="admin-subnav-item<?php echo navActive('seoHub', $current_route); ?>">Suivi, Schema &amp; PWA</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.observabilite')): ?>
            <a href="index.php?r=recherches" class="admin-subnav-item<?php echo navActive('recherches', $current_route); ?>">Recherches internes</a>
            <a href="index.php?r=pagesIntrouvables" class="admin-subnav-item<?php echo navActive('pagesIntrouvables', $current_route); ?>">Pages 404</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (admin_can_any(['systeme.setting','systeme.modules','systeme.admins','systeme.social','systeme.emails','structure.types_blocs','structure.icones'])): ?>
        <?php $settingsRoutes = ['modules','setting','admins','nadmin','madmin','social_network','nsocial_network','msocial_network','templatesemail','mtemplatesemail','listeSection','mlisteSection','nlisteSection','icones','micones','nicones']; ?>
        <button type="button" class="admin-nav-item<?php echo navGroupActive($settingsRoutes, $current_route); ?>"
                onclick="toggleSubmenu('submenu-settings', this)">
            <svg class="admin-nav-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 0 0-.986.57c-.166.115-.334.126-.45.083L6.3 5.508a1.875 1.875 0 0 0-2.282.819l-.922 1.597a1.875 1.875 0 0 0 .432 2.385l.84.692c.095.078.17.229.154.43a7.598 7.598 0 0 0 0 1.139c.015.2-.059.352-.153.43l-.841.692a1.875 1.875 0 0 0-.432 2.385l.922 1.597a1.875 1.875 0 0 0 2.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 0 0 2.28-.819l.923-1.597a1.875 1.875 0 0 0-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 0 0 0-1.139c-.016-.2.059-.352.153-.43l.84-.692c.708-.582.891-1.59.433-2.385l-.922-1.597a1.875 1.875 0 0 0-2.282-.818l-1.02.382c-.114.043-.282.031-.449-.083a7.49 7.49 0 0 0-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 0 0-1.85-1.567h-1.843ZM12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z" clip-rule="evenodd"/>
            </svg>
            <span class="admin-nav-item-text">Paramètres &amp; Modules</span>
            <svg class="admin-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="admin-nav-submenu<?php echo navGroupOpen($settingsRoutes, $current_route); ?>" id="submenu-settings">
            <?php if (admin_can('systeme.modules')): ?>
            <a href="index.php?r=modules" class="admin-subnav-item<?php echo navActive('modules', $current_route); ?>">Modules du site</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.setting')): ?>
            <a href="index.php?r=setting" class="admin-subnav-item<?php echo navActive('setting', $current_route); ?>">Configuration générale</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.social')): ?>
            <a href="index.php?r=social_network" class="admin-subnav-item<?php echo navActive('social_network', $current_route); ?>">Réseaux sociaux</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.emails')): ?>
            <a href="index.php?r=templatesemail" class="admin-subnav-item<?php echo navActive('templatesemail', $current_route); ?>">Modèles email</a>
            <?php endif; ?>
            <?php if (admin_can('systeme.admins')): ?>
            <a href="index.php?r=admins" class="admin-subnav-item<?php echo navActive('admins', $current_route); navActive('nadmin', $current_route); navActive('madmin', $current_route); ?>">Administrateurs</a>
            <?php endif; ?>
            <?php if (admin_can('structure.types_blocs')): ?>
            <a href="index.php?r=listeSection" class="admin-subnav-item<?php echo navActive('listeSection', $current_route); ?>">Types de blocs</a>
            <?php endif; ?>
            <?php if (admin_can('structure.icones')): ?>
            <a href="index.php?r=icones" class="admin-subnav-item<?php echo navActive('icones', $current_route); ?>">Bibliothèque d'icônes</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </nav>

    <!-- Footer sidebar — Profil admin + déconnexion -->
    <div class="admin-sidebar-footer">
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
        <div class="admin-sidebar-logo-text" style="flex:1;min-width:0;">
            <div style="font-size:0.8125rem;font-weight:600;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                <?php echo htmlspecialchars(trim($prenom . ' ' . $nom)); ?>
            </div>
            <div style="font-size:0.7rem;color:#A89FC5;margin-top:1px;">Administrateur</div>
        </div>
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
