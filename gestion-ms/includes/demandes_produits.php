<?php
if (isset($_GET['action']) && $_GET['action'] == 'supp') {
    $id = intval($_GET['id']);
    executeRequete("DELETE FROM `demandes_produits` WHERE id='$id'");
    ?>
    <script language="javascript">window.location = 'index.php?r=demandes_produits';</script>
    <?php
}

if (isset($_GET['action']) && $_GET['action'] == 'traite') {
    $id = intval($_GET['id']);
    executeRequete("UPDATE `demandes_produits` SET traite='1' WHERE id='$id'");
    ?>
    <script language="javascript">window.location = 'index.php?r=demandes_produits';</script>
    <?php
}

$filtreDemande = $_GET['filtre'] ?? 'all';
$rechercheDemande = trim($_GET['search'] ?? '');
$whereDemande = ['1'];
if ($filtreDemande === 'nouvelles') {
    $whereDemande[] = "`traite` = 0";
} elseif ($filtreDemande === 'traitees') {
    $whereDemande[] = "`traite` = 1";
}
if ($rechercheDemande !== '') {
    $sDemande = mysqli_real_escape_string($connexion, $rechercheDemande);
    $whereDemande[] = "(`recherche` LIKE '%$sDemande%' OR `nom_client` LIKE '%$sDemande%' OR `telephone` LIKE '%$sDemande%')";
}
$whereDemandeSql = implode(' AND ', $whereDemande);

