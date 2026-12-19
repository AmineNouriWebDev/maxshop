<?php
// Prevent VPS silent crashes on large image conversions
ini_set('memory_limit', '512M');
set_time_limit(300);

$esc = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$idsc = intval($_POST['idsc'] ?? $_GET['idsc'] ?? 0);
$req_sc = executeRequete("SELECT * FROM `liste_section_content` WHERE `id` = '" . $idsc . "' LIMIT 1");
$data_sc = $req_sc ? mysqli_fetch_assoc($req_sc) : null;
if (!$data_sc) {
    ?>
    <script>window.location = 'index.php?r=bloc_accueil';</script>
    <?php
    exit;
}

$idbloc = intval($data_sc['idbloc'] ?? 0);
if ($idbloc <= 0) {
    $idbloc = intval($_POST['id'] ?? $_GET['idb'] ?? 0);
}
$type_sec = (string) typeSectionBloc($idbloc);
$type_cfg = bloc_type_config($type_sec);
$content_cfg = bloc_type_content_config($type_sec);
$fields_cfg = isset($content_cfg['fields']) ? $content_cfg['fields'] : [];
$img_cfg = (isset($fields_cfg['images']) && is_array($fields_cfg['images'])) ? $fields_cfg['images'] : [];
$labels_cfg = isset($content_cfg['labels']) ? $content_cfg['labels'] : [];
$placeholders_cfg = isset($content_cfg['placeholders']) ? $content_cfg['placeholders'] : [];
$helps_cfg = isset($content_cfg['help']) ? $content_cfg['help'] : [];
$image_hint = isset($content_cfg['image_hint']) ? $content_cfg['image_hint'] : [];
$enabled_content = !empty($content_cfg['enabled']);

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

// ── Action : supprimer une image ──────────────────────────────────────────
if (isset($_GET['action']) && in_array($_GET['action'], ['del_photo', 'del_photo_m', 'del_photo_t'], true)) {
    if ($_GET['action'] == 'del_photo') {
        if (!empty($data_sc['photo'])) {
            @unlink('../media/site/' . $data_sc['photo']);
        }
        executeRequete("UPDATE `liste_section_content` SET `photo`='' WHERE `id` = '" . $idsc . "'");
    } elseif ($_GET['action'] == 'del_photo_m') {
        supprimerImageMobileSectionContent($idsc);
    } elseif ($_GET['action'] == 'del_photo_t') {
        supprimerImageTabletSectionContent($idsc);
    }
    ?>
    <script>window.location = 'index.php?r=editSectionContent&idsc=<?php echo $idsc; ?>&idb=<?php echo $idbloc; ?>';</script>
    <?php
    exit;
}

