<?php
/**
 * ============================================================
 * SHOP — Header 2026 (Tailwind v4)
 * ============================================================
 * Remplace progressivement top-bar.php + menu.php + banniere.php.
 * Stratégie : ce fichier est appelé à la place de banniere.php
 * sur les pages migrées. Les pages Bootstrap restent intactes.
 *
 * Usage : dans les pages PHP migrées, remplacer :
 *   <?php include('includes/top-bar.php'); ?>
 *   <?php include('includes/banniere.php'); ?>
 * Par :
 *   <?php include('includes/header-tw.php'); ?>
 * ============================================================
 */

// Récupérer le nombre d'articles du panier
$nbArticlesHeader = isset($nbArticles) ? intval($nbArticles) : 0;

// Récupérer les catégories parentes pour la nav
$nav_categories = [];
// Exclude promotional categories from main nav (managed only in admin)
$cat_type_cond = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND `type` != 'A' " : "";
$req_nav = "SELECT * FROM `categories_blog` WHERE `etat` = '1' AND `affichage_menu` = '1' AND `idparent`='0' AND `titre` NOT LIKE '%Promo%' AND `titre` NOT LIKE '%IPTV%' $cat_type_cond ORDER BY `ordre`";
$res_nav = executeRequete($req_nav);
while ($cat = mysqli_fetch_array($res_nav)) {
    $req_sub = "SELECT * FROM `categories_blog` WHERE `etat` = '1' AND `affichage_menu` = '1' AND `idparent`='".$cat['id']."' $cat_type_cond ORDER BY `ordre`";
    $res_sub = executeRequete($req_sub);
    $subs = [];
    while ($sub = mysqli_fetch_array($res_sub)) {
        $req_grandsub = "SELECT * FROM `categories_blog` WHERE `etat` = '1' AND `affichage_menu` = '1' AND `idparent`='".$sub['id']."' $cat_type_cond ORDER BY `ordre`";
        $res_grandsub = executeRequete($req_grandsub);
        $grand_subs = [];
        while ($grandsub = mysqli_fetch_array($res_grandsub)) {
            $grand_subs[] = $grandsub;
        }
        $sub['_subs'] = $grand_subs;
        $subs[] = $sub;
    }
    $cat['_subs'] = $subs;
    $nav_categories[] = $cat;
}

// Récupérer les pages de menu (exclure promos)
$nav_pages = [];
$req_pages = "SELECT * FROM `site_menu` WHERE `etat` = '1' AND `affichage_menu`='1' AND `idparent`='0' AND `titre` NOT LIKE '%Promo%' AND `titre` NOT LIKE '%IPTV%' ORDER BY `ordre`";
$res_pages = executeRequete($req_pages);
while ($page = mysqli_fetch_array($res_pages)) {
    $req_sub = "SELECT * FROM `site_menu` WHERE `etat` = '1' AND `affichage_menu`='1' AND `idparent`='".$page['id']."' ORDER BY `ordre`";
    $res_sub = executeRequete($req_sub);
    $sub_pages = [];
    while ($sp = mysqli_fetch_array($res_sub)) { $sub_pages[] = $sp; }
    $page['_subs'] = $sub_pages;
    $nav_pages[] = $page;
}

// Valeur de recherche courante
$search_val = (isset($_POST['action']) && $_POST['action'] == 'search') ? htmlspecialchars($_POST['recherche']) : '';
// Mode d'affichage du menu (Administration > Parametres > nav_layout)
$navLayout = (isset($nav_layout) && in_array($nav_layout, ['classique', 'compact', 'burger', 'vertical'], true)) ? $nav_layout : 'classique';
$navVerticalDefault = (isset($nav_vertical_default) && $nav_vertical_default === 'collapsed') ? 'collapsed' : 'expanded';
?>

<!-- ═══════════════════════════════════════════════════════════
     HEADER SHOP 2026 — Tailwind Version
     ═══════════════════════════════════════════════════════════ -->
<?php if ($navLayout !== 'classique'): ?>
<script>
document.body.classList.add('nav-mode-<?php echo $navLayout; ?>');
<?php if ($navLayout === 'vertical'): ?>
try {
    var savedSideNav = localStorage.getItem('sideNavCollapsed');
    if (savedSideNav === '1' || (savedSideNav === null && <?php echo ($navVerticalDefault === 'collapsed') ? 'true' : 'false'; ?>)) {
        document.body.classList.add('nav-collapsed');
    }
} catch (e) {}
window.toggleSideNavCollapsed = function () {
    var collapsed = document.body.classList.toggle('nav-collapsed');
    try { localStorage.setItem('sideNavCollapsed', collapsed ? '1' : '0'); } catch (e) {}
};
<?php endif; ?>
window.shToggleMega = function (btn) {
    var panel = document.getElementById('shMegaPanel');
    if (!panel) { return; }
    var open = panel.classList.toggle('open');
    if (btn) { btn.classList.toggle('open', open); }
};
document.addEventListener('click', function (e) {
    var panel = document.getElementById('shMegaPanel');
    if (panel && panel.classList.contains('open') && !e.target.closest('.sh-mega-wrap')) {
        panel.classList.remove('open');
        var b = document.querySelector('.sh-mega-btn');
        if (b) { b.classList.remove('open'); }
    }
});
</script>
<?php endif; ?>
<?php if ($navLayout === 'vertical'): ?>
<aside class="site-side-nav" aria-label="Navigation latérale">
  <div class="side-nav-heading">Catégories</div>
  <?php foreach ($nav_categories as $catV): ?>
    <a href="<?php echo lienCategories($catV['link']); ?>" class="side-nav-link lvl0"><span class="side-nav-icon"><?php if (!empty($catV['image'])): ?><img src="media/blog/<?php echo htmlspecialchars($catV['image'], ENT_QUOTES, 'UTF-8'); ?>" alt=""><?php else: ?><span class="side-nav-initial"><?php echo htmlspecialchars(mb_strtoupper(mb_substr(trim((string) $catV['titre']), 0, 1))); ?></span><?php endif; ?></span><span class="side-nav-label"><?php echo htmlspecialchars($catV['titre']); ?></span></a>
    <?php foreach (($catV['_subs'] ?? []) as $subV): ?>
      <a href="<?php echo lienCategorieEquipements($subV['link']); ?>" class="side-nav-link lvl1"><span class="side-nav-icon"><?php if (!empty($subV['image'])): ?><img src="media/blog/<?php echo htmlspecialchars($subV['image'], ENT_QUOTES, 'UTF-8'); ?>" alt=""><?php else: ?><span class="side-nav-dot"></span><?php endif; ?></span><span class="side-nav-label"><?php echo htmlspecialchars($subV['titre']); ?></span></a>
      <?php foreach (($subV['_subs'] ?? []) as $grandV): ?>
        <a href="<?php echo lienCategorieEquipements($grandV['link']); ?>" class="side-nav-link lvl2"><span class="side-nav-label"><?php echo htmlspecialchars($grandV['titre']); ?></span></a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  <?php endforeach; ?>
  <?php if (!empty($nav_pages)): ?>
  <div class="side-nav-heading">Pages</div>
  <?php foreach ($nav_pages as $pageV): ?>
    <a href="<?php echo (link_externePage($pageV['id']) != '') ? link_externePage($pageV['id']) : lienContenu($pageV['id']); ?>" class="side-nav-link lvl0 page-link"><span class="side-nav-icon"><span class="side-nav-initial"><?php echo htmlspecialchars(mb_strtoupper(mb_substr(trim(titrePage($pageV['id'])), 0, 1))); ?></span></span><span class="side-nav-label"><?php echo titrePage($pageV['id']); ?></span></a>
  <?php endforeach; ?>
  <?php endif; ?>
  <button type="button" class="side-nav-toggle" onclick="toggleSideNavCollapsed()" title="Réduire / agrandir le menu">
    <i class="fa fa-chevron-left side-nav-toggle-icon"></i>
  </button>
</aside>
<?php endif; ?>

<?php if (!empty($gtm_id) && preg_match('/^GTM-[A-Z0-9]+$/i', trim((string) $gtm_id))): ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo htmlspecialchars(strtoupper(trim((string) $gtm_id)), ENT_QUOTES); ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>

