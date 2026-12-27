<?php if (isset($_GET['action']) && $_GET['action'] == 'supp') {
    supprimerCaracteristiques($_GET['id']);
    ?>
    <script language="javascript">window.location = 'index.php?r=caracteristiques';</script>
<?php } ?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);">
                        <path fill-rule="evenodd" d="M3 5.25a.75.75 0 01.75-.75h16.5a.75.75 0 01.75.75v13.5a.75.75 0 01-.75.75H3.75a.75.75 0 01-.75-.75V5.25zM8.25 9a.75.75 0 00-.75.75v4.5c0 .414.336.75.75.75h1.5a.75.75 0 00.75-.75v-4.5a.75.75 0 00-.75-.75H8.25zm5.25 0a.75.75 0 00-.75.75v4.5c0 .414.336.75.75.75h1.5a.75.75 0 00.75-.75v-4.5a.75.75 0 00-.75-.75h-1.5z" clip-rule="evenodd" />
                    </svg>
                    Caractéristiques
                </div>
                <div class="admin-card-actions">
                    <a href="index.php?r=ncaracteristiques" class="admin-btn admin-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Nouvelle caractéristique
                    </a>
                </div>
            </div>
            <div class="admin-card-body">
                <p style="font-size:0.8125rem;color:var(--color-text-muted);margin:0 0 1rem;">
                    Chaque caractéristique doit être affectée à au moins une catégorie : elle ne sera proposée que pour les produits de ces catégories (et de leurs sous-catégories).
                </p>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Caractéristique</th>
                                <th>Catégories concernées</th>
                                <th>Valeurs</th>
                                <th>Créée par / Date</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $requete = 'SELECT * FROM `caracteristiques` ORDER BY `ordre` ASC, `titre` ASC';
                        $resultat = executeRequete($requete);
                        $hasCcTable = false;
                        if (!empty($GLOBALS['connexion'])) {
                            $chkCcList = mysqli_query($GLOBALS['connexion'], "SHOW TABLES LIKE 'caracteristiques_categories'");
                            $hasCcTable = ($chkCcList && mysqli_num_rows($chkCcList) > 0);
                        }
                        if ($resultat && mysqli_num_rows($resultat) > 0) {
                            while ($data = mysqli_fetch_array($resultat)) {
                                $idCarac = intval($data['id']);
                                $catsCarac = [];
                                if ($hasCcTable) {
                                    $resCatsCarac = mysqli_query($GLOBALS['connexion'], "SELECT cb.titre FROM caracteristiques_categories cc JOIN categories_blog cb ON cb.id = cc.idcategorie WHERE cc.idcaracteristique = $idCarac ORDER BY cb.ordre ASC, cb.titre ASC");
                                    if ($resCatsCarac) {
                                        while ($rowCatsCarac = mysqli_fetch_assoc($resCatsCarac)) {
                                            $catsCarac[] = trim((string) $rowCatsCarac['titre']);
                                        }
                                    }
                                }
                                $nbValeurs = 0;
                                $resNbVal = mysqli_query($GLOBALS['connexion'], "SELECT COUNT(*) AS nb FROM valeur_caracteristique WHERE idcarac = $idCarac");
                                if ($resNbVal && ($rowNbVal = mysqli_fetch_assoc($resNbVal))) {
                                    $nbValeurs = intval($rowNbVal['nb']);
                                }
                                $activeCarac = ((string) $data['etat'] === '1');
                                ?>
                            <tr data-carac-row="<?php echo $idCarac; ?>"<?php echo (!$activeCarac) ? ' style="opacity:.55;"' : ''; ?>>
                                <td class="font-medium" style="font-weight:600;">
                                    <?php echo afficheChamp($data['titre']); ?>
                                    <span class="carac-hidden-badge" style="font-size:0.7rem;color:var(--color-text-muted);display:<?php echo (!$activeCarac) ? 'inline' : 'none'; ?>;">(inactive)</span>
                                </td>
                                <td>
                                    <?php if (!empty($catsCarac)): ?>
                                        <?php foreach ($catsCarac as $nomCatCarac): ?>
                                            <span style="display:inline-block;background:rgba(90,49,244,.10);color:var(--color-primary);border:1px solid rgba(90,49,244,.25);border-radius:999px;padding:2px 9px;font-size:.72rem;font-weight:600;margin:1px 2px;"><?php echo htmlspecialchars($nomCatCarac, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span style="color:#dc2626;font-weight:600;font-size:.82rem;">⚠️ Non assignée</span>
                                    <?php endif; ?>
                                </td>
                                <td><span style="display:inline-block;background:var(--color-bg-secondary);border:1px solid var(--color-border);border-radius:999px;padding:2px 10px;font-size:.75rem;font-weight:600;"><?php echo $nbValeurs; ?></span></td>
                                <td>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-gray-700"><?php echo auteur_name($data['auteur']); ?></span>
                                        <span class="text-xs text-gray-500"><?php echo timestampTDtodate($data['datecreation']); ?></span>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <div class="action-buttons">
                                        <button type="button" class="p-1 hover:text-blue-900 transition-colors carac-eye-btn" style="color:<?php echo ($activeCarac) ? '#059669' : '#9CA3AF'; ?>;" data-eye-for="<?php echo $idCarac; ?>" data-visible="<?php echo ($activeCarac) ? '1' : '0'; ?>" onclick="toggleCaracteristiqueVisibility(<?php echo $idCarac; ?>, this)" title="<?php echo ($activeCarac) ? 'Désactiver la caractéristique' : 'Activer la caractéristique'; ?>"><i class="fa <?php echo ($activeCarac) ? 'fa-eye' : 'fa-eye-slash'; ?>"></i></button>
                                        <a href="index.php?r=mcaracteristiques&id=<?php echo $idCarac; ?>" class="p-1 text-blue-600 hover:text-blue-900 transition-colors" title="Modifier">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 0-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 0 7.5 4.75Z" /></svg>
                                        </a>
                                        <a href="index.php?r=valeurcaracteristiques&id=<?php echo $idCarac; ?>&action=add" class="p-1 text-blue-600 hover:text-blue-900 transition-colors" title="Gérer les valeurs">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125H5.625a1.125 1.125 0 0 1-1.125-1.125V5.625c0-.621.504-1.125 1.125-1.125Z" /></svg>
                                        </a>
                                        <a href="javascript:void(0);" onclick="confirmGlobalDelete('index.php?r=caracteristiques&id=<?php echo $idCarac; ?>&action=supp')" class="p-1 text-red-600 hover:text-red-900 transition-colors" title="Supprimer">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.961 4.59a.75.75 0 0 1-.12 1.045l-4.776 2.863a.75.75 0 0 1-.77 0l-4.776-2.863a.75.75 0 0 1-.12-1.045l.956-1.916a.75.75 0 0 1 .672-.414h9.04c.297 0 .573.164.71.43l.956 1.915Z" /></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-400">Aucune caractéristique trouvée.</td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function toggleCaracteristiqueVisibility(id, btn) {
    var visible = btn.getAttribute('data-visible') === '1';
    var newStatus = visible ? '0' : '1';
    btn.disabled = true;
    jQuery.ajax({
        url: 'ajax_toggle_caracteristique_status.php',
        method: 'POST',
        data: { id: id, status: newStatus },
        dataType: 'json',
        success: function (res) {
            btn.disabled = false;
            if (res && res.status === 'success') {
                btn.setAttribute('data-visible', newStatus);
                var icon = btn.querySelector('i');
                if (icon) { icon.className = 'fa ' + (newStatus === '1' ? 'fa-eye' : 'fa-eye-slash'); }
                btn.style.color = newStatus === '1' ? '#059669' : '#9CA3AF';
                btn.title = newStatus === '1' ? 'Désactiver la caractéristique' : 'Activer la caractéristique';
                var row = btn.closest('tr');
                if (row) {
                    row.style.opacity = newStatus === '1' ? '' : '.55';
                    var badge = row.querySelector('.carac-hidden-badge');
                    if (badge) { badge.style.display = newStatus === '1' ? 'none' : 'inline'; }
                }
                if (typeof showToast === 'function') {
                    showToast(newStatus === '1' ? 'Caractéristique activée.' : 'Caractéristique désactivée.', 'success');
                }
            } else if (typeof showToast === 'function') {
                showToast(res && res.message ? res.message : 'Erreur lors du changement d’état.', 'error');
            }
        },
        error: function () {
            btn.disabled = false;
            if (typeof showToast === 'function') { showToast('Erreur réseau lors du changement d’état.', 'error'); }
        }
    });
}
</script>
