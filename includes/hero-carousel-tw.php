<?php
/**
 * ============================================================
 * SHOP — Hero Carousel 2026 (Tailwind — remplace header.php)
 * ============================================================
 * Remplace le Bootstrap carousel de header.php.
 * Données alimentées depuis la table `sliders` via l'admin.
 * Fonctions utilisées : photoSliderSite(), lienSlider()
 * Usage : <?php include('includes/hero-carousel-tw.php'); ?>
 * ============================================================
 */

// Fetch configuration
$req_conf = executeRequete("SELECT carousel_autoplay, carousel_interval, carousel_hauteur, carousel_afficher_fleches, carousel_afficher_points, carousel_afficher_compteur, carousel_afficher_progressbar FROM site_configuration WHERE id=1");
$conf = mysqli_fetch_assoc($req_conf);
$c_autoplay = $conf['carousel_autoplay'] ?? 1;
$c_interval = $conf['carousel_interval'] ?? 4000;
$c_hauteur = $conf['carousel_hauteur'] ?? 'clamp(320px, 52vw, 640px)';
$c_fleches = $conf['carousel_afficher_fleches'] ?? 1;
$c_points = $conf['carousel_afficher_points'] ?? 1;
$c_compteur = $conf['carousel_afficher_compteur'] ?? 1;
$c_progress = $conf['carousel_afficher_progressbar'] ?? 1;

// Fetch sliders from DB
$slider_items = [];
$req_sliders  = "SELECT * FROM `sliders` WHERE `etat` = '1' ORDER BY `ordre`";
$res_sliders  = executeRequete($req_sliders);
while ($sl = mysqli_fetch_array($res_sliders)) {
    $slider_items[] = $sl;
}
$slider_count = count($slider_items);
?>

<?php if ($slider_count > 0): ?>
<!-- ═══════════════════════════════════════════════════════
     HERO CAROUSEL — Futuristic 2026
     ═══════════════════════════════════════════════════════ -->
