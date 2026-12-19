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

?>