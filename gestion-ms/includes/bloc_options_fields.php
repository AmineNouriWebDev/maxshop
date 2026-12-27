<?php
/**
 * Champs « Options d'affichage » d'un bloc d'accueil.
 *
 * Variables attendues :
 *   $bloc_id (int) — 0 pour un nouveau bloc.
 *
 * Les fonctions bloc_options() / bloc_options_defaults() / bloc_type_config()
 * sont fournies par fction_bloc_accueil.php (chargé par les routes
 * nbloc_accueil/mbloc_accueil).
 */
$bloc_id = isset($bloc_id) ? intval($bloc_id) : 0;
$opt = $bloc_id > 0 ? bloc_options($bloc_id) : bloc_options_defaults();
$opt_type = $bloc_id > 0 ? (string) typeSectionBloc($bloc_id) : '';
$opt_type_cfg = ($opt_type !== '' && $opt_type !== '0') ? bloc_type_config($opt_type) : ['options' => []];
$opt_allowed = isset($opt_type_cfg['options']) ? $opt_type_cfg['options'] : [];
$opt_extra_types = ['6', '13', '14', '15', '16', '17', '18', '19'];
$opt_extra_initial = in_array($opt_type, $opt_extra_types, true);
$opt_content_url = ($bloc_id > 0 && isset($opt_type_cfg['manage']['route']) && $opt_type_cfg['manage']['route'] === 'addSectionContent')
    ? bloc_type_admin_url('addSectionContent', $bloc_id)
    : '';
