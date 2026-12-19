<!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- Row -->
<?php
// Migrations automatiques (s'exécutent si les colonnes manquent)
$res_mig1 = executeRequete("SHOW COLUMNS FROM liste_produits LIKE 'idproduit'");
if (mysqli_num_rows($res_mig1) == 0) executeRequete("ALTER TABLE liste_produits ADD idproduit INT(11) DEFAULT 0");

$res_mig2 = executeRequete("SHOW COLUMNS FROM bloc_accueil LIKE 'badge_titre'");
if (mysqli_num_rows($res_mig2) == 0) executeRequete("ALTER TABLE bloc_accueil ADD badge_titre VARCHAR(255) DEFAULT ''");

$bloc_id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
if ($bloc_id <= 0) {
    ?>
    <script>window.location = 'index.php?r=bloc_accueil';</script>
    <?php
    exit;
}

$req_bloc = executeRequete("SELECT * FROM `bloc_accueil` WHERE `id` = '" . $bloc_id . "' LIMIT 1");
$bloc = $req_bloc ? mysqli_fetch_assoc($req_bloc) : null;
if (!$bloc) {
    ?>
    <script>window.location = 'index.php?r=bloc_accueil';</script>
    <?php
    exit;
}
$bloc_id = intval($bloc['id']);

if (isset($_GET['supp_photo']) && intval($_GET['supp_photo']) === 1) {
    supprimerImageBloc($bloc_id);
    ?>
    <script>window.location = 'index.php?r=mbloc_accueil&id=<?php echo $bloc_id; ?>';</script>
    <?php
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'mod') {
    $type_cur    = (string) ($bloc['type_section'] ?? '0');
    $type_cfg_cur = bloc_type_config($type_cur);
    $type_section = intval($type_cur);

    if (empty($type_cfg_cur['lock_type'])) {
        $posted_type = intval($_POST['type_section'] ?? $type_section);
        $valid_type = false;
        $res_types = executeRequete("SELECT `id` FROM `liste_sections` ORDER BY `id` ASC");
        while ($row_type = mysqli_fetch_assoc($res_types)) {
            if (intval($row_type['id']) === $posted_type) {
                $valid_type = true;
                break;
            }
        }
        if ($valid_type) {
            $type_section = $posted_type;
        }
    }

    $post_or_row = function ($key, $fallback = '') use ($bloc) {
        if (array_key_exists($key, $_POST)) {
            return is_array($_POST[$key]) ? '' : (string) $_POST[$key];
        }
        return isset($bloc[$key]) ? (string) $bloc[$key] : (string) $fallback;
    };
    $post_bool = function ($key, $fallback = '0') use ($bloc) {
        if (array_key_exists($key, $_POST)) {
            return ((string) $_POST[$key] === '1') ? '1' : '0';
        }
        $existing = isset($bloc[$key]) ? (string) $bloc[$key] : (string) $fallback;
        return ($existing === '1') ? '1' : '0';
    };

    $titre             = formReception($post_or_row('titre', ''));
    $contenu           = formReception($post_or_row('contenu', ''));
    $ancre             = formReception($post_or_row('ancre', ''));
    $lien              = formReception($post_or_row('lien', ''));
    $icone             = formReception($post_or_row('icone', ''));
    $badge_titre       = formReception($post_or_row('badge_titre', ''));
    $affichage_titre   = $post_bool('affichage_titre', '0');
    $affichage_accueil = $post_bool('affichage_accueil', '0');
    $num_col           = intval($post_or_row('num_col', '4'));
    $num_rows          = intval($post_or_row('num_rows', '2'));
    if ($num_rows < 1) {
        $num_rows = 2;
    }
    $ordre             = intval($post_or_row('ordre', '0'));
    $etat              = $post_bool('etat', '0');
    $options           = formReception(bloc_options_from_post());

    $requete = "UPDATE `bloc_accueil` SET
        `titre`=\"" . $titre . "\",
        `type_section`=\"" . intval($type_section) . "\",
        `contenu`=\"" . $contenu . "\",
        `num_col`=\"" . $num_col . "\",
        `num_rows`=\"" . $num_rows . "\",
        `ancre`=\"" . $ancre . "\",
        `lien`=\"" . $lien . "\",
        `icone`=\"" . $icone . "\",
        `badge_titre`=\"" . $badge_titre . "\",
        `ordre`=\"" . $ordre . "\",
        `affichage_titre`=\"" . $affichage_titre . "\",
        `affichage_accueil`=\"" . $affichage_accueil . "\",
        `etat`=\"" . $etat . "\",
        `options`=\"" . $options . "\"
        WHERE `id`=\"" . $bloc_id . "\"";
    executeRequete($requete);

    $type_cfg_new = bloc_type_config($type_section);
    if (in_array('photo', $type_cfg_new['fields'], true) && isset($_FILES['photo'])) {
        $photo = bloc_store_image_upload($_FILES['photo'], $bloc_id . '-bloc');
        if ($photo !== '') {
            executeRequete('UPDATE `bloc_accueil` SET `photo`="' . $photo . '" WHERE `id`="' . $bloc_id . '"');
        }
    }
    ?>
    <script language="javascript">
    <!--
        window.location = 'index.php?r=bloc_accueil';
    -->
    </script>
    <?php
    exit;
}

