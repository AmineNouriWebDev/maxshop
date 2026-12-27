<?php
/**
 * footer-tw.php — Footer 2026 Multi-Sections
 * Sections : Engagements, Newsletter AJAX, Grille 6 colonnes, Marques rapides, Barre paiement & légal.
 */
$ft_phone        = site_phone();
$ft_whatsapp     = site_whatsapp();
$ft_email        = site_email();
$ft_address      = site_full_address();
$ft_map          = site_map_link();
$ft_hours        = function_exists('site_hours') ? site_hours() : '';
$ft_phone_list   = function_exists('site_phone_numbers') ? site_phone_numbers() : [];
?>
<style>
/* ═══════════════════════════════════════════════════════════
   FOOTER 2026 — Multi-Sections Dark-Rich & Theme-Aware
   ═══════════════════════════════════════════════════════════ */
.ft-root {
  position: relative;
  overflow: hidden;
  background:
    radial-gradient(ellipse 65% 50% at 10% 0%, color-mix(in srgb, var(--shop-primary) 16%, transparent), transparent 60%),
    radial-gradient(ellipse 55% 45% at 92% 10%, color-mix(in srgb, var(--shop-secondary) 14%, transparent), transparent 55%),
    #0b1120;
  color: #cbd5e1;
  border-top: 1px solid color-mix(in srgb, var(--shop-primary) 28%, rgba(255,255,255,0.08));
  font-family: 'Inter', system-ui, sans-serif;
  margin-top: auto;
}
html.dark .ft-root {
  background:
    radial-gradient(ellipse 65% 50% at 10% 0%, color-mix(in srgb, var(--shop-primary) 20%, transparent), transparent 60%),
    radial-gradient(ellipse 55% 45% at 92% 10%, color-mix(in srgb, var(--shop-secondary) 16%, transparent), transparent 55%),
    #070a14;
}
.ft-container {
  position: relative;
  z-index: 1;
  max-width: 1440px;
  margin: 0 auto;
  padding: 0 clamp(1rem, 2.5vw, 2rem);
}
.page-home .ft-container { max-width: none; }

