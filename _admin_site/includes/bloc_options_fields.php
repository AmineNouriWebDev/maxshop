<?php
/**
 * Champs « Options d'affichage » d'un bloc d'accueil.
 *
 * Variables attendues :
 *   $bloc_id (int) — 0 pour un nouveau bloc.
 *
 * Les fonctions bloc_options() / bloc_options_defaults() sont fournies par
 * fction_bloc_accueil.php (chargé par les routes nbloc_accueil/mbloc_accueil).
 */
$bloc_id = isset($bloc_id) ? intval($bloc_id) : 0;
$opt = $bloc_id > 0 ? bloc_options($bloc_id) : bloc_options_defaults();
?>
<hr class="border-primary">
<div class="admin-card-title mt-6 mb-4 text-lg">Options d'affichage</div>
<p class="text-muted" style="font-size:.8125rem; margin-top:-.5rem;">
  Ces réglages s'appliquent au bloc sur la page d'accueil. Les valeurs par défaut reproduisent le comportement actuel.
</p>

<div class="row">
  <div class="col-md-3">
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
  <div class="col-md-3">
    <div class="admin-form-group">
      <label>Image de fond <small style="color:var(--color-text-muted);">(si « Image »)</small></label>
      <input type="text" name="opt_bg_image" value="<?php echo htmlspecialchars($opt['bg_image']); ?>" class="admin-input" placeholder="ex: banniere.webp">
      <small class="form-text text-muted">Fichier présent dans media/site/.</small>
    </div>
  </div>
  <div class="col-md-2">
    <div class="admin-form-group">
      <label>Espacement</label>
      <select name="opt_padding" class="admin-input">
        <option value="none" <?php if ($opt['padding'] === 'none') echo 'selected'; ?>>Aucun</option>
        <option value="sm" <?php if ($opt['padding'] === 'sm') echo 'selected'; ?>>Petit</option>
        <option value="md" <?php if ($opt['padding'] === 'md') echo 'selected'; ?>>Normal</option>
        <option value="lg" <?php if ($opt['padding'] === 'lg') echo 'selected'; ?>>Grand</option>
      </select>
    </div>
  </div>
  <div class="col-md-2">
    <div class="admin-form-group">
      <label>Titre</label>
      <select name="opt_title_align" class="admin-input">
        <option value="left" <?php if ($opt['title_align'] === 'left') echo 'selected'; ?>>Aligné à gauche</option>
        <option value="center" <?php if ($opt['title_align'] === 'center') echo 'selected'; ?>>Centré</option>
      </select>
    </div>
  </div>
  <div class="col-md-2">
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
  <div class="col-md-2">
    <div class="admin-form-group">
      <label>Colonnes (grilles)</label>
      <select name="opt_columns" class="admin-input">
        <?php foreach ([1, 2, 3, 4] as $col): ?>
          <option value="<?php echo $col; ?>" <?php if (intval($opt['columns']) === $col) echo 'selected'; ?>><?php echo $col; ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="col-md-2">
    <div class="admin-form-group">
      <label>Limite d'éléments</label>
      <input type="number" min="0" max="48" name="opt_limit" value="<?php echo intval($opt['limit']); ?>" class="admin-input">
      <small class="form-text text-muted">0 = tout afficher.</small>
    </div>
  </div>
  <div class="col-md-2">
    <div class="admin-form-group">
      <label>Disposition</label>
      <select name="opt_layout" class="admin-input">
        <option value="grid" <?php if ($opt['layout'] === 'grid') echo 'selected'; ?>>Grille</option>
        <option value="carousel" <?php if ($opt['layout'] === 'carousel') echo 'selected'; ?>>Carrousel horizontal</option>
      </select>
    </div>
  </div>
  <div class="col-md-6">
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
    </div>
  </div>
</div>

<hr class="border-primary">
<div class="admin-card-title mt-6 mb-4 text-lg">Options spécifiques au type de bloc</div>
<p class="text-muted" style="font-size:.8125rem; margin-top:-.5rem;">
  Ces champs ne s'affichent que pour les types concernés (FAQ, onglets produits, bento, chiffres, marques, compte à rebours).
</p>

<!-- FAQ -->
<div class="row bloc-opt-extra" data-opt-types="13" style="display:none;">
  <div class="col-md-6">
    <div class="admin-form-group">
      <label class="d-block" style="font-weight:400; cursor:pointer;">
        <input type="checkbox" name="opt_faq_open" value="1" <?php if ($opt['faq_open'] === '1') echo 'checked'; ?>>
        Ouvrir la première question par défaut
      </label>
      <small class="form-text text-muted">Les questions/réponses se saisissent via « Contenu du bloc » (titre = question, contenu = réponse).</small>
    </div>
  </div>
</div>

<!-- Produits en onglets -->
<div class="row bloc-opt-extra" data-opt-types="14" style="display:none;">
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
<div class="row bloc-opt-extra" data-opt-types="15" style="display:none;">
  <div class="col-md-4">
    <div class="admin-form-group">
      <label>Disposition du bento</label>
      <select name="opt_bento_layout" class="admin-input">
        <option value="feature" <?php if ($opt['bento_layout'] === 'feature') echo 'selected'; ?>>Grande carte + mosaïque</option>
        <option value="mosaic" <?php if ($opt['bento_layout'] === 'mosaic') echo 'selected'; ?>>Mosaïque alternée</option>
      </select>
      <small class="form-text text-muted">Les visuels et titres se saisissent via « Contenu du bloc ».</small>
    </div>
  </div>
</div>

<!-- Chiffres clés -->
<div class="row bloc-opt-extra" data-opt-types="16" style="display:none;">
  <div class="col-md-8">
    <div class="admin-form-group">
      <p class="text-muted" style="font-size:.8125rem; margin:0;">
        Dans « Contenu du bloc » : <strong>titre</strong> = valeur (ex. <code>12 000</code>, <code>4,9/5</code>, <code>24h</code>), <strong>contenu</strong> = libellé, <strong>icône</strong> = FontAwesome.
        Les valeurs numériques sont animées à l'affichage.
      </p>
    </div>
  </div>
</div>

<!-- Marques -->
<div class="row bloc-opt-extra" data-opt-types="17" style="display:none;">
  <div class="col-md-4">
    <div class="admin-form-group">
      <label>Source des logos</label>
      <select name="opt_brands_source" class="admin-input">
        <option value="auto" <?php if ($opt['brands_source'] === 'auto') echo 'selected'; ?>>Marques du catalogue (automatique)</option>
        <option value="custom" <?php if ($opt['brands_source'] === 'custom') echo 'selected'; ?>>Contenu du bloc (manuel)</option>
      </select>
      <small class="form-text text-muted">En mode automatique, seules les marques actives avec un logo sont affichées. « Disposition = Carrousel » active le défilement.</small>
    </div>
  </div>
</div>

<!-- Compte à rebours -->
<div class="row bloc-opt-extra" data-opt-types="18" style="display:none;">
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

<script>
(function () {
  var select = document.getElementById('type_section_select');
  var groups = document.querySelectorAll('.bloc-opt-extra');
  if (!select || !groups.length) return;

  function syncOptions() {
    var current = String(select.value);
    groups.forEach(function (group) {
      var types = (group.getAttribute('data-opt-types') || '').split(',');
      group.style.display = types.indexOf(current) !== -1 ? '' : 'none';
    });
  }

  select.addEventListener('change', syncOptions);
  syncOptions();
})();
</script>