<!-- ══ PREMIUM PAGE LOADER 2026 ══ -->
<div id="shop-loader" class="shop-loader-overlay" role="status" aria-live="polite" aria-label="Chargement en cours">
  <div class="loader-aurora loader-aurora-1" aria-hidden="true"></div>
  <div class="loader-aurora loader-aurora-2" aria-hidden="true"></div>
  <div class="loader-content">
    <div class="loader-stage">
      <div class="loader-ring-outer" aria-hidden="true"></div>
      <div class="loader-ring-inner" aria-hidden="true"></div>
      <div class="loader-logo-pulse">
        <img src="media/site/<?php echo $logo; ?>" alt="<?php echo htmlspecialchars($nom_site ?? 'Chargement'); ?>">
      </div>
    </div>
    <div class="loader-meta">
      <?php if (!empty($nom_site)): ?>
        <div class="loader-brand"><?php echo htmlspecialchars($nom_site); ?></div>
      <?php endif; ?>
      <div class="loader-status">
        <span class="loader-dot" aria-hidden="true"></span>
        <span>Chargement</span>
      </div>
    </div>
    <div class="loader-progress" aria-hidden="true"></div>
  </div>
</div>

<script>
(function () {
  var dismissed = false;
  function hideLoader() {
    if (dismissed) return;
    dismissed = true;
    var loader = document.getElementById("shop-loader");
    if (!loader) return;
    loader.classList.add("hidden");
    setTimeout(function () {
      if (loader && loader.parentNode) loader.parentNode.removeChild(loader);
    }, 550);
  }
  window.addEventListener("load", function () {
    setTimeout(hideLoader, 260);
  });
  // Sécurité si une ressource tierce tarde à répondre
  setTimeout(hideLoader, 2400);
})();
</script>

