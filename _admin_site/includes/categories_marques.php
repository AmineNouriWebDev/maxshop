<?php
// Les marques sont affectées aux catégories parentes uniquement :
// on résout toujours la racine (catégorie parente) de la catégorie demandée.
if (!function_exists('cm_categorie_racine')) {
    function cm_categorie_racine($id)
    {
        $root = intval($id);
        $garde = 0;
        while ($root > 0 && $garde++ < 10) {
            $res = executeRequete("SELECT idparent FROM categories_blog WHERE id = $root");
            if (!$res || mysqli_num_rows($res) === 0) {
                break;
            }
            $parent = intval(mysqli_fetch_assoc($res)['idparent']);
            if ($parent <= 0) {
                break;
            }
            $root = $parent;
        }
        return $root;
    }
}
// Compatibilité anciens liens/formulaires (suppression / ajout unitaire)
if (isset($_GET['action']) && $_GET['action'] == 'supp') {
    $idcateg = intval($_GET['idcateg'] ?? 0);
    $idmr = intval($_GET['idmr'] ?? 0);
    if ($idmr > 0) {
        executeRequete("DELETE FROM `categories_marques` WHERE `id` = $idmr");
    }
    ?>
    <script language="javascript">window.location = 'index.php?r=categoriesMarques&id=<?php echo $idcateg; ?>';</script>
    <?php
}
if (isset($_POST['action']) && $_POST['action'] == 'ajt') {
    $idcategorie = cm_categorie_racine(intval($_POST['id'] ?? 0));
    $idmarque = intval($_POST['marque'] ?? 0);
    if ($idcategorie > 0 && $idmarque > 0) {
        $resExist = executeRequete("SELECT id FROM `categories_marques` WHERE `idcategorie` = $idcategorie AND `idmarque` = $idmarque");
        if (!$resExist || mysqli_num_rows($resExist) === 0) {
            executeRequete("INSERT INTO `categories_marques` (`idcategorie`,`idmarque`) VALUES ($idcategorie, $idmarque)");
        }
    }
    ?>
    <script language="javascript">window.location = 'index.php?r=categoriesMarques&id=<?php echo $idcategorie; ?>';</script>
    <?php
}

