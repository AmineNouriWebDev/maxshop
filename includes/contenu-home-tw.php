<?php // v1.1 Force Sync
/**
 * ============================================================
 * SHOP — Homepage Sections 2026 (Tailwind)
 * ============================================================
 * Remplace contenu.php sur la homepage.
 * Préserve toutes les requêtes SQL & fonctions PHP existantes.
 * Contenu alimenté depuis l'administration (aucun hard-code).
 *
 * Usage dans index.php (pages migrées) :
 *   <?php include('includes/contenu-home-tw.php'); ?>
 * ============================================================
 */
require_once __DIR__ . '/home-product-card.php';

$hp_home_settings = home_display_settings();
$hp_show_dividers = ($hp_home_settings['home_dividers'] === '1');
$hp_global_anim   = $hp_home_settings['home_anim'];

if (!function_exists('hp_format_creative_title')) {
    function hp_format_creative_title($rawTitle) {
        $clean = trim(strip_tags((string) $rawTitle));
        if ($clean === '') return '';
        $parts = preg_split('/\s+/u', $clean);
        if (count($parts) >= 2) {
            $last = array_pop($parts);
            return htmlspecialchars(implode(' ', $parts)) . ' <span class="hp-title-accent">' . htmlspecialchars($last) . '</span>';
        }
        return htmlspecialchars($clean);
    }
}

if (!function_exists('hp_bloc_dom_id')) {
    function hp_bloc_dom_id($bloc_id) {
        $ancre = trim((string) ancreBloc($bloc_id));
        return $ancre !== '' ? $ancre : ('hp-bloc-' . intval($bloc_id));
    }
}

if (!function_exists('hp_render_section_header')) {
    function hp_render_section_header($bloc_id, $bloc, $opts, $cfg = []) {
        $show_title = isset($cfg['force_title']) ? (bool) $cfg['force_title'] : (affichageTitreBloc($bloc_id) == '1');
        $badge_text = isset($cfg['badge_text']) ? trim((string) $cfg['badge_text']) : trim((string) ($bloc['badge_titre'] ?? ''));
        $badge_icon = isset($cfg['badge_icon']) ? trim((string) $cfg['badge_icon']) : trim((string) ($bloc['icone'] ?? ''));
        $force_badge = !empty($cfg['force_badge']);
        $subtitle = trim((string) ($opts['subtitle'] ?? ''));
        $see_all_url = isset($cfg['see_all_url']) ? trim((string) $cfg['see_all_url']) : '';
        $see_all_label = isset($cfg['see_all_label']) ? $cfg['see_all_label'] : 'Voir tout';
        $extra_right_html = isset($cfg['extra_right_html']) ? $cfg['extra_right_html'] : '';
        $custom_title = isset($cfg['custom_title']) ? $cfg['custom_title'] : null;

        if (!$show_title && $badge_text === '' && !$force_badge && $subtitle === '' && $see_all_url === '' && $extra_right_html === '') {
            return;
        }
        ?>
        <div class="hp-section-header">
          <div class="hp-section-head-main">
            <?php if ($badge_text !== '' || $force_badge): ?>
              <?php
                $b_txt = $badge_text !== '' ? $badge_text : 'Sélection';
                $b_ico = $badge_icon !== ''
                    ? '<i class="' . htmlspecialchars($badge_icon) . '"></i>'
                    : '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>';
              ?>
              <div class="hp-flash-badge<?php echo !empty($cfg['is_promo']) ? ' is-promo' : ''; ?>">
                <?php echo $b_ico; ?>
                <span><?php echo htmlspecialchars($b_txt); ?></span>
              </div>
            <?php endif; ?>
            <?php if ($show_title): ?>
              <h2 class="hp-section-title"><?php echo $custom_title !== null ? hp_format_creative_title($custom_title) : hp_format_creative_title(titreBloc($bloc_id)); ?></h2>
            <?php endif; ?>
            <?php if ($subtitle !== ''): ?>
              <p class="hp-section-subtitle"><?php echo htmlspecialchars($subtitle); ?></p>
            <?php endif; ?>
          </div>
          <?php if ($extra_right_html !== ''): ?>
            <?php echo $extra_right_html; ?>
          <?php elseif ($see_all_url !== ''): ?>
            <a href="<?php echo htmlspecialchars($see_all_url); ?>" class="hp-see-all">
              <span><?php echo htmlspecialchars($see_all_label); ?></span>
              <span class="hp-see-all-arrow" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
              </span>
            </a>
          <?php endif; ?>
        </div>
        <?php
    }
}
?>
<script>
(function () {
  try {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.documentElement.classList.add('hp-anim-ready');
  } catch (e) {}
})();
</script>
<style>
/* ═══════════════════════════════════════════════════════════
   HOMEPAGE 2026 — Styles
   ═══════════════════════════════════════════════════════════ */

.hp-body {
  background: var(--shop-bg-base);
  color: var(--shop-text-primary);
  font-family: 'Inter', system-ui, sans-serif;
  transition: background 250ms ease, color 200ms ease;
  overflow-x: clip;
}

/* ── Scroll Progress Bar ── */
.hp-scroll-progress {
  position: fixed;
  top: 0;
  left: 0;
  height: 3px;
  width: 0%;
  background: linear-gradient(90deg, var(--shop-primary), var(--shop-secondary), var(--shop-accent));
  z-index: 9999;
  pointer-events: none;
  transition: width 60ms linear;
}

/* ── Section wrapper ── */
.hp-section {
  position: relative;
  padding-top: var(--hp-section-pad, clamp(0.95rem, 1.8vw, 1.5rem));
  padding-bottom: var(--hp-section-pad, clamp(0.95rem, 1.8vw, 1.5rem));
}
/* Le hero est collé au header (surchargable par une option d'espacement du bloc) */
.hp-hero-wrap { padding-top: 0 !important; padding-bottom: 0 !important; }
.hp-container {
  position: relative;
  z-index: 1;
  width: 100%;
  max-width: var(--hp-container-max, none);
  margin: 0 auto;
  padding: 0 clamp(0.75rem, 2.2vw, 1.75rem);
}

/* ── En-tête de section & Bouton Voir tout ── */
.hp-body .hp-section-header {
  margin-bottom: 1.25rem;
  gap: 0.85rem;
  align-items: flex-end;
}
.hp-see-all {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.35rem 0.4rem 0.35rem 0.95rem;
  border-radius: 999px;
  border: 1px solid color-mix(in srgb, var(--shop-primary) 24%, var(--shop-border));
  background: color-mix(in srgb, var(--shop-surface) 85%, color-mix(in srgb, var(--shop-primary) 8%, transparent));
  color: var(--shop-text-primary);
  font-size: 0.82rem;
  font-weight: 700;
  text-decoration: none;
  white-space: nowrap;
  box-shadow: 0 3px 12px color-mix(in srgb, var(--shop-primary) 8%, transparent);
  transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}
.hp-see-all-arrow {
  width: 26px;
  height: 26px;
  border-radius: 50%;
  background: color-mix(in srgb, var(--shop-primary) 12%, transparent);
  color: var(--shop-primary);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.28s ease, background 0.28s ease, color 0.28s ease;
}
.hp-see-all:hover {
  background: var(--shop-primary);
  border-color: var(--shop-primary);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 8px 22px color-mix(in srgb, var(--shop-primary) 30%, transparent);
  text-decoration: none;
}
.hp-see-all:hover .hp-see-all-arrow {
  background: rgba(255,255,255,0.22);
  color: #fff;
  transform: translateX(3px);
}

/* ── Trust bar (Cards flottantes 2026) ── */
.hp-trust {
  background: linear-gradient(180deg, color-mix(in srgb, var(--shop-primary) 4%, var(--shop-surface)), var(--shop-surface));
  border-top: 1px solid var(--shop-border);
  border-bottom: 1px solid var(--shop-border);
  padding: 1rem 0;
}
.hp-trust-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.65rem; }
.hp-trust-item {
  width: calc(50% - 0.35rem);
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 0.8rem;
  padding: 0.72rem 0.9rem;
  border-radius: 1rem;
  background: var(--shop-surface);
  border: 1px solid color-mix(in srgb, var(--shop-border) 85%, transparent);
  box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
  transition: transform 260ms cubic-bezier(0.22, 1, 0.36, 1), border-color 260ms ease, box-shadow 260ms ease;
}
@media (min-width: 640px) { .hp-trust-item { width: calc(25% - 0.55rem); min-width: 210px; flex: 1 1 0; } }
.hp-trust-item:hover {
  border-color: color-mix(in srgb, var(--shop-primary) 40%, var(--shop-border));
  transform: translateY(-3px);
  box-shadow: 0 10px 24px -10px color-mix(in srgb, var(--shop-primary) 28%, transparent);
}
.hp-trust-icon {
  width: 44px; height: 44px;
  border-radius: 0.9rem;
  background: linear-gradient(135deg, color-mix(in srgb, var(--shop-primary) 14%, transparent), color-mix(in srgb, var(--shop-secondary) 12%, transparent));
  color: var(--shop-primary);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: transform 300ms cubic-bezier(0.22, 1, 0.36, 1), background 260ms ease, color 260ms ease;
}
.hp-trust-item:hover .hp-trust-icon {
  background: linear-gradient(135deg, var(--shop-primary), var(--shop-secondary));
  color: #fff;
  transform: scale(1.08) rotate(-4deg);
}
.hp-trust-label { font-size: 0.875rem; font-weight: 750; color: var(--shop-text-primary); line-height: 1.25; }
.hp-trust-sub   { font-size: 0.75rem;  color: var(--shop-text-secondary); margin-top: 2px; line-height: 1.3; }

/* ── Category cards (Dynamiques) ── */
.hp-categ-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 0.65rem;
}
@media (min-width: 640px) {
  .hp-categ-grid { gap: 0.8rem; }
}
.hp-categ-card {
  flex: 0 0 calc(33.333% - 0.45rem);
  min-width: 96px;
  padding: 1rem 0.45rem 0.85rem;
  --categ-accent: var(--shop-primary);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.6rem;
  border-radius: 1.25rem;
  background: var(--shop-surface);
  border: 1px solid var(--shop-border);
  text-decoration: none;
  color: var(--shop-text-primary);
  transition: transform 320ms cubic-bezier(0.175, 0.885, 0.32, 1.275),
              border-color 260ms ease,
              box-shadow 300ms ease,
              color 240ms ease;
  text-align: center;
  position: relative;
  overflow: hidden;
  box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
}
@media (min-width: 640px) {
  .hp-categ-card {
    flex: 0 0 calc(25% - 0.6rem);
    min-width: 118px;
    padding: 1.15rem 0.65rem 0.95rem;
  }
}
@media (min-width: 1024px) {
  .hp-categ-card { flex: 0 0 calc(11.111% - 0.72rem); min-width: 116px; max-width: 165px; }
}
.hp-categ-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at 50% 0%, color-mix(in srgb, var(--categ-accent) 16%, transparent), transparent 70%);
  opacity: 0;
  transition: opacity 300ms ease;
}
.hp-categ-card:hover {
  border-color: color-mix(in srgb, var(--categ-accent) 60%, var(--shop-border));
  transform: translateY(-6px);
  box-shadow: 0 16px 30px -12px color-mix(in srgb, var(--categ-accent) 34%, transparent);
  color: var(--categ-accent);
  text-decoration: none;
}
.hp-categ-card:hover::before { opacity: 1; }

.hp-categ-icon {
  width: 50px; height: 50px;
  border-radius: 1rem;
  background: linear-gradient(135deg, color-mix(in srgb, var(--categ-accent) 14%, transparent), color-mix(in srgb, var(--shop-secondary) 10%, transparent));
  border: 1px solid color-mix(in srgb, var(--categ-accent) 18%, transparent);
  display: flex; align-items: center; justify-content: center;
  color: var(--categ-accent);
  font-size: 1.45rem;
  transition: all 340ms cubic-bezier(0.22, 1, 0.36, 1);
  z-index: 2;
}
@media (min-width: 640px) {
  .hp-categ-icon {
    width: 60px; height: 60px;
    border-radius: 1.15rem;
    font-size: 1.8rem;
  }
}
.hp-categ-card:hover .hp-categ-icon {
  background: linear-gradient(135deg, var(--categ-accent), var(--shop-secondary));
  border-color: transparent;
  color: white;
  transform: scale(1.1) rotate(5deg);
  box-shadow: 0 8px 20px color-mix(in srgb, var(--categ-accent) 35%, transparent);
}
.hp-categ-name {
  font-size: 0.72rem;
  font-weight: 700;
  line-height: 1.25;
  z-index: 2;
}
@media (min-width: 640px) {
  .hp-categ-name { font-size: 0.82rem; }
}
.hp-categ-go {
  font-size: 0.68rem;
  font-weight: 700;
  color: var(--categ-accent);
  opacity: 0;
  transform: translateY(4px);
  transition: opacity 220ms ease, transform 220ms ease;
  z-index: 2;
}
.hp-categ-card:hover .hp-categ-go { opacity: 1; transform: translateY(0); }

/* ── Promo Banner (Glass Pill + Cinematic Hover) ── */
.hp-promo-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1.25rem;
}
@media (min-width: 768px) { .hp-promo-grid { grid-template-columns: 1fr 1fr; } }

.hp-promo-card {
  border-radius: 1.35rem;
  overflow: hidden;
  position: relative;
  height: 240px;
  min-height: 180px;
  display: flex;
  align-items: stretch;
  text-decoration: none;
  border: 1px solid color-mix(in srgb, var(--shop-border) 75%, transparent);
  box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.14);
  transition: transform 360ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 360ms ease, border-color 280ms ease;
}
@media (min-width: 768px) { .hp-promo-card { height: 300px; } }
@media (min-width: 1200px) { .hp-promo-card { height: 340px; } }
.hp-promo-card:hover {
  transform: translateY(-4px) scale(1.012);
  border-color: color-mix(in srgb, var(--shop-primary) 45%, var(--shop-border));
  box-shadow: 0 22px 44px -14px color-mix(in srgb, var(--shop-primary) 28%, rgba(15, 23, 42, 0.2));
}
.hp-promo-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  transition: transform 650ms cubic-bezier(0.22, 1, 0.36, 1);
}
.hp-promo-card:hover img { transform: scale(1.06); }
.hp-promo-ribbon {
  position: absolute;
  top: 0.85rem;
  left: 0.85rem;
  background: rgba(15, 23, 42, 0.72);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.22);
  color: white;
  padding: 0.42rem 0.85rem;
  font-size: clamp(0.75rem, 0.72rem + 0.25vw, 0.88rem);
  font-weight: 700;
  border-radius: 9999px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.22);
  z-index: 10;
  max-width: calc(100% - 1.7rem);
  line-height: 1.2;
  opacity: 0;
  transform: translateY(-6px);
  transition: transform 420ms cubic-bezier(0.16, 1, 0.3, 1), opacity 420ms ease, background 260ms ease;
  white-space: nowrap;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
}
.hp-promo-ribbon-text {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.hp-promo-ribbon-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: color-mix(in srgb, var(--shop-secondary) 75%, #fff);
  flex-shrink: 0;
}
.hp-promo-card.reveal-active .hp-promo-ribbon {
  opacity: 1;
  transform: translateY(0);
}
.hp-promo-card.reveal-active:hover .hp-promo-ribbon,
.hp-promo-card.reveal-active.hover-active .hp-promo-ribbon {
  background: var(--shop-primary);
  border-color: rgba(255,255,255,0.35);
}

.hp-promo-card-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(13,11,26,0.72) 0%, rgba(13,11,26,0.12) 45%, transparent 75%);
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  align-items: flex-start;
  padding: 1.15rem;
  opacity: 0;
  transition: opacity 280ms ease;
  z-index: 5;
}
.hp-promo-card:hover .hp-promo-card-overlay,
.hp-promo-card.hover-active .hp-promo-card-overlay {
  opacity: 1;
}
.hp-promo-badge { font-size: 0.75rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.8); margin-bottom: 0.375rem; }
.hp-promo-title {
  font-size: clamp(1.125rem, 1rem + 1vw, 1.5rem);
  font-weight: 800;
  color: white;
  line-height: 1.25;
  margin-bottom: 0.75rem;
  letter-spacing: -0.015em;
}
.hp-promo-cta {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.55rem 1.2rem;
  background: #ffffff;
  color: var(--shop-primary);
  border-radius: 9999px;
  font-size: 0.84rem;
  font-weight: 800;
  transition: all 340ms cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 8px 20px rgba(0,0,0,0.22);
  transform: translateY(14px);
  width: fit-content;
}
.hp-promo-cta svg { transition: transform 250ms ease; }
.hp-promo-card:hover .hp-promo-cta,
.hp-promo-card.hover-active .hp-promo-cta {
  transform: translateY(0);
}
.hp-promo-card .hp-promo-cta:hover {
  background: var(--shop-primary);
  color: white;
  transform: translateY(-2px);
}
.hp-promo-card .hp-promo-cta:hover svg { transform: translateX(4px); }

/* ── Horizontal product scroller (Equipements) ── */
.hp-scroller {
  display: flex;
  gap: 1rem;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  -webkit-overflow-scrolling: touch;
  padding-bottom: 0.5rem;
  scrollbar-width: none;
}
.hp-scroller::-webkit-scrollbar { display: none; }
.hp-scroller-item {
  scroll-snap-align: start;
  flex-shrink: 0;
  width: clamp(180px, 22vw, 240px);
}

/* ── Divider ── */
.hp-divider {
  height: 1px;
  background: linear-gradient(to right, transparent, var(--shop-border), transparent);
  margin: 0;
}

/* ── Section alt bg (dark-tint) ── */
.hp-section-alt { background: var(--shop-bg-alt); }