<style>
  .shop-loader-overlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    background:
      radial-gradient(circle at 50% 42%, color-mix(in srgb, var(--shop-primary, #5A31F4) 10%, var(--shop-bg-base, #ffffff)), var(--shop-bg-base, #ffffff) 72%);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    transition: opacity 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                visibility 0.48s;
  }
  .shop-loader-overlay::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(color-mix(in srgb, var(--shop-primary, #5A31F4) 16%, transparent) 1px, transparent 1px);
    background-size: 26px 26px;
    opacity: 0.35;
    pointer-events: none;
  }
  html.dark .shop-loader-overlay {
    background:
      radial-gradient(circle at 50% 42%, color-mix(in srgb, var(--shop-primary, #7B5EF8) 16%, var(--shop-bg-base, #0D0B1A)), var(--shop-bg-base, #0D0B1A) 75%);
  }
  .shop-loader-overlay.hidden {
    opacity: 0;
    transform: scale(1.03);
    visibility: hidden;
    pointer-events: none;
  }

  .loader-aurora {
    position: absolute;
    width: 320px;
    height: 320px;
    border-radius: 50%;
    filter: blur(70px);
    opacity: 0.35;
    pointer-events: none;
    animation: loaderAuroraFloat 5s ease-in-out infinite alternate;
  }
  .loader-aurora-1 {
    background: var(--shop-primary, #5A31F4);
    top: 15%;
    left: 22%;
  }
  .loader-aurora-2 {
    background: var(--shop-secondary, #0EA5E9);
    bottom: 15%;
    right: 22%;
    animation-delay: -2.5s;
  }

  .loader-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.35rem;
    padding: 2rem;
  }

  .loader-stage {
    position: relative;
    width: 132px;
    height: 132px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .loader-ring-outer {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    padding: 3px;
    background: conic-gradient(from 0deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9), transparent 55%, var(--shop-accent, #F43F5E), var(--shop-primary, #5A31F4));
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    animation: loaderSpin 1.35s linear infinite;
  }
  .loader-ring-inner {
    position: absolute;
    inset: 9px;
    border-radius: 50%;
    border: 1.5px dashed color-mix(in srgb, var(--shop-primary, #5A31F4) 38%, transparent);
    animation: loaderSpinReverse 6s linear infinite;
  }
  .loader-logo-pulse {
    position: relative;
    width: 96px;
    height: 96px;
    border-radius: 1.65rem;
    background: color-mix(in srgb, var(--shop-surface, #ffffff) 92%, transparent);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid color-mix(in srgb, var(--shop-primary, #5A31F4) 20%, var(--shop-border, #e2e8f0));
    box-shadow:
      0 18px 40px -12px color-mix(in srgb, var(--shop-primary, #5A31F4) 38%, rgba(15, 23, 42, 0.16)),
      inset 0 1px 0 rgba(255, 255, 255, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.85rem;
    animation: loaderBreathe 2s ease-in-out infinite;
  }
  .loader-logo-pulse img {
    max-height: 54px;
    max-width: 72px;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
  }

  .loader-meta {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.35rem;
    text-align: center;
  }
  .loader-brand {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 1.05rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, var(--shop-text-primary, #0f172a), var(--shop-primary, #5A31F4));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }
  .loader-status {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.28rem 0.78rem;
    border-radius: 9999px;
    background: color-mix(in srgb, var(--shop-primary, #5A31F4) 9%, var(--shop-surface, #fff));
    border: 1px solid color-mix(in srgb, var(--shop-primary, #5A31F4) 22%, var(--shop-border, #e2e8f0));
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--shop-text-secondary, #64748b);
  }
  .loader-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--shop-primary, #5A31F4);
    box-shadow: 0 0 8px var(--shop-primary, #5A31F4);
    animation: loaderDotPulse 1.1s ease-in-out infinite;
  }

  .loader-progress {
    width: 180px;
    height: 5px;
    border-radius: 9999px;
    background: color-mix(in srgb, var(--shop-primary, #5A31F4) 16%, transparent);
    position: relative;
    overflow: hidden;
  }
  .loader-progress::after {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 45%;
    border-radius: 9999px;
    background: linear-gradient(90deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9), var(--shop-accent, #F43F5E));
    animation: loaderSlide 1.15s cubic-bezier(0.4, 0, 0.2, 1) infinite;
  }

  @keyframes loaderSpin {
    to { transform: rotate(360deg); }
  }
  @keyframes loaderSpinReverse {
    to { transform: rotate(-360deg); }
  }
  @keyframes loaderBreathe {
    0%, 100% { transform: scale(1); }
    50%      { transform: scale(1.045); }
  }
  @keyframes loaderDotPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50%      { transform: scale(1.45); opacity: 0.45; }
  }
  @keyframes loaderAuroraFloat {
    0%   { transform: translate(0, 0) scale(1); }
    100% { transform: translate(18px, -18px) scale(1.12); }
  }
  @keyframes loaderSlide {
    0%   { transform: translateX(-110%); }
    100% { transform: translateX(250%); }
  }
  @media (prefers-reduced-motion: reduce) {
    .loader-ring-outer, .loader-ring-inner, .loader-logo-pulse, .loader-dot, .loader-aurora, .loader-progress::after {
      animation: none !important;
    }
  }
</style>

<style>
  /* Inline styles spécifiques au header — évite de polluer le CSS global */
  #main-header {
    font-family: 'Inter', system-ui, sans-serif;
  }

  /* Top bar */
  .sh-topbar {
    background: var(--shop-primary);
    color: rgba(255,255,255,0.95);
    font-size: 0.8125rem;
    padding: 0.4rem 0;
    position: relative;
    z-index: 51;
  }
  html.dark .sh-topbar {
    background: color-mix(in srgb, var(--shop-primary) 60%, var(--shop-bg-alt-dark));
  }
  .sh-topbar a { color: rgba(255,255,255,0.9); text-decoration: none; }
  .sh-topbar a:hover { color: white; }

  /* Main header */
  .sh-header {
    position: sticky;
    top: 0;
    z-index: 50;
    background: color-mix(in srgb, var(--shop-surface) 92%, transparent);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--shop-border);
    transition: background 250ms ease, border-color 200ms ease;
  }
  html.dark .sh-header {
    background: color-mix(in srgb, var(--shop-surface) 88%, transparent);
    border-color: var(--shop-border);
  }

  .sh-header-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1.5rem;
    height: 68px;
    display: flex;
    align-items: center;
    gap: 1rem;
  }
  /* Accueil : header aligné sur les sections pleine largeur */
  .page-home .sh-header-inner,
  .page-home .sh-navbar-inner,
  .page-home .sh-topbar-inner { max-width: none !important; }

  /* Logo */
  .sh-logo img { max-height: 48px; width: auto; object-fit: contain; }

  /* Search */
  .sh-search {
    flex: 1;
    max-width: 540px;
    position: relative;
  }
  .sh-search-input {
    width: 100%;
    height: 42px;
    padding: 0 3rem 0 1rem;
    border-radius: 0.75rem;
    border: 1.5px solid var(--shop-border);
    background: var(--shop-bg-base);
    color: var(--shop-text-primary);
    font-family: inherit;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 200ms ease, box-shadow 200ms ease;
  }
  .sh-search-input::placeholder { color: var(--shop-text-disabled); }
  .sh-search-input:focus {
    border-color: var(--shop-primary);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--shop-primary) 15%, transparent);
  }
  .sh-search-btn {
    position: absolute;
    right: 0; top: 0; bottom: 0;
    width: 42px;
    display: flex; align-items: center; justify-content: center;
    background: var(--shop-primary);
    border: none;
    border-radius: 0 0.75rem 0.75rem 0;
    color: white;
    cursor: pointer;
    transition: background 200ms ease;
  }
  .sh-search-btn:hover { background: var(--shop-primary-hover); }

  /* Actions (icons) */
  .sh-actions { display: flex; align-items: center; gap: 0.5rem; margin-left: auto; }

  /* Cart button */
  .sh-cart {
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.625rem;
    padding: 0.5rem 1rem;
    border-radius: 0.75rem;
    background: var(--shop-primary);
    color: white;
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 200ms ease;
    white-space: nowrap;
  }
  .sh-cart:hover { background: var(--shop-primary-hover); transform: translateY(-1px); box-shadow: var(--shop-shadow-glow); color: white; text-decoration: none; }
  .sh-cart-badge {
    position: absolute;
    top: -6px; right: -6px;
    min-width: 20px; height: 20px;
    padding: 0 5px;
    background: var(--shop-accent);
    color: white;
    font-size: 0.6875rem;
    font-weight: 700;
    border-radius: 9999px;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--shop-surface);
  }

  /* Login btn */
  .sh-login {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 0.75rem;
    border: 1.5px solid var(--shop-border);
    color: var(--shop-text-primary);
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 200ms ease;
    white-space: nowrap;
  }
  .sh-login:hover { border-color: var(--shop-primary); color: var(--shop-primary); background: color-mix(in srgb, var(--shop-primary) 5%, transparent); text-decoration: none; }

  /* Dark mode toggle */
  .sh-dark-toggle {
    width: 38px; height: 38px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 0.625rem;
    border: 1.5px solid var(--shop-border);
    background: transparent;
    color: var(--shop-text-secondary);
    cursor: pointer;
    transition: all 200ms ease;
    flex-shrink: 0;
  }
  .sh-dark-toggle:hover { border-color: var(--shop-primary); color: var(--shop-primary); background: color-mix(in srgb, var(--shop-primary) 6%, transparent); }
  .sh-dark-toggle .icon-sun,
  .sh-dark-toggle .icon-moon {
    position: absolute; transition: all 300ms ease;
  }
  .sh-dark-toggle { position: relative; }
  .sh-dark-toggle .icon-sun  { opacity: 1; transform: rotate(0deg)   scale(1); }
  .sh-dark-toggle .icon-moon { opacity: 0; transform: rotate(-90deg) scale(0.7); }
  html.dark .sh-dark-toggle .icon-sun  { opacity: 0; transform: rotate(90deg) scale(0.7); }
  html.dark .sh-dark-toggle .icon-moon { opacity: 1; transform: rotate(0deg)   scale(1); }

  /* ── CONFIGURATEURS & COMPARATEUR HEADER PILLS ── */
  .sh-tool-pill {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    height: 38px;
    padding: 0 0.9rem;
    border-radius: 999px;
    color: #fff !important;
    font-weight: 700;
    font-size: 0.8125rem;
    text-decoration: none !important;
    white-space: nowrap;
    transition: transform 200ms ease, box-shadow 200ms ease, filter 200ms ease;
    overflow: hidden;
  }
  .sh-tool-pill.is-camera {
    background: linear-gradient(135deg, #f59e0b, #ea580c);
    box-shadow: 0 4px 14px rgba(245, 158, 11, 0.28);
  }
  .sh-tool-pill.is-pc {
    background: linear-gradient(135deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9));
    box-shadow: 0 4px 14px color-mix(in srgb, var(--shop-primary, #5A31F4) 30%, transparent);
  }
  .sh-tool-pill:hover {
    transform: translateY(-1px);
    filter: brightness(1.06);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.18);
  }
  .sh-tool-pill-icon { flex-shrink: 0; }
  .sh-compare-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 0.42rem;
    height: 38px;
    padding: 0 0.78rem;
    border-radius: 0.75rem;
    border: 1.5px solid var(--shop-border);
    background: var(--shop-surface);
    color: var(--shop-text-primary);
    font-size: 0.8125rem;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all 200ms ease;
    font-family: inherit;
  }
  .sh-compare-btn:hover,
  .sh-compare-btn.has-items {
    border-color: var(--shop-primary);
    color: var(--shop-primary);
    background: color-mix(in srgb, var(--shop-primary) 7%, var(--shop-surface));
  }
  .sh-compare-badge {
    position: absolute;
    top: -6px; right: -6px;
    min-width: 18px; height: 18px;
    padding: 0 4px;
    border-radius: 999px;
    background: var(--shop-secondary, #0EA5E9);
    color: #fff;
    font-size: 0.65rem;
    font-weight: 800;
    display: none;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--shop-surface);
  }
  .sh-drawer-tool-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0.55rem;
    margin-top: 1.25rem;
    padding-top: 1rem;
    border-top: 1px solid var(--shop-border);
  }
  .sh-drawer-tool-pill {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.55rem;
    width: 100%;
    padding: 0.7rem 1rem;
    border-radius: 0.85rem;
    color: #fff !important;
    font-weight: 700;
    font-size: 0.875rem;
    text-decoration: none !important;
    border: none;
    cursor: pointer;
    box-sizing: border-box;
    font-family: inherit;
  }
  .sh-drawer-tool-pill.is-camera { background: linear-gradient(135deg, #f59e0b, #ea580c); }
  .sh-drawer-tool-pill.is-pc { background: linear-gradient(135deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9)); }
  .sh-drawer-tool-pill.is-compare {
    background: color-mix(in srgb, var(--shop-primary, #5A31F4) 10%, var(--shop-surface));
    color: var(--shop-primary) !important;
    border: 1.5px solid color-mix(in srgb, var(--shop-primary, #5A31F4) 30%, transparent);
  }
  @media (max-width: 1360px) {
    .sh-tool-pill-text,
    .sh-compare-btn-text { display: none; }
    .sh-tool-pill { width: 38px; padding: 0; justify-content: center; }
    .sh-compare-btn { width: 38px; padding: 0; justify-content: center; }
  }

  /* ── NAV BAR ── */
  .sh-navbar {
    background: var(--shop-surface);
    border-bottom: 1px solid var(--shop-border);
    position: sticky;
    top: 68px;
    z-index: 49;
    transition: background 250ms ease;
  }
  html.dark .sh-navbar { background: var(--shop-surface); }

  .sh-navbar-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    height: 48px;
    /* overflow must stay visible so dropdowns appear above carousel */
    overflow: visible;
  }
  /* Horizontal scroll only on smaller screens where dropdowns are replaced by drawer */
  @media (max-width: 1199px) {
    .sh-navbar-inner { overflow-x: auto; overflow-y: visible; scrollbar-width: none; }
    .sh-navbar-inner::-webkit-scrollbar { display: none; }
  }

  /* Nav items */
  .sh-nav-item {
    position: relative;
  }
  .sh-nav-link {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.5rem 0.875rem;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--shop-text-primary);
    text-decoration: none;
    white-space: nowrap;
    transition: all 150ms ease;
    border: none;
    background: none;
    cursor: pointer;
    font-family: inherit;
  }
  .sh-nav-link:hover { background: color-mix(in srgb, var(--shop-primary) 8%, transparent); color: var(--shop-primary); text-decoration: none; }
  .sh-nav-link.active { color: var(--shop-primary); background: color-mix(in srgb, var(--shop-primary) 8%, transparent); }

  /* Dropdown */
  .sh-dropdown {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    min-width: 200px;
    background: var(--shop-surface);
    border: 1px solid var(--shop-border);
    border-radius: 0.875rem;
    box-shadow: var(--shop-shadow-card-hover);
    padding: 0.5rem;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-6px);
    transition: all 200ms ease;
    z-index: 100;
  }
  .sh-nav-item:hover .sh-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
  }
  .sh-dropdown-item {
    display: block;
    padding: 0.5rem 0.875rem;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    color: var(--shop-text-secondary);
    text-decoration: none;
    transition: all 150ms ease;
  }
  .sh-dropdown-item:hover { background: color-mix(in srgb, var(--shop-primary) 8%, transparent); color: var(--shop-primary); text-decoration: none; }

  /* Chevron */
  .sh-chevron { transition: transform 250ms ease; }
  .sh-nav-item:hover .sh-chevron { transform: rotate(180deg); }

  /* ── MOBILE ── */
  .sh-mobile-bar {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    background: var(--shop-surface);
    border-bottom: 1px solid var(--shop-border);
  }

  .sh-hamburger {
    width: 38px; height: 38px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    background: none;
    border: 1.5px solid var(--shop-border);
    border-radius: 0.625rem;
    padding: 8px;
    cursor: pointer;
    transition: all 200ms ease;
  }
  .sh-hamburger:hover { border-color: var(--shop-primary); }
  .sh-hamburger span {
    display: block;
    height: 1.5px;
    background: var(--shop-text-primary);
    border-radius: 9999px;
    transition: all 250ms ease;
  }
  .sh-hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(4.5px, 4.5px); }
  .sh-hamburger.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
  .sh-hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(4.5px, -4.5px); }

  /* Mobile drawer */
  .sh-mobile-drawer {
    position: fixed;
    top: 0; left: 0; bottom: 0;
    width: 300px;
    background: var(--shop-surface);
    z-index: 10000;
    padding: 1.5rem 1.5rem 5rem;
    transform: translateX(-100%);
    transition: transform 300ms cubic-bezier(0.22, 1, 0.36, 1);
    overflow-y: auto;
    box-shadow: 4px 0 32px rgba(0,0,0,0.15);
  }
  .sh-mobile-drawer.open { transform: translateX(0); }
  .sh-drawer-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: all 300ms ease;
    backdrop-filter: blur(2px);
  }
  .sh-drawer-overlay.open { opacity: 1; visibility: visible; }

  .sh-mobile-search {
    display: flex;
    gap: 0.5rem;
    background: var(--shop-bg-alt);
    border: 1.5px solid var(--shop-border);
    border-radius: 0.75rem;
    overflow: hidden;
    flex: 1;
  }
  .sh-mobile-search input {
    flex: 1;
    padding: 0.5rem 0.75rem;
    background: none;
    border: none;
    outline: none;
    color: var(--shop-text-primary);
    font-size: 0.9rem;
    font-family: inherit;
  }
  .sh-mobile-search button {
    padding: 0 0.875rem;
    background: var(--shop-primary);
    border: none;
    color: white;
    cursor: pointer;
  }

  .sh-drawer-nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 0.5rem;
    font-size: 0.9375rem;
    font-weight: 500;
    color: var(--shop-text-primary);
    border-bottom: 1px solid var(--shop-border);
    text-decoration: none;
  }
  .sh-drawer-nav-link:hover { color: var(--shop-primary); text-decoration: none; }
  .sh-drawer-sub-link {
    display: block;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    color: var(--shop-text-secondary);
    text-decoration: none;
    border-radius: 0.5rem;
  }
  .sh-drawer-sub-link:hover { background: color-mix(in srgb, var(--shop-primary) 8%, transparent); color: var(--shop-primary); text-decoration: none; }

  .sh-drawer-subs { display: none; }
  .sh-drawer-subs.open { display: block; }


  /* ── Modes d'affichage du menu (Administration > Paramètres) ── */
  /* Anti-debordement horizontal global (dropdowns des derniers items, etc.) */
  @media (min-width: 1024px) {
    html, body { overflow-x: hidden; overflow-x: clip; }
  }
  /* Dropdowns des items en bordure droite : alignes a droite (classe JS) */
  .sh-nav-item.dropdown-align-right .sh-dropdown { left: auto; right: 0; }
  .sh-burger-mode-btn { display: none; }
  body.nav-mode-burger .sh-burger-mode-btn { display: flex; }
  /* Classique : retour à la ligne (aucun défilement horizontal de la page) */
  body:not(.nav-mode-compact):not(.nav-mode-burger):not(.nav-mode-vertical) .sh-navbar-inner {
    flex-wrap: wrap; height: auto; min-height: 48px; padding-top: 4px; padding-bottom: 4px;
  }
  @media (min-width: 1024px) and (max-width: 1599px) {
    .sh-nav-link { padding: .5rem .6rem; font-size: .82rem; }
  }
  /* Burger : panneau latéral aussi sur desktop */
  @media (min-width: 1024px) {
    body.nav-mode-burger .sh-navbar { display: none !important; }
    body.nav-mode-burger .sh-mobile-drawer { display: block !important; }
    body.nav-mode-burger .sh-drawer-overlay { display: block; }
  }
  /* Compact : bouton + méga-menu */
  .sh-mega-wrap { position: relative; }
  .sh-mega-btn { display: flex; align-items: center; gap: .35rem; padding: .5rem .875rem; border-radius: .5rem; font-size: .875rem; font-weight: 600; color: var(--shop-primary); background: color-mix(in srgb, var(--shop-primary) 9%, transparent); border: 1.5px solid color-mix(in srgb, var(--shop-primary) 35%, transparent); cursor: pointer; font-family: inherit; white-space: nowrap; transition: all 150ms ease; }
  .sh-mega-btn:hover { background: color-mix(in srgb, var(--shop-primary) 16%, transparent); }
  .sh-mega-btn .sh-chevron { transition: transform 250ms ease; }
  .sh-mega-btn.open .sh-chevron { transform: rotate(180deg); }
  .sh-mega-panel { position: absolute; top: calc(100% + 10px); left: 50%; transform: translate(-50%, -6px); width: min(920px, 94vw); background: var(--shop-surface); border: 1px solid var(--shop-border); border-radius: 16px; box-shadow: 0 24px 60px rgba(15,23,42,.18); padding: 20px 22px; opacity: 0; visibility: hidden; transition: all 200ms ease; z-index: 120; }
  .sh-mega-panel.open { opacity: 1; visibility: visible; transform: translate(-50%, 0); }
  .sh-mega-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 14px 22px; }
  .sh-mega-col-title { font-weight: 700; font-size: .88rem; color: var(--shop-primary); text-decoration: none; display: block; margin-bottom: 4px; }
  .sh-mega-col-title:hover { text-decoration: underline; }
  .sh-mega-col-link { display: block; font-size: .82rem; color: var(--shop-text-secondary); text-decoration: none; padding: 3px 0; }
  .sh-mega-col-link:hover { color: var(--shop-primary); }
  .sh-mega-grand { font-size: .76rem; color: var(--shop-text-muted); padding-left: 10px; }
  /* Vertical : barre latérale fixe (grand écran), burger en dessous */
  .site-side-nav { display: none; }
  .side-nav-heading { font-size: .68rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: var(--shop-text-muted); margin: 14px 4px 6px; }
  .side-nav-logo { display: block; margin-bottom: 10px; padding: 0 4px; }
  .side-nav-logo img { max-height: 44px; width: auto; max-width: 100%; }
  .side-nav-link { display: flex; align-items: center; gap: 10px; padding: .45rem .6rem; border-radius: .55rem; color: var(--shop-text-primary); text-decoration: none; font-size: .88rem; font-weight: 500; transition: all 150ms ease; }
  .side-nav-icon { flex-shrink: 0; width: 27px; height: 27px; display: inline-flex; align-items: center; justify-content: center; }
  .side-nav-icon img { width: 27px; height: 27px; object-fit: cover; border-radius: 50%; border: 1.5px solid var(--shop-border); background: #fff; }
  .side-nav-initial { width: 27px; height: 27px; border-radius: 50%; background: color-mix(in srgb, var(--shop-primary) 14%, transparent); color: var(--shop-primary); display: inline-flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 800; }
  .side-nav-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--shop-text-muted); opacity: .55; }
  .side-nav-toggle { margin-top: auto; display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: .6rem; border: 1.5px solid var(--shop-border); border-radius: .65rem; background: color-mix(in srgb, var(--shop-primary) 7%, transparent); color: var(--shop-primary); font-weight: 700; font-size: .83rem; cursor: pointer; font-family: inherit; transition: all 150ms ease; position: sticky; bottom: 0; }
  .side-nav-toggle:hover { background: color-mix(in srgb, var(--shop-primary) 13%, transparent); }
  .side-nav-toggle-icon { transition: transform 200ms ease; flex-shrink: 0; }
  .side-nav-link:hover { background: color-mix(in srgb, var(--shop-primary) 9%, transparent); color: var(--shop-primary); text-decoration: none; }
  .side-nav-link.lvl0 { font-weight: 700; }
  .side-nav-link.lvl1 { padding-left: 1.3rem; font-size: .84rem; color: var(--shop-text-secondary); }
  .side-nav-link.lvl2 { padding-left: 2.1rem; font-size: .8rem; color: var(--shop-text-muted); }
  @media (min-width: 1200px) {
    body.nav-mode-vertical { padding-left: 238px; }
    body.nav-mode-vertical.nav-collapsed { padding-left: 80px; }
    body.nav-mode-vertical.nav-collapsed .site-side-nav { width: 80px; padding: 18px 10px 20px; align-items: center; }
    body.nav-mode-vertical.nav-collapsed .side-nav-logo { margin-bottom: 6px; }
    body.nav-mode-vertical.nav-collapsed .side-nav-logo img { max-height: 34px; }
    body.nav-mode-vertical.nav-collapsed .side-nav-heading,
    body.nav-mode-vertical.nav-collapsed .side-nav-label { display: none; }
    body.nav-mode-vertical.nav-collapsed .side-nav-link.lvl1,
    body.nav-mode-vertical.nav-collapsed .side-nav-link.lvl2 { display: none; }
    body.nav-mode-vertical.nav-collapsed .side-nav-link.page-link { display: none; }
    body.nav-mode-vertical.nav-collapsed .side-nav-link { justify-content: center; padding: .5rem; }
    body.nav-mode-vertical.nav-collapsed .side-nav-toggle { justify-content: center; }
    body.nav-mode-vertical.nav-collapsed .side-nav-toggle-icon { transform: rotate(180deg); }
    body.nav-mode-vertical .site-side-nav { display: flex; flex-direction: column; position: fixed; left: 0; top: 0; bottom: 0; width: 238px; z-index: 9000; background: var(--shop-surface); border-right: 1px solid var(--shop-border); overflow-y: auto; padding: 18px 16px 28px; box-shadow: 4px 0 24px rgba(15,23,42,.06); }
    body.nav-mode-vertical .sh-navbar { display: none !important; }
  }
  @media (max-width: 1199px) {
    body.nav-mode-vertical .sh-burger-mode-btn { display: flex; }
    body.nav-mode-vertical .sh-mobile-drawer { display: block !important; }
    body.nav-mode-vertical .sh-drawer-overlay { display: block; }
  }

  /* ── RESPONSIVE ── */
  @media (max-width: 1023px) {
    .sh-search { display: none; }
    .sh-login  { display: none; }
    .sh-navbar { display: none !important; }
    .sh-header { display: none !important; }
    .sh-mobile-bar { display: flex; }
    .sh-desktop-cart { display: none; }
    /* Hide logo and dark toggle inside the desktop header on mobile — they are shown in .sh-mobile-bar */
    .sh-header .sh-logo { display: none !important; }
    .sh-header .sh-dark-toggle { display: none !important; }
    .sh-header .sh-actions { display: none !important; }
    
    /* Topbar mobile adjustments */
    .sh-topbar-promo-text { font-size: 0.65rem !important; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 80%; display: inline-block; vertical-align: middle; }
    .sh-topbar-phone-number { display: none !important; }
    .sh-topbar-phone-link { padding: 0.2rem; }

    /* Prevent horizontal overflow on mobile */
    html, body { overflow-x: hidden !important; max-width: 100vw; }
    .main.main-content-wrapper { overflow-x: hidden; }
    .amado_product_area { overflow-x: hidden; }
  }
  @media (min-width: 1024px) {
    .sh-mobile-bar { display: none; }
    .sh-mobile-drawer { display: none !important; }
    .sh-drawer-overlay { display: none !important; }
  }

  /* Mobile bar — prevent overflow */
  @media (max-width: 1023px) {
    .sh-mobile-bar {
      flex-wrap: nowrap;
      overflow: visible;
      box-sizing: border-box;
      width: 100%;
      max-width: 100vw;
    }
    .sh-mobile-bar .sh-mobile-search {
      flex: 1 1 0;
      min-width: 0;
      max-width: none;
    }
    .sh-mobile-bar .sh-mobile-search input {
      min-width: 0;
      width: 100%;
    }
    .sh-mobile-bar > a,
    .sh-mobile-bar > button.sh-dark-toggle,
    .sh-mobile-bar > button.sh-hamburger {
      flex-shrink: 0;
    }
  }

  /* ── LIVE SEARCH DROPDOWN ─────────────────────────── */
  .ls-wrapper {
    position: relative;
    flex: 1;
    width: 100%;
  }
  .ls-wrapper-desktop { max-width: 540px; }
  /* Keep the sh-search inside wrapper flex-fitting */
  .ls-wrapper .sh-search { max-width: 100%; width: 100%; }
  .ls-wrapper .sh-mobile-search { position: relative; }

  .ls-dropdown {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    background: var(--shop-surface);
    border: 1px solid var(--shop-border);
    border-radius: 1rem;
    box-shadow: 0 8px 40px rgba(0,0,0,.14), 0 2px 8px rgba(0,0,0,.08);
    z-index: 2500;
    overflow: hidden;
    max-height: 480px;
    overflow-y: auto;
    animation: ls-fade-in 150ms ease;
  }
  @keyframes ls-fade-in {
    from { opacity:0; transform: translateY(-6px); }
    to   { opacity:1; transform: translateY(0); }
  }

  .ls-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.625rem 1rem;
    text-decoration: none;
    color: var(--shop-text-primary);
    transition: background 120ms ease;
    border-bottom: 1px solid var(--shop-border);
  }
  .ls-item:last-of-type { border-bottom: none; }
  .ls-item:hover,
  .ls-item:focus {
    background: color-mix(in srgb, var(--shop-primary) 7%, transparent);
    outline: none;
    text-decoration: none;
    color: var(--shop-text-primary);
  }

  .ls-item-img {
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    border-radius: 0.5rem;
    overflow: hidden;
    background: var(--shop-bg-alt);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .ls-item-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
  }

  .ls-item-info { flex: 1; min-width: 0; }
  .ls-item-title {
    font-size: 0.875rem;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 0.2rem;
  }
  .ls-item-price { display: flex; align-items: center; gap: 0.5rem; }
  .ls-price-main {
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--shop-primary);
  }
  .ls-price-old {
    font-size: 0.75rem;
    color: var(--shop-text-disabled);
    text-decoration: line-through;
  }
  .ls-price-badge {
    font-size: 0.6875rem;
    font-weight: 700;
    background: var(--shop-accent);
    color: white;
    padding: 1px 6px;
    border-radius: 999px;
  }

  .ls-item-arrow {
    color: var(--shop-text-disabled);
    flex-shrink: 0;
    transition: transform 150ms ease;
  }
  .ls-item:hover .ls-item-arrow,
  .ls-item:focus .ls-item-arrow { transform: translateX(3px); color: var(--shop-primary); }

  .ls-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.375rem;
    padding: 0.75rem 1rem;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--shop-primary);
    text-decoration: none;
    background: color-mix(in srgb, var(--shop-primary) 5%, transparent);
    border-top: 1px solid var(--shop-border);
    transition: background 120ms ease;
  }
  .ls-footer:hover { background: color-mix(in srgb, var(--shop-primary) 12%, transparent); text-decoration: none; color: var(--shop-primary); }

  .ls-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.625rem;
    padding: 1.25rem 1rem;
    color: var(--shop-text-secondary);
    font-size: 0.875rem;
  }

  /* Spinner */
  .ls-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 1.25rem;
    color: var(--shop-text-secondary);
    font-size: 0.875rem;
  }
  .ls-spinner {
    width: 18px; height: 18px;
    border: 2.5px solid var(--shop-border);
    border-top-color: var(--shop-primary);
    border-radius: 50%;
    animation: ls-spin 0.6s linear infinite;
    flex-shrink: 0;
  }
  @keyframes ls-spin { to { transform: rotate(360deg); } }

  /* Dark mode adjustments */
  [data-theme="dark"] .ls-dropdown {
    box-shadow: 0 8px 40px rgba(0,0,0,.4), 0 2px 8px rgba(0,0,0,.2);
  }

  /* Mobile search wrapper */
  @media (max-width: 1023px) {
    .ls-wrapper { max-width: 100%; flex: 1; }
  }

  /* ── SEARCH MODAL ────────────────────────────────── */
  .sh-search-modal {
    position: fixed; inset: 0;
    background: color-mix(in srgb, var(--shop-bg-base) 80%, transparent);
    backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    z-index: 2000;
    display: flex; flex-direction: column;
    opacity: 0; visibility: hidden;
    transition: all 300ms cubic-bezier(0.4, 0, 0.2, 1);
  }
  .sh-search-modal.active { opacity: 1; visibility: visible; }
  
  .sh-search-modal-inner {
    width: 100%; max-width: 600px; margin: 0 auto;
    padding: 1.5rem;
  }
  .sh-search-modal-header {
    display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;
  }
  .sh-search-modal-close {
    width: 40px; height: 40px; border-radius: 50%;
    background: var(--shop-bg-alt); border: none; color: var(--shop-text-primary);
    display: flex; align-items: center; justify-content: center; cursor: pointer;
  }
  .sh-search-modal-body { 
    position: relative; 
    z-index: 2050;
  }
  .sh-sm-input-wrap {
    position: relative; background: var(--shop-surface); border: 2px solid var(--shop-primary);
    border-radius: 1rem; padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.75rem;
    box-shadow: 0 10px 25px color-mix(in srgb, var(--shop-primary) 15%, transparent);
  }
  .sh-sm-input {
    flex: 1; background: none; border: none; outline: none;
    font-size: 1.125rem; font-weight: 600; color: var(--shop-text-primary); height: 44px;
    font-family: inherit;
  }
  .sh-sm-btn { background: var(--shop-primary); color: white; border: none; width: 44px; height: 44px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; cursor: pointer; }
</style>

<div id="main-header">

  <!-- ── TOP BAR ── -->
  <?php 
    $req_topbar = executeRequete("SELECT b.titre, b.icone FROM bloc_accueil b JOIN liste_sections s ON b.type_section = s.id WHERE s.titre = 'Texte Topbar' AND b.etat = '1' ORDER BY b.ordre LIMIT 1");
    if($req_topbar && $row_topbar = mysqli_fetch_assoc($req_topbar)):
        $txt_topbar = $row_topbar['titre'];
        $icone_topbar = $row_topbar['icone'];
  ?>
  <div class="sh-topbar">
    <div class="sh-topbar-inner" style="max-width:1400px; margin:0 auto; padding:0 1.5rem; display:flex; align-items:center; justify-content:space-between;">
      <span class="sh-topbar-promo-text">
        <?php 
          if (!empty($icone_topbar)) {
              echo '<i class="' . htmlspecialchars($icone_topbar) . '" style="margin-right: 8px;"></i>';
          }
          echo $txt_topbar; // We don't HTML escape here to allow emojis or basic formatting if needed
        ?>
      </span>
      <div style="display:flex; align-items:center; gap:1.25rem;">
        <?php 
          $display_phone = site_call_phone();
          if (!empty($display_phone)): 
        ?>
        <a href="<?php echo htmlspecialchars(site_phone_href($display_phone)); ?>" class="sh-topbar-phone-link" style="display:flex; align-items:center; gap:0.375rem;">
          <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
          <span class="sh-topbar-phone-number"><?php echo $display_phone; ?></span>
        </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- ── MAIN HEADER ── -->
  <header class="sh-header">
    <div class="sh-header-inner">

      <!-- Bouton menu (mode burger / repli vertical) -->
      <button type="button" class="sh-hamburger sh-burger-mode-btn" onclick="shToggleDrawer()" aria-label="Menu" style="flex-shrink:0;"><span></span><span></span><span></span></button>

      <!-- Logo -->
      <a href="<?php echo lienAccueil(); ?>" class="sh-logo" style="flex-shrink:0; text-decoration:none;">
        <img src="media/site/<?php echo $logo; ?>" alt="<?php echo $nom_site ?? 'Shop'; ?>" loading="eager">
      </a>

      <!-- Search (desktop) -->
      <div class="ls-wrapper ls-wrapper-desktop">
      <form action="<?php echo lienRecherche(); ?>" method="POST" class="sh-search">
        <input
          type="text"
          class="sh-search-input"
          name="recherche"
          placeholder="Rechercher smartphones, PC, accessoires..."
          value="<?php echo $search_val; ?>"
          autocomplete="off"
        >
        <input type="hidden" name="action" value="search">
        <button type="submit" class="sh-search-btn" aria-label="Rechercher">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </button>
    </form>
    </div>

      <!-- Actions -->
      <div class="sh-actions">

        <!-- Configurateurs & Comparateur (Desktop) -->
        <?php if (module_actif('configurateur_camera')): ?>
        <a href="<?php echo $chemin_absolu; ?>configurateur-camera/" class="sh-tool-pill is-camera" id="nav-diag-link" title="Configurer mon système surveillance">
          <svg class="sh-tool-pill-icon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          <span class="sh-tool-pill-text">Config. Caméras</span>
        </a>
        <?php endif; ?>
        <?php if (module_actif('configurateur_pc')): ?>
        <a href="<?php echo $chemin_absolu; ?>configurateur-pc/" class="sh-tool-pill is-pc" id="nav-pc-link" title="Configurateur PC sur mesure">
          <svg class="sh-tool-pill-icon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          <span class="sh-tool-pill-text">Configurateur PC</span>
        </a>
        <?php endif; ?>
        <?php if (module_actif('comparateur')): ?>
        <button type="button" class="sh-compare-btn" id="headerCompareBtn" onclick="window.headerOpenCompare && window.headerOpenCompare()" title="Comparateur de produits" aria-label="Comparateur de produits">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 0-2-2V9m0 0h18"/></svg>
          <span class="sh-compare-btn-text">Comparer</span>
          <span id="navCompareBadge" class="sh-compare-badge"></span>
        </button>
        <?php endif; ?>

        <!-- Dark mode toggle -->
        <button class="sh-dark-toggle" id="dark-mode-toggle" onclick="window.__toggleTheme()" aria-label="Toggle dark mode">
          <!-- Soleil -->
          <svg class="icon-sun" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/></svg>
          <!-- Lune -->
          <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>

        <!-- Login / Mon compte -->
        <?php if (isset($_SESSION['client_id'])): ?>
          <a href="<?php echo lienCompte(); ?>" class="sh-login">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Mon compte
          </a>
          <a href="<?php echo lienDeconnexion(); ?>" class="sh-login" title="Déconnexion" style="padding:0.5rem 0.625rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </a>
        <?php else: ?>
          <a href="<?php echo lienConnexion(); ?>" class="sh-login">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Connexion
          </a>
        <?php endif; ?>

        <!-- Panier -->
        <a href="<?php echo lienPanier(); ?>" class="sh-cart sh-desktop-cart">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          Panier
          <span id="navCartBadgeDesktop" class="sh-cart-badge" style="<?php echo ($nbArticlesHeader > 0) ? '' : 'display:none;'; ?>"><?php echo ($nbArticlesHeader > 0) ? $nbArticlesHeader : ''; ?></span>
        </a>

      </div>
    </div>
  </header>

  <!-- ── NAVBAR (Desktop) ── -->
  <nav class="sh-navbar" aria-label="Navigation principale">
    <div class="sh-navbar-inner">

      <?php $navCatIdx = 0; foreach ($nav_categories as $cat): $navCatIdx++; if ($navLayout === 'compact' && $navCatIdx > 5) { continue; } ?>
        <div class="sh-nav-item">
          <a href="<?php echo lienCategories($cat['link']); ?>" class="sh-nav-link">
            <?php echo htmlspecialchars($cat['titre']); ?>
            <?php if (!empty($cat['_subs'])): ?>
              <svg class="sh-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            <?php endif; ?>
          </a>
          <?php if (!empty($cat['_subs'])): ?>
            <div class="sh-dropdown">
              <?php foreach ($cat['_subs'] as $sub): ?>
                <a href="<?php echo lienCategorieEquipements($sub['link']); ?>" class="sh-dropdown-item" <?php echo !empty($sub['_subs']) ? 'style="font-weight:600; color:var(--shop-primary); margin-top:0.25rem;"' : ''; ?>>
                  <?php echo htmlspecialchars($sub['titre']); ?>
                </a>
                <?php if (!empty($sub['_subs'])): ?>
                  <div class="sh-dropdown-grandsubs" style="padding-left: 1rem; border-left: 2px solid var(--shop-border); margin: 0.25rem 0 0.5rem 0.5rem;">
                    <?php foreach ($sub['_subs'] as $grandsub): ?>
                      <a href="<?php echo lienCategorieEquipements($grandsub['link']); ?>" class="sh-dropdown-item" style="font-size: 0.8rem; padding: 0.35rem 0.75rem;">
                        <?php echo htmlspecialchars($grandsub['titre']); ?>
                      </a>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>

      <?php foreach ($nav_pages as $page): ?>
        <div class="sh-nav-item">
          <a href="<?php echo (link_externePage($page['id']) != '') ? link_externePage($page['id']) : lienContenu($page['id']); ?>" class="sh-nav-link">
            <?php echo titrePage($page['id']); ?>
            <?php if (!empty($page['_subs'])): ?>
              <svg class="sh-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            <?php endif; ?>
          </a>
          <?php if (!empty($page['_subs'])): ?>
            <div class="sh-dropdown">
              <?php foreach ($page['_subs'] as $sp): ?>
                <a href="<?php echo (link_externePage($sp['id']) != '') ? link_externePage($sp['id']) : lienContenu($sp['id']); ?>" class="sh-dropdown-item">
                  <?php echo titrePage($sp['id']); ?>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>

      <?php if ($navLayout === 'compact'): ?>
      <div class="sh-nav-item sh-mega-wrap">
        <button type="button" class="sh-mega-btn" onclick="shToggleMega(this)"><i class="fa fa-th-large"></i> Toutes les catégories <svg class="sh-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg></button>
        <div class="sh-mega-panel" id="shMegaPanel">
          <div class="sh-mega-grid">
          <?php foreach ($nav_categories as $catM): ?>
            <div>
              <a href="<?php echo lienCategories($catM['link']); ?>" class="sh-mega-col-title"><?php echo htmlspecialchars($catM['titre']); ?></a>
              <?php foreach (($catM['_subs'] ?? []) as $subM): ?>
                <a href="<?php echo lienCategorieEquipements($subM['link']); ?>" class="sh-mega-col-link"><?php echo htmlspecialchars($subM['titre']); ?></a>
                <?php foreach (($subM['_subs'] ?? []) as $grandM): ?>
                  <a href="<?php echo lienCategorieEquipements($grandM['link']); ?>" class="sh-mega-col-link sh-mega-grand">&#8250; <?php echo htmlspecialchars($grandM['titre']); ?></a>
                <?php endforeach; ?>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </nav>
  <script>
  // Aligner a droite les dropdowns des items proches du bord droit (anti-debordement)
  (function () {
      function alignDropdowns() {
          document.querySelectorAll('.sh-navbar-inner .sh-nav-item').forEach(function (item) {
              if (!item.querySelector('.sh-dropdown')) { return; }
              item.classList.remove('dropdown-align-right');
              var r = item.getBoundingClientRect();
              if (r.right + 210 > window.innerWidth) { item.classList.add('dropdown-align-right'); }
          });
      }
      alignDropdowns();
      window.addEventListener('resize', alignDropdowns);
  })();
  </script>

  <!-- ── MOBILE BAR (LOGO & ICONS) ── -->
  <div class="sh-mobile-bar" style="border-bottom: none; padding-bottom: 0.375rem;">

    <!-- Hamburger -->
    <button class="sh-hamburger" id="sh-hamburger-btn" onclick="shToggleDrawer()" aria-label="Menu">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <!-- Logo mobile -->
    <a href="<?php echo lienAccueil(); ?>" style="flex-shrink:0; text-decoration:none;">
      <img src="media/site/<?php echo $logo; ?>" alt="Shop" style="max-height:48px; width:auto;">
    </a>

    <div style="display:flex; align-items:center; gap:0.75rem; margin-left:auto;">
      <!-- Panier mobile -->
      <?php if (module_actif('comparateur')): ?>
      <button type="button" id="headerCompareBtnMobile" onclick="window.headerOpenCompare && window.headerOpenCompare()" style="position:relative; color:var(--shop-primary); background:none; border:none; padding:0.25rem; cursor:pointer;" aria-label="Comparateur de produits" title="Comparer">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 0-2-2V9m0 0h18"/></svg>
        <span id="navCompareBadgeMobile" style="position:absolute; top:-4px; right:-4px; min-width:16px; height:16px; background:var(--shop-secondary,#0EA5E9); color:white; font-size:0.625rem; font-weight:700; border-radius:9999px; display:none; align-items:center; justify-content:center; padding:0 3px;"></span>
      </button>
      <?php endif; ?>
      <a href="<?php echo lienPanier(); ?>" style="position:relative; color:var(--shop-primary); text-decoration:none; padding:0.25rem;" aria-label="Voir votre panier">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span id="navCartBadgeMobile" style="position:absolute; top:-4px; right:-4px; min-width:16px; height:16px; background:var(--shop-accent); color:white; font-size:0.625rem; font-weight:700; border-radius:9999px; display:<?php echo ($nbArticlesHeader > 0) ? 'flex' : 'none'; ?>; align-items:center; justify-content:center; padding:0 3px;"><?php echo ($nbArticlesHeader > 0) ? $nbArticlesHeader : ''; ?></span>
      </a>

      <!-- Dark toggle mobile -->
      <button class="sh-dark-toggle" onclick="window.__toggleTheme()" aria-label="Dark mode" style="flex-shrink:0;">
        <svg class="icon-sun" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/></svg>
        <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      </button>
    </div>

  </div>

  <!-- ── MOBILE BAR (SEARCH) — Direct Dropdown ── -->
  <div class="sh-mobile-bar" style="padding-top: 0.375rem; padding-bottom: 0.75rem; z-index: 52;">
    <div class="ls-wrapper" style="flex:1;">
      <form action="<?php echo lienRecherche(); ?>" method="POST" class="sh-mobile-search" style="display:flex; align-items:center; width:100%; height:44px; background:var(--shop-bg-base); border:1.5px solid var(--shop-border); border-radius:0.75rem; padding:0 1rem; cursor:text; gap:0.75rem; box-shadow:inset 0 1px 2px rgba(0,0,0,0.02);">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color:var(--shop-text-secondary); flex-shrink:0;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="recherche" placeholder="Rechercher smartphones, PC..." style="flex:1; background:transparent; border:none; outline:none; color:var(--shop-text-primary); font-size:0.9rem; font-family:inherit;" autocomplete="off">
        <input type="hidden" name="action" value="search">
      </form>
    </div>
  </div>

  <!-- ── OVERLAY ── -->
  <div class="sh-drawer-overlay" id="sh-overlay" onclick="shToggleDrawer()"></div>

  <!-- ── MOBILE DRAWER ── -->
  <div class="sh-mobile-drawer" id="sh-drawer" role="navigation" aria-label="Menu mobile">

    <!-- Drawer header -->
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
      <a href="<?php echo lienAccueil(); ?>" style="text-decoration:none;">
        <img src="media/site/<?php echo $logo; ?>" alt="Shop" style="max-height:40px;">
      </a>
      <button onclick="shToggleDrawer()" style="background:none; border:none; color:var(--shop-text-secondary); cursor:pointer; padding:0.25rem;" aria-label="Fermer">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>

    <!-- Drawer account -->
    <div style="margin-bottom:1rem; padding:0.75rem; background:color-mix(in srgb, var(--shop-primary) 8%, transparent); border-radius:0.75rem;">
      <?php if (isset($_SESSION['client_id'])): ?>
        <a href="<?php echo lienCompte(); ?>" style="display:flex; align-items:center; gap:0.5rem; font-weight:600; color:var(--shop-primary); text-decoration:none; font-size:0.9rem;">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Mon compte
        </a>
      <?php else: ?>
        <a href="<?php echo lienConnexion(); ?>" style="display:flex; align-items:center; gap:0.5rem; font-weight:600; color:var(--shop-primary); text-decoration:none; font-size:0.9rem;">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Se connecter
        </a>
      <?php endif; ?>
    </div>

    <!-- Drawer nav — catégories -->
    <?php if (!empty($nav_categories)): ?>
      <p style="font-size:0.6875rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--shop-text-secondary); margin-bottom:0.5rem;">Catégories</p>
      <?php foreach ($nav_categories as $i => $cat): ?>
        <div>
          <?php if (!empty($cat['_subs'])): ?>
            <button onclick="shToggleSub('cat-<?php echo $i; ?>')" class="sh-drawer-nav-link" style="width:100%; background:none; border:none; cursor:pointer; font-family:inherit;">
              <?php echo htmlspecialchars($cat['titre']); ?>
              <svg id="chevron-cat-<?php echo $i; ?>" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="transition:transform 250ms ease;"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="sh-drawer-subs" id="cat-<?php echo $i; ?>">
              <?php foreach ($cat['_subs'] as $sub): ?>
                <a href="<?php echo lienCategorieEquipements($sub['link']); ?>" class="sh-drawer-sub-link" <?php echo !empty($sub['_subs']) ? 'style="font-weight:600; color:var(--shop-primary);"' : ''; ?>>
                  → <?php echo htmlspecialchars($sub['titre']); ?>
                </a>
                <?php if (!empty($sub['_subs'])): ?>
                  <?php foreach ($sub['_subs'] as $grandsub): ?>
                    <a href="<?php echo lienCategorieEquipements($grandsub['link']); ?>" class="sh-drawer-sub-link" style="padding-left: 2rem; font-size: 0.8rem;">
                      - <?php echo htmlspecialchars($grandsub['titre']); ?>
                    </a>
                  <?php endforeach; ?>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <a href="<?php echo lienCategories($cat['link']); ?>" class="sh-drawer-nav-link">
              <?php echo htmlspecialchars($cat['titre']); ?>
            </a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <!-- Drawer nav — pages -->
    <?php if (!empty($nav_pages)): ?>
      <p style="font-size:0.6875rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--shop-text-secondary); margin:1rem 0 0.5rem;">Pages</p>
      <?php foreach ($nav_pages as $i => $page): ?>
        <div>
          <?php $plink = (link_externePage($page['id']) != '') ? link_externePage($page['id']) : lienContenu($page['id']); ?>
          <?php if (!empty($page['_subs'])): ?>
            <button onclick="shToggleSub('page-<?php echo $i; ?>')" class="sh-drawer-nav-link" style="width:100%; background:none; border:none; cursor:pointer; font-family:inherit;">
              <?php echo titrePage($page['id']); ?>
              <svg id="chevron-page-<?php echo $i; ?>" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="transition:transform 250ms ease;"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="sh-drawer-subs" id="page-<?php echo $i; ?>">
              <?php foreach ($page['_subs'] as $sp): ?>
                <a href="<?php echo (link_externePage($sp['id']) != '') ? link_externePage($sp['id']) : lienContenu($sp['id']); ?>" class="sh-drawer-sub-link">
                  → <?php echo titrePage($sp['id']); ?>
                </a>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <a href="<?php echo $plink; ?>" class="sh-drawer-nav-link">
              <?php echo titrePage($page['id']); ?>
            </a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (module_actif('configurateur_camera') || module_actif('configurateur_pc') || module_actif('comparateur')): ?>
      <div class="sh-drawer-tool-grid">
        <?php if (module_actif('configurateur_camera')): ?>
        <a href="<?php echo $chemin_absolu; ?>configurateur-camera/" class="sh-drawer-tool-pill is-camera">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Configurateur Caméras
        </a>
        <?php endif; ?>
        <?php if (module_actif('configurateur_pc')): ?>
        <a href="<?php echo $chemin_absolu; ?>configurateur-pc/" class="sh-drawer-tool-pill is-pc">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          Configurateur PC
        </a>
        <?php endif; ?>
        <?php if (module_actif('comparateur')): ?>
        <button type="button" class="sh-drawer-tool-pill is-compare" onclick="shToggleDrawer(); if(window.headerOpenCompare) window.headerOpenCompare();">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 0-2-2V9m0 0h18"/></svg>
          Comparateur de produits
        </button>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    <?php endif; ?>

  </div>

  <!-- Note: Le Search Modal Mobile a été supprimé au profit d'un dropdown direct -->

</div><!-- #main-header -->

<!-- ── HEADER JAVASCRIPT ── -->
<script>
(function() {
  // Highlight nav link actif
  var url = window.location.href;
  document.querySelectorAll('.sh-nav-link, .sh-drawer-nav-link').forEach(function(el) {
    if (el.href && el.href === url) {
      el.classList.add('active');
    }
  });

  // Mobile drawer toggle
  window.shToggleDrawer = function() {
    var drawer  = document.getElementById('sh-drawer');
    var overlay = document.getElementById('sh-overlay');
    var burger  = document.getElementById('sh-hamburger-btn');
    var isOpen  = drawer.classList.contains('open');
    drawer.classList.toggle('open', !isOpen);
    overlay.classList.toggle('open', !isOpen);
    burger.classList.toggle('open', !isOpen);
    document.body.style.overflow = isOpen ? '' : 'hidden';
  };

  // Mobile sub-menu toggle
  window.shToggleSub = function(id) {
    var el      = document.getElementById(id);
    var chevron = document.getElementById('chevron-' + id);
    var isOpen  = el.classList.contains('open');
    el.classList.toggle('open', !isOpen);
    if (chevron) chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
  };

  // Search Modal supprimé

  // Close drawer on resize to desktop
  var mq = window.matchMedia('(min-width: 1024px)');
  mq.addEventListener('change', function(e) {
    if (e.matches) {
      var drawer  = document.getElementById('sh-drawer');
      var overlay = document.getElementById('sh-overlay');
      var burger  = document.getElementById('sh-hamburger-btn');
      if (drawer)  drawer.classList.remove('open');
      if (overlay) overlay.classList.remove('open');
      if (burger)  burger.classList.remove('open');
      document.body.style.overflow = '';
    }
  });
})();
</script>

<!-- Live Search -->
<script>
  // Expose base path to live-search.js so it resolves the AJAX endpoint correctly
  window.__shopBasePath = '<?php echo rtrim($chemin_absolu, '/'); ?>/';
</script>
<script src="<?php echo $chemin_absolu; ?>dist/js/live-search.js?v=<?php echo time(); ?>" defer></script>