$opt_style = function ($keys) use ($opt_allowed) {
    foreach ((array) $keys as $k) {
        if (in_array($k, $opt_allowed, true)) {
            return '';
        }
    }
    return ' style="display:none;"';
};
$opt_extra_style = function ($types) use ($opt_type) {
    $types = array_map('strval', (array) $types);
    return in_array($opt_type, $types, true) ? '' : ' style="display:none;"';
};
?>
<div id="bloc-options-section"<?php echo ($opt_allowed || $opt_extra_initial) ? '' : ' style="display:none;"'; ?>>
  <details class="acc-block" id="acc-options-generic">
    <summary>Options d'affichage</summary>
    <div id="bloc-options-generic"<?php echo $opt_allowed ? '' : ' style="display:none;"'; ?>>
    <hr class="border-primary">
    <div class="admin-card-title mt-6 mb-4 text-lg">Options d'affichage</div>
    <p class="text-muted" style="font-size:.8125rem; margin-top:-.5rem;">
      Ces réglages s'appliquent au bloc sur la page d'accueil. Les champs inutiles pour le type sélectionné sont masqués.
    </p>

    <div class="row">
      <div class="col-md-3 bloc-opt-generic" data-bloc-options="bg"<?php echo $opt_style('bg'); ?>>
        <div class="admin-form-group">
          <label>Fond du bloc</label>
          <select name="opt_bg" class="admin-input">
            <option value="default" <?php if ($opt['bg'] === 'default') echo 'selected'; ?>>Par défaut (alternance)</option>
            <option value="alt" <?php if ($opt['bg'] === 'alt') echo 'selected'; ?>>Gris clair</option>
            <option value="soft" <?php if ($opt['bg'] === 'soft') echo 'selected'; ?>>Teinte de la couleur principale</option>
            <option value="dark" <?php if ($opt['bg'] === 'dark') echo 'selected'; ?>>Sombre</option>
            <option value="primary" <?php if ($opt['bg'] === 'primary') echo 'selected'; ?>>Couleur principale</option>
            <option value="image" <?php if ($opt['bg'] === 'image') echo 'selected'; ?>>Image de fond</option>
          </select>
        </div>
      </div>
      <div class="col-md-3 bloc-opt-generic" data-bloc-options="bg_image"<?php echo $opt_style('bg_image'); ?>>
        <div class="admin-form-group">
          <label>Image de fond <small style="color:var(--color-text-muted);">(si « Image »)</small></label>
          <input type="text" name="opt_bg_image" value="<?php echo htmlspecialchars($opt['bg_image']); ?>" class="admin-input" placeholder="ex: banniere.webp">
          <small class="form-text text-muted">Fichier présent dans media/site/.</small>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="padding"<?php echo $opt_style('padding'); ?>>
        <div class="admin-form-group">
          <label>Espacement du bloc</label>
          <select name="opt_padding" class="admin-input">
            <option value="none" <?php if ($opt['padding'] === 'none') echo 'selected'; ?>>Aucun (collé)</option>
            <option value="xs" <?php if ($opt['padding'] === 'xs') echo 'selected'; ?>>Très serré</option>
            <option value="sm" <?php if ($opt['padding'] === 'sm') echo 'selected'; ?>>Petit</option>
            <option value="md" <?php if ($opt['padding'] === 'md') echo 'selected'; ?>>Normal (rythme du thème)</option>
            <option value="lg" <?php if ($opt['padding'] === 'lg') echo 'selected'; ?>>Grand</option>
          </select>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="title_align"<?php echo $opt_style('title_align'); ?>>
        <div class="admin-form-group">
          <label>Alignement du titre</label>
          <select name="opt_title_align" class="admin-input">
            <option value="left" <?php if ($opt['title_align'] === 'left') echo 'selected'; ?>>Aligné à gauche</option>
            <option value="center" <?php if ($opt['title_align'] === 'center') echo 'selected'; ?>>Centré</option>
          </select>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="title_size"<?php echo $opt_style('title_size'); ?>>
        <div class="admin-form-group">
          <label>Taille du titre</label>
          <select name="opt_title_size" class="admin-input">
            <option value="sm" <?php if ($opt['title_size'] === 'sm') echo 'selected'; ?>>Petite</option>
            <option value="md" <?php if ($opt['title_size'] === 'md') echo 'selected'; ?>>Normale</option>
            <option value="lg" <?php if ($opt['title_size'] === 'lg') echo 'selected'; ?>>Grande</option>
          </select>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="columns"<?php echo $opt_style('columns'); ?>>
        <div class="admin-form-group">
          <label>Colonnes</label>
          <select name="opt_columns" class="admin-input">
            <?php foreach ([1, 2, 3, 4] as $col): ?>
              <option value="<?php echo $col; ?>" <?php if (intval($opt['columns']) === $col) echo 'selected'; ?>><?php echo $col; ?></option>
            <?php endforeach; ?>
          </select>
          <small class="form-text text-muted">Onglets produits, chiffres clés, témoignages.</small>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="limit"<?php echo $opt_style('limit'); ?>>
        <div class="admin-form-group">
          <label>Limite d'éléments</label>
          <input type="number" min="0" max="48" name="opt_limit" value="<?php echo intval($opt['limit']); ?>" class="admin-input">
          <small class="form-text text-muted">0 = tout afficher (ou valeur par défaut du bloc).</small>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="layout"<?php echo $opt_style('layout'); ?>>
        <div class="admin-form-group">
          <label>Disposition</label>
          <select name="opt_layout" class="admin-input">
            <option value="grid" <?php if ($opt['layout'] === 'grid') echo 'selected'; ?>>Grille classique</option>
            <option value="carousel" <?php if ($opt['layout'] === 'carousel') echo 'selected'; ?>>Carrousel horizontal</option>
            <option value="list" <?php if ($opt['layout'] === 'list') echo 'selected'; ?>>Liste (2 colonnes)</option>
            <option value="compact" <?php if ($opt['layout'] === 'compact') echo 'selected'; ?>>Grille compacte</option>
            <option value="spotlight" <?php if ($opt['layout'] === 'spotlight') echo 'selected'; ?>>Vitrine (1er en avant)</option>
          </select>
          <small class="form-text text-muted">Produits, onglets, marques et témoignages (carrousel).</small>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="gap"<?php echo $opt_style('gap'); ?>>
        <div class="admin-form-group">
          <label>Espacement des cartes</label>
          <select name="opt_gap" class="admin-input">
            <option value="sm" <?php if ($opt['gap'] === 'sm') echo 'selected'; ?>>Serré</option>
            <option value="md" <?php if ($opt['gap'] === 'md') echo 'selected'; ?>>Normal</option>
            <option value="lg" <?php if ($opt['gap'] === 'lg') echo 'selected'; ?>>Confortable</option>
          </select>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="anim"<?php echo $opt_style('anim'); ?>>
        <div class="admin-form-group">
          <label>Animation d'apparition</label>
          <select name="opt_anim" class="admin-input">
            <option value="inherit" <?php if ($opt['anim'] === 'inherit') echo 'selected'; ?>>Héritée du thème</option>
            <option value="slide" <?php if ($opt['anim'] === 'slide') echo 'selected'; ?>>Glissement</option>
            <option value="fade" <?php if ($opt['anim'] === 'fade') echo 'selected'; ?>>Fondu</option>
            <option value="zoom" <?php if ($opt['anim'] === 'zoom') echo 'selected'; ?>>Zoom doux</option>
            <option value="none" <?php if ($opt['anim'] === 'none') echo 'selected'; ?>>Aucune</option>
          </select>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="mobile_hidden desktop_hidden"<?php echo $opt_style(['mobile_hidden', 'desktop_hidden']); ?>>
        <div class="admin-form-group">
          <label>Visibilité</label>
          <label class="d-block" style="font-weight:400; cursor:pointer;">
            <input type="checkbox" name="opt_mobile_hidden" value="1" <?php if ($opt['mobile_hidden'] === '1') echo 'checked'; ?>>
            Masquer sur mobile
          </label>
          <label class="d-block" style="font-weight:400; cursor:pointer;">
            <input type="checkbox" name="opt_desktop_hidden" value="1" <?php if ($opt['desktop_hidden'] === '1') echo 'checked'; ?>>
            Masquer sur ordinateur
          </label>
          <small class="form-text" style="color:#dc2626;">Si les deux cases sont cochées, le bloc ne s’affichera nulle part sur le site.</small>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-4 bloc-opt-generic" data-bloc-options="subtitle"<?php echo $opt_style('subtitle'); ?>>
        <div class="admin-form-group">
          <label>Sous-titre / Accroche <small style="color:var(--color-text-muted);">(optionnel)</small></label>
          <input type="text" name="opt_subtitle" value="<?php echo htmlspecialchars((string) $opt['subtitle']); ?>" class="admin-input" placeholder="Ex: Des offres sélectionnées chaque semaine pour vous">
        </div>
      </div>
      <div class="col-md-3 bloc-opt-generic" data-bloc-options="header_style"<?php echo $opt_style('header_style'); ?>>
        <div class="admin-form-group">
          <label>Style de l'en-tête</label>
          <select name="opt_header_style" class="admin-input">
            <option value="modern" <?php if ($opt['header_style'] === 'modern') echo 'selected'; ?>>Moderne (dégradé + barre animée)</option>
            <option value="editorial" <?php if ($opt['header_style'] === 'editorial') echo 'selected'; ?>>Éditorial (grand titre expressif)</option>
            <option value="pill" <?php if ($opt['header_style'] === 'pill') echo 'selected'; ?>>Capsule (encadré lumineux)</option>
            <option value="minimal" <?php if ($opt['header_style'] === 'minimal') echo 'selected'; ?>>Épuré</option>
          </select>
        </div>
      </div>
      <div class="col-md-3 bloc-opt-generic" data-bloc-options="card_style"<?php echo $opt_style('card_style'); ?>>
        <div class="admin-form-group">
          <label>Style des cartes</label>
          <select name="opt_card_style" class="admin-input">
            <option value="elevated" <?php if ($opt['card_style'] === 'elevated') echo 'selected'; ?>>Élevé (ombre douce + lueur)</option>
            <option value="glass" <?php if ($opt['card_style'] === 'glass') echo 'selected'; ?>>Verre dépoli (Glassmorphism)</option>
            <option value="bordered" <?php if ($opt['card_style'] === 'bordered') echo 'selected'; ?>>Bordure lumineuse au survol</option>
            <option value="spotlight" <?php if ($opt['card_style'] === 'spotlight') echo 'selected'; ?>>Projecteur subtil</option>
          </select>
        </div>
      </div>
      <div class="col-md-2 bloc-opt-generic" data-bloc-options="badge_anim"<?php echo $opt_style('badge_anim'); ?>>
        <div class="admin-form-group">
          <label>Animation des étiquettes</label>
          <select name="opt_badge_anim" class="admin-input">
            <option value="shimmer" <?php if ($opt['badge_anim'] === 'shimmer') echo 'selected'; ?>>Reflet brillant</option>
            <option value="pulse" <?php if ($opt['badge_anim'] === 'pulse') echo 'selected'; ?>>Pulsation Live</option>
            <option value="float" <?php if ($opt['badge_anim'] === 'float') echo 'selected'; ?>>Flottement doux</option>
            <option value="static" <?php if ($opt['badge_anim'] === 'static') echo 'selected'; ?>>Statique</option>
          </select>
        </div>
      </div>
    </div>
  </div>
  </details>

  <details class="acc-block" id="acc-options-extra">
    <summary>Options spécifiques au type de bloc</summary>
  <div id="bloc-options-extra"<?php echo $opt_extra_initial ? '' : ' style="display:none;"'; ?>>
    <hr class="border-primary">
    <div class="admin-card-title mt-6 mb-2 text-lg">Options spécifiques au type de bloc</div>
    <p class="text-muted" style="font-size:.8125rem; margin-top:-.5rem;">
      Ces champs ne s'affichent que pour le type de bloc sélectionné.
    </p>

    <!-- Bannière (type 6) -->
    <div class="row bloc-opt-extra" data-opt-types="6"<?php echo $opt_extra_style('6'); ?>>
      <div class="col-md-4">
        <div class="admin-form-group">
          <label>Espacement entre bannières (desktop)</label>
          <select name="opt_banner_gap" class="admin-input">
            <option value="serre" <?php if ($opt['banner_gap'] === 'serre') echo 'selected'; ?>>Serré (rapproché)</option>
            <option value="normal" <?php if ($opt['banner_gap'] === 'normal') echo 'selected'; ?>>Normal</option>
            <option value="large" <?php if ($opt['banner_gap'] === 'large') echo 'selected'; ?>>Large</option>
          </select>
        </div>
      </div>
      <div class="col-md-4">
        <div class="admin-form-group">
          <label>Ratio des bannières</label>
          <select name="opt_banner_ratio" class="admin-input">
            <option value="auto" <?php if ($opt['banner_ratio'] === 'auto') echo 'selected'; ?>>Automatique (hauteurs actuelles)</option>
            <option value="16/9" <?php if ($opt['banner_ratio'] === '16/9') echo 'selected'; ?>>16/9 — Cinéma</option>
            <option value="4/3" <?php if ($opt['banner_ratio'] === '4/3') echo 'selected'; ?>>4/3 — Classique</option>
            <option value="1/1" <?php if ($opt['banner_ratio'] === '1/1') echo 'selected'; ?>>1/1 — Carré</option>
          </select>
        </div>
      </div>
      <div class="col-md-4">
        <div class="admin-form-group">
          <label>Colonnes sur desktop</label>
          <select name="opt_banner_cols" class="admin-input">
            <option value="0" <?php if ((int) $opt['banner_cols'] === 0) echo 'selected'; ?>>Hérité du champ Nombre d'éléments par ligne</option>
            <option value="2" <?php if ((int) $opt['banner_cols'] === 2) echo 'selected'; ?>>2 colonnes</option>
            <option value="3" <?php if ((int) $opt['banner_cols'] === 3) echo 'selected'; ?>>3 colonnes</option>
            <option value="4" <?php if ((int) $opt['banner_cols'] === 4) echo 'selected'; ?>>4 colonnes</option>
          </select>
          <small class="form-text text-muted">Mobile : toujours 2 par rangée.</small>
        </div>
      </div>
      <div class="col-md-6">
        <div class="admin-form-group">
          <label>Position des textes et du bouton</label>
          <select name="opt_banner_text_pos" class="admin-input">
            <option value="overlay" <?php if ($opt['banner_text_pos'] === 'overlay') echo 'selected'; ?>>Sur l’image au survol (ruban + bouton)</option>
            <option value="overlay_always" <?php if ($opt['banner_text_pos'] === 'overlay_always') echo 'selected'; ?>>Toujours visibles sur l’image (dégradé bas)</option>
            <option value="below" <?php if ($opt['banner_text_pos'] === 'below') echo 'selected'; ?>>Sous l’image (titre, texte, bouton)</option>
          </select>
        </div>
      </div>
      <div class="col-md-6">
        <div class="admin-form-group">
          <label class="d-block" style="font-weight:400; cursor:pointer; margin-top:1.65rem;">
            <input type="checkbox" name="opt_banner_show_text" value="1" <?php if ($opt['banner_show_text'] === '1') echo 'checked'; ?>>
            Afficher le texte descriptif (champ « Texte descriptif » de chaque bannière)
          </label>
          <label class="d-block" style="font-weight:400; cursor:pointer;">
            <input type="checkbox" name="opt_banner_show_btn" value="1" <?php if ($opt['banner_show_btn'] === '1') echo 'checked'; ?>>
            Afficher le bouton (si un lien est défini)
          </label>
          <small class="form-text text-muted">
            Titre, texte, bouton et lien de chaque bannière se saisissent dans
            <?php if ($opt_content_url): ?><a href="<?php echo htmlspecialchars($opt_content_url); ?>" style="color:var(--color-primary); text-decoration:underline;">« Gérer les bannières »</a><?php else: ?>« Gérer les bannières »<?php endif; ?>.
          </small>
        </div>
      </div>
      <div class="col-md-6">
        <div class="admin-form-group">
          <label>Style au survol — titre et bouton (mode « sur l’image au survol »)</label>
          <select name="opt_banner_hover" class="admin-input">
            <option value="ruban" <?php if ($opt['banner_hover'] === 'ruban') echo 'selected'; ?>>Ruban — étiquette qui coulisse en haut + bouton au survol</option>
            <option value="fondu" <?php if ($opt['banner_hover'] === 'fondu') echo 'selected'; ?>>Fondu bas — panneau qui monte en bas de l’image</option>
            <option value="centre" <?php if ($opt['banner_hover'] === 'centre') echo 'selected'; ?>>Centré — titre et bouton au centre sur voile</option>
            <option value="zoom" <?php if ($opt['banner_hover'] === 'zoom') echo 'selected'; ?>>Zoom latéral — l’image zoome, le texte glisse depuis la gauche</option>
            <option value="carte" <?php if ($opt['banner_hover'] === 'carte') echo 'selected'; ?>>Carte vitrée — petite carte translucide en bas à gauche</option>
          </select>
          <small class="form-text text-muted">Visible uniquement avec « Sur l’image au survol » ci-dessus. L’image zoome légèrement dans les styles fondu, centré et zoom.</small>
        </div>
      </div>
    </div>

    <!-- FAQ -->
    <div class="row bloc-opt-extra" data-opt-types="13"<?php echo $opt_extra_style('13'); ?>>
      <div class="col-md-6">
        <div class="admin-form-group">
          <label class="d-block" style="font-weight:400; cursor:pointer;">
            <input type="checkbox" name="opt_faq_open" value="1" <?php if ($opt['faq_open'] === '1') echo 'checked'; ?>>
            Ouvrir la première question par défaut
          </label>
          <small class="form-text text-muted">
            Les questions et réponses se gèrent dans
            <?php if ($opt_content_url): ?><a href="<?php echo htmlspecialchars($opt_content_url); ?>" style="color:var(--color-primary); text-decoration:underline;">« Gérer les questions &amp; réponses »</a><?php else: ?>« Gérer les questions &amp; réponses »<?php endif; ?>.
          </small>
        </div>
      </div>
    </div>

    <!-- Produits en onglets -->
    <div class="row bloc-opt-extra" data-opt-types="14"<?php echo $opt_extra_style('14'); ?>>
      <div class="col-md-8">
        <div class="admin-form-group">
          <label>Onglets à afficher</label>
          <?php
          $tabs_actifs = array_filter(explode(',', (string) $opt['tabs']));
          $tabs_dispo = [
              'recent'   => 'Nouveautés',
              'best'     => 'Mieux notés',
              'promo'    => 'Promotions',
              'featured' => 'Coups de cœur',
              'random'   => 'Sélection aléatoire',
          ];
          foreach ($tabs_dispo as $code => $label):
          ?>
            <label class="d-inline-block mr-3" style="font-weight:400; cursor:pointer; margin-right:1rem;">
              <input type="checkbox" name="opt_tabs[]" value="<?php echo $code; ?>" <?php if (in_array($code, $tabs_actifs, true)) echo 'checked'; ?>>
              <?php echo htmlspecialchars($label); ?>
            </label>
          <?php endforeach; ?>
          <small class="form-text text-muted">Le nombre de produits par onglet utilise « Limite d'éléments » ci-dessus.</small>
        </div>
      </div>
    </div>

    <!-- Bento -->
    <div class="row bloc-opt-extra" data-opt-types="15"<?php echo $opt_extra_style('15'); ?>>
      <div class="col-md-4">
        <div class="admin-form-group">
          <label>Disposition du bento</label>
          <select name="opt_bento_layout" class="admin-input">
            <option value="feature" <?php if ($opt['bento_layout'] === 'feature') echo 'selected'; ?>>Grande carte + mosaïque</option>
            <option value="mosaic" <?php if ($opt['bento_layout'] === 'mosaic') echo 'selected'; ?>>Mosaïque alternée</option>
          </select>
          <small class="form-text text-muted">
            Les visuels, titres et sur-titres se gèrent dans
            <?php if ($opt_content_url): ?><a href="<?php echo htmlspecialchars($opt_content_url); ?>" style="color:var(--color-primary); text-decoration:underline;">« Gérer les cartes »</a><?php else: ?>« Gérer les cartes »<?php endif; ?>.
          </small>
        </div>
      </div>
    </div>

    <!-- Chiffres clés -->
    <div class="row bloc-opt-extra" data-opt-types="16"<?php echo $opt_extra_style('16'); ?>>
      <div class="col-md-8">
        <div class="admin-form-group">
          <p class="text-muted" style="font-size:.8125rem; margin:0;">
            Dans
            <?php if ($opt_content_url): ?><a href="<?php echo htmlspecialchars($opt_content_url); ?>" style="color:var(--color-primary); text-decoration:underline;">« Gérer les chiffres »</a><?php else: ?>« Gérer les chiffres »<?php endif; ?> :
            <strong>valeur</strong> (ex. <code>12 000</code>, <code>4,9/5</code>, <code>24h</code>), <strong>libellé</strong> et <strong>icône</strong> FontAwesome.
            Les valeurs numériques sont animées à l'affichage.
          </p>
        </div>
      </div>
    </div>

    <!-- Marques -->
    <div class="row bloc-opt-extra" data-opt-types="17"<?php echo $opt_extra_style('17'); ?>>
      <div class="col-md-4">
        <div class="admin-form-group">
          <label>Source des logos</label>
          <select name="opt_brands_source" class="admin-input">
            <option value="auto" <?php if ($opt['brands_source'] === 'auto') echo 'selected'; ?>>Marques du catalogue (automatique)</option>
            <option value="custom" <?php if ($opt['brands_source'] === 'custom') echo 'selected'; ?>>Contenu du bloc (manuel)</option>
          </select>
          <small class="form-text text-muted">
            En mode automatique, seules les marques actives avec un logo sont affichées
            (<a href="index.php?r=marques" style="color:var(--color-primary); text-decoration:underline;">gérer les marques</a>).
            En mode manuel, utilisez
            <?php if ($opt_content_url): ?><a href="<?php echo htmlspecialchars($opt_content_url); ?>" style="color:var(--color-primary); text-decoration:underline;">« Gérer les logos manuels »</a><?php else: ?>« Gérer les logos manuels »<?php endif; ?>.
            « Disposition = Carrousel » active le défilement.
          </small>
        </div>
      </div>
    </div>

    <!-- Compte à rebours -->
    <div class="row bloc-opt-extra" data-opt-types="18"<?php echo $opt_extra_style('18'); ?>>
      <div class="col-md-3">
        <div class="admin-form-group">
          <label>Fin de l'offre</label>
          <input type="datetime-local" name="opt_countdown_end" value="<?php echo htmlspecialchars((string) $opt['countdown_end']); ?>" class="admin-input">
          <small class="form-text text-muted">Le bloc est masqué si la date est vide ou dépassée.</small>
        </div>
      </div>
      <div class="col-md-5">
        <div class="admin-form-group">
          <label>Texte de l'offre</label>
          <input type="text" name="opt_countdown_text" value="<?php echo htmlspecialchars((string) $opt['countdown_text']); ?>" class="admin-input" placeholder="Jusqu'à -40% sur une sélection...">
        </div>
      </div>
      <div class="col-md-4">
        <div class="admin-form-group">
          <label>Code promo (optionnel)</label>
          <input type="text" name="opt_countdown_coupon" value="<?php echo htmlspecialchars((string) $opt['countdown_coupon']); ?>" class="admin-input" placeholder="MAX40">
        </div>
      </div>
      <div class="col-md-4">
        <div class="admin-form-group">
          <label>Texte du bouton</label>
          <input type="text" name="opt_countdown_cta" value="<?php echo htmlspecialchars((string) $opt['countdown_cta']); ?>" class="admin-input" placeholder="Voir les offres">
        </div>
      </div>
      <div class="col-md-4">
        <div class="admin-form-group">
          <label>Lien du bouton</label>
          <input type="text" name="opt_countdown_link" value="<?php echo htmlspecialchars((string) $opt['countdown_link']); ?>" class="admin-input" placeholder="boutique">
        </div>
      </div>
    </div>

    <!-- Diagnostic / Questionnaires de recommandation (type 19) -->
    <?php
    require_once dirname(__DIR__, 2) . '/includes/diagnostic-schema.php';
    $diag_admin_forms = diagnostic_get_formulaires(false);
    ?>
    <div class="row bloc-opt-extra" data-opt-types="19"<?php echo $opt_extra_style('19'); ?>>
      <div class="col-md-6">
        <div class="admin-form-group">
          <label>Questionnaire à afficher</label>
          <select name="opt_diag_form_id" class="admin-input">
            <option value="0" <?php if (intval($opt['diag_form_id'] ?? 0) === 0) echo 'selected'; ?>>Tous les questionnaires actifs (avec onglets de choix)</option>
            <?php foreach ($diag_admin_forms as $df): ?>
              <option value="<?php echo intval($df['id']); ?>" <?php if (intval($opt['diag_form_id'] ?? 0) === intval($df['id'])) echo 'selected'; ?>>
                <?php echo htmlspecialchars($df['titre']); ?><?php echo !$df['actif'] ? ' (inactif)' : ''; ?>
              </option>
            <?php endforeach; ?>
          </select>
          <small class="form-text text-muted">
            Permet de placer un questionnaire précis (ex: Smartphones, PC, Vidéosurveillance) ou de laisser le visiteur choisir.
            <a href="index.php?r=diagnostic_etapes" style="color:var(--color-primary); text-decoration:underline;">Gérer les questionnaires &amp; étapes</a>.
          </small>
        </div>
      </div>
    </div>
  </div>
  </details>
