<?php
// ─── Pages introuvables : URLs les plus demandées en 404, regroupées ──────────
if (isset($_GET['action']) && $_GET['action'] == 'supp') {
    executeRequete("DELETE FROM `pages_introuvables` WHERE `id` = " . intval($_GET['id'] ?? 0));
    ?>
    <script language="javascript">window.location = 'index.php?r=pagesIntrouvables';</script>
    <?php
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'supp_url') {
    $urlSupp = mysqli_real_escape_string($connexion, (string) ($_GET['url'] ?? ''));
    if ($urlSupp !== '') {
        executeRequete("DELETE FROM `pages_introuvables` WHERE `url_page` = '$urlSupp'");
    }
    ?>
    <script language="javascript">window.location = 'index.php?r=pagesIntrouvables';</script>
    <?php
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'purge') {
    executeRequete("DELETE FROM `pages_introuvables`");
    ?>
    <script language="javascript">window.location = 'index.php?r=pagesIntrouvables';</script>
    <?php
    exit;
}

$searchIntrouv = trim($_GET['search'] ?? '');
$whereIntrouv = '1';
if ($searchIntrouv !== '') {
    $sIntrouv = mysqli_real_escape_string($connexion, $searchIntrouv);
    $whereIntrouv = "`url_page` LIKE '%$sIntrouv%'";
}

// Statistiques
$nbTotalIntrouv = 0; $nbUniquesIntrouv = 0; $nbAujourdhuiIntrouv = 0;
$resStatsIntrouv = mysqli_query($connexion, "SELECT COUNT(*) AS total, COUNT(DISTINCT url_page) AS uniques FROM pages_introuvables");
if ($resStatsIntrouv && ($rowStatsIntrouv = mysqli_fetch_assoc($resStatsIntrouv))) {
    $nbTotalIntrouv = intval($rowStatsIntrouv['total']);
    $nbUniquesIntrouv = intval($rowStatsIntrouv['uniques']);
}
$debutJourIntrouv = strtotime(date('Y-m-d 00:00:00'));
$finJourIntrouv = $debutJourIntrouv + 86400;
$resAujIntrouv = mysqli_query($connexion, "SELECT COUNT(*) AS nb FROM pages_introuvables WHERE CAST(`date` AS UNSIGNED) BETWEEN $debutJourIntrouv AND $finJourIntrouv");
if ($resAujIntrouv && ($rowAujIntrouv = mysqli_fetch_assoc($resAujIntrouv))) {
    $nbAujourdhuiIntrouv = intval($rowAujIntrouv['nb']);
}

// Total des URLs distinctes filtrées (pour la pagination)
$resNbUniques = mysqli_query($connexion, "SELECT COUNT(*) AS nb FROM (SELECT url_page FROM pages_introuvables WHERE $whereIntrouv GROUP BY url_page) AS u");
$nbUniquesFilt = ($resNbUniques && ($rowNbUniques = mysqli_fetch_assoc($resNbUniques))) ? intval($rowNbUniques['nb']) : 0;

$introuvPage = max(1, intval($_GET['page'] ?? 1));
$introuvPerPage = 25;
$introuvTotalPages = max(1, (int) ceil($nbUniquesFilt / $introuvPerPage));
$introuvPage = min($introuvPage, $introuvTotalPages);
$introuvOffset = ($introuvPage - 1) * $introuvPerPage;

$resIntrouv = mysqli_query($connexion, "SELECT url_page, COUNT(*) AS nb_occurrences, MAX(id) AS last_id, MAX(CAST(`date` AS UNSIGNED)) AS last_ts FROM pages_introuvables WHERE $whereIntrouv GROUP BY url_page ORDER BY last_id DESC LIMIT $introuvPerPage OFFSET $introuvOffset");

