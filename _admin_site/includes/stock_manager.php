<?php
// Les modifications de stock passent uniquement par ajax_stock.php (journalisees).
// ─── Pagination & search params ─────────────────────────────────────────────
$page     = max(1, intval($_GET['page'] ?? 1));
$per_page = 25;
$offset   = ($page - 1) * $per_page;
$search   = trim($_GET['search'] ?? '');
$filter   = $_GET['filter'] ?? 'all';
$categ    = intval($_GET['categ'] ?? 0);
$produit_filtre = intval($_GET['produit'] ?? 0);

// ─── Build WHERE clause ─────────────────────────────────────────────────────
$where_parts = ['1'];
if($search !== '') {
    $s = mysqli_real_escape_string($connexion, $search);
    $where_parts[] = "(p.titre LIKE '%$s%' OR p.remarque LIKE '%$s%')";
}
$qty_expr = "(p.quantite + COALESCE((SELECT SUM(v.quantite) FROM produit_variations v WHERE v.idproduit = p.id AND v.quantite > 0), 0))";
if($filter === 'low')  $where_parts[] = "$qty_expr > 0 AND $qty_expr < 5";
if($filter === 'out')  $where_parts[] = "$qty_expr <= 0";
if($categ > 0)         $where_parts[] = "p.categorie = $categ";
if($produit_filtre > 0) $where_parts[] = "p.id = $produit_filtre";
$where = implode(' AND ', $where_parts);

// ─── Total count ─────────────────────────────────────────────────────────────
$res_count = mysqli_query($connexion, "SELECT COUNT(*) as c FROM produits p WHERE $where");
$total_rows = mysqli_fetch_assoc($res_count)['c'];
$total_pages = max(1, ceil($total_rows / $per_page));
$page = min($page, $total_pages);
$offset = ($page - 1) * $per_page;

