<?php

session_start();

include("includes/include.php");
include("includes/security.php");

// Génération automatique du sitemap.xml en arrière-plan
if (file_exists("../generate_sitemap.php")) {
    require_once("../generate_sitemap.php");
    generateSitemap(true); // true = exécution silencieuse
}

?> 

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Tell the browser to be responsive to screen width -->

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">

    <meta name="author" content="">

	<meta http-equiv="Content-Language" content="ar">

    <!-- Favicon icon -->

    <title>Tableau de bord</title>

    <?php include("includes/scripts.php"); ?>
    <style>
        
    .sidebar-nav>ul>li.active>a {
        background: #e9ecef!important;
    }
        
    </style>

</head>



<body class="fix-header fix-sidebar card-no-border admin-layout" id="adminBody">

    <!-- ============================================================== -->

    <!-- Preloader - style you can find in spinners.css -->

    <!-- ============================================================== -->

    <!-- Preloader admin -->
    <div class="preloader" id="adminPreloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
        </svg>
    </div>

    <!-- ============================================================== -->

    <!-- Main wrapper - style you can find in pages.scss -->

    <!-- ============================================================== -->

    <div id="main-wrapper">

        <!-- ============================================================== -->

        <!-- Topbar header - style you can find in pages.scss -->

        <!-- ============================================================== -->

        <?php include("includes/header.php");?>

        <!-- ============================================================== -->

        <!-- End Topbar header -->

        <!-- ============================================================== -->

        <!-- ============================================================== -->

        <!-- Left Sidebar - style you can find in sidebar.scss  -->

        <!-- ============================================================== -->

        <?php include("includes/left.php");?>

        <!-- ============================================================== -->

        <!-- End Left Sidebar - style you can find in sidebar.scss  -->

        <!-- ============================================================== -->

        <!-- CONTENU PRINCIPAL -->
        <main class="admin-content" id="adminContent">

            <div class="container-fluid" style="padding:0;">

              <?php



			switch ($_GET['r'] ?? ''){

			 case "pages" : 

			 include("includes/fonctions/fction_pages.php"); 
			 include("includes/pages.php");

			 break;

			 case "npage" : 

			 include("includes/fonctions/fction_pages.php"); 

			 include("includes/ajouter_page.php");

			 break;

			 case "mpage" : 

			 include("includes/fonctions/fction_pages.php"); 

			 include("includes/modifier_page.php");

			 break;

			 case "sectionpage" : 

			 include("includes/fonctions/fction_pages.php"); 

			 include("includes/section_page.php");

			 break;

			 case "promotions_articles" : 
			 include("includes/fonctions/fction_produits.php"); 
			 include("includes/promotions_articles.php");
			 break;

			 case "stats_promos" :
			 include("includes/stats_promos.php");
			 break;


			 case "popups" : 
			 include("includes/fonctions/fction_popups.php"); 
			 include("includes/popups.php");
			 break;

			 case "npopup" : 
			 include("includes/fonctions/fction_popups.php"); 
			 include("includes/ajouter_popup.php");
			 break;

			 case "mpopup" : 
			 include("includes/fonctions/fction_popups.php"); 
			 include("includes/modifier_popup.php");
			 break;

			 case "commandes" : 

			 include("includes/fonctions/fction_clients.php"); 

			 include("includes/fonctions/fction_commandes.php"); 

			 include("includes/fonctions/fction_produits.php");   

             include("includes/fonctions/fction_emails.php"); 

			 include("includes/commandes.php");

			 break;

			 case "dcommande" : 

			 include("includes/fonctions/fction_clients.php"); 

			 include("includes/fonctions/fction_commandes.php");

			 include("includes/fonctions/fction_produits.php");  

             include("includes/fonctions/fction_emails.php"); 

			 include("includes/details_commande.php");

			 break;

			 case "services" : 

			 include("includes/fonctions/fction_services.php"); 

			 include("includes/services.php");

			 break;
			 
			 case "nservice" : 

			 include("includes/fonctions/fction_services.php"); 

			 include("includes/ajouter_service.php");

			 break;
			 
			 case "mservice" : 

			 include("includes/fonctions/fction_services.php"); 

			 include("includes/modifier_service.php");

			 break;

			 case "demandes_produits" : 
			 include("includes/demandes_produits.php");
			 break;

			 case "diagnostic_demandes" : 
			 include("includes/diagnostic_demandes.php");
			 break;

			 case "diagnostic_etapes" :
			 include("includes/diagnostic_etapes.php");
			 break;

			 case "ndiagnostic_etape" :
			 include("includes/ajouter_diagnostic_etape.php");
			 break;

			 case "mdiagnostic_etape" :
			 include("includes/modifier_diagnostic_etape.php");
			 break;

			 case "addproduitssimilaire" :

			 include("includes/fonctions/fction_produits.php");
			 
			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/add_produits_similaire.php");

			 break;

			 case "stock_manager" :
			 include("includes/fonctions/fction_produits.php");
			 include("includes/stock_manager.php");
			 break;
			 case "stock_historique" :

			  include("includes/fonctions/fction_produits.php");
			  include("includes/stock_historique.php");

			  break;


			 case "pagesIntrouvables" :
			 admin_require('systeme.observabilite');

			 include("includes/pages_introuvables.php");

			 break;

			 case "addproduit" :

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/fonctions/fction_produits.php");

			 include("includes/add_produit.php");

			 break;

			 case "addproduits" :

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/fonctions/fction_produits.php");

			 include("includes/add_produits.php");

			 break;

			 case "editproduits" :

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/fonctions/fction_produits.php");

			 include("includes/edit_produits.php");

			 break;

			 case "addSectionContent" :

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/add_section_content.php");

			 break;

			 case "editSectionContent" :

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/edit_section_content.php");

			 break;

			 case "bloc_accueil" :

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/bloc_accueil.php");

			 break;

			 case "mbloc_accueil" :

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/modifier_bloc_accueil.php");

			 break;

			 case "nbloc_accueil" :

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/ajouter_bloc_accueil.php");

			 break; 

			 case "temoignages" :

			 include("includes/fonctions/fction_temoignages.php");

			 include("includes/temoignages.php");

			 break;

			 case "ntemoignage" :

			 include("includes/fonctions/fction_temoignages.php");

			 include("includes/ajouter_temoignage.php");

			 break;

			 case "mtemoignage" :

			 include("includes/fonctions/fction_temoignages.php");

			 include("includes/modifier_temoignage.php");

			 break;

			 case "applications" :
			 admin_require('structure.applications');

			 include("includes/fonctions/fction_applications.php"); 

			 include("includes/applications.php");

			 break;

			 case "mapplications" :
			 admin_require('structure.applications');

			 include("includes/fonctions/fction_applications.php"); 

			 include("includes/modifier_application.php");

			 break;

			 case "napplications" :
			 admin_require('structure.applications');

			 include("includes/fonctions/fction_applications.php"); 

			 include("includes/ajouter_application.php");

			 break; 

			 case "icones" :
			 admin_require('structure.icones');

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/icones.php");

			 break;

			 case "micones" :
			 admin_require('structure.icones');

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/modifier_icone.php");

			 break;

			 case "nicones" :
			 admin_require('structure.icones');

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/ajouter_icone.php");

			 break; 

			 case "listeSection" :
			 admin_require('structure.types_blocs');

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/liste_sections.php");

			 break;

			 case "mlisteSection" :
			 admin_require('structure.types_blocs');

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/modifier_liste_sections.php");

			 break;

			 case "nlisteSection" :
			 admin_require('structure.types_blocs');

			 include("includes/fonctions/fction_bloc_accueil.php"); 

			 include("includes/ajouter_liste_sections.php");

			 break; 

			 case "sliders" : 

			 include("includes/fonctions/fction_sliders.php"); 

			 include("includes/sliders.php");

			 break;

			 case "nslider" : 

			 include("includes/fonctions/fction_sliders.php"); 

			 include("includes/ajouter_slider.php");

			 break;

			 case "mslider" : 

			 include("includes/fonctions/fction_sliders.php"); 

			 include("includes/modifier_slider.php");

			 break;
			 
			 case "carousel_config" : 

			 include("includes/fonctions/fction_sliders.php"); 

			 include("includes/carousel_config.php");

			 break;
			 
			 case "fichesTechniques" :
			 admin_require('structure.fiches');

			 include("includes/fonctions/fction_produits.php");  

			 include("includes/fichesTechniques.php");

			 break;
			 
			 case "facilitePaiement" :
			 admin_require('ventes.paiement');

			 include("includes/fonctions/fction_produits.php");  

			 include("includes/facilitePaiement.php");

			 break;

			 case "villes" : 

			 include("includes/fonctions/fction_villes.php"); 

			 include("includes/villes.php");

			 break;

			 case "nvilles" : 

			 include("includes/fonctions/fction_villes.php"); 

			 include("includes/ajouter_villes.php");

			 break;

			 case "mvilles" : 

			 include("includes/fonctions/fction_villes.php"); 

			 include("includes/modifier_villes.php");

			 break;

			 case "equipements" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/equipements.php");

			 break;

			 case "nequipements" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/ajouter_equipements.php");

			 break;

			 case "mequipements" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/modifier_equipements.php");

			 break;

			 case "produits" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/produits.php");

			 break;

			 case "nproduits" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/ajouter_produits.php");

			 break;

			 case "mproduits" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/modifier_produits.php");

			 break;

			 case "configurateur" : 
			 admin_require('catalogue.configurateur');
			 include("includes/fonctions/fction_produits.php"); 
			 include("includes/configurateur.php");
			 break;

			 case "nconfigurateur" : 
			 admin_require('catalogue.configurateur');
			 include("includes/fonctions/fction_produits.php"); 
			 include("includes/ajouter_configurateur.php");
			 break;

			 case "mconfigurateur" : 
			 admin_require('catalogue.configurateur');
			 include("includes/fonctions/fction_produits.php"); 
			 include("includes/modifier_configurateur.php");
			 break;

			 case "categoriesMarques" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/categories_marques.php");

			 break;  

			 case "abonnements" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/abonnements.php");

			 break;

			 case "nabonnements" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/ajouter_abonnements.php");

			 break;

			 case "mabonnements" : 

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/modifier_abonnements.php");

			 break;

			 case "caracteristiques" : 
			 admin_require('structure.caracteristiques');

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/caracteristiques.php");

			 break;

			 case "valeurcaracteristiques" : 
			 admin_require('structure.caracteristiques');

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/valeurs_caracteristique.php");

			 break;

			 case "ncaracteristiques" : 
			 admin_require('structure.caracteristiques');

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/ajouter_caracteristiques.php");

			 break;

			 case "mcaracteristiques" : 
			 admin_require('structure.caracteristiques');

			 include("includes/fonctions/fction_produits.php"); 

			 include("includes/modifier_caracteristiques.php");

			 break;

			 case "couleurs" :
			 include("includes/couleurs.php");
			 break;

			 case "ncouleur" :
			 include("includes/ajouter_couleur.php");
			 break;

			 case "mcouleur" :
			 include("includes/modifier_couleur.php");
			 break;

			 case "etablissements" : 

			 include("includes/fonctions/fction_etablissements.php"); 

			 include("includes/etablissements.php");

			 break;

			 case "netablissement" : 

			 include("includes/fonctions/fction_etablissements.php"); 

			 include("includes/ajouter_etablissement.php");

			 break;

			 case "metablissement" : 

			 include("includes/fonctions/fction_etablissements.php"); 

			 include("includes/modifier_etablissement.php");

			 break;

			 case "points_forts" : 
			 admin_require('structure.points_forts');

			 include("includes/fonctions/fction_points_forts.php"); 

			 include("includes/points_forts.php");

			 break;

			 case "npointfort" : 
			 admin_require('structure.points_forts');

			 include("includes/fonctions/fction_points_forts.php"); 

			 include("includes/ajouter_point_fort.php");

			 break;

			 case "mpointfort" : 
			 admin_require('structure.points_forts');

			 include("includes/fonctions/fction_points_forts.php"); 

			 include("includes/modifier_point_fort.php");

			 break;


			 case "etat_commandes" :
			 admin_require('ventes.etats');
			     
			 include("includes/fonctions/fction_commandes.php");
			 
			 include("includes/etat_commandes.php");
			 
			 break;
			 
			 case "export_ventes" :

			 include("includes/fonctions/fction_commandes.php");

			 include("includes/export_ventes.php");

			 break;

			 case "netatcommande" : 
			 admin_require('ventes.etats');
			     
			 include("includes/fonctions/fction_commandes.php");
			 
			 include("includes/ajouter_etat_commande.php");
			 
			 break;
			 
			 case "metatcommande" : 
			 admin_require('ventes.etats');
			     
			 include("includes/fonctions/fction_commandes.php");
			 
			 include("includes/modifier_etat_commande.php");
			 
			 break;
			 
             
             case "clients" : 
                 
			 include("includes/fonctions/fction_clients.php");
			 
			 include("includes/client.php");
			 
			 break;

			 case "nclient" : 
			     
			 include("includes/fonctions/fction_clients.php"); 
			 
			 include("includes/ajouter_client.php");
			 
			 break;

			 case "mclient" : 
			     
			 include("includes/fonctions/fction_clients.php"); 
			 
			 include("includes/modifier_client.php");
			 
			 break;


			 case "evenements" : 

			 include("includes/fonctions/fction_evenements.php"); 

			 include("includes/evenements.php");

			 break;

			 case "nevenement" : 

			 include("includes/fonctions/fction_evenements.php"); 

			 include("includes/ajouter_evenement.php");

			 break;

			 case "mevenemnts" : 

			 include("includes/fonctions/fction_evenements.php"); 

			 include("includes/modifier_evenement.php");

			 break;

			 case "categories_blog" : 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/categories_blog.php");

			 break;

			 case "ncategorie_blog" : 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/ajouter_categorie_blog.php");

			 break;		

			 case "mcategorie_blog" : 

			 include("includes/fonctions/fction_blogs.php");

			 include("includes/modifier_categorie_blog.php");

			 break;

			 case "articles" : 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/articles.php");

			 break;

			 case "narticle" : 

			 include("includes/fonctions/fction_blogs.php"); 

			 include("includes/ajouter_article.php");

			 break;		

			 case "marticle" : 

			 include("includes/fonctions/fction_blogs.php");

			 include("includes/modifier_article.php");

			 break;	
			 case "marques" :

			 include("includes/fonctions/fction_produits.php");  

			 include("includes/marques.php");

			 break;
			 
			 case "nmarque" :

			 include("includes/fonctions/fction_produits.php");  

			 include("includes/ajouter_marque.php");

			 break;
			 
			 case "mMarque" :

			 include("includes/fonctions/fction_produits.php");  

			 include("includes/modifier_marque.php");

			 break;			 

			 case "setting" : 
			 admin_require('systeme.setting');

			 include("includes/setting.php");

			 break;

			 case "modules" :
			 admin_require('systeme.modules');

			 include("includes/modules.php");

			 break;

             case "social_network" : 
			 admin_require('systeme.social');

			 include("includes/fonctions/fction_social_network.php"); 

			 include("includes/social_network.php");

			 break;  

             case "nsocial_network" : 
			 admin_require('systeme.social');

			 include("includes/fonctions/fction_social_network.php"); 

			 include("includes/ajouter_social_network.php");

			 break;

			 case "msocial_network" : 
			 admin_require('systeme.social');

			 include("includes/fonctions/fction_social_network.php");  

			 include("includes/modifier_social_network.php");

			 break; 
			 
			 case "recherches" :
			 admin_require('systeme.observabilite');

			 include("includes/fonctions/fction_recherches.php");  

			 include("includes/recherches.php");

			 break; 

			 case "codes_promo" :

			 include("includes/fonctions/fction_codes_promo.php");  

			 include("includes/codes_promo.php");

			 break; 

			 case "ajouter_code_promo" :

			 include("includes/fonctions/fction_codes_promo.php");  

			 include("includes/ajouter_code_promo.php");

			 break; 

			 case "modifier_code_promo" :

			 include("includes/fonctions/fction_codes_promo.php");  

			 include("includes/modifier_code_promo.php");

			 break; 

			 case "messages" :

			 include("includes/fonctions/fction_messages.php");  

			 include("includes/messages.php");

			 break;  

             case "dmessage":

			 include("includes/fonctions/fction_messages.php"); 

			 include("includes/detail_message.php");

			 break; 

			 case "admins" : 
			 admin_require('systeme.admins');

			 include("includes/admins.php");

			 break;  

             case "nadmin" : 
			 admin_require('systeme.admins');

			 include("includes/ajouter_admin.php");

			 break;

			 case "madmin" : 
			 admin_require('systeme.admins');

			 include("includes/modifier_admin.php");

			 break; 

             case "templatesemail" :
			 admin_require('systeme.emails');

             include("includes/fonctions/fction_emails.php"); 

			 include("includes/templates_email.php");

			 break;  

             case "mtemplatesemail" :
			 admin_require('systeme.emails');

			 include("includes/fonctions/fction_emails.php"); 

			 include("includes/modifier_template_email.php");

			 break;	

			 case "moyens_paiement" : 
			 admin_require('ventes.paiement');
			 
			 include("includes/fonctions/fction_moyens_paiement.php");
			 
			 include("includes/moyens_paiement.php");
			 
			 break;
			 
			 case "nmoyenpaiement" :
			 admin_require('ventes.paiement');
			 
			 include("includes/fonctions/fction_moyens_paiement.php");
			 
			 include("includes/ajouter_moyen_paiement.php");
			 
			 break;
			 
			 case "mmoyenpaiement" : 
			 admin_require('ventes.paiement');
			 
			 include("includes/fonctions/fction_moyens_paiement.php");
			 
			 include("includes/modifier_moyen_paiement.php");
			 
			 break;	

			 case "fraislivraison" : 
			 
			 include("includes/fonctions/fction_moyens_paiement.php");
			 
			 include("includes/frais_livraison.php");
			 
			 break;
			 
			 case "nfraislivraison" :
			 
			 include("includes/fonctions/fction_moyens_paiement.php");
			 
			 include("includes/ajouter_frais_livraison.php");
			 
			 break;
			 
			 case "mfraislivraison" : 
			 
			 include("includes/fonctions/fction_moyens_paiement.php");
			 
			 include("includes/modifier_frais_livraison.php");
			 
			 break;	
			 
			 case "optimisationSeo" : 
			 admin_require('systeme.seo');
			 
			 include("includes/optimisation_seo.php");
			 
			 break;
			 case "seoHub" :
			  admin_require('systeme.seo');

			  include("includes/seo_hub.php");

			  break;


			 case "theme" :
			 admin_require('systeme.theme');
			 include("includes/fonctions/fction_theme.php");
			 include("includes/theme.php");
			 break;

			 default : 

			 include("includes/home.php");

			 }

			?>

                <?php //include("includes/home.php"); ?>

            </div>

            <!-- ============================================================== -->

            <!-- End Container fluid  -->

            </div><!-- end container-fluid -->

            <?php include("includes/footer.php"); ?>

        </main><!-- end admin-content -->

    </div><!-- end main-wrapper -->

    <!-- ============================================================== -->

    <!-- End Wrapper -->

    <!-- ============================================================== -->

    <!-- ============================================================== -->

    <!-- All Jquery -->

    <!-- ============================================================== -->

    <?php include("includes/scripts_footer.php"); ?>

</body>



</html>