$idDemandee = isset($_GET['id']) ? intval($_GET['id']) : 0;
$idcategorie = $idDemandee > 0 ? cm_categorie_racine($idDemandee) : 0;
$categorieTitre = '';
$categorieDemandeeTitre = '';
$resCatCm = $idDemandee > 0 ? executeRequete("SELECT titre FROM `categories_blog` WHERE `id` = $idDemandee") : null;
if ($resCatCm && mysqli_num_rows($resCatCm) > 0) {
    $categorieDemandeeTitre = trim((string) mysqli_fetch_assoc($resCatCm)['titre']);
}
$resCatRoot = ($idcategorie > 0 && $idcategorie !== $idDemandee) ? executeRequete("SELECT titre FROM `categories_blog` WHERE `id` = $idcategorie") : null;
if ($resCatRoot && mysqli_num_rows($resCatRoot) > 0) {
    $categorieTitre = trim((string) mysqli_fetch_assoc($resCatRoot)['titre']);
}
if ($categorieTitre === '') {
    $categorieTitre = $categorieDemandeeTitre;
}
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;color:var(--color-primary);"><path d="M10.5 3A1.5 1.5 0 0 0 9 4.5v6H4.5a1.5 1.5 0 0 0-1.5 1.5v6A1.5 1.5 0 0 0 4.5 19.5h6v-6h4.5a1.5 1.5 0 0 0 1.5-1.5v-6A1.5 1.5 0 0 0 15 4.5h-4.5ZM12 9V4.5H9v6h3V9ZM13.5 15v4.5h-3v-6h4.5v1.5H13.5ZM6 18v-6H4.5v6H6Z" clip-rule="evenodd"/></svg>
                    Marques associées
                    <?php if ($categorieTitre !== ''): ?>
                        <span style="font-size:0.85rem;font-weight:600;color:var(--color-primary);margin-left:0.5rem;">— <?php echo htmlspecialchars($categorieTitre, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                </div>
                <a href="index.php?r=categories_blog" class="admin-btn admin-btn-ghost btn-sm">
                    <i class="fa fa-arrow-left"></i> Retour aux catégories
                </a>
            </div>
            <div class="admin-card-body">
            <?php if ($idDemandee <= 0 || $categorieDemandeeTitre === ''): ?>
                <div class="admin-empty-state">
                    <p style="margin:0;font-size:0.875rem;">Catégorie introuvable. <a href="index.php?r=categories_blog">Retourner à la liste des catégories</a></p>
                </div>
            <?php else: ?>
                <?php
                $linkedMarques = [];
                $resLinked = executeRequete(
                    "SELECT cm.id AS link_id, m.id, m.raison, m.photo, m.etat
                     FROM categories_marques cm JOIN marques m ON m.id = cm.idmarque
                     WHERE cm.idcategorie = $idcategorie ORDER BY m.raison ASC"
                );
                $linkedIds = [];
                if ($resLinked) {
                    while ($rowL = mysqli_fetch_assoc($resLinked)) {
                        $linkedMarques[] = $rowL;
                        $linkedIds[] = intval($rowL['id']);
                    }
                }
                $availableMarques = [];
                $sqlAvailable = "SELECT id, raison, photo FROM marques WHERE etat = '1'";
                if (!empty($linkedIds)) {
                    $sqlAvailable .= " AND id NOT IN (" . implode(',', $linkedIds) . ")";
                }
                $sqlAvailable .= " ORDER BY raison ASC";
                $resAvailable = executeRequete($sqlAvailable);
                if ($resAvailable) {
                    while ($rowA = mysqli_fetch_assoc($resAvailable)) {
                        $availableMarques[] = $rowA;
                    }
                }
                ?>
                <?php if ($idDemandee !== $idcategorie): ?>
                <div style="background:rgba(90,49,244,.08);border:1px solid var(--color-border);border-radius:0.5rem;padding:0.75rem 1rem;font-size:0.8125rem;margin-bottom:1rem;">
                    « <?php echo htmlspecialchars($categorieDemandeeTitre, ENT_QUOTES, 'UTF-8'); ?> » est une sous-catégorie : les marques sont rattachées à sa catégorie parente
                    « <?php echo htmlspecialchars($categorieTitre, ENT_QUOTES, 'UTF-8'); ?> », dont vous gérez les marques ci-dessous. Toutes ses sous-catégories en héritent.
                </div>
                <?php endif; ?>
                <p style="font-size:0.8125rem;color:var(--color-text-muted);margin:0 0 1rem;">
                    Une marque peut appartenir à plusieurs catégories parentes. Cliquez sur « Ajouter » pour lier une marque
                    à « <?php echo htmlspecialchars($categorieTitre, ENT_QUOTES, 'UTF-8'); ?> », sur la croix pour retirer la liaison.
                    Ces liaisons alimentent le filtre Marque (en cascade) de la liste des produits et les marques proposées à l'ajout de produit.
                </p>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:1.25rem;align-items:start;">
                    <!-- Marques déjà liées -->
                    <div class="admin-card" style="background:var(--color-bg-secondary);border:1px dashed var(--color-border);box-shadow:none;margin:0;">
                        <div class="admin-card-body" style="padding:1rem;">
                            <div style="font-size:0.8125rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.75rem;">
                                Marques liées (<span id="linkedCount"><?php echo count($linkedMarques); ?></span>)
                            </div>
                            <div class="table-responsive" style="overflow-x:auto;">
                                <table class="admin-table">
                                    <thead>
                                        <tr><th style="width:64px;">Logo</th><th>Marque</th><th style="text-align:right;">Action</th></tr>
                                    </thead>
                                    <tbody id="linkedMarquesBody">
                                    <?php if (!empty($linkedMarques)): ?>
                                        <?php foreach ($linkedMarques as $rowL): ?>
                                        <tr data-marque-id="<?php echo intval($rowL['id']); ?>">
                                            <td><?php $photoL = photoMarqueSite($rowL['id']); if ($photoL !== ''): ?><img src="../<?php echo htmlspecialchars($photoL, ENT_QUOTES, 'UTF-8'); ?>" alt="" style="max-height:36px;max-width:56px;object-fit:contain;" /><?php endif; ?></td>
                                            <td style="font-weight:500;">
                                                <?php echo htmlspecialchars($rowL['raison'], ENT_QUOTES, 'UTF-8'); ?>
                                                <?php if ((string) $rowL['etat'] !== '1'): ?><span style="font-size:0.7rem;color:var(--color-text-muted);">(masquée)</span><?php endif; ?>
                                            </td>
                                            <td style="text-align:right;">
                                                <button type="button" class="admin-btn admin-btn-ghost btn-sm btn-remove-marque" style="color:var(--color-error);" data-marque-id="<?php echo intval($rowL['id']); ?>" data-marque-raison="<?php echo htmlspecialchars($rowL['raison'], ENT_QUOTES, 'UTF-8'); ?>" title="Retirer la liaison"><i class="fa fa-times"></i></button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr id="linkedEmptyRow"><td colspan="3" style="text-align:center;color:var(--color-text-muted);font-size:0.8125rem;">Aucune marque liée à cette catégorie pour le moment.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- Marques disponibles -->
                    <div class="admin-card" style="background:var(--color-bg-secondary);border:1px dashed var(--color-border);box-shadow:none;margin:0;">
                        <div class="admin-card-body" style="padding:1rem;">
                            <div style="font-size:0.8125rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.75rem;">
                                Marques disponibles (<span id="availableCount"><?php echo count($availableMarques); ?></span>)
                            </div>
                            <div class="admin-form-group" style="margin-bottom:0.75rem;">
                                <input type="text" id="searchAvailableMarque" class="admin-input" placeholder="Rechercher une marque…" autocomplete="off">
                            </div>
                            <div class="table-responsive" style="overflow-x:auto;max-height:420px;overflow-y:auto;">
                                <table class="admin-table">
                                    <thead>
                                        <tr><th>Marque</th><th style="text-align:right;">Action</th></tr>
                                    </thead>
                                    <tbody id="availableMarquesBody">
                                    <?php if (!empty($availableMarques)): ?>
                                        <?php foreach ($availableMarques as $rowA): ?>
                                        <tr data-marque-id="<?php echo intval($rowA['id']); ?>" data-marque-raison="<?php echo htmlspecialchars(mb_strtolower($rowA['raison']), ENT_QUOTES, 'UTF-8'); ?>">
                                            <td style="font-weight:500;"><?php echo htmlspecialchars($rowA['raison'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td style="text-align:right;">
                                                <button type="button" class="admin-btn admin-btn-primary btn-sm btn-add-marque" data-marque-id="<?php echo intval($rowA['id']); ?>" data-marque-raison="<?php echo htmlspecialchars($rowA['raison'], ENT_QUOTES, 'UTF-8'); ?>"><i class="fa fa-plus"></i> Ajouter</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr id="availableEmptyRow"><td colspan="2" style="text-align:center;color:var(--color-text-muted);font-size:0.8125rem;">Toutes les marques actives sont déjà liées à cette catégorie.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                document.addEventListener('DOMContentLoaded', function () { var $ = window.jQuery; if (!$) { return; }
                    var IDCATEGORIE = <?php echo $idcategorie; ?>;

                    function showMsg(msg, type) {
                        if (typeof showToast === 'function') { showToast(msg, type || 'success'); }
                    }
                    function normal(str) {
                        return (str || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                    }
                    function refreshCounts() {
                        $('#linkedCount').text($('#linkedMarquesBody tr[data-marque-id]').length);
                        $('#availableCount').text($('#availableMarquesBody tr[data-marque-id]').length);
                    }
                    function setEmptyRows() {
                        if ($('#linkedMarquesBody tr[data-marque-id]').length === 0 && !$('#linkedEmptyRow').length) {
                            $('<tr id="linkedEmptyRow"><td colspan="3" style="text-align:center;color:var(--color-text-muted);font-size:0.8125rem;">Aucune marque liée à cette catégorie pour le moment.</td></tr>').appendTo('#linkedMarquesBody');
                        }
                        if ($('#availableMarquesBody tr[data-marque-id]').length === 0 && !$('#availableEmptyRow').length) {
                            $('<tr id="availableEmptyRow"><td colspan="2" style="text-align:center;color:var(--color-text-muted);font-size:0.8125rem;">Toutes les marques actives sont déjà liées à cette catégorie.</td></tr>').appendTo('#availableMarquesBody');
                        }
                        $('#linkedEmptyRow').toggle($('#linkedMarquesBody tr[data-marque-id]').length === 0);
                        $('#availableEmptyRow').toggle($('#availableMarquesBody tr[data-marque-id]').length === 0);
                        refreshCounts();
                    }
                    function createLinkedRow(marque) {
                        var $tr = $('<tr>').attr('data-marque-id', marque.id);
                        var $tdLogo = $('<td>');
                        if (marque.photo) {
                            $('<img>').attr('src', '../' + marque.photo).attr('alt', '').css({ 'max-height': '36px', 'max-width': '56px', 'object-fit': 'contain' }).appendTo($tdLogo);
                        }
                        $tdLogo.appendTo($tr);
                        $('<td>').css('font-weight', '500').text(marque.raison).appendTo($tr);
                        var $btn = $('<button type="button" class="admin-btn admin-btn-ghost btn-sm btn-remove-marque" title="Retirer la liaison">')
                            .attr('data-marque-id', marque.id).attr('data-marque-raison', marque.raison)
                            .css('color', 'var(--color-error)').html('<i class="fa fa-times"></i>');
                        $('<td style="text-align:right">').append($btn).appendTo($tr);
                        return $tr;
                    }
                    function createAvailableRow(marque) {
                        var $tr = $('<tr>').attr('data-marque-id', marque.id).attr('data-marque-raison', normal(marque.raison));
                        $('<td>').css('font-weight', '500').text(marque.raison).appendTo($tr);
                        var $btn = $('<button type="button" class="admin-btn admin-btn-primary btn-sm btn-add-marque">')
                            .attr('data-marque-id', marque.id).attr('data-marque-raison', marque.raison)
                            .html('<i class="fa fa-plus"></i> Ajouter');
                        $('<td style="text-align:right">').append($btn).appendTo($tr);
                        return $tr;
                    }
                    function callLiaison(action, marqueId, $btn, onSuccess) {
                        var oldHtml = $btn.html();
                        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                        $.ajax({
                            url: 'ajax_categories_marques.php',
                            type: 'POST',
                            data: { action: action, idcategorie: IDCATEGORIE, idmarque: marqueId },
                            dataType: 'json',
                            success: function (resp) {
                                if (resp && resp.status === 'success') {
                                    onSuccess(resp.marque);
                                } else {
                                    showMsg(resp && resp.message ? resp.message : 'Opération impossible.', 'error');
                                    $btn.prop('disabled', false).html(oldHtml);
                                }
                            },
                            error: function () {
                                showMsg('Erreur serveur lors de la mise à jour de la liaison.', 'error');
                                $btn.prop('disabled', false).html(oldHtml);
                            }
                        });
                    }

                    $('#availableMarquesBody').on('click', '.btn-add-marque', function () {
                        var $btn = $(this);
                        var id = $btn.attr('data-marque-id');
                        callLiaison('add', id, $btn, function (marque) {
                            $('#linkedEmptyRow').remove();
                            $('#linkedMarquesBody').append(createLinkedRow(marque));
                            $('#availableMarquesBody tr[data-marque-id="' + id + '"]').remove();
                            setEmptyRows();
                            showMsg('Marque « ' + marque.raison + ' » liée à cette catégorie.');
                        });
                    });

                    $('#linkedMarquesBody').on('click', '.btn-remove-marque', function () {
                        var $btn = $(this);
                        var id = $btn.attr('data-marque-id');
                        callLiaison('remove', id, $btn, function (marque) {
                            $('#availableEmptyRow').remove();
                            $('#availableMarquesBody').append(createAvailableRow(marque));
                            $('#linkedMarquesBody tr[data-marque-id="' + id + '"]').remove();
                            setEmptyRows();
                            showMsg('Liaison retirée pour « ' + marque.raison + ' ».', 'info');
                        });
                    });

                    $('#searchAvailableMarque').on('input', function () {
                        var q = normal($(this).val());
                        $('#availableMarquesBody tr[data-marque-id]').each(function () {
                            var r = normal($(this).attr('data-marque-raison') || '');
                            $(this).toggle(q === '' || r.indexOf(q) !== -1);
                        });
                    });

                    setEmptyRows();
                });
                </script>
            <?php endif; ?>
            </div>
        </div>
    </div>
</div>
