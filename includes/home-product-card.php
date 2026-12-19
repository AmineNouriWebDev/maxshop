<?php
/**
 * Carte produit réutilisable pour les nouveaux blocs d'accueil (onglets).
 * Le markup reprend celui du bloc « Produits » historique pour conserver
 * exactement les mêmes styles, badges, boutons et comportements JS.
 */
if (!function_exists('hp_render_product_card')) {
    function hp_render_product_card($pid, $plink = '', $extra_class = '')
    {
        $pid = intval($pid);
        if ($pid <= 0) {
            return '';
        }
        $extra_class = trim(preg_replace('/[^a-zA-Z0-9 _-]/', '', (string) $extra_class));

        if ($plink === '') {
            $row = executeRequete("SELECT link FROM `produits` WHERE id = '" . $pid . "' LIMIT 1");
            $data = $row ? mysqli_fetch_assoc($row) : null;
            $plink = $data ? $data['link'] : '';
        }

        $titre      = titreProduits($pid);
        $prix_vente = prixVenteProduits($pid);
        $prix_promo = prixPromoProduits($pid);
        $in_stock   = (etatStockProduits($pid) == '1');
        $photo      = photoProduitsSite($pid);

        $flash_info_query = executeRequete("SELECT promo_end_date, is_flash, datecreation FROM produits WHERE id = '" . $pid . "' LIMIT 1");
        $flash_info       = $flash_info_query ? mysqli_fetch_assoc($flash_info_query) : null;
        $is_flash         = ($flash_info && $flash_info['is_flash'] == 1);
        $promo_end_date   = $flash_info ? $flash_info['promo_end_date'] : null;
        $date_creation    = $flash_info ? $flash_info['datecreation'] : '';

        $discount = 0;
        if ($prix_promo && $prix_promo != '0.000' && floatval($prix_vente) > 0) {
            $discount = round(((floatval($prix_vente) - floatval($prix_promo)) / floatval($prix_vente)) * 100);
        }

        ob_start();
        ?>
        <article class="hp-card<?php echo $extra_class !== '' ? ' ' . htmlspecialchars($extra_class) : ''; ?>">
          <?php if ($discount > 0): ?>
            <div class="hp-badge-abs left"><span class="hp-badge hp-badge-promo">-<?php echo $discount; ?>%</span></div>
          <?php elseif (is_numeric($date_creation) && intval($date_creation) > strtotime('-30 days')): ?>
            <div class="hp-badge-abs left"><span class="hp-badge hp-badge-new">Nouveau</span></div>
          <?php endif; ?>

          <div class="hp-card-img-wrap" style="position:relative;">
            <a href="<?php echo lienProduits($plink); ?>" tabindex="-1">
              <img src="<?php echo $photo; ?>" alt="<?php echo htmlspecialchars($titre); ?>" loading="lazy">
            </a>

            <?php if ($is_flash && $prix_promo && $prix_promo != '0.000' && !empty($promo_end_date) && strtotime($promo_end_date) > time()): ?>
              <div style="position:absolute;bottom:8px;left:8px;right:8px;background:rgba(0,0,0,.75);color:#fff;border-radius:6px;padding:6px;text-align:center;font-weight:700;font-size:.75rem;z-index:10;display:flex;align-items:center;justify-content:center;gap:6px;backdrop-filter:blur(4px);box-shadow:0 2px 10px rgba(0,0,0,.3);outline:1px solid rgba(255,152,0,.5);">
                <span style="color:#ffb74d;">🔥 Flash</span>
                <span class="flash-countdown" data-end="<?php echo strtotime($promo_end_date); ?>" style="letter-spacing:1px;">Calcul...</span>
              </div>
            <?php endif; ?>

            <div class="hp-card-overlay">
              <button class="hp-card-overlay-btn compare-ol"
                data-compare-id="<?php echo $pid; ?>"
                onclick='compareToggle(<?php echo $pid; ?>, <?php echo htmlspecialchars(json_encode($titre), ENT_QUOTES); ?>, <?php echo htmlspecialchars(json_encode($photo), ENT_QUOTES); ?>)'
                title="Comparer">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 0-2-2V9m0 0h18"/></svg>
                <span class="cmp-btn-txt">Comparer</span>
              </button>
            </div>
          </div>

          <div class="hp-card-body">
            <?php if (marquesProduits($pid) != '0' && ApercuMarque(marquesProduits($pid)) != ''): ?>
              <div class="hp-card-brand">
                <img src="<?php echo photoMarqueSite(marquesProduits($pid)); ?>" alt="" style="max-height:18px;max-width:70px;object-fit:contain;vertical-align:middle;">
              </div>
            <?php endif; ?>

            <div class="hp-card-name">
              <a href="<?php echo lienProduits($plink); ?>"><?php echo $titre; ?></a>
            </div>

            <div class="hp-card-footer">
              <div class="hp-price-row">
                <?php if (hasVariationPrices($pid)): ?>
                  <span style="font-size:.7rem;color:var(--shop-text-secondary,#6b7280);font-weight:400;display:block;margin-bottom:-2px;">À partir de</span>
                <?php endif; ?>
                <?php if ($prix_promo && $prix_promo != '0.000'): ?>
                  <span class="hp-price-main"><?php echo $prix_promo; ?> DT</span>
                  <span class="hp-price-old"><?php echo $prix_vente; ?> DT</span>
                  <?php if ($discount > 0): ?>
                    <span class="hp-price-saving">-<?php echo $discount; ?>%</span>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="hp-price-main"><?php echo $prix_vente; ?> DT</span>
                <?php endif; ?>
              </div>

              <div class="hp-card-btn-row">
                <button class="hp-btn-cart" onclick="addToCart(<?php echo $pid; ?>, '1')" <?php echo (!$in_stock ? 'disabled' : ''); ?> title="<?php echo ($in_stock ? 'Ajouter au panier' : 'Stock épuisé'); ?>">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  <?php echo ($in_stock ? 'Ajouter' : 'Épuisé'); ?>
                </button>
                <button class="hp-btn-compare-mobile compare-ol"
                  data-compare-id="<?php echo $pid; ?>"
                  onclick='compareToggle(<?php echo $pid; ?>, <?php echo htmlspecialchars(json_encode($titre), ENT_QUOTES); ?>, <?php echo htmlspecialchars(json_encode($photo), ENT_QUOTES); ?>)'
                  title="Comparer">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 0-2-2V9m0 0h18"/></svg>
                </button>
                <a href="<?php echo lienProduits($plink); ?>" class="hp-btn-detail" title="Voir le produit">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  <span class="hp-btn-text">Détails</span>
                </a>
              </div>
            </div>
          </div>
        </article>
        <?php
        return ob_get_clean();
    }
}