<style>
  /* ── Carousel wrapper ── */
  .sh-hero {
    position: relative;
    overflow: hidden;
    background: var(--shop-bg-alt-dark, #0D0B1A);
    box-shadow: 0 18px 45px -18px rgba(15, 23, 42, 0.32);
  }
  html.dark .sh-hero { background: #0D0B1A; }

  /* ── Slides track ── */
  .sh-hero-track {
    display: flex;
    transition: transform 720ms cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform;
  }

  /* ── Single slide ── */
  .sh-hero-slide {
    min-width: 100%;
    position: relative;
    overflow: hidden;
  }
  .sh-hero-slide img {
    width: 100%;
    height: <?php echo htmlspecialchars($c_hauteur); ?>;
    object-fit: cover;
    object-position: center;
    display: block;
    transition: transform 9000ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }
  .sh-hero-slide.is-active img {
    transform: scale(1.045);
  }

  /* ── Gradient overlay ── */
  .sh-hero-overlay {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
      linear-gradient(to top, rgba(13,11,26,0.42) 0%, transparent 32%),
      radial-gradient(circle at 80% 20%, color-mix(in srgb, var(--shop-primary, #5A31F4) 16%, transparent), transparent 55%);
  }

  /* ── Slide content (optional title/badge from admin) ── */
  .sh-slide-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: clamp(1.5rem, 4vw, 3rem) clamp(1.5rem, 6vw, 5rem);
    z-index: 3;
  }

  /* ── Navigation arrows ── */
  .sh-hero-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.32);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,0.24);
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 260ms cubic-bezier(0.22, 1, 0.36, 1);
  }
  .sh-hero-btn:hover {
    background: var(--shop-primary, #5A31F4);
    border-color: var(--shop-primary, #5A31F4);
    transform: translateY(-50%) scale(1.08);
    box-shadow: 0 8px 24px color-mix(in srgb, var(--shop-primary, #5A31F4) 55%, transparent);
  }
  .sh-hero-btn-prev { left: 1rem; }
  .sh-hero-btn-next { right: 1rem; }

  @media (min-width: 768px) {
    .sh-hero-btn { width: 50px; height: 50px; }
    .sh-hero-btn-prev { left: 1.75rem; }
    .sh-hero-btn-next { right: 1.75rem; }
  }

  /* ── Dots navigation ── */
  .sh-hero-dots {
    position: absolute;
    bottom: 1.15rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    display: flex;
    gap: 0.45rem;
    align-items: center;
    padding: 0.4rem 0.65rem;
    border-radius: 9999px;
    background: rgba(15, 23, 42, 0.35);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.16);
  }
  .sh-hero-dot {
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: rgba(255, 255, 255, 0.45);
    cursor: pointer;
    transition: all 320ms cubic-bezier(0.22, 1, 0.36, 1);
    border: none;
    padding: 0;
  }
  .sh-hero-dot.is-active {
    width: 26px;
    background: white;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.55);
  }

  /* ── Progress bar ── */
  .sh-hero-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9));
    z-index: 10;
    transform-origin: left;
    animation: sh-progress 4000ms linear;
  }
  @keyframes sh-progress {
    from { width: 0%; }
    to   { width: 100%; }
  }

  /* ── Slide counter ── */
  .sh-slide-counter {
    position: absolute;
    top: 1.15rem;
    right: 1.25rem;
    z-index: 10;
    padding: 0.35rem 0.75rem;
    border-radius: 9999px;
    background: rgba(15, 23, 42, 0.38);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: rgba(255,255,255,0.78);
    font-family: 'Inter', monospace;
    display: flex;
    align-items: baseline;
    gap: 0.25rem;
  }
  .sh-slide-counter .current {
    font-size: 1rem;
    color: white;
  }

  /* ── Animated Slide Button ── */
  .sh-slide-content-btn {
    position: absolute;
    bottom: clamp(2.25rem, 5vw, 3.75rem);
    right: clamp(1.25rem, 5vw, 3.75rem);
    z-index: 10;
  }
  .sh-btn-animated {
    display: inline-flex;
    align-items: center;
    gap: 0.65rem;
    background: linear-gradient(135deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9));
    color: #ffffff !important;
    padding: 0.8rem 1.55rem;
    border-radius: 9999px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none !important;
    box-shadow: 0 12px 28px -6px color-mix(in srgb, var(--shop-primary, #5A31F4) 55%, rgba(0,0,0,0.3));
    transition: all 350ms cubic-bezier(0.22, 1, 0.36, 1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.35);
    overflow: hidden;
    position: relative;
  }
  .sh-btn-animated::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 35%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.42), transparent);
    transform: skewX(-20deg);
    animation: sh-shine 3.2s infinite;
  }
  @keyframes sh-shine {
    0% { left: -100%; }
    45% { left: 200%; }
    100% { left: 200%; }
  }
  .sh-btn-animated:hover {
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 16px 36px -6px color-mix(in srgb, var(--shop-primary, #5A31F4) 75%, rgba(0,0,0,0.35));
    filter: brightness(1.06);
  }
  .sh-btn-animated .sh-btn-arrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: rgba(255,255,255,0.22);
    transition: transform 250ms ease;
  }
  .sh-btn-animated:hover .sh-btn-arrow {
    transform: translateX(4px);
  }
</style>

<div class="sh-hero" id="sh-hero" role="region" aria-label="Diaporama principal">

  <!-- Slide counter -->
  <?php if ($c_compteur): ?>
  <div class="sh-slide-counter" aria-live="polite">
    <span class="current" id="sh-cur">1</span>
    <span>/</span>
    <span><?php echo $slider_count; ?></span>
  </div>
  <?php endif; ?>

  <!-- Slides -->
  <div class="sh-hero-track" id="sh-track">
    <?php foreach ($slider_items as $i => $sl): ?>
      <div class="sh-hero-slide <?php echo ($i === 0 ? 'is-active' : ''); ?>" data-index="<?php echo $i; ?>">
        <a href="<?php echo lienSlider($sl['id']); ?>" tabindex="-1">
          <picture>
            <?php 
              $photo_mobile = photoMobileSliderSite($sl['id']);
              $photo_tablet = photoTabletSliderSite($sl['id']);
              $photo_desktop = photoSliderSite($sl['id']);
            ?>
            <?php if (!empty($photo_mobile)): ?>
              <source srcset="<?php echo $photo_mobile; ?>" media="(max-width: 640px)">
            <?php endif; ?>
            <?php if (!empty($photo_tablet)): ?>
              <source srcset="<?php echo $photo_tablet; ?>" media="(max-width: 1024px)">
            <?php endif; ?>
            <img
              src="<?php echo $photo_desktop; ?>"
              alt="<?php echo htmlspecialchars($sl['titre'] ?? 'Slide '.($i+1)); ?>"
              <?php echo ($i === 0 ? 'loading="eager"' : 'loading="lazy"'); ?>
            >
          </picture>
        </a>
        <div class="sh-hero-overlay"></div>
        <!-- Slide link overlay for entire slide to be clickable -->
        <a href="<?php echo lienSlider($sl['id']); ?>" class="sh-hero-slide-link" aria-label="Voir la promotion <?php echo $i+1; ?>"
           style="position:absolute; inset:0; z-index:2;"></a>
           
        <?php if (!empty(trim($sl['textBouton'] ?? ''))): ?>
        <div class="sh-slide-content-btn">
            <!-- Ensure z-index is higher than the slide overlay link to allow clicking this specifically -->
            <a href="<?php echo lienSlider($sl['id']); ?>" class="sh-btn-animated" style="position:relative; z-index:15;">
                <span class="text"><?php echo htmlspecialchars($sl['textBouton']); ?></span>
                <span class="sh-btn-arrow" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                </span>
            </a>
        </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Prev / Next -->
  <?php if ($slider_count > 1 && $c_fleches): ?>
    <button class="sh-hero-btn sh-hero-btn-prev" id="sh-prev" aria-label="Slide précédent">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    </button>
    <button class="sh-hero-btn sh-hero-btn-next" id="sh-next" aria-label="Slide suivant">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
  <?php endif; ?>

  <!-- Dots -->
  <?php if ($slider_count > 1 && $c_points): ?>
    <div class="sh-hero-dots" role="tablist" aria-label="Navigation des slides">
      <?php for ($d = 0; $d < $slider_count; $d++): ?>
        <button
          class="sh-hero-dot <?php echo ($d === 0 ? 'is-active' : ''); ?>"
          data-dot="<?php echo $d; ?>"
          role="tab"
          aria-selected="<?php echo ($d === 0 ? 'true' : 'false'); ?>"
          aria-label="Slide <?php echo $d + 1; ?>"
        ></button>
      <?php endfor; ?>
    </div>
  <?php endif; ?>

  <!-- Progress bar -->
  <?php if ($c_progress): ?>
  <div class="sh-hero-progress" id="sh-progress"></div>
  <?php endif; ?>

</div>

<!-- ── Hero Carousel JavaScript ── -->
<script>
(function() {
  var TOTAL    = <?php echo $slider_count; ?>;
  var DELAY    = <?php echo intval($c_interval); ?>;
  var AUTOPLAY = <?php echo $c_autoplay ? 'true' : 'false'; ?>;
  var current  = 0;
  var timer    = null;
  var isRunning= true;

  var track    = document.getElementById('sh-track');
  var prevBtn  = document.getElementById('sh-prev');
  var nextBtn  = document.getElementById('sh-next');
  var counter  = document.getElementById('sh-cur');
  var progress = document.getElementById('sh-progress');
  var dots     = document.querySelectorAll('.sh-hero-dot');
  var slides   = document.querySelectorAll('.sh-hero-slide');

  function goTo(idx) {
    // Clamp
    idx = ((idx % TOTAL) + TOTAL) % TOTAL;

    // Update slide classes
    slides[current].classList.remove('is-active');
    slides[idx].classList.add('is-active');

    // Move track
    track.style.transform = 'translateX(-' + (idx * 100) + '%)';

    // Update dots
    dots.forEach(function(d, i) {
      d.classList.toggle('is-active', i === idx);
      d.setAttribute('aria-selected', i === idx ? 'true' : 'false');
    });

    // Update counter
    if (counter) counter.textContent = idx + 1;

    // Reset progress bar
    if (progress) {
      progress.style.animation = 'none';
      progress.offsetHeight; // reflow
      progress.style.animation = 'sh-progress ' + DELAY + 'ms linear';
    }

    current = idx;
  }

  function next() { goTo(current + 1); }
  function prev() { goTo(current - 1); }

  function startAuto() {
    if (TOTAL <= 1 || !AUTOPLAY) return;
    clearInterval(timer);
    timer = setInterval(next, DELAY);
    isRunning = true;
  }

  function pauseAuto() {
    clearInterval(timer);
    isRunning = false;
  }

  // Bind buttons
  if (prevBtn) prevBtn.addEventListener('click', function() { prev(); startAuto(); });
  if (nextBtn) nextBtn.addEventListener('click', function() { next(); startAuto(); });

  // Bind dots
  dots.forEach(function(dot) {
    dot.addEventListener('click', function() {
      goTo(parseInt(this.getAttribute('data-dot')));
      startAuto();
    });
  });

  // Pause on hover
  var hero = document.getElementById('sh-hero');
  if (hero) {
    hero.addEventListener('mouseenter', pauseAuto);
    hero.addEventListener('mouseleave', startAuto);
  }

  // Touch/swipe support
  var touchStartX = 0;
  if (hero) {
    hero.addEventListener('touchstart', function(e) {
      touchStartX = e.touches[0].clientX;
    }, { passive: true });
    hero.addEventListener('touchend', function(e) {
      var diff = touchStartX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 50) {
        if (diff > 0) next(); else prev();
        startAuto();
      }
    }, { passive: true });
  }

  // Keyboard navigation
  document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowLeft')  { prev(); startAuto(); }
    if (e.key === 'ArrowRight') { next(); startAuto(); }
  });

  // Init auto
  if (TOTAL > 1) {
    startAuto();
    // Start progress animation on first slide
    if (progress) {
      progress.style.animation = 'sh-progress ' + DELAY + 'ms linear';
    }
  }

  // Pause when tab is hidden
  document.addEventListener('visibilitychange', function() {
    if (document.hidden) pauseAuto(); else if (TOTAL > 1) startAuto();
  });
})();
</script>

<?php else: ?>
<!-- No sliders configured -->
<div style="height: 4rem;"></div>
<?php endif; ?>
