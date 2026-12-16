<?php
if (isset($_GET['action']) && $_GET['action'] == 'supp') {
    supprimerRecherche(intval($_GET['id']));
    ?>
    <script language="javascript">window.location = 'index.php?r=recherches';</script>
    <?php
}

$searchRech = trim($_GET['search'] ?? '');
$whereRech = '1';
if ($searchRech !== '') {
    $sRech = mysqli_real_escape_string($connexion, $searchRech);
    $whereRech = "`ville/commune` LIKE '%$sRech%'";
}
$resNbRech = mysqli_query($connexion, "SELECT COUNT(*) AS nb FROM recherches WHERE $whereRech");
$nbRech = ($resNbRech && ($rowNbRech = mysqli_fetch_assoc($resNbRech))) ? intval($rowNbRech['nb']) : 0;

$rechPage = max(1, intval($_GET['page'] ?? 1));
$rechPerPage = 25;
$rechTotalPages = max(1, (int) ceil($nbRech / $rechPerPage));
$rechPage = min($rechPage, $rechTotalPages);
$rechOffset = ($rechPage - 1) * $rechPerPage;
$resultat = mysqli_query($connexion, "SELECT * FROM recherches WHERE $whereRech ORDER BY id DESC LIMIT $rechPerPage OFFSET $rechOffset");

function rechUrl($extra = [])
{
    $base = array_merge(['r' => 'recherches'], array_filter($_GET, function ($k) { return $k !== 'r' && $k !== 'page'; }, ARRAY_FILTER_USE_KEY), $extra);
    return 'index.php?' . http_build_query(array_filter($base, function ($v) { return $v !== '' && $v !== null; }));
}
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header" style="flex-wrap:wrap;gap:.75rem;">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    Dernières recherches <span style="color:var(--color-primary);font-size:.95rem;">— <?php echo $nbRech; ?> résultat(s)</span>
                </div>
                <form method="GET" action="" style="display:flex;gap:.5rem;align-items:center;flex:1;max-width:340px;">
                    <input type="hidden" name="r" value="recherches">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($searchRech, ENT_QUOTES, 'UTF-8'); ?>" placeholder="🔍 Rechercher un terme…" class="admin-input" style="flex:1;">
                    <button type="submit" class="admin-btn admin-btn-primary" style="white-space:nowrap;">Rechercher</button>
                    <?php if ($searchRech !== ''): ?><a href="index.php?r=recherches" class="admin-btn admin-btn-ghost" title="Effacer">✕</a><?php endif; ?>
                </form>
            </div>
            <div class="admin-card-body">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Recherche</th>
                                <th>Date</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($resultat && mysqli_num_rows($resultat) > 0): while ($data = mysqli_fetch_array($resultat)) { ?>
                            <tr>
                                <td style="font-weight:600;"><?php echo afficheChamp($data['ville/commune']); ?></td>
                                <td><?php echo timestamptodate(afficheChamp($data['date'])); ?></td>
                                <td class="text-right" style="white-space:nowrap;">
                                    <a href="javascript:void(0);" onclick="confirmGlobalDelete('index.php?r=recherches&amp;id=<?php echo intval($data['id']); ?>&amp;action=supp')" class="p-1 text-red-600 hover:text-red-900 transition-colors" title="Supprimer"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php } else: ?>
                            <tr><td colspan="3" class="p-8 text-center text-gray-400">Aucune recherche enregistrée pour le moment.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($rechTotalPages > 1): ?>
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;margin-top:1rem;">
                    <div style="font-size:.82rem;color:var(--color-text-muted);">Page <strong><?php echo $rechPage; ?></strong> / <?php echo $rechTotalPages; ?></div>
                    <div style="display:flex;gap:4px;flex-wrap:wrap;">
                        <?php if ($rechPage > 1): ?>
                            <a href="<?php echo htmlspecialchars(rechUrl(['page' => 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">«</a>
                            <a href="<?php echo htmlspecialchars(rechUrl(['page' => $rechPage - 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">‹</a>
                        <?php endif; ?>
                        <?php for ($pRech = max(1, $rechPage - 2); $pRech <= min($rechTotalPages, $rechPage + 2); $pRech++): ?>
                            <a href="<?php echo htmlspecialchars(rechUrl(['page' => $pRech])); ?>" class="admin-btn btn-sm" style="<?php echo ($pRech === $rechPage) ? 'background:var(--color-primary);color:#fff;border:none;' : 'background:transparent;color:var(--color-primary);border:1.5px solid var(--color-primary);'; ?>"><?php echo $pRech; ?></a>
                        <?php endfor; ?>
                        <?php if ($rechPage < $rechTotalPages): ?>
                            <a href="<?php echo htmlspecialchars(rechUrl(['page' => $rechPage + 1])); ?>" class="admin-btn admin-btn-ghost btn-sm">›</a>
                            <a href="<?php echo htmlspecialchars(rechUrl(['page' => $rechTotalPages])); ?>" class="admin-btn admin-btn-ghost btn-sm">»</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
