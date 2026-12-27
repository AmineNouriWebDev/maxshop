<?php
include("include.php");
module_exiger('diagnostic');

$nom_site_safe = isset($nom_site) && $nom_site ? $nom_site : 'MaxShop';
$titre = "Diagnostic & Conseil sur mesure";
$title_page = "Diagnostic & Conseil sur mesure | " . $nom_site_safe;
$description_page = "Décrivez vos besoins en quelques clics et recevez une recommandation personnalisée de nos conseillers.";
?>
<!DOCTYPE html>
<html lang="fr" class="">
<head>
	<?php include('includes/script-header.php');?>
</head>
<body class="hp-body">
	<?php include('includes/feedback.php');?>
	<?php include('includes/header-tw.php');?>

	<main style="padding: 2.5rem 1rem 4rem; max-width: 1120px; margin: 0 auto;">
		<div style="text-align:center; margin-bottom:2rem;">
			<div style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.35rem 0.9rem; border-radius:999px; background:color-mix(in srgb, var(--shop-primary, #5A31F4) 10%, transparent); color:var(--shop-primary, #5A31F4); font-size:0.78rem; font-weight:700; margin-bottom:0.75rem;">
				Conseil personnalisé gratuit
			</div>
			<h1 style="font-size:clamp(1.5rem, 3.5vw, 2.25rem); font-weight:900; margin:0 0 0.5rem; color:var(--shop-text-primary);">
				Trouvez la solution adaptée à vos besoins
			</h1>
			<p style="font-size:0.95rem; color:var(--shop-text-secondary); max-width:56ch; margin:0 auto;">
				Répondez à quelques questions rapides : notre équipe analyse votre besoin et vous propose les meilleurs équipements.
			</p>
		</div>

		<?php
		$diag_widget_id = 'diag-page';
		include(__DIR__ . '/includes/diagnostic-widget.php');
		?>
	</main>

	<?php include('includes/footer-tw.php');?>
	<?php include('includes/script-footer.php');?>
</body>
</html>
