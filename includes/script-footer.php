<?php echo $tagmanager_body; ?>

<?php if (!function_exists('module_actif') || module_actif('comparateur')) { include(__DIR__ . '/compare-bar.php'); } ?>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>
	<!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js" integrity="sha384-w1Q4orYjBQndcko6MimVbzY0tgp4pWB4lZ7lr30WKz0vr/aWKhXdBNmNb5D92v7s" crossorigin="anonymous"></script>
	

    <!-- All js plugins included in this file. -->
    <script src="dist/js/plugins.js"></script>
    <!-- Main js file that contents all jQuery plugins activation. -->
    <script src="dist/js/main.js"></script>
    <!-- Modern Sidebar JavaScript -->
    <script src="assets/js/sidebar.js"></script>
    <script src="assets/js/device-icons.js"></script>
 
    

	<script type="text/javascript">
		$(document).ready(function(){
			$('.prod-similaire').slick({
				slidesToShow: 4,
				slidesToScroll: 1,
				autoplay: true,
				autoplaySpeed: 3000,
				arrows: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa fa-chevron-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fa fa-chevron-right"></i></button>',
				dots: false,
				pauseOnHover: false,
				responsive: [{
					breakpoint: 992,
					settings: {
						slidesToShow: 2
					}
				}, {
					breakpoint: 520,
					settings: {
						slidesToShow: 2
					}
				}, {
					breakpoint: 370,
					settings: {
						slidesToShow: 2
					}
				}]
			});
			$('.customer-megaMenu').slick({
				slidesToShow: 3,
				slidesToScroll: 1,
				autoplay: false,
				arrows: true,
				dots: false,
				pauseOnHover: false,
				responsive: [{
					breakpoint: 992,
					settings: {
						slidesToShow: 1
					}
				}, {
					breakpoint: 768,
					settings: {
						slidesToShow: 1
					}
				}, {
					breakpoint: 520,
					settings: {
						slidesToShow: 1
					}
				}, {
					breakpoint: 370,
					settings: {
						slidesToShow: 1
					}
				}]
			});
			
		});

	</script>
	
	<script type="text/javascript">
			$(document).ready(function(){

            	$(window).scroll(function () {

            			if ($(this).scrollTop() > 400) {

            				$('#scrollUP').fadeIn();

            			} else {

            				$('#scrollUP').fadeOut();

            			}

            		});

            		// scroll body to 0px on click

            		$('#scrollUP').click(function () {

            			$('body,html').animate({

            				scrollTop: 0

            			}, 400);

            			return false;

            		});

            });

			

	</script>

	<script src="dist/js/zoomsl.js"></script>
    <script type="text/javascript">
		$(document).ready(function () {
			$('.myImage').imagezoomsl({ 
			zoomrange: [3, 3],
			magnifiersize: [640, 480],
			magnifierpos: "right"		
			
			/*,magnifierborder:'none'*/ 
			
			});
		});
	</script>

<script>
// -- Flash Sales Countdown Script --
(function() {
    function formatTime(totalSeconds) {
        if (totalSeconds <= 0) return "Expiré";
        
        const days = Math.floor(totalSeconds / (3600 * 24));
        const hours = Math.floor((totalSeconds % (3600 * 24)) / 3600);
        const mins = Math.floor((totalSeconds % 3600) / 60);
        const secs = Math.floor(totalSeconds % 60);
        
        let out = "";
        if (days > 0) out += days + "j ";
        out += String(hours).padStart(2, '0') + "h ";
        out += String(mins).padStart(2, '0') + "m ";
        out += String(secs).padStart(2, '0') + "s";
        return out;
    }

    function updateCountdowns() {
        // Query inside the function so AJAX-injected elements are correctly selected
        const flashElements = document.querySelectorAll('.flash-countdown');
        if (flashElements.length === 0) return;

        const now = Math.floor(Date.now() / 1000); // current timestamp in seconds
        
        flashElements.forEach(el => {
            const endAttr = el.getAttribute('data-end');
            if(!endAttr) return; // safety check
            
            const endTimestamp = parseInt(endAttr);
            const remaining = endTimestamp - now;
            
            if (remaining <= 0) {
                el.innerHTML = "Terminé";
            } else {
                el.innerHTML = formatTime(remaining);
            }
        });
    }

    // Expose globally so AJAX callbacks can trigger a re-scan
    window.updateFlashCountdowns = updateCountdowns;

    document.addEventListener('DOMContentLoaded', function() {
        updateCountdowns();
        setInterval(updateCountdowns, 1000);
    });
})();
</script>
 	 
 	 
 	 
 	 
<script>
// Demande de produit (recherche sans résultat) : envoi AJAX vers ajax/submit_demande_produit.php
window.submitDemandeProduit = function (form) {
    var url = form.getAttribute('data-url') || 'ajax/submit_demande_produit.php';
    fetch(url, { method: 'POST', body: new FormData(form) })
        .then(function (r) { if (!r.ok) { throw new Error('Erreur ' + r.status); } return r.text(); })
        .then(function () {
            form.innerHTML = '<div style="text-align:center;padding:10px 0;">'
                + '<div style="font-size:2.2rem;color:#10b981;"><i class="fa fa-check-circle"></i></div>'
                + '<h5 style="margin:10px 0 6px;font-weight:700;">Merci !</h5>'
                + '<p style="margin:0;color:#64748b;">Votre demande a bien été transmise à notre équipe. On vous appellera dès qu’on le recevra&nbsp;!</p>'
                + '</div>';
        })
        .catch(function () {
            var err = form.querySelector('.demande-error');
            if (err) { err.style.display = 'block'; }
        });
    return false;
};
</script>