/* ── Options avancées des blocs (admin) ── */
.hp-opt-bg-alt {
  background: linear-gradient(180deg, var(--shop-bg-alt), color-mix(in srgb, var(--shop-bg-alt) 60%, var(--shop-bg-base)));
}
.hp-opt-bg-soft {
  background:
    radial-gradient(ellipse 70% 60% at 15% 15%, color-mix(in srgb, var(--shop-primary) 12%, transparent), transparent 65%),
    radial-gradient(ellipse 60% 50% at 85% 85%, color-mix(in srgb, var(--shop-secondary) 10%, transparent), transparent 65%),
    color-mix(in srgb, var(--shop-primary) 5%, var(--shop-bg-base));
}
.hp-opt-bg-dark {
  background:
    radial-gradient(ellipse 65% 60% at 80% 10%, color-mix(in srgb, var(--shop-primary) 28%, transparent), transparent 65%),
    radial-gradient(ellipse 50% 50% at 10% 90%, color-mix(in srgb, var(--shop-secondary) 18%, transparent), transparent 60%),
    #0b1120;
  color: #f8fafc;
}
.hp-opt-bg-primary {
  background:
    radial-gradient(circle at 88% 18%, rgba(255,255,255,0.16), transparent 45%),
    linear-gradient(135deg, var(--shop-primary), color-mix(in srgb, var(--shop-primary) 72%, #0f172a));
  color: #fff;
}
.hp-opt-bg-dark .hp-section-title,
.hp-opt-bg-primary .hp-section-title { color: #fff; }
.hp-opt-bg-dark .hp-section-subtitle,
.hp-opt-bg-primary .hp-section-subtitle { color: rgba(248, 250, 252, 0.78); }
.hp-opt-bg-dark .hp-title-accent {
  background: linear-gradient(135deg, #fff, color-mix(in srgb, var(--shop-secondary) 75%, #fff));
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}
.hp-opt-bg-primary .hp-title-accent { color: #fff; background: none; }
.hp-opt-bg-dark .hp-see-all,
.hp-opt-bg-primary .hp-see-all {
  background: rgba(255,255,255,0.12);
  border-color: rgba(255,255,255,0.24);
  color: #fff;
}
.hp-opt-bg-dark .hp-see-all-arrow,
.hp-opt-bg-primary .hp-see-all-arrow { background: rgba(255,255,255,0.18); color: #fff; }
.hp-opt-bg-dark .hp-card,
.hp-opt-bg-primary .hp-card { background: var(--shop-surface); color: var(--shop-text-primary); }
.hp-opt-bg-dark .hp-card-name a,
.hp-opt-bg-primary .hp-card-name a,
.hp-opt-bg-dark .hp-price-main,
.hp-opt-bg-primary .hp-price-main { color: var(--shop-text-primary); }
.hp-opt-bg-dark .hp-price-main,
.hp-opt-bg-primary .hp-price-main { color: var(--shop-primary); }
.hp-opt-pad-none { padding-top: 0 !important; padding-bottom: 0 !important; }
.hp-opt-pad-xs { padding-top: 0.35rem !important; padding-bottom: 0.35rem !important; }
.hp-opt-pad-sm { padding-top: 0.7rem !important; padding-bottom: 0.7rem !important; }
.hp-opt-pad-lg { padding-top: clamp(2rem, 4vw, 3.2rem) !important; padding-bottom: clamp(2rem, 4vw, 3.2rem) !important; }
.hp-opt-title-center .hp-section-header { justify-content: center; text-align: center; }
.hp-opt-title-center .hp-section-header > div { text-align: center; }
.hp-opt-title-sm .hp-section-title { font-size: 1.1rem; }
.hp-opt-title-lg .hp-section-title { font-size: clamp(1.4rem, 2.6vw, 2rem); }
@media (max-width: 767px) { .hp-opt-mobile-hide { display: none !important; } }
@media (min-width: 768px) { .hp-opt-desktop-hide { display: none !important; } }

/* ── Espacement des cartes (option par bloc) ── */
.hp-opt-gap-sm { --hp-gap: 0.55rem; }
.hp-opt-gap-md { --hp-gap: 0.8rem; }
.hp-opt-gap-lg { --hp-gap: 1.15rem; }

/* ── Témoignages clients ── */
.tm-section {
  padding-top: var(--hp-section-pad, clamp(0.9rem, 1.6vw, 1.35rem));
  padding-bottom: var(--hp-section-pad, clamp(0.9rem, 1.6vw, 1.35rem));
}
.tm-grid {
  display: grid;
  gap: 1rem;
  grid-template-columns: repeat(1, minmax(0, 1fr));
}
@media (min-width: 640px) { .tm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1024px) { .tm-grid { grid-template-columns: repeat(var(--tm-cols, 3), minmax(0, 1fr)); } }
.tm-layout-carousel .tm-grid {
  display: flex;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  padding-bottom: .5rem;
  -webkit-overflow-scrolling: touch;
}
.tm-layout-carousel .tm-card { flex: 0 0 min(85%, 360px); scroll-snap-align: start; }
.tm-card {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: .875rem;
  padding: 1.5rem;
  border-radius: 1.25rem;
  background: var(--shop-surface);
  border: 1px solid var(--shop-border);
  box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
}
.tm-quote-icon { color: var(--shop-primary); opacity: .25; }
.tm-stars { display: flex; gap: .15rem; color: #f59e0b; font-size: .95rem; }
.tm-message { margin: 0; color: var(--shop-text-primary); line-height: 1.65; font-size: .95rem; }
.tm-author { display: flex; align-items: center; gap: .75rem; margin-top: auto; padding-top: .5rem; border-top: 1px solid var(--shop-border); }
.tm-avatar {
  width: 42px; height: 42px; border-radius: 50%;
  object-fit: cover; flex-shrink: 0;
  background: color-mix(in srgb, var(--shop-primary) 12%, transparent);
  color: var(--shop-primary); display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: .95rem;
}
.tm-name { font-weight: 700; font-size: .9rem; color: var(--shop-text-primary); }
.tm-city { font-size: .78rem; color: var(--shop-text-secondary); }
.tm-product-link { font-size: .78rem; color: var(--shop-primary); text-decoration: none; }
.tm-product-link:hover { text-decoration: underline; }
.tm-wa-card { padding: .75rem; }
.tm-wa-shot {
  position: relative; display: block; overflow: hidden;
  border-radius: .9rem; background: #0b141a;
}
.tm-wa-shot img { display: block; width: 100%; height: auto; max-height: 360px; object-fit: cover; object-position: top; transition: transform .3s ease; }
.tm-wa-shot:hover img { transform: scale(1.02); }
.tm-wa-badge {
  position: absolute; top: .6rem; left: .6rem;
  display: inline-flex; align-items: center; gap: .35rem;
  background: #25D366; color: #fff; font-size: .7rem; font-weight: 700;
  padding: .3rem .55rem; border-radius: 999px;
}
.tm-wa-message { font-size: .875rem; color: var(--shop-text-secondary); margin: .6rem .25rem 0; }

/* WhatsApp style "vraie discussion" */
.tm-wa-chat { padding: 0; overflow: hidden; border: 1px solid #d1d7db; background: #efeae2; }
.tm-wa-chat-head { display:flex; align-items:center; justify-content:space-between; gap:.75rem; padding:.8rem 1rem; background:#075E54; color:#fff; }
.tm-wa-chat-head-left { display:flex; align-items:center; gap:.75rem; min-width:0; }
.tm-wa-chat-avatar { width:38px; height:38px; border-radius:50%; background:#cfd8dc; color:#075E54; display:flex; align-items:center; justify-content:center; font-weight:800; flex-shrink:0; }
.tm-wa-chat-name { font-weight:700; font-size:.92rem; line-height:1.2; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.tm-wa-chat-status { font-size:.72rem; opacity:.85; }
.tm-wa-badge-inline { position:static; background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.25); }
.tm-wa-chat-body { padding:1rem; display:flex; flex-direction:column; gap:.65rem; background-image:radial-gradient(rgba(0,0,0,.03) 1px, transparent 1px); background-size:18px 18px; min-height:180px; }
.tm-wa-bubble { max-width:88%; padding:.6rem .75rem .35rem; border-radius:.75rem; position:relative; box-shadow:0 1px .5px rgba(11,20,26,.13); font-size:.9rem; line-height:1.45; }
.tm-wa-bubble-in { align-self:flex-start; background:#fff; color:#111b21; border-top-left-radius:0; }
.tm-wa-bubble-in::before { content:""; position:absolute; left:-8px; top:0; width:0; height:0; border-top:8px solid #fff; border-left:8px solid transparent; }
.tm-wa-bubble-out { align-self:flex-end; background:#d9fdd3; color:#111b21; border-top-right-radius:0; }
.tm-wa-bubble-out::before { content:""; position:absolute; right:-8px; top:0; width:0; height:0; border-top:8px solid #d9fdd3; border-right:8px solid transparent; }
.tm-wa-bubble-author { font-size:.75rem; font-weight:700; color:#1f7a5a; margin-bottom:.2rem; }
.tm-wa-bubble-text { white-space:pre-line; }
.tm-wa-bubble-meta { display:flex; justify-content:flex-end; gap:.35rem; font-size:.68rem; color:#667781; margin-top:.25rem; align-items:center; }
.tm-wa-ticks { color:#53bdeb; font-weight:700; letter-spacing:-1px; }
.tm-wa-shot-inline { margin-top:.5rem; border-radius:.5rem; max-height:280px; }
.tm-wa-shot-inline img { max-height:280px; }

/* Bouton + modal avis client */
.tm-add-review-btn { display:inline-flex; align-items:center; gap:.5rem; padding:.7rem 1rem; border-radius:999px; border:1px solid color-mix(in srgb, var(--shop-primary) 35%, var(--shop-border)); background:var(--shop-primary); color:#fff; font-weight:700; font-size:.875rem; cursor:pointer; box-shadow:0 8px 20px color-mix(in srgb, var(--shop-primary) 22%, transparent); }
.tm-add-review-btn:hover { filter:brightness(.96); transform:translateY(-1px); }
.tm-review-modal { position:fixed; inset:0; z-index:4000; display:none; align-items:center; justify-content:center; padding:1rem; background:rgba(15,23,42,.55); }
.tm-review-modal.is-open { display:flex; }
.tm-review-dialog { width:min(100%, 640px); max-height:calc(100vh - 2rem); overflow:auto; background:var(--shop-surface, #fff); color:var(--shop-text-primary, #111827); border:1px solid var(--shop-border, #e5e7eb); border-radius:1.25rem; box-shadow:0 20px 60px rgba(0,0,0,.25); }
.tm-review-head { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; padding:1.1rem 1.25rem; border-bottom:1px solid var(--shop-border, #e5e7eb); }
.tm-review-title { margin:0; font-size:1.2rem; font-weight:800; color:var(--shop-text-primary, #111827); }
.tm-review-sub { margin:.25rem 0 0; font-size:.875rem; color:var(--shop-text-secondary, #6b7280); }
.tm-review-close { width:38px; height:38px; border-radius:10px; border:1px solid var(--shop-border,#e5e7eb); background:transparent; cursor:pointer; font-size:1.25rem; line-height:1; }
.tm-review-body { padding:1.1rem 1.25rem; }
.tm-review-grid { display:grid; grid-template-columns:1fr 1fr; gap:.85rem; }
@media (max-width:640px){ .tm-review-grid { grid-template-columns:1fr; } }
.tm-review-field { display:flex; flex-direction:column; gap:.35rem; }
.tm-review-field-full { grid-column:1 / -1; }
.tm-review-field label { font-size:.82rem; font-weight:700; color:var(--shop-text-primary, #111827); }
.tm-review-field input[type="text"], .tm-review-field input[type="email"], .tm-review-field select, .tm-review-field textarea { width:100%; padding:.75rem .85rem; border:1px solid var(--shop-border,#d1d5db); border-radius:.75rem; background:var(--shop-bg-base,#fff); color:var(--shop-text-primary,#111827); font:inherit; }
.tm-review-field textarea { min-height:120px; resize:vertical; }
.tm-review-actions { display:flex; align-items:center; gap:.75rem; margin-top:1rem; flex-wrap:wrap; }
.tm-review-submit { padding:.8rem 1.1rem; border-radius:.8rem; border:0; background:var(--shop-primary); color:#fff; font-weight:700; cursor:pointer; }
.tm-review-submit[disabled] { opacity:.7; cursor:wait; }
.tm-review-note { font-size:.78rem; color:var(--shop-text-secondary,#6b7280); }
.tm-review-alert { display:none; margin-top:.85rem; padding:.75rem .9rem; border-radius:.75rem; font-size:.875rem; }
.tm-review-alert.is-ok { display:block; background:#ecfdf5; color:#166534; border:1px solid #bbf7d0; }
.tm-review-alert.is-err { display:block; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
.tm-review-honeypot { position:absolute; left:-9999px; width:1px; height:1px; opacity:0; }

.tm-lightbox {
  position: fixed; inset: 0; z-index: 3000;
  display: none; align-items: center; justify-content: center;
  background: rgba(0,0,0,.82); padding: 1rem;
}
.tm-lightbox.is-open { display: flex; }
.tm-lightbox img { max-width: min(94vw, 560px); max-height: 90vh; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,.5); }
.tm-lightbox-close {
  position: absolute; top: 1rem; right: 1rem;
  width: 42px; height: 42px; border-radius: 50%;
  border: 1px solid rgba(255,255,255,.35); background: rgba(0,0,0,.35);
  color: #fff; font-size: 1.4rem; line-height: 1; cursor: pointer;
}


/* ── Flash sale / Section badge ── */
.hp-flash-header {
  display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
  margin-bottom: 2rem;
}
.hp-flash-badge {
  position: relative;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  gap: 0.42rem;
  width: fit-content;
  padding: 0.34rem 0.85rem;
  background: linear-gradient(135deg, var(--shop-primary), var(--shop-secondary));
  color: white;
  border-radius: 9999px;
  font-size: 0.74rem;
  font-weight: 800;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  box-shadow: 0 6px 18px -4px color-mix(in srgb, var(--shop-primary) 45%, transparent);
}
.hp-flash-badge.is-promo {
  background: linear-gradient(135deg, var(--shop-accent), color-mix(in srgb, var(--shop-accent) 70%, #ef4444));
  box-shadow: 0 6px 18px -4px color-mix(in srgb, var(--shop-accent) 45%, transparent);
}

/* ── Announce ticker (Dynamique) ── */
.hp-ticker {
  position: relative;
  background: linear-gradient(90deg, var(--shop-primary), color-mix(in srgb, var(--shop-primary) 75%, var(--shop-secondary)), var(--shop-primary));
  color: white;
  padding: 0.52rem 0;
  overflow: hidden;
  font-size: 0.84rem;
  font-weight: 600;
  letter-spacing: 0.015em;
  border-bottom: 1px solid rgba(255,255,255,0.14);
}
.hp-ticker::before,
.hp-ticker::after {
  content: '';
  position: absolute;
  top: 0; bottom: 0;
  width: 48px;
  z-index: 2;
  pointer-events: none;
}
.hp-ticker::before { left: 0; background: linear-gradient(to right, var(--shop-primary), transparent); }
.hp-ticker::after  { right: 0; background: linear-gradient(to left, var(--shop-primary), transparent); }
.hp-ticker-inner {
  display: flex;
  align-items: center;
  width: max-content;
  animation: ticker-scroll 32s linear infinite;
}
.hp-ticker-inner:hover { animation-play-state: paused; }
.hp-ticker-item { padding: 0 1.4rem; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.4rem; }
.hp-ticker-sep { padding: 0 0.2rem; opacity: 0.55; font-size: 0.7rem; }
@keyframes ticker-scroll {
  0%   { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
.hp-ticker-item a { color: inherit; text-decoration: none; padding: 0.15rem 0.55rem; border-radius: 999px; transition: background 200ms ease; }
.hp-ticker-item a:hover { background: rgba(255,255,255,0.16); text-decoration: none; }

  /* ═══ FAQ accordéon (type 13) ═══ */
  .hp-faq { width: 100%; max-width: 920px; margin-left: auto; margin-right: auto; display: grid; gap: 0.65rem; }
  .hp-faq-item {
    background: var(--shop-surface);
    border: 1px solid var(--shop-border);
    border-radius: 1rem;
    overflow: hidden;
    transition: border-color .2s ease, box-shadow .2s ease;
  }
  .hp-faq-item[open] {
    border-color: color-mix(in srgb, var(--shop-primary) 45%, var(--shop-border));
    box-shadow: 0 10px 30px color-mix(in srgb, var(--shop-primary) 10%, transparent);
  }
  .hp-faq-item summary {
    list-style: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 1.1rem 1.25rem;
    font-weight: 600;
    color: var(--shop-text-primary);
  }
  .hp-faq-item summary::-webkit-details-marker { display: none; }
  .hp-faq-icon {
    position: relative;
    flex: 0 0 26px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: color-mix(in srgb, var(--shop-primary) 12%, var(--shop-bg-base));
    border: 1px solid color-mix(in srgb, var(--shop-primary) 25%, var(--shop-border));
  }
  .hp-faq-icon::before,
  .hp-faq-icon::after {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    width: 10px;
    height: 2px;
    border-radius: 2px;
    background: var(--shop-primary);
    transform: translate(-50%, -50%);
    transition: transform .25s ease, opacity .25s ease;
  }
  .hp-faq-icon::after { transform: translate(-50%, -50%) rotate(90deg); }
  .hp-faq-item[open] .hp-faq-icon::after { transform: translate(-50%, -50%) rotate(0deg); opacity: 0; }
  .hp-faq-a {
    padding: 0 1.25rem 1.25rem;
    color: var(--shop-text-secondary, #6b7280);
    line-height: 1.7;
    font-size: .9375rem;
  }

  /* ═══ Produits en onglets (type 14) ═══ */
  .hp-tabs-nav {
    display: inline-flex;
    flex-wrap: wrap;
    gap: .35rem;
    padding: .35rem;
    border-radius: 999px;
    background: color-mix(in srgb, var(--shop-surface) 90%, var(--shop-bg-alt));
    border: 1px solid var(--shop-border);
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    margin-bottom: 1.15rem;
    max-width: 100%;
  }
  @media (max-width: 639px) {
    .hp-tabs-nav { border-radius: 1rem; width: 100%; }
  }
  .hp-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .52rem 1.05rem;
    border-radius: 999px;
    border: 1px solid transparent;
    background: transparent;
    color: var(--shop-text-secondary);
    cursor: pointer;
    font-weight: 700;
    font-size: .84rem;
    transition: background .22s ease, color .22s ease, box-shadow .22s ease, transform .2s ease;
  }
  .hp-tab-btn:hover { color: var(--shop-primary); background: color-mix(in srgb, var(--shop-primary) 7%, transparent); }
  .hp-tab-btn[aria-selected="true"] {
    background: linear-gradient(135deg, var(--shop-primary), color-mix(in srgb, var(--shop-primary) 80%, var(--shop-secondary)));
    color: #fff;
    box-shadow: 0 6px 18px color-mix(in srgb, var(--shop-primary) 34%, transparent);
  }
  .hp-tab-count {
    font-size: .7rem;
    font-weight: 800;
    padding: .08rem .42rem;
    border-radius: 999px;
    background: color-mix(in srgb, var(--shop-primary) 12%, transparent);
    color: var(--shop-primary);
  }
  .hp-tab-btn[aria-selected="true"] .hp-tab-count {
    background: rgba(255,255,255,0.22);
    color: #fff;
  }
  .hp-tabs-panel[hidden] { display: none; }
  .hp-tabs-panel { animation: hpFadeIn .25s ease; }
  @keyframes hpFadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }
  /* ═══ Grilles produits — dispositions admin (grid/carousel/list/compact/spotlight) ═══ */
  .hp-products-grid {
    display: grid;
    gap: var(--hp-gap, 0.55rem);
    grid-template-columns: repeat(var(--hp-cols-mobile, 2), minmax(0, 1fr));
    align-items: stretch;
  }
  @media (min-width: 640px) {
    .hp-products-grid { grid-template-columns: repeat(var(--hp-cols-tablet, 3), minmax(0, 1fr)); }
  }
  @media (min-width: 1024px) {
    .hp-products-grid { grid-template-columns: repeat(var(--hp-cols, 3), minmax(0, 1fr)); }
  }

  /* Carrousel horizontal + flèches */
  .hp-carousel-wrap { position: relative; }
  .hp-products-grid.hp-layout-carousel {
    display: flex;
    gap: var(--hp-gap, 0.6rem);
    overflow-x: auto;
    overflow-y: hidden;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    padding: 3px 2px 0.55rem;
    scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
  }
  .hp-products-grid.hp-layout-carousel::-webkit-scrollbar { display: none; }
  .hp-products-grid.hp-layout-carousel > .hp-card {
    flex: 0 0 calc((100% - var(--hp-gap, 0.6rem)) / 2);
    min-width: 0;
    scroll-snap-align: start;
  }
  @media (min-width: 640px) {
    .hp-products-grid.hp-layout-carousel > .hp-card {
      flex-basis: calc((100% - 2 * var(--hp-gap, 0.6rem)) / 3);
    }
  }
  @media (min-width: 1024px) {
    .hp-products-grid.hp-layout-carousel > .hp-card {
      flex-basis: calc((100% - (var(--hp-cols, 4) - 1) * var(--hp-gap, 0.6rem)) / var(--hp-cols, 4));
    }
  }
  .hp-carousel-btn {
    position: absolute;
    top: 42%;
    transform: translateY(-50%);
    z-index: 8;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1px solid var(--shop-border);
    background: var(--shop-surface);
    color: var(--shop-text-primary);
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.14);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.94;
    transition: opacity 0.2s ease, transform 0.2s ease, background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
  }
  .hp-carousel-btn:hover {
    background: var(--shop-primary);
    border-color: var(--shop-primary);
    color: #fff;
    transform: translateY(-50%) scale(1.06);
  }
  .hp-carousel-btn.is-hidden { opacity: 0; pointer-events: none; }
  .hp-carousel-btn--prev { left: -6px; }
  .hp-carousel-btn--next { right: -6px; }
  @media (max-width: 767px) {
    .hp-carousel-btn { width: 32px; height: 32px; }
    .hp-carousel-btn--prev { left: 2px; }
    .hp-carousel-btn--next { right: 2px; }
  }

  /* Liste : cartes horizontales sur 2 colonnes */
  .hp-products-grid.hp-layout-list {
    grid-template-columns: 1fr;
    gap: var(--hp-gap, 0.6rem);
  }
  @media (min-width: 768px) {
    .hp-products-grid.hp-layout-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  .hp-layout-list > .hp-card { flex-direction: row; align-items: stretch; border-radius: 1rem; }
  .hp-layout-list > .hp-card .hp-card-img-wrap {
    width: 36%;
    min-width: 108px;
    max-width: 170px;
    aspect-ratio: auto;
    min-height: 122px;
  }
  .hp-layout-list > .hp-card .hp-card-img-wrap img { padding: 0.45rem; }
  .hp-layout-list > .hp-card .hp-card-body { padding: 0.7rem 0.8rem; min-width: 0; }
  .hp-layout-list > .hp-card .hp-card-name { font-size: 0.84rem; line-height: 1.38; margin-bottom: 0.45rem; }
  .hp-layout-list > .hp-card .hp-price-main { font-size: 1rem; }
  .hp-layout-list > .hp-card .hp-price-row { margin-bottom: 0.5rem; gap: 0.35rem; }
  .hp-layout-list > .hp-card .hp-card-btn-row { flex-direction: row; flex-wrap: wrap; gap: 0.4rem; }
  .hp-layout-list > .hp-card .hp-btn-cart { flex: 1 1 100%; }
  @media (min-width: 1024px) {
    .hp-layout-list > .hp-card .hp-card-btn-row { flex-wrap: nowrap; }
    .hp-layout-list > .hp-card .hp-btn-cart { flex: 1 1 auto; width: auto; }
    .hp-layout-list > .hp-card .hp-btn-detail { flex: 0 0 auto; width: auto; }
  }

  /* Grille compacte / dense */
  .hp-products-grid.hp-layout-compact {
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: calc(var(--hp-gap, 0.55rem) * 0.9);
  }
  @media (min-width: 640px) {
    .hp-products-grid.hp-layout-compact { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
  }
  @media (min-width: 1024px) {
    .hp-products-grid.hp-layout-compact { grid-template-columns: repeat(auto-fill, minmax(178px, 1fr)); }
  }
  .hp-layout-compact > .hp-card { border-radius: 0.95rem; }
  .hp-layout-compact > .hp-card .hp-card-body { padding: 0.55rem 0.6rem 0.65rem; }
  .hp-layout-compact > .hp-card .hp-card-name { font-size: 0.78rem; line-height: 1.35; margin-bottom: 0.4rem; }
  .hp-layout-compact > .hp-card .hp-price-main { font-size: 0.98rem; }
  .hp-layout-compact > .hp-card .hp-price-old { font-size: 0.72rem; }
  .hp-layout-compact > .hp-card .hp-price-row { gap: 0.28rem; margin-bottom: 0.45rem; }
  .hp-layout-compact > .hp-card .hp-btn-cart,
  .hp-layout-compact > .hp-card .hp-btn-detail { padding: 0.46rem 0.5rem; font-size: 0.74rem; }
  .hp-layout-compact > .hp-card .hp-badge { font-size: 0.6rem; padding: 0.15rem 0.45rem; }

  /* Vitrine : premier produit mis en avant (2x2) */
  .hp-products-grid.hp-layout-spotlight { grid-auto-flow: dense; }
  .hp-layout-spotlight > .hp-card--featured { grid-column: span 2; grid-row: span 2; }
  .hp-layout-spotlight > .hp-card--featured .hp-card-img-wrap { aspect-ratio: 4 / 3; }
  .hp-layout-spotlight > .hp-card--featured .hp-card-name { font-size: 1.05rem; -webkit-line-clamp: 3; }
  .hp-layout-spotlight > .hp-card--featured .hp-price-main { font-size: 1.5rem; }
  @media (max-width: 639px) {
    .hp-layout-spotlight > .hp-card--featured { grid-row: auto; }
    .hp-layout-spotlight > .hp-card--featured .hp-card-img-wrap { aspect-ratio: 16 / 9; }
    .hp-layout-spotlight > .hp-card--featured .hp-card-img-wrap img { padding: 0.5rem; }
  }
  @media (min-width: 768px) {
    .hp-layout-spotlight > .hp-card--featured .hp-card-body { padding: 1.15rem 1.3rem 1.3rem; }
    .hp-layout-spotlight > .hp-card--featured .hp-btn-cart,
    .hp-layout-spotlight > .hp-card--featured .hp-btn-detail { padding: 0.68rem 1rem; font-size: 0.88rem; }
  }

  /* ═══ Bento éditorial (type 15) ═══ */
  .hp-bento {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    grid-auto-rows: minmax(150px, 1fr);
    gap: 0.65rem;
  }
  .hp-bento-item {
    position: relative;
    display: block;
    min-height: 180px;
    border-radius: 1.25rem;
    overflow: hidden;
    background: var(--shop-bg-alt);
    isolation: isolate;
  }
  .hp-bento-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .55s cubic-bezier(.2, .7, .2, 1);
  }
  .hp-bento-item:hover img { transform: scale(1.045); }
  .hp-bento-item--feature { grid-column: span 2; grid-row: span 2; }
  .hp-bento-item--wide { grid-column: span 2; }
  .hp-bento-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,.78) 0%, rgba(0,0,0,.28) 45%, rgba(0,0,0,.04) 75%);
    z-index: 1;
  }
  .hp-bento-content {
    position: absolute;
    left: 1.25rem;
    right: 1.25rem;
    bottom: 1.1rem;
    z-index: 2;
    color: #fff;
  }
  .hp-bento-kicker {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    opacity: .85;
    margin-bottom: .35rem;
  }
  .hp-bento-title { font-size: clamp(1rem, 1.6vw, 1.35rem); font-weight: 800; line-height: 1.2; }
  .hp-bento-subtitle { font-size: .8125rem; opacity: .85; margin-top: .25rem; }
  .hp-bento-arrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    margin-top: .75rem;
    border-radius: 50%;
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.3);
    backdrop-filter: blur(6px);
    transition: transform .2s ease, background .2s ease;
  }
  .hp-bento-item:hover .hp-bento-arrow { transform: translateX(3px); background: var(--shop-primary); }
  @media (max-width: 767px) {
    .hp-bento { grid-template-columns: 1fr; }
    .hp-bento-item--feature, .hp-bento-item--wide { grid-column: auto; grid-row: auto; }
  }

  /* ═══ Chiffres clés (type 16) ═══ */
  .hp-stats {
    display: grid;
    grid-template-columns: repeat(var(--hp-stat-cols, 4), minmax(0, 1fr));
    gap: 0.85rem;
  }
  .hp-stat {
    position: relative;
    overflow: hidden;
    text-align: center;
    padding: 1.65rem 1.1rem;
    border-radius: 1.25rem;
    background: var(--shop-surface);
    border: 1px solid var(--shop-border);
    box-shadow: 0 6px 24px color-mix(in srgb, var(--shop-primary) 6%, rgba(15, 23, 42, 0.04));
    transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1), border-color 240ms ease, box-shadow 280ms ease;
  }
  .hp-stat:hover {
    transform: translateY(-5px);
    border-color: color-mix(in srgb, var(--shop-primary) 42%, var(--shop-border));
    box-shadow: 0 18px 36px -14px color-mix(in srgb, var(--shop-primary) 28%, transparent);
  }
  .hp-stat-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    margin-bottom: .75rem;
    border-radius: 1rem;
    color: var(--shop-primary);
    background: linear-gradient(135deg, color-mix(in srgb, var(--shop-primary) 15%, transparent), color-mix(in srgb, var(--shop-secondary) 12%, transparent));
    font-size: 1.2rem;
    transition: transform 280ms ease, background 280ms ease, color 280ms ease;
  }
  .hp-stat:hover .hp-stat-icon {
    background: linear-gradient(135deg, var(--shop-primary), var(--shop-secondary));
    color: #fff;
    transform: scale(1.08) rotate(-4deg);
  }
  .hp-stat-value {
    display: block;
    font-size: clamp(1.7rem, 3vw, 2.5rem);
    font-weight: 900;
    line-height: 1.08;
    letter-spacing: -.03em;
    background: linear-gradient(135deg, var(--shop-text-primary), var(--shop-primary));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }
  .hp-stat-label {
    display: block;
    margin-top: .4rem;
    font-size: .84rem;
    font-weight: 600;
    color: var(--shop-text-secondary, #6b7280);
  }
  @media (max-width: 640px) { .hp-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

  /* ═══ Marques (type 17) ═══ */
  .hp-brands { overflow: hidden; position: relative; padding: 0.35rem 0; }
  .hp-brands::before,
  .hp-brands::after {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    width: 72px;
    z-index: 2;
    pointer-events: none;
  }
  .hp-brands::before { left: 0; background: linear-gradient(to right, var(--shop-bg-base), transparent); }
  .hp-brands::after { right: 0; background: linear-gradient(to left, var(--shop-bg-base), transparent); }
  .hp-brands-track {
    display: flex;
    align-items: center;
    gap: clamp(0.85rem, 2vw, 1.35rem);
    width: max-content;
    animation: hpBrandsScroll 36s linear infinite;
  }
  .hp-brands:hover .hp-brands-track { animation-play-state: paused; }
  .hp-brand-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 64px;
    min-width: 128px;
    padding: 0.65rem 1.25rem;
    border-radius: 1rem;
    background: #ffffff;
    border: 1px solid var(--shop-border);
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
  }
  .hp-brand-pill:hover {
    transform: translateY(-3px);
    border-color: var(--shop-primary);
    box-shadow: 0 10px 24px -10px color-mix(in srgb, var(--shop-primary) 30%, transparent);
  }
  .hp-brand-logo {
    height: 36px;
    width: auto;
    max-width: 120px;
    object-fit: contain;
    filter: grayscale(0.45);
    opacity: .85;
    transition: filter .22s ease, opacity .22s ease, transform .22s ease;
  }
  .hp-brand-pill:hover .hp-brand-logo { filter: none; opacity: 1; transform: scale(1.06); }
  .hp-brands-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(126px, 1fr));
    gap: 0.85rem;
    align-items: center;
    justify-items: stretch;
  }
  .hp-brands-grid .hp-brand-pill { width: 100%; }
  @keyframes hpBrandsScroll { to { transform: translateX(-50%); } }
  @media (prefers-reduced-motion: reduce) {
    .hp-brands-track { animation: none; flex-wrap: wrap; width: auto; justify-content: center; }
  }

  /* ═══ Compte à rebours (type 18) ═══ */
  .hp-countdown {
    position: relative;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    gap: 2rem;
    align-items: center;
    padding: clamp(1.6rem, 4vw, 3.1rem);
    border-radius: 1.5rem;
    overflow: hidden;
    color: #fff;
    box-shadow: 0 20px 50px -18px color-mix(in srgb, var(--shop-primary) 45%, rgba(15, 23, 42, 0.4));
    background:
      radial-gradient(circle at 85% 20%, rgba(255,255,255,.22), transparent 45%),
      radial-gradient(circle at 12% 85%, color-mix(in srgb, var(--shop-secondary) 45%, transparent), transparent 50%),
      linear-gradient(135deg, var(--shop-primary), color-mix(in srgb, var(--shop-primary) 48%, #0f172a));
  }
  .hp-countdown::after {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    right: -90px;
    bottom: -130px;
    border-radius: 50%;
    border: 40px solid rgba(255,255,255,.08);
    pointer-events: none;
  }
  .hp-countdown-kicker {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .38rem .85rem;
    border-radius: 999px;
    background: rgba(255,255,255,.16);
    border: 1px solid rgba(255,255,255,.28);
    font-size: .72rem;
    font-weight: 800;
    letter-spacing: .1em;
    text-transform: uppercase;
    margin-bottom: .85rem;
  }
  .hp-countdown-title { font-size: clamp(1.5rem, 2.7vw, 2.2rem); font-weight: 900; line-height: 1.12; letter-spacing: -0.02em; }
  .hp-countdown-text { margin-top: .55rem; opacity: .92; line-height: 1.6; max-width: 48ch; }
  .hp-countdown-coupon {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    margin-top: .95rem;
    padding: .45rem .85rem;
    border: 1.5px dashed rgba(255,255,255,.65);
    border-radius: .65rem;
    font-weight: 800;
    letter-spacing: .08em;
    font-size: .82rem;
    background: rgba(255,255,255,.12);
    color: #fff;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
  }
  .hp-countdown-coupon:hover { background: rgba(255,255,255,.22); transform: translateY(-1px); }
  .hp-countdown-boxes { display: flex; flex-wrap: wrap; gap: .7rem; justify-content: center; }
  .hp-countdown-unit {
    min-width: 78px;
    padding: .95rem .6rem;
    text-align: center;
    border-radius: 1rem;
    background: rgba(255,255,255,.16);
    border: 1px solid rgba(255,255,255,.26);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 10px 24px rgba(0,0,0,0.14);
  }
  .hp-countdown-num { display: block; font-size: 1.95rem; font-weight: 900; line-height: 1; font-variant-numeric: tabular-nums; }
  .hp-countdown-label { display: block; margin-top: .3rem; font-size: .64rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; opacity: .82; }
  .hp-countdown-cta {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    margin-top: 1.15rem;
    padding: .75rem 1.35rem;
    border-radius: 999px;
    background: #fff;
    color: var(--shop-primary);
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 10px 26px rgba(0,0,0,0.18);
    transition: transform .22s ease, box-shadow .22s ease;
  }
  .hp-countdown-cta:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(0,0,0,.26); text-decoration: none; color: var(--shop-primary); }
  @media (max-width: 767px) {
    .hp-countdown { grid-template-columns: 1fr; text-align: center; }
    .hp-countdown-boxes { justify-content: center; }
  }

  /* ═══ Animations 2026 — révélation au scroll, cascade, micro-interactions ═══ */
  .hp-anim-ready .hp-reveal {
    opacity: 0;
    transform: translateY(18px);
    transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
    will-change: opacity, transform;
  }
  .hp-anim-ready .hp-reveal--fade { transform: none; }
  .hp-anim-ready .hp-reveal--zoom { transform: scale(0.965); }
  .hp-anim-ready .hp-reveal.is-in { opacity: 1; transform: none; }

  @keyframes hpItemIn {
    from { opacity: 0; transform: translateY(14px) scale(0.985); }
    to   { opacity: 1; transform: none; }
  }
  .hp-anim-ready .hp-reveal.is-in .hp-products-grid > .hp-card,
  .hp-anim-ready .hp-reveal.is-in .hp-categ-grid > .hp-categ-card,
  .hp-anim-ready .hp-reveal.is-in .tm-grid > .tm-card,
  .hp-anim-ready .hp-reveal.is-in .hp-bento > .hp-bento-item,
  .hp-anim-ready .hp-reveal.is-in .hp-stats > .hp-stat,
  .hp-anim-ready .hp-reveal.is-in .hp-faq > .hp-faq-item,
  .hp-anim-ready .hp-reveal.is-in .hp-brands-grid > *,
  .hp-anim-ready .hp-reveal.is-in .hp-trust-grid > .hp-trust-item,
  .hp-anim-ready .hp-reveal.is-in .hp-scroller > .hp-scroller-item,
  .hp-anim-ready .hp-reveal.is-in [id^="bnr-bloc-"] > .hp-promo-card {
    animation: hpItemIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) backwards;
  }
  .hp-anim-ready .hp-reveal.is-in :is(.hp-products-grid, .hp-categ-grid, .tm-grid, .hp-bento, .hp-stats, .hp-faq, .hp-brands-grid, .hp-trust-grid, .hp-scroller) > :nth-child(2) { animation-delay: 55ms; }
  .hp-anim-ready .hp-reveal.is-in :is(.hp-products-grid, .hp-categ-grid, .tm-grid, .hp-bento, .hp-stats, .hp-faq, .hp-brands-grid, .hp-trust-grid, .hp-scroller) > :nth-child(3) { animation-delay: 110ms; }
  .hp-anim-ready .hp-reveal.is-in :is(.hp-products-grid, .hp-categ-grid, .tm-grid, .hp-bento, .hp-stats, .hp-faq, .hp-brands-grid, .hp-trust-grid, .hp-scroller) > :nth-child(4) { animation-delay: 165ms; }
  .hp-anim-ready .hp-reveal.is-in :is(.hp-products-grid, .hp-categ-grid, .tm-grid, .hp-bento, .hp-stats, .hp-faq, .hp-brands-grid, .hp-trust-grid, .hp-scroller) > :nth-child(5) { animation-delay: 220ms; }
  .hp-anim-ready .hp-reveal.is-in :is(.hp-products-grid, .hp-categ-grid, .tm-grid, .hp-bento, .hp-stats, .hp-faq, .hp-brands-grid, .hp-trust-grid, .hp-scroller) > :nth-child(6) { animation-delay: 275ms; }
  .hp-anim-ready .hp-reveal.is-in :is(.hp-products-grid, .hp-categ-grid, .tm-grid, .hp-bento, .hp-stats, .hp-faq, .hp-brands-grid, .hp-trust-grid, .hp-scroller) > :nth-child(7) { animation-delay: 330ms; }
  .hp-anim-ready .hp-reveal.is-in :is(.hp-products-grid, .hp-categ-grid, .tm-grid, .hp-bento, .hp-stats, .hp-faq, .hp-brands-grid, .hp-trust-grid, .hp-scroller) > :nth-child(8) { animation-delay: 385ms; }
  .hp-anim-ready .hp-reveal.is-in :is(.hp-products-grid, .hp-categ-grid, .tm-grid, .hp-bento, .hp-stats, .hp-faq, .hp-brands-grid, .hp-trust-grid, .hp-scroller) > :nth-child(n+9) { animation-delay: 440ms; }

  /* Reflet discret au survol des cartes produit + zoom d'image */
  .hp-card-img-wrap::after {
    content: '';
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.32) 50%, transparent 65%);
    transform: translateX(-120%);
    transition: transform 0.7s ease;
  }
  .hp-card:hover .hp-card-img-wrap::after { transform: translateX(120%); }

  /* FAQ : ouverture fluide */
  .hp-faq-item[open] .hp-faq-a { animation: hpFadeIn 0.28s ease; }

  @media (prefers-reduced-motion: reduce) {
    .hp-anim-ready .hp-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
    .hp-anim-ready .hp-reveal.is-in .hp-products-grid > .hp-card,
    .hp-anim-ready .hp-reveal.is-in .hp-categ-grid > .hp-categ-card,
    .hp-anim-ready .hp-reveal.is-in .tm-grid > .tm-card,
    .hp-anim-ready .hp-reveal.is-in .hp-bento > .hp-bento-item,
    .hp-anim-ready .hp-reveal.is-in .hp-stats > .hp-stat,
    .hp-anim-ready .hp-reveal.is-in .hp-faq > .hp-faq-item,
    .hp-anim-ready .hp-reveal.is-in .hp-brands-grid > *,
    .hp-anim-ready .hp-reveal.is-in .hp-trust-grid > .hp-trust-item,
    .hp-anim-ready .hp-reveal.is-in .hp-scroller > .hp-scroller-item,
    .hp-anim-ready .hp-reveal.is-in [id^="bnr-bloc-"] > .hp-promo-card { animation: none !important; }
    .hp-ticker-inner, .hp-brands-track { animation: none !important; }
    .hp-card-img-wrap::after { display: none; }
    .hp-card, .hp-card-img-wrap img, .hp-categ-card, .hp-categ-icon, .hp-promo-card, .hp-bento-item img { transition-duration: 0.01ms !important; }
  }
</style>

<div class="hp-scroll-progress" id="hp-scroll-progress" aria-hidden="true"></div>
<div class="hp-body">






  <!-- ════════════════════════════════════════════════
       PRODUCT BLOCS (depuis bloc_accueil DB)
       ════════════════════════════════════════════════ -->
  <?php
  $req_blocs = "SELECT * FROM `bloc_accueil` WHERE `etat` = '1' AND (`affichage_accueil`='1' OR `type_section` IN ('99','8','9','19')) ORDER BY `ordre`";
  $res_blocs = executeRequete($req_blocs);
  $bloc_idx  = 0;
  $tm_avis_type = (string) sectionTypeIdByTitle('Témoignages clients', 11);
  $tm_wa_type   = (string) sectionTypeIdByTitle('Avis WhatsApp', 12);

  while ($bloc = mysqli_fetch_array($res_blocs)):
    $bloc_id   = $bloc['id'];
    $type_bloc = typeSectionBloc($bloc_id);
    $bloc_opts = bloc_options($bloc);
    $bloc_dom_id = hp_bloc_dom_id($bloc_id);
    $num_cols  = intval(numColBloc($bloc_id));
    $num_rows  = numRowsBloc($bloc_id);
    if ($num_cols == 5) {
        $limit = 5 * $num_rows;
    } else {
        $limit = (12 / $num_cols) * $num_rows;
    }
    $is_promo  = false;

    // Fond neutre par défaut : les blocs choisissent leur propre fond (option admin)
    $section_class = 'hp-section';
    $bloc_idx++;
    $bloc_anim    = bloc_anim_class($bloc, $hp_global_anim);
    $bloc_classes = trim($section_class . ' ' . bloc_option_classes($bloc) . ($type_bloc == '99' ? '' : ' ' . $bloc_anim));
    $bloc_style   = bloc_option_style($bloc);
  ?>

  <?php if ($type_bloc == '99'): // ── Carousel Principal ── ?>
      <div class="<?php echo trim($bloc_classes . ' hp-hero-wrap'); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
        <?php include('includes/hero-carousel-tw.php'); ?>
      </div>

  <?php elseif ($type_bloc == '9'): // ── Trust (Icônes confiance) ── ?>
      <?php if(basename($_SERVER['PHP_SELF']) == 'index.php' || basename($_SERVER['PHP_SELF']) == ''): ?>
      <div class="hp-trust <?php echo bloc_option_classes($bloc); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
        <div class="hp-container">
          <div class="hp-trust-grid">
            <?php
            $trust_items_q = executeRequete("SELECT titre, contenu, icone FROM liste_section_content WHERE idbloc = $bloc_id ORDER BY ordre ASC, id ASC");
            $has_trust = false;
            if ($trust_items_q && mysqli_num_rows($trust_items_q) > 0):
                $has_trust = true;
                while($rt = mysqli_fetch_assoc($trust_items_q)):
                    $icon_val = trim($rt['icone'] ?? '');
                    if (strpos($icon_val, 'fa') !== false) {
                        $icon_svg = '<i class="' . htmlspecialchars($icon_val) . '" style="font-size:24px;"></i>';
                    } else {
                        $icons_map = [
                            'truck' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h6l2 5v3h-8V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
                            'shield' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                            'refresh' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 4v6h6"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>',
                            'credit-card' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
                            'phone' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
                        ];
                        $icon_svg = $icons_map[$icon_val] ?? '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>';
                    }
            ?>
                <div class="hp-trust-item">
                  <div class="hp-trust-icon"><?php echo $icon_svg; ?></div>
                  <div>
                    <div class="hp-trust-label"><?php echo htmlspecialchars($rt['titre']); ?></div>
                    <div class="hp-trust-sub"><?php echo strip_tags($rt['contenu']); ?></div>
                  </div>
                </div>
            <?php endwhile; endif; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>

  <?php elseif ($type_bloc == '8'): // ── Ticker ──
      $tickers = [];
      $req_items = executeRequete("SELECT titre, icone, lien FROM liste_section_content WHERE idbloc = " . $bloc_id . " ORDER BY ordre ASC, id ASC");
      while($row_item = mysqli_fetch_assoc($req_items)) {
          $str = '';
          if(!empty($row_item['icone'])) {
              $str .= '<i class="' . htmlspecialchars($row_item['icone']) . '" style="margin-right: 6px;"></i> ';
          }
          $str .= htmlspecialchars($row_item['titre']);
          $tickers[] = [
              'html' => $str,
              'link' => !empty($row_item['lien']) ? $row_item['lien'] : ''
          ];
      }
      if(empty($tickers)) {
          $default_titles = [
              "🔥 Offres Flash du Jour",
              "📦 Livraison offerte dès 100 DT",
              "🛡️ Garantie constructeur 12 mois",
              "💳 Paiement sécurisé",
              "🔄 Retour sous 30 jours",
              "📞 Support " . ($gsm ?? '')
          ];
          foreach($default_titles as $dt) {
              $tickers[] = ['html' => $dt, 'link' => ''];
          }
      }
  ?>
  <div class="hp-ticker <?php echo bloc_option_classes($bloc); ?>" aria-hidden="true">
    <div class="hp-ticker-inner">
      <?php
      // Repeat content twice for seamless loop
      for ($t = 0; $t < 2; $t++): 
        foreach($tickers as $ticker):
      ?>
        <span class="hp-ticker-item">
            <?php if(!empty($ticker['link'])): ?>
                <a href="<?php echo htmlspecialchars(fixLien($ticker['link'])); ?>" target="_blank" rel="noopener noreferrer"><?php echo $ticker['html']; ?></a>
            <?php else: ?>
                <?php echo $ticker['html']; ?>
            <?php endif; ?>
        </span>
      <span class="hp-ticker-item hp-ticker-sep"><i class="fa-solid fa-sparkles" style="font-size:0.65rem;"></i></span>
      <?php 
        endforeach;
      endfor; 
      ?>
    </div>
  </div>

  <?php elseif ($type_bloc == '4'): // ── Produits (promo ou normal) ──
    // Detect promo
    $en_promo = "SELECT en_promo FROM `liste_produits` WHERE idbloc='$bloc_id' LIMIT 1";
    $r_p = executeRequete($en_promo);
    $d_p = mysqli_fetch_array($r_p);
    $is_promo = ($d_p && $d_p['en_promo'] == '1');


    // Filter/Sort settings
    $req_settings = "SELECT tri, stock_only FROM `liste_produits` WHERE idbloc = '$bloc_id' LIMIT 1";
    $res_settings = executeRequete($req_settings);
    $settings = mysqli_fetch_assoc($res_settings);
    $tri_type = $settings['tri'] ?? 'recent';
    $stock_only = $settings['stock_only'] ?? 0;

    $order_sql = "is_manual DESC, id DESC";
    if($tri_type == 'prix_asc') $order_sql = "is_manual DESC, prix_vente ASC";
    elseif($tri_type == 'prix_desc') $order_sql = "is_manual DESC, prix_vente DESC";
    elseif($tri_type == 'random') $order_sql = "is_manual DESC, RAND()";

    $stock_sql = ($stock_only == 1) ? " AND pr.etat_stock = '1' " : "";

    // Vérifier si la colonne idproduit existe (safe check)
    $has_idproduit = false;
    $chk = executeRequete("SHOW COLUMNS FROM liste_produits LIKE 'idproduit'");
    if($chk && mysqli_num_rows($chk) > 0) $has_idproduit = true;

    if ($is_promo) {
      if ($has_idproduit) {
        $req_products = "
          SELECT inner_q.id, inner_q.link, inner_q.prix_vente FROM (
            (SELECT pr.id, pr.link, pr.prix_vente, 1 AS is_manual
             FROM `produits` pr JOIN `liste_produits` lpr ON lpr.idproduit = pr.id
             WHERE lpr.idbloc='$bloc_id' AND pr.etat='1' AND lpr.idproduit > 0)
            UNION
            (SELECT pr.id, pr.link, pr.prix_vente, 0 AS is_manual
             FROM `produits` pr JOIN `liste_produits` lpr ON lpr.idbloc='$bloc_id'
             WHERE pr.etat='1' AND (lpr.idproduit IS NULL OR lpr.idproduit = 0)
             AND (pr.prix_promo != '0.000' AND lpr.en_promo='1')
             AND (lpr.categorie = pr.categorie OR pr.idparent_categ = lpr.categorie)
             AND ((lpr.marque != '' AND pr.titre LIKE CONCAT('%', lpr.marque, '%')) OR lpr.marque = ''))
          ) AS inner_q
          ORDER BY $order_sql
          LIMIT 0,$limit
        ";
      } else {
        $req_products = "SELECT DISTINCT pr.id, pr.link FROM `produits` pr, `liste_produits` lpr
          WHERE lpr.idbloc='$bloc_id' AND pr.etat='1'
          AND (pr.prix_promo != '0.000' AND lpr.en_promo='1')
          AND (lpr.categorie = pr.categorie OR pr.idparent_categ = lpr.categorie)
          AND ((lpr.marque != '' AND pr.titre LIKE CONCAT('%', lpr.marque, '%')) OR lpr.marque = '')
          ORDER BY $order_sql LIMIT 0,$limit";
      }
    } else {
      if ($has_idproduit) {
        $req_products = "
          SELECT inner_q.id, inner_q.link, inner_q.prix_vente FROM (
            (SELECT pr.id, pr.link, pr.prix_vente, 1 AS is_manual
             FROM `produits` pr JOIN `liste_produits` lpr ON lpr.idproduit = pr.id
             WHERE lpr.idbloc='$bloc_id' AND pr.etat='1' AND lpr.idproduit > 0)
            UNION
            (SELECT pr.id, pr.link, pr.prix_vente, 0 AS is_manual
             FROM `produits` pr JOIN `liste_produits` lpr ON lpr.idbloc='$bloc_id'
             WHERE pr.etat='1' AND (lpr.idproduit IS NULL OR lpr.idproduit = 0)
             AND (pr.prix_promo = '0.000' AND lpr.en_promo='0')
             AND (lpr.categorie = pr.categorie OR pr.idparent_categ = lpr.categorie)
             AND ((lpr.marque != '' AND pr.titre LIKE CONCAT('%', lpr.marque, '%')) OR lpr.marque = ''))
          ) AS inner_q
          ORDER BY $order_sql
          LIMIT 0,$limit
        ";
      } else {
        $req_products = "SELECT DISTINCT pr.id, pr.link FROM `produits` pr, `liste_produits` lpr
          WHERE lpr.idbloc='$bloc_id' AND pr.etat='1'
          AND (pr.prix_promo = '0.000' AND lpr.en_promo='0')
          AND (lpr.categorie = pr.categorie OR pr.idparent_categ = lpr.categorie)
          AND ((lpr.marque != '' AND pr.titre LIKE CONCAT('%', lpr.marque, '%')) OR lpr.marque = '')
          ORDER BY $order_sql LIMIT 0,$limit";
      }
    }
    $res_products = executeRequete($req_products);
    $num_products = mysqli_num_rows($res_products);
  ?>
  <?php if ($num_products > 0): ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php
        $see_all = trim((string) lienBloc($bloc_id));
        $see_all_href = $see_all !== '' ? fixLien($see_all) : lienCategorie();
        hp_render_section_header($bloc_id, $bloc, $bloc_opts, [
            'is_promo'    => $is_promo,
            'force_badge' => $is_promo,
            'badge_text'  => $is_promo ? (!empty($bloc['badge_titre']) ? $bloc['badge_titre'] : 'Offres Flash') : ($bloc['badge_titre'] ?? ''),
            'see_all_url' => $see_all_href,
        ]);
      ?>

      <?php
        $prod_layout  = $bloc_opts['layout'];
        $cols_desktop = max(1, (12 / $num_cols));
        if ($num_cols == 5) $cols_desktop = 5;
        if ($prod_layout === 'carousel')  $cols_desktop = max(2, min(6, (int) $cols_desktop));
        if ($prod_layout === 'spotlight') $cols_desktop = max(3, (int) $cols_desktop);
        $cols_tablet  = max(2, (int) ceil($cols_desktop / 2));
        $grid_id      = 'grid-bloc-' . $bloc_id;
        $grid_classes = 'hp-products-grid hp-layout-' . $prod_layout;
        $grid_vars    = "--hp-cols:{$cols_desktop}; --hp-cols-tablet:{$cols_tablet}; --hp-cols-mobile:2;";
      ?>
      <?php if ($prod_layout === 'carousel'): ?>
      <div class="hp-carousel-wrap" data-hp-carousel>
        <button type="button" class="hp-carousel-btn hp-carousel-btn--prev" data-hp-carousel-prev aria-label="Produits précédents">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <button type="button" class="hp-carousel-btn hp-carousel-btn--next" data-hp-carousel-next aria-label="Produits suivants">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
      <?php endif; ?>
      <div id="<?php echo $grid_id; ?>" class="<?php echo $grid_classes; ?>" style="<?php echo $grid_vars; ?>">
        <?php
        $prod_i = 0;
        while ($prod = mysqli_fetch_array($res_products)):
          $variant = ($prod_layout === 'spotlight' && $prod_i === 0) ? 'hp-card--featured' : '';
          echo hp_render_product_card($prod['id'], $prod['link'] ?? '', $variant);
          $prod_i++;
        endwhile;
        ?>
      </div>
      <?php if ($prod_layout === 'carousel'): ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '6'): // ── Promo image banners ──
    $has_main = ApercuBloc($bloc_id);
    $limit_tw = $limit - ($has_main ? 1 : 0);
    $bnrs = [];
    if($limit_tw > 0) {
        $req_bnr = "SELECT * FROM `liste_section_content` WHERE idbloc='$bloc_id' ORDER BY ordre ASC, id ASC LIMIT 0,$limit_tw";
        $res_bnr = executeRequete($req_bnr);
        while ($b = mysqli_fetch_array($res_bnr)) $bnrs[] = $b;
    }
    // Options bannière (Administration > modifier le bloc > options du type Bannière)
    $bnrGapMap = ['serre' => '0.5rem', 'normal' => '0.875rem', 'large' => '1.5rem'];
    $bnrGapDesktop = $bnrGapMap[bloc_option($bloc_id, 'banner_gap', 'serre')] ?? '0.5rem';
    $bnrRatioOpt = bloc_option($bloc_id, 'banner_ratio', '16/9');
    $bnrRatioCss = in_array($bnrRatioOpt, ['16/9', '4/3', '1/1'], true) ? $bnrRatioOpt : '';
    $bnrColsOpt = intval(bloc_option($bloc_id, 'banner_cols', 0));
    $bnrTextPos = bloc_option($bloc_id, 'banner_text_pos', 'overlay');
    if (!in_array($bnrTextPos, ['overlay', 'overlay_always', 'below'], true)) { $bnrTextPos = 'overlay'; }
    $bnrShowText = bloc_option($bloc_id, 'banner_show_text', '1') === '1';
    $bnrShowBtn  = bloc_option($bloc_id, 'banner_show_btn', '1') === '1';
    $bnrHover = bloc_option($bloc_id, 'banner_hover', 'ruban');
    if (!in_array($bnrHover, ['ruban', 'fondu', 'centre', 'zoom', 'carte'], true)) { $bnrHover = 'ruban'; }
    if ($bnrTextPos === 'below' && $bnrRatioCss === '') { $bnrRatioCss = '16/9'; }
?>
  <?php if (!empty($bnrs)): ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php
        $bloc_lien = trim((string) lienBloc($bloc_id));
        hp_render_section_header($bloc_id, $bloc, $bloc_opts, [
            'see_all_url' => $bloc_lien !== '' ? fixLien($bloc_lien) : '',
        ]);
      ?>

      <?php
        $bnr_cols_desktop = $bnrColsOpt > 0 ? $bnrColsOpt : (($num_cols == 5) ? 5 : (12 / $num_cols));
        $bnr_cols_tablet  = max(2, (int)ceil($bnr_cols_desktop / 2));
        $bnr_cols_mobile  = 2; // Always 2 on mobile
        $bnr_grid_id      = 'bnr-bloc-' . $bloc_id;
        $bnr_style        = "display:grid; gap:0.75rem; grid-template-columns:repeat({$bnr_cols_mobile},1fr);";
      ?>
      <style>
        @media (min-width: 640px)  { #<?php echo $bnr_grid_id; ?> { grid-template-columns: repeat(<?php echo $bnr_cols_tablet; ?>, 1fr) !important; } }
        @media (min-width: 1024px) { #<?php echo $bnr_grid_id; ?> { grid-template-columns: repeat(<?php echo $bnr_cols_desktop; ?>, 1fr) !important; gap: <?php echo $bnrGapDesktop; ?> !important; } }
        <?php if ($bnrRatioCss !== '' && $bnrTextPos !== 'below'): ?>
        #<?php echo $bnr_grid_id; ?> .hp-promo-card { height: auto; aspect-ratio: <?php echo $bnrRatioCss; ?>; }
        <?php endif; ?>
        #<?php echo $bnr_grid_id; ?> .hp-promo-always { position:absolute; left:0; right:0; bottom:0; padding:2.4rem 1.1rem .95rem; background:linear-gradient(to top, rgba(13,11,26,.82), rgba(13,11,26,0)); color:#fff; z-index:6; }
        #<?php echo $bnr_grid_id; ?> .hp-promo-always-titre { font-weight:800; font-size:1.08rem; line-height:1.25; margin:0 0 .3rem; text-shadow:0 2px 10px rgba(0,0,0,.35); }
        #<?php echo $bnr_grid_id; ?> .hp-promo-always-txt { font-size:.86rem; line-height:1.45; opacity:.94; margin:0 0 .6rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        #<?php echo $bnr_grid_id; ?> .hp-promo-always-btn { display:inline-flex; align-items:center; gap:.35rem; background:var(--shop-primary); color:#fff; font-weight:700; font-size:.85rem; padding:.5rem 1rem; border-radius:999px; text-decoration:none; box-shadow:0 6px 18px rgba(90,49,244,.4); }
        #<?php echo $bnr_grid_id; ?> .hp-promo-below { flex-direction:column; height:auto; background:var(--shop-surface,#fff); border:1px solid var(--shop-border); }
        #<?php echo $bnr_grid_id; ?> .hp-promo-below-img { display:block; overflow:hidden; <?php echo $bnrRatioCss !== '' ? 'aspect-ratio:' . $bnrRatioCss . ';' : ''; ?> }
        #<?php echo $bnr_grid_id; ?> .hp-promo-below-img img { width:100%; height:100%; object-fit:cover; display:block; }
        #<?php echo $bnr_grid_id; ?> .hp-promo-below-body { padding:.85rem 1rem 1.05rem; }
        #<?php echo $bnr_grid_id; ?> .hp-promo-below-titre { font-weight:700; font-size:1rem; line-height:1.3; margin:0 0 .35rem; color:var(--shop-text-primary); }
        #<?php echo $bnr_grid_id; ?> .hp-promo-below-txt { font-size:.86rem; line-height:1.5; color:var(--shop-text-secondary); margin:0 0 .7rem; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
        #<?php echo $bnr_grid_id; ?> .hp-promo-below-btn { display:inline-flex; align-items:center; gap:.35rem; background:var(--shop-primary); color:#fff; font-weight:700; font-size:.84rem; padding:.5rem .95rem; border-radius:999px; text-decoration:none; }
        #<?php echo $bnr_grid_id; ?> .hp-promo-below-btn:hover { text-decoration:none; filter:brightness(1.08); }
        #<?php echo $bnr_grid_id; ?> .hp-banner-titre { font-weight:800; font-size:1.12rem; line-height:1.25; margin:0 0 .3rem; }
        #<?php echo $bnr_grid_id; ?> .hp-banner-txt { font-size:.86rem; line-height:1.45; margin:0 0 .6rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        #<?php echo $bnr_grid_id; ?> .hp-banner-btn { display:inline-flex; align-items:center; gap:.35rem; background:var(--shop-primary); color:#fff; font-weight:700; font-size:.85rem; padding:.5rem 1rem; border-radius:999px; box-shadow:0 6px 18px rgba(90,49,244,.4); }
        <?php if ($bnrTextPos === 'overlay' && $bnrHover !== 'ruban'): ?>
        #<?php echo $bnr_grid_id; ?> .hp-promo-card img { transition: transform .6s cubic-bezier(.22,1,.36,1); }
        #<?php echo $bnr_grid_id; ?> .hp-promo-card:hover img { transform: scale(1.07); }
        <?php endif; ?>
        <?php if ($bnrHover === 'fondu'): ?>
        #<?php echo $bnr_grid_id; ?> .hp-banner-fondu { position:absolute; left:0; right:0; bottom:0; padding:2.6rem 1.1rem .95rem; background:linear-gradient(to top, rgba(13,11,26,.94) 0%, rgba(13,11,26,.78) 38%, rgba(13,11,26,.38) 68%, rgba(13,11,26,0) 100%); color:#fff; z-index:6; opacity:0; transform:translateY(26px); transition:all .38s cubic-bezier(.22,1,.36,1); }
        #<?php echo $bnr_grid_id; ?> .hp-banner-fondu .hp-banner-titre { text-shadow:0 2px 12px rgba(0,0,0,.65), 0 1px 4px rgba(0,0,0,.7); }
        #<?php echo $bnr_grid_id; ?> .hp-banner-fondu .hp-banner-txt { text-shadow:0 1px 8px rgba(0,0,0,.65); }
        #<?php echo $bnr_grid_id; ?> .hp-promo-card:hover .hp-banner-fondu { opacity:1; transform:translateY(0); }
        <?php endif; ?>
        <?php if ($bnrHover === 'centre'): ?>
        #<?php echo $bnr_grid_id; ?> .hp-banner-centre { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; gap:.2rem; padding:1.2rem; background:rgba(13,11,26,.45); backdrop-filter:blur(2px); color:#fff; z-index:6; opacity:0; transform:scale(.96); transition:all .35s ease; }
        #<?php echo $bnr_grid_id; ?> .hp-promo-card:hover .hp-banner-centre { opacity:1; transform:scale(1); }
        #<?php echo $bnr_grid_id; ?> .hp-banner-centre .hp-banner-titre { font-size:1.3rem; text-shadow:0 2px 12px rgba(0,0,0,.4); }
        <?php endif; ?>
        <?php if ($bnrHover === 'zoom'): ?>
        #<?php echo $bnr_grid_id; ?> .hp-banner-zoom { position:absolute; left:0; bottom:1.1rem; max-width:86%; color:#fff; z-index:6; opacity:0; transform:translateX(-28px); transition:all .45s cubic-bezier(.22,1,.36,1); background:linear-gradient(to right, rgba(13,11,26,.9) 0%, rgba(13,11,26,.68) 58%, rgba(13,11,26,0) 100%); padding:1rem 2.4rem 1rem 1.1rem; border-radius:0 16px 16px 0; text-shadow:0 2px 12px rgba(0,0,0,.6), 0 1px 4px rgba(0,0,0,.65); }
        #<?php echo $bnr_grid_id; ?> .hp-banner-zoom .hp-banner-titre { text-shadow:0 2px 12px rgba(0,0,0,.65), 0 1px 4px rgba(0,0,0,.7); }
        #<?php echo $bnr_grid_id; ?> .hp-banner-zoom .hp-banner-txt { text-shadow:0 1px 8px rgba(0,0,0,.65); }
        #<?php echo $bnr_grid_id; ?> .hp-promo-card:hover .hp-banner-zoom { opacity:1; transform:translateX(0); }
        <?php endif; ?>
        <?php if ($bnrHover === 'carte'): ?>
        #<?php echo $bnr_grid_id; ?> .hp-banner-carte { position:absolute; left:1rem; bottom:1rem; max-width:min(86%,350px); background:rgba(255,255,255,.88); backdrop-filter:blur(10px); border:1px solid rgba(255,255,255,.65); border-radius:14px; padding:.85rem 1rem; color:#1e293b; z-index:6; opacity:0; transform:translateY(18px); transition:all .38s cubic-bezier(.22,1,.36,1); box-shadow:0 14px 34px rgba(15,23,42,.22); }
        #<?php echo $bnr_grid_id; ?> .hp-promo-card:hover .hp-banner-carte { opacity:1; transform:translateY(0); }
        #<?php echo $bnr_grid_id; ?> .hp-banner-carte .hp-banner-txt { color:#475569; }
        <?php endif; ?>
      </style>
      <div id="<?php echo $bnr_grid_id; ?>" style="<?php echo $bnr_style; ?>">
        <?php if($has_main): ?>
          <a href="<?php echo htmlspecialchars(lienBloc($bloc_id)); ?>" class="hp-promo-card hp-reveal-item"<?php echo ($bnrTextPos === 'below' && $bnrRatioCss !== '') ? ' style="aspect-ratio:' . $bnrRatioCss . ';"' : ''; ?>>
            <img src="<?php echo photoBlocSite($bloc_id); ?>" alt="" loading="lazy" style="width:100%; height:100%; object-fit:cover; object-position:center;">
          </a>
        <?php endif; ?>

        <!-- Sub banners -->
        <?php foreach ($bnrs as $bnr):
          // Resolve image: priority 1 = uploaded file, priority 2 = lien_url
          $bnr_img = '';
          if (!empty($bnr['photo'])) {
            $bnr_img = 'media/site/' . $bnr['photo'];
          } elseif (!empty($bnr['lien_url'])) {
            $bnr_img = $bnr['lien_url'];
          }
          $bnr_titre = !empty($bnr['titre']) ? $bnr['titre'] : '';
          $bnr_texte = isset($bnr['contenu']) ? trim(strip_tags((string) $bnr['contenu'])) : '';
          $bnr_lien  = !empty($bnr['lien']) ? $bnr['lien'] : '#';
          $bnr_btn   = !empty($bnr['titre_bouton']) ? $bnr['titre_bouton'] : 'Découvrir';
          $bnr_icone = !empty($bnr['icone']) ? $bnr['icone'] : '';
          $bnr_btn_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>';
        ?>
          <?php if ($bnrTextPos === 'below'): ?>
          <div class="hp-promo-card hp-reveal-item hp-promo-below">
            <a href="<?php echo htmlspecialchars(fixLien($bnr_lien)); ?>" class="hp-promo-below-img">
              <?php if($bnr_img): ?>
              <img src="<?php echo htmlspecialchars($bnr_img); ?>" alt="<?php echo htmlspecialchars($bnr_titre); ?>" loading="lazy">
              <?php else: ?>
              <span style="display:block;width:100%;height:100%;min-height:140px;background:var(--shop-bg-alt);"></span>
              <?php endif; ?>
            </a>
            <div class="hp-promo-below-body">
              <?php if($bnr_titre): ?><h4 class="hp-promo-below-titre"><?php echo htmlspecialchars($bnr_titre); ?></h4><?php endif; ?>
              <?php if($bnrShowText && $bnr_texte !== ''): ?><p class="hp-promo-below-txt"><?php echo htmlspecialchars($bnr_texte); ?></p><?php endif; ?>
              <?php if($bnrShowBtn && $bnr_lien !== '#'): ?><a href="<?php echo htmlspecialchars(fixLien($bnr_lien)); ?>" class="hp-promo-below-btn"><?php echo htmlspecialchars($bnr_btn); ?> <?php echo $bnr_btn_svg; ?></a><?php endif; ?>
            </div>
          </div>
          <?php elseif ($bnrTextPos === 'overlay_always'): ?>
          <a href="<?php echo htmlspecialchars(fixLien($bnr_lien)); ?>" class="hp-promo-card hp-reveal-item">
            <?php if($bnr_img): ?>
            <img src="<?php echo htmlspecialchars($bnr_img); ?>" alt="<?php echo htmlspecialchars($bnr_titre); ?>" loading="lazy" style="width:100%; height:100%; object-fit:cover; object-position:center;">
            <?php else: ?>
            <span style="display:block;width:100%;height:100%;min-height:160px;background:var(--shop-bg-alt);"></span>
            <?php endif; ?>
            <div class="hp-promo-always">
              <?php if($bnr_titre): ?><div class="hp-promo-always-titre"><?php echo htmlspecialchars($bnr_titre); ?></div><?php endif; ?>
              <?php if($bnrShowText && $bnr_texte !== ''): ?><p class="hp-promo-always-txt"><?php echo htmlspecialchars($bnr_texte); ?></p><?php endif; ?>
              <?php if($bnrShowBtn && $bnr_lien !== '#'): ?><span class="hp-promo-always-btn"><?php echo htmlspecialchars($bnr_btn); ?> <?php echo $bnr_btn_svg; ?></span><?php endif; ?>
            </div>
          </a>
          <?php else: ?>
          <a href="<?php echo htmlspecialchars(fixLien($bnr_lien)); ?>" class="hp-promo-card hp-reveal-item">
            <?php if($bnr_img): ?>
            <img src="<?php echo htmlspecialchars($bnr_img); ?>" alt="<?php echo htmlspecialchars($bnr_titre); ?>" loading="lazy" style="width:100%; height:100%; object-fit:cover; object-position:center;">
            <?php else: ?>
            <span style="display:block;width:100%;height:100%;min-height:160px;background:var(--shop-bg-alt);"></span>
            <?php endif; ?>
            <?php if ($bnrHover === 'fondu'): ?>
              <div class="hp-banner-fondu">
                <?php if($bnr_titre): ?><div class="hp-banner-titre"><?php echo htmlspecialchars($bnr_titre); ?></div><?php endif; ?>
                <?php if($bnrShowText && $bnr_texte !== ''): ?><p class="hp-banner-txt"><?php echo htmlspecialchars($bnr_texte); ?></p><?php endif; ?>
                <?php if($bnrShowBtn && $bnr_lien !== '#'): ?><span class="hp-banner-btn"><?php echo htmlspecialchars($bnr_btn); ?> <?php echo $bnr_btn_svg; ?></span><?php endif; ?>
              </div>
            <?php elseif ($bnrHover === 'centre'): ?>
              <div class="hp-banner-centre">
                <?php if($bnr_titre): ?><div class="hp-banner-titre"><?php echo htmlspecialchars($bnr_titre); ?></div><?php endif; ?>
                <?php if($bnrShowText && $bnr_texte !== ''): ?><p class="hp-banner-txt"><?php echo htmlspecialchars($bnr_texte); ?></p><?php endif; ?>
                <?php if($bnrShowBtn && $bnr_lien !== '#'): ?><span class="hp-banner-btn"><?php echo htmlspecialchars($bnr_btn); ?> <?php echo $bnr_btn_svg; ?></span><?php endif; ?>
              </div>
            <?php elseif ($bnrHover === 'zoom'): ?>
              <div class="hp-banner-zoom">
                <?php if($bnr_titre): ?><div class="hp-banner-titre"><?php echo htmlspecialchars($bnr_titre); ?></div><?php endif; ?>
                <?php if($bnrShowText && $bnr_texte !== ''): ?><p class="hp-banner-txt"><?php echo htmlspecialchars($bnr_texte); ?></p><?php endif; ?>
                <?php if($bnrShowBtn && $bnr_lien !== '#'): ?><span class="hp-banner-btn"><?php echo htmlspecialchars($bnr_btn); ?> <?php echo $bnr_btn_svg; ?></span><?php endif; ?>
              </div>
            <?php elseif ($bnrHover === 'carte'): ?>
              <div class="hp-banner-carte">
                <?php if($bnr_titre): ?><div class="hp-banner-titre"><?php echo htmlspecialchars($bnr_titre); ?></div><?php endif; ?>
                <?php if($bnrShowText && $bnr_texte !== ''): ?><p class="hp-banner-txt"><?php echo htmlspecialchars($bnr_texte); ?></p><?php endif; ?>
                <?php if($bnrShowBtn && $bnr_lien !== '#'): ?><span class="hp-banner-btn"><?php echo htmlspecialchars($bnr_btn); ?> <?php echo $bnr_btn_svg; ?></span><?php endif; ?>
              </div>
            <?php else: ?>
            <?php if($bnr_titre): ?>
              <div class="hp-promo-ribbon">
                <span class="hp-promo-ribbon-icon" style="margin-right: 0.25rem;">
                  <?php if($bnr_icone): ?>
                    <i class="<?php echo htmlspecialchars($bnr_icone); ?>"></i>
                  <?php else: ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                  <?php endif; ?>
                </span>
                <span class="hp-promo-ribbon-text" style="padding-left: 0.25rem;" title="<?php echo htmlspecialchars($bnr_titre); ?>"><?php echo htmlspecialchars($bnr_titre); ?></span>
              </div>
            <?php endif; ?>
            <?php if($bnrShowBtn && $bnr_lien !== '#'): ?>
            <div class="hp-promo-card-overlay">
              <span class="hp-promo-cta">
                <?php echo htmlspecialchars($bnr_btn); ?>
                <?php echo $bnr_btn_svg; ?>
              </span>
            </div>
            <?php endif; ?>
            <?php endif; ?>
          </a>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '1'): // ── Section carousel (inner) ──
    $req_sc = "SELECT * FROM `liste_section_content` WHERE idbloc='$bloc_id' ORDER BY ordre ASC, id ASC";
    $res_sc = executeRequete($req_sc);
    $sc_items = []; $sc_i = 0;
    while ($sc = mysqli_fetch_array($res_sc)) $sc_items[] = $sc;
  ?>
  <?php if (!empty($sc_items)): ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php hp_render_section_header($bloc_id, $bloc, $bloc_opts); ?>
      <!-- Reuse the hero carousel layout for section carousel -->
      <div style="position:relative; overflow:hidden; border-radius:1.5rem; background:var(--shop-bg-alt);">
        <div id="sc-track-<?php echo $bloc_id; ?>" style="display:flex; transition:transform 600ms cubic-bezier(0.77,0,0.175,1);">
          <?php foreach ($sc_items as $sci):
            $sci_img = '';
            if (!empty($sci['photo'])) {
              $sci_img = 'media/site/' . $sci['photo'];
            } elseif (!empty($sci['lien_url'])) {
              $sci_img = $sci['lien_url'];
            }
            $sci_lien  = !empty($sci['lien']) ? $sci['lien'] : '#';
            $sci_titre = !empty($sci['titre']) ? $sci['titre'] : '';
          ?>
            <a href="<?php echo htmlspecialchars(fixLien($sci_lien)); ?>" style="min-width:100%; display:block; flex-shrink:0; position:relative;">
              <picture>
                <?php 
                  $photo_m = '';
                  if (!empty($sci['photo_mobile'])) { $photo_m = 'media/site/' . $sci['photo_mobile']; }
                  $photo_t = '';
                  if (!empty($sci['photo_tablet'])) { $photo_t = 'media/site/' . $sci['photo_tablet']; }
                ?>
                <?php if ($photo_m): ?>
                <source srcset="<?php echo htmlspecialchars($photo_m); ?>" media="(max-width: 640px)">
                <?php endif; ?>
                <?php if ($photo_t): ?>
                <source srcset="<?php echo htmlspecialchars($photo_t); ?>" media="(max-width: 1024px)">
                <?php endif; ?>
                <?php if ($sci_img): ?>
                <img src="<?php echo htmlspecialchars($sci_img); ?>" alt="<?php echo htmlspecialchars($sci_titre); ?>" loading="lazy" style="width:100%; max-height:420px; object-fit:cover; border-radius:1.5rem;">
                <?php else: ?>
                <div style="width:100%; height:260px; background:var(--shop-bg-alt); border-radius:1.5rem;"></div>
                <?php endif; ?>
              </picture>
              <?php if($sci_titre): ?>
              <div style="position:absolute; bottom:1.5rem; left:2rem; right:2rem; color:white; text-shadow:0 1px 4px rgba(0,0,0,0.5);">
                <div class="hp-promo-title" style="font-size:clamp(1rem,2vw,1.5rem);"><?php echo htmlspecialchars($sci_titre); ?></div>
              </div>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
        <?php if (count($sc_items) > 1): ?>
          <button onclick="scGo('<?php echo $bloc_id; ?>', -1)" style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); z-index:5; width:42px; height:42px; border-radius:50%; background:rgba(0,0,0,0.4); border:none; color:white; cursor:pointer; display:flex; align-items:center; justify-content:center; backdrop-filter:blur(8px);">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
          </button>
          <button onclick="scGo('<?php echo $bloc_id; ?>', 1)" style="position:absolute; right:1rem; top:50%; transform:translateY(-50%); z-index:5; width:42px; height:42px; border-radius:50%; background:rgba(0,0,0,0.4); border:none; color:white; cursor:pointer; display:flex; align-items:center; justify-content:center; backdrop-filter:blur(8px);">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
          </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '10'): // ── Grille Catégories ── ?>
  <div class="<?php echo $bloc_classes; ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?> id="<?php echo htmlspecialchars($bloc_dom_id); ?>">
    <div class="hp-container">
      <?php hp_render_section_header($bloc_id, $bloc, $bloc_opts); ?>
      <div class="hp-categ-grid">
        <?php
        $req_cat_bloc = "SELECT * FROM `liste_section_content` WHERE `idbloc`='".$bloc_id."' ORDER BY `ordre` ASC, `id` ASC";
        $res_cat_bloc = executeRequete($req_cat_bloc);
        while ($cat_item = mysqli_fetch_array($res_cat_bloc)):
            $iconClass = !empty($cat_item['icone']) ? htmlspecialchars($cat_item['icone']) : 'fa-solid fa-layer-group';
        ?>
          <a href="<?php echo htmlspecialchars(fixLien($cat_item['lien'])); ?>" class="hp-categ-card">
            <div class="hp-categ-icon">
                <i class="<?php echo $iconClass; ?>"></i>
            </div>
            <span class="hp-categ-name"><?php echo htmlspecialchars($cat_item['titre']); ?></span>
            <span class="hp-categ-go">Explorer →</span>
          </a>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>

  <?php elseif ($type_bloc == '13'): // ── FAQ accordéon ──
    $faq_items = [];
    $faq_res = executeRequete("SELECT titre, contenu, icone FROM `liste_section_content` WHERE `idbloc` = '" . intval($bloc_id) . "' ORDER BY `ordre` ASC, `id` ASC");
    while ($faq_res && ($faq_row = mysqli_fetch_assoc($faq_res))) { $faq_items[] = $faq_row; }
    $faq_opts = bloc_options($bloc);
    if (!empty($faq_items)):
  ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php hp_render_section_header($bloc_id, $bloc, $faq_opts); ?>
      <div class="hp-faq">
        <?php foreach ($faq_items as $faq_i => $faq): ?>
          <details class="hp-faq-item" <?php if ($faq_i === 0 && $faq_opts['faq_open'] === '1') echo 'open'; ?>>
            <summary>
              <span>
                <?php if (!empty($faq['icone'])): ?><i class="<?php echo htmlspecialchars($faq['icone']); ?>" style="margin-right:.5rem;color:var(--shop-primary);"></i><?php endif; ?>
                <?php echo htmlspecialchars($faq['titre']); ?>
              </span>
              <span class="hp-faq-icon" aria-hidden="true"></span>
            </summary>
            <div class="hp-faq-a"><?php echo nl2br(htmlspecialchars($faq['contenu'])); ?></div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php
    $faq_ld = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
    foreach ($faq_items as $faq) {
        $faq_ld['mainEntity'][] = [
            '@type' => 'Question',
            'name'  => trim(strip_tags($faq['titre'])),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => trim(strip_tags($faq['contenu'])),
            ],
        ];
    }
    if ((($schema_org_enabled ?? '1') === '1' || ($schema_org_enabled ?? 1) === 1) && (($schema_faq ?? '1') === '1' || ($schema_faq ?? 1) === 1)) { echo '<script type="application/ld+json">' . json_encode($faq_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>'; }
  ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '14'): // ── Produits en onglets ──
    $tab_opts   = bloc_options($bloc);
    $tab_limit  = $tab_opts['limit'] > 0 ? min(24, intval($tab_opts['limit'])) : 8;
    $tab_cols   = max(1, min(4, intval($tab_opts['columns'])));
    $tab_layout = $tab_opts['layout'];
    if ($tab_layout === 'carousel')  $tab_cols = max(2, min(5, $tab_cols + 1));
    if ($tab_layout === 'spotlight') $tab_cols = max(3, $tab_cols);
    $tab_tablet = max(2, (int) ceil($tab_cols / 2));
    $tab_labels = [
        'recent'   => 'Nouveautés',
        'best'     => 'Mieux notés',
        'promo'    => 'Promotions',
        'featured' => 'Coups de cœur',
        'random'   => 'Sélection',
    ];
    $tab_sql = [
        'recent'   => "SELECT id, link FROM `produits` WHERE etat='1' ORDER BY id DESC LIMIT $tab_limit",
        'best'     => "SELECT id, link FROM `produits` WHERE etat='1' ORDER BY note_avis DESC, nb_avis DESC, id DESC LIMIT $tab_limit",
        'promo'    => "SELECT id, link FROM `produits` WHERE etat='1' AND prix_promo <> 0 ORDER BY id DESC LIMIT $tab_limit",
        'featured' => "SELECT id, link FROM `produits` WHERE etat='1' AND afficher_accueil='1' ORDER BY id DESC LIMIT $tab_limit",
        'random'   => "SELECT id, link FROM `produits` WHERE etat='1' ORDER BY RAND() LIMIT $tab_limit",
    ];
    $tab_panels = [];
    foreach (array_filter(explode(',', (string) $tab_opts['tabs'])) as $tab_src) {
        if (!isset($tab_sql[$tab_src])) continue;
        $tab_res = executeRequete($tab_sql[$tab_src]);
        $tab_rows = [];
        while ($tab_res && ($tab_row = mysqli_fetch_assoc($tab_res))) { $tab_rows[] = $tab_row; }
        if (!empty($tab_rows)) {
            $tab_panels[] = ['src' => $tab_src, 'label' => $tab_labels[$tab_src], 'rows' => $tab_rows];
        }
    }
    if (!empty($tab_panels)):
  ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php hp_render_section_header($bloc_id, $bloc, $tab_opts, ['force_title' => true, 'see_all_url' => lienCategorie()]); ?>
      <div class="hp-tabs" data-hp-tabs>
        <div class="hp-tabs-nav" role="tablist" aria-label="<?php echo htmlspecialchars(strip_tags(titreBloc($bloc_id))); ?>">
          <?php foreach ($tab_panels as $tab_i => $panel):
            $panel_id = 'hp-tab-' . intval($bloc_id) . '-' . $tab_i;
          ?>
            <button type="button" class="hp-tab-btn" role="tab" id="<?php echo $panel_id; ?>-btn"
              aria-controls="<?php echo $panel_id; ?>" aria-selected="<?php echo $tab_i === 0 ? 'true' : 'false'; ?>"
              tabindex="<?php echo $tab_i === 0 ? '0' : '-1'; ?>" data-hp-tab="<?php echo $panel_id; ?>">
              <span><?php echo htmlspecialchars($panel['label']); ?></span>
              <span class="hp-tab-count"><?php echo count($panel['rows']); ?></span>
            </button>
          <?php endforeach; ?>
        </div>
        <?php foreach ($tab_panels as $tab_i => $panel):
          $panel_id = 'hp-tab-' . intval($bloc_id) . '-' . $tab_i;
        ?>
          <div class="hp-tabs-panel" id="<?php echo $panel_id; ?>" role="tabpanel" aria-labelledby="<?php echo $panel_id; ?>-btn" data-hp-panel <?php if ($tab_i > 0) echo 'hidden'; ?>>
            <?php if ($tab_layout === 'carousel'): ?>
            <div class="hp-carousel-wrap" data-hp-carousel>
              <button type="button" class="hp-carousel-btn hp-carousel-btn--prev" data-hp-carousel-prev aria-label="Produits précédents">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
              </button>
              <button type="button" class="hp-carousel-btn hp-carousel-btn--next" data-hp-carousel-next aria-label="Produits suivants">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
              </button>
            <?php endif; ?>
            <div class="hp-products-grid hp-layout-<?php echo htmlspecialchars($tab_layout); ?>" style="--hp-cols:<?php echo $tab_cols; ?>; --hp-cols-tablet:<?php echo $tab_tablet; ?>; --hp-cols-mobile:2;">
              <?php foreach ($panel['rows'] as $tab_i2 => $tab_prod): ?>
                <?php echo hp_render_product_card($tab_prod['id'], $tab_prod['link'], ($tab_layout === 'spotlight' && $tab_i2 === 0) ? 'hp-card--featured' : ''); ?>
              <?php endforeach; ?>
            </div>
            <?php if ($tab_layout === 'carousel'): ?>
            </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '15'): // ── Bento éditorial ──
    $bento_opts = bloc_options($bloc);
    $bento_items = [];
    $bento_res = executeRequete("SELECT * FROM `liste_section_content` WHERE `idbloc` = '" . intval($bloc_id) . "' ORDER BY `ordre` ASC, `id` ASC");
    while ($bento_res && ($bento_row = mysqli_fetch_assoc($bento_res))) { $bento_items[] = $bento_row; }
    if ($bento_opts['limit'] > 0) { $bento_items = array_slice($bento_items, 0, intval($bento_opts['limit'])); }
    if (!empty($bento_items)):
  ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php hp_render_section_header($bloc_id, $bloc, $bento_opts); ?>
      <div class="hp-bento">
        <?php foreach ($bento_items as $bento_i => $bento):
          $bento_img = '';
          if (!empty($bento['photo'])) {
              $bento_img = 'media/site/' . $bento['photo'];
          } elseif (!empty($bento['lien_url'])) {
              $bento_img = $bento['lien_url'];
          }
          $bento_link = !empty($bento['lien']) ? fixLien($bento['lien']) : '#';
          $bento_class = 'hp-bento-item';
          if ($bento_opts['bento_layout'] === 'feature') {
              if ($bento_i === 0) $bento_class .= ' hp-bento-item--feature';
              elseif ($bento_i === 1) $bento_class .= ' hp-bento-item--wide';
          } else {
              if ($bento_i % 5 === 0) $bento_class .= ' hp-bento-item--feature';
              elseif ($bento_i % 5 === 3) $bento_class .= ' hp-bento-item--wide';
          }
        ?>
          <a class="<?php echo $bento_class; ?>" href="<?php echo htmlspecialchars($bento_link); ?>">
            <?php if ($bento_img): ?>
              <img src="<?php echo htmlspecialchars($bento_img); ?>" alt="<?php echo htmlspecialchars($bento['titre']); ?>" loading="lazy">
            <?php endif; ?>
            <span class="hp-bento-overlay"></span>
            <div class="hp-bento-content">
              <?php if (!empty($bento['icone']) || !empty($bento['contenu'])): ?>
                <span class="hp-bento-kicker">
                  <?php if (!empty($bento['icone'])): ?><i class="<?php echo htmlspecialchars($bento['icone']); ?>"></i><?php endif; ?>
                  <?php if (!empty($bento['contenu'])): ?><?php echo htmlspecialchars($bento['contenu']); ?><?php endif; ?>
                </span>
              <?php endif; ?>
              <div class="hp-bento-title"><?php echo htmlspecialchars($bento['titre']); ?></div>
              <?php if (!empty($bento['titre_bouton'])): ?>
                <span class="hp-bento-arrow" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </span>
              <?php endif; ?>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '16'): // ── Chiffres clés ──
    $stats_opts = bloc_options($bloc);
    $stats_items = [];
    $stats_res = executeRequete("SELECT titre, contenu, icone FROM `liste_section_content` WHERE `idbloc` = '" . intval($bloc_id) . "' ORDER BY `ordre` ASC, `id` ASC");
    while ($stats_res && ($stat_row = mysqli_fetch_assoc($stats_res))) { $stats_items[] = $stat_row; }
    if (!empty($stats_items)):
      $stat_cols = max(1, min(4, intval($stats_opts['columns'])));
  ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php hp_render_section_header($bloc_id, $bloc, $stats_opts); ?>
      <div class="hp-stats" style="--hp-stat-cols:<?php echo $stat_cols; ?>">
        <?php foreach ($stats_items as $stat):
          $raw = trim(strip_tags((string) $stat['titre']));
          $num = null; $prefix = ''; $suffix = ''; $decimals = 0;
          if (preg_match('/^([^\d]*)([\d\s,.\x{00A0}\x{202F}]+)(.*)$/u', $raw, $m)) {
              $num_str = str_replace([' ', "\xC2\xA0", "\xE2\x80\xAF"], '', $m[2]);
              $num_str = str_replace(',', '.', $num_str);
              if (is_numeric($num_str)) {
                  $num = (float) $num_str;
                  $prefix = trim($m[1]);
                  $suffix = trim($m[3]);
                  $decimals = (strpos($num_str, '.') !== false) ? strlen(substr(strrchr($num_str, '.'), 1)) : 0;
              }
          }
        ?>
          <div class="hp-stat">
            <?php if (!empty($stat['icone'])): ?><span class="hp-stat-icon"><i class="<?php echo htmlspecialchars($stat['icone']); ?>"></i></span><?php endif; ?>
            <?php if ($num !== null): ?>
              <span class="hp-stat-value" data-hp-stat="1" data-count="<?php echo htmlspecialchars((string) $num); ?>" data-decimals="<?php echo $decimals; ?>" data-prefix="<?php echo htmlspecialchars($prefix); ?>" data-suffix="<?php echo htmlspecialchars($suffix); ?>"><?php echo htmlspecialchars($raw); ?></span>
            <?php else: ?>
              <span class="hp-stat-value"><?php echo htmlspecialchars($raw); ?></span>
            <?php endif; ?>
            <span class="hp-stat-label"><?php echo htmlspecialchars($stat['contenu']); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '17'): // ── Marques / logos ──
    $brands_opts = bloc_options($bloc);
    $brand_limit = $brands_opts['limit'] > 0 ? min(36, intval($brands_opts['limit'])) : 12;
    $brand_items = [];
    if ($brands_opts['brands_source'] === 'auto') {
        $brand_res = executeRequete("SELECT raison, photo FROM `marques` WHERE `etat` = '1' AND `photo` <> '' ORDER BY `ordre` ASC, `id` ASC LIMIT " . $brand_limit);
        while ($brand_res && ($brand_row = mysqli_fetch_assoc($brand_res))) {
            $brand_items[] = ['name' => $brand_row['raison'], 'img' => 'media/marques/' . $brand_row['photo'], 'link' => ''];
        }
    }
    if (empty($brand_items)) {
        $brand_res = executeRequete("SELECT titre, photo, lien_url, lien FROM `liste_section_content` WHERE `idbloc` = '" . intval($bloc_id) . "' ORDER BY `ordre` ASC, `id` ASC LIMIT " . $brand_limit);
        while ($brand_res && ($brand_row = mysqli_fetch_assoc($brand_res))) {
            $b_img = '';
            if (!empty($brand_row['photo'])) $b_img = 'media/site/' . $brand_row['photo'];
            elseif (!empty($brand_row['lien_url'])) $b_img = $brand_row['lien_url'];
            $brand_items[] = ['name' => $brand_row['titre'], 'img' => $b_img, 'link' => $brand_row['lien']];
        }
    }
    if (!empty($brand_items)):
      $brands_carousel = ($brands_opts['layout'] === 'carousel');
  ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php hp_render_section_header($bloc_id, $bloc, $brands_opts); ?>
      <?php if ($brands_carousel): ?>
        <div class="hp-brands">
          <div class="hp-brands-track">
            <?php for ($brand_loop = 0; $brand_loop < 2; $brand_loop++): ?>
              <?php foreach ($brand_items as $brand): ?>
                <?php if (!empty($brand['link'])): ?>
                  <a class="hp-brand-pill" href="<?php echo htmlspecialchars(fixLien($brand['link'])); ?>" title="<?php echo htmlspecialchars($brand['name']); ?>"><img class="hp-brand-logo" src="<?php echo htmlspecialchars($brand['img']); ?>" alt="<?php echo htmlspecialchars($brand['name']); ?>" loading="lazy"></a>
                <?php else: ?>
                  <span class="hp-brand-pill"><img class="hp-brand-logo" src="<?php echo htmlspecialchars($brand['img']); ?>" alt="<?php echo htmlspecialchars($brand['name']); ?>" loading="lazy"></span>
                <?php endif; ?>
              <?php endforeach; ?>
            <?php endfor; ?>
          </div>
        </div>
      <?php else: ?>
        <div class="hp-brands-grid">
          <?php foreach ($brand_items as $brand): ?>
            <?php if (!empty($brand['link'])): ?>
              <a class="hp-brand-pill" href="<?php echo htmlspecialchars(fixLien($brand['link'])); ?>" title="<?php echo htmlspecialchars($brand['name']); ?>"><img class="hp-brand-logo" src="<?php echo htmlspecialchars($brand['img']); ?>" alt="<?php echo htmlspecialchars($brand['name']); ?>" loading="lazy"></a>
            <?php else: ?>
              <span class="hp-brand-pill"><img class="hp-brand-logo" src="<?php echo htmlspecialchars($brand['img']); ?>" alt="<?php echo htmlspecialchars($brand['name']); ?>" loading="lazy"></span>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '18'): // ── Compte à rebours ──
    $cd_opts = bloc_options($bloc);
    $cd_end  = strtotime((string) $cd_opts['countdown_end']);
    if ($cd_end && $cd_end > time()):
      $cd_link = trim((string) $cd_opts['countdown_link']);
      $cd_href = $cd_link !== '' ? fixLien($cd_link) : lienCategorie();
  ?>
  <div class="<?php echo $bloc_classes; ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <div class="hp-countdown" data-hp-countdown="<?php echo intval($cd_end); ?>">
        <div>
          <span class="hp-countdown-kicker">
            <i class="fa-solid fa-bolt"></i>
            <?php echo htmlspecialchars(!empty($bloc['badge_titre']) ? $bloc['badge_titre'] : 'Offre limitée'); ?>
          </span>
          <div class="hp-countdown-title"><?php echo titreBloc($bloc_id); ?></div>
          <?php if (trim((string) $cd_opts['countdown_text']) !== ''): ?>
            <p class="hp-countdown-text"><?php echo nl2br(htmlspecialchars($cd_opts['countdown_text'])); ?></p>
          <?php endif; ?>
          <?php if (trim((string) $cd_opts['countdown_coupon']) !== ''): ?>
            <button type="button" class="hp-countdown-coupon" data-copy-coupon="<?php echo htmlspecialchars($cd_opts['countdown_coupon']); ?>" title="Cliquer pour copier le code">
              <i class="fa-regular fa-copy"></i>
              <span>Code : <?php echo htmlspecialchars($cd_opts['countdown_coupon']); ?></span>
            </button>
          <?php endif; ?>
          <div>
            <a class="hp-countdown-cta" href="<?php echo htmlspecialchars($cd_href); ?>">
              <?php echo htmlspecialchars($cd_opts['countdown_cta'] !== '' ? $cd_opts['countdown_cta'] : 'Voir les offres'); ?>
              <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
          </div>
        </div>
        <div class="hp-countdown-boxes">
          <div class="hp-countdown-unit"><span class="hp-countdown-num" data-cd="days">00</span><span class="hp-countdown-label">Jours</span></div>
          <div class="hp-countdown-unit"><span class="hp-countdown-num" data-cd="hours">00</span><span class="hp-countdown-label">Heures</span></div>
          <div class="hp-countdown-unit"><span class="hp-countdown-num" data-cd="minutes">00</span><span class="hp-countdown-label">Min</span></div>
          <div class="hp-countdown-unit"><span class="hp-countdown-num" data-cd="seconds">00</span><span class="hp-countdown-label">Sec</span></div>
        </div>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php elseif ($type_bloc == '19' && module_actif('diagnostic')): // ── Diagnostic / Besoins client ── ?>
    <div id="<?php echo htmlspecialchars($bloc_dom_id); ?>" class="<?php echo $bloc_classes; ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
      <div class="hp-container">
        <?php
        hp_render_section_header($bloc_id, $bloc, $bloc_opts, [
            'badge_text'  => trim((string) ($bloc['badge_titre'] ?? '')) !== '' ? trim((string) $bloc['badge_titre']) : 'Conseil personnalisé',
            'force_badge' => true,
        ]);
        $diag_widget_id = 'diag-bloc-' . intval($bloc_id);
        $diag_form_id   = intval($bloc_opts['diag_form_id'] ?? 0);
        include(__DIR__ . '/diagnostic-widget.php');
        ?>
      </div>
    </div>
    <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>

  <?php elseif (($type_bloc == $tm_avis_type || $type_bloc == $tm_wa_type) && module_actif('temoignages')): // ── Témoignages / Avis WhatsApp ──
    $tm_type   = ($type_bloc == $tm_wa_type) ? 'whatsapp' : 'avis';
    $tm_opts   = bloc_options($bloc);
    $tm_limit  = $tm_opts['limit'] > 0 ? $tm_opts['limit'] : 9;
    $tm_cols   = $tm_opts['columns'];
    $tm_layout = $tm_opts['layout'];
    $tm_sql = "SELECT t.*, p.link AS produit_link
               FROM `temoignages` t
               LEFT JOIN `produits` p ON p.id = t.produit_id
               WHERE t.etat = '1' AND t.consentement = '1' AND t.type = '".$tm_type."'
               ORDER BY t.ordre ASC, t.id DESC
               LIMIT " . intval($tm_limit);
    $tm_res = executeRequete($tm_sql);
    $tm_rows = [];
    while ($tm_res && ($tm_row = mysqli_fetch_assoc($tm_res))) {
        $tm_rows[] = $tm_row;
    }
    $tm_show_section = !empty($tm_rows) || $tm_type === 'avis';
    if ($tm_show_section):
  ?>
  <div class="<?php echo trim('tm-section ' . $bloc_classes); ?>" id="<?php echo htmlspecialchars($bloc_dom_id); ?>"<?php echo $bloc_style !== '' ? ' style="' . htmlspecialchars($bloc_style, ENT_QUOTES) . '"' : ''; ?>>
    <div class="hp-container">
      <?php
        $tm_review_btn = ($tm_type === 'avis')
          ? '<button type="button" class="tm-add-review-btn" data-tm-open-review><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>Laisser un avis</button>'
          : '';
        hp_render_section_header($bloc_id, $bloc, $tm_opts, ['extra_right_html' => $tm_review_btn]);
      ?>
      <?php if (!empty($tm_rows)): ?>
      <div class="<?php echo $tm_layout === 'carousel' ? 'tm-layout-carousel' : ''; ?>" style="--tm-cols:<?php echo intval($tm_cols); ?>;">
        <div class="tm-grid">
          <?php foreach ($tm_rows as $tm): ?>
            <?php
              $tm_capture = trim($tm['capture']);
              $tm_capture_url = '';
              if ($tm_capture !== '') {
                  $tm_capture_url = preg_match('#^https?://#i', $tm_capture) ? $tm_capture : 'media/site/' . rawurlencode($tm_capture);
              }
              $tm_photo = trim($tm['photo']);
              $tm_photo_url = $tm_photo !== '' ? (preg_match('#^https?://#i', $tm_photo) ? $tm_photo : 'media/site/' . rawurlencode($tm_photo)) : '';
              $tm_note = max(1, min(5, intval($tm['note'])));
            ?>
            <article class="tm-card <?php echo $tm_type === 'whatsapp' ? 'tm-wa-card tm-wa-chat' : ''; ?>">
              <?php if ($tm_type === 'whatsapp'): ?>
                <div class="tm-wa-chat-head">
                  <div class="tm-wa-chat-head-left">
                    <span class="tm-wa-chat-avatar" aria-hidden="true">
                      <?php echo htmlspecialchars(function_exists('mb_substr') ? mb_substr($tm['nom'], 0, 1, 'UTF-8') : substr($tm['nom'], 0, 1)); ?>
                    </span>
                    <div>
                      <div class="tm-wa-chat-name"><?php echo htmlspecialchars($tm['nom']); ?></div>
                      <div class="tm-wa-chat-status">en ligne</div>
                    </div>
                  </div>
                  <span class="tm-wa-badge tm-wa-badge-inline">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20Z"/></svg>
                    WhatsApp
                  </span>
                </div>
                <div class="tm-wa-chat-body">
                  <div class="tm-wa-bubble tm-wa-bubble-in">
                    <div class="tm-wa-bubble-author"><?php echo htmlspecialchars($tm['nom']); ?></div>
                    <?php if (trim($tm['message']) !== ''): ?>
                      <div class="tm-wa-bubble-text"><?php echo nl2br(htmlspecialchars($tm['message'])); ?></div>
                    <?php endif; ?>
                    <?php if ($tm_capture_url !== ''): ?>
                      <a href="<?php echo htmlspecialchars($tm_capture_url); ?>" class="tm-wa-shot tm-wa-shot-inline" data-tm-lightbox="<?php echo htmlspecialchars($tm_capture_url); ?>" aria-label="Agrandir la capture WhatsApp">
                        <img src="<?php echo htmlspecialchars($tm_capture_url); ?>" alt="Avis WhatsApp de <?php echo htmlspecialchars($tm['nom']); ?>" loading="lazy">
                      </a>
                    <?php endif; ?>
                    <div class="tm-wa-bubble-meta">
                      <span><?php echo !empty($tm['ville']) ? htmlspecialchars($tm['ville']) : 'Avis client'; ?></span>
                      <span class="tm-wa-ticks" aria-label="lu">✓✓</span>
                    </div>
                  </div>
                  <div class="tm-wa-bubble tm-wa-bubble-out">
                    <div class="tm-wa-bubble-text">Merci pour votre retour ! 🙏</div>
                    <div class="tm-wa-bubble-meta"><span><?php echo htmlspecialchars($nom_site ?? 'MaxShop'); ?></span><span class="tm-wa-ticks" aria-label="lu">✓✓</span></div>
                  </div>
                </div>
              <?php else: ?>
                <svg class="tm-quote-icon" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M9.5 4C6.5 4 4 6.5 4 9.5S6.5 15 9.5 15c.2 0 .4 0 .6-.1C9.3 17.2 7.7 19 5.6 20l.8 1.6C10.8 19.3 13.6 15 13.6 9.9 13.6 6.6 12.8 4 9.5 4Zm10 0C16.5 4 14 6.5 14 9.5S16.5 15 19.5 15c.2 0 .4 0 .6-.1C19.3 17.2 17.7 19 15.6 20l.8 1.6C20.8 19.3 23.6 15 23.6 9.9 23.6 6.6 22.8 4 19.5 4Z"/></svg>
                <div class="tm-stars" aria-label="<?php echo $tm_note; ?> sur 5">
                  <?php for ($star = 1; $star <= 5; $star++): ?>
                    <span><?php echo $star <= $tm_note ? '★' : '☆'; ?></span>
                  <?php endfor; ?>
                </div>
                <p class="tm-message"><?php echo nl2br(htmlspecialchars($tm['message'])); ?></p>
              <?php endif; ?>

              <div class="tm-author">
                <?php if ($tm_photo_url !== ''): ?>
                  <img class="tm-avatar" src="<?php echo htmlspecialchars($tm_photo_url); ?>" alt="<?php echo htmlspecialchars($tm['nom']); ?>" loading="lazy">
                <?php else: ?>
                  <span class="tm-avatar" aria-hidden="true"><?php echo htmlspecialchars(function_exists('mb_substr') ? mb_substr($tm['nom'], 0, 1, 'UTF-8') : substr($tm['nom'], 0, 1)); ?></span>
                <?php endif; ?>
                <div>
                  <div class="tm-name"><?php echo htmlspecialchars($tm['nom']); ?></div>
                  <?php if (trim($tm['ville']) !== ''): ?>
                    <div class="tm-city"><?php echo htmlspecialchars($tm['ville']); ?></div>
                  <?php endif; ?>
                  <?php if (!empty($tm['produit_link'])): ?>
                    <a class="tm-product-link" href="<?php echo htmlspecialchars(lienProduits($tm['produit_link'])); ?>">Voir le produit acheté →</a>
                  <?php elseif (trim($tm['source_url']) !== '' && preg_match('#^https?://#i', trim($tm['source_url']))): ?>
                    <a class="tm-product-link" href="<?php echo htmlspecialchars(trim($tm['source_url'])); ?>" target="_blank" rel="noopener nofollow">Voir l'avis original →</a>
                  <?php endif; ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php else: ?>
        <p style="color:var(--shop-text-secondary); margin:0 0 1rem;">Soyez le premier à partager votre expérience.</p>
      <?php endif; ?>
    </div>
  </div>
  <?php if ($tm_type === 'avis' && empty($GLOBALS['tm_review_modal_rendered'])): $GLOBALS['tm_review_modal_rendered'] = true;
    $tm_client_nom = '';
    $tm_client_ville = '';
    $tm_client_email = '';
    if (!empty($_SESSION['client_id'])) {
        $tm_client_nom = trim((string) prenomClient($_SESSION['client_id']) . ' ' . (string) nomClient($_SESSION['client_id']));
        $tm_client_ville = function_exists('villeClient') ? trim((string) villeClient($_SESSION['client_id'])) : '';
        $tm_client_email = function_exists('emailClient') ? trim((string) emailClient($_SESSION['client_id'])) : '';
    }
    $tm_site_key = '';
    $tm_cfg = @mysqli_query($connexion, "SELECT cloudflare_site_key FROM site_configuration LIMIT 1");
    if ($tm_cfg && ($tm_cfg_row = mysqli_fetch_assoc($tm_cfg))) {
        $tm_site_key = (string) ($tm_cfg_row['cloudflare_site_key'] ?? '');
    }
  ?>
  <div class="tm-review-modal" id="tm-review-modal" aria-hidden="true">
    <div class="tm-review-dialog" role="dialog" aria-modal="true" aria-labelledby="tm-review-title">
      <div class="tm-review-head">
        <div>
          <h3 class="tm-review-title" id="tm-review-title">Laisser un avis</h3>
          <p class="tm-review-sub">Partagez votre expérience. Votre avis sera publié après validation.</p>
        </div>
        <button type="button" class="tm-review-close" data-tm-close-review aria-label="Fermer">×</button>
      </div>
      <div class="tm-review-body">
        <form id="tm-review-form" enctype="multipart/form-data">
          <input type="text" name="website" class="tm-review-honeypot" tabindex="-1" autocomplete="off">
          <div class="tm-review-grid">
            <div class="tm-review-field">
              <label for="tm-review-nom">Nom et prénom *</label>
              <input id="tm-review-nom" name="nom" type="text" required value="<?php echo htmlspecialchars($tm_client_nom); ?>" placeholder="Votre nom et prénom">
            </div>
            <div class="tm-review-field">
              <label for="tm-review-ville">Ville (optionnel)</label>
              <input id="tm-review-ville" name="ville" type="text" value="<?php echo htmlspecialchars($tm_client_ville); ?>" placeholder="Votre ville">
            </div>
            <div class="tm-review-field">
              <label for="tm-review-note">Note *</label>
              <select id="tm-review-note" name="note">
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Très bien</option>
                <option value="3">3 - Moyen</option>
                <option value="2">2 - Décevant</option>
                <option value="1">1 - Mauvais</option>
              </select>
            </div>
            <div class="tm-review-field">
              <label for="tm-review-photo">Photo (optionnel)</label>
              <input id="tm-review-photo" name="photo" type="file" accept="image/*">
            </div>
            <div class="tm-review-field tm-review-field-full">
              <label for="tm-review-message">Votre avis *</label>
              <textarea id="tm-review-message" name="message" required placeholder="Racontez votre expérience..."></textarea>
            </div>
            <div class="tm-review-field tm-review-field-full">
              <label style="display:flex;gap:.6rem;align-items:flex-start;font-weight:500;">
                <input type="checkbox" name="consentement" value="1" required style="margin-top:.2rem;">
                <span>J'accepte que mon avis soit publié sur le site.</span>
              </label>
            </div>
          </div>
          <?php if ($tm_site_key !== ''): ?>
            <div class="cf-turnstile" data-sitekey="<?php echo htmlspecialchars($tm_site_key); ?>" style="margin-top:.9rem;"></div>
          <?php endif; ?>
          <div class="tm-review-actions">
            <button type="submit" class="tm-review-submit">Envoyer mon avis</button>
            <span class="tm-review-note">Protégé par Cloudflare Turnstile.</span>
          </div>
          <div class="tm-review-alert" id="tm-review-alert"></div>
        </form>
      </div>
    </div>
  </div>
  <script>
  (function(){
    var modal = document.getElementById('tm-review-modal');
    if (!modal) return;
    function openModal(){ modal.classList.add('is-open'); modal.setAttribute('aria-hidden','false'); }
    function closeModal(){ modal.classList.remove('is-open'); modal.setAttribute('aria-hidden','true'); }
    document.addEventListener('click', function(e){
      var openBtn = e.target.closest('[data-tm-open-review]');
      if (openBtn) { e.preventDefault(); openModal(); return; }
      if (e.target.closest('[data-tm-close-review]') || e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeModal(); });
    var form = document.getElementById('tm-review-form');
    var alertBox = document.getElementById('tm-review-alert');
    if (!form) return;
    form.addEventListener('submit', async function(e){
      e.preventDefault();
      alertBox.className = 'tm-review-alert';
      alertBox.textContent = '';
      var btn = form.querySelector('.tm-review-submit');
      if (btn) { btn.disabled = true; btn.textContent = 'Envoi...'; }
      try {
        var fd = new FormData(form);
        var res = await fetch('ajax/submit_temoignage.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        var data = await res.json();
        if (data && data.ok) {
          alertBox.className = 'tm-review-alert is-ok';
          alertBox.textContent = data.message || 'Merci, votre avis a été envoyé.';
          form.reset();
          if (window.turnstile) { try { window.turnstile.reset(); } catch(err) {} }
        } else {
          alertBox.className = 'tm-review-alert is-err';
          alertBox.textContent = (data && data.error) ? data.error : 'Une erreur est survenue.';
          if (window.turnstile) { try { window.turnstile.reset(); } catch(err) {} }
        }
      } catch(err) {
        alertBox.className = 'tm-review-alert is-err';
        alertBox.textContent = 'Erreur réseau. Veuillez réessayer.';
      } finally {
        if (btn) { btn.disabled = false; btn.textContent = 'Envoyer mon avis'; }
      }
    });
  })();
  </script>
  <?php if ($tm_site_key !== ''): ?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <?php endif; ?>
  <?php endif; ?>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; ?>

  <?php endif; // end type checks
  endwhile; // end blocs loop
  ?>

  <!-- ════════════════════════════════════════════════
       ÉQUIPEMENTS — Horizontal Scroller
       ════════════════════════════════════════════════ -->
  <?php if (affichageAccueilBloc(7) == '1'):
    $req_eq = "SELECT * FROM `produits` WHERE `type`='E' AND `etat`='1' ORDER BY `id` ASC LIMIT 10";
    $res_eq = executeRequete($req_eq);
    $eq_count = mysqli_num_rows($res_eq);
    if ($eq_count > 0):
  ?>
  <div class="hp-section hp-block hp-opt-gap-sm <?php echo htmlspecialchars($bloc_anim); ?>">
    <div class="hp-container">
      <?php
        hp_render_section_header(7, [], bloc_options_defaults(), [
            'force_title'   => true,
            'custom_title'  => (affichageTitreBloc(7) == '1') ? titreBloc(7) : 'Nos Équipements',
            'see_all_url'   => lienCategorie(),
            'see_all_label' => 'Tous les produits',
        ]);
      ?>

      <div class="hp-scroller">
        <?php while ($eq = mysqli_fetch_array($res_eq)): ?>
          <div class="hp-scroller-item">
            <article class="hp-card">
              <div class="hp-card-img-wrap">
                <a href="<?php echo lienProduits($eq['link']); ?>">
                  <img src="<?php echo photoProduitsSite($eq['id']); ?>" alt="<?php echo htmlspecialchars(titreProduits($eq['id'])); ?>" loading="lazy">
                </a>
              </div>
              <div class="hp-card-body">
                <div class="hp-card-name" style="-webkit-line-clamp:2;">
                  <a href="<?php echo lienProduits($eq['link']); ?>"><?php echo titreProduits($eq['id']); ?></a>
                </div>
                <div class="hp-card-footer">
                  <div class="hp-price-row">
                    <?php if (hasVariationPrices($eq['id'])): ?>
                      <span style="font-size:0.7rem; color:var(--shop-text-secondary,#6b7280); font-weight:400; display:block; margin-bottom:-2px;">À partir de</span>
                    <?php endif; ?>
                    <?php if (prixPromoProduits($eq['id']) != '0.000'): ?>
                      <span class="hp-price-main"><?php echo prixPromoProduits($eq['id']); ?> DT</span>
                      <span class="hp-price-old"><?php echo prixVenteProduits($eq['id']); ?> DT</span>
                    <?php else: ?>
                      <span class="hp-price-main"><?php echo prixVenteProduits($eq['id']); ?> DT</span>
                    <?php endif; ?>
                  </div>
                  <?php $ancre = ancreProduits($eq['id']) ?: 'Commander'; ?>
                  <div class="hp-card-btn-row" style="margin-top:0.5rem;">
                    <button class="hp-btn-cart" onclick="addToCart1(<?php echo $eq['id']; ?>, '1')" style="width:100%; font-size:0.8rem;">
                        <?php echo htmlspecialchars($ancre); ?>
                    </button>
                    <a href="<?php echo lienProduits($eq['link']); ?>" class="hp-btn-detail" title="Voir le produit" style="width:100%;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span class="hp-btn-text">Détails</span>
                    </a>
                  </div>
                </div>
              </div>
            </article>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
  <?php if ($hp_show_dividers): ?><div class="hp-divider"></div><?php endif; ?>
  <?php endif; endif; ?>

</div><!-- hp-body -->

<!-- Lightbox des captures d'avis WhatsApp -->
<div class="tm-lightbox" id="tm-lightbox" role="dialog" aria-modal="true" aria-label="Aperçu de l'avis WhatsApp">
  <button type="button" class="tm-lightbox-close" id="tm-lightbox-close" aria-label="Fermer">×</button>
  <img src="" alt="Avis WhatsApp agrandi" id="tm-lightbox-img">
</div>

<script>
(function () {
  var lightbox = document.getElementById('tm-lightbox');
  var img = document.getElementById('tm-lightbox-img');
  var close = document.getElementById('tm-lightbox-close');
  if (!lightbox || !img) return;

  function openLightbox(src) {
    img.src = src;
    lightbox.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }
  function closeLightbox() {
    lightbox.classList.remove('is-open');
    img.src = '';
    document.body.style.overflow = '';
  }

  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-tm-lightbox]');
    if (trigger) {
      event.preventDefault();
      openLightbox(trigger.getAttribute('data-tm-lightbox'));
      return;
    }
    if (event.target === lightbox) {
      closeLightbox();
    }
  });
  if (close) close.addEventListener('click', closeLightbox);
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && lightbox.classList.contains('is-open')) {
      closeLightbox();
    }
  });
})();
</script>

<!-- Section Carousel & Reveal Animations JS helper -->
<script>
(function() {
  // Carousel logic
  var tracks = {};
  var cursors = {};
  window.scGo = function(id, dir) {
    if (!tracks[id]) {
      tracks[id] = document.getElementById('sc-track-' + id);
      cursors[id] = 0;
    }
    var total = tracks[id].children.length;
    cursors[id] = ((cursors[id] + dir) % total + total) % total;
    tracks[id].style.transform = 'translateX(-' + (cursors[id] * 100) + '%)';
  };

  // Scroll Reveal and Mobile Tap Logic for Promo Cards
  document.addEventListener('DOMContentLoaded', function() {
    const revealItems = document.querySelectorAll('.hp-reveal-item');
    
    // 1. Intersection Observer for Scroll Reveal
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('reveal-active');
            observer.unobserve(entry.target); // Animate only once
          }
        });
      }, {
        root: null,
        threshold: 0.15, // Trigger when 15% of the card is visible
        rootMargin: '0px 0px -50px 0px'
      });

      revealItems.forEach(item => {
        observer.observe(item);
      });
    } else {
      revealItems.forEach(item => {
        item.classList.add('reveal-active');
      });
    }

    // 2. Mobile Tap-to-Reveal Logic (prevent immediate navigation)
    revealItems.forEach(card => {
        // We use click to catch standard link following logic
        card.addEventListener('click', function(e) {
            // Check if device supports touch to infer mobile usage
            const isTouch = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
            
            if (isTouch) {
                // If it doesn't have the active class, it's the first tap
                if (!this.classList.contains('hover-active')) {
                    e.preventDefault(); // Stop navigation
                    
                    // Remove hover-active from all other cards to keep only one open
                    document.querySelectorAll('.hp-reveal-item.hover-active').forEach(other => {
                        if (other !== this) other.classList.remove('hover-active');
                    });
                    
                    this.classList.add('hover-active'); // Add active state for CSS reveal
                }
                // If it DOES have hover-active, we let the click pass through, navigating normally.
            }
        });
    });

    // Optional: Clicking outside closes any open mobile card
    document.addEventListener('touchstart', function(e) {
        if (!e.target.closest('.hp-reveal-item')) {
            document.querySelectorAll('.hp-reveal-item.hover-active').forEach(card => {
                card.classList.remove('hover-active');
            });
        }
    }, {passive: true});

  });
})();
</script>

<!-- Onglets produits, chiffres animés et compte à rebours -->
<script>
(function () {
  // ── Onglets produits ──
  document.querySelectorAll('[data-hp-tabs]').forEach(function (root) {
    var buttons = Array.prototype.slice.call(root.querySelectorAll('[data-hp-tab]'));
    var panels = Array.prototype.slice.call(root.querySelectorAll('[data-hp-panel]'));
    if (!buttons.length) return;

    function activate(targetId) {
      buttons.forEach(function (btn) {
        var on = btn.getAttribute('data-hp-tab') === targetId;
        btn.setAttribute('aria-selected', on ? 'true' : 'false');
        btn.tabIndex = on ? 0 : -1;
      });
      panels.forEach(function (panel) {
        panel.hidden = panel.id !== targetId;
      });
    }

    buttons.forEach(function (btn, index) {
      btn.addEventListener('click', function () {
        activate(btn.getAttribute('data-hp-tab'));
      });
      btn.addEventListener('keydown', function (event) {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
        event.preventDefault();
        var next = (index + (event.key === 'ArrowRight' ? 1 : -1) + buttons.length) % buttons.length;
        buttons[next].focus();
        activate(buttons[next].getAttribute('data-hp-tab'));
      });
    });
  });

  // ── Révélation au scroll des blocs (respecte prefers-reduced-motion) ──
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var revealEls = Array.prototype.slice.call(document.querySelectorAll('.hp-reveal'));
  if (revealEls.length) {
    if (!reduceMotion && 'IntersectionObserver' in window) {
      var revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-in');
            revealObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
      revealEls.forEach(function (el) { revealObserver.observe(el); });
    } else {
      revealEls.forEach(function (el) { el.classList.add('is-in'); });
    }
  }

  // ── Carrousels produits horizontaux ──
  document.querySelectorAll('[data-hp-carousel]').forEach(function (wrap) {
    var track = wrap.querySelector('.hp-layout-carousel');
    var prev = wrap.querySelector('[data-hp-carousel-prev]');
    var next = wrap.querySelector('[data-hp-carousel-next]');
    if (!track) return;

    function update() {
      var max = track.scrollWidth - track.clientWidth - 2;
      if (prev) prev.classList.toggle('is-hidden', track.scrollLeft <= 2);
      if (next) next.classList.toggle('is-hidden', track.scrollLeft >= max);
    }
    function stepAmount() {
      var card = track.querySelector('.hp-card');
      return card ? (card.getBoundingClientRect().width + 10) * 2 : track.clientWidth * 0.8;
    }
    function move(dir) {
      track.scrollBy({ left: dir * stepAmount(), behavior: reduceMotion ? 'auto' : 'smooth' });
    }
    if (prev) prev.addEventListener('click', function () { move(-1); });
    if (next) next.addEventListener('click', function () { move(1); });
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  });

  // ── Chiffres clés animés ──
  var statEls = Array.prototype.slice.call(document.querySelectorAll('[data-hp-stat]'));
  function animateStat(el) {
    if (el.dataset.hpDone === '1') return;
    el.dataset.hpDone = '1';
    var target = parseFloat(el.getAttribute('data-count'));
    if (!isFinite(target)) return;
    var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10) || 0;
    var prefix = el.getAttribute('data-prefix') || '';
    var suffix = el.getAttribute('data-suffix') || '';
    var start = null;

    function frame(now) {
      if (start === null) start = now;
      var progress = Math.min(1, (now - start) / 1400);
      var eased = 1 - Math.pow(1 - progress, 3);
      var value = target * eased;
      var formatted = value.toLocaleString('fr-FR', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
      });
      el.textContent = prefix + formatted + suffix;
      if (progress < 1) requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }
  if (statEls.length) {
    if ('IntersectionObserver' in window) {
      var statObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateStat(entry.target);
            statObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.35 });
      statEls.forEach(function (el) { statObserver.observe(el); });
    } else {
      statEls.forEach(animateStat);
    }
  }

  // ── Compte à rebours ──
  var countdowns = Array.prototype.slice.call(document.querySelectorAll('[data-hp-countdown]'));
  if (countdowns.length) {
    function pad(value) { return String(Math.max(0, value)).padStart(2, '0'); }
    function updateCountdown(root) {
      var end = parseInt(root.getAttribute('data-hp-countdown'), 10);
      var diff = end - Math.floor(Date.now() / 1000);
      if (!isFinite(end) || diff <= 0) {
        root.querySelectorAll('[data-cd]').forEach(function (el) { el.textContent = '00'; });
        return;
      }
      var days = Math.floor(diff / 86400);
      var hours = Math.floor((diff % 86400) / 3600);
      var minutes = Math.floor((diff % 3600) / 60);
      var seconds = diff % 60;
      var map = { days: days, hours: hours, minutes: minutes, seconds: seconds };
      root.querySelectorAll('[data-cd]').forEach(function (el) {
        var key = el.getAttribute('data-cd');
        if (key in map) el.textContent = pad(map[key]);
      });
    }
    countdowns.forEach(function (root) {
      updateCountdown(root);
      setInterval(function () { updateCountdown(root); }, 1000);
    });
  }

  // ── Barre de progression de lecture (scroll) ──
  var scrollBar = document.getElementById('hp-scroll-progress');
  if (scrollBar) {
    window.addEventListener('scroll', function () {
      var doc = document.documentElement;
      var maxScroll = (doc.scrollHeight - window.innerHeight) || 1;
      var pct = Math.max(0, Math.min(100, (window.scrollY / maxScroll) * 100));
      scrollBar.style.width = pct.toFixed(1) + '%';
    }, { passive: true });
  }

  // ── Copier le code promo du bloc Compte à rebours ──
  document.addEventListener('click', function (e) {
    var couponBtn = e.target.closest('[data-copy-coupon]');
    if (!couponBtn) return;
    var code = couponBtn.getAttribute('data-copy-coupon');
    if (!code) return;
    var labelEl = couponBtn.querySelector('span');
    var orig = labelEl ? labelEl.textContent : '';
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(code).catch(function () {});
    }
    if (labelEl) {
      labelEl.textContent = 'Code copié : ' + code + ' ✓';
      setTimeout(function () { labelEl.textContent = orig; }, 2200);
    }
  });
})();
</script>
