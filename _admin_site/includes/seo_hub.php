<?php
// ─── Hub super admin : SEO avance, Suivi (GA4/GTM/GSC/Pixel), Schema.org, PWA ─
// Reserve au super admin (route gatee par systeme.seo dans index.php).
// Les valeurs sont stockees dans site_configuration (migration 000013) et
// reutilisent les colonnes historiques google_search_console /
// facebook_pixel / theme_color deja editees dans Parametres generaux.

$hubMsg = '';
$hubMsgType = 'success';
$hubErreurs = [];

$hub = [
    'ga4_id' => trim((string) ($ga4_id ?? '')),
    'gtm_id' => trim((string) ($gtm_id ?? '')),
    'google_search_console' => trim((string) ($google_search_console ?? '')),
    'bing_verification' => trim((string) ($bing_verification ?? '')),
    'facebook_pixel' => trim((string) ($facebook_pixel ?? '')),
    'ga_consent_mode' => (string) ($ga_consent_mode ?? '0'),
    'og_default_image' => trim((string) ($og_default_image ?? '')),
    'twitter_enabled' => (string) ($twitter_enabled ?? '1'),
    'twitter_handle' => trim((string) ($twitter_handle ?? '')),
    'twitter_card' => trim((string) ($twitter_card ?? 'summary_large_image')),
    'schema_org_enabled' => (string) ($schema_org_enabled ?? '1'),
    'schema_website' => (string) ($schema_website ?? '1'),
    'schema_organization' => (string) ($schema_organization ?? '1'),
    'schema_store' => (string) ($schema_store ?? '1'),
    'schema_product' => (string) ($schema_product ?? '1'),
    'schema_breadcrumb' => (string) ($schema_breadcrumb ?? '1'),
    'schema_faq' => (string) ($schema_faq ?? '1'),
    'pwa_enabled' => (string) ($pwa_enabled ?? '1'),
    'pwa_name' => trim((string) ($pwa_name ?? '')),
    'pwa_short_name' => trim((string) ($pwa_short_name ?? '')),
    'pwa_description' => trim((string) ($pwa_description ?? '')),
    'pwa_background_color' => trim((string) ($pwa_background_color ?? '#ffffff')),
    'pwa_display' => trim((string) ($pwa_display ?? 'standalone')),
    'pwa_orientation' => trim((string) ($pwa_orientation ?? 'portrait-primary')),
    'theme_color' => trim((string) ($theme_color ?? '#ffffff')),
    'pwa_icon_192' => trim((string) ($pwa_icon_192 ?? '')),
    'pwa_icon_512' => trim((string) ($pwa_icon_512 ?? '')),
    'pwa_icon_maskable' => trim((string) ($pwa_icon_maskable ?? '')),
];

