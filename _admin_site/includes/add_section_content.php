<?php
if (isset($_GET['action']) && $_GET['action'] == 'supp') {
    $idb = intval($_GET['idb'] ?? 0);
    supprimerSectionContent(intval($_GET['idsc'] ?? 0));
    ?>
    <script>window.location = 'index.php?r=addSectionContent&id=<?php echo $idb; ?>';</script>
    <?php exit;
}

if (isset($_GET['action']) && in_array($_GET['action'], ['del_photo', 'del_photo_m', 'del_photo_t'], true)) {
    $idsc_del = intval($_GET['idsc'] ?? 0);
    $idb_del  = intval($_GET['idb'] ?? 0);

    if ($_GET['action'] == 'del_photo') {
        $r_del = executeRequete("SELECT photo FROM liste_section_content WHERE id='$idsc_del'");
        $d_del = mysqli_fetch_array($r_del);
        if (!empty($d_del['photo'])) @unlink('../media/site/' . $d_del['photo']);
        executeRequete("UPDATE liste_section_content SET photo='' WHERE id='$idsc_del'");
    } elseif ($_GET['action'] == 'del_photo_m') {
        supprimerImageMobileSectionContent($idsc_del);
    } elseif ($_GET['action'] == 'del_photo_t') {
        supprimerImageTabletSectionContent($idsc_del);
    }
    ?>
    <script>window.location = 'index.php?r=addSectionContent&id=<?php echo $idb_del; ?>';</script>
    <?php exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'ajt') {
    // Prevent VPS silent crashes on large image conversions
    ini_set('memory_limit', '512M');
    set_time_limit(300);
    $idbloc = intval($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($idbloc <= 0) {
        ?>
        <script>window.location = 'index.php?r=bloc_accueil';</script>
        <?php exit;
    }
    $type_sec = (string) typeSectionBloc($idbloc);
    $content_cfg = bloc_type_content_config($type_sec);
    if (empty($content_cfg['enabled'])) {
        ?>
        <script>window.location = 'index.php?r=mbloc_accueil&id=<?php echo $idbloc; ?>';</script>
        <?php exit;
    }
    $fields_cfg = isset($content_cfg['fields']) ? $content_cfg['fields'] : [];
    $img_cfg = (isset($fields_cfg['images']) && is_array($fields_cfg['images'])) ? $fields_cfg['images'] : [];
    $f_titre    = !empty($fields_cfg['titre']);
    $f_contenu  = !empty($fields_cfg['contenu']);
    $f_lien     = !empty($fields_cfg['lien']);
    $f_tbouton  = !empty($fields_cfg['titre_bouton']);
    $f_icone    = !empty($fields_cfg['icone']);
    $f_ordre    = !empty($fields_cfg['ordre']);
    $f_img_d    = !empty($img_cfg['desktop']);
    $f_img_t    = !empty($img_cfg['tablet']);
    $f_img_m    = !empty($img_cfg['mobile']);
    $f_img_path = !empty($img_cfg['path']);

    $post_val = function ($key) {
        return (isset($_POST[$key]) && !is_array($_POST[$key])) ? formReception($_POST[$key]) : '';
    };
    $titre        = $f_titre ? $post_val('titre') : '';
    $contenu      = $f_contenu ? $post_val('contenu') : '';
    $icone        = $f_icone ? $post_val('icone') : '';
    $lien         = $f_lien ? $post_val('lien') : '';
    $lien_url     = $f_img_path ? $post_val('lien_url') : '';
    $titre_bouton = $f_tbouton ? $post_val('titre_bouton') : '';

    $ordre = section_content_next_ordre($idbloc);
    if ($f_ordre && isset($_POST['ordre']) && trim((string) $_POST['ordre']) !== '' && is_numeric($_POST['ordre'])) {
        $ordre = max(0, intval($_POST['ordre']));
    }

    $connexion = ouvrirCnx();
    $requete = 'INSERT INTO `liste_section_content` (`idbloc`,`lien`,`titre`,`contenu`,`icone`,`lien_url`,`titre_bouton`,`ordre`) VALUES ("' . $idbloc . '","' . $lien . '","' . $titre . '","' . $contenu . '","' . $icone . '","' . $lien_url . '","' . $titre_bouton . '","' . intval($ordre) . '")';
    executeRequete($requete);
    $idc = intval(mysqli_insert_id($connexion));

    $uploads = [
        'image'        => ['allowed' => $f_img_d, 'prefix' => $idc . '-sc',  'column' => 'photo'],
        'photo_tablet' => ['allowed' => $f_img_t, 'prefix' => $idc . '-sct', 'column' => 'photo_tablet'],
        'photo_mobile' => ['allowed' => $f_img_m, 'prefix' => $idc . '-scm', 'column' => 'photo_mobile'],
    ];
    foreach ($uploads as $file_key => $upload_cfg) {
        if (!$upload_cfg['allowed'] || !isset($_FILES[$file_key])) {
            continue;
        }
        $stored = bloc_store_image_upload($_FILES[$file_key], $upload_cfg['prefix']);
        if ($stored !== '') {
            executeRequete('UPDATE `liste_section_content` SET `' . $upload_cfg['column'] . '`="' . $stored . '" WHERE `id`="' . $idc . '"');
        }
    }
    ?>
    <script language="javascript">
    <!--
        window.location = 'index.php?r=addSectionContent&id=<?php echo $idbloc; ?>';
    -->
    </script>
    <?php
    exit;
}

$idbloc = intval($_GET['id'] ?? 0);
$type_sec = (string) typeSectionBloc($idbloc);
$type_cfg = bloc_type_config($type_sec);
$content_cfg = bloc_type_content_config($type_sec);
$fields_cfg = isset($content_cfg['fields']) ? $content_cfg['fields'] : [];
$img_cfg = (isset($fields_cfg['images']) && is_array($fields_cfg['images'])) ? $fields_cfg['images'] : [];
$labels_cfg = isset($content_cfg['labels']) ? $content_cfg['labels'] : [];
$placeholders_cfg = isset($content_cfg['placeholders']) ? $content_cfg['placeholders'] : [];
$helps_cfg = isset($content_cfg['help']) ? $content_cfg['help'] : [];
$image_hint = isset($content_cfg['image_hint']) ? $content_cfg['image_hint'] : [];

$field_label = function ($field, $fallback) use ($labels_cfg) {
    return (isset($labels_cfg[$field]) && $labels_cfg[$field] !== '') ? $labels_cfg[$field] : $fallback;
};
$field_placeholder = function ($field, $fallback = '') use ($placeholders_cfg) {
    return isset($placeholders_cfg[$field]) ? $placeholders_cfg[$field] : $fallback;
};
$field_help = function ($field) use ($helps_cfg) {
    return isset($helps_cfg[$field]) ? $helps_cfg[$field] : '';
};

$f_titre    = !empty($fields_cfg['titre']);
$f_contenu  = !empty($fields_cfg['contenu']);
$f_lien     = !empty($fields_cfg['lien']);
$f_tbouton  = !empty($fields_cfg['titre_bouton']);
$f_icone    = !empty($fields_cfg['icone']);
$f_ordre    = !empty($fields_cfg['ordre']);
$f_img_d    = !empty($img_cfg['desktop']);
$f_img_t    = !empty($img_cfg['tablet']);
$f_img_m    = !empty($img_cfg['mobile']);
$f_img_path = !empty($img_cfg['path']);
$has_any_images = ($f_img_d || $f_img_t || $f_img_m || $f_img_path);
$show_contenu_col = $f_contenu;
$show_lien_col = $f_lien;
$col_count = 1 + ($has_any_images ? 1 : 0) + 1 + ($show_contenu_col ? 1 : 0) + ($show_lien_col ? 1 : 0) + 1;
$contenu_mode = isset($content_cfg['contenu_input']) ? $content_cfg['contenu_input'] : 'textarea';
$contenu_rows = max(1, intval($content_cfg['contenu_rows'] ?? 2));
$table_title = isset($content_cfg['table_title']) ? $content_cfg['table_title'] : 'Titre';
$table_contenu = isset($content_cfg['table_contenu']) ? $content_cfg['table_contenu'] : 'Contenu';
$type_label = isset($type_cfg['label']) ? $type_cfg['label'] : titreListeSection($type_sec);
$bloc_titre = titreBloc($idbloc);
$settings_url = bloc_type_admin_url('mbloc_accueil', $idbloc);
$next_ordre = section_content_next_ordre($idbloc);
$enabled_content = !empty($content_cfg['enabled']);
?>

<!-- ── Page Header ── -->
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; flex-wrap:wrap; gap:0.75rem;">
    <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
        <a href="index.php?r=bloc_accueil" style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.5rem 1rem; background:var(--color-surface); border:1px solid var(--color-border); border-radius:0.625rem; color:var(--color-text-secondary); text-decoration:none; font-size:0.875rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
            Blocs Accueil
        </a>
        <div class="admin-card-title" style="margin:0; font-size:1rem; font-weight:700; color:var(--color-text-primary); display:inline-flex; align-items:center;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;display:inline;vertical-align:middle;color:var(--color-primary);margin-right:6px;"><rect x="3" y="3" width="18" height="18" rx="2"/><polyline points="21 15 16 10 5 21"/><circle cx="8.5" cy="8.5" r="1.5"/></svg>
            Contenu du bloc : &nbsp;<strong><?php echo htmlspecialchars($type_label); ?></strong><?php if ($bloc_titre !== ''): ?> <span style="font-weight:400;color:var(--color-text-muted);">&nbsp;— <?php echo htmlspecialchars($bloc_titre); ?></span><?php endif; ?>
        </div>
    </div>
    <?php if ($idbloc > 0): ?>
    <a href="<?php echo htmlspecialchars($settings_url); ?>" class="admin-btn admin-btn-ghost" style="font-size:0.8125rem; text-decoration:none;">
        <i class="fa fa-cog" style="margin-right:0.35rem;"></i> Paramètres du bloc
    </a>
    <?php endif; ?>
</div>

<?php if (!$enabled_content): ?>
<div class="admin-card">
    <div class="admin-card-body" style="padding:1.5rem;">
        <h5 style="margin:0 0 0.5rem; font-weight:700;">Ce type de bloc n'utilise pas d'éléments de contenu</h5>
        <p style="margin:0 0 1rem; color:var(--color-text-secondary); font-size:0.875rem;">
            Le bloc <strong><?php echo htmlspecialchars($type_label); ?></strong> se configure directement dans ses paramètres (titre, options d'affichage, etc.).
        </p>
        <a href="<?php echo htmlspecialchars($settings_url); ?>" class="admin-btn admin-btn-primary" style="text-decoration:none;">
            <i class="fa fa-cog" style="margin-right:0.35rem;"></i> Ouvrir les paramètres du bloc
        </a>
    </div>
</div>
<?php else: ?>

<?php if (!empty($type_cfg['description'])): ?>
<div style="background:color-mix(in srgb, var(--color-primary) 4%, transparent); border-left:4px solid var(--color-primary); padding:0.75rem 1rem; border-radius:0.5rem; margin-bottom:1.25rem; font-size:0.8125rem; color:var(--color-text-secondary);">
    <?php echo htmlspecialchars($type_cfg['description']); ?>
</div>
<?php endif; ?>

<!-- ── Current Content List ── -->
<div class="admin-card" style="margin-bottom:1.5rem;">
    <div class="admin-card-body">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <h5 style="margin:0; font-weight:700; font-size:1rem;">Éléments actuels</h5>
            <small style="color:var(--color-text-muted);">Glissez-déposez les lignes pour réordonner.</small>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 40px;"></th>
                        <?php if ($has_any_images): ?><th>Aperçu</th><?php endif; ?>
                        <th><?php echo htmlspecialchars($table_title); ?></th>
                        <?php if ($show_contenu_col): ?><th><?php echo htmlspecialchars($table_contenu); ?></th><?php endif; ?>
                        <?php if ($show_lien_col): ?><th>Lien</th><?php endif; ?>
                        <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody class="sortable-content">
                <?php
                $requete = 'SELECT * FROM `liste_section_content` WHERE `idbloc` = "' . $idbloc . '" ORDER BY `ordre` ASC, `id` ASC';
                $resultat = executeRequete($requete);
                $num = mysqli_num_rows($resultat);
                if ($num > 0) {
                    while ($data = mysqli_fetch_array($resultat)) {
                        $preview = '';
                        if (!empty($data['photo']) && file_exists("../media/site/" . $data['photo'])) {
                            $preview = '../media/site/' . $data['photo'];
                        } elseif (!empty($data['lien_url'])) {
                            $preview = '../' . $data['lien_url'];
                        }
                ?>
                    <tr data-id="<?php echo afficheChamp($data['id']); ?>" style="cursor: grab;">
                        <td class="text-center" style="vertical-align: middle;">
                            <i class="fa fa-arrows-v text-muted drag-handle" style="cursor: grab; font-size: 1.1rem;" aria-hidden="true"></i>
                        </td>
                        <?php if ($has_any_images): ?>
                        <td>
                            <?php if ($preview): ?>
                                <div style="position:relative; display:inline-block;">
                                    <img src="<?php echo htmlspecialchars($preview); ?>" width="70" height="50"
                                         style="object-fit:cover; border-radius:0.4rem; border:1px solid var(--color-border);"
                                         onerror="this.style.display='none'">
                                    <?php if (!empty($data['photo'])): ?>
                                    <a href="javascript:void(0);"
                                       onclick="confirmGlobalDelete('index.php?r=addSectionContent&id=<?php echo $idbloc; ?>&idsc=<?php echo intval($data['id']); ?>&idb=<?php echo $idbloc; ?>&action=del_photo')"
                                       style="position:absolute; top:-5px; right:-5px; width:18px; height:18px; background:#ef4444; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:700; text-decoration:none; box-shadow:0 1px 3px rgba(0,0,0,0.3);" title="Supprimer l'image">×</a>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span style="color:var(--color-text-muted); font-size:0.75rem;">–</span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                        <td>
                            <strong><?php echo htmlspecialchars($data['titre']); ?></strong>
                            <?php if ($f_icone && !empty($data['icone'])): ?>
                            <br><small style="color:var(--color-text-secondary);"><i class="<?php echo htmlspecialchars($data['icone']); ?>"></i> <?php echo htmlspecialchars($data['icone']); ?></small>
                            <?php endif; ?>
                        </td>
                        <?php if ($show_contenu_col): ?>
                        <td style="font-size:0.8125rem; max-width:320px; white-space:pre-line; color:var(--color-text-secondary);">
                            <?php
                            $contenu_txt = trim((string) ($data['contenu'] ?? ''));
                            if ($contenu_txt !== '') {
                                echo htmlspecialchars(function_exists('mb_strimwidth') ? mb_strimwidth($contenu_txt, 0, 150, '…', 'UTF-8') : $contenu_txt);
                            } else {
                                echo '<span style="color:var(--color-text-muted); font-size:0.75rem;">–</span>';
                            }
                            ?>
                        </td>
                        <?php endif; ?>
                        <?php if ($show_lien_col): ?>
                        <td style="font-size:0.8125rem; max-width:200px; overflow:hidden; text-overflow:ellipsis;">
                            <?php $lsc = trim((string) ($data['lien'] ?? '')); ?>
                            <?php if ($lsc !== ''): ?>
                                <a href="<?php echo htmlspecialchars($lsc); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--color-primary); text-decoration:underline;">
                                    <?php echo htmlspecialchars($lsc); ?>
                                </a>
                            <?php else: ?>
                                <span style="color:var(--color-text-muted); font-size:0.75rem;">–</span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                        <td class="text-nowrap">
                            <a href="index.php?r=editSectionContent&idsc=<?php echo intval($data['id']); ?>&idb=<?php echo $idbloc; ?>"
                               class="admin-btn admin-btn-ghost" style="padding:0.35rem 0.75rem; font-size:0.8rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Modifier
                            </a>
                            <a href="javascript:void(0);"
                               class="admin-btn" style="padding:0.35rem 0.75rem; font-size:0.8rem; background:color-mix(in srgb, #ef4444 10%, transparent); color:#ef4444; border:1px solid color-mix(in srgb, #ef4444 30%, transparent);"
                               onclick="confirmGlobalDelete('index.php?r=addSectionContent&idsc=<?php echo intval($data['id']); ?>&idb=<?php echo $idbloc; ?>&action=supp')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                Supprimer
                            </a>
                        </td>
                    </tr>
                 <?php } ?>
                 <?php } else { ?>
                 <tr>
                   <td colspan="<?php echo $col_count; ?>" style="text-align:center; color:var(--color-text-muted); padding:2rem;">
                       <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:block; margin:0 auto 0.5rem;"><rect x="3" y="3" width="18" height="18" rx="2"/><polyline points="21 15 16 10 5 21"/><circle cx="8.5" cy="8.5" r="1.5"/></svg>
                       Aucun élément — Ajoutez-en un ci-dessous
                   </td>
                 </tr>
                 <?php } ?>
                 </tbody>
             </table>
         </div>
     </div>
</div>

<!-- ── Add New Element Form ── -->
<div class="admin-card">
    <div class="admin-card-body">
        <div class="admin-card-title mb-4" style="font-size:0.9375rem;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:16px;height:16px;display:inline;vertical-align:middle;color:var(--color-primary);margin-right:6px;"><path d="M12 5v14M5 12h14"/></svg>
            Ajouter un nouvel élément
        </div>

        <?php if ($type_sec == '10') { ?>
        <!-- Tip for Virtual Categories -->
        <div style="background:color-mix(in srgb, var(--color-primary) 5%, transparent); border-left:4px solid var(--color-primary); padding:1rem; border-radius:0.5rem; margin-bottom:1.5rem; font-size:0.875rem;">
            <div style="font-weight:700; color:var(--color-primary); margin-bottom:0.25rem; display:flex; align-items:center; gap:8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                Catégorie Virtuelle ?
            </div>
            Vous souhaitez ajouter une catégorie qui n'apparaît **pas** dans le menu principal ? <br>
            Créez-la dans <a href="index.php?r=ncategorie_blog" style="color:var(--color-primary); font-weight:600; text-decoration:underline;">Gestion des Catégories</a> en décochant l'option <strong>"Affichage menu"</strong>.
        </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data" novalidate="novalidate">
            <?php if ($has_any_images) { ?>
            <!-- IMAGE BLOCK -->
            <div style="background:color-mix(in srgb, var(--color-primary) 4%, transparent); border:1px dashed color-mix(in srgb, var(--color-primary) 35%, transparent); border-radius:0.75rem; padding:1.25rem; margin-bottom:1.5rem;">
                <label style="font-weight:700; font-size:0.875rem; color:var(--color-primary); display:block; margin-bottom:0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:middle; margin-right:4px;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    Image / Visuel
                </label>
                <?php
                $hint_d = isset($image_hint['desktop']) ? $image_hint['desktop'] : '';
                $hint_t = isset($image_hint['tablet']) ? $image_hint['tablet'] : '';
                $hint_m = isset($image_hint['mobile']) ? $image_hint['mobile'] : '';
                $hint_note = isset($image_hint['note']) ? $image_hint['note'] : '';
                if (($f_img_d && $hint_d) || ($f_img_t && $hint_t) || ($f_img_m && $hint_m) || $hint_note):
                ?>
                <div style="background:color-mix(in srgb, var(--color-primary) 6%, transparent); border-left:3px solid var(--color-primary); padding:0.625rem 0.875rem; border-radius:0.375rem; margin-bottom:1rem; font-size:0.8125rem;">
                    <strong style="color:var(--color-primary);">📐 Dimensions recommandées :</strong><br>
                    <span style="color:var(--color-text-secondary);">
                        <?php if ($f_img_d && $hint_d): ?>• <strong>Desktop</strong> : <code><?php echo htmlspecialchars($hint_d); ?></code><br><?php endif; ?>
                        <?php if ($f_img_t && $hint_t): ?>• <strong>Tablette</strong> : <code><?php echo htmlspecialchars($hint_t); ?></code><br><?php endif; ?>
                        <?php if ($f_img_m && $hint_m): ?>• <strong>Mobile</strong> : <code><?php echo htmlspecialchars($hint_m); ?></code><br><?php endif; ?>
                        <?php if ($hint_note !== ''): ?><span style="display:block; margin-top:0.35rem;"><?php echo htmlspecialchars($hint_note); ?></span><?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-size:0.8125rem; font-weight:600; display:flex; align-items:center; gap:6px; margin-bottom:0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                Télécharger depuis votre PC
                            </label>
                            <?php if ($f_img_d): ?>
                            <div style="margin-bottom:10px;">
                                <label style="font-size:0.75rem; font-weight:600;"><?php echo htmlspecialchars($field_label('image_desktop', 'Image Desktop (Défaut)')); ?></label>
                                <input type="file" name="image" accept="image/*" class="admin-input" style="padding:0.4rem;">
                            </div>
                            <?php endif; ?>
                            <?php if ($f_img_t): ?>
                            <div style="margin-bottom:10px;">
                                <label style="font-size:0.75rem; font-weight:600;"><?php echo htmlspecialchars($field_label('image_tablet', 'Image Tablette (Optionnel)')); ?></label>
                                <input type="file" name="photo_tablet" accept="image/*" class="admin-input" style="padding:0.4rem;">
                            </div>
                            <?php endif; ?>
                            <?php if ($f_img_m): ?>
                            <div style="margin-bottom:10px;">
                                <label style="font-size:0.75rem; font-weight:600;"><?php echo htmlspecialchars($field_label('image_mobile', 'Image Mobile (Optionnel)')); ?></label>
                                <input type="file" name="photo_mobile" accept="image/*" class="admin-input" style="padding:0.4rem;">
                            </div>
                            <?php endif; ?>
                            <small style="color:var(--color-text-muted); font-size:0.75rem;">Formats acceptés : JPG, PNG, GIF, WEBP — Convertis automatiquement en WebP.</small>
                        </div>
                    </div>
                    <?php if ($f_img_path): ?>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-size:0.8125rem; font-weight:600; display:flex; align-items:center; gap:6px; margin-bottom:0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                                <?php echo htmlspecialchars($field_label('image_path', "Chemin relatif de l'image (Desktop)")); ?>
                            </label>
                            <input type="text" name="lien_url" class="admin-input" placeholder="media/products/nom-image.jpg">
                            <small style="color:var(--color-text-muted); font-size:0.75rem; display:block; margin-top:4px;">
                                ✅ Fonctionne en localhost ET en production.<br>
                                Ex : <code>media/products/image.jpg</code>
                            </small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php } ?>

            <!-- CONTENT FIELDS -->
            <div class="row">
                <div class="col-md-6">
                    <?php if ($f_titre): ?>
                    <div class="form-group">
                        <label class="form-label"><?php echo htmlspecialchars($field_label('titre', 'Titre / Texte principal')); ?></label>
                        <input type="text" name="titre" class="admin-input" placeholder="<?php echo htmlspecialchars($field_placeholder('titre', '')); ?>">
                        <?php if ($field_help('titre')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo htmlspecialchars($field_help('titre')); ?></small><?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($f_contenu): ?>
                    <div class="form-group">
                        <label class="form-label"><?php echo htmlspecialchars($field_label('contenu', 'Contenu / Sous-titre')); ?></label>
                        <?php if ($contenu_mode === 'text'): ?>
                            <input type="text" name="contenu" class="admin-input" placeholder="<?php echo htmlspecialchars($field_placeholder('contenu', '')); ?>">
                        <?php else: ?>
                            <textarea name="contenu" class="admin-input" rows="<?php echo $contenu_rows; ?>" placeholder="<?php echo htmlspecialchars($field_placeholder('contenu', '')); ?>"></textarea>
                        <?php endif; ?>
                        <?php if ($field_help('contenu')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo htmlspecialchars($field_help('contenu')); ?></small><?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <?php if ($f_lien): ?>
                    <div class="form-group">
                        <label class="form-label"><?php echo htmlspecialchars($field_label('lien', 'Lien de destination')); ?></label>
                        <input type="text" name="lien" class="admin-input" placeholder="<?php echo htmlspecialchars($field_placeholder('lien', 'categorie.php?link=smartphones')); ?>">
                        <?php if ($field_help('lien')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo htmlspecialchars($field_help('lien')); ?></small><?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($f_tbouton): ?>
                    <div class="form-group">
                        <label class="form-label"><?php echo htmlspecialchars($field_label('titre_bouton', 'Texte du bouton (Optionnel)')); ?></label>
                        <input type="text" name="titre_bouton" class="admin-input" placeholder="<?php echo htmlspecialchars($field_placeholder('titre_bouton', 'Ex: Découvrez, Acheter, Voir plus...')); ?>">
                        <?php if ($field_help('titre_bouton')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo htmlspecialchars($field_help('titre_bouton')); ?></small><?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($f_icone): ?>
                    <div class="form-group">
                        <label class="form-label"><?php echo htmlspecialchars($field_label('icone', 'Icône FontAwesome')); ?></label>
                        <input type="text" name="icone" class="admin-input" placeholder="<?php echo htmlspecialchars($field_placeholder('icone', 'fa-solid fa-truck')); ?>">
                        <?php if ($field_help('icone')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo htmlspecialchars($field_help('icone')); ?></small><?php endif; ?>
                        <small style="margin-top:0.25rem; display:block;">
                            <a href="https://fontawesome.com/search?o=r&m=free" target="_blank" style="color:var(--color-primary); text-decoration:underline; font-size:0.75rem;">
                                Chercher une icône
                            </a>
                        </small>
                    </div>
                    <?php endif; ?>
                    <?php if ($f_ordre): ?>
                    <div class="form-group">
                        <label class="form-label"><?php echo htmlspecialchars($field_label('ordre', 'Ordre')); ?></label>
                        <input type="number" name="ordre" class="admin-input" value="<?php echo $next_ordre; ?>" min="0" style="max-width:140px;">
                        <?php if ($field_help('ordre')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo htmlspecialchars($field_help('ordre')); ?></small><?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="text-xs-right" style="margin-top:0.75rem;">
                <button type="submit" class="admin-btn admin-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle; margin-right:4px;"><path d="M12 5v14M5 12h14"/></svg>
                    Ajouter
                </button>
                <input name="action" type="hidden" value="ajt">
                <button type="reset" class="admin-btn admin-btn-ghost">Vider le formulaire</button>
                <input type="hidden" name="id" value="<?php echo $idbloc; ?>" />
            </div>
        </form>
    </div>
</div>

<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var el = document.querySelector('.sortable-content');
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
                    url: 'ajax_order_section_content.php',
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
