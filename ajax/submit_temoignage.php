<?php
if (!session_id()) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Méthode invalide.']);
    exit;
}

require_once __DIR__ . '/../include.php';

function tm_json($ok, $payload = [])
{
    echo json_encode(array_merge(['ok' => $ok], $payload), JSON_UNESCAPED_UNICODE);
    exit;
}

$nom     = trim((string) ($_POST['nom'] ?? ''));
$ville   = trim((string) ($_POST['ville'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$note    = max(1, min(5, intval($_POST['note'] ?? 5)));
$consent = !empty($_POST['consentement']) ? '1' : '0';
$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    tm_json(true, ['message' => 'Merci ! Votre avis a bien été envoyé et sera publié après validation.']);
}

if ($nom === '' || $message === '') {
    tm_json(false, ['error' => 'Veuillez renseigner votre nom et votre avis.']);
}
if ($consent !== '1') {
    tm_json(false, ['error' => 'Veuillez accepter la publication de votre avis.']);
}

// Cloudflare Turnstile
$turnstile_response = $_POST['cf-turnstile-response'] ?? '';
$secret = '';
$site_key = '';
$cfg = @mysqli_query($connexion, "SELECT cloudflare_site_key, cloudflare_secret_key FROM site_configuration LIMIT 1");
if ($cfg && ($cfg_row = mysqli_fetch_assoc($cfg))) {
    $secret = (string) ($cfg_row['cloudflare_secret_key'] ?? '');
    $site_key = (string) ($cfg_row['cloudflare_site_key'] ?? '');
}
if ($secret !== '') {
    $verify_url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    $data = [
        'secret' => $secret,
        'response' => $turnstile_response,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
    ];
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $verify_url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_TIMEOUT, 10);
    $result = curl_exec($curl);
    curl_close($curl);
    $response_keys = json_decode((string) $result, true);
    if (empty($response_keys) || empty($response_keys['success'])) {
        tm_json(false, ['error' => 'La vérification anti-spam a échoué. Veuillez réessayer.']);
    }
}

$photo = '';
if (!empty($_FILES['photo']['name']) && isset($_FILES['photo']['tmp_name']) && is_uploaded_file($_FILES['photo']['tmp_name'])) {
    $uploadDir = __DIR__ . '/../media/site/';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }
    $tmp = $_FILES['photo']['tmp_name'];
    $orig = basename((string) $_FILES['photo']['name']);
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowed, true)) {
        tm_json(false, ['error' => 'Format de photo non autorisé (jpg, png, gif, webp).']);
    }
    $base = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo($orig, PATHINFO_FILENAME));
    $base = trim((string) $base, '-');
    if ($base === '') $base = 'avis';
    $name = 'avis-client-' . time() . '-' . mt_rand(100, 999) . '-' . substr($base, 0, 40) . '.' . $ext;
    $dest = $uploadDir . $name;
    if (function_exists('process_image_upload')) {
        $ok = process_image_upload($tmp, $dest, 1200, 1200);
    } else {
        $ok = @move_uploaded_file($tmp, $dest);
    }
    if ($ok) {
        $photo = $name;
    }
}

$nomEsc     = formReception($nom);
$villeEsc   = formReception($ville);
$messageEsc = formReception($message);
$photoEsc   = formReception($photo);
$datec      = function_exists('timestampTD') ? timestampTD(date('d/m/Y H:i:s')) : date('Y-m-d H:i:s');

$sql = "INSERT INTO `temoignages`
    (`type`,`nom`,`ville`,`note`,`message`,`photo`,`capture`,`produit_id`,`source_url`,`consentement`,`etat`,`ordre`,`datecreation`)
    VALUES
    ('avis','{$nomEsc}','{$villeEsc}','{$note}','{$messageEsc}','{$photoEsc}','',0,'','{$consent}','0','0','{$datec}')";
$ok = executeRequete($sql);
if (!$ok) {
    tm_json(false, ['error' => "Impossible d'enregistrer votre avis pour le moment."]);
}

tm_json(true, ['message' => 'Merci ! Votre avis a bien été envoyé et sera publié après validation.']);