function introuvUrl($extra = [])
{
    $base = array_merge(['r' => 'pagesIntrouvables'], array_filter($_GET, function ($k) { return $k !== 'r' && $k !== 'page'; }, ARRAY_FILTER_USE_KEY), $extra);
    return 'index.php?' . http_build_query(array_filter($base, function ($v) { return $v !== '' && $v !== null; }));
}
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header" style="flex-wrap:wrap;gap:.75rem;">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                    Liens introuvables (404)
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <form method="GET" action="" style="display:flex;gap:.5rem;align-items:center;">
                        <input type="hidden" name="r" value="pagesIntrouvables">
                        <input type="text" name="search" value="<?php echo htmlspecialchars($searchIntrouv, ENT_QUOTES, 'UTF-8'); ?>" placeholder="🔍 Filtrer une URL…" class="admin-input" style="min-width:210px;">
                        <button type="submit" class="admin-btn admin-btn-primary btn-sm" style="white-space:nowrap;">Filtrer</button>
                        <?php if ($searchIntrouv !== ''): ?><a href="index.php?r=pagesIntrouvables" class="admin-btn admin-btn-ghost btn-sm" title="Effacer">✕</a><?php endif; ?>
                    </form>
                    <?php if ($nbTotalIntrouv > 0): ?>
                        <button type="button" class="admin-btn btn-sm" style="background:#fee2e2;color:#dc2626;border:1.5px solid #fecaca;" onclick="confirmGlobalDelete('index.php?r=pagesIntrouvables&amp;action=purge')"><i class="fa fa-trash"></i> Tout purger</button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="admin-card-body">
                <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:1rem;">
                    <div style="border:1.5px solid var(--color-border);border-radius:12px;padding:10px 18px;background:var(--color-bg-secondary,rgba(0,0,0,.02));"><span style="color:var(--color-text-muted);font-size:.78rem;font-weight:600;">VISITES 404</span> <strong style="font-size:1.1rem;margin-left:6px;"><?php echo number_format($nbTotalIntrouv); ?></strong></div>
                    <div style="border:1.5px solid var(--color-primary);border-radius:12px;padding:10px 18px;background:rgba(90,49,244,.07);"><span style="color:var(--color-primary);font-size:.78rem;font-weight:600;">URLS UNIQUES</span> <strong style="font-size:1.1rem;margin-left:6px;color:var(--color-primary);"><?php echo number_format($nbUniquesIntrouv); ?></strong></div>
                    <div style="border:1.5px solid #EF4444;border-radius:12px;padding:10px 18px;background:#FEE2E2;"><span style="color:#991B1B;font-size:.78rem;font-weight:600;">AUJOURD’HUI</span> <strong style="font-size:1.1rem;margin-left:6px;color:#991B1B;"><?php echo $nbAujourdhuiIntrouv; ?></strong></div>
                </div>
                <p style="font-size:0.8125rem;color:var(--color-text-muted);margin:0 0 1rem;">
                    Chaque ligne = une adresse demandée mais introuvable, regroupée par URL avec son nombre d’occurrences. Créez une redirection ou la page correspondante pour les URLs les plus visitées, ou supprimez-les.
                </p>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>URL introuvable</th>
                                <th>Occurrences</th>
                                <th>Dernière vue</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($resIntrouv && mysqli_num_rows($resIntrouv) > 0): while ($data = mysqli_fetch_assoc($resIntrouv)):
                            $urlIntrouv = (string) $data['url_page'];
                            $urlOuvrable = (preg_match('#^https?://#i', $urlIntrouv) || strpos($urlIntrouv, '/') === 0);
                            $lastTsIntrouv = intval($data['last_ts'] ?? 0);
                            ?>
                            <tr>
                                <td style="font-family:monospace;font-size:.82rem;word-break:break-all;"><?php echo htmlspecialchars($urlIntrouv); ?></td>
                                <td><span style="display:inline-block;background:<?php echo ($data['nb_occurrences'] >= 50) ? '#fee2e2;color:#991b1b' : 'rgba(90,49,244,.10);color:var(--color-primary)'; ?>;border-radius:999px;padding:2px 10px;font-size:.75rem;font-weight:700;"><?php echo number_format(intval($data['nb_occurrences'])); ?></span></td>
                                <td style="white-space:nowrap;"><?php echo $lastTsIntrouv > 100000000 ? date('d/m/Y H:i', $lastTsIntrouv) : '—'; ?></td>
                                <td class="text-right" style="white-space:nowrap;">
                                    <?php if ($urlOuvrable): ?>
                                        <a href="<?php echo htmlspecialchars($urlIntrouv, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="admin-btn admin-btn-ghost btn-sm" title="Ouvrir l’URL"><i class="fa fa-external-link"></i></a>
                                    <?php endif; ?>
                                    <a href="javascript:void(0);" onclick="confirmGlobalDelete('index.php?r=pagesIntrouvables&amp;action=supp_url&amp;url=<?php echo urlencode($urlIntrouv); ?>')" class="admin-btn admin-btn-ghost btn-sm" style="color:#dc2626;" title="Supprimer toutes les occurrences de cette URL"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="4" class="p-8 text-center text-gray-400">Aucune page introuvable enregistrée 🎉</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($introuvTotalPages > 1): ?>
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;margin-top:1rem;">
                    <div style="font-size:.82rem;color:var(--color-text-muted);">Page <strong><?php echo $introuvPage; ?></strong> / <?php echo $introuvTotalPages; ?> — <?php echo number_format($nbUniquesFilt); ?> URL(s)</div>
                    <div style="display:flex;gap:4px;flex-wrap:wrap;">
                        <?php if ($introuvPage > 1): ?>
                            <a href="<?php echo htmlspecialchars(introuvUrl(['page' => 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">«</a>
                            <a href="<?php echo htmlspecialchars(introuvUrl(['page' => $introuvPage - 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">‹</a>
                        <?php endif; ?>
                        <?php for ($pIntrouv = max(1, $introuvPage - 2); $pIntrouv <= min($introuvTotalPages, $introuvPage + 2); $pIntrouv++): ?>
                            <a href="<?php echo htmlspecialchars(introuvUrl(['page' => $pIntrouv])); ?>" class="admin-btn btn-sm" style="<?php echo ($pIntrouv === $introuvPage) ? 'background:var(--color-primary);color:#fff;border:none;' : 'background:transparent;color:var(--color-primary);border:1.5px solid var(--color-primary);'; ?>"><?php echo $pIntrouv; ?></a>
                        <?php endfor; ?>
                        <?php if ($introuvPage < $introuvTotalPages): ?>
                            <a href="<?php echo htmlspecialchars(introuvUrl(['page' => $introuvPage + 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">›</a>
                            <a href="<?php echo htmlspecialchars(introuvUrl(['page' => $introuvTotalPages])); ?>" class="admin-btn admin-btn-ghost btn-sm">»</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
