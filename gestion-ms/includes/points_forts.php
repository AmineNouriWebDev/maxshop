<?php if (isset($_GET['action']) && $_GET['action'] == 'supp') {
    supprimerPointFort($_GET['id']);
    ?>
    <script language="javascript">window.location = 'index.php?r=points_forts';</script>
<?php } ?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" /></svg>
                    Points forts
                </div>
                <div class="admin-card-actions">
                    <a href="index.php?r=npointfort" class="admin-btn admin-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Nouvel élément
                    </a>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width:64px;">Visuel</th>
                                <th>Titre</th>
                                <th>Ordre</th>
                                <th>État</th>
                                <th>Créée par / Date</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $requete = 'SELECT * FROM `points_forts` ORDER BY `ordre` ASC, `id` ASC';
                        $resultat = executeRequete($requete);
                        $num = ($resultat) ? mysqli_num_rows($resultat) : 0;
                        if ($num > 0) {
                            while ($data = mysqli_fetch_array($resultat)) {
                                $photoPf = trim((string) ($data['photo'] ?? ''));
                                ?>
                            <tr>
                                <td>
                                    <?php if ($photoPf !== '' && strpos($photoPf, '.') !== false): ?>
                                        <img src="../media/points_forts/<?php echo htmlspecialchars($photoPf, ENT_QUOTES, 'UTF-8'); ?>" alt="" style="width:38px;height:38px;object-fit:cover;border-radius:10px;border:1px solid var(--color-border);">
                                    <?php elseif ($photoPf !== ''): ?>
                                        <span style="display:inline-flex;width:38px;height:38px;border-radius:10px;background:rgba(90,49,244,.10);color:var(--color-primary);align-items:center;justify-content:center;font-size:1rem;"><i class="<?php echo htmlspecialchars($photoPf, ENT_QUOTES, 'UTF-8'); ?>"></i></span>
                                    <?php else: ?>
                                        <span style="display:inline-flex;width:38px;height:38px;border-radius:10px;background:var(--color-bg-secondary);color:var(--color-text-muted);align-items:center;justify-content:center;"><i class="fa fa-star-o"></i></span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-weight:600;"><?php echo afficheChamp($data['titre']); ?></td>
                                <td><?php echo intval($data['ordre']); ?></td>
                                <td>
                                    <?php if ((string) ($data['etat'] ?? '1') === '1'): ?>
                                        <span style="display:inline-block;background:#d1fae5;color:#065f46;border-radius:999px;padding:2px 10px;font-size:.72rem;font-weight:700;">Actif</span>
                                    <?php else: ?>
                                        <span style="display:inline-block;background:#fee2e2;color:#991b1b;border-radius:999px;padding:2px 10px;font-size:.72rem;font-weight:700;">Inactif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="text-sm font-medium text-gray-700"><?php echo auteur_name($data['auteur']); ?></span><br>
                                    <span class="text-xs text-gray-500"><?php echo timestampTDtodate($data['datecreation']); ?></span>
                                </td>
                                <td class="text-right" style="white-space:nowrap;">
                                    <a href="index.php?r=mpointfort&amp;id=<?php echo intval($data['id']); ?>" class="p-1 text-blue-600 hover:text-blue-900 transition-colors" title="Modifier"><i class="fa fa-pencil"></i></a>
                                    <a href="javascript:void(0);" onclick="confirmGlobalDelete('index.php?r=points_forts&amp;id=<?php echo intval($data['id']); ?>&amp;action=supp')" class="p-1 text-red-600 hover:text-red-900 transition-colors" title="Supprimer"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php }
                        } else { ?>
                            <tr><td colspan="6" class="p-8 text-center text-gray-400">Aucun point fort pour le moment.</td></tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
