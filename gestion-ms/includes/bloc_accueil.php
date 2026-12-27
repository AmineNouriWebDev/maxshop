<!-- ============================================================== -->
                <!-- Start Page Content -->
             <!-- ============================================================== -->
                <!-- Row -->
    <?php
    if (function_exists('bloc_ensure_diagnostic_section')) {
        bloc_ensure_diagnostic_section();
    }
    if (isset($_GET['action']) && $_GET['action'] == 'supp') {
        supprimerBloc(intval($_GET['id'] ?? 0));
        ?>
        <script language="javascript">
            window.location = 'index.php?r=bloc_accueil';
        </script>
        <?php
        exit;
    }

    if (isset($_GET['action']) && $_GET['action'] == 'toggle') {
        $id_toggle = intval($_GET['id'] ?? 0);
        $r_toggle = executeRequete("SELECT etat FROM bloc_accueil WHERE id='$id_toggle'");
        if ($row_toggle = mysqli_fetch_assoc($r_toggle)) {
            $new_etat = $row_toggle['etat'] == '1' ? '0' : '1';
            executeRequete("UPDATE bloc_accueil SET etat='$new_etat' WHERE id='$id_toggle'");
        }
        ?>
        <script language="javascript">
            window.location = 'index.php?r=bloc_accueil';
        </script>
        <?php
        exit;
    }
    ?>
                <div class="row">
				    <div class="col-12">
                        <div class="admin-card">
                            <div class="admin-card-body">
                                
                                <div class="row">
                                    <div class="col-4 mb-2">
                                        <h4 class="card-title">Bloc accueil</h4>
                                    </div>
                                    <div class="col-8 text-right mb-2">
                                        <a href="index.php?r=nbloc_accueil" class="admin-btn admin-btn-primary">Ajouter bloc accueil</a>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="admin-table">
                                        <thead>
                                            <tr>
                                                <th>Intitulé</th>
                                                <th>Type bloc</th>
                                                <th>Créée par</th>
                                                <th class="text-nowrap">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $requete = 'SELECT * FROM `bloc_accueil` ORDER BY `ordre` ASC ';
                                        $resultat = executeRequete($requete);
                                        $num = mysqli_num_rows($resultat);
                                        if ($num > 0) {
                                            while ($data = mysqli_fetch_array($resultat)) {
                                                $row_id  = intval($data['id']);
                                                $type_id = (string) $data['type_section'];
                                                $type_cfg = bloc_type_config($type_id);
                                                $type_label = titreListeSection($data['type_section']);
                                                if (!empty($type_cfg['label']) && $type_cfg['label'] !== 'Type inconnu') {
                                                    $type_label = $type_cfg['label'];
                                                }
                                                $manage_links = bloc_type_admin_links($type_id, $row_id);
                                                $show_settings = !empty($type_cfg['show_settings']);
                                                $can_delete = empty($type_cfg['lock_type']);
                                                ?>
                                              <tr data-id="<?php echo afficheChamp($data['id']); ?>" style="cursor: grab;">
                                                 <td><i class="fa fa-arrows-v text-muted m-r-10 drag-handle" style="cursor: grab;" aria-hidden="true"></i> <?php echo afficheChamp($data['titre']); ?></td>
                                                 <td><?php echo htmlspecialchars($type_label); ?></td>
                                                 <td><?php echo auteur_name($data['auteur']); ?></td>
                                                 <td class="text-nowrap">
                                                     <?php foreach ($manage_links as $link_idx => $admin_link): ?>
                                                         <a href="<?php echo htmlspecialchars($admin_link['url']); ?>"
                                                            data-toggle="tooltip" data-original-title="<?php echo htmlspecialchars($admin_link['label']); ?>"
                                                            style="margin-right: 8px;<?php echo $link_idx === 0 ? ' color:var(--color-primary);' : ''; ?>">
                                                             <i class="fa <?php echo htmlspecialchars($admin_link['icon']); ?> text-inverse"></i>
                                                         </a>
                                                     <?php endforeach; ?>

                                                     <?php if ($show_settings): ?>
                                                         <?php
                                                         $has_content_manager = ($type_cfg['manage'] !== null && !empty($type_cfg['manage']['route']) && $type_cfg['manage']['route'] !== 'mbloc_accueil');
                                                         $settings_icon = $has_content_manager ? 'fa-cog' : 'fa-pencil';
                                                         $settings_title = $has_content_manager ? 'Paramètres du bloc' : 'Modifier le bloc';
                                                         ?>
                                                         <a href="<?php echo htmlspecialchars(bloc_type_admin_url('mbloc_accueil', $row_id)); ?>"
                                                            data-toggle="tooltip" data-original-title="<?php echo htmlspecialchars($settings_title); ?>"
                                                            style="margin-right: 8px;">
                                                             <i class="fa <?php echo $settings_icon; ?> text-inverse"></i>
                                                         </a>
                                                     <?php endif; ?>

                                                     <?php if ($data['etat'] == '1'): ?>
                                                         <a href="index.php?r=bloc_accueil&id=<?php echo afficheChamp($data['id']); ?>&action=toggle" style="color:#2ec4b6;font-weight:600;font-size:.8125rem;border:1px solid #2ec4b6;padding:2px 6px;border-radius:4px;text-decoration:none; margin-right:4px;">Actif</a>
                                                     <?php else: ?>
                                                         <a href="index.php?r=bloc_accueil&id=<?php echo afficheChamp($data['id']); ?>&action=toggle" style="color:#ef5350;font-weight:600;font-size:.8125rem;border:1px solid #ef5350;padding:2px 6px;border-radius:4px;text-decoration:none; margin-right:4px;">Inactif</a>
                                                     <?php endif; ?>

                                                     <?php if ($can_delete): ?>
                                                         <a href="javascript:void(0);" data-toggle="tooltip" data-original-title="Supprimer" onclick="confirmGlobalDelete('index.php?r=bloc_accueil&id=<?php echo afficheChamp($data['id']); ?>&action=supp')"> <i class="fa fa-close text-danger"></i></a>
                                                     <?php endif; ?>
                                                 </td>
                                             </tr>
                                         <?php } ?>
                                        <?php } ?>
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var el = document.querySelector('.admin-table tbody');
    if (el) {
        var sortable = Sortable.create(el, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function (evt) {
                var rows = el.querySelectorAll('tr[data-id]');
                var ids = [];
                rows.forEach(function(row) {
                    ids.push(row.getAttribute('data-id'));
                });
                
                $.ajax({
                    url: 'ajax_order_bloc_accueil.php',
                    method: 'POST',
                    data: { ids: ids },
                    success: function(response) {
                        try {
                            var res = JSON.parse(response);
                            if(res.status === 'success') {
                                if(typeof showToast === 'function') {
                                    showToast('Ordre mis à jour avec succès', 'success');
                                }
                            } else {
                                if(typeof showToast === 'function') {
                                    showToast('Erreur: ' + res.message, 'error');
                                }
                            }
                        } catch(e) {}
                    },
                    error: function() {
                        if(typeof showToast === 'function') {
                            showToast('Erreur serveur lors de la mise à jour', 'error');
                        }
                    }
                });
            }
        });
    }
});
</script>
