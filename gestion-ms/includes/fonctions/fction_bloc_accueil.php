<?php
function supprimerBloc($id){
    $requete = 'SELECT * FROM `bloc_accueil` WHERE `id` = "'.$id.'"';
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	
	$image 	= afficheChamp($data['image']);
	$photo 	= afficheChamp($data['photo']);
	if($image!="") unlink("../media/site/".nett($image));
	if($photo!="") unlink("../media/site/".nett($photo));
    executeRequete("DELETE FROM `bloc_accueil` WHERE `id` = '".$id."'");
    return true;
}
function supprimerImageBloc($id){
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	$image 	= afficheChamp($data['photo']);
	if($image!="") unlink("../media/site/".$image);
    executeRequete("UPDATE `bloc_accueil` SET `photo`='' WHERE `id` = '".$id."'");
    return true;
}

function supprimerBackgroundBloc($id){
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	$image 	= afficheChamp($data['image']);
	if($image!="") unlink("../media/site/".$image);
    executeRequete("UPDATE `bloc_accueil` SET `image`='' WHERE `id` = '".$id."'");
    return true;
}

function titreBloc($id) 
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['titre']);
}
function titreEnBloc($id) 
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['titreen']);
}

function contenuBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['contenu']);
}
function contenuEnBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['contenuen']);
}
function affichageTitreBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['affichage_titre']);
}
function affichageAccueilBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return ($data && isset($data['affichage_accueil'])) ? afficheChamp($data['affichage_accueil']) : '';
}
function numColBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['num_col']);
}
function typeSectionBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['type_section']);
}

function photoBackgroundBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['image']) && $data['image']!=""){
	 return '<img src="../media/site/'.afficheChamp($data['image']).'" border="0" width="60"  height="60" />';
	}
	else{
	 return '<img src="../media/site/indispo.jpg" border="0" width="60"  height="60" />';
	}
}

function photoBackgroundBlocSite($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'"; 
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['image']) && $data['image']!=""){
	return 'media/site/'.afficheChamp($data['image']);
	}else {
	return '';
	}
}

function ApercuBackgroundBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['image']);
}
function photoBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	 return '<img src="../media/site/'.afficheChamp($data['photo']).'" border="0" width="60"  height="60" />';
	}
	else{
	 return '<img src="../media/site/indispo.jpg" border="0" width="60"  height="60" />';
	}
}

function photoBlocSite($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'"; 
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	return 'media/site/'.afficheChamp($data['photo']);
	}else {
	return '';
	}
}

function ApercuBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['photo']);
}
function ancreBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['ancre']);
}
function ancreEnBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['ancreen']);
}
function lienBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['lien']);
}
function lienEnBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['lienen']);
}


function ordreBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['ordre']);
}
function etatBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['etat']);
}

/*----------------------------  liste_sections ----------------------------------------*/

function supprimerListeSection($id){
    executeRequete("DELETE FROM `liste_sections` WHERE `id` = '".$id."'");
    return true;
}

function titreListeSection($id)
{
    if ($id == '99') return '<span style="color:var(--color-primary);font-weight:600;">🖼 Carousel Principal</span>';
	$requete = "SELECT * FROM `liste_sections` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return ($data && isset($data['titre'])) ? afficheChamp($data['titre']) : '';
}
function etatListeSection($id)
{
	$requete = "SELECT * FROM `liste_sections` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return ($data && isset($data['etat'])) ? afficheChamp($data['etat']) : '';
}

/*--------------------------------- liste_section_content ---------------------------------------*/

function supprimerSectionContent($id){
    executeRequete("DELETE FROM `liste_section_content` WHERE `id` = '".$id."'");
    return true;
}

function photoSectionContent($id)
{
	$requete  = "SELECT * FROM `liste_section_content` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data     = mysqli_fetch_array($resultat);
	// Priority 1: uploaded file
	if(isset($data['photo']) && $data['photo']!=""){
        return 'media/site/'.afficheChamp($data['photo']);
	}
	// Priority 2: relative URL path entered manually (lien_url)
	if(isset($data['lien_url']) && $data['lien_url']!=""){
        return afficheChamp($data['lien_url']);
	}
	return '';
}

function photoMobileSectionContentSite($id)
{
	$requete = "SELECT * FROM `liste_section_content` WHERE `id` = '".$id."'"; 
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo_mobile']) && $data['photo_mobile']!=""){
	    return 'media/site/'.afficheChamp($data['photo_mobile']);
	}else {
	    return '';
	}
}

function ApercuMobileSectionContent($id)
{
	$requete = "SELECT * FROM `liste_section_content` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo_mobile'])) return afficheChamp($data['photo_mobile']);
    return '';
}

function supprimerImageMobileSectionContent($id){
	$requete = "SELECT * FROM `liste_section_content` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	$image 	= afficheChamp($data['photo_mobile']);
	if($image!="") @unlink("../media/site/".$image);
    executeRequete("UPDATE `liste_section_content` SET `photo_mobile`='' WHERE `id` = '".$id."'");
    return true;
}

function photoTabletSectionContentSite($id)
{
	$requete = "SELECT * FROM `liste_section_content` WHERE `id` = '".$id."'"; 
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo_tablet']) && $data['photo_tablet']!=""){
	    return 'media/site/'.afficheChamp($data['photo_tablet']);
	}else {
	    return '';
	}
}

function ApercuTabletSectionContent($id)
{
	$requete = "SELECT * FROM `liste_section_content` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo_tablet'])) return afficheChamp($data['photo_tablet']);
    return '';
}

function supprimerImageTabletSectionContent($id){
	$requete = "SELECT * FROM `liste_section_content` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	$image 	= afficheChamp($data['photo_tablet']);
	if($image!="") @unlink("../media/site/".$image);
    executeRequete("UPDATE `liste_section_content` SET `photo_tablet`='' WHERE `id` = '".$id."'");
    return true;
}


function lienSectionContent($id)
{
	$requete = "SELECT * FROM `liste_section_content` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['lien']);
}

/*--------------------------------- liste_produits ---------------------------------------*/

function supprimerListeProduits($id){
    executeRequete("DELETE FROM `liste_produits` WHERE `id` = '".$id."'");
    return true;
}

function EnPromoListeProduits($id)
{
	$requete = "SELECT * FROM `liste_produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['en_promo']);
}
function categorieListeProduits($id)
{
	$requete = "SELECT * FROM `liste_produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['categorie']);
}
function marqueListeProduits($id)
{
	$requete = "SELECT * FROM `liste_produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['marque']);
}


/*--------------------------------- Icones ---------------------------------------*/

function supprimerIcones($id){
    executeRequete("DELETE FROM `icones` WHERE `id` = '".$id."'");
    return true;
}

function photoIcones($id)
{
	$requete = "SELECT * FROM `icones` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	if(isset($data['photo']) && $data['photo']!=""){
	return 'media/icones/'.afficheChamp($data['photo']);
	}else {
	return '';
	}
}
function titreIcones($id)
{
	$requete = "SELECT * FROM `icones` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return afficheChamp($data['titre']);
}

