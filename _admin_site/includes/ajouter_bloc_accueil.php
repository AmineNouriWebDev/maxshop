<?php
if (isset($_POST['action']) && $_POST['action'] == 'ajt') {
    $type_section = intval($_POST['type_section'] ?? 0);
    $valid_type = false;
    $res_types = executeRequete("SELECT `id` FROM `liste_sections` ORDER BY `id` ASC");
    while ($row_type = mysqli_fetch_assoc($res_types)) {
        if (intval($row_type['id']) === $type_section) {
            $valid_type = true;
            break;
        }
    }
    if (!$valid_type) {
        ?>
        <script>window.location = 'index.php?r=nbloc_accueil';</script>
        <?php
        exit;
    }

    $type_cfg = bloc_type_config($type_section);
    $fields_cfg = isset($type_cfg['fields']) ? $type_cfg['fields'] : [];
    $post_field = function ($field, $fallback = '') use ($fields_cfg) {
        if (!in_array($field, $fields_cfg, true)) {
            return $fallback;
        }
        if (!isset($_POST[$field]) || is_array($_POST[$field])) {
            return $fallback;
        }
        return formReception($_POST[$field]);
    };
    $post_bool = function ($field, $fallback = '0') use ($fields_cfg) {
        if (!in_array($field, $fields_cfg, true)) {
            return $fallback;
        }
        if (!isset($_POST[$field])) {
            return $fallback;
        }
        return ((string) $_POST[$field] === '1') ? '1' : '0';
    };

    $titre             = $post_field('titre', '');
    $contenu           = $post_field('contenu', '');
    $ancre             = $post_field('ancre', '');
    $lien              = $post_field('lien', '');
    $icone             = $post_field('icone', '');
    $badge_titre       = $post_field('badge_titre', '');
    $affichage_titre   = $post_bool('affichage_titre', '0');
    $affichage_accueil = $post_bool('affichage_accueil', '0');
    $num_col           = in_array('num_col', $fields_cfg, true) ? intval($_POST['num_col'] ?? 4) : 4;
    if ($num_col <= 0) {
        $num_col = 4;
    }
    $num_rows          = in_array('num_rows', $fields_cfg, true) ? intval($_POST['num_rows'] ?? 2) : 2;
    if ($num_rows < 1) {
        $num_rows = 2;
    }
    $ordre             = in_array('ordre', $fields_cfg, true) && isset($_POST['ordre']) && trim((string) $_POST['ordre']) !== ''
        ? intval($_POST['ordre'])
        : intval(afficheMaxOrdre('bloc_accueil', 1));
    $etat              = ((string) ($_POST['etat'] ?? '1') === '0') ? '0' : '1';
    $datec             = timestampTD(date("d/m/Y H:i:s"));
    $auteur            = formReception(auteur_id());
    $options           = formReception(bloc_options_from_post());

    $requete = 'INSERT INTO `bloc_accueil`
    (`titre`, `contenu`, `ancre`, `lien`, `icone`, `badge_titre`, `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`, `type_section`, `ordre`, `etat`, `auteur`, `datecreation`, `options`)
    VALUES
    ("' . $titre . '", "' . $contenu . '", "' . $ancre . '", "' . $lien . '", "' . $icone . '", "' . $badge_titre . '", "' . $affichage_titre . '", "' . $affichage_accueil . '", "' . $num_col . '", "' . $num_rows . '", "' . intval($type_section) . '", "' . $ordre . '", "' . $etat . '", "' . $auteur . '", "' . $datec . '", "' . $options . '")';
    executeRequete($requete);
    $idb = intval(mysqli_insert_id($connexion));

    if (in_array('photo', $fields_cfg, true) && isset($_FILES['photo'])) {
        $photo = bloc_store_image_upload($_FILES['photo'], $idb . '-bloc');
        if ($photo !== '') {
            executeRequete('UPDATE `bloc_accueil` SET `photo`="' . $photo . '" WHERE `id`="' . $idb . '"');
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

$default_num_col = 4;
$default_rows    = 2;
$default_ordre   = afficheMaxOrdre('bloc_accueil', 1);
?>
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                        <div class="admin-card-header">
                            <div class="admin-card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.5rem; height:1.5rem; color:var(--color-primary);">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                </svg>
                                Ajouter bloc accueil
                            </div>
                        </div>
                        <div class="admin-card-body">
                          <form id="form_validation" method="POST" enctype="multipart/form-data">
                                    <div class="admin-form-group">
                                        <label>Type de section <span class="text-danger">*</span></label>
                                        <div class="controls">
                                            <select name="type_section" id="type_section_select" required class="admin-input">
                                                <option value="" selected="selected">-- Sélectionnez un type de bloc --</option>
                                                <?php
                                                $req = 'SELECT * FROM `liste_sections` ORDER BY `id` ASC';
                                                $res = executeRequete($req);
                                                while ($data = mysqli_fetch_array($res)) {
                                                    ?>
                                                    <option value="<?php echo intval($data['id']); ?>"><?php echo htmlspecialchars(afficheChamp($data['titre'])); ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="admin-form-group" style="background:color-mix(in srgb, var(--color-primary) 4%, transparent); border:1px solid color-mix(in srgb, var(--color-primary) 18%, transparent); border-radius:0.625rem; padding:0.9rem 1rem;">
                                        <div style="font-weight:700; color:var(--color-primary); margin-bottom:0.25rem;">
                                            <span id="bloc-type-label">Type non sélectionné</span>
                                        </div>
                                        <p id="bloc-type-description" style="margin:0; color:var(--color-text-secondary); font-size:0.8125rem; line-height:1.5;">
                                            Sélectionnez un type de section : les champs et options adaptés apparaîtront.
                                        </p>
                                    </div>

                                    <div class="admin-form-group bloc-type-field" data-bloc-fields="titre" style="display:none;">
                                        <label><span data-bloc-label-field="titre">Titre</span> <span class="text-danger">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="titre" value="" class="admin-input" required data-validation-required-message="Ce champ est obligatoire">
                                        </div>
                                    </div>
                                    <input type="hidden" name="contenu" value="">

                                    <div class="row bloc-type-field" data-bloc-fields="photo" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="photo">Image / Visuel principal (optionnel)</span></label>
                                                <div class="controls">
                                                    <input type="file" name="photo" accept="image/*" class="admin-input">
                                                    <small class="form-text text-muted">Formats acceptés : JPG, PNG, GIF, WEBP — conversion WebP automatique.</small>
                                                    <small class="form-text text-muted" data-bloc-help-field="photo" style="display:none;"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="affichage_titre" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>Affichage titre :</label>
                                                <fieldset class="controls">
                                                    <label class="custom-control custom-radio">
                                                        <input type="radio" value="1" name="affichage_titre" id="new_aff_titre_1" class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description">Oui</span>
                                                    </label>
                                                    <label class="custom-control custom-radio">
                                                        <input type="radio" value="0" name="affichage_titre" id="new_aff_titre_0" class="custom-control-input" checked> <span class="custom-control-indicator"></span> <span class="custom-control-description">Non</span>
                                                    </label>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="affichage_accueil" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>Affichage accueil :</label>
                                                <fieldset class="controls">
                                                    <label class="custom-control custom-radio">
                                                        <input type="radio" value="1" name="affichage_accueil" id="new_aff_accueil_1" class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description">Oui</span>
                                                    </label>
                                                    <label class="custom-control custom-radio">
                                                        <input type="radio" value="0" name="affichage_accueil" id="new_aff_accueil_0" class="custom-control-input" checked> <span class="custom-control-indicator"></span> <span class="custom-control-description">Non</span>
                                                    </label>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="num_col num_rows" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="num_col">Nombre d'éléments par ligne</span></label>
                                                <div class="controls">
                                                    <select name="num_col" class="admin-input">
                                                        <option value="12">1 élément</option>
                                                        <option value="6">2 éléments</option>
                                                        <option value="4" selected>3 éléments</option>
                                                        <option value="3">4 éléments</option>
                                                        <option value="5">5 éléments</option>
                                                        <option value="2">6 éléments</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="num_rows">Nombre de rangées</span></label>
                                                <div class="controls">
                                                    <select name="num_rows" class="admin-input">
                                                        <?php for ($i = 1; $i <= 10; $i++) { ?>
                                                            <option value="<?php echo $i; ?>" <?php if ($i == $default_rows) echo 'selected'; ?>><?php echo $i; ?> rangée<?php echo ($i > 1 ? 's' : ''); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="ancre" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="ancre">Ancre</span></label>
                                                <div class="controls">
                                                    <input type="text" name="ancre" value="" class="admin-input">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="lien" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="lien">Lien</span></label>
                                                <div class="controls">
                                                    <input type="text" name="lien" value="" class="admin-input">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="icone" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="icone">Icône ou classe FontAwesome (ex: fa-solid fa-truck)</span></label>
                                                <div class="controls">
                                                    <input type="text" name="icone" placeholder="fa-brands fa-whatsapp, fa-solid fa-shield..." class="admin-input">
                                                    <small class="form-text text-muted" style="margin-top:0.25rem;">
                                                        <a href="https://fontawesome.com/search?o=r&m=free" target="_blank" style="color:var(--color-primary); text-decoration:underline;">
                                                            Chercher une icône FontAwesome gratuite
                                                        </a>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="badge_titre" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label><span data-bloc-label-field="badge_titre">Titre du badge (ex: Promo, Offres Flash)</span></label>
                                                <div class="controls">
                                                    <input type="text" name="badge_titre" value="" placeholder="Promo..." class="admin-input">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="ordre" style="display:none;">
                                        <div class="col-md-2">
                                            <div class="admin-form-group">
                                                <label>Ordre</label>
                                                <div class="controls">
                                                    <input type="number" name="ordre" value="<?php echo $default_ordre; ?>" class="admin-input">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row bloc-type-field" data-bloc-fields="etat" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="admin-form-group">
                                                <label>Etat</label>
                                                <div class="controls">
                                                    <select name="etat" id="select" class="admin-input">
                                                        <option value="1" selected="selected">Actif</option>
                                                        <option value="0">Inactif</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php $bloc_id = 0; include __DIR__ . '/bloc_options_fields.php'; ?>

                                <div class="col-sm-12">
                                    <button class="admin-btn admin-btn-primary" type="submit">Enregistrer</button>
                                    <button class="admin-btn admin-btn-primary" type="reset" onclick="location.href='index.php?r=bloc_accueil'">Annuler</button>
                                    <input name="action" type="hidden" id="action" value="ajt">
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
      $(document).ready(function(){
	   $("#leftsidebar .menu .list li#contenu").addClass('active');
      });
   </script>