</div>

<script>
(function () {
  var blocTypeDefs = <?php echo json_encode(bloc_type_js_map(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
  var select = document.getElementById('type_section_select');
  var fieldEls = document.querySelectorAll('.bloc-type-field');
  var optEls = document.querySelectorAll('.bloc-opt-generic');
  var extraEls = document.querySelectorAll('.bloc-opt-extra');
  var genericBlock = document.getElementById('bloc-options-generic');
  var extraBlock = document.getElementById('bloc-options-extra');
  var optionsSection = document.getElementById('bloc-options-section');

  function defFor(type) {
    if (type === '' || type === '0') {
      return { fields: [], options: [], label: 'Type non sélectionné', description: 'Sélectionnez un type de section : les champs et options adaptés apparaîtront.' };
    }
    return blocTypeDefs[String(type)] || blocTypeDefs.__default || { fields: [], options: [], label: '', description: '' };
  }

  function syncBlocType() {
    var type = select ? String(select.value) : '';
    var def = defFor(type);

    fieldEls.forEach(function (el) {
      var fields = (el.getAttribute('data-bloc-fields') || '').split(/\s+/).filter(Boolean);
      var show = !fields.length || fields.some(function (f) { return def.fields.indexOf(f) !== -1; });
      el.style.display = show ? '' : 'none';

      var titreInput = el.querySelector('input[name="titre"]');
      if (titreInput) {
        if (show) {
          titreInput.setAttribute('required', 'required');
        } else {
          titreInput.removeAttribute('required');
        }
      }

      var labelEls = el.querySelectorAll('[data-bloc-label-field]');
      labelEls.forEach(function (labelEl) {
        var key = labelEl.getAttribute('data-bloc-label-field');
        if (!labelEl.getAttribute('data-default-label')) {
          labelEl.setAttribute('data-default-label', labelEl.textContent);
        }
        var nextLabel = (def.labels && def.labels[key]) ? def.labels[key] : labelEl.getAttribute('data-default-label');
        labelEl.textContent = nextLabel;
      });

      var helpEls = el.querySelectorAll('[data-bloc-help-field]');
      helpEls.forEach(function (helpEl) {
        var key = helpEl.getAttribute('data-bloc-help-field');
        if (!helpEl.hasAttribute('data-default-help')) {
          helpEl.setAttribute('data-default-help', helpEl.textContent);
        }
        var hasTypeHelp = (def.help && Object.prototype.hasOwnProperty.call(def.help, key));
        var helpText = hasTypeHelp ? (def.help[key] || '') : helpEl.getAttribute('data-default-help');
        helpEl.textContent = helpText;
        helpEl.style.display = helpText ? '' : 'none';
      });
    });

    var anyOpt = false;
    optEls.forEach(function (el) {
      var opts = (el.getAttribute('data-bloc-options') || '').split(/\s+/).filter(Boolean);
      var show = opts.some(function (o) { return def.options.indexOf(o) !== -1; });
      el.style.display = show ? '' : 'none';
      if (show) anyOpt = true;
    });

    var anyExtra = false;
    extraEls.forEach(function (el) {
      var types = (el.getAttribute('data-opt-types') || '').split(',');
      var show = types.indexOf(type) !== -1;
      el.style.display = show ? '' : 'none';
      if (show) anyExtra = true;
    });

    if (genericBlock) {
      genericBlock.style.display = anyOpt ? '' : 'none';
      var genericItem = genericBlock.closest ? genericBlock.closest('details') : null;
      if (genericItem) genericItem.style.display = anyOpt ? '' : 'none';
    }
    if (extraBlock) {
      extraBlock.style.display = anyExtra ? '' : 'none';
      var extraItem = extraBlock.closest ? extraBlock.closest('details') : null;
      if (extraItem) extraItem.style.display = anyExtra ? '' : 'none';
    }
    if (optionsSection) optionsSection.style.display = (anyOpt || anyExtra) ? '' : 'none';

    var labelEl = document.getElementById('bloc-type-label');
    var descEl = document.getElementById('bloc-type-description');
    if (labelEl && def.label) labelEl.textContent = def.label;
    if (descEl) descEl.textContent = def.description || '';
  }

  if (select) {
    select.addEventListener('change', function () {
      var linksEl = document.getElementById('bloc-type-links');
      if (linksEl) linksEl.style.display = 'none';
      syncBlocType();
    });
  }
  syncBlocType();

  // Garde-fou : les deux cases « masquer » cochées rendent le bloc invisible partout
  var mobileH = document.querySelector('input[name="opt_mobile_hidden"]');
  var desktopH = document.querySelector('input[name="opt_desktop_hidden"]');
  if (mobileH && desktopH && mobileH.closest) {
    var formBloc = mobileH.closest('form');
    if (formBloc) {
      formBloc.addEventListener('submit', function (e) {
        if (optionsSection && optionsSection.style.display === 'none') {
          return;
        }
        if (mobileH.checked && desktopH.checked) {
          if (!confirm('Attention : avec « Masquer sur mobile » ET « Masquer sur ordinateur » cochés, ce bloc ne s’affichera NULLE PART sur le site.\n\nEnregistrer quand même ?')) {
            e.preventDefault();
          }
        }
      });
    }
  }
})();
</script>