function triListeProduits($id)
{
	$requete = "SELECT * FROM `liste_produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return ($data && isset($data['tri'])) ? afficheChamp($data['tri']) : 'recent';
}

function stockOnlyListeProduits($id)
{
	$requete = "SELECT * FROM `liste_produits` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return ($data && isset($data['stock_only'])) ? afficheChamp($data['stock_only']) : '0';
}

function numRowsBloc($id)
{
	$requete = "SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."'";
	$resultat = executeRequete($requete);
	$data = mysqli_fetch_array($resultat);
	return ($data && isset($data['num_rows'])) ? intval($data['num_rows']) : 2;
}

/**
 * Options d'affichage avancées d'un bloc d'accueil.
 *
 * Les valeurs sont stockées en JSON dans `bloc_accueil.options`. Toute option
 * absente reprend sa valeur par défaut : un bloc ancien se comporte donc
 * exactement comme avant la migration.
 *
 * @param int|array|null $idOrRow ID du bloc ou ligne déjà chargée.
 * @return array<string, mixed>
 */
function bloc_options_defaults()
{
	return [
		'bg'             => 'default', // default|alt|soft|dark|primary|image
		'bg_image'       => '',
		'padding'        => 'md',      // none|xs|sm|md|lg (md = rythme global du thème)
		'title_align'    => 'left',    // left|center
		'title_size'     => 'md',      // sm|md|lg
		'columns'        => 3,         // 1..4 (grilles témoignages/catégories)
		'limit'          => 0,         // 0 = tout
		'layout'         => 'grid',    // grid|carousel|list|compact|spotlight (produits)
		'gap'            => 'sm',      // sm|md|lg (espace entre les cartes)
		'anim'           => 'inherit', // inherit|slide|fade|zoom|none
		'subtitle'       => '',        // sous-titre éditorial optionnel
		'header_style'   => 'modern',  // modern|editorial|pill|minimal
		'card_style'     => 'elevated',// elevated|glass|bordered|spotlight
		'badge_anim'     => 'shimmer', // shimmer|pulse|float|static
		'mobile_hidden'  => '0',
		'desktop_hidden' => '0',

		// Options spécifiques aux nouveaux blocs (types 13 à 18).
		'faq_open'        => '1',                    // FAQ : ouvrir la 1re question
		'tabs'            => 'recent,best,promo',    // Onglets produits
		'bento_layout'    => 'feature',              // feature|mosaic
		'brands_source'   => 'auto',                 // auto|custom
		'countdown_end'   => '',                     // date/heure locale
		'countdown_text'  => '',
		'countdown_cta'   => 'Voir les offres',
		'countdown_link'  => '',
		'countdown_coupon'=> '',
		'diag_form_id'    => 0,      // 0 = sélecteur multi-questionnaires, sinon ID précis

		// Options spécifiques au bloc Bannière (type 6).
		'banner_gap'      => 'serre',    // serre|normal|large (espacement desktop)
		'banner_ratio'    => '16/9',     // auto|16/9|4/3|1/1
		'banner_cols'     => 0,          // 0 = champ Colonnes historique, sinon 2|3|4 (desktop)
		'banner_text_pos' => 'overlay',  // overlay|overlay_always|below
		'banner_show_text'=> '1',
		'banner_show_btn' => '1',
		'banner_hover'    => 'ruban',    // ruban|fondu|centre|zoom|carte (survol, mode overlay)
	];
}

function bloc_options($idOrRow = null)
{
	static $cache = [];
	$defaults = bloc_options_defaults();

	if (is_array($idOrRow)) {
		$row = $idOrRow;
	} else {
		$id = intval($idOrRow);
		if ($id <= 0) {
			return $defaults;
		}
		if (!array_key_exists($id, $cache)) {
			$resultat = executeRequete("SELECT * FROM `bloc_accueil` WHERE `id` = '".$id."' LIMIT 1");
			$cache[$id] = ($resultat && ($data = mysqli_fetch_assoc($resultat))) ? $data : [];
		}
		$row = $cache[$id];
	}

	$options = $defaults;
	if (!empty($row['options'])) {
		$decoded = json_decode($row['options'], true);
		if (is_array($decoded)) {
			foreach ($defaults as $key => $unused) {
				if (array_key_exists($key, $decoded)) {
					$options[$key] = $decoded[$key];
				}
			}
		}
	}

	// Normalisation défensive (les valeurs viennent de la base ou de l'admin).
	$options['bg'] = in_array($options['bg'], ['default', 'alt', 'soft', 'dark', 'primary', 'image'], true) ? $options['bg'] : 'default';
	$options['padding'] = in_array($options['padding'], ['none', 'xs', 'sm', 'md', 'lg'], true) ? $options['padding'] : 'md';
	$options['title_align'] = in_array($options['title_align'], ['left', 'center'], true) ? $options['title_align'] : 'left';
	$options['title_size'] = in_array($options['title_size'], ['sm', 'md', 'lg'], true) ? $options['title_size'] : 'md';
	$options['layout'] = in_array($options['layout'], ['grid', 'carousel', 'list', 'compact', 'spotlight'], true) ? $options['layout'] : 'grid';
	$options['gap'] = in_array($options['gap'], ['sm', 'md', 'lg'], true) ? $options['gap'] : 'sm';
	$options['anim'] = in_array($options['anim'], ['inherit', 'slide', 'fade', 'zoom', 'none'], true) ? $options['anim'] : 'inherit';
	$options['subtitle'] = trim(strip_tags((string) $options['subtitle']));
	$options['header_style'] = in_array($options['header_style'], ['modern', 'editorial', 'pill', 'minimal'], true) ? $options['header_style'] : 'modern';
	$options['card_style'] = in_array($options['card_style'], ['elevated', 'glass', 'bordered', 'spotlight'], true) ? $options['card_style'] : 'elevated';
	$options['badge_anim'] = in_array($options['badge_anim'], ['shimmer', 'pulse', 'float', 'static'], true) ? $options['badge_anim'] : 'shimmer';
	$options['columns'] = max(1, min(4, intval($options['columns'])));
	$options['limit'] = max(0, min(48, intval($options['limit'])));
	$options['mobile_hidden'] = $options['mobile_hidden'] == '1' ? '1' : '0';
	$options['desktop_hidden'] = $options['desktop_hidden'] == '1' ? '1' : '0';
	$options['bg_image'] = basename(trim((string) $options['bg_image']));

	// Options spécifiques aux nouveaux blocs.
	$options['faq_open'] = $options['faq_open'] === '0' ? '0' : '1';

	$allowed_tabs = ['recent', 'best', 'promo', 'featured', 'random'];
	$tabs = array_map('trim', explode(',', strtolower((string) $options['tabs'])));
	$tabs = array_values(array_intersect($allowed_tabs, array_filter($tabs)));
	if (empty($tabs)) {
		$tabs = ['recent', 'best', 'promo'];
	}
	$options['tabs'] = implode(',', array_unique($tabs));

	$options['bento_layout'] = in_array($options['bento_layout'], ['feature', 'mosaic'], true) ? $options['bento_layout'] : 'feature';
	$options['brands_source'] = in_array($options['brands_source'], ['auto', 'custom'], true) ? $options['brands_source'] : 'auto';
	$options['countdown_end'] = substr(trim(strip_tags((string) $options['countdown_end'])), 0, 19);
	$options['countdown_text'] = trim(strip_tags((string) $options['countdown_text']));
	$options['countdown_cta'] = trim(strip_tags((string) $options['countdown_cta']));
	$options['countdown_link'] = trim(strip_tags((string) $options['countdown_link']));
	$options['countdown_coupon'] = trim(strip_tags((string) $options['countdown_coupon']));

	// Options spécifiques au bloc Bannière.
	$options['banner_gap'] = in_array($options['banner_gap'], ['serre', 'normal', 'large'], true) ? $options['banner_gap'] : 'serre';
	$options['banner_ratio'] = in_array($options['banner_ratio'], ['auto', '16/9', '4/3', '1/1'], true) ? $options['banner_ratio'] : '16/9';
	$options['banner_cols'] = max(0, min(4, intval($options['banner_cols'])));
	$options['banner_text_pos'] = in_array($options['banner_text_pos'], ['overlay', 'overlay_always', 'below'], true) ? $options['banner_text_pos'] : 'overlay';
	$options['banner_show_text'] = $options['banner_show_text'] === '0' ? '0' : '1';
	$options['banner_show_btn'] = $options['banner_show_btn'] === '0' ? '0' : '1';
	$options['banner_hover'] = in_array($options['banner_hover'], ['ruban', 'fondu', 'centre', 'zoom', 'carte'], true) ? $options['banner_hover'] : 'ruban';

	return $options;
}

