<?php
// ─── Historique complet des mouvements de stock (page dediee) ───────────────
// Filtres par periode / produit / source / sens / auteur, pagination,
// export Excel (.xlsx) via ajax_stock_export.php (memes filtres).

if (!function_exists('stock_hist_where')) {
    function stock_hist_where($params)
    {
        global $connexion;
        $where = ['1'];
        $debut = $params['date_debut'] ?? '';
        $fin = $params['date_fin'] ?? '';
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $debut)) {
            $where[] = "sm.datecreation >= '" . mysqli_real_escape_string($connexion, $debut) . " 00:00:00'";
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $fin)) {
            $where[] = "sm.datecreation <= '" . mysqli_real_escape_string($connexion, $fin) . " 23:59:59'";
        }
        if (!empty($params['produit_id']) && intval($params['produit_id']) > 0) {
            $where[] = "sm.idproduit = " . intval($params['produit_id']);
        }
        if (!empty($params['produit'])) {
            $s = mysqli_real_escape_string($connexion, trim((string) $params['produit']));
            $where[] = "p.titre LIKE '%$s%'";
        }
        if (!empty($params['source'])) {
            $src = mysqli_real_escape_string($connexion, (string) $params['source']);
            $where[] = "sm.source = '$src'";
        }
        if (($params['sens'] ?? '') === 'entrees') {
            $where[] = "sm.delta > 0";
        } elseif (($params['sens'] ?? '') === 'sorties') {
            $where[] = "sm.delta < 0";
        }
        if (!empty($params['auteur'])) {
            $aut = mysqli_real_escape_string($connexion, trim((string) $params['auteur']));
            $where[] = "sm.auteur LIKE '%$aut%'";
        }
        return implode(' AND ', $where);
    }
}

$histParams = [
    'date_debut' => trim($_GET['date_debut'] ?? ''),
    'date_fin' => trim($_GET['date_fin'] ?? ''),
    'produit_id' => intval($_GET['produit_id'] ?? 0),
    'produit' => trim($_GET['produit'] ?? ''),
    'source' => trim($_GET['source'] ?? ''),
    'sens' => trim($_GET['sens'] ?? ''),
    'auteur' => trim($_GET['auteur'] ?? ''),
];
$whereHist = stock_hist_where($histParams);
$histJoin = "FROM stock_mouvements sm LEFT JOIN produits p ON p.id = sm.idproduit LEFT JOIN produit_variations v ON v.id = sm.idvariation WHERE $whereHist";

$smSourcesLabels = [
    'creation' => 'Création', 'creation_variation' => 'Création (variation)',
    'ajustement' => 'Ajustement stock', 'ajustement_variation' => 'Ajustement variation',
    'commande' => 'Commande', 'commande_express' => 'Commande express',
    'annulation_commande' => 'Annulation de commande', 'reprise_commande' => 'Reprise de commande',
];
$smSourcesPresentes = [];
$resSourcesHist = mysqli_query($connexion, "SELECT DISTINCT source FROM stock_mouvements ORDER BY source ASC");
if ($resSourcesHist) {
    while ($rSrcHist = mysqli_fetch_assoc($resSourcesHist)) {
        $smSourcesPresentes[] = (string) $rSrcHist['source'];
    }
}

// Statistiques sur la selection filtree
$statsHist = ['nb' => 0, 'entrees' => 0, 'sorties' => 0];
$resStatsHist = mysqli_query($connexion, "SELECT COUNT(*) AS nb, COALESCE(SUM(CASE WHEN sm.delta > 0 THEN sm.delta ELSE 0 END), 0) AS entrees, COALESCE(SUM(CASE WHEN sm.delta < 0 THEN -sm.delta ELSE 0 END), 0) AS sorties $histJoin");
if ($resStatsHist && ($rowStatsHist = mysqli_fetch_assoc($resStatsHist))) {
    $statsHist = ['nb' => intval($rowStatsHist['nb']), 'entrees' => intval($rowStatsHist['entrees']), 'sorties' => intval($rowStatsHist['sorties'])];
}

// Pagination
$histPage = max(1, intval($_GET['page'] ?? 1));
$histPerPage = 25;
$histTotalPages = max(1, (int) ceil($statsHist['nb'] / $histPerPage));
$histPage = min($histPage, $histTotalPages);
$histOffset = ($histPage - 1) * $histPerPage;
$resHist = mysqli_query($connexion, "SELECT sm.*, p.titre AS produit_titre, v.label AS variation_label $histJoin ORDER BY sm.id DESC LIMIT $histPerPage OFFSET $histOffset");

// Nom du produit filtre par id (lien depuis le gestionnaire de stock)
$produitFiltreNom = '';
if ($histParams['produit_id'] > 0) {
    $resProdFiltre = mysqli_query($connexion, "SELECT titre FROM produits WHERE id = " . $histParams['produit_id']);
    if ($resProdFiltre && ($rowProdFiltre = mysqli_fetch_assoc($resProdFiltre))) {
        $produitFiltreNom = (string) $rowProdFiltre['titre'];
    }
}