if (isset($_POST['action']) && $_POST['action'] === 'mod_seo_hub') {
    $esc = static function ($v) {
        return mysqli_real_escape_string($GLOBALS['connexion'], (string) $v);
    };
    $hub['ga4_id'] = trim((string) ($_POST['ga4_id'] ?? ''));
    $hub['gtm_id'] = trim((string) ($_POST['gtm_id'] ?? ''));
    $hub['google_search_console'] = trim((string) ($_POST['google_search_console'] ?? ''));
    $hub['bing_verification'] = trim((string) ($_POST['bing_verification'] ?? ''));
    $hub['facebook_pixel'] = trim((string) ($_POST['facebook_pixel'] ?? ''));
    $hub['ga_consent_mode'] = !empty($_POST['ga_consent_mode']) ? '1' : '0';
    $hub['og_default_image'] = trim((string) ($_POST['og_default_image'] ?? ''));
    $hub['twitter_enabled'] = !empty($_POST['twitter_enabled']) ? '1' : '0';
    $hub['twitter_handle'] = ltrim(trim((string) ($_POST['twitter_handle'] ?? '')), '@');
    $hub['twitter_card'] = in_array($_POST['twitter_card'] ?? '', ['summary', 'summary_large_image'], true) ? $_POST['twitter_card'] : 'summary_large_image';
    foreach (['schema_org_enabled', 'schema_website', 'schema_organization', 'schema_store', 'schema_product', 'schema_breadcrumb', 'schema_faq', 'pwa_enabled'] as $champToggle) {
        $hub[$champToggle] = !empty($_POST[$champToggle]) ? '1' : '0';
    }
    $hub['pwa_name'] = trim((string) ($_POST['pwa_name'] ?? ''));
    $hub['pwa_short_name'] = trim((string) ($_POST['pwa_short_name'] ?? ''));
    $hub['pwa_description'] = trim((string) ($_POST['pwa_description'] ?? ''));
    $hub['pwa_background_color'] = trim((string) ($_POST['pwa_background_color'] ?? '#ffffff'));
    $hub['pwa_display'] = in_array($_POST['pwa_display'] ?? '', ['fullscreen', 'standalone', 'minimal-ui', 'browser'], true) ? $_POST['pwa_display'] : 'standalone';
    $hub['pwa_orientation'] = in_array($_POST['pwa_orientation'] ?? '', ['any', 'portrait-primary', 'landscape-primary', 'portrait', 'landscape'], true) ? $_POST['pwa_orientation'] : 'portrait-primary';
    $hub['theme_color'] = trim((string) ($_POST['theme_color'] ?? '#ffffff'));

    // Validations
    if ($hub['ga4_id'] !== '' && !preg_match('/^G-[A-Z0-9]+$/i', $hub['ga4_id'])) {
        $hubErreurs[] = 'Identifiant GA4 invalide (format attendu : G-XXXXXXXXXX).';
    }
    if ($hub['gtm_id'] !== '' && !preg_match('/^GTM-[A-Z0-9]+$/i', $hub['gtm_id'])) {
        $hubErreurs[] = 'Identifiant GTM invalide (format attendu : GTM-XXXXXXX).';
    }
    if ($hub['google_search_console'] !== '' && !preg_match('/^[A-Za-z0-9_\-]+$/', $hub['google_search_console'])) {
        $hubErreurs[] = 'Code de vérification Google Search Console invalide (uniquement le contenu de la balise).';
    }
    if ($hub['bing_verification'] !== '' && !preg_match('/^[A-Za-z0-9_\-]+$/', $hub['bing_verification'])) {
        $hubErreurs[] = 'Code de vérification Bing invalide.';
    }
    if ($hub['facebook_pixel'] !== '' && !preg_match('/^\d+$/', $hub['facebook_pixel'])) {
        $hubErreurs[] = 'ID du pixel Meta/Facebook invalide (chiffres uniquement).';
    }
    if ($hub['twitter_handle'] !== '' && !preg_match('/^[A-Za-z0-9_]{1,30}$/', $hub['twitter_handle'])) {
        $hubErreurs[] = 'Handle Twitter/X invalide (lettres, chiffres et _ uniquement).';
    }
    if (!preg_match('/^#[0-9a-fA-F]{6}$/', $hub['pwa_background_color']) || !preg_match('/^#[0-9a-fA-F]{6}$/', $hub['theme_color'])) {
        $hubErreurs[] = 'Les couleurs PWA doivent être au format hexadécimal (#RRGGBB).';
    }
    if ($hub['og_default_image'] !== '' && preg_match('/[\s"\']/', $hub['og_default_image'])) {
        $hubErreurs[] = 'Image de partage par défaut invalide (URL ou nom de fichier sans espaces ni guillemets).';
    }

    // Uploads (image OG + icones PWA) — conversions sur le serveur uniquement
    if (empty($hubErreurs)) {
        if (isset($_FILES['og_image']) && ($_FILES['og_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK && !empty($_FILES['og_image']['tmp_name'])) {
            $ogBase = '../media/site/og-default-' . time();
            $ogSaved = convertAndSaveWebP($_FILES['og_image']['tmp_name'], $ogBase);
            if ($ogSaved) {
                $hub['og_default_image'] = $ogSaved;
            }
        }
        $pwaUploads = [
            'pwa_icon_192' => ['pwa_icon_192file', '../media/site/pwa-icon-192', 192],
            'pwa_icon_512' => ['pwa_icon_512file', '../media/site/pwa-icon-512', 512],
            'pwa_icon_maskable' => ['pwa_icon_maskablefile', '../media/site/pwa-icon-maskable-512', 512],
        ];
        foreach ($pwaUploads as $champIcone => [$inputName, $destBase, $tailleIcone]) {
            if (isset($_FILES[$inputName]) && ($_FILES[$inputName]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK && !empty($_FILES[$inputName]['tmp_name'])) {
                $savedIcone = convertAndSaveSquareWebP($_FILES[$inputName]['tmp_name'], $destBase, $tailleIcone);
                if ($savedIcone) {
                    $hub[$champIcone] = $savedIcone;
                }
            }
        }
    }

    if (!empty($hubErreurs)) {
        $hubMsgType = 'error';
        $hubMsg = implode('<br>', array_map(static function ($e) { return htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); }, $hubErreurs));
    } else {
        $requete = "UPDATE `site_configuration` SET
            `ga4_id` = '" . $esc($hub['ga4_id']) . "',
            `gtm_id` = '" . $esc(strtoupper($hub['gtm_id'])) . "',
            `google_search_console` = '" . $esc($hub['google_search_console']) . "',
            `bing_verification` = '" . $esc($hub['bing_verification']) . "',
            `facebook_pixel` = '" . $esc($hub['facebook_pixel']) . "',
            `ga_consent_mode` = '" . intval($hub['ga_consent_mode']) . "',
            `og_default_image` = '" . $esc($hub['og_default_image']) . "',
            `twitter_enabled` = '" . intval($hub['twitter_enabled']) . "',
            `twitter_handle` = '" . $esc($hub['twitter_handle']) . "',
            `twitter_card` = '" . $esc($hub['twitter_card']) . "',
            `schema_org_enabled` = '" . intval($hub['schema_org_enabled']) . "',
            `schema_website` = '" . intval($hub['schema_website']) . "',
            `schema_organization` = '" . intval($hub['schema_organization']) . "',
            `schema_store` = '" . intval($hub['schema_store']) . "',
            `schema_product` = '" . intval($hub['schema_product']) . "',
            `schema_breadcrumb` = '" . intval($hub['schema_breadcrumb']) . "',
            `schema_faq` = '" . intval($hub['schema_faq']) . "',
            `pwa_enabled` = '" . intval($hub['pwa_enabled']) . "',
            `pwa_name` = '" . $esc($hub['pwa_name']) . "',
            `pwa_short_name` = '" . $esc($hub['pwa_short_name']) . "',
            `pwa_description` = '" . $esc($hub['pwa_description']) . "',
            `pwa_background_color` = '" . $esc(strtolower($hub['pwa_background_color'])) . "',
            `pwa_display` = '" . $esc($hub['pwa_display']) . "',
            `pwa_orientation` = '" . $esc($hub['pwa_orientation']) . "',
            `theme_color` = '" . $esc(strtolower($hub['theme_color'])) . "',
            `pwa_icon_192` = '" . $esc($hub['pwa_icon_192']) . "',
            `pwa_icon_512` = '" . $esc($hub['pwa_icon_512']) . "',
            `pwa_icon_maskable` = '" . $esc($hub['pwa_icon_maskable']) . "'";
        executeRequete($requete);
        $hubMsg = 'Réglages SEO, suivi, Schema.org et PWA mis à jour avec succès.';
    }
}

function hubToggle($name, $label, $aide, $valeur)
{
    $checked = ((string) $valeur === '1') ? ' checked' : '';
    return '<label class="d-block" style="font-weight:500; cursor:pointer; margin-bottom:.35rem;">'
        . '<input type="checkbox" name="' . $name . '" value="1"' . $checked . '> ' . $label
        . ($aide !== '' ? '<small class="form-text text-muted" style="margin-left:1.4rem;">' . $aide . '</small>' : '')
        . '</label>';
}
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);"><path d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                    SEO, Suivi &amp; PWA <span style="font-size:.75rem;font-weight:600;color:var(--color-text-muted);">(super admin uniquement)</span>
                </div>
                <a href="index.php?r=optimisationSeo" class="admin-btn admin-btn-ghost btn-sm"><i class="fa fa-search"></i> Modèles de titres SEO</a>
            </div>
            <div class="admin-card-body">
                <p class="text-muted" style="font-size:0.9em;">
                    Identifiants de mesure, vérification des moteurs, données structurées Schema.org et application installable (PWA).
                    Les modèles de titres/descriptions par type de page se règlent dans <a href="index.php?r=optimisationSeo">Optimisation SEO</a>.
                </p>
                <?php if ($hubMsg !== ''): ?>
                <div style="border-radius:10px;padding:12px 16px;margin-bottom:18px;font-size:.9rem;font-weight:600;<?php echo ($hubMsgType === 'error') ? 'background:#fee2e2;color:#991b1b;border:1px solid #fecaca;' : 'background:#d1fae5;color:#065f46;border:1px solid #a7f3d0;'; ?>"><?php echo $hubMsg; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="mod_seo_hub">

                    <div class="admin-card-title mt-4 mb-3 text-lg border-b pb-2">📊 Suivi &amp; mesure</div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Google Analytics 4 — ID de mesure</label>
                                <input type="text" name="ga4_id" value="<?php echo htmlspecialchars($hub['ga4_id'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="G-XXXXXXXXXX">
                                <small class="form-text text-muted">Prioritaire sur l’ancien champ « analytics » des Paramètres (conservé en repli).</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Google Tag Manager — ID de conteneur</label>
                                <input type="text" name="gtm_id" value="<?php echo htmlspecialchars($hub['gtm_id'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="GTM-XXXXXXX">
                                <small class="form-text text-muted">Le script et le noscript sont insérés automatiquement (n’utilisez pas aussi le collage manuel dans Paramètres).</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Meta / Facebook Pixel — ID</label>
                                <input type="text" name="facebook_pixel" value="<?php echo htmlspecialchars($hub['facebook_pixel'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="123456789098765">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="admin-form-group">
                                <label>Code de vérification Google Search Console</label>
                                <input type="text" name="google_search_console" value="<?php echo htmlspecialchars($hub['google_search_console'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="Contenu de la balise meta uniquement">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="admin-form-group">
                                <label>Code de vérification Bing Webmaster Tools</label>
                                <input type="text" name="bing_verification" value="<?php echo htmlspecialchars($hub['bing_verification'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="Contenu msvalidate uniquement">
                            </div>
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <?php echo hubToggle('ga_consent_mode', 'Mode consentement pour le suivi (recommandé)', 'Les balises démarrent en « refusé » et un bandeau de consentement est affiché aux visiteurs ; rien n’est mesuré avant leur acceptation.', $hub['ga_consent_mode']); ?>
                    </div>

                    <div class="admin-card-title mt-6 mb-3 text-lg border-b pb-2">🔗 Partage social (Open Graph / Twitter)</div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="admin-form-group">
                                <label>Image de partage par défaut</label>
                                <input type="text" name="og_default_image" value="<?php echo htmlspecialchars($hub['og_default_image'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="media/site/… ou https://…">
                                <small class="form-text text-muted">Utilisée quand la page n’a pas sa propre image (produits, articles…). Vous pouvez aussi téléverser un fichier ci-dessous (il remplacera la valeur ci-dessus).</small>
                                <input type="file" name="og_image" accept="image/jpeg,image/png,image/webp" class="admin-input" style="margin-top:8px;">
                                <?php if ($hub['og_default_image'] !== ''): ?>
                                    <div style="margin-top:8px;"><img src="../<?php echo (preg_match('#^https?://#i', $hub['og_default_image']) ? htmlspecialchars($hub['og_default_image'], ENT_QUOTES, 'UTF-8') : 'media/site/' . htmlspecialchars($hub['og_default_image'], ENT_QUOTES, 'UTF-8')); ?>" alt="Image OG actuelle" style="max-width:220px;border-radius:8px;border:1px solid var(--color-border);"></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="admin-form-group">
                                <?php echo hubToggle('twitter_enabled', 'Activer les cartes Twitter/X', '', $hub['twitter_enabled']); ?>
                                <label style="margin-top:8px;">Compte X / Twitter (avec @)</label>
                                <input type="text" name="twitter_handle" value="<?php echo htmlspecialchars($hub['twitter_handle'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="monboutique">
                                <label style="margin-top:10px;">Type de carte</label>
                                <select name="twitter_card" class="admin-input">
                                    <option value="summary_large_image" <?php if ($hub['twitter_card'] === 'summary_large_image') echo 'selected'; ?>>Grande image (summary_large_image)</option>
                                    <option value="summary" <?php if ($hub['twitter_card'] === 'summary') echo 'selected'; ?>>Résumé (summary)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="admin-card-title mt-6 mb-3 text-lg border-b pb-2">🧩 Données structurées Schema.org</div>
                    <div class="admin-form-group">
                        <?php echo hubToggle('schema_org_enabled', 'Activer les données structurées (interrupteur général)', 'Si décoché, aucun bloc JSON-LD n’est émis, quels que soient les réglages ci-dessous.', $hub['schema_org_enabled']); ?>
                        <?php echo hubToggle('schema_website', 'WebSite (+ action de recherche)', '', $hub['schema_website']); ?>
                        <?php echo hubToggle('schema_organization', 'Organization', '', $hub['schema_organization']); ?>
                        <?php echo hubToggle('schema_store', 'Store / commerce local (magasin)', '', $hub['schema_store']); ?>
                        <?php echo hubToggle('schema_product', 'Product (pages produit)', '', $hub['schema_product']); ?>
                        <?php echo hubToggle('schema_breadcrumb', 'BreadcrumbList (fil d’Ariane)', '', $hub['schema_breadcrumb']); ?>
                        <?php echo hubToggle('schema_faq', 'FAQPage (blocs FAQ de l’accueil)', '', $hub['schema_faq']); ?>
                    </div>

                    <div class="admin-card-title mt-6 mb-3 text-lg border-b pb-2">📱 Application installable (PWA)</div>
                    <div class="admin-form-group">
                        <?php echo hubToggle('pwa_enabled', 'Activer la PWA (manifeste + service worker + installation)', 'Le service worker met en cache les assets ; les pages admin ne sont jamais mises en cache.', $hub['pwa_enabled']); ?>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Nom de l’application</label>
                                <input type="text" name="pwa_name" value="<?php echo htmlspecialchars($hub['pwa_name'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="Vide = nom du site">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Nom court (écran d’accueil)</label>
                                <input type="text" name="pwa_short_name" value="<?php echo htmlspecialchars($hub['pwa_short_name'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="Vide = nom du site (tronqué)">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Couleur de thème (barre mobile)</label>
                                <div class="d-flex align-items-center">
                                    <input type="color" name="theme_color" value="<?php echo htmlspecialchars($hub['theme_color'], ENT_QUOTES, 'UTF-8'); ?>" class="form-control" style="width:52px;height:40px;padding:2px;cursor:pointer;">
                                    <span class="ml-2 font-mono text-sm"><?php echo htmlspecialchars($hub['theme_color'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="admin-form-group">
                                <label>Description (dans la fiche d’installation)</label>
                                <input type="text" name="pwa_description" value="<?php echo htmlspecialchars($hub['pwa_description'], ENT_QUOTES, 'UTF-8'); ?>" class="admin-input" placeholder="Vide = « Votre boutique en ligne — … »">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>Fond de démarrage</label>
                                <input type="color" name="pwa_background_color" value="<?php echo htmlspecialchars($hub['pwa_background_color'], ENT_QUOTES, 'UTF-8'); ?>" class="form-control" style="width:52px;height:40px;padding:2px;cursor:pointer;">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>Affichage</label>
                                <select name="pwa_display" class="admin-input">
                                    <?php foreach (['standalone' => 'Standalone (recommandé)', 'minimal-ui' => 'Minimal UI', 'fullscreen' => 'Plein écran', 'browser' => 'Navigateur'] as $valDisp => $labDisp): ?>
                                        <option value="<?php echo $valDisp; ?>" <?php if ($hub['pwa_display'] === $valDisp) echo 'selected'; ?>><?php echo $labDisp; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>Orientation</label>
                                <select name="pwa_orientation" class="admin-input">
                                    <?php foreach (['portrait-primary' => 'Portrait', 'landscape-primary' => 'Paysage', 'any' => 'Libre'] as $valOri => $labOri): ?>
                                        <option value="<?php echo $valOri; ?>" <?php if ($hub['pwa_orientation'] === $valOri) echo 'selected'; ?>><?php echo $labOri; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Icône 192×192 (carrée, recadrée auto)</label>
                                <input type="file" name="pwa_icon_192file" accept="image/jpeg,image/png,image/webp" class="admin-input">
                                <?php if ($hub['pwa_icon_192'] !== ''): ?><div style="margin-top:8px;"><img src="../media/site/<?php echo htmlspecialchars($hub['pwa_icon_192'], ENT_QUOTES, 'UTF-8'); ?>" alt="Icône 192 actuelle" style="width:56px;height:56px;border-radius:12px;border:1px solid var(--color-border);"></div><?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Icône 512×512 (carrée, recadrée auto)</label>
                                <input type="file" name="pwa_icon_512file" accept="image/jpeg,image/png,image/webp" class="admin-input">
                                <?php if ($hub['pwa_icon_512'] !== ''): ?><div style="margin-top:8px;"><img src="../media/site/<?php echo htmlspecialchars($hub['pwa_icon_512'], ENT_QUOTES, 'UTF-8'); ?>" alt="Icône 512 actuelle" style="width:56px;height:56px;border-radius:12px;border:1px solid var(--color-border);"></div><?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Icône maskable 512×512 (optionnel)</label>
                                <input type="file" name="pwa_icon_maskablefile" accept="image/jpeg,image/png,image/webp" class="admin-input">
                                <small class="form-text text-muted">Image avec marges de sécurité (contenu dans les 80 % centraux).</small>
                                <?php if ($hub['pwa_icon_maskable'] !== ''): ?><div style="margin-top:8px;"><img src="../media/site/<?php echo htmlspecialchars($hub['pwa_icon_maskable'], ENT_QUOTES, 'UTF-8'); ?>" alt="Icône maskable actuelle" style="width:56px;height:56px;border-radius:12px;border:1px solid var(--color-border);"></div><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted" style="font-size:.85em;">Rappel : les balises brutes collées dans Paramètres généraux (champs « head/body ») restent fonctionnelles pour un usage avancé — ne les cumulez pas avec les IDs ci-dessus pour éviter les doubles mesures.</p>

                    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:22px;">
                        <a href="index.php?r=optimisationSeo" class="admin-btn admin-btn-ghost">Annuler</a>
                        <button type="submit" class="admin-btn admin-btn-primary"><i class="fa fa-save" style="margin-right:6px;"></i>Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
