<!-- Témoignages clients & avis WhatsApp -->
<?php
if (isset($_GET['action']) && $_GET['action'] === 'toggle') {
    temoignage_toggle($_GET['id'] ?? 0);
    echo '<script>window.location = "index.php?r=temoignages";</script>';
    exit;
}
if (isset($_GET['action']) && $_GET['action'] === 'archiver') {
    temoignage_archiver($_GET['id'] ?? 0);
    echo '<script>window.location = "index.php?r=temoignages";</script>';
    exit;
}
if (isset($_GET['action'], $_GET['field']) && $_GET['action'] === 'supp_image') {
    temoignage_supprimer_image($_GET['id'] ?? 0, $_GET['field']);
    echo '<script>window.location = "index.php?r=mtemoignage&id=' . intval($_GET['id'] ?? 0) . '";</script>';
    exit;
}

$stats = temoignage_stats();
$res_list = executeRequete("SELECT * FROM `temoignages` ORDER BY `etat` DESC, `ordre` ASC, `id` DESC");
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-body">
                <div class="row align-items-center mb-3">
                    <div class="col-md-6">
                        <h4 class="card-title mb-1">Témoignages & avis clients</h4>
                        <p class="text-muted mb-0" style="font-size:.8125rem;">
                            Seuls les avis <strong>actifs</strong> et <strong>avec consentement</strong> sont publiés sur la page d'accueil.
                        </p>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="index.php?r=ntemoignage" class="admin-btn admin-btn-primary">Ajouter un témoignage</a>
                    </div>
                </div>

                <div class="row mb-3">
                    <?php
                    $cards = [
                        ['Total', $stats['total'], '#6366f1'],
                        ['Publiés', $stats['publies'], '#16a34a'],
                        ['À consentir', $stats['attente_consentement'], '#f59e0b'],
                        ['WhatsApp', $stats['whatsapp'], '#25D366'],
                    ];
                    foreach ($cards as $card):
                    ?>
                    <div class="col-6 col-md-3 mb-2">
                        <div style="border:1px solid var(--color-border); border-radius:10px; padding:12px 16px; background:var(--color-bg);">
                            <div style="font-size:.75rem; text-transform:uppercase; letter-spacing:.06em; color:var(--color-text-muted);"><?php echo htmlspecialchars($card[0]); ?></div>
                            <div style="font-size:1.5rem; font-weight:800; color:<?php echo $card[2]; ?>;"><?php echo intval($card[1]); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Type</th>
                                <th>Note</th>
                                <th>Consentement</th>
                                <th>État</th>
                                <th>Ordre</th>
                                <th class="text-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($res_list && mysqli_num_rows($res_list) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($res_list)): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['nom']); ?></strong>
                                        <?php if ($row['ville'] !== ''): ?>
                                            <div class="text-muted" style="font-size:.78rem;"><?php echo htmlspecialchars($row['ville']); ?></div>
                                        <?php endif; ?>
                                        <div class="text-muted" style="font-size:.78rem; max-width:320px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                            <?php
                                            $excerpt = strip_tags($row['message']);
                                            $excerpt = function_exists('mb_substr') ? mb_substr($excerpt, 0, 80, 'UTF-8') : substr($excerpt, 0, 80);
                                            echo htmlspecialchars($excerpt);
                                            ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($row['type'] === 'whatsapp'): ?>
                                            <span style="display:inline-block; padding:2px 8px; border-radius:999px; background:#dcfce7; color:#166534; font-size:.75rem; font-weight:700;">WhatsApp</span>
                                        <?php else: ?>
                                            <span style="display:inline-block; padding:2px 8px; border-radius:999px; background:#e0e7ff; color:#3730a3; font-size:.75rem; font-weight:700;">Avis</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span style="color:#f59e0b; white-space:nowrap;"><?php echo str_repeat('★', intval($row['note'])) . str_repeat('☆', 5 - intval($row['note'])); ?></span></td>
                                    <td>
                                        <?php if ($row['consentement'] === '1'): ?>
                                            <span style="color:#16a34a; font-weight:700; font-size:.8rem;">Oui</span>
                                        <?php else: ?>
                                            <a href="index.php?r=mtemoignage&id=<?php echo intval($row['id']); ?>" style="color:#f59e0b; font-weight:700; font-size:.8rem; text-decoration:none;">À confirmer</a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['etat'] === '1'): ?>
                                            <span style="color:#16a34a; font-weight:700; font-size:.8rem;">Actif</span>
                                        <?php else: ?>
                                            <span style="color:#ef5350; font-weight:700; font-size:.8rem;">Inactif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo intval($row['ordre']); ?></td>
                                    <td class="text-nowrap">
                                        <a href="index.php?r=mtemoignage&id=<?php echo intval($row['id']); ?>" title="Modifier" style="margin-right:8px;"><i class="fa fa-pencil text-inverse"></i></a>
                                        <a href="index.php?r=temoignages&action=toggle&id=<?php echo intval($row['id']); ?>" title="<?php echo $row['etat'] === '1' ? 'Désactiver' : 'Activer'; ?>" style="margin-right:8px;">
                                            <i class="fa <?php echo $row['etat'] === '1' ? 'fa-eye-slash' : 'fa-eye'; ?> text-inverse"></i>
                                        </a>
                                        <a href="index.php?r=temoignages&action=archiver&id=<?php echo intval($row['id']); ?>" title="Archiver (réversible)" onclick="return confirm('Archiver cet avis ? Il restera en base mais ne sera plus publié.');">
                                            <i class="fa fa-archive text-inverse"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted" style="padding:2rem;">
                                    Aucun témoignage pour le moment. Ajoutez votre premier avis client pour alimenter la page d'accueil.
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top:1.25rem; padding:12px 16px; border-radius:10px; background:color-mix(in srgb, #f59e0b 10%, transparent); border:1px solid color-mix(in srgb, #f59e0b 25%, transparent); font-size:.8125rem;">
                    <strong>Bonnes pratiques :</strong> n'affichez que des avis réellement reçus, avec l'accord du client. Pour une capture WhatsApp, masquez le numéro de téléphone et les données personnelles avant l'upload.
                </div>
            </div>
        </div>
    </div>
</div>