// ── Action : enregistrer les modifications ────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] == 'mod') {
    $post_val = function ($key) {
        return (isset($_POST[$key]) && !is_array($_POST[$key])) ? formReception($_POST[$key]) : '';
    };

    $set_parts = [];
    if ($f_titre) {
        $set_parts[] = "`titre` = \"" . $post_val('titre') . "\"";
    }
    if ($f_contenu) {
        $set_parts[] = "`contenu` = \"" . $post_val('contenu') . "\"";
    }
    if ($f_icone) {
        $set_parts[] = "`icone` = \"" . $post_val('icone') . "\"";
    }
    if ($f_lien) {
        $set_parts[] = "`lien` = \"" . $post_val('lien') . "\"";
    }
    if ($f_img_path) {
        $set_parts[] = "`lien_url` = \"" . $post_val('lien_url') . "\"";
    }
    if ($f_tbouton) {
        $set_parts[] = "`titre_bouton` = \"" . $post_val('titre_bouton') . "\"";
    }
    if ($f_ordre) {
        $new_ordre = (isset($_POST['ordre']) && is_numeric($_POST['ordre']))
            ? max(0, intval($_POST['ordre']))
            : intval($data_sc['ordre'] ?? 0);
        $set_parts[] = "`ordre` = \"" . $new_ordre . "\"";
    }

    if (!empty($set_parts)) {
        $requete = 'UPDATE `liste_section_content` SET ' . implode(', ', $set_parts) . ' WHERE `id` = "' . $idsc . '"';
        executeRequete($requete);
    }

    $uploads = [
        'image'        => ['allowed' => $f_img_d, 'prefix' => $idsc . '-sc',  'column' => 'photo'],
        'photo_tablet' => ['allowed' => $f_img_t, 'prefix' => $idsc . '-sct', 'column' => 'photo_tablet'],
        'photo_mobile' => ['allowed' => $f_img_m, 'prefix' => $idsc . '-scm', 'column' => 'photo_mobile'],
    ];
    foreach ($uploads as $file_key => $upload_cfg) {
        if (!$upload_cfg['allowed'] || !isset($_FILES[$file_key])) {
            continue;
        }
        $stored = bloc_store_image_upload($_FILES[$file_key], $upload_cfg['prefix']);
        if ($stored !== '') {
            executeRequete('UPDATE `liste_section_content` SET `' . $upload_cfg['column'] . '`="' . $stored . '" WHERE `id`="' . $idsc . '"');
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

// ── Préparation de l'affichage ────────────────────────────────────────────
$current_img = '';
if ($f_img_d && !empty($data_sc['photo']) && file_exists('../media/site/' . $data_sc['photo'])) {
    $current_img = '../media/site/' . $data_sc['photo'];
} elseif (!empty($data_sc['lien_url'])) {
    $lu = trim((string) $data_sc['lien_url']);
    if (preg_match('#^https?://#i', $lu) || strpos($lu, '/') === 0) {
        $current_img = $lu;
    } else {
        $current_img = '../' . $lu;
    }
}

$contenu_mode = isset($content_cfg['contenu_input']) ? $content_cfg['contenu_input'] : 'textarea';
$contenu_rows = max(1, intval($content_cfg['contenu_rows'] ?? 2));
$type_label = isset($type_cfg['label']) ? $type_cfg['label'] : titreListeSection($type_sec);
$bloc_titre = titreBloc($idbloc);
$settings_url = bloc_type_admin_url('mbloc_accueil', $idbloc);
$back_url = 'index.php?r=addSectionContent&id=' . $idbloc;

$n_img_cols = ($f_img_d ? 1 : 0) + ($f_img_t ? 1 : 0) + ($f_img_m ? 1 : 0);
$img_col_class = $n_img_cols <= 1 ? 'col-md-6' : ($n_img_cols === 2 ? 'col-md-6' : 'col-md-4');
?>

<div class="row">
    <div class="col-12">
        <!-- Page header -->
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; flex-wrap:wrap; gap:0.75rem;">
            <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                <a href="<?php echo $esc($back_url); ?>"
                   style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.5rem 1rem; background:var(--color-surface); border:1px solid var(--color-border); border-radius:0.625rem; color:var(--color-text-secondary); text-decoration:none; font-size:0.875rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                    Retour à la liste
                </a>
                <div class="admin-card-title" style="margin:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;display:inline;vertical-align:middle;color:var(--color-primary);margin-right:6px;">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Modifier — <strong><?php echo $esc($type_label); ?></strong><?php if ($bloc_titre !== ''): ?> <span style="font-weight:400;color:var(--color-text-muted);">&nbsp;— <?php echo $esc($bloc_titre); ?></span><?php endif; ?>
                </div>
            </div>
            <a href="<?php echo $esc($settings_url); ?>" class="admin-btn admin-btn-ghost" style="font-size:0.8125rem; text-decoration:none;">
                <i class="fa fa-cog" style="margin-right:0.35rem;"></i> Paramètres du bloc
            </a>
        </div>

        <?php if (!$enabled_content): ?>
        <div class="admin-card">
            <div class="admin-card-body" style="padding:1.5rem;">
                <h5 style="margin:0 0 0.5rem; font-weight:700;">Ce type de bloc n'utilise pas d'éléments de contenu</h5>
                <p style="margin:0 0 1rem; color:var(--color-text-secondary); font-size:0.875rem;">
                    Le bloc <strong><?php echo $esc($type_label); ?></strong> se configure directement dans ses paramètres.
                </p>
                <a href="<?php echo $esc($settings_url); ?>" class="admin-btn admin-btn-primary" style="text-decoration:none;">
                    <i class="fa fa-cog" style="margin-right:0.35rem;"></i> Ouvrir les paramètres du bloc
                </a>
            </div>
        </div>
        <?php else: ?>

        <?php if (!empty($type_cfg['description'])): ?>
        <div style="background:color-mix(in srgb, var(--color-primary) 4%, transparent); border-left:4px solid var(--color-primary); padding:0.75rem 1rem; border-radius:0.5rem; margin-bottom:1.25rem; font-size:0.8125rem; color:var(--color-text-secondary);">
            <?php echo $esc($type_cfg['description']); ?>
        </div>
        <?php endif; ?>

        <div class="admin-card">
            <div class="admin-card-body">
                <form method="POST" enctype="multipart/form-data" novalidate="novalidate">
                    <?php if ($has_any_images) { ?>
                    <!-- IMAGE SECTION -->
                    <div style="background:color-mix(in srgb, var(--color-primary) 4%, transparent); border:1px dashed color-mix(in srgb, var(--color-primary) 35%, transparent); border-radius:0.75rem; padding:1.25rem; margin-bottom:1.5rem;">
                        <label style="font-weight:700; font-size:0.875rem; color:var(--color-primary); display:block; margin-bottom:1rem;">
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
                                <?php if ($f_img_d && $hint_d): ?>• <strong>Desktop</strong> : <code><?php echo $esc($hint_d); ?></code><br><?php endif; ?>
                                <?php if ($f_img_t && $hint_t): ?>• <strong>Tablette</strong> : <code><?php echo $esc($hint_t); ?></code><br><?php endif; ?>
                                <?php if ($f_img_m && $hint_m): ?>• <strong>Mobile</strong> : <code><?php echo $esc($hint_m); ?></code><br><?php endif; ?>
                                <?php if ($hint_note !== ''): ?><span style="display:block; margin-top:0.35rem;"><?php echo $esc($hint_note); ?></span><?php endif; ?>
                            </span>
                        </div>
                        <?php endif; ?>

                        <div class="row">
                            <?php if ($f_img_d) { ?>
                            <div class="<?php echo $img_col_class; ?>">
                                <?php if ($current_img): ?>
                                <div style="margin-bottom:1rem; text-align:center; position:relative; display:inline-block;">
                                    <img id="img-preview" src="<?php echo $esc($current_img); ?>"
                                         style="max-height:100px; max-width:180px; object-fit:contain; border-radius:0.5rem; border:1px solid var(--color-border); display:block;"
                                         onerror="this.style.display='none'">
                                    <div id="img-preview-label" style="font-size:0.75rem; color:var(--color-text-muted); margin-top:0.5rem;"><?php echo $esc($field_label('image_desktop', 'Image Desktop (Défaut)')); ?></div>
                                    <?php if (!empty($data_sc['photo'])): ?>
                                    <a href="index.php?r=editSectionContent&action=del_photo&idsc=<?php echo $idsc; ?>&idb=<?php echo $idbloc; ?>"
                                       onclick="return confirm('Supprimer cette image ?')"
                                       style="position:absolute; top:-8px; right:-8px; width:22px; height:22px; background:#ef4444; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; text-decoration:none; line-height:1; box-shadow:0 1px 4px rgba(0,0,0,0.3);" title="Supprimer l'image">×</a>
                                    <?php endif; ?>
                                </div>
                                <?php else: ?>
                                <div style="margin-bottom:1rem; text-align:center;">
                                    <img id="img-preview" src="" style="max-height:100px; max-width:180px; object-fit:contain; border-radius:0.5rem; border:1px solid var(--color-border); display:none;" onerror="this.style.display='none'">
                                    <div id="img-preview-label" style="font-size:0.75rem; color:var(--color-text-muted); margin-top:0.5rem; display:none;"><?php echo $esc($field_label('image_desktop', 'Image Desktop (Défaut)')); ?></div>
                                </div>
                                <?php endif; ?>
                                <div class="form-group">
                                    <label style="font-size:0.75rem; font-weight:600;"><?php echo $esc($field_label('image_desktop', 'Image Desktop (Défaut)')); ?></label>
                                    <input type="file" name="image" accept="image/*" class="admin-input" style="padding:0.4rem;">
                                </div>
                            </div>
                            <?php } ?>

                            <?php if ($f_img_t) { ?>
                            <div class="<?php echo $img_col_class; ?>">
                                <?php if (!empty($data_sc['photo_tablet']) && file_exists('../media/site/' . $data_sc['photo_tablet'])): ?>
                                <div style="margin-bottom:1rem; text-align:center; position:relative; display:inline-block;">
                                    <img src="../media/site/<?php echo $esc($data_sc['photo_tablet']); ?>"
                                         style="max-height:100px; max-width:180px; object-fit:contain; border-radius:0.5rem; border:1px solid var(--color-border); display:block;">
                                    <div style="font-size:0.75rem; color:var(--color-text-muted); margin-top:0.5rem;"><?php echo $esc($field_label('image_tablet', 'Image Tablette (Optionnel)')); ?></div>
                                    <a href="index.php?r=editSectionContent&action=del_photo_t&idsc=<?php echo $idsc; ?>&idb=<?php echo $idbloc; ?>"
                                       onclick="return confirm('Supprimer cette image ?')"
                                       style="position:absolute; top:-8px; right:-8px; width:22px; height:22px; background:#ef4444; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; text-decoration:none; line-height:1; box-shadow:0 1px 4px rgba(0,0,0,0.3);" title="Supprimer l'image">×</a>
                                </div>
                                <?php else: ?>
                                <div style="margin-bottom:1rem; text-align:center;">
                                    <div style="font-size:0.75rem; color:var(--color-text-muted); padding:30px; border:1px dashed var(--color-border); border-radius:0.5rem;">Aucune image<br>tablette</div>
                                </div>
                                <?php endif; ?>
                                <div class="form-group">
                                    <label style="font-size:0.75rem; font-weight:600;"><?php echo $esc($field_label('image_tablet', 'Image Tablette (Optionnel)')); ?></label>
                                    <input type="file" name="photo_tablet" accept="image/*" class="admin-input" style="padding:0.4rem;">
                                </div>
                            </div>
                            <?php } ?>

                            <?php if ($f_img_m) { ?>
                            <div class="<?php echo $img_col_class; ?>">
                                <?php if (!empty($data_sc['photo_mobile']) && file_exists('../media/site/' . $data_sc['photo_mobile'])): ?>
                                <div style="margin-bottom:1rem; text-align:center; position:relative; display:inline-block;">
                                    <img src="../media/site/<?php echo $esc($data_sc['photo_mobile']); ?>"
                                         style="max-height:100px; max-width:180px; object-fit:contain; border-radius:0.5rem; border:1px solid var(--color-border); display:block;">
                                    <div style="font-size:0.75rem; color:var(--color-text-muted); margin-top:0.5rem;"><?php echo $esc($field_label('image_mobile', 'Image Mobile (Optionnel)')); ?></div>
                                    <a href="index.php?r=editSectionContent&action=del_photo_m&idsc=<?php echo $idsc; ?>&idb=<?php echo $idbloc; ?>"
                                       onclick="return confirm('Supprimer cette image ?')"
                                       style="position:absolute; top:-8px; right:-8px; width:22px; height:22px; background:#ef4444; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; text-decoration:none; line-height:1; box-shadow:0 1px 4px rgba(0,0,0,0.3);" title="Supprimer l'image">×</a>
                                </div>
                                <?php else: ?>
                                <div style="margin-bottom:1rem; text-align:center;">
                                    <div style="font-size:0.75rem; color:var(--color-text-muted); padding:30px; border:1px dashed var(--color-border); border-radius:0.5rem;">Aucune image<br>mobile</div>
                                </div>
                                <?php endif; ?>
                                <div class="form-group">
                                    <label style="font-size:0.75rem; font-weight:600;"><?php echo $esc($field_label('image_mobile', 'Image Mobile (Optionnel)')); ?></label>
                                    <input type="file" name="photo_mobile" accept="image/*" class="admin-input" style="padding:0.4rem;">
                                </div>
                            </div>
                            <?php } ?>
                        </div>

                        <?php if ($f_img_path) { ?>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-size:0.8125rem; font-weight:600; display:flex; align-items:center; gap:6px; margin-bottom:0.5rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                                        OU : <?php echo $esc($field_label('image_path', "Chemin relatif de l'image (Desktop)")); ?>
                                    </label>
                                    <input type="text" name="lien_url" id="lien_url_input" class="admin-input"
                                           value="<?php echo $esc($data_sc['lien_url'] ?? ''); ?>"
                                           placeholder="media/products/nom-produit.jpg"
                                           oninput="updateImgPreview(this.value)">
                                    <small style="color:var(--color-text-muted); font-size:0.75rem; display:block; margin-top:4px;">
                                        ✅ Compatible localhost & serveur de production — ne pas mettre l'adresse du site.
                                        <br>Exemple : <code>media/products/image.jpg</code>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>

                    <!-- CONTENT SECTION -->
                    <div class="row">
                        <div class="col-md-6">
                            <?php if ($f_titre) { ?>
                            <div class="form-group">
                                <label class="form-label"><?php echo $esc($field_label('titre', 'Titre / Texte principal')); ?></label>
                                <div class="controls">
                                    <input type="text" name="titre" value="<?php echo $esc($data_sc['titre'] ?? ''); ?>" class="admin-input" placeholder="<?php echo $esc($field_placeholder('titre', 'Ex: Nos Smartphones')); ?>">
                                    <?php if ($field_help('titre')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo $esc($field_help('titre')); ?></small><?php endif; ?>
                                </div>
                            </div>
                            <?php } ?>
                            <?php if ($f_contenu) { ?>
                            <div class="form-group">
                                <label class="form-label"><?php echo $esc($field_label('contenu', 'Contenu / Sous-titre')); ?></label>
                                <div class="controls">
                                    <?php if ($contenu_mode === 'text'): ?>
                                    <input type="text" name="contenu" value="<?php echo $esc($data_sc['contenu'] ?? ''); ?>" class="admin-input" placeholder="<?php echo $esc($field_placeholder('contenu', '')); ?>">
                                    <?php else: ?>
                                    <textarea name="contenu" class="admin-input" rows="<?php echo $contenu_rows; ?>" placeholder="<?php echo $esc($field_placeholder('contenu', '')); ?>"><?php echo $esc($data_sc['contenu'] ?? ''); ?></textarea>
                                    <?php endif; ?>
                                    <?php if ($field_help('contenu')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo $esc($field_help('contenu')); ?></small><?php endif; ?>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="col-md-6">
                            <?php if ($f_lien) { ?>
                            <div class="form-group">
                                <label class="form-label"><?php echo $esc($field_label('lien', 'Lien de destination')); ?></label>
                                <div class="controls">
                                    <input type="text" name="lien" value="<?php echo $esc($data_sc['lien'] ?? ''); ?>" class="admin-input" placeholder="<?php echo $esc($field_placeholder('lien', 'categorie.php?link=smartphones')); ?>">
                                    <?php if ($field_help('lien')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo $esc($field_help('lien')); ?></small><?php endif; ?>
                                </div>
                            </div>
                            <?php } ?>
                            <?php if ($f_tbouton) { ?>
                            <div class="form-group">
                                <label class="form-label"><?php echo $esc($field_label('titre_bouton', 'Texte du bouton (Optionnel)')); ?></label>
                                <div class="controls">
                                    <input type="text" name="titre_bouton" value="<?php echo $esc($data_sc['titre_bouton'] ?? ''); ?>" class="admin-input" placeholder="<?php echo $esc($field_placeholder('titre_bouton', 'Ex: Découvrez, Acheter, Voir plus...')); ?>">
                                    <?php if ($field_help('titre_bouton')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo $esc($field_help('titre_bouton')); ?></small><?php endif; ?>
                                </div>
                            </div>
                            <?php } ?>
                            <?php if ($f_icone) { ?>
                            <div class="form-group">
                                <label class="form-label"><?php echo $esc($field_label('icone', 'Icône FontAwesome')); ?></label>
                                <div class="controls">
                                    <input type="text" name="icone" value="<?php echo $esc($data_sc['icone'] ?? ''); ?>" class="admin-input" placeholder="<?php echo $esc($field_placeholder('icone', 'fa-brands fa-whatsapp')); ?>">
                                    <?php if ($field_help('icone')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo $esc($field_help('icone')); ?></small><?php endif; ?>
                                    <small style="margin-top:0.25rem; display:block;">
                                        <a href="https://fontawesome.com/search?o=r&m=free" target="_blank" style="color:var(--color-primary); text-decoration:underline; font-size:0.75rem;">
                                            Chercher une icône
                                        </a>
                                    </small>
                                </div>
                            </div>
                            <?php } ?>
                            <?php if ($f_ordre) { ?>
                            <div class="form-group">
                                <label class="form-label"><?php echo $esc($field_label('ordre', 'Ordre')); ?></label>
                                <div class="controls">
                                    <input type="number" name="ordre" value="<?php echo intval($data_sc['ordre'] ?? 0); ?>" min="0" class="admin-input" style="max-width:140px;">
                                    <?php if ($field_help('ordre')): ?><small style="color:var(--color-text-muted); font-size:0.75rem; margin-top:4px; display:block;"><?php echo $esc($field_help('ordre')); ?></small><?php endif; ?>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="text-xs-right" style="margin-top:1rem;">
                        <button type="submit" class="admin-btn admin-btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle; margin-right:4px;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Enregistrer
                        </button>
                        <input name="action" type="hidden" id="action" value="mod">
                        <button type="button" class="admin-btn admin-btn-ghost" onclick="location.href='<?php echo $esc($back_url); ?>'">
                            Annuler
                        </button>
                        <input type="hidden" name="id" value="<?php echo $idbloc; ?>" />
                        <input type="hidden" name="idsc" value="<?php echo $idsc; ?>" />
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($enabled_content && $f_img_path): ?>
<script>
function updateImgPreview(val) {
    var img = document.getElementById('img-preview');
    var lbl = document.getElementById('img-preview-label');
    if (!img) return;
    var v = (val || '').trim();
    if (v === '') {
        img.style.display = 'none';
        if (lbl) lbl.style.display = 'none';
        return;
    }
    var src = (/^https?:\/\//i.test(v) || v.charAt(0) === '/') ? v : '../' + v;
    img.src = src;
    img.style.display = 'block';
    if (lbl) lbl.style.display = 'block';
}
(function(){
    var hasPhoto = <?php echo ($f_img_d && !empty($data_sc['photo'])) ? 'true' : 'false'; ?>;
    var inp = document.getElementById('lien_url_input');
    if (inp && inp.value) {
        if (!hasPhoto) {
            updateImgPreview(inp.value);
        }
    }
})();
</script>
<?php endif; ?>
