<?php
/**
 * ajax/diagnostic_recommend.php
 * Moteur de recommandation de produits basé sur les options choisies
 * dans un questionnaire Diagnostic / Conseiller d'achat.
 */
include(__DIR__ . '/../include.php');
require_once(__DIR__ . '/../includes/diagnostic-schema.php');

header('Content-Type: application/json; charset=utf-8');

if (function_exists('module_actif') && !module_actif('diagnostic')) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Module diagnostic désactivé.']);
    exit;
}

diagnostic_ensure_schema();

$raw = file_get_contents('php://input');
$payload = json_decode((string) $raw, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$form_id    = intval($payload['form_id'] ?? 1);
$option_ids = isset($payload['option_ids']) && is_array($payload['option_ids'])
    ? array_values(array_filter(array_map('intval', $payload['option_ids']), static fn($id) => $id > 0))
    : [];

$formulaire = diagnostic_get_formulaire($form_id);
$base_cat   = $formulaire ? intval($formulaire['id_categorie'] ?? 0) : 0;

$cat_targets = [];
if ($base_cat > 0) {
    $cat_targets[$base_cat] = true;
}
$opt_cats = [];
$keywords = [];
$prix_min = null;
$prix_max = null;

if (!empty($option_ids)) {
    $ids_sql = implode(',', $option_ids);
    $res_opt = executeRequete("SELECT id, label, valeur, critere_categorie, critere_motcle, critere_prix_min, critere_prix_max FROM `diagnostic_options` WHERE `id` IN ($ids_sql)");
    while ($res_opt && ($row = mysqli_fetch_assoc($res_opt))) {
        $oc = intval($row['critere_categorie'] ?? 0);
        if ($oc > 0) {
            $opt_cats[$oc] = true;
            $cat_targets[$oc] = true;
        }
        $kw_raw = trim((string) ($row['critere_motcle'] ?? ''));
        if ($kw_raw !== '') {
            foreach (preg_split('/[\s,;]+/u', $kw_raw) as $token) {
                $token = trim($token);
                if (mb_strlen($token, 'UTF-8') >= 2) {
                    $keywords[] = $token;
                }
            }
        }
        if ($row['critere_prix_min'] !== null && $row['critere_prix_min'] !== '') {
            $v = floatval($row['critere_prix_min']);
            if ($prix_min === null || $v > $prix_min) {
                $prix_min = $v;
            }
        }
        if ($row['critere_prix_max'] !== null && $row['critere_prix_max'] !== '') {
            $v = floatval($row['critere_prix_max']);
            if ($prix_max === null || $v < $prix_max) {
                $prix_max = $v;
            }
        }
    }
}

$keywords = array_values(array_unique($keywords));

// Déployer les sous-catégories des catégories cibles (2 niveaux)
$all_cat_ids = array_keys($cat_targets);
if (!empty($all_cat_ids)) {
    for ($depth = 0; $depth < 2; $depth++) {
        $in = implode(',', array_map('intval', $all_cat_ids));
        $rc = executeRequete("SELECT id FROM `categories_blog` WHERE `idparent` IN ($in)");
        $added = false;
        while ($rc && ($c = mysqli_fetch_assoc($rc))) {
            $cid = intval($c['id']);
            if (!in_array($cid, $all_cat_ids, true)) {
                $all_cat_ids[] = $cid;
                $added = true;
            }
        }
        if (!$added) break;
    }
}

// Sélectionner les candidats en stock
$where = ["`etat` = '1'", "`etat_stock` != '0'"];
if (!empty($all_cat_ids)) {
    $in_cats = implode(',', array_map('intval', $all_cat_ids));
    $where[] = "(`categorie` IN ($in_cats) OR `idparent_categ` IN ($in_cats))";
}
$where_sql = implode(' AND ', $where);

$res_prods = executeRequete(
    "SELECT id, titre, link, categorie, idparent_categ, court_contenu, prix_vente, prix_promo, photo, etat_stock, ordre
     FROM `produits`
     WHERE $where_sql
     ORDER BY `ordre` ASC, `id` DESC
     LIMIT 120"
);

$candidates = [];
$prod_ids = [];
while ($res_prods && ($p = mysqli_fetch_assoc($res_prods))) {
    $pid = intval($p['id']);
    $pv = floatval($p['prix_vente']);
    $pp = floatval($p['prix_promo']);
    $prix_eff = ($pp > 0 && ($pv <= 0 || $pp < $pv)) ? $pp : $pv;
    $p['_prix_eff'] = $prix_eff;
    $p['_caracs'] = '';
    $candidates[$pid] = $p;
    $prod_ids[] = $pid;
}

// Charger les caractéristiques produits pour un matching technique précis
if (!empty($prod_ids)) {
    $in_pids = implode(',', $prod_ids);
    $res_c = executeRequete(
        "SELECT cp.idproduit, COALESCE(v.valeur, cp.valeur) AS val, c.titre AS carac_nom
         FROM `caracteristique_prod` cp
         LEFT JOIN `caracteristiques` c ON c.id = cp.idcarac
         LEFT JOIN `valeur_caracteristique` v ON v.id = cp.valeur
         WHERE cp.idproduit IN ($in_pids)"
    );
    while ($res_c && ($cr = mysqli_fetch_assoc($res_c))) {
        $pid = intval($cr['idproduit']);
        if (isset($candidates[$pid])) {
            $candidates[$pid]['_caracs'] .= ' ' . ($cr['carac_nom'] ?? '') . ' ' . ($cr['val'] ?? '');
        }
    }
}

$normalize = static function (string $s): string {
    $s = html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $s = mb_strtolower($s, 'UTF-8');
    $tr = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    return $tr !== false ? $tr : $s;
};

$scored = [];
$hasCriteria = !empty($opt_cats) || !empty($keywords) || $prix_min !== null || $prix_max !== null;

foreach ($candidates as $pid => $p) {
    $prix = $p['_prix_eff'];
    $inBudget = true;
    if ($prix_min !== null && $prix > 0 && $prix < $prix_min) {
        $inBudget = false;
    }
    if ($prix_max !== null && $prix > 0 && $prix > $prix_max) {
        $inBudget = false;
    }

    $score = 0;
    $matches = [];

    if (!empty($opt_cats)) {
        if (isset($opt_cats[intval($p['categorie'])]) || isset($opt_cats[intval($p['idparent_categ'])])) {
            $score += 4;
        }
    }

    if ($inBudget && ($prix_min !== null || $prix_max !== null)) {
        $score += 3;
        $matches[] = 'Dans votre budget';
    }

    $titleNorm = $normalize((string) $p['titre']);
    $caracNorm = $normalize((string) $p['_caracs']);
    $descNorm  = $normalize((string) $p['court_contenu']);

    foreach ($keywords as $kw) {
        $kwNorm = $normalize($kw);
        if ($kwNorm === '') continue;
        if (strpos($titleNorm, $kwNorm) !== false) {
            $score += 3;
            $matches[] = $kw;
        } elseif (strpos($caracNorm, $kwNorm) !== false) {
            $score += 2;
            $matches[] = $kw;
        } elseif (strpos($descNorm, $kwNorm) !== false) {
            $score += 1;
            $matches[] = $kw;
        }
    }

    if (!$hasCriteria || $score > 0 || $inBudget) {
        $scored[] = [
            'prod'     => $p,
            'score'    => $score,
            'inBudget' => $inBudget ? 1 : 0,
            'matches'  => array_values(array_unique($matches)),
        ];
    }
}

usort($scored, static function ($a, $b) {
    if ($b['score'] !== $a['score']) return $b['score'] <=> $a['score'];
    if ($b['inBudget'] !== $a['inBudget']) return $b['inBudget'] <=> $a['inBudget'];
    return intval($a['prod']['ordre']) <=> intval($b['prod']['ordre']);
});

$top = array_slice($scored, 0, 4);
$items = [];
foreach ($top as $entry) {
    $p = $entry['prod'];
    $pid = intval($p['id']);
    $pv = floatval($p['prix_vente']);
    $pp = floatval($p['prix_promo']);
    $hasPromo = ($pp > 0 && ($pv <= 0 || $pp < $pv));
    $prix_eff = $p['_prix_eff'];

    $items[] = [
        'id'                 => $pid,
        'titre'              => html_entity_decode(afficheChamp($p['titre']), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'lien'               => lienProduits($p['link']),
        'photo'              => photoProduitsSite($pid),
        'prix'               => $prix_eff,
        'prix_formate'       => number_format($prix_eff, 3, '.', ' ') . ' DT',
        'has_promo'          => $hasPromo,
        'prix_barre_formate' => $hasPromo ? number_format($pv, 3, '.', ' ') . ' DT' : '',
        'score'              => $entry['score'],
        'matches'            => array_slice($entry['matches'], 0, 3),
    ];
}

echo json_encode([
    'ok'       => true,
    'products' => $items,
]);
