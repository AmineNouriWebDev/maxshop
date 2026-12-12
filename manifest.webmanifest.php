<?php
/**
 * manifest.webmanifest — PWA Manifest dynamique
 * Généré depuis site_configuration (hub super admin « SEO, Suivi & PWA »).
 * URL: /manifest.webmanifest
 */

include('connec.php');

header('Content-Type: application/manifest+json; charset=utf-8');
header('Cache-Control: public, max-age=3600');

// Récupérer la config du site
$res = mysqli_query($connexion, "SELECT * FROM site_configuration LIMIT 1");
$cfg = $res ? mysqli_fetch_assoc($res) : [];

$site_name   = !empty($cfg['nom_site']) ? $cfg['nom_site'] : 'Boutique';
$theme_color = !empty($cfg['theme_color']) ? $cfg['theme_color'] : '#1E3A8A';
$favicon     = !empty($cfg['favicon']) ? $cfg['favicon'] : '';
$logo        = !empty($cfg['logo']) ? $cfg['logo'] : '';

$pwa_name = !empty($cfg['pwa_name']) ? $cfg['pwa_name'] : $site_name;
$pwa_short = !empty($cfg['pwa_short_name']) ? $cfg['pwa_short_name'] : mb_substr($pwa_name, 0, 12);
$pwa_desc = !empty($cfg['pwa_description']) ? $cfg['pwa_description'] : ("Votre boutique en ligne — " . $site_name);
$pwa_bg = !empty($cfg['pwa_background_color']) ? $cfg['pwa_background_color'] : '#ffffff';
$pwa_display = in_array($cfg['pwa_display'] ?? '', ['fullscreen', 'standalone', 'minimal-ui', 'browser'], true) ? $cfg['pwa_display'] : 'standalone';
$pwa_orientation = in_array($cfg['pwa_orientation'] ?? '', ['any', 'portrait-primary', 'landscape-primary', 'portrait', 'landscape'], true) ? $cfg['pwa_orientation'] : 'portrait-primary';

// Détection de l'URL de base (logique historique conservée)
$is_local = (
    (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] === 'offipro.net') ||
    (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'offipro.net')
) ? false : (
    (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] == 'localhost') ||
    (isset($_SERVER['REMOTE_ADDR']) && (
        $_SERVER['REMOTE_ADDR'] == '127.0.0.1' ||
        $_SERVER['REMOTE_ADDR'] == '::1'
    ))
);

if ($is_local) {
    $base_url = "http://localhost/shop/";
} else {
    $base_url = !empty($cfg['chemin_absolu']) ? rtrim($cfg['chemin_absolu'], '/') . '/' : '/';
}

function manifest_icon_type($filename)
{
    $ext = strtolower(pathinfo((string) $filename, PATHINFO_EXTENSION));
    if ($ext === 'webp') return 'image/webp';
    if ($ext === 'jpg' || $ext === 'jpeg') return 'image/jpeg';
    if ($ext === 'svg') return 'image/svg+xml';
    return 'image/png';
}

$icons = [];
$specsIcons = [
    ['colonne' => 'pwa_icon_192', 'sizes' => '192x192', 'purpose' => 'any', 'legacy_file' => 'icon-192x192.webp'],
    ['colonne' => 'pwa_icon_512', 'sizes' => '512x512', 'purpose' => 'any', 'legacy_file' => 'icon-512x512.webp'],
];
foreach ($specsIcons as $specIcone) {
    $fichierIcone = !empty($cfg[$specIcone['colonne']]) ? $cfg[$specIcone['colonne']] : '';
    if ($fichierIcone === '' && file_exists(__DIR__ . '/media/site/' . $specIcone['legacy_file'])) {
        $fichierIcone = $specIcone['legacy_file'];
    }
    if ($fichierIcone === '') {
        $fichierIcone = $favicon ?: $logo;
    }
    if ($fichierIcone !== '') {
        $icons[] = [
            'src' => $base_url . 'media/site/' . $fichierIcone,
            'sizes' => $specIcone['sizes'],
            'type' => manifest_icon_type($fichierIcone),
            'purpose' => $specIcone['purpose'],
        ];
    }
}
if (!empty($cfg['pwa_icon_maskable'])) {
    $icons[] = [
        'src' => $base_url . 'media/site/' . $cfg['pwa_icon_maskable'],
        'sizes' => '512x512',
        'type' => manifest_icon_type($cfg['pwa_icon_maskable']),
        'purpose' => 'maskable',
    ];
}

$manifest = [
    "name"             => $pwa_name,
    "short_name"       => $pwa_short,
    "description"      => $pwa_desc,
    "id"               => $base_url,
    "start_url"        => $base_url,
    "scope"            => $base_url,
    "display"          => $pwa_display,
    "orientation"      => $pwa_orientation,
    "background_color" => $pwa_bg,
    "theme_color"      => $theme_color,
    "lang"             => "fr",
    "categories"       => ["shopping", "technology"],
    "icons"            => $icons,
    "screenshots"      => [],
    "related_applications" => [],
    "prefer_related_applications" => false
];

echo json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