$type_cur     = (string) ($bloc['type_section'] ?? '0');
$type_cfg     = bloc_type_config($type_cur);
$fields_cfg   = isset($type_cfg['fields']) ? $type_cfg['fields'] : [];
$labels_cfg   = isset($type_cfg['labels']) ? $type_cfg['labels'] : [];
$helps_cfg    = isset($type_cfg['help']) ? $type_cfg['help'] : [];
$show_field   = function ($field) use ($fields_cfg) {
    return in_array($field, $fields_cfg, true);
};
$field_style  = function ($field) use ($show_field) {
    return $show_field($field) ? '' : ' style="display:none;"';
};
$field_label  = function ($field, $fallback) use ($labels_cfg) {
    return (isset($labels_cfg[$field]) && $labels_cfg[$field] !== '') ? $labels_cfg[$field] : $fallback;
};
$field_help   = function ($field) use ($helps_cfg) {
    return isset($helps_cfg[$field]) ? $helps_cfg[$field] : '';
};
$admin_links  = bloc_type_admin_links($type_cur, $bloc_id);

$cur_titre       = (string) ($bloc['titre'] ?? '');
$cur_contenu     = (string) ($bloc['contenu'] ?? '');
$cur_ancre       = (string) ($bloc['ancre'] ?? '');
$cur_lien        = (string) ($bloc['lien'] ?? '');
$cur_icone       = (string) ($bloc['icone'] ?? '');
$cur_badge       = (string) ($bloc['badge_titre'] ?? '');
$cur_aff_titre   = ((string) ($bloc['affichage_titre'] ?? '0') === '1') ? '1' : '0';
$cur_aff_accueil = ((string) ($bloc['affichage_accueil'] ?? '0') === '1') ? '1' : '0';
$cur_num_col     = (string) ($bloc['num_col'] ?? '4');
if ($cur_num_col === '') {
    $cur_num_col = '4';
}
$cur_rows        = intval($bloc['num_rows'] ?? 2);
if ($cur_rows < 1) {
    $cur_rows = 2;
}
$cur_ordre       = intval($bloc['ordre'] ?? 0);
$cur_etat        = ((string) ($bloc['etat'] ?? '0') === '1') ? '1' : '0';
$cur_photo       = (string) ($bloc['photo'] ?? '');
?>
                <div class="row">
                    <div class="col-12">
                        <div class="admin-card">
                        <div class="admin-card-header">
                            <div class="admin-card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.5rem; height:1.5rem; color:var(--color-primary);">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                </svg>
                                Modifier bloc accueil
                            </div>
                        </div>
                        <div class="admin-card-body">
                                <form method="POST" enctype="multipart/form-data" novalidate="novalidate">
                                    <div class="admin-form-group">
                                        <label>Type de section <span class="text-danger">*</span></label>
                                        <div class="controls">
                                            <?php if (!empty($type_cfg['lock_type'])): ?>
                                                <input type="text" class="admin-input" value="<?php echo htmlspecialchars($type_cfg['label']); ?>" disabled>
                                                <input type="hidden" name="type_section" id="type_section_select" value="<?php echo htmlspecialchars($type_cur); ?>">
                                                <small class="form-text text-muted">Le type de ce bloc est verrouillé.</small>
                                            <?php else: ?>
                                                <select name="type_section" id="type_section_select" required class="admin-input">
                                                    <option value="0">-- Sélectionnez --</option>
                                                    <?php
                                                    $req_types = executeRequete("SELECT * FROM `liste_sections` ORDER BY `id` ASC");
                                                    while ($type_row = mysqli_fetch_assoc($req_types)) {
                                                        ?>
                                                        <option value="<?php echo intval($type_row['id']); ?>" <?php if ((string) $type_row['id'] === $type_cur) echo 'selected'; ?>><?php echo htmlspecialchars(afficheChamp($type_row['titre'])); ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="admin-form-group" style="background:color-mix(in srgb, var(--color-primary) 4%, transparent); border:1px solid color-mix(in srgb, var(--color-primary) 18%, transparent); border-radius:0.625rem; padding:0.9rem 1rem;">
                                        <div style="font-weight:700; color:var(--color-primary); margin-bottom:0.25rem;">
                                            <span id="bloc-type-label"><?php echo htmlspecialchars($type_cfg['label']); ?></span>
                                        </div>
                                        <p id="bloc-type-description" style="margin:0; color:var(--color-text-secondary); font-size:0.8125rem; line-height:1.5;">
                                            <?php echo htmlspecialchars($type_cfg['description']); ?>
                                        </p>
                                        <?php if (!empty($admin_links)): ?>
                                        <div id="bloc-type-links" style="margin-top:0.75rem; display:flex; flex-wrap:wrap; gap:0.5rem;">
                                            <?php foreach ($admin_links as $link_idx => $admin_link): ?>
                                                <a href="<?php echo htmlspecialchars($admin_link['url']); ?>" class="admin-btn <?php echo $link_idx === 0 ? 'admin-btn-primary' : 'admin-btn-ghost'; ?>" style="padding:0.45rem 0.85rem; font-size:0.8125rem; text-decoration:none;">
                                                    <i class="fa <?php echo htmlspecialchars($admin_link['icon']); ?>" style="margin-right:0.35rem;"></i><?php echo htmlspecialchars($admin_link['label']); ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="admin-form-group bloc-type-field" data-bloc-fields="titre"<?php echo $field_style('titre'); ?>>
                                        <label><span data-bloc-label-field="titre"><?php echo htmlspecialchars($field_label('titre', 'Titre')); ?></span> <span class="text-danger">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="titre" value="<?php echo htmlspecialchars($cur_titre); ?>" class="admin-input" required data-validation-required-message="Ce champ est obligatoire">
                                            <small class="form-text text-muted" data-bloc-help-field="titre"<?php echo $field_help('titre') === '' ? ' style="display:none;"' : ''; ?>><?php echo htmlspecialchars($field_help('titre')); ?></small>
                                        </div>
                                    </div>

                                    <?php if ($show_field('contenu')): ?>
                                    <div class="admin-form-group bloc-type-field" data-bloc-fields="contenu">
                                        <label><span data-bloc-label-field="contenu"><?php echo htmlspecialchars($field_label('contenu', 'Contenu / Sous-titre')); ?></span></label>
                                        <div class="controls">
                                            <textarea id="editor1" name="contenu" class="admin-input" rows="5"><?php echo htmlspecialchars($cur_contenu); ?></textarea>
                                            <small class="form-text text-muted" data-bloc-help-field="contenu"<?php echo $field_help('contenu') === '' ? ' style="display:none;"' : ''; ?>><?php echo htmlspecialchars($field_help('contenu')); ?></small>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                        <input type="hidden" name="contenu" value="<?php echo htmlspecialchars($cur_contenu); ?>">
                                    <?php endif; ?>

                                    <div class="row bloc-type-field" data-bloc-fields="photo"<?php echo $field_style('photo'); ?>>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="photo"><?php echo htmlspecialchars($field_label('photo', 'Image')); ?></span></label>
                                                <?php if ($cur_photo !== ''): ?>
                                                    <div style="position:relative; display:inline-block; margin-bottom:10px;">
                                                        <img src="../media/site/<?php echo htmlspecialchars($cur_photo); ?>" style="max-width:150px; border:1px solid #ddd; border-radius:4px; padding:4px;" />
                                                        <a href="index.php?r=mbloc_accueil&id=<?php echo $bloc_id; ?>&supp_photo=1"
                                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette image ?')"
                                                           style="position:absolute; top:-10px; right:-10px; background:#ef5350; color:white; border-radius:50%; width:22px; height:22px; display:flex; align-items:center; justify-content:center; text-decoration:none; box-shadow:0 2px 5px rgba(0,0,0,0.2); transition: transform 0.2s;"
                                                           onmouseover="this.style.transform='scale(1.1)'"
                                                           onmouseout="this.style.transform='scale(1)'">
                                                            <i class="fa fa-times" style="font-size:12px;"></i>
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="controls">
                                                    <input type="file" name="photo" accept="image/*" class="admin-input">
                                                    <small class="form-text text-muted">Formats acceptés : JPG, PNG, GIF, WEBP — conversion WebP automatique.</small>
                                                    <small class="form-text text-muted" data-bloc-help-field="photo"<?php echo $field_help('photo') === '' ? ' style="display:none;"' : ''; ?>><?php echo htmlspecialchars($field_help('photo')); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="affichage_titre"<?php echo $field_style('affichage_titre'); ?>>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>Affichage titre :</label>
                                                <fieldset class="controls">
                                                    <label class="custom-control custom-radio">
                                                        <input type="radio" value="1" name="affichage_titre" id="aff_titre_1" class="custom-control-input" <?php if ($cur_aff_titre === '1') echo 'checked'; ?>> <span class="custom-control-indicator"></span> <span class="custom-control-description">Oui</span>
                                                    </label>
                                                    <label class="custom-control custom-radio">
                                                        <input type="radio" value="0" name="affichage_titre" id="aff_titre_0" class="custom-control-input" <?php if ($cur_aff_titre !== '1') echo 'checked'; ?>> <span class="custom-control-indicator"></span> <span class="custom-control-description">Non</span>
                                                    </label>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="affichage_accueil"<?php echo $field_style('affichage_accueil'); ?>>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>Affichage accueil :</label>
                                                <fieldset class="controls">
                                                    <label class="custom-control custom-radio">
                                                        <input type="radio" value="1" name="affichage_accueil" id="aff_accueil_1" class="custom-control-input" <?php if ($cur_aff_accueil === '1') echo 'checked'; ?>> <span class="custom-control-indicator"></span> <span class="custom-control-description">Oui</span>
                                                    </label>
                                                    <label class="custom-control custom-radio">
                                                        <input type="radio" value="0" name="affichage_accueil" id="aff_accueil_0" class="custom-control-input" <?php if ($cur_aff_accueil !== '1') echo 'checked'; ?>> <span class="custom-control-indicator"></span> <span class="custom-control-description">Non</span>
                                                    </label>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="num_col num_rows"<?php echo $field_style('num_col'); ?>>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="num_col"><?php echo htmlspecialchars($field_label('num_col', "Nombre d'éléments par ligne")); ?></span></label>
                                                <div class="controls">
                                                    <select name="num_col" class="admin-input">
                                                        <option value="12" <?php if ($cur_num_col === '12') echo 'selected'; ?>>1 élément</option>
                                                        <option value="6" <?php if ($cur_num_col === '6') echo 'selected'; ?>>2 éléments</option>
                                                        <option value="4" <?php if ($cur_num_col === '4') echo 'selected'; ?>>3 éléments</option>
                                                        <option value="3" <?php if ($cur_num_col === '3') echo 'selected'; ?>>4 éléments</option>
                                                        <option value="5" <?php if ($cur_num_col === '5') echo 'selected'; ?>>5 éléments</option>
                                                        <option value="2" <?php if ($cur_num_col === '2') echo 'selected'; ?>>6 éléments</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="num_rows"><?php echo htmlspecialchars($field_label('num_rows', 'Nombre de rangées')); ?></span></label>
                                                <div class="controls">
                                                    <select name="num_rows" class="admin-input">
                                                        <?php for ($i = 1; $i <= 10; $i++) { ?>
                                                            <option value="<?php echo $i; ?>" <?php if ($cur_rows == $i) echo 'selected'; ?>><?php echo $i; ?> rangée<?php echo ($i > 1 ? 's' : ''); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="ancre"<?php echo $field_style('ancre'); ?>>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="ancre"><?php echo htmlspecialchars($field_label('ancre', 'Ancre')); ?></span> <small style="color:var(--color-text-muted); font-weight:400;">(Identifiant HTML pour liens internes, ex: #promo)</small></label>
                                                <div class="controls">
                                                    <input type="text" name="ancre" value="<?php echo htmlspecialchars($cur_ancre); ?>" class="admin-input">
                                                    <small class="form-text text-muted" data-bloc-help-field="ancre"<?php echo $field_help('ancre') === '' ? ' style="display:none;"' : ''; ?>><?php echo htmlspecialchars($field_help('ancre')); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="lien"<?php echo $field_style('lien'); ?>>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="lien"><?php echo htmlspecialchars($field_label('lien', 'Lien')); ?></span></label>
                                                <div class="controls">
                                                    <input type="text" name="lien" value="<?php echo htmlspecialchars($cur_lien); ?>" class="admin-input">
                                                    <small class="form-text text-muted" data-bloc-help-field="lien"<?php echo $field_help('lien') === '' ? ' style="display:none;"' : ''; ?>><?php echo htmlspecialchars($field_help('lien')); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 bloc-type-field" data-bloc-fields="icone"<?php echo $field_style('icone'); ?>>
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="icone"><?php echo htmlspecialchars($field_label('icone', 'Icône ou classe FontAwesome (ex: fa-solid fa-truck, fa-solid fa-bolt)')); ?></span></label>
                                                <div class="controls">
                                                    <input type="text" name="icone" value="<?php echo htmlspecialchars($cur_icone); ?>" placeholder="fa-brands fa-whatsapp, fa-solid fa-shield..." class="admin-input">
                                                    <small class="form-text text-muted" data-bloc-help-field="icone"<?php echo $field_help('icone') === '' ? ' style="display:none;"' : ''; ?>><?php echo htmlspecialchars($field_help('icone')); ?></small>
                                                    <small class="form-text text-muted" style="margin-top:0.25rem;">
                                                        <a href="https://fontawesome.com/search?o=r&m=free" target="_blank" style="color:var(--color-primary); text-decoration:underline;">
                                                            Chercher une icône FontAwesome gratuite
                                                        </a>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 bloc-type-field" data-bloc-fields="badge_titre"<?php echo $field_style('badge_titre'); ?>>
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="badge_titre"><?php echo htmlspecialchars($field_label('badge_titre', 'Titre du badge (ex: Promo, Offres Flash)')); ?></span></label>
                                                <div class="controls">
                                                    <input type="text" name="badge_titre" value="<?php echo htmlspecialchars($cur_badge); ?>" placeholder="Promo..." class="admin-input">
                                                    <small class="form-text text-muted" data-bloc-help-field="badge_titre"<?php echo $field_help('badge_titre') === '' ? ' style="display:none;"' : ''; ?>><?php echo htmlspecialchars($field_help('badge_titre')); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="ordre"<?php echo $field_style('ordre'); ?>>
                                        <div class="col-md-2">
                                            <div class="admin-form-group">
                                                <label>Ordre</label>
                                                <div class="controls">
                                                    <input type="number" name="ordre" value="<?php echo $cur_ordre; ?>" class="admin-input">
                                                </div>
                                                <small class="form-text text-muted">Glisser-déposer depuis la liste des blocs pour réorganiser.</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="etat"<?php echo $field_style('etat'); ?>>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>Etat</label>
                                                <div class="controls">
                                                    <select name="etat" id="select" class="admin-input">
                                                        <option value="1" <?php if ($cur_etat === '1') echo 'selected'; ?>>Actif</option>
                                                        <option value="0" <?php if ($cur_etat !== '1') echo 'selected'; ?>>Inactif</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php include __DIR__ . '/bloc_options_fields.php'; ?>

                                    <div class="text-xs-right">
                                        <button type="submit" class="btn btn-info">Enregistrer</button>
                                        <button type="reset" class="btn btn-inverse" onclick="location.href='index.php?r=bloc_accueil'">Annuler</button>
                                        <input name="action" type="hidden" id="action" value="mod">
                                        <input type="hidden" name="id" value="<?php echo $bloc_id; ?>">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