$resNbNouvelles = executeRequete("SELECT COUNT(*) AS nb FROM `demandes_produits` WHERE `traite` = 0");
$nbNouvelles = ($resNbNouvelles && ($rowNbNouvelles = mysqli_fetch_assoc($resNbNouvelles))) ? intval($rowNbNouvelles['nb']) : 0;
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header" style="flex-wrap:wrap;gap:.75rem;">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);"><path fill-rule="evenodd" d="M2.25 6.75A2.25 2.25 0 014.5 4.5h15a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H4.5A2.25 2.25 0 012.25 18V6.75zm1.5 0v2.25h16.5V6.75a.75.75 0 00-.75-.75H4.5a.75.75 0 00-.75.75zm16.5 3.75H3.75v7.5c0 .414.336.75.75.75h15a.75.75 0 00.75-.75v-7.5z" clip-rule="evenodd"/></svg>
                    Demandes de produits
                    <?php if ($nbNouvelles > 0): ?>
                        <span style="display:inline-block;background:#fee2e2;color:#dc2626;border-radius:999px;padding:2px 10px;font-size:.72rem;font-weight:700;margin-left:8px;"><?php echo $nbNouvelles; ?> nouvelle(s)</span>
                    <?php endif; ?>
                </div>
                <form method="GET" action="" style="display:flex;gap:.5rem;align-items:center;flex:1;max-width:340px;">
                    <input type="hidden" name="r" value="demandes_produits">
                    <input type="hidden" name="filtre" value="<?php echo htmlspecialchars($filtreDemande); ?>">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($rechercheDemande); ?>" placeholder="🔍 Produit, téléphone…" class="admin-input" style="flex:1;">
                    <button type="submit" class="admin-btn admin-btn-primary" style="white-space:nowrap;">Rechercher</button>
                    <?php if ($rechercheDemande !== ''): ?><a href="index.php?r=demandes_produits&amp;filtre=<?php echo urlencode($filtreDemande); ?>" class="admin-btn admin-btn-ghost" title="Effacer">✕</a><?php endif; ?>
                </form>
            </div>

            <div style="padding:.75rem 1.25rem;display:flex;gap:.6rem;flex-wrap:wrap;border-bottom:1px solid var(--color-border);">
                <a href="index.php?r=demandes_produits&amp;filtre=all<?php echo $rechercheDemande !== '' ? '&amp;search=' . urlencode($rechercheDemande) : ''; ?>" class="admin-btn btn-sm" style="<?php echo ($filtreDemande === 'all') ? 'background:var(--color-primary);color:#fff;border:none;' : 'background:transparent;color:var(--color-primary);border:1.5px solid var(--color-primary);'; ?>">Tous</a>
                <a href="index.php?r=demandes_produits&amp;filtre=nouvelles<?php echo $rechercheDemande !== '' ? '&amp;search=' . urlencode($rechercheDemande) : ''; ?>" class="admin-btn btn-sm" style="<?php echo ($filtreDemande === 'nouvelles') ? 'background:#ef4444;color:#fff;border:none;' : 'background:transparent;color:#ef4444;border:1.5px solid #ef4444;'; ?>">🔴 Nouvelles (<?php echo $nbNouvelles; ?>)</a>
                <a href="index.php?r=demandes_produits&amp;filtre=traitees<?php echo $rechercheDemande !== '' ? '&amp;search=' . urlencode($rechercheDemande) : ''; ?>" class="admin-btn btn-sm" style="<?php echo ($filtreDemande === 'traitees') ? 'background:#10b981;color:#fff;border:none;' : 'background:transparent;color:#059669;border:1.5px solid #10b981;'; ?>">Traitées</a>
            </div>

            <div class="admin-card-body">
                <p style="font-size:0.8125rem;color:var(--color-text-muted);margin:0 0 1rem;">
                    Demandes envoyées par les clients depuis la recherche du site, lorsqu’aucun produit ne correspond à leur recherche.
                </p>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Recherche initiale</th>
                                <th>Produit souhaité</th>
                                <th>Téléphone</th>
                                <th>État</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $requete = "SELECT * FROM `demandes_produits` WHERE $whereDemandeSql ORDER BY `id` DESC";
                        $resultat = executeRequete($requete);
                        $num = ($resultat) ? mysqli_num_rows($resultat) : 0;
                        if ($num > 0) {
                            while ($data = mysqli_fetch_array($resultat)) {
                                $estNouvelle = ((string) $data['traite'] === '0');
                                $tsDemande = strtotime((string) $data['date_demande']);
                                ?>
                            <tr<?php echo ($estNouvelle) ? ' style="background:rgba(239,68,68,.04);"' : ''; ?>>
                                <td style="white-space:nowrap;"><?php echo ($tsDemande) ? date('d/m/Y H:i', $tsDemande) : afficheChamp($data['date_demande']); ?></td>
                                <td style="color:var(--color-text-muted);"><?php echo afficheChamp($data['recherche']) !== '' ? afficheChamp($data['recherche']) : '—'; ?></td>
                                <td style="font-weight:<?php echo ($estNouvelle) ? '700' : '500'; ?>;"><?php echo afficheChamp($data['nom_client']); ?></td>
                                <td>
                                    <?php if (afficheChamp($data['telephone']) !== ''): ?>
                                        <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', (string) $data['telephone'])); ?>" style="color:var(--color-primary);text-decoration:none;font-weight:600;"><?php echo afficheChamp($data['telephone']); ?></a>
                                    <?php else: ?>—<?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($estNouvelle): ?>
                                        <span style="display:inline-flex;align-items:center;gap:5px;background:#fee2e2;color:#dc2626;border-radius:999px;padding:3px 10px;font-size:.72rem;font-weight:700;"><span style="width:7px;height:7px;border-radius:50%;background:#dc2626;display:inline-block;"></span>Nouveau</span>
                                    <?php else: ?>
                                        <span style="display:inline-flex;align-items:center;gap:5px;background:#d1fae5;color:#065f46;border-radius:999px;padding:3px 10px;font-size:.72rem;font-weight:700;"><i class="fa fa-check" style="font-size:.65rem;"></i>Traité</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right" style="white-space:nowrap;">
                                    <?php if ($estNouvelle): ?>
                                        <a href="index.php?r=demandes_produits&amp;id=<?php echo intval($data['id']); ?>&amp;action=traite" class="admin-btn btn-sm" style="background:#10b981;color:#fff;border:none;" title="Marquer comme traité"><i class="fa fa-check"></i> Traité</a>
                                    <?php endif; ?>
                                    <a href="javascript:void(0);" onclick="confirmGlobalDelete('index.php?r=demandes_produits&amp;id=<?php echo intval($data['id']); ?>&amp;action=supp')" class="admin-btn admin-btn-ghost btn-sm" style="color:#dc2626;" title="Supprimer"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-400">Aucune demande trouvée.</td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