function bloc_option($idOrRow, $key, $default = null)
{
	$options = bloc_options($idOrRow);
	if (array_key_exists($key, $options)) {
		return $options[$key];
	}
	return $default;
}

/**
 * Classes CSS à ajouter au conteneur d'un bloc.
 */
function bloc_option_classes($idOrRow = null)
{
	$o = bloc_options($idOrRow);
	$classes = ['hp-block'];

	if ($o['bg'] !== 'default') {
		$classes[] = 'hp-opt-bg-' . $o['bg'];
	}
	if ($o['padding'] !== 'md') {
		$classes[] = 'hp-opt-pad-' . $o['padding'];
	}
	if ($o['title_align'] === 'center') {
		$classes[] = 'hp-opt-title-center';
	}
	if ($o['title_size'] !== 'md') {
		$classes[] = 'hp-opt-title-' . $o['title_size'];
	}
	$classes[] = 'hp-opt-gap-' . $o['gap'];
	if ($o['layout'] !== 'grid') {
		$classes[] = 'hp-opt-layout-' . $o['layout'];
	}
	$classes[] = 'hp-hdr-' . $o['header_style'];
	$classes[] = 'hp-card-style-' . $o['card_style'];
	$classes[] = 'hp-badge-anim-' . $o['badge_anim'];
	if ($o['mobile_hidden'] === '1') {
		$classes[] = 'hp-opt-mobile-hide';
	}
	if ($o['desktop_hidden'] === '1') {
		$classes[] = 'hp-opt-desktop-hide';
	}

	return implode(' ', $classes);
}

/**
 * Style inline pour un fond image (chemin relatif à media/site/).
 */
function bloc_option_style($idOrRow = null)
{
	$o = bloc_options($idOrRow);
	if ($o['bg'] !== 'image' || $o['bg_image'] === '') {
		return '';
	}
	$file = 'media/site/' . $o['bg_image'];
	return "background-image:linear-gradient(color-mix(in srgb, var(--shop-bg-base) 82%, transparent), color-mix(in srgb, var(--shop-bg-base) 92%, transparent)),url('" . str_replace("'", '%27', $file) . "');background-size:cover;background-position:center;";
}

/**
 * Construit le JSON d'options depuis le formulaire admin.
 */
