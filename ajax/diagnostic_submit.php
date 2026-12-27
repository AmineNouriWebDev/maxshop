<?php
/**
 * ajax/diagnostic_submit.php
 * Enregistre une demande issue du questionnaire Diagnostic / Besoins client
 * dans la table `diagnostic_demandes`.
 */
include(__DIR__ . '/../include.php');
require_once(__DIR__ . '/../includes/diagnostic-schema.php');

header('Content-Type: application/json; charset=utf-8');

if (function_exists('module_actif') && !module_actif('diagnostic')) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Module diagnostic désactivé.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

diagnostic_ensure_schema();

$raw = file_get_contents('php://input');
$payload = json_decode((string) $raw, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$nom         = trim((string) ($payload['nom'] ?? ''));
$prenom      = trim((string) ($payload['prenom'] ?? ''));
$telephone   = trim((string) ($payload['telephone'] ?? ''));
$whatsapp    = !empty($payload['whatsapp']) ? 1 : 0;
$adresse     = trim((string) ($payload['adresse'] ?? ''));
$noteLibre   = trim((string) ($payload['notes'] ?? ''));
$form_id     = max(1, intval($payload['form_id'] ?? 1));
$form_info   = diagnostic_get_formulaire($form_id);
$form_titre  = $form_info ? (string) $form_info['titre'] : trim((string) ($payload['form_titre'] ?? 'Diagnostic'));
$reco_list   = isset($payload['recommended']) && is_array($payload['recommended']) ? $payload['recommended'] : [];
$answers     = isset($payload['answers']) && is_array($payload['answers']) ? $payload['answers'] : [];

if ($nom === '' || $telephone === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Veuillez renseigner votre nom et votre numéro de téléphone.']);
    exit;
}

$type_batiment = '';
$type_camera   = '';
$zones_arr     = [];
$raisons_arr   = [];
$alimentation  = '';
$details_lines = [];

foreach ($answers as $champ => $entry) {
    $champ_key = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $champ);
    $question  = is_array($entry) ? trim((string) ($entry['question'] ?? $champ_key)) : $champ_key;
    $raw_vals  = is_array($entry) ? ($entry['values'] ?? ($entry['value'] ?? '')) : $entry;
    $vals      = is_array($raw_vals) ? array_values(array_filter(array_map('strval', $raw_vals), static fn($v) => $v !== '')) : [trim((string) $raw_vals)];
    $vals      = array_values(array_filter($vals, static fn($v) => $v !== ''));
    if (empty($vals)) {
        continue;
    }

    if ($champ_key === 'type_batiment') {
        $type_batiment = implode(', ', $vals);
    } elseif ($champ_key === 'type_camera') {
        $type_camera = implode(', ', $vals);
    } elseif ($champ_key === 'zones') {
        $zones_arr = $vals;
    } elseif ($champ_key === 'raisons') {
        $raisons_arr = $vals;
    } elseif ($champ_key === 'alimentation') {
        $alimentation = implode(', ', $vals);
    } else {
        $details_lines[] = $question . ' : ' . implode(', ', $vals);
    }
}

if ($noteLibre !== '') {
    $details_lines[] = 'Précisions client : ' . $noteLibre;
}

$reco_clean = [];
foreach ($reco_list as $r) {
    if (is_array($r) && !empty($r['titre'])) {
        $reco_clean[] = trim((string) $r['titre']) . (!empty($r['prix_formate']) ? ' (' . trim((string) $r['prix_formate']) . ')' : '');
    } elseif (is_string($r) && trim($r) !== '') {
        $reco_clean[] = trim($r);
    }
}
$produits_reco_txt = implode(' | ', $reco_clean);

$zones_json   = json_encode($zones_arr, JSON_UNESCAPED_UNICODE);
$raisons_json = json_encode($raisons_arr, JSON_UNESCAPED_UNICODE);
$details_txt  = implode("\n", $details_lines);

if (!isset($connexion) || !($connexion instanceof mysqli)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Connexion base indisponible.']);
    exit;
}

$stmt = mysqli_prepare(
    $connexion,
    'INSERT INTO `diagnostic_demandes`
     (`nom`, `prenom`, `telephone`, `whatsapp`, `adresse`, `type_batiment`, `type_camera`, `zones`, `raisons`, `alimentation`, `details`, `id_formulaire`, `formulaire_titre`, `produits_recommandes`, `date_creation`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur lors de la préparation de la demande.']);
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'sssisssssssiss',
    $nom,
    $prenom,
    $telephone,
    $whatsapp,
    $adresse,
    $type_batiment,
    $type_camera,
    $zones_json,
    $raisons_json,
    $alimentation,
    $details_txt,
    $form_id,
    $form_titre,
    $produits_reco_txt
);

$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if (!$ok) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Impossible d\'enregistrer votre demande.']);
    exit;
}

echo json_encode([
    'ok'      => true,
    'message' => 'Merci ! Votre demande a bien été transmise à notre équipe qui vous contactera rapidement.'
]);
