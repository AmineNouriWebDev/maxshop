<?php
/**
 * footer-tw.php — Tailwind Footer (Phase 5)
 * Replaces legacy Bootstrap footer.php
 */
?>
<style>
/* ── Footer Variables & Base ─────────────────────────── */
.ft-root {
  background: color-mix(in srgb, var(--shop-bg-alt) 92%, #0f172a 8%);
  border-top: 1px solid var(--shop-border);
  font-family: 'Inter', system-ui, sans-serif;
  color: var(--shop-text-secondary);
  margin-top: auto;
}
.ft-wrap { max-width: 1400px; margin: 0 auto; padding: 2.25rem 1.25rem 1.25rem; }
.page-home .ft-wrap, .page-home .ft-bottom-inner { max-width: none; }
.ft-grid {
  display: grid;
  grid-template-columns: minmax(0,1.3fr) minmax(0,.8fr) minmax(0,.9fr) minmax(0,1.1fr) minmax(0,1.1fr);
  gap: 1.75rem;
  align-items: start;
}
@media (max-width: 1200px) { .ft-grid { grid-template-columns: repeat(3, minmax(0,1fr)); } }
@media (max-width: 760px) { .ft-grid { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 1.25rem; } }
@media (max-width: 520px) { .ft-grid { grid-template-columns: 1fr; } }
.ft-heading {
  font-size: 0.8rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--shop-text-primary);
  margin: 0 0 .9rem;
}
.ft-logo { display: inline-block; margin-bottom: .75rem; }
.ft-logo img { max-height: 48px; width: auto; display:block; }
.ft-desc { font-size: .84rem; line-height: 1.7; margin: 0 0 1rem; color: var(--shop-text-secondary); max-width: 34ch; }
.ft-social { display: flex; gap: .55rem; flex-wrap: wrap; margin-bottom: 1rem; }
.ft-social a {
  display: flex; align-items: center; justify-content: center;
  width: 36px; height: 36px; border-radius: .7rem;
  border: 1px solid var(--shop-border); background: var(--shop-surface);
  transition: border-color 150ms ease, transform 150ms ease, box-shadow 150ms ease;
}
.ft-social a:hover { border-color: var(--shop-primary); transform: translateY(-2px); box-shadow: 0 4px 12px color-mix(in srgb, var(--shop-primary) 20%, transparent); }
.ft-social img { width: 20px; height: 20px; object-fit: contain; }
.ft-badges { display:flex; flex-wrap:wrap; gap:.5rem; }
.ft-badge { font-size:.72rem; font-weight:600; padding:.45rem .65rem; border-radius:999px; background:color-mix(in srgb, var(--shop-primary) 8%, var(--shop-surface)); border:1px solid var(--shop-border); color:var(--shop-text-primary); }
.ft-links { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: .55rem; }
.ft-links a { font-size: .84rem; color: var(--shop-text-secondary); text-decoration: none; transition: color 150ms ease, transform 150ms ease; display:inline-block; }
.ft-links a:hover { color: var(--shop-primary); transform: translateX(2px); }
.ft-contact { display: flex; flex-direction: column; gap: .7rem; }
.ft-contact-item { display: flex; align-items: flex-start; gap: .65rem; font-size: .84rem; color: var(--shop-text-secondary); text-decoration: none; line-height:1.55; }
.ft-contact-item:hover { color: var(--shop-primary); text-decoration: none; }
.ft-contact-icon { width: 32px; height: 32px; display:flex; align-items:center; justify-content:center; background: color-mix(in srgb, var(--shop-primary) 10%, transparent); color: var(--shop-primary); border-radius: .6rem; flex-shrink: 0; margin-top:.05rem; }
.ft-products { display:flex; flex-direction:column; gap:.7rem; }
.ft-product { display:flex; align-items:center; gap:.75rem; text-decoration:none; padding:.45rem; border-radius:.85rem; border:1px solid transparent; transition:background 150ms ease,border-color 150ms ease; }
.ft-product:hover { background:var(--shop-surface); border-color:var(--shop-border); text-decoration:none; }
.ft-product-img { width:52px; height:52px; border-radius:.75rem; object-fit:cover; background:var(--shop-surface); border:1px solid var(--shop-border); flex-shrink:0; }
.ft-product-name { font-size:.8rem; font-weight:600; color:var(--shop-text-primary); line-height:1.35; margin:0 0 .2rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.ft-product-price { font-size:.76rem; color:var(--shop-primary); font-weight:700; }
.ft-product-old { font-size:.7rem; color:var(--shop-text-muted, #9ca3af); text-decoration:line-through; margin-left:.35rem; font-weight:500; }
.ft-bottom { border-top: 1px solid var(--shop-border); background:color-mix(in srgb, var(--shop-bg-alt) 80%, #000 20%); }
.ft-bottom-inner { max-width: 1400px; margin: 0 auto; padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .9rem; }
.ft-copyright { font-size: .78rem; color: var(--shop-text-disabled); margin:0; }
.ft-copyright a { color: var(--shop-primary); font-weight: 600; text-decoration: none; }
.ft-payment { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
.ft-payment img { max-height: 28px; opacity: .85; transition: opacity 200ms ease; }
.ft-payment img:hover { opacity: 1; }
#scrollUP { position: fixed; bottom: 5rem; right: 1.5rem; width: 44px; height: 44px; background: var(--shop-primary); color: white; border-radius: .875rem; display: none; box-shadow: 0 4px 20px color-mix(in srgb, var(--shop-primary) 40%, transparent); text-decoration: none; z-index: 8000; border: none; cursor: pointer; }
#scrollUP:hover { background: var(--shop-primary-hover); transform: translateY(-3px); }
#scrollUP svg { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
</style>

<footer class="ft-root">
  <div class="ft-wrap">
    <div class="ft-grid">

      <div>
        <a href="<?php echo lienAccueil(); ?>" class="ft-logo">
          <img src="media/site/<?php echo $logo; ?>" alt="<?php echo htmlspecialchars($nom_site ?? 'Shop'); ?>">
        </a>
        <p class="ft-desc"><?php echo htmlspecialchars($description_site ?? "Votre expert en téléphonie et High-tech."); ?></p>
        <div class="ft-social">
          <?php
            $req_sn = "SELECT * FROM `social_network` WHERE `etat` = '1' ORDER BY `ordre`";
            $res_sn = executeRequete($req_sn);
            while ($res_sn && ($sn = mysqli_fetch_array($res_sn))):
          ?>
            <a href="<?php echo lienSocialNetwork($sn['id']); ?>" target="_blank" rel="noopener" title="Réseau social">
              <img src="<?php echo photoSocialNetworkSite($sn['id']); ?>" alt="">
            </a>
          <?php endwhile; ?>
        </div>
        <div class="ft-badges">
          <span class="ft-badge">Paiement sécurisé</span>
          <span class="ft-badge">Livraison rapide</span>
          <span class="ft-badge">Service client</span>
        </div>
      </div>

      <div>
        <h3 class="ft-heading">Boutique</h3>
        <ul class="ft-links">
          <?php
            $type_cond_ft = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND `type` != 'A' " : "";
            $req_ft = "SELECT * FROM `categories_blog` WHERE `etat` = '1' AND `affichage_menu` = '1' AND `idparent` = '0' AND `titre` NOT LIKE '%Promo%' AND `titre` NOT LIKE '%IPTV%' $type_cond_ft ORDER BY `ordre` LIMIT 7";
            $res_ft = executeRequete($req_ft);
            while ($res_ft && ($cat_ft = mysqli_fetch_array($res_ft))):
          ?>
            <li><a href="<?php echo lienCategories($cat_ft['link']); ?>"><?php echo htmlspecialchars($cat_ft['titre']); ?></a></li>
          <?php endwhile; ?>
          <li><a href="<?php echo lienCategorie(); ?>">Tous les produits</a></li>
        </ul>
      </div>

      <div>
        <h3 class="ft-heading">Informations</h3>
        <ul class="ft-links">
          <li><a href="<?php echo lienContenu(2); ?>">À propos de nous</a></li>
          <li><a href="<?php echo lienContact(); ?>">Contactez-nous</a></li>
          <li><a href="<?php echo lienContenu(26); ?>">Conditions générales de vente</a></li>
          <li><a href="<?php echo lienContenu(28); ?>">Politique de confidentialité</a></li>
          <li><a href="<?php echo lienContenu(29); ?>">Mentions légales</a></li>
          <li><a href="<?php echo lienContenu(30); ?>">Politique de retour</a></li>
        </ul>
      </div>

      <div>
        <h3 class="ft-heading">Offres & produits</h3>
        <div class="ft-products">
          <?php
            $req_fp = "SELECT id, titre, link, photo, prix, prix_promo FROM `produits` WHERE `etat`='1' ORDER BY (prix_promo > 0) DESC, note_avis DESC, id DESC LIMIT 4";
            $res_fp = executeRequete($req_fp);
            while ($res_fp && ($fp = mysqli_fetch_array($res_fp))):
              $fp_photo = !empty($fp['photo']) ? photoProduitSite($fp['id']) : 'media/site/' . rawurlencode((string)($logo ?? ''));
              $fp_prix = ((float)$fp['prix_promo'] > 0) ? (float)$fp['prix_promo'] : (float)$fp['prix'];
              $fp_old = ((float)$fp['prix_promo'] > 0 && (float)$fp['prix'] > (float)$fp['prix_promo']) ? (float)$fp['prix'] : 0;
          ?>
            <a class="ft-product" href="<?php echo lienProduits($fp['link']); ?>">
              <img class="ft-product-img" src="<?php echo htmlspecialchars($fp_photo); ?>" alt="<?php echo htmlspecialchars($fp['titre']); ?>" loading="lazy">
              <div>
                <p class="ft-product-name"><?php echo htmlspecialchars($fp['titre']); ?></p>
                <div class="ft-product-price">
                  <?php echo number_format($fp_prix, 3, '.', ' '); ?> DT
                  <?php if ($fp_old > 0): ?><span class="ft-product-old"><?php echo number_format($fp_old, 3, '.', ' '); ?> DT</span><?php endif; ?>
                </div>
              </div>
            </a>
          <?php endwhile; ?>
        </div>
      </div>

      <div>
        <h3 class="ft-heading">Service clients</h3>
        <div class="ft-contact">
          <?php
            $footer_phone   = site_phone();
            $footer_whatsapp = site_whatsapp();
            $footer_email   = site_email();
            $footer_address = site_full_address();
            $footer_map     = site_map_link();
            $footer_hours   = function_exists('site_hours') ? site_hours() : '';
          ?>
          <?php if ($footer_phone !== ''): ?>
            <a href="<?php echo htmlspecialchars(site_phone_href($footer_phone)); ?>" class="ft-contact-item">
              <span class="ft-contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.18 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.76 16z"/></svg></span>
              <span><?php echo htmlspecialchars($footer_phone); ?></span>
            </a>
          <?php endif; ?>
          <?php if ($footer_whatsapp !== ''): ?>
            <a href="<?php echo htmlspecialchars(site_whatsapp_link('Bonjour, je vous contacte depuis votre site.')); ?>" class="ft-contact-item" target="_blank" rel="noopener">
              <span class="ft-contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-10.6 8.38 8.38 0 0 1 3.8.9L21 4.5z"/></svg></span>
              <span>WhatsApp : <?php echo htmlspecialchars($footer_whatsapp); ?></span>
            </a>
          <?php endif; ?>
          <?php if ($footer_email !== ''): ?>
            <a href="mailto:<?php echo htmlspecialchars($footer_email); ?>" class="ft-contact-item">
              <span class="ft-contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
              <span><?php echo htmlspecialchars($footer_email); ?></span>
            </a>
          <?php endif; ?>
          <?php if ($footer_address !== ''): ?>
            <?php if ($footer_map !== ''): ?>
              <a href="<?php echo htmlspecialchars($footer_map); ?>" class="ft-contact-item" target="_blank" rel="noopener" title="Voir l'itinéraire">
            <?php else: ?>
              <span class="ft-contact-item">
            <?php endif; ?>
              <span class="ft-contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
              <span><?php echo htmlspecialchars($footer_address); ?></span>
            <?php echo $footer_map !== '' ? '</a>' : '</span>'; ?>
          <?php endif; ?>
          <?php if (!empty($footer_hours)): ?>
            <div class="ft-contact-item">
              <span class="ft-contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
              <span><?php echo htmlspecialchars($footer_hours); ?></span>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>

  <div class="ft-bottom">
    <div class="ft-bottom-inner">
      <p class="ft-copyright"><?php echo $copyright ?? ''; ?> — Développé par <a href="https://maxsolving.com" target="_blank" rel="noopener">maxsolving</a></p>
      <div class="ft-payment">
        <span style="font-size:.78rem; font-weight:700; color:var(--shop-text-secondary); text-transform:uppercase; letter-spacing:.05em; display:flex; align-items:center; gap:6px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="color:var(--shop-primary);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
          Paiement sécurisé
        </span>
        <div style="width:1.5px; height:20px; background:var(--shop-border); opacity:.8;"></div>
        <?php
          $req_pay = "SELECT * FROM `moyens_paiement` WHERE `etat` = '1' AND `type` = '1' ORDER BY `id`";
          $res_pay = executeRequete($req_pay);
          if ($res_pay) {
              while ($pay = mysqli_fetch_array($res_pay)):
                if (!empty($pay['url'])):
            ?>
                <img src="media/paiement/<?php echo $pay['url']; ?>" alt="<?php echo htmlspecialchars($pay['moyen']); ?>" title="<?php echo htmlspecialchars($pay['moyen']); ?>">
            <?php 
                endif;
              endwhile; 
          }
        ?>
      </div>
    </div>
  </div>
</footer>

<?php
// Données structurées locales (SEO) : une seule source, les mêmes coordonnées.
$site_jsonld = ((($GLOBALS['schema_org_enabled'] ?? '1') === '1' || ($GLOBALS['schema_org_enabled'] ?? 1) === 1) && (($GLOBALS['schema_store'] ?? '1') === '1' || ($GLOBALS['schema_store'] ?? 1) === 1)) ? site_jsonld_local_business() : [];
if (!empty($site_jsonld)):
?>
<script type="application/ld+json"><?php
  echo json_encode($site_jsonld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
?></script>
<?php endif; ?>

<?php include('includes/popup_display.php'); ?>

<!-- Scroll to top button -->
<button id="scrollUP" title="Retour en haut" aria-label="Retour en haut">
  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
</button>