<?php if ((($pwa_enabled ?? '1') === '1' || ($pwa_enabled ?? 1) === 1)): ?>
<script>
// PWA : service worker + invitation à l'installation
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('<?php echo $chemin_absolu; ?>sw.js').catch(function () {});
    });
}
var deferredPwaInstall = null;
window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault();
    deferredPwaInstall = e;
    try { if (localStorage.getItem('pwaInstallDismissed') === '1') { return; } } catch (err) {}
    var bar = document.getElementById('pwaInstallBar');
    if (bar) { bar.style.display = 'flex'; }
});
window.installPwaApp = function () {
    if (!deferredPwaInstall) { return; }
    deferredPwaInstall.prompt();
    deferredPwaInstall.userChoice.then(function () {
        var bar = document.getElementById('pwaInstallBar');
        if (bar) { bar.style.display = 'none'; }
        deferredPwaInstall = null;
    });
};
window.dismissPwaInstall = function () {
    try { localStorage.setItem('pwaInstallDismissed', '1'); } catch (e) {}
    var bar = document.getElementById('pwaInstallBar');
    if (bar) { bar.style.display = 'none'; }
};
</script>
<div id="pwaInstallBar" style="display:none;position:fixed;left:16px;bottom:16px;z-index:9996;align-items:center;gap:10px;background:var(--shop-surface,#fff);color:var(--shop-text-primary,#1e293b);border:1px solid var(--shop-border,#e2e8f0);border-radius:14px;box-shadow:0 16px 40px rgba(15,23,42,.22);padding:10px 12px 10px 16px;max-width:min(340px,90vw);">
  <span style="font-size:1.15rem;">📱</span>
  <span style="flex:1;font-size:.88rem;font-weight:600;">Installer l’application</span>
  <button type="button" onclick="installPwaApp()" style="background:var(--shop-primary,#5A31F4);color:#fff;border:none;border-radius:999px;padding:.45rem .9rem;font-weight:700;font-size:.82rem;cursor:pointer;">Installer</button>
  <button type="button" onclick="dismissPwaInstall()" aria-label="Fermer" style="background:none;border:none;color:#94a3b8;font-size:1.1rem;cursor:pointer;padding:2px 4px;">&times;</button>
</div>
<?php endif; ?>

<?php if ((($ga_consent_mode ?? '0') === '1' || ($ga_consent_mode ?? 0) === 1) && (!empty($ga4_id) || !empty($gtm_id) || !empty($facebook_pixel) || !empty($analytics))): ?>
<div id="consentBanner" style="display:none;position:fixed;left:50%;transform:translateX(-50%);bottom:16px;z-index:9997;width:min(680px,94vw);background:var(--shop-surface,#fff);color:var(--shop-text-primary,#1e293b);border:1px solid var(--shop-border,#e2e8f0);border-radius:14px;box-shadow:0 18px 50px rgba(15,23,42,.25);padding:16px 18px;">
  <p style="margin:0 0 6px;font-weight:700;">Votre vie privée</p>
  <p style="margin:0 0 12px;font-size:.88rem;color:var(--shop-text-secondary,#64748b);">Nous utilisons des cookies de mesure d’audience pour améliorer votre expérience. Vous pouvez accepter ou refuser leur dépôt. <a href="<?php echo $chemin_absolu; ?>contact/" style="color:var(--shop-primary);">Nous contacter</a></p>
  <div style="display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;">
    <button type="button" onclick="trackingConsentChoice('refused')" style="background:transparent;border:1.5px solid var(--shop-border,#e2e8f0);color:var(--shop-text-secondary,#64748b);border-radius:999px;padding:.5rem 1rem;font-weight:700;font-size:.85rem;cursor:pointer;">Refuser</button>
    <button type="button" onclick="trackingConsentChoice('granted')" style="background:var(--shop-primary,#5A31F4);border:none;color:#fff;border-radius:999px;padding:.5rem 1.1rem;font-weight:700;font-size:.85rem;cursor:pointer;">Tout accepter</button>
  </div>
</div>
<script>
(function () {
    try {
        if (!localStorage.getItem('trackingConsent')) {
            var b = document.getElementById('consentBanner');
            if (b) { b.style.display = 'block'; }
        }
    } catch (e) {}
})();
window.trackingConsentChoice = function (choice) {
    try { localStorage.setItem('trackingConsent', choice); } catch (e) {}
    var b = document.getElementById('consentBanner');
    if (b) { b.style.display = 'none'; }
    if (typeof gtag === 'function') {
        gtag('consent', 'update', {
            'analytics_storage': choice === 'granted' ? 'granted' : 'denied',
            'ad_storage': choice === 'granted' ? 'granted' : 'denied',
            'ad_user_data': 'denied',
            'ad_personalization': 'denied'
        });
    }
    if (choice === 'granted' && typeof window.__loadMetaPixel === 'function') {
        window.__loadMetaPixel();
    }
};
</script>
<?php endif; ?>