/* ── Section 1 : Engagements / Assurances ── */
.ft-assurances {
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(255, 255, 255, 0.02);
  padding: 1.35rem 0;
}
.ft-assurances-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 0.9rem;
}
@media (max-width: 1023px) { .ft-assurances-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 540px)  { .ft-assurances-grid { grid-template-columns: 1fr; } }
.ft-assurance-card {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  padding: 0.85rem 1rem;
  border-radius: 1rem;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
  transition: transform 240ms ease, border-color 240ms ease, background 240ms ease;
}
.ft-assurance-card:hover {
  transform: translateY(-3px);
  background: rgba(255, 255, 255, 0.07);
  border-color: color-mix(in srgb, var(--shop-primary) 55%, rgba(255,255,255,0.18));
}
.ft-assurance-icon {
  width: 44px;
  height: 44px;
  border-radius: 0.9rem;
  background: linear-gradient(135deg, var(--shop-primary), var(--shop-secondary));
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.15rem;
  flex-shrink: 0;
  box-shadow: 0 8px 20px -6px color-mix(in srgb, var(--shop-primary) 60%, transparent);
}
.ft-assurance-title { font-size: 0.9rem; font-weight: 750; color: #f8fafc; line-height: 1.25; }
.ft-assurance-sub   { font-size: 0.76rem; color: #94a3b8; margin-top: 2px; line-height: 1.35; }

/* ── Section 2 : Newsletter VIP Banner ── */
.ft-newsletter-band {
  padding: 1.85rem 0 0.5rem;
}
.ft-newsletter-box {
  display: grid;
  grid-template-columns: 1.1fr 0.9fr;
  gap: 1.5rem;
  align-items: center;
  padding: clamp(1.25rem, 2.8vw, 2rem);
  border-radius: 1.35rem;
  background:
    radial-gradient(circle at 90% 20%, color-mix(in srgb, var(--shop-secondary) 28%, transparent), transparent 55%),
    linear-gradient(135deg, color-mix(in srgb, var(--shop-primary) 26%, rgba(255,255,255,0.04)), rgba(255,255,255,0.03));
  border: 1px solid color-mix(in srgb, var(--shop-primary) 35%, rgba(255,255,255,0.1));
  box-shadow: 0 18px 40px -20px rgba(0, 0, 0, 0.45);
}
@media (max-width: 900px) {
  .ft-newsletter-box { grid-template-columns: 1fr; }
}
.ft-nl-kicker {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.28rem 0.7rem;
  border-radius: 999px;
  background: color-mix(in srgb, var(--shop-primary) 26%, rgba(255,255,255,0.08));
  border: 1px solid color-mix(in srgb, var(--shop-primary) 45%, rgba(255,255,255,0.18));
  color: #fff;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  margin-bottom: 0.55rem;
}
.ft-nl-title {
  margin: 0;
  font-size: clamp(1.15rem, 1rem + 0.9vw, 1.55rem);
  font-weight: 850;
  color: #ffffff;
  letter-spacing: -0.02em;
  line-height: 1.2;
}
.ft-nl-sub {
  margin: 0.35rem 0 0;
  font-size: 0.85rem;
  color: #cbd5e1;
  line-height: 1.5;
}
.ft-nl-form {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: rgba(15, 23, 42, 0.65);
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 9999px;
  padding: 0.35rem 0.35rem 0.35rem 1.1rem;
  transition: border-color 200ms ease, box-shadow 200ms ease;
}
.ft-nl-form:focus-within {
  border-color: var(--shop-secondary);
  box-shadow: 0 0 0 3px color-mix(in srgb, var(--shop-primary) 28%, transparent);
}
.ft-nl-input {
  flex: 1;
  min-width: 0;
  background: transparent;
  border: none;
  outline: none;
  color: #fff;
  font-size: 0.88rem;
  font-family: inherit;
}
.ft-nl-input::placeholder { color: #94a3b8; }
.ft-nl-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.65rem 1.25rem;
  border-radius: 9999px;
  border: none;
  background: linear-gradient(135deg, var(--shop-primary), var(--shop-secondary));
  color: #fff;
  font-size: 0.84rem;
  font-weight: 750;
  cursor: pointer;
  white-space: nowrap;
  transition: transform 180ms ease, filter 180ms ease;
}
.ft-nl-btn:hover { filter: brightness(1.08); transform: translateY(-1px); }
.ft-nl-btn:disabled { opacity: 0.65; cursor: wait; }
.ft-nl-msg {
  margin-top: 0.5rem;
  font-size: 0.8rem;
  font-weight: 600;
  min-height: 1.1em;
}
.ft-nl-msg.is-ok  { color: #34d399; }
.ft-nl-msg.is-err { color: #fb7185; }
@media (max-width: 480px) {
  .ft-nl-form { flex-direction: column; border-radius: 1rem; padding: 0.5rem; align-items: stretch; }
  .ft-nl-input { padding: 0.5rem 0.6rem; }
  .ft-nl-btn { justify-content: center; }
}

/* ── Section 3 : Grille Principale ── */
.ft-main { padding: 2.25rem 0 1.75rem; }
.ft-grid {
  display: grid;
  grid-template-columns: minmax(0,1.35fr) minmax(0,.8fr) minmax(0,.85fr) minmax(0,.85fr) minmax(0,1.15fr) minmax(0,1.15fr);
  gap: 1.65rem;
  align-items: start;
}
@media (max-width: 1280px) { .ft-grid { grid-template-columns: repeat(3, minmax(0,1fr)); } }
@media (max-width: 760px)  { .ft-grid { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 1.35rem; } }
@media (max-width: 520px)  { .ft-grid { grid-template-columns: 1fr; } }

.ft-heading {
  position: relative;
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.09em;
  text-transform: uppercase;
  color: #f8fafc;
  margin: 0 0 1rem;
  padding-bottom: 0.55rem;
}
.ft-heading::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  width: 2rem;
  height: 2.5px;
  border-radius: 999px;
  background: linear-gradient(90deg, var(--shop-primary), var(--shop-secondary));
}
.ft-logo {
  display: inline-flex;
  align-items: center;
  padding: 0.45rem 0.75rem;
  border-radius: 0.85rem;
  background: rgba(255, 255, 255, 0.95);
  margin-bottom: 0.85rem;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
}
.ft-logo img { max-height: 42px; width: auto; display: block; }
.ft-desc { font-size: 0.84rem; line-height: 1.65; margin: 0 0 1rem; color: #94a3b8; max-width: 34ch; }

.ft-social { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem; }
.ft-social a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 0.7rem;
  border: 1px solid rgba(255, 255, 255, 0.12);
  background: rgba(255, 255, 255, 0.06);
  transition: border-color 180ms ease, transform 180ms ease, background 180ms ease;
}
.ft-social a:hover {
  border-color: var(--shop-primary);
  background: color-mix(in srgb, var(--shop-primary) 28%, rgba(255,255,255,0.08));
  transform: translateY(-2px);
}
.ft-social img { width: 19px; height: 19px; object-fit: contain; }

.ft-quick-ctas { display: flex; flex-wrap: wrap; gap: 0.45rem; }
.ft-quick-cta {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.44rem 0.8rem;
  border-radius: 999px;
  font-size: 0.76rem;
  font-weight: 700;
  text-decoration: none;
  color: #fff;
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.14);
  transition: all 180ms ease;
}
.ft-quick-cta:hover { background: var(--shop-primary); border-color: var(--shop-primary); color: #fff; text-decoration: none; }
.ft-quick-cta.is-wa { background: rgba(37, 211, 102, 0.16); border-color: rgba(37, 211, 102, 0.4); color: #86efac; }
.ft-quick-cta.is-wa:hover { background: #22c55e; border-color: #22c55e; color: #fff; }

.ft-links { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 0.52rem; }
.ft-links a {
  font-size: 0.84rem;
  color: #94a3b8;
  text-decoration: none;
  transition: color 160ms ease, transform 160ms ease;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
}
.ft-links a::before {
  content: '›';
  color: var(--shop-primary);
  font-weight: 800;
  opacity: 0.75;
  transition: transform 160ms ease;
}
.ft-links a:hover { color: #ffffff; transform: translateX(3px); text-decoration: none; }
.ft-links a:hover::before { transform: translateX(2px); }

.ft-products { display: flex; flex-direction: column; gap: 0.6rem; }
.ft-product {
  display: flex;
  align-items: center;
  gap: 0.72rem;
  text-decoration: none;
  padding: 0.45rem;
  border-radius: 0.85rem;
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.07);
  transition: background 180ms ease, border-color 180ms ease, transform 180ms ease;
}
.ft-product:hover {
  background: rgba(255, 255, 255, 0.08);
  border-color: color-mix(in srgb, var(--shop-primary) 50%, rgba(255,255,255,0.18));
  transform: translateX(3px);
  text-decoration: none;
}
.ft-product-img {
  width: 50px;
  height: 50px;
  border-radius: 0.65rem;
  object-fit: contain;
  background: #ffffff;
  padding: 3px;
  flex-shrink: 0;
}
.ft-product-name {
  font-size: 0.79rem;
  font-weight: 600;
  color: #f1f5f9;
  line-height: 1.32;
  margin: 0 0 0.2rem;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.ft-product-price { font-size: 0.78rem; color: color-mix(in srgb, var(--shop-secondary) 78%, #fff); font-weight: 800; }
.ft-product-old { font-size: 0.69rem; color: #64748b; text-decoration: line-through; margin-left: 0.35rem; font-weight: 500; }

.ft-contact { display: flex; flex-direction: column; gap: 0.68rem; }
.ft-contact-item {
  display: flex;
  align-items: flex-start;
  gap: 0.65rem;
  font-size: 0.83rem;
  color: #cbd5e1;
  text-decoration: none;
  line-height: 1.48;
  transition: color 160ms ease;
}
.ft-contact-item:hover { color: #ffffff; text-decoration: none; }
.ft-contact-icon {
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: color-mix(in srgb, var(--shop-primary) 22%, rgba(255,255,255,0.05));
  color: color-mix(in srgb, var(--shop-secondary) 70%, #fff);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 0.6rem;
  flex-shrink: 0;
}

/* ── Section 4 : Marques & Tags rapides ── */
.ft-brands-band {
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  padding: 1rem 0;
  background: rgba(255, 255, 255, 0.015);
}
.ft-brands-row {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 0.5rem;
}
.ft-brands-label {
  font-size: 0.72rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: #94a3b8;
  margin-right: 0.35rem;
}
.ft-brand-tag {
  display: inline-flex;
  align-items: center;
  padding: 0.28rem 0.7rem;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: #cbd5e1;
  font-size: 0.75rem;
  font-weight: 600;
  text-decoration: none;
  transition: all 160ms ease;
}
.ft-brand-tag:hover {
  background: var(--shop-primary);
  border-color: var(--shop-primary);
  color: #fff;
  text-decoration: none;
}

/* ── Section 5 : Bottom Bar ── */
.ft-bottom {
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(0, 0, 0, 0.25);
}
.ft-bottom-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 1rem;
  padding: 1rem 0;
}
.ft-copyright { font-size: 0.78rem; color: #94a3b8; margin: 0; }
.ft-copyright a { color: color-mix(in srgb, var(--shop-secondary) 75%, #fff); font-weight: 700; text-decoration: none; }
.ft-copyright a:hover { text-decoration: underline; }
.ft-bottom-links { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; font-size: 0.76rem; }
.ft-bottom-links a { color: #94a3b8; text-decoration: none; }
.ft-bottom-links a:hover { color: #fff; }
.ft-payment { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
.ft-pay-pill {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.94);
  padding: 0.22rem 0.45rem;
  border-radius: 0.45rem;
  height: 28px;
}
.ft-pay-pill img { max-height: 20px; width: auto; display: block; }

#scrollUP {
  position: fixed;
  bottom: 5rem;
  right: 1.5rem;
  width: 44px;
  height: 44px;
  background: linear-gradient(135deg, var(--shop-primary), var(--shop-secondary));
  color: white;
  border-radius: 0.9rem;
  display: none;
  box-shadow: 0 8px 24px color-mix(in srgb, var(--shop-primary) 42%, transparent);
  text-decoration: none;
  z-index: 8000;
  border: 1px solid rgba(255, 255, 255, 0.25);
  cursor: pointer;
  transition: transform 200ms ease, box-shadow 200ms ease;
}
#scrollUP:hover { transform: translateY(-3px); box-shadow: 0 12px 28px color-mix(in srgb, var(--shop-primary) 55%, transparent); }
#scrollUP svg { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
</style>

<footer class="ft-root">

  <!-- ═══ 1. ENGAGEMENTS & GARANTIES ═══ -->
  <div class="ft-assurances">
    <div class="ft-container">
      <div class="ft-assurances-grid">
        <div class="ft-assurance-card">
          <div class="ft-assurance-icon"><i class="fa-solid fa-truck-fast"></i></div>
          <div>
            <div class="ft-assurance-title">Livraison Express</div>
            <div class="ft-assurance-sub">Expédition rapide partout en Tunisie</div>
          </div>
        </div>
        <div class="ft-assurance-card">
          <div class="ft-assurance-icon"><i class="fa-solid fa-shield-halved"></i></div>
          <div>
            <div class="ft-assurance-title">Garantie Officielle</div>
            <div class="ft-assurance-sub">Produits 100% authentiques &amp; certifiés</div>
          </div>
        </div>
        <div class="ft-assurance-card">
          <div class="ft-assurance-icon"><i class="fa-solid fa-lock"></i></div>
          <div>
            <div class="ft-assurance-title">Paiement Sécurisé</div>
            <div class="ft-assurance-sub">À la livraison, carte ou e-Dinar</div>
          </div>
        </div>
        <div class="ft-assurance-card">
          <div class="ft-assurance-icon"><i class="fa-solid fa-headset"></i></div>
          <div>
            <div class="ft-assurance-title">Conseil &amp; Support</div>
            <div class="ft-assurance-sub">Équipe réactive par tél &amp; WhatsApp</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══ 2. NEWSLETTER & BONS PLANS ═══ -->
  <div class="ft-newsletter-band">
    <div class="ft-container">
      <div class="ft-newsletter-box">
        <div>
          <span class="ft-nl-kicker"><i class="fa-solid fa-bolt"></i> Club Privilège</span>
          <h2 class="ft-nl-title">Recevez nos ventes flash &amp; arrivages en avant-première</h2>
          <p class="ft-nl-sub">Promotions exclusives, nouveaux produits High-Tech et codes promo directement par e-mail.</p>
        </div>
        <div>
          <form class="ft-nl-form" id="ft-newsletter-form" data-endpoint="<?php echo CHEMIN; ?>ajax/newsletter.php">
            <input type="email" name="email" class="ft-nl-input" placeholder="Votre adresse e-mail..." required aria-label="Adresse e-mail pour la newsletter">
            <button type="submit" class="ft-nl-btn">
              <span>S'inscrire</span>
              <i class="fa-solid fa-paper-plane"></i>
            </button>
          </form>
          <div class="ft-nl-msg" id="ft-newsletter-msg" role="status" aria-live="polite"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══ 3. CORPS DU FOOTER (6 ZONES) ═══ -->
  <div class="ft-main">
    <div class="ft-container">
      <div class="ft-grid">

        <!-- Zone 1 : Identité & Réseaux -->
        <div>
          <a href="<?php echo lienAccueil(); ?>" class="ft-logo">
            <img src="media/site/<?php echo $logo; ?>" alt="<?php echo htmlspecialchars($nom_site ?? 'Shop'); ?>">
          </a>
          <p class="ft-desc"><?php echo htmlspecialchars($description_site ?? "Votre expert en téléphonie, informatique et équipements High-Tech."); ?></p>
          <div class="ft-social">
            <?php
              $req_sn = "SELECT * FROM `social_network` WHERE `etat` = '1' ORDER BY `ordre`";
              $res_sn = executeRequete($req_sn);
              while ($res_sn && ($sn = mysqli_fetch_array($res_sn))):
                $sn_img = trim((string) photoSocialNetworkSite($sn['id']));
                $sn_url = lienSocialNetwork($sn['id']);
                $sn_low = strtolower($sn_url . ' ' . ($sn['raison'] ?? $sn['titre'] ?? ''));
                $sn_fa = 'fa-solid fa-share-nodes';
                if (strpos($sn_low, 'facebook') !== false) $sn_fa = 'fa-brands fa-facebook-f';
                elseif (strpos($sn_low, 'instagram') !== false) $sn_fa = 'fa-brands fa-instagram';
                elseif (strpos($sn_low, 'youtube') !== false) $sn_fa = 'fa-brands fa-youtube';
                elseif (strpos($sn_low, 'tiktok') !== false) $sn_fa = 'fa-brands fa-tiktok';
                elseif (strpos($sn_low, 'linkedin') !== false) $sn_fa = 'fa-brands fa-linkedin-in';
                elseif (strpos($sn_low, 'whatsapp') !== false) $sn_fa = 'fa-brands fa-whatsapp';
            ?>
              <a href="<?php echo htmlspecialchars($sn_url); ?>" target="_blank" rel="noopener" title="Réseau social" style="color:#f8fafc;">
                <?php if ($sn_img !== '' && strpos($sn_img, 'indispo') === false): ?>
                  <img src="<?php echo htmlspecialchars($sn_img); ?>" alt="">
                <?php else: ?>
                  <i class="<?php echo $sn_fa; ?>"></i>
                <?php endif; ?>
              </a>
            <?php endwhile; ?>
          </div>
          <div class="ft-quick-ctas">
            <?php if ($ft_whatsapp !== ''): ?>
              <a href="<?php echo htmlspecialchars(site_whatsapp_link('Bonjour, je souhaite un renseignement.')); ?>" target="_blank" rel="noopener" class="ft-quick-cta is-wa">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp
              </a>
            <?php endif; ?>
            <?php if ($ft_phone !== ''): ?>
              <a href="<?php echo htmlspecialchars(site_phone_href($ft_phone)); ?>" class="ft-quick-cta">
                <i class="fa-solid fa-phone"></i> Appeler
              </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Zone 2 : Catégories -->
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
            <li><a href="<?php echo lienCategorie(); ?>">Tout le catalogue</a></li>
          </ul>
        </div>

        <!-- Zone 3 : Services & Espace Client -->
        <div>
          <h3 class="ft-heading">Espace Client</h3>
          <ul class="ft-links">
            <?php if (isset($_SESSION['client_id'])): ?>
              <li><a href="<?php echo lienCompte(); ?>">Mon compte</a></li>
            <?php else: ?>
              <li><a href="<?php echo lienConnexion(); ?>">Connexion / Inscription</a></li>
            <?php endif; ?>
            <li><a href="<?php echo lienPanier(); ?>">Mon panier</a></li>
            <li><a href="<?php echo lienCommandeExpress(); ?>">Commande express</a></li>
            <?php if (module_actif('configurateur_camera')): ?>
              <li><a href="<?php echo $chemin_absolu; ?>configurateur-camera/">Configurateur caméras</a></li>
            <?php endif; ?>
            <?php if (module_actif('configurateur_pc')): ?>
              <li><a href="<?php echo $chemin_absolu; ?>configurateur-pc/">Configurateur PC</a></li>
            <?php endif; ?>
            <?php if (module_actif('diagnostic')): ?>
              <li><a href="<?php echo $chemin_absolu; ?>diagnostic-securite/">Diagnostic & conseil</a></li>
            <?php endif; ?>
            <li><a href="<?php echo lienApplications(); ?>">Applications</a></li>
            <li><a href="<?php echo lienContact(); ?>">Service client</a></li>
          </ul>
        </div>

        <!-- Zone 4 : Informations légales -->
        <div>
          <h3 class="ft-heading">Informations</h3>
          <ul class="ft-links">
            <li><a href="<?php echo lienContenu(2); ?>">À propos de nous</a></li>
            <li><a href="<?php echo lienContenu(26); ?>">Conditions de vente</a></li>
            <li><a href="<?php echo lienContenu(28); ?>">Confidentialité</a></li>
            <li><a href="<?php echo lienContenu(29); ?>">Mentions légales</a></li>
            <li><a href="<?php echo lienContenu(30); ?>">Politique de retour</a></li>
            <li><a href="<?php echo CHEMIN; ?>sitemap.xml">Plan du site</a></li>
          </ul>
        </div>

        <!-- Zone 5 : Offres & produits -->
        <div>
          <h3 class="ft-heading">Sélections</h3>
          <div class="ft-products">
            <?php
              $req_fp = "SELECT id, titre, link, photo, prix_vente, prix_promo FROM `produits` WHERE `etat`='1' ORDER BY (prix_promo > 0) DESC, note_avis DESC, id DESC LIMIT 4";
              $res_fp = executeRequete($req_fp);
              while ($res_fp && ($fp = mysqli_fetch_array($res_fp))):
                $fp_photo = !empty($fp['photo']) ? photoProduitsSite($fp['id']) : 'media/site/' . rawurlencode((string)($logo ?? ''));
                $fp_pv = floatval(str_replace([' ', ','], ['', '.'], (string) prixVenteProduits($fp['id'])));
                $fp_pp = floatval(str_replace([' ', ','], ['', '.'], (string) prixPromoProduits($fp['id'])));
                $fp_prix = ($fp_pp > 0) ? $fp_pp : $fp_pv;
                $fp_old = ($fp_pp > 0 && $fp_pv > $fp_pp) ? $fp_pv : 0;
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

        <!-- Zone 6 : Coordonnées & Horaires -->
        <div>
          <h3 class="ft-heading">Nous trouver</h3>
          <div class="ft-contact">
            <?php if (!empty($ft_phone_list)): ?>
              <?php foreach (array_slice($ft_phone_list, 0, 2) as $p_item): ?>
                <a href="<?php echo htmlspecialchars(site_phone_href($p_item['value'])); ?>" class="ft-contact-item">
                  <span class="ft-contact-icon"><i class="fa-solid fa-phone"></i></span>
                  <span><?php echo htmlspecialchars($p_item['value']); ?></span>
                </a>
              <?php endforeach; ?>
            <?php elseif ($ft_phone !== ''): ?>
              <a href="<?php echo htmlspecialchars(site_phone_href($ft_phone)); ?>" class="ft-contact-item">
                <span class="ft-contact-icon"><i class="fa-solid fa-phone"></i></span>
                <span><?php echo htmlspecialchars($ft_phone); ?></span>
              </a>
            <?php endif; ?>
            <?php if ($ft_email !== ''): ?>
              <a href="mailto:<?php echo htmlspecialchars($ft_email); ?>" class="ft-contact-item">
                <span class="ft-contact-icon"><i class="fa-solid fa-envelope"></i></span>
                <span><?php echo htmlspecialchars($ft_email); ?></span>
              </a>
            <?php endif; ?>
            <?php if ($ft_address !== ''): ?>
              <?php if ($ft_map !== ''): ?>
                <a href="<?php echo htmlspecialchars($ft_map); ?>" class="ft-contact-item" target="_blank" rel="noopener" title="Voir l'itinéraire">
              <?php else: ?>
                <span class="ft-contact-item">
              <?php endif; ?>
                <span class="ft-contact-icon"><i class="fa-solid fa-location-dot"></i></span>
                <span><?php echo htmlspecialchars($ft_address); ?></span>
              <?php echo $ft_map !== '' ? '</a>' : '</span>'; ?>
            <?php endif; ?>
            <?php if (!empty($ft_hours)): ?>
              <div class="ft-contact-item">
                <span class="ft-contact-icon"><i class="fa-solid fa-clock"></i></span>
                <span><?php echo htmlspecialchars($ft_hours); ?></span>
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- ═══ 4. MARQUES POPULAIRES ═══ -->
  <?php
    $res_ft_marques = executeRequete("SELECT raison, link FROM `marques` WHERE `etat` = '1' ORDER BY `ordre` ASC, `id` ASC LIMIT 14");
    $ft_marques = [];
    while ($res_ft_marques && ($m_row = mysqli_fetch_assoc($res_ft_marques))) {
        if (!empty($m_row['raison'])) $ft_marques[] = $m_row;
    }
    if (!empty($ft_marques)):
  ?>
  <div class="ft-brands-band">
    <div class="ft-container">
      <div class="ft-brands-row">
        <span class="ft-brands-label">Marques :</span>
        <?php foreach ($ft_marques as $mk): ?>
          <a href="<?php echo CHEMIN; ?>recherche.php?marque=<?php echo urlencode((string) ($mk['link'] ?? '')); ?>" class="ft-brand-tag">
            <?php echo htmlspecialchars($mk['raison']); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- ═══ 5. BARRE INFÉRIEURE ═══ -->
  <div class="ft-bottom">
    <div class="ft-container">
      <div class="ft-bottom-inner">
        <p class="ft-copyright"><?php echo $copyright ?? ''; ?> — Développé par <a href="https://maxsolving.com" target="_blank" rel="noopener">maxsolving</a></p>
        <div class="ft-bottom-links">
          <a href="<?php echo lienContenu(28); ?>">Confidentialité</a>
          <span>·</span>
          <a href="<?php echo lienContenu(26); ?>">CGV</a>
          <span>·</span>
          <a href="<?php echo lienContenu(29); ?>">Mentions légales</a>
        </div>
        <div class="ft-payment">
          <span style="font-size:.72rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:.06em; display:flex; align-items:center; gap:5px;">
            <i class="fa-solid fa-shield-halved" style="color:var(--shop-secondary);"></i> Paiement sécurisé
          </span>
          <?php
            $req_pay = "SELECT * FROM `moyens_paiement` WHERE `etat` = '1' AND `type` = '1' ORDER BY `id`";
            $res_pay = executeRequete($req_pay);
            if ($res_pay) {
                while ($pay = mysqli_fetch_array($res_pay)):
                  if (!empty($pay['url'])):
              ?>
                  <span class="ft-pay-pill">
                    <img src="media/paiement/<?php echo $pay['url']; ?>" alt="<?php echo htmlspecialchars($pay['moyen']); ?>" title="<?php echo htmlspecialchars($pay['moyen']); ?>">
                  </span>
              <?php
                  endif;
                endwhile;
            }
          ?>
        </div>
      </div>
    </div>
  </div>
</footer>

<script>
(function () {
  var form = document.getElementById('ft-newsletter-form');
  var msgBox = document.getElementById('ft-newsletter-msg');
  if (!form || !msgBox) return;
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    var btn = form.querySelector('.ft-nl-btn');
    var input = form.querySelector('input[name="email"]');
    var endpoint = form.getAttribute('data-endpoint') || 'ajax/newsletter.php';
    msgBox.className = 'ft-nl-msg';
    msgBox.textContent = '';
    if (btn) btn.disabled = true;
    try {
      var fd = new FormData(form);
      var res = await fetch(endpoint, { method: 'POST', body: fd, credentials: 'same-origin' });
      var data = await res.json();
      if (data && data.ok) {
        msgBox.className = 'ft-nl-msg is-ok';
        msgBox.textContent = data.message || 'Inscription confirmée !';
        if (input && !data.already) input.value = '';
      } else {
        msgBox.className = 'ft-nl-msg is-err';
        msgBox.textContent = (data && data.message) ? data.message : 'Erreur lors de l\'inscription.';
      }
    } catch (err) {
      msgBox.className = 'ft-nl-msg is-err';
      msgBox.textContent = 'Erreur réseau. Veuillez réessayer.';
    } finally {
      if (btn) btn.disabled = false;
    }
  });
})();
</script>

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