function histUrl($extra = [])
{
    $base = array_merge(['r' => 'stock_historique'], array_filter($_GET, function ($k) { return $k !== 'r' && $k !== 'page'; }, ARRAY_FILTER_USE_KEY), $extra);
    return 'index.php?' . http_build_query(array_filter($base, function ($v) { return $v !== '' && $v !== null; }));
}
$exportQuery = http_build_query(array_filter([
    'date_debut' => $histParams['date_debut'], 'date_fin' => $histParams['date_fin'],
    'produit_id' => $histParams['produit_id'] > 0 ? $histParams['produit_id'] : '',
    'produit' => $histParams['produit'], 'source' => $histParams['source'],
    'sens' => $histParams['sens'], 'auteur' => $histParams['auteur'],
], function ($v) { return $v !== ''; }));
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header" style="flex-wrap:wrap;gap:.75rem;">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);"><path d="M12 2.25a9.75 9.75 0 00-9.75 9.75c0 .6.055 1.186.162 1.754a.75.75 0 00.739.621h3.045a.75.75 0 01.75.75v1.5a2.25 2.25 0 002.25 2.25h6.457a.75.75 0 00.75-.75v-1.5a.75.75 0 01.75-.75h3.045a.75.75 0 00.739-.621c.107-.568.162-1.154.162-1.754A9.75 9.75 0 0012 2.25z"/></svg>
                    Historique des mouvements de stock
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a href="ajax_stock_export.php?<?php echo $exportQuery ? $exportQuery . '&amp;' : ''; ?>export=1" class="admin-btn admin-btn-primary btn-sm"><i class="fa fa-file-excel-o"></i> Exporter la sélection (.xlsx)</a>
                    <a href="ajax_stock_export.php?export=1" class="admin-btn admin-btn-ghost btn-sm"><i class="fa fa-download"></i> Tout exporter</a>
                    <a href="index.php?r=stock_manager" class="admin-btn admin-btn-ghost btn-sm"><i class="fa fa-cubes"></i> Gestionnaire de stock</a>
                </div>
            </div>

            <form method="GET" action="" style="padding:1rem 1.25rem 0;">
                <input type="hidden" name="r" value="stock_historique">
                <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                    <div>
                        <label style="display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;color:var(--color-text-muted);margin-bottom:4px;">Du</label>
                        <input type="date" name="date_debut" value="<?php echo htmlspecialchars($histParams['date_debut']); ?>" class="admin-input" style="padding:.45rem .7rem;">
                    </div>
                    <div>
                        <label style="display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;color:var(--color-text-muted);margin-bottom:4px;">Au</label>
                        <input type="date" name="date_fin" value="<?php echo htmlspecialchars($histParams['date_fin']); ?>" class="admin-input" style="padding:.45rem .7rem;">
                    </div>
                    <div>
                        <label style="display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;color:var(--color-text-muted);margin-bottom:4px;">Produit</label>
                        <input type="text" name="produit" value="<?php echo htmlspecialchars($histParams['produit']); ?>" placeholder="Nom du produit…" class="admin-input" style="padding:.45rem .7rem;">
                    </div>
                    <div>
                        <label style="display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;color:var(--color-text-muted);margin-bottom:4px;">Source</label>
                        <select name="source" class="admin-input admin-select" style="padding:.45rem .7rem;">
                            <option value="">Toutes les sources</option>
                            <?php foreach ($smSourcesPresentes as $srcHist): ?>
                                <option value="<?php echo htmlspecialchars($srcHist); ?>" <?php echo ($histParams['source'] === $srcHist) ? 'selected' : ''; ?>><?php echo htmlspecialchars($smSourcesLabels[$srcHist] ?? str_replace('_', ' ', $srcHist)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;color:var(--color-text-muted);margin-bottom:4px;">Sens</label>
                        <select name="sens" class="admin-input admin-select" style="padding:.45rem .7rem;">
                            <option value="" <?php echo ($histParams['sens'] === '') ? 'selected' : ''; ?>>Tous</option>
                            <option value="entrees" <?php echo ($histParams['sens'] === 'entrees') ? 'selected' : ''; ?>>Entrées (+)</option>
                            <option value="sorties" <?php echo ($histParams['sens'] === 'sorties') ? 'selected' : ''; ?>>Sorties (−)</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;color:var(--color-text-muted);margin-bottom:4px;">Auteur</label>
                        <input type="text" name="auteur" value="<?php echo htmlspecialchars($histParams['auteur']); ?>" placeholder="Admin, client…" class="admin-input" style="padding:.45rem .7rem;">
                    </div>
                    <button type="submit" class="admin-btn admin-btn-primary"><i class="fa fa-search"></i> Filtrer</button>
                    <a href="index.php?r=stock_historique" class="admin-btn admin-btn-ghost">Réinitialiser</a>
                </div>
                <?php if ($histParams['produit_id'] > 0): ?>
                    <div style="margin-top:10px;font-size:.85rem;">Produit filtré : <strong><?php echo htmlspecialchars($produitFiltreNom !== '' ? $produitFiltreNom : ('#' . $histParams['produit_id'])); ?></strong>
                        <a href="<?php echo htmlspecialchars(histUrl(['produit_id' => ''])); ?>" style="color:#dc2626;text-decoration:underline;margin-left:6px;">retirer le filtre produit</a></div>
                <?php endif; ?>
            </form>

            <div style="display:flex;flex-wrap:wrap;gap:10px;padding:1rem 1.25rem 0;">
                <div style="border:1.5px solid var(--color-border);border-radius:12px;padding:10px 18px;background:var(--color-bg-secondary,rgba(0,0,0,.02));"><span style="color:var(--color-text-muted);font-size:.78rem;font-weight:600;">MOUVEMENTS</span> <strong style="font-size:1.1rem;margin-left:6px;"><?php echo $statsHist['nb']; ?></strong></div>
                <div style="border:1.5px solid #10B981;border-radius:12px;padding:10px 18px;background:#D1FAE5;"><span style="color:#065F46;font-size:.78rem;font-weight:600;">ENTRÉES</span> <strong style="font-size:1.1rem;margin-left:6px;color:#065F46;">+<?php echo $statsHist['entrees']; ?></strong></div>
                <div style="border:1.5px solid #EF4444;border-radius:12px;padding:10px 18px;background:#FEE2E2;"><span style="color:#991B1B;font-size:.78rem;font-weight:600;">SORTIES</span> <strong style="font-size:1.1rem;margin-left:6px;color:#991B1B;">−<?php echo $statsHist['sorties']; ?></strong></div>
            </div>

            <div class="admin-card-body">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr><th>Date</th><th>Produit</th><th>Variation</th><th>Stock</th><th>Delta</th><th>Source</th><th>Motif</th><th>Par</th></tr>
                        </thead>
                        <tbody>
                        <?php if ($resHist && mysqli_num_rows($resHist) > 0): while ($mouv = mysqli_fetch_assoc($resHist)): ?>
                            <tr>
                                <td style="white-space:nowrap;"><?php $tsHist = strtotime((string) $mouv['datecreation']); echo $tsHist ? date('d/m/Y H:i', $tsHist) : htmlspecialchars((string) $mouv['datecreation']); ?></td>
                                <td><a href="index.php?r=stock_manager&amp;produit=<?php echo intval($mouv['idproduit']); ?>" style="color:var(--color-primary);font-weight:600;text-decoration:none;" title="Voir dans le gestionnaire de stock"><?php echo htmlspecialchars($mouv['produit_titre'] ?? ('Produit #' . intval($mouv['idproduit']))); ?></a></td>
                                <td><?php echo htmlspecialchars($mouv['variation_label'] ?? '—'); ?></td>
                                <td style="white-space:nowrap;"><?php echo intval($mouv['ancienne_quantite']); ?> → <strong><?php echo intval($mouv['nouvelle_quantite']); ?></strong></td>
                                <td style="color:<?php echo ($mouv['delta'] > 0) ? '#059669' : (($mouv['delta'] < 0) ? '#dc2626' : '#64748b'); ?>;font-weight:700;"><?php echo ($mouv['delta'] > 0 ? '+' : '') . intval($mouv['delta']); ?></td>
                                <td><?php echo htmlspecialchars($smSourcesLabels[$mouv['source']] ?? str_replace('_', ' ', (string) $mouv['source'])); ?></td>
                                <td><?php echo htmlspecialchars($mouv['motif'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($mouv['auteur'] ?? ''); ?></td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--color-text-muted);">Aucun mouvement ne correspond à ces filtres.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($histTotalPages > 1): ?>
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;margin-top:1rem;">
                    <div style="font-size:.82rem;color:var(--color-text-muted);">Page <strong><?php echo $histPage; ?></strong> / <?php echo $histTotalPages; ?> — <?php echo $statsHist['nb']; ?> mouvement(s)</div>
                    <div style="display:flex;gap:4px;flex-wrap:wrap;">
                        <?php if ($histPage > 1): ?>
                            <a href="<?php echo htmlspecialchars(histUrl(['page' => 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">«</a>
                            <a href="<?php echo htmlspecialchars(histUrl(['page' => $histPage - 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">‹</a>
                        <?php endif; ?>
                        <?php for ($pHist = max(1, $histPage - 2); $pHist <= min($histTotalPages, $histPage + 2); $pHist++): ?>
                            <a href="<?php echo htmlspecialchars(histUrl(['page' => $pHist])); ?>" class="admin-btn btn-sm" style="<?php echo ($pHist === $histPage) ? 'background:var(--color-primary);color:#fff;border:none;' : 'background:transparent;color:var(--color-primary);border:1.5px solid var(--color-primary);'; ?>"><?php echo $pHist; ?></a>
                        <?php endfor; ?>
                        <?php if ($histPage < $histTotalPages): ?>
                            <a href="<?php echo htmlspecialchars(histUrl(['page' => $histPage + 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">›</a>
                            <a href="<?php echo htmlspecialchars(histUrl(['page' => $histTotalPages])); ?>" class="admin-btn admin-btn-ghost btn-sm">»</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