function bloc_options_from_post()
{
	$o = bloc_options_defaults();

	$allowed_bg = ['default', 'alt', 'soft', 'dark', 'primary', 'image'];
	$o['bg'] = in_array($_POST['opt_bg'] ?? '', $allowed_bg, true) ? $_POST['opt_bg'] : 'default';

	$allowed_padding = ['none', 'xs', 'sm', 'md', 'lg'];
	$o['padding'] = in_array($_POST['opt_padding'] ?? '', $allowed_padding, true) ? $_POST['opt_padding'] : 'md';

	$o['title_align'] = (($_POST['opt_title_align'] ?? 'left') === 'center') ? 'center' : 'left';
	$o['title_size'] = in_array($_POST['opt_title_size'] ?? '', ['sm', 'md', 'lg'], true) ? $_POST['opt_title_size'] : 'md';
	$o['layout'] = in_array($_POST['opt_layout'] ?? '', ['grid', 'carousel', 'list', 'compact', 'spotlight'], true) ? $_POST['opt_layout'] : 'grid';
	$o['gap'] = in_array($_POST['opt_gap'] ?? '', ['sm', 'md', 'lg'], true) ? $_POST['opt_gap'] : 'sm';
	$o['anim'] = in_array($_POST['opt_anim'] ?? '', ['inherit', 'slide', 'fade', 'zoom', 'none'], true) ? $_POST['opt_anim'] : 'inherit';
	$o['subtitle'] = trim(strip_tags((string) ($_POST['opt_subtitle'] ?? '')));
	$o['header_style'] = in_array($_POST['opt_header_style'] ?? '', ['modern', 'editorial', 'pill', 'minimal'], true) ? $_POST['opt_header_style'] : 'modern';
	$o['card_style'] = in_array($_POST['opt_card_style'] ?? '', ['elevated', 'glass', 'bordered', 'spotlight'], true) ? $_POST['opt_card_style'] : 'elevated';
	$o['badge_anim'] = in_array($_POST['opt_badge_anim'] ?? '', ['shimmer', 'pulse', 'float', 'static'], true) ? $_POST['opt_badge_anim'] : 'shimmer';
	$o['columns'] = max(1, min(4, intval($_POST['opt_columns'] ?? 3)));
	$o['limit'] = max(0, min(48, intval($_POST['opt_limit'] ?? 0)));
	$o['mobile_hidden'] = !empty($_POST['opt_mobile_hidden']) ? '1' : '0';
	$o['desktop_hidden'] = !empty($_POST['opt_desktop_hidden']) ? '1' : '0';
	$o['bg_image'] = basename(trim((string) ($_POST['opt_bg_image'] ?? '')));

	// Options spécifiques aux nouveaux blocs.
	$o['faq_open'] = !empty($_POST['opt_faq_open']) ? '1' : '0';

	$allowed_tabs = ['recent', 'best', 'promo', 'featured', 'random'];
	$raw_tabs = $_POST['opt_tabs'] ?? '';
	if (is_array($raw_tabs)) {
		$raw_tabs = implode(',', $raw_tabs);
	}
	$tabs = array_map('trim', explode(',', strtolower((string) $raw_tabs)));
	$tabs = array_values(array_intersect($allowed_tabs, array_filter($tabs)));
	$o['tabs'] = !empty($tabs) ? implode(',', array_unique($tabs)) : 'recent,best,promo';

	$o['bento_layout'] = in_array($_POST['opt_bento_layout'] ?? '', ['feature', 'mosaic'], true) ? $_POST['opt_bento_layout'] : 'feature';
	$o['brands_source'] = in_array($_POST['opt_brands_source'] ?? '', ['auto', 'custom'], true) ? $_POST['opt_brands_source'] : 'auto';
	$o['countdown_end'] = substr(trim(strip_tags((string) ($_POST['opt_countdown_end'] ?? ''))), 0, 19);
	$o['countdown_text'] = trim(strip_tags((string) ($_POST['opt_countdown_text'] ?? '')));
	$o['countdown_cta'] = trim(strip_tags((string) ($_POST['opt_countdown_cta'] ?? '')));
	$o['countdown_link'] = trim(strip_tags((string) ($_POST['opt_countdown_link'] ?? '')));
	$o['countdown_coupon'] = trim(strip_tags((string) ($_POST['opt_countdown_coupon'] ?? '')));
	$o['diag_form_id'] = max(0, intval($_POST['opt_diag_form_id'] ?? 0));

	// Options spécifiques au bloc Bannière.
	$o['banner_gap'] = in_array($_POST['opt_banner_gap'] ?? '', ['serre', 'normal', 'large'], true) ? $_POST['opt_banner_gap'] : 'serre';
	$o['banner_ratio'] = in_array($_POST['opt_banner_ratio'] ?? '', ['auto', '16/9', '4/3', '1/1'], true) ? $_POST['opt_banner_ratio'] : '16/9';
	$o['banner_cols'] = max(0, min(4, intval($_POST['opt_banner_cols'] ?? 0)));
	$o['banner_text_pos'] = in_array($_POST['opt_banner_text_pos'] ?? '', ['overlay', 'overlay_always', 'below'], true) ? $_POST['opt_banner_text_pos'] : 'overlay';
	$o['banner_show_text'] = !empty($_POST['opt_banner_show_text']) ? '1' : '0';
	$o['banner_show_btn'] = !empty($_POST['opt_banner_show_btn']) ? '1' : '0';
	$o['banner_hover'] = in_array($_POST['opt_banner_hover'] ?? '', ['ruban', 'fondu', 'centre', 'zoom', 'carte'], true) ? $_POST['opt_banner_hover'] : 'ruban';

	return json_encode($o, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/**
 * Réglages globaux d'affichage de la page d'accueil (portés par le thème actif).
 *
 * @return array<string, string>
 */
function home_display_defaults()
{
	return [
		'home_spacing'   => 'compact', // compact|normal|airy
		'home_container' => 'full',    // boxed|wide|full (full = pleine largeur)
		'home_anim'      => 'slide',   // slide|fade|zoom|none
		'home_dividers'  => '0',       // 1 = afficher les séparateurs entre blocs
	];
}

function home_display_settings()
{
	static $settings = null;
	if ($settings !== null) {
		return $settings;
	}

	$settings = home_display_defaults();
	global $connexion;
	if ($connexion) {
		$res = @mysqli_query($connexion, "SELECT * FROM `site_theme` WHERE `actif` = 1 ORDER BY `id` DESC LIMIT 1");
		if ($res && ($row = mysqli_fetch_assoc($res))) {
			$allowed = [
				'home_spacing'   => ['compact', 'normal', 'airy'],
				'home_container' => ['boxed', 'wide', 'full'],
				'home_anim'      => ['slide', 'fade', 'zoom', 'none'],
			];
			foreach ($allowed as $key => $values) {
				if (isset($row[$key]) && in_array($row[$key], $values, true)) {
					$settings[$key] = $row[$key];
				}
			}
			if (array_key_exists('home_dividers', $row)) {
				$settings['home_dividers'] = ($row['home_dividers'] == '1') ? '1' : '0';
			}
		}
	}

	return $settings;
}

/**
 * Classe d'animation de révélation pour un bloc (surcharge locale du thème).
 */
function bloc_anim_class($idOrRow, $globalStyle = null)
{
	$o = bloc_options($idOrRow);
	$style = $o['anim'];
	if ($style === 'inherit' || $style === '') {
		if ($globalStyle === null) {
			$s = home_display_settings();
			$globalStyle = $s['home_anim'];
		}
		$style = $globalStyle;
	}
	if (!in_array($style, ['slide', 'fade', 'zoom'], true)) {
		return '';
	}
	return 'hp-reveal hp-reveal--' . $style;
}

/**
 * Retrouve l'ID d'un type de bloc par son titre (sans le figer dans le code).
 */
function sectionTypeIdByTitle($title, $fallback = 0)
{
	static $map = null;
	if ($map === null) {
		$map = [];
		$res = executeRequete("SELECT id, titre FROM `liste_sections`");
		while ($res && ($row = mysqli_fetch_assoc($res))) {
			$map[trim($row['titre'])] = intval($row['id']);
		}
	}
	return isset($map[$title]) ? $map[$title] : intval($fallback);
}

/* ============================================================================
 * Registre des types de blocs d'accueil
 *
 * Une seule source de vérité décrit, pour chaque type de section :
 *  - les champs du bloc réellement utilisés par le rendu front ;
 *  - les options d'affichage pertinentes ;
 *  - les champs disponibles pour les éléments de contenu (liste_section_content) ;
 *  - les actions d'administration (gestion du contenu, paramètres, etc.).
 * ========================================================================== */

function bloc_content_default_config()
{
	return [
		'enabled' => true,
		'table_title' => 'Titre / Icône',
		'table_contenu' => 'Contenu',
		'fields' => [
			'images' => ['desktop' => true, 'tablet' => true, 'mobile' => true, 'path' => true],
			'titre' => true,
			'contenu' => true,
			'lien' => true,
			'titre_bouton' => true,
			'icone' => true,
			'ordre' => true,
		],
		'labels' => [
			'titre' => 'Titre / Texte principal',
			'contenu' => 'Contenu / Sous-titre',
			'lien' => 'Lien de destination',
			'titre_bouton' => 'Texte du bouton (optionnel)',
			'icone' => 'Icône FontAwesome',
			'image_desktop' => 'Image Desktop (Défaut)',
			'image_tablet' => 'Image Tablette (Optionnel)',
			'image_mobile' => 'Image Mobile (Optionnel)',
			'image_path' => "Chemin relatif de l'image (Desktop)",
			'ordre' => 'Ordre',
		],
		'placeholders' => [
			'titre' => 'Ex: Nos Smartphones',
			'contenu' => 'Description courte...',
			'lien' => 'categorie.php?link=smartphones',
			'titre_bouton' => 'Ex: Découvrez, Acheter, Voir plus...',
			'icone' => 'fa-solid fa-truck',
		],
		'help' => [
			'titre' => '',
			'contenu' => '',
			'lien' => 'Lien relatif (ex: categorie.php?link=smartphones) ou lien absolu.',
			'titre_bouton' => "S'affichera sur le bouton. Si vide et qu'un lien est présent, affiche « Découvrir ».",
			'icone' => '',
			'ordre' => 'Les éléments sont triés par ordre croissant (glisser-déposer dans la liste).',
		],
		'contenu_input' => 'textarea',
		'contenu_rows' => 2,
		'image_hint' => [
			'desktop' => '1200 × 600 px (ratio 2:1)',
			'tablet' => '800 × 500 px',
			'mobile' => '600 × 400 px',
			'note' => '',
		],
	];
}

function bloc_type_default_config()
{
	return [
		'label' => 'Type inconnu',
		'description' => "Type de bloc non répertorié : tous les champs et options sont affichés.",
		'fields' => ['titre', 'contenu', 'photo', 'affichage_titre', 'affichage_accueil', 'num_col', 'num_rows', 'lien', 'icone', 'badge_titre', 'etat'],
		'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'card_style', 'badge_anim', 'columns', 'limit', 'layout', 'gap', 'anim', 'mobile_hidden', 'desktop_hidden'],
		'labels' => [],
		'primary' => 'settings',
		'manage' => null,
		'extras' => [],
		'show_settings' => true,
		'lock_type' => false,
		'content' => bloc_content_default_config(),
	];
}

function bloc_type_definitions()
{
	static $defs = null;
	if ($defs !== null) {
		return $defs;
	}

	$content_none = ['enabled' => false, 'feat' => 'none'];
	$content_no_images = ['desktop' => false, 'tablet' => false, 'mobile' => false, 'path' => false];
	$content_all_images = ['desktop' => true, 'tablet' => true, 'mobile' => true, 'path' => true];
	$content_logo = ['desktop' => true, 'tablet' => false, 'mobile' => false, 'path' => true];

	$defs = [
		'99' => [
			'label' => 'Carousel Principal',
			'description' => "Carousel principal de la page d'accueil. Les diapositives et les réglages d'animation se gèrent avec les boutons dédiés ci-dessous.",
			'fields' => ['etat'],
			'options' => ['bg', 'bg_image', 'padding', 'mobile_hidden', 'desktop_hidden'],
			'labels' => [],
			'primary' => 'manage',
			'manage' => ['route' => 'carousel_config', 'icon' => 'fa-cog', 'label' => 'Configurer le carousel'],
			'extras' => [
				['route' => 'sliders', 'icon' => 'fa-images', 'label' => 'Gérer les diapositives'],
			],
			'show_settings' => false,
			'lock_type' => true,
			'content' => $content_none,
		],
		'1' => [
			'label' => 'Carousel',
			'description' => "Carousel d'images interne. Ajoutez les visuels et leurs liens depuis « Gérer le contenu ».",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section'],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-images', 'label' => 'Gérer le carousel'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => [
				'fields' => [
					'images' => $content_all_images,
					'titre' => true,
					'contenu' => false,
					'lien' => true,
					'titre_bouton' => false,
					'icone' => false,
					'ordre' => true,
				],
				'table_title' => 'Titre / Légende',
				'labels' => [
					'titre' => 'Titre / Légende (optionnel)',
					'lien' => 'Lien de destination',
				],
				'placeholders' => [
					'titre' => 'Ex: Collection hiver',
					'lien' => 'boutique',
				],
				'help' => [
					'titre' => "Affiché en superposition sur l'image du carrousel.",
					'lien' => 'Lien relatif ou absolu ouvert au clic sur le visuel.',
				],
			],
		],
		'4' => [
			'label' => 'Produits',
			'description' => "Bloc de produits du catalogue. Choisissez la sélection de produits à afficher, la grille et les options d'affichage.",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'num_col', 'num_rows', 'lien', 'icone', 'badge_titre', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'card_style', 'badge_anim', 'layout', 'gap', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => [
				'titre' => 'Titre de la section',
				'num_col' => 'Produits par ligne',
				'num_rows' => 'Nombre de rangées',
				'lien' => 'Lien « Voir tout » (optionnel)',
				'icone' => 'Icône du badge promo (optionnel)',
				'badge_titre' => 'Texte du badge promo (optionnel)',
			],
			'help' => [
				'lien' => 'Si vide, renvoie vers la page boutique.',
				'badge_titre' => "Affiché uniquement lorsque le bloc est en mode promo (sélection « en promo »).",
				'icone' => "Affichée dans le badge promo à côté du texte.",
			],
			'primary' => 'manage',
			'manage' => ['route' => 'addproduits', 'icon' => 'fa-list', 'label' => 'Gérer les produits'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => $content_none,
		],
		'5' => [
			'label' => 'Carousel (contenu)',
			'description' => "Carousel d'images historique. Ajoutez les visuels et leurs liens depuis « Gérer le contenu ».",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section'],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-images', 'label' => 'Gérer le contenu'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => [
				'fields' => [
					'images' => $content_all_images,
					'titre' => true,
					'contenu' => false,
					'lien' => true,
					'titre_bouton' => false,
					'icone' => false,
					'ordre' => true,
				],
				'table_title' => 'Titre / Légende',
				'labels' => [
					'titre' => 'Titre / Légende (optionnel)',
					'lien' => 'Lien de destination',
				],
				'placeholders' => [
					'titre' => 'Ex: Collection hiver',
					'lien' => 'boutique',
				],
				'help' => [
					'titre' => "Affiché en superposition sur l'image du carousel.",
					'lien' => 'Lien relatif ou absolu ouvert au clic sur le visuel.',
				],
			],
		],
		'6' => [
			'label' => 'Bannière',
			'description' => "Bannière promo : une image principale éventuelle (ci-dessous) et des bannières secondaires à gérer depuis « Gérer les bannières ». Les bannières secondaires acceptent visuel, titre, texte, lien, bouton et icône.",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'num_col', 'num_rows', 'lien', 'icone', 'badge_titre', 'photo', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'card_style', 'badge_anim', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => [
				'titre' => 'Titre de la section',
				'num_col' => 'Bannières par ligne',
				'num_rows' => 'Nombre de rangées',
				'lien' => 'Lien « Voir tout » (optionnel)',
				'icone' => 'Icône du badge d’en-tête (optionnel)',
				'badge_titre' => 'Texte du badge d’en-tête (optionnel)',
				'photo' => "Image principale de la bannière (optionnelle)",
			],
			'help' => [
				'lien' => 'Affiché à droite du titre de section.',
				'photo' => "Si renseignée, elle occupe la première carte du bloc. Les autres bannières se gèrent dans « Gérer les bannières ».",
			],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-picture-o', 'label' => 'Gérer les bannières'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => [
				'fields' => [
					'images' => $content_all_images,
					'titre' => true,
					'contenu' => true,
					'lien' => true,
					'titre_bouton' => true,
					'icone' => true,
					'ordre' => true,
				],
				'table_title' => 'Bannière',
				'labels' => [
					'titre' => 'Titre de la bannière',
					'contenu' => 'Texte descriptif (optionnel)',
					'lien' => 'Lien de destination',
					'titre_bouton' => 'Texte du bouton (optionnel)',
					'icone' => 'Icône de la pastille (optionnel)',
				],
				'placeholders' => [
					'titre' => 'Ex: Soldes hiver',
					'contenu' => 'Texte court affiché sur/sous la bannière...',
					'lien' => 'boutique',
					'titre_bouton' => 'Ex: Découvrir',
					'icone' => 'fa-solid fa-bolt',
				],
				'help' => [
					'titre' => 'Affiché sur la bannière.',
					'contenu' => "Affiché si l'option « Afficher le texte descriptif » est activée dans les options du bloc.",
					'lien' => 'Lien ouvert au clic sur la bannière.',
					'titre_bouton' => "Si vide et qu'un lien est présent, affiche « Découvrir ».",
					'icone' => "Utilisée dans le ruban de la bannière (style « ruban »).",
				],
				'contenu_input' => 'textarea',
				'contenu_rows' => 2,
				'image_hint' => [
					'desktop' => '1200 × 360 px (ratio 16:5)',
					'tablet' => '800 × 320 px (ratio 5:2)',
					'mobile' => '600 × 260 px (ratio 7:3)',
					'note' => "⚠️ Évitez les images portrait (plus hautes que larges) — elles seront recadrées en hauteur.",
				],
			],
		],
		'7' => [
			'label' => 'Texte Topbar',
			'description' => "Texte affiché dans la barre supérieure du site (une seule topbar active est affichée). Renseignez le texte et éventuellement une icône.",
			'fields' => ['titre', 'icone', 'etat'],
			'options' => [],
			'labels' => ['titre' => 'Texte de la topbar', 'icone' => 'Icône FontAwesome (optionnelle)'],
			'primary' => 'settings',
			'manage' => null,
			'extras' => [],
			'show_settings' => true,
			'lock_type' => true,
			'content' => $content_none,
		],
		'8' => [
			'label' => 'Texte Ticker',
			'description' => "Bandeau défilant d'actualités. Les messages (texte, icône, lien) se gèrent depuis « Gérer le contenu ». Le bloc s'affiche dès qu'il est actif.",
			'fields' => ['etat'],
			'options' => ['bg', 'bg_image', 'padding', 'mobile_hidden', 'desktop_hidden'],
			'labels' => [],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-pencil', 'label' => 'Gérer les messages du bandeau'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => true,
			'content' => [
				'fields' => [
					'images' => $content_no_images,
					'titre' => true,
					'contenu' => false,
					'lien' => true,
					'titre_bouton' => false,
					'icone' => true,
					'ordre' => true,
				],
				'table_title' => 'Message',
				'labels' => [
					'titre' => 'Texte du message',
					'lien' => 'Lien (optionnel)',
					'icone' => 'Icône FontAwesome (optionnelle)',
				],
				'placeholders' => [
					'titre' => 'Ex: Livraison offerte dès 100 DT',
					'lien' => 'boutique',
					'icone' => 'fa-solid fa-truck-fast',
				],
				'help' => [
					'titre' => 'Affiché dans le bandeau défilant.',
					'lien' => 'Ouvre ce lien au clic sur le message.',
					'icone' => 'Affichée avant le texte.',
				],
			],
		],
		'9' => [
			'label' => 'Icônes Confiance (Trust)',
			'description' => "Bandeau de réassurance : chaque élément associe une icône, un titre et une courte description. Gérez les éléments depuis « Gérer le contenu ».",
			'fields' => ['etat'],
			'options' => ['bg', 'bg_image', 'padding', 'mobile_hidden', 'desktop_hidden'],
			'labels' => [],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-cog', 'label' => 'Gérer les éléments de réassurance'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => true,
			'content' => [
				'fields' => [
					'images' => $content_no_images,
					'titre' => true,
					'contenu' => true,
					'lien' => false,
					'titre_bouton' => false,
					'icone' => true,
					'ordre' => true,
				],
				'table_title' => 'Élément',
				'labels' => [
					'titre' => 'Titre',
					'contenu' => 'Description courte',
					'icone' => "Icône (classe FontAwesome ou clé : truck, shield, refresh, credit-card, phone)",
				],
				'placeholders' => [
					'titre' => 'Ex: Livraison rapide',
					'contenu' => 'Ex: Offerte dès 200 DT',
					'icone' => 'fa-solid fa-truck',
				],
				'help' => [
					'titre' => 'Affiché en gras dans le bandeau.',
					'contenu' => 'Texte secondaire affiché sous le titre.',
					'icone' => "Vous pouvez utiliser une classe FontAwesome (ex: fa-solid fa-truck) ou une clé prédéfinie : truck, shield, refresh, credit-card, phone.",
				],
			],
		],
		'10' => [
			'label' => 'Grille Catégories',
			'description' => "Grille de raccourcis catégories. Chaque élément comporte un nom, une icône et un lien, à gérer depuis « Gérer le contenu ».",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'card_style', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section'],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-cog', 'label' => 'Gérer les catégories'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => [
				'fields' => [
					'images' => $content_no_images,
					'titre' => true,
					'contenu' => false,
					'lien' => true,
					'titre_bouton' => false,
					'icone' => true,
					'ordre' => true,
				],
				'table_title' => 'Catégorie',
				'labels' => [
					'titre' => 'Nom de la catégorie',
					'lien' => 'Lien de destination',
					'icone' => 'Icône FontAwesome',
				],
				'placeholders' => [
					'titre' => 'Ex: Téléviseurs',
					'lien' => 'categorie.php?link=televiseurs',
					'icone' => 'fa-solid fa-tv',
				],
				'help' => [
					'titre' => 'Affiché sous l’icône.',
					'lien' => 'Lien ouvert au clic.',
					'icone' => 'Icône affichée dans la carte catégorie.',
				],
			],
		],
		'11' => [
			'label' => 'Témoignages clients',
			'description' => "Affiche les avis clients de type « Avis texte » (actifs et avec consentement). Les avis se gèrent dans « Témoignages & avis clients ».",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'card_style', 'columns', 'limit', 'layout', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section'],
			'primary' => 'manage',
			'manage' => ['route' => 'temoignages', 'icon' => 'fa-comments', 'label' => 'Gérer les témoignages'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => $content_none,
		],
		'12' => [
			'label' => 'Avis WhatsApp',
			'description' => "Affiche les avis clients de type « Capture WhatsApp » (actifs et avec consentement). Les avis se gèrent dans « Témoignages & avis clients ».",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'columns', 'limit', 'layout', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section'],
			'primary' => 'manage',
			'manage' => ['route' => 'temoignages', 'icon' => 'fa-whatsapp', 'label' => 'Gérer les avis WhatsApp'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => $content_none,
		],
		'13' => [
			'label' => 'FAQ accordéon',
			'description' => "FAQ en accordéon : le titre du bloc ci-dessous, puis chaque question/réponse se gère depuis « Gérer les questions & réponses » (question = titre, réponse = contenu, icône optionnelle).",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section FAQ'],
			'help' => ['titre' => "Affiché au-dessus de l'accordéon si « Affichage titre » est activé."],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-question-circle', 'label' => 'Gérer les questions & réponses'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => [
				'fields' => [
					'images' => $content_no_images,
					'titre' => true,
					'contenu' => true,
					'lien' => false,
					'titre_bouton' => false,
					'icone' => true,
					'ordre' => true,
				],
				'table_title' => 'Question',
				'table_contenu' => 'Réponse',
				'labels' => [
					'titre' => 'Question',
					'contenu' => 'Réponse',
					'icone' => 'Icône (optionnelle)',
				],
				'placeholders' => [
					'titre' => 'Ex: Comment passer commande ?',
					'contenu' => 'Détaillez la réponse ici...',
					'icone' => 'fa-solid fa-bag-shopping',
				],
				'help' => [
					'titre' => "Affichée comme intitulé de l'accordéon FAQ.",
					'contenu' => 'Les retours à la ligne sont conservés à l’affichage.',
					'icone' => 'Icône FontAwesome affichée avant la question (optionnelle).',
				],
				'contenu_input' => 'textarea',
				'contenu_rows' => 4,
			],
		],
		'14' => [
			'label' => 'Produits en onglets',
			'description' => "Sélection automatique de produits répartis en onglets (Nouveautés, Promotions, etc.). Le titre est toujours affiché ; choisissez les onglets, le nombre de produits et la grille.",
			'fields' => ['titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'card_style', 'badge_anim', 'columns', 'limit', 'layout', 'gap', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section (toujours affiché)'],
			'primary' => 'settings',
			'manage' => null,
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => $content_none,
		],
		'15' => [
			'label' => 'Bento éditorial',
			'description' => "Mosaïque éditoriale de cartes illustrées. Ajoutez les cartes (image, titre, sur-titre, icône, lien) depuis « Gérer les cartes ».",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'limit', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section'],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-th-large', 'label' => 'Gérer les cartes'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => [
				'fields' => [
					'images' => $content_logo,
					'titre' => true,
					'contenu' => true,
					'lien' => true,
					'titre_bouton' => true,
					'icone' => true,
					'ordre' => true,
				],
				'table_title' => 'Carte',
				'table_contenu' => 'Sur-titre',
				'labels' => [
					'titre' => 'Titre de la carte',
					'contenu' => 'Sur-titre / Kicker (optionnel)',
					'lien' => 'Lien de destination',
					'titre_bouton' => 'Flèche / bouton (optionnel)',
					'icone' => 'Icône du sur-titre (optionnelle)',
					'image_desktop' => 'Image de la carte',
					'image_path' => "Chemin relatif de l'image",
				],
				'placeholders' => [
					'titre' => 'Ex: Smartphones',
					'contenu' => 'Ex: Les modèles du moment',
					'lien' => 'boutique',
					'titre_bouton' => 'Ex: Découvrir',
					'icone' => 'fa-solid fa-mobile-screen',
				],
				'help' => [
					'titre' => 'Affiché en grand sur la carte.',
					'contenu' => 'Petit texte affiché au-dessus du titre.',
					'lien' => 'Lien ouvert au clic sur la carte.',
					'titre_bouton' => "Si ce champ est renseigné, une flèche s'affiche sur la carte.",
					'icone' => 'Affichée à côté du sur-titre.',
				],
				'contenu_input' => 'text',
				'image_hint' => [
					'desktop' => 'Format paysage recommandé (ex. 800 × 600 px)',
					'tablet' => '',
					'mobile' => '',
					'note' => "L'image remplit la carte ; un visuel de bonne qualité est recommandé.",
				],
			],
		],
		'16' => [
			'label' => 'Chiffres clés',
			'description' => "Bandeau de statistiques (chiffres animés). Chaque élément associe une valeur, un libellé et une icône, à gérer depuis « Gérer les chiffres ».",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_size', 'subtitle', 'header_style', 'card_style', 'columns', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section'],
			'primary' => 'manage',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-bar-chart', 'label' => 'Gérer les chiffres'],
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => [
				'fields' => [
					'images' => $content_no_images,
					'titre' => true,
					'contenu' => true,
					'lien' => false,
					'titre_bouton' => false,
					'icone' => true,
					'ordre' => true,
				],
				'table_title' => 'Valeur',
				'table_contenu' => 'Libellé',
				'labels' => [
					'titre' => 'Valeur',
					'contenu' => 'Libellé',
					'icone' => 'Icône FontAwesome (optionnelle)',
				],
				'placeholders' => [
					'titre' => 'Ex: 12 000, 4,9/5, 24h',
					'contenu' => 'Ex: Clients satisfaits',
					'icone' => 'fa-solid fa-users',
				],
				'help' => [
					'titre' => "Les valeurs numériques sont animées à l'affichage.",
					'contenu' => 'Texte affiché sous la valeur.',
					'icone' => 'Icône affichée au-dessus de la valeur.',
				],
				'contenu_input' => 'text',
			],
		],
		'17' => [
			'label' => 'Marques',
			'description' => "Grille ou carrousel de logos de marques. Par défaut, les marques actives du catalogue sont utilisées ; vous pouvez aussi définir des logos manuels depuis « Gérer les logos manuels ».",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'limit', 'layout', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => 'Titre de la section'],
			'primary' => 'settings',
			'manage' => ['route' => 'addSectionContent', 'icon' => 'fa-image', 'label' => 'Gérer les logos manuels'],
			'extras' => [
				['route' => 'marques', 'icon' => 'fa-tags', 'label' => 'Gérer les marques du catalogue'],
			],
			'show_settings' => true,
			'lock_type' => false,
			'content' => [
				'fields' => [
					'images' => $content_logo,
					'titre' => true,
					'contenu' => false,
					'lien' => true,
					'titre_bouton' => false,
					'icone' => false,
					'ordre' => true,
				],
				'table_title' => 'Marque',
				'labels' => [
					'titre' => 'Nom de la marque',
					'lien' => 'Lien (optionnel)',
					'image_desktop' => 'Logo de la marque',
					'image_path' => 'Chemin relatif du logo',
				],
				'placeholders' => [
					'titre' => 'Ex: Samsung',
					'lien' => 'marque.php?link=samsung',
				],
				'help' => [
					'titre' => 'Utilisé comme texte alternatif du logo.',
					'lien' => 'Lien ouvert au clic sur le logo.',
					'image_desktop' => 'Logo affiché dans la grille ou le carrousel des marques.',
				],
				'image_hint' => [
					'desktop' => 'Logo sur fond transparent ou blanc (ex. 400 × 200 px)',
					'tablet' => '',
					'mobile' => '',
					'note' => '',
				],
			],
		],
		'18' => [
			'label' => 'Compte à rebours',
			'description' => "Bandeau d'offre limitée avec compte à rebours. Renseignez la date de fin et les textes dans les options du bloc ; le bloc reste masqué si la date est vide ou dépassée.",
			'fields' => ['titre', 'badge_titre', 'affichage_accueil', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'badge_anim', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => ['titre' => "Titre de l'offre", 'badge_titre' => "Badge / sur-titre (défaut : Offre limitée)"],
			'primary' => 'settings',
			'manage' => null,
			'extras' => [],
			'show_settings' => true,
			'lock_type' => false,
			'content' => $content_none,
		],
		'19' => [
			'label' => 'Diagnostic / Besoins client',
			'description' => "Questionnaire interactif pas à pas affiché à l'emplacement choisi sur la page d'accueil (actif uniquement quand le module « Diagnostic / demande de devis » est activé). Permet au client d'exprimer ses besoins et d'envoyer sa demande.",
			'fields' => ['titre', 'affichage_titre', 'affichage_accueil', 'icone', 'badge_titre', 'etat'],
			'options' => ['bg', 'bg_image', 'padding', 'title_align', 'title_size', 'subtitle', 'header_style', 'badge_anim', 'anim', 'mobile_hidden', 'desktop_hidden'],
			'labels' => [
				'titre' => 'Titre de la section',
				'badge_titre' => 'Texte du badge (ex: Conseil gratuit)',
				'icone' => 'Icône du badge (optionnelle)',
			],
			'primary' => 'manage',
			'manage' => ['route' => 'diagnostic_etapes', 'icon' => 'fa-sliders', 'label' => 'Configurer les questions'],
			'extras' => [
				['route' => 'diagnostic_demandes', 'icon' => 'fa-inbox', 'label' => 'Voir les demandes reçues'],
			],
			'show_settings' => true,
			'lock_type' => false,
			'content' => $content_none,
		],
	];

	return $defs;
}

function bloc_ensure_diagnostic_section()
{
	static $done = false;
	if ($done) {
		return;
	}
	$done = true;
	$chk = @executeRequete("SELECT `id` FROM `liste_sections` WHERE `id` = 19 LIMIT 1");
	if ($chk && mysqli_num_rows($chk) === 0) {
		@executeRequete("INSERT INTO `liste_sections` (`id`, `titre`, `etat`) VALUES (19, 'Diagnostic / Besoins client', '1')");
	}
}

function bloc_type_config($typeId)
{
	$defs = bloc_type_definitions();
	$key = (string) intval($typeId);
	if (isset($defs[$key])) {
		return $defs[$key];
	}
	return bloc_type_default_config();
}

function bloc_type_content_config($typeId)
{
	$typeCfg = bloc_type_config($typeId);
	$contentCfg = isset($typeCfg['content']) && is_array($typeCfg['content']) ? $typeCfg['content'] : [];
	$default = bloc_content_default_config();
	$merged = array_replace_recursive($default, $contentCfg);
	if (empty($merged['enabled'])) {
		$merged['enabled'] = false;
	}
	return $merged;
}

function bloc_type_js_map()
{
	$map = [];
	foreach (bloc_type_definitions() as $id => $cfg) {
		$map[(string) $id] = [
			'label' => $cfg['label'],
			'description' => $cfg['description'],
			'fields' => $cfg['fields'],
			'options' => $cfg['options'],
			'labels' => isset($cfg['labels']) ? $cfg['labels'] : [],
			'help' => isset($cfg['help']) ? $cfg['help'] : [],
		];
	}
	$fallback = bloc_type_default_config();
	$map['__default'] = [
		'label' => $fallback['label'],
		'description' => $fallback['description'],
		'fields' => $fallback['fields'],
		'options' => $fallback['options'],
		'labels' => [],
		'help' => [],
	];
	return $map;
}

function bloc_type_admin_url($route, $blocId = 0)
{
	$needsId = in_array($route, ['mbloc_accueil', 'addSectionContent', 'addproduits'], true);
	return 'index.php?r=' . $route . ($needsId ? '&id=' . intval($blocId) : '');
}

function bloc_type_admin_links($typeId, $blocId = 0)
{
	$cfg = bloc_type_config($typeId);
	$links = [];
	if (!empty($cfg['manage']['route'])) {
		$label = isset($cfg['manage']['label']) ? $cfg['manage']['label'] : '';
		if ($cfg['manage']['route'] === 'addSectionContent' && intval($blocId) > 0) {
			$countRes = executeRequete("SELECT COUNT(*) AS n FROM `liste_section_content` WHERE `idbloc` = '" . intval($blocId) . "'");
			$countRow = $countRes ? mysqli_fetch_assoc($countRes) : null;
			if ($countRow) {
				$label .= ' (' . intval($countRow['n']) . ')';
			}
		}
		$links[] = [
			'url' => bloc_type_admin_url($cfg['manage']['route'], $blocId),
			'icon' => isset($cfg['manage']['icon']) ? $cfg['manage']['icon'] : 'fa-cog',
			'label' => $label,
		];
	}
	if (!empty($cfg['extras']) && is_array($cfg['extras'])) {
		foreach ($cfg['extras'] as $extra) {
			if (empty($extra['route'])) continue;
			$links[] = [
				'url' => bloc_type_admin_url($extra['route'], $blocId),
				'icon' => isset($extra['icon']) ? $extra['icon'] : 'fa-cog',
				'label' => isset($extra['label']) ? $extra['label'] : '',
			];
		}
	}
	return $links;
}

function section_content_next_ordre($idbloc)
{
	$idbloc = intval($idbloc);
	$res = executeRequete("SELECT COALESCE(MAX(`ordre`), 0) AS m FROM `liste_section_content` WHERE `idbloc` = '" . $idbloc . "'");
	$row = $res ? mysqli_fetch_assoc($res) : null;
	return intval($row && isset($row['m']) ? $row['m'] : 0) + 1;
}

/**
 * Enregistre un fichier image uploadé dans media/site/ (WebP si possible).
 *
 * @param array|null $file   Entrée de $_FILES.
 * @param string     $prefix Préfixe du nom de fichier (ex. "47-bloc", "12-sc").
 * @return string Nom du fichier enregistré, ou '' si aucun upload valide.
 */
function bloc_store_image_upload($file, $prefix)
{
	if (!is_array($file) || empty($file['tmp_name']) || !isset($file['error']) || intval($file['error']) !== UPLOAD_ERR_OK) {
		return '';
	}
	if (!is_uploaded_file($file['tmp_name'])) {
		return '';
	}
	$info = @getimagesize($file['tmp_name']);
	if (!$info || empty($info['mime'])) {
		return '';
	}
	$allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
	if (!in_array($info['mime'], $allowed, true)) {
		return '';
	}
	$orig = pathinfo((string) ($file['name'] ?? 'image'), PATHINFO_FILENAME);
	$orig = preg_replace('/[^A-Za-z0-9\-]/', '', (string) $orig);
	if ($orig === '') {
		$orig = 'image';
	}
	$prefix = preg_replace('/[^A-Za-z0-9\-]/', '', (string) $prefix);
	if ($prefix === '') {
		$prefix = 'image';
	}
	$base_name = $prefix . '-' . time() . '-' . $orig;
	$dest_base = "../media/site/" . $base_name;
	$webp_name = convertAndSaveWebP($file['tmp_name'], $dest_base);
	if ($webp_name) {
		return $webp_name;
	}
	$ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
	if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
		return '';
	}
	$destination = $base_name . '.' . $ext;
	if (@copy($file['tmp_name'], "../media/site/" . $destination)) {
		return $destination;
	}
	return '';
}

?>