// ─── Fetch products ─────────────────────────────────────────────────────────
$res = mysqli_query($connexion, "
    SELECT p.id, p.titre, p.photo, p.quantite, p.remarque, p.etat_stock, m.raison as marque_nom
    FROM produits p
    LEFT JOIN marques m ON p.marque = m.id
    WHERE $where
    ORDER BY p.quantite ASC, p.id DESC
    LIMIT $per_page OFFSET $offset
");

// ─── Categories for filter — hierarchical ──────────────────────────────────
// Build a full map to render hierarchy
$cats_map = [];
$res_all_cats = mysqli_query($connexion, "SELECT id, titre, idparent FROM categories_blog ORDER BY ordre ASC, titre ASC");
while($cr = mysqli_fetch_assoc($res_all_cats)) {
    $cats_map[$cr['id']] = $cr;
}
// Recursive function to build hierarchical options
function buildCatOptions($parentId, &$map, $depth = 0) {
    $html   = '';
    $indent = str_repeat("\u{00A0}\u{00A0}\u{00A0}", $depth); // vrai espace insécable unicode
    $dash   = $depth > 0 ? str_repeat('—', $depth) . ' ' : '';
    foreach ($map as $id => $cat) {
        if ((int)$cat['idparent'] === $parentId) {
            $sel   = (isset($_GET['categ']) && (int)$_GET['categ'] === $id) ? ' selected' : '';
            $label = $indent . $dash . $cat['titre'];
            $html .= '<option value="' . $id . '"' . $sel . '>' . htmlspecialchars($label) . '</option>';
            $html .= buildCatOptions($id, $map, $depth + 1);
        }
    }
    return $html;
}
$cat_options_html = buildCatOptions(0, $cats_map, 0);

// ─── Build pagination URL helper ────────────────────────────────────────────
function stockUrl($params = []) {
    $base = ['r' => 'stock_manager'];
    $current = array_filter([
        'search' => $_GET['search'] ?? '',
        'filter' => $_GET['filter'] ?? '',
        'categ'  => $_GET['categ']  ?? '',
        'produit' => $_GET['produit'] ?? '',
        'page'   => $_GET['page']   ?? ''
    ]);
    $merged = array_merge($base, $current, $params);
    return 'index.php?' . http_build_query(array_filter($merged, fn($v) => $v !== '' && $v !== '0' && $v !== 0));
}
?>

<!-- ─── STYLES ─────────────────────────────────────────────────────────────── -->
<style>
.sm-badge { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; border-radius:999px; font-size:.75rem; font-weight:600; }
.sm-badge-ok   { background:#d1fae5; color:#065f46; }
.sm-badge-low  { background:#fef3c7; color:#92400e; }
.sm-badge-out  { background:#fee2e2; color:#991b1b; }
.sm-qty-input  { width:75px; padding:.3rem .5rem; border:1.5px solid var(--border-color,#e2e8f0); border-radius:8px; text-align:center; font-weight:700; font-size:.95rem; background:var(--bg-input,#f8fafc); color:inherit; transition:border-color .15s; }
.sm-qty-input:focus { outline:none; border-color:var(--color-primary); }
.sm-save-btn { cursor:pointer; background:var(--color-primary); color:#fff; border:none; border-radius:8px; padding:.3rem .7rem; font-size:.8rem; display:flex; align-items:center; gap:4px; transition:opacity .15s; }
.sm-save-btn:hover { opacity:.85; }
.sm-save-btn.saved { background:#10b981; }
.sm-img { width:42px; height:42px; object-fit:cover; border-radius:7px; border:1px solid var(--border-color,#e2e8f0); }
.sm-img-placeholder { width:42px; height:42px; background:#f1f5f9; border-radius:7px; display:flex; align-items:center; justify-content:center; color:#94a3b8; font-size:1.1rem; }
.sm-var-row { display:flex; align-items:center; gap:8px; padding:5px 0; border-bottom:1px solid var(--border-color,#e2e8f0); }
.sm-var-row:last-child { border-bottom:none; }
.sm-var-label { flex:1; font-size:.82rem; font-weight:500; }
.sm-expand-btn { background:none; border:none; cursor:pointer; color:var(--color-primary); font-size:.8rem; padding:2px 6px; border-radius:5px; display:flex; align-items:center; gap:3px; }
.sm-expand-btn:hover { background:rgba(0,0,0,.06); }
.sm-variations-panel { padding:10px 12px; background:rgba(0,0,0,.04); border-radius:8px; margin-top:6px; display:none; }
.sm-pagination { display:flex; gap:4px; align-items:center; flex-wrap:wrap; }
.sm-page-btn { padding:.35rem .75rem; border-radius:8px; border:1.5px solid var(--border-color,#e2e8f0); font-size:.85rem; font-weight:600; cursor:pointer; text-decoration:none; color:inherit; background:var(--bg-input,#f8fafc); transition:all .15s; }
.sm-page-btn:hover, .sm-page-btn.active { background:var(--color-primary); color:#fff; border-color:var(--color-primary); }
.sm-filter-btn { padding:.4rem .9rem; border-radius:20px; font-size:.82rem; font-weight:600; border:1.5px solid transparent; cursor:pointer; text-decoration:none; transition:all .15s; }
.sm-filter-btn.active, .sm-filter-btn:hover { color:#fff; }
.sm-filter-all  { border-color:var(--color-primary); color:var(--color-primary); }
.sm-filter-all.active, .sm-filter-all:hover { background:var(--color-primary); }
.sm-filter-low  { border-color:#f59e0b; color:#92400e; }
.sm-filter-low.active, .sm-filter-low:hover { background:#f59e0b; color:#fff; }
.sm-filter-out  { border-color:#ef4444; color:#991b1b; }
.sm-filter-out.active, .sm-filter-out:hover { background:#ef4444; color:#fff; }
</style>

<div class="row">
<div class="col-12">
<div class="admin-card">

    <!-- HEADER -->
    <div class="admin-card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
        <div class="admin-card-title">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:1.2rem;height:1.2rem;color:var(--color-primary);margin-right:6px;">
                <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h13.5A2.25 2.25 0 0 1 21 4.25v2.5A2.25 2.25 0 0 1 18.75 9H5.25A2.25 2.25 0 0 1 3 6.75v-2.5ZM3 13.25A2.25 2.25 0 0 1 5.25 11h13.5A2.25 2.25 0 0 1 21 13.25v2.5A2.25 2.25 0 0 1 18.75 18H5.25A2.25 2.25 0 0 1 3 15.75v-2.5Z" clip-rule="evenodd" />
            </svg>
            Gestionnaire de Stock — <span style="color:var(--color-primary); font-size:.95rem;"><?= $total_rows ?> produit(s)</span>
        </div>
        <!-- search -->
        <style>
            .sm-search-form { display:flex; gap:.5rem; align-items:center; flex:1; max-width: 380px; transition: max-width 0.3s ease; }
            .sm-search-form:focus-within { max-width: 600px; }
            .sm-search-input { flex:1; padding:.45rem .9rem; transition: all 0.3s ease; }
        </style>
        <form method="GET" action="" class="sm-search-form">
            <input type="hidden" name="r" value="stock_manager">
            <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
            <input type="hidden" name="categ" value="<?= $categ ?>">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="🔍 Nom, référence..." class="admin-input sm-search-input">
            <button type="submit" class="admin-btn admin-btn-primary" style="padding:.45rem .9rem; white-space:nowrap;">Rechercher</button>
            <?php if($search): ?><a href="<?= stockUrl(['search'=>'','page'=>1]) ?>" class="admin-btn admin-btn-ghost" style="padding:.45rem .9rem;" title="Effacer">✕</a><?php endif; ?>
        </form>
    </div>

    <!-- FILTERS BAR -->
    <div style="padding:.75rem 1.25rem; display:flex; gap:.6rem; flex-wrap:wrap; align-items:center; border-bottom:1px solid var(--border-color,#e2e8f0);">
        <a href="<?= stockUrl(['filter'=>'all','page'=>1]) ?>" class="sm-filter-btn sm-filter-all <?= ($filter==='all') ? 'active' : '' ?>">Tous</a>
        <a href="<?= stockUrl(['filter'=>'low','page'=>1]) ?>" class="sm-filter-btn sm-filter-low <?= ($filter==='low') ? 'active' : '' ?>">⚠️ Stock faible (&lt;5)</a>
        <a href="<?= stockUrl(['filter'=>'out','page'=>1]) ?>" class="sm-filter-btn sm-filter-out <?= ($filter==='out') ? 'active' : '' ?>">🔴 Épuisé</a>

        <select onchange="location='<?= stockUrl(['categ'=>'','page'=>1]) ?>&categ='+this.value" class="admin-input" style="padding:.35rem .7rem; font-size:.82rem; width:auto; max-width:230px;">
            <option value="0" <?= $categ==0 ? 'selected':'' ?>>— Toutes les catégories</option>
            <?= $cat_options_html ?>
        </select>
    </div>

    <!-- LIVE SEARCH notice -->
    <?php if($search): ?>
    <div style="padding:.5rem 1.25rem; font-size:.82rem; color:#64748b; background:rgba(0,0,0,.03); border-bottom:1px solid var(--border-color,#e2e8f0);">
        🔍 Résultats pour : <strong>"<?= htmlspecialchars($search) ?>"</strong> — <?= $total_rows ?> trouvé(s). <a href="<?= stockUrl(['search'=>'','page'=>1]) ?>" style="color:var(--color-primary); text-decoration:underline;">Effacer la recherche</a>
    </div>
    <?php endif; ?>

    <!-- TABLE -->
    <div class="admin-card-body" style="padding:0;">
    <div class="table-responsive">
    <table class="admin-table" style="width:100%;">
        <thead>
            <tr>
                <th style="width:52px;">Image</th>
                <th>Produit</th>
                <th>Réf. / Marque</th>
                <th style="width:120px;">État</th>
                <th style="width:200px;">Stock Global</th>
                <th style="width:50px;">⚙️</th>
            </tr>
        </thead>
        <tbody>
        <?php while($data = mysqli_fetch_assoc($res)):
            $qty  = (int)$data['quantite'];
            $pid  = (int)$data['id'];
            $photo = $data['photo'];

            // Variations of this product
            $q_vars = mysqli_query($connexion, "SELECT * FROM produit_variations WHERE idproduit='$pid' ORDER BY id ASC");
            $has_variations = mysqli_num_rows($q_vars) > 0;
            
            $total_qty = $qty;
            if ($has_variations) {
                $q_vars_sum = mysqli_query($connexion, "SELECT SUM(quantite) as total FROM produit_variations WHERE idproduit='$pid'");
                $sum_data = mysqli_fetch_assoc($q_vars_sum);
                if ((int)$sum_data['total'] > 0) {
                    $total_qty += (int)$sum_data['total'];
                }
            }

            // Badge état stock
            if($total_qty <= 0)     { $badge_class = 'sm-badge-out';  $badge_text = '🔴 Épuisé'; }
            elseif($total_qty < 5)  { $badge_class = 'sm-badge-low';  $badge_text = '⚠️ Faible';  }
            else                    { $badge_class = 'sm-badge-ok';   $badge_text = '✅ En stock'; }
        ?>
        <tr id="row-<?= $pid ?>">
            <!-- Image -->
            <td>
                <?php if($photo): ?>
                <img src="../media/products/<?= htmlspecialchars($photo) ?>" class="sm-img" alt="">
                <?php else: ?>
                <div class="sm-img-placeholder"><i class="fa fa-image"></i></div>
                <?php endif; ?>
            </td>

            <!-- Nom produit + variations -->
            <td>
                <div style="font-weight:600; font-size:.9rem; line-height:1.3;"><?= htmlspecialchars($data['titre']) ?></div>
                <?php if($has_variations): ?>
                <button class="sm-expand-btn" onclick="toggleVariations(<?= $pid ?>)">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" style="width:12px;height:12px;" id="chevron-<?= $pid ?>"><path fill-rule="evenodd" d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                    Variations (<?= mysqli_num_rows($q_vars) ?>)
                </button>
                <div class="sm-variations-panel" id="vars-<?= $pid ?>">
                    <?php mysqli_data_seek($q_vars, 0); while($var = mysqli_fetch_assoc($q_vars)): $vqty = (int)$var['quantite']; ?>
                    <div class="sm-var-row">
                        <span class="sm-var-label"><?= htmlspecialchars($var['label']) ?></span>
                        <input type="number" class="sm-qty-input" value="<?= $vqty ?>" min="0" id="vqty-<?= $var['id'] ?>" onchange="saveVariationStock(<?= $var['id'] ?>, this)">
                        <div style="font-size:.75rem; color:#64748b;" id="vstat-<?= $var['id'] ?>"><?= $vqty <= 0 ? '🔴' : ($vqty < 5 ? '⚠️' : '✅') ?></div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>
            </td>

            <!-- Référence / Marque -->
            <td>
                <?php if(!empty($data['remarque'])): ?>
                <span style="font-family:monospace; background:rgba(0,0,0,.07); padding:2px 7px; border-radius:5px; font-size:.78rem;"><?= htmlspecialchars(strip_tags($data['remarque'])) ?></span><br>
                <?php endif; ?>
                <span style="font-size:.78rem; color:#64748b;"><?= htmlspecialchars($data['marque_nom'] ?? '') ?></span>
            </td>

            <!-- Badge état -->
            <td><span class="sm-badge <?= $badge_class ?>"><?= $badge_text ?></span></td>

            <!-- Stock global inline edit -->
            <td>
                <div style="display:flex; gap:6px; align-items:center;">
                    <button type="button" class="sm-save-btn" style="background:#64748b;padding:.3rem .55rem;" onclick="stepStock(<?= $pid ?>, -1)" title="Retirer 1">−</button>
                    <input type="number" class="sm-qty-input" value="<?= $qty ?>" min="0" id="qty-<?= $pid ?>" onchange="saveProductStock(<?= $pid ?>, this)">
                    <button type="button" class="sm-save-btn" style="background:#64748b;padding:.3rem .55rem;" onclick="stepStock(<?= $pid ?>, 1)" title="Ajouter 1">+</button>
                    <button class="sm-save-btn" onclick="saveProductStock(<?= $pid ?>, document.getElementById('qty-<?= $pid ?>'), this)" id="btn-<?= $pid ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" style="width:13px;height:13px;"><path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" /></svg>
                    </button>
                </div>
                <input type="text" id="motif-<?= $pid ?>" placeholder="Motif (optionnel, journalisé)" style="margin-top:5px;width:190px;padding:.25rem .5rem;font-size:.75rem;border:1px solid var(--border-color,#e2e8f0);border-radius:6px;" maxlength="255">
            </td>

            <!-- Lien modifier -->
            <td>
                <a href="index.php?r=mproduits&id=<?= $pid ?>&start=0" class="admin-btn admin-btn-ghost" style="padding:.3rem .5rem; min-width:auto;" title="Modifier le produit">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" style="width:15px;height:15px;"><path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.263a1.75 1.75 0 0 0 0-2.474ZM3.25 7.25A.75.75 0 0 0 2.5 8v4.75A2.75 2.75 0 0 0 5.25 15.5H10a2.75 2.75 0 0 0 2.75-2.75V8.5a.75.75 0 0 0-1.5 0v4.25c0 .69-.56 1.25-1.25 1.25H5.25c-.69 0-1.25-.56-1.25-1.25V8a.75.75 0 0 0-.75-.75Z"/></svg>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if($total_rows === 0): ?>
        <tr><td colspan="6" style="text-align:center; padding:2rem; color:#64748b;">Aucun produit trouvé.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
    </div>

    <!-- HISTORIQUE DES MOUVEMENTS -->
    <?php
    $sm_where_hist = ($produit_filtre > 0) ? "WHERE sm.idproduit = $produit_filtre" : "";
    $res_mouv = mysqli_query($connexion, "SELECT sm.*, p.titre AS produit_titre, v.label AS variation_label FROM stock_mouvements sm LEFT JOIN produits p ON p.id = sm.idproduit LEFT JOIN produit_variations v ON v.id = sm.idvariation $sm_where_hist ORDER BY sm.id DESC LIMIT 50");
    $sm_sources = [
        'creation' => 'Création', 'creation_variation' => 'Création (variation)',
        'ajustement' => 'Ajustement stock', 'ajustement_variation' => 'Ajustement variation',
        'commande' => 'Commande', 'commande_express' => 'Commande express',
        'annulation_commande' => 'Annulation de commande', 'reprise_commande' => 'Reprise de commande',
    ];
    ?>
    <div style="border-top:1.5px solid var(--border-color,#e2e8f0);padding:1rem 1.25rem;">
        <div style="font-weight:700;font-size:.95rem;margin-bottom:.6rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
            <span>📜 Historique récent des mouvements de stock</span>
            <span>
                <a href="index.php?r=stock_historique<?php echo ($produit_filtre > 0) ? '&amp;produit_id=' . $produit_filtre : ''; ?>" style="font-size:.8rem;font-weight:600;text-decoration:underline;">Voir tout l’historique →</a>
                <?php if($produit_filtre > 0): ?>
                    <a href="<?= stockUrl(['produit'=>'','page'=>1]) ?>" style="font-size:.78rem;font-weight:400;text-decoration:underline;margin-left:10px;">(voir tous les produits)</a>
                <?php endif; ?>
            </span>
        </div>
        <div class="table-responsive" style="overflow-x:auto;">
        <table class="admin-table" style="width:100%;font-size:.82rem;">
            <thead><tr><th>Date</th><th>Produit</th><th>Variation</th><th>Stock</th><th>Delta</th><th>Source</th><th>Motif</th><th>Par</th></tr></thead>
            <tbody>
            <?php if($res_mouv && mysqli_num_rows($res_mouv) > 0): while($mouv = mysqli_fetch_assoc($res_mouv)): ?>
                <tr>
                    <td style="white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($mouv['datecreation'])) ?></td>
                    <td><?= htmlspecialchars($mouv['produit_titre'] ?? ('#'.$mouv['idproduit'])) ?></td>
                    <td><?= htmlspecialchars($mouv['variation_label'] ?? '—') ?></td>
                    <td style="white-space:nowrap;"><?= intval($mouv['ancienne_quantite']) ?> → <strong><?= intval($mouv['nouvelle_quantite']) ?></strong></td>
                    <td style="color:<?= $mouv['delta'] > 0 ? '#059669' : ($mouv['delta'] < 0 ? '#dc2626' : '#64748b') ?>;font-weight:700;"><?= ($mouv['delta'] > 0 ? '+' : '') . intval($mouv['delta']) ?></td>
                    <td><?= htmlspecialchars($sm_sources[$mouv['source']] ?? str_replace('_', ' ', $mouv['source'])) ?></td>
                    <td><?= htmlspecialchars($mouv['motif'] ?? '') ?></td>
                    <td><?= htmlspecialchars($mouv['auteur'] ?? '') ?></td>
                </tr>
            <?php endwhile; else: ?>
                <tr><td colspan="8" style="text-align:center;padding:1rem;color:#64748b;">Aucun mouvement enregistré pour le moment. Les ajustements, créations et commandes à venir apparaîtront ici.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <!-- PAGINATION -->
    <?php if($total_pages > 1): ?>
    <div style="padding:.75rem 1.25rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.5rem; border-top:1px solid var(--border-color,#e2e8f0);">
        <div style="font-size:.82rem; color:#64748b;">
            Page <strong><?= $page ?></strong> / <?= $total_pages ?> — <?= $total_rows ?> résultats
        </div>
        <div class="sm-pagination">
            <?php if($page > 1): ?>
            <a href="<?= stockUrl(['page'=>1]) ?>" class="sm-page-btn">«</a>
            <a href="<?= stockUrl(['page'=>$page-1]) ?>" class="sm-page-btn">‹</a>
            <?php endif; ?>

            <?php
            $start_p = max(1, $page - 2);
            $end_p   = min($total_pages, $page + 2);
            for($p = $start_p; $p <= $end_p; $p++): ?>
            <a href="<?= stockUrl(['page'=>$p]) ?>" class="sm-page-btn <?= $p==$page ? 'active':'' ?>"><?= $p ?></a>
            <?php endfor; ?>

            <?php if($page < $total_pages): ?>
            <a href="<?= stockUrl(['page'=>$page+1]) ?>" class="sm-page-btn">›</a>
            <a href="<?= stockUrl(['page'=>$total_pages]) ?>" class="sm-page-btn">»</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /admin-card -->
</div>
</div>

<script>
var STOCK_AJAX_URL = 'ajax_stock.php'; // Fichier dédié AJAX — retourne uniquement du JSON

function saveProductStock(pid, input, btnEl) {
    var qty = parseInt(input.value);
    if(isNaN(qty)) return;
    qty = Math.max(0, qty);
    input.value = qty;
    var motifEl = document.getElementById('motif-' + pid);
    var motif = motifEl ? motifEl.value.trim() : '';
    var btn = btnEl || document.getElementById('btn-' + pid);
    var svgCheck = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" style="width:13px;height:13px;"><path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" /></svg>';

    if(btn) { btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>'; btn.disabled = true; }

    $.ajax({
        url: STOCK_AJAX_URL,
        type: 'POST',
        dataType: 'json',
        data: { action: 'update_stock_ajax', produit_id: pid, quantite: qty, motif: motif },
        success: function(resp) {
            if(resp && resp.ok) {
                if(btn) {
                    btn.innerHTML = svgCheck;
                    btn.classList.add('saved');
                    btn.disabled = false;
                    setTimeout(function(){ btn.classList.remove('saved'); btn.innerHTML = svgCheck; }, 2000);
                }
                // Show Toastify if available
                if(typeof Toastify !== 'undefined') {
                    Toastify({ text: '✅ Stock mis à jour', duration: 2000, gravity: 'bottom', position: 'right',
                        style: { background: '#10b981', borderRadius: '.75rem', fontFamily: 'Inter,sans-serif', fontSize: '.85rem', padding: '.75rem 1.25rem' }
                    }).showToast();
                }
            } else {
                alert('Erreur : ' + (resp && resp.err ? resp.err : 'réponse inattendue'));
                if(btn) { btn.innerHTML = svgCheck; btn.disabled = false; }
            }
        },
        error: function(xhr) {
            console.error('AJAX error', xhr.status, xhr.responseText);
            alert('Erreur réseau (code ' + xhr.status + '). Vérifiez la console.');
            if(btn) { btn.innerHTML = svgCheck; btn.disabled = false; }
        }
    });
}

function saveVariationStock(varId, input) {
    var qty = parseInt(input.value);
    if(isNaN(qty)) return;
    qty = Math.max(0, qty);
    input.value = qty;
    var stat = document.getElementById('vstat-' + varId);
    $.ajax({
        url: STOCK_AJAX_URL,
        type: 'POST',
        dataType: 'json',
        data: { action: 'update_variation_stock_ajax', variation_id: varId, quantite: qty },
        success: function(resp) {
            if(resp && resp.ok && stat) {
                stat.textContent = qty <= 0 ? '🔴' : (qty < 5 ? '⚠️' : '✅');
                if(typeof Toastify !== 'undefined') {
                    Toastify({ text: '✅ Variation mise à jour', duration: 1500, gravity: 'bottom', position: 'right',
                        style: { background: '#10b981', borderRadius: '.75rem', fontFamily: 'Inter,sans-serif', fontSize: '.85rem', padding: '.75rem 1.25rem' }
                    }).showToast();
                }
            }
        }
    });
}

function stepStock(pid, delta) {
    var input = document.getElementById('qty-' + pid);
    if (!input) { return; }
    var cur = parseInt(input.value, 10);
    if (isNaN(cur)) { cur = 0; }
    input.value = Math.max(0, cur + delta);
    saveProductStock(pid, input);
}

function toggleVariations(pid) {
    var panel = document.getElementById('vars-' + pid);
    var chevron = document.getElementById('chevron-' + pid);
    if(panel.style.display === 'block') {
        panel.style.display = 'none';
        chevron.style.transform = '';
    } else {
        panel.style.display = 'block';
        chevron.style.transform = 'rotate(180deg)';
    }
}

// ── Live search (debounced 350ms) ──────────────────────────────────────────
(function() {
    var inp = document.querySelector('input[name="search"]');
    if(!inp) return;
    var form = inp.closest('form');
    var timer;
    inp.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(function() { form.submit(); }, 350);
    });
})();
</script>
