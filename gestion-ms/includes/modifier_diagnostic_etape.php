<?php
require_once dirname(__DIR__, 2) . '/includes/diagnostic-schema.php';
diagnostic_ensure_schema();

$id = intval($_GET['id']);
$formulaires = diagnostic_get_formulaires(false);
$cats_list = [];
$resCats = executeRequete("SELECT id, titre FROM `categories_blog` WHERE `etat`='1' ORDER BY `titre` ASC");
while ($resCats && ($c = mysqli_fetch_assoc($resCats))) {
    $cats_list[] = ['id' => intval($c['id']), 'titre' => afficheChamp($c['titre'])];
}

// Ajout d'une option avec critères de recommandation
if (isset($_POST['action']) && $_POST['action'] === 'add_option') {
    $label   = formReception($_POST['label']);
    $valeur  = formReception($_POST['valeur'] ?: $_POST['label']);
    $icone   = formReception($_POST['icone'] ?? '');
    $ordre   = intval($_POST['ordre'] ?? 10);
    $ccat    = intval($_POST['critere_categorie'] ?? 0);
    $cmot    = formReception($_POST['critere_motcle'] ?? '');
    $cpmin   = (isset($_POST['critere_prix_min']) && $_POST['critere_prix_min'] !== '') ? floatval($_POST['critere_prix_min']) : null;
    $cpmax   = (isset($_POST['critere_prix_max']) && $_POST['critere_prix_max'] !== '') ? floatval($_POST['critere_prix_max']) : null;
    $pminSql = $cpmin !== null ? $cpmin : 'NULL';
    $pmaxSql = $cpmax !== null ? $cpmax : 'NULL';

    executeRequete("INSERT INTO `diagnostic_options` (id_etape, label, valeur, icone, ordre, critere_categorie, critere_motcle, critere_prix_min, critere_prix_max)
                    VALUES ('$id','$label','$valeur','$icone','$ordre',$ccat,'$cmot',$pminSql,$pmaxSql)");
    echo "<script>window.location.href='index.php?r=mdiagnostic_etape&id=$id';</script>";
    exit;
}

// Modification de l'étape
if (isset($_POST['action']) && $_POST['action'] === 'modif') {
    $id_formulaire  = max(1, intval($_POST['id_formulaire'] ?? 1));
    $question       = formReception($_POST['question']);
    $sous_titre     = formReception($_POST['sous_titre'] ?? '');
    $champ          = formReception($_POST['champ']);
    $choix_multiple = intval($_POST['choix_multiple'] ?? 0);
    $avance_auto    = intval($_POST['avance_auto'] ?? 1);
    $ordre          = intval($_POST['ordre'] ?? 0);
    $etat           = intval($_POST['etat'] ?? 1);
    executeRequete("UPDATE `diagnostic_etapes` SET
        id_formulaire=$id_formulaire, question='$question', sous_titre='$sous_titre', champ='$champ',
        choix_multiple='$choix_multiple', avance_auto='$avance_auto',
        ordre='$ordre', etat='$etat'
        WHERE id='$id'");
    echo "<script>window.location.href='index.php?r=diagnostic_etapes&form_id=$id_formulaire';</script>";
    exit;
}

// Modification inline d'une option (AJAX)
if (isset($_POST['action']) && $_POST['action'] === 'update_option') {
    $oid  = intval($_POST['oid']);
    $f    = $_POST['field'] ?? '';
    $val  = $_POST['value'] ?? '';
    $allowed = ['label', 'valeur', 'icone', 'ordre', 'critere_categorie', 'critere_motcle', 'critere_prix_min', 'critere_prix_max'];
    if (in_array($f, $allowed, true)) {
        if (in_array($f, ['critere_prix_min', 'critere_prix_max'], true)) {
            $sqlVal = ($val === '' || $val === null) ? 'NULL' : floatval($val);
            executeRequete("UPDATE `diagnostic_options` SET `$f`=$sqlVal WHERE id=$oid AND id_etape=$id");
        } elseif ($f === 'critere_categorie' || $f === 'ordre') {
            $sqlVal = intval($val);
            executeRequete("UPDATE `diagnostic_options` SET `$f`=$sqlVal WHERE id=$oid AND id_etape=$id");
        } else {
            $sqlVal = formReception($val);
            executeRequete("UPDATE `diagnostic_options` SET `$f`='$sqlVal' WHERE id=$oid AND id_etape=$id");
        }
        echo json_encode(['ok' => true]);
        exit;
    }
}

$res = executeRequete("SELECT * FROM diagnostic_etapes WHERE id=$id");
$etape = mysqli_fetch_assoc($res);
if (!$etape) { echo "<p>Étape introuvable.</p>"; exit; }

$options = [];
$resO = executeRequete("SELECT * FROM diagnostic_options WHERE id_etape=$id ORDER BY ordre ASC");
while ($resO && ($o = mysqli_fetch_assoc($resO))) $options[] = $o;
$next_opt_ordre = empty($options) ? 10 : (max(array_column($options, 'ordre')) + 10);
$backFormId = intval($etape['id_formulaire'] ?? 1);
?>
<div class="row">
  <div class="col-12">
    <div class="admin-card" style="margin-bottom:1.5rem;">
      <div class="admin-card-header">
        <div class="admin-card-title">Modifier l'étape — Questionnaire &amp; Recommandation</div>
        <a href="index.php?r=diagnostic_etapes&form_id=<?php echo $backFormId; ?>" class="admin-btn admin-btn-ghost" style="font-size:0.8rem;">← Retour</a>
      </div>
      <div class="admin-card-body">
        <form method="POST">
          <input type="hidden" name="action" value="modif">
          <div class="row">
            <div class="col-md-4">
              <div class="admin-form-group">
                <label>Questionnaire</label>
                <select name="id_formulaire" class="admin-input">
                  <?php foreach ($formulaires as $f): ?>
                    <option value="<?php echo intval($f['id']); ?>" <?php echo intval($f['id']) === $backFormId ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($f['titre']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-8">
              <div class="admin-form-group">
                <label>Question <span class="text-danger">*</span></label>
                <input type="text" name="question" class="admin-input" required value="<?php echo htmlspecialchars($etape['question']); ?>">
              </div>
            </div>
          </div>
          <div class="admin-form-group">
            <label>Sous-titre</label>
            <input type="text" name="sous_titre" class="admin-input" value="<?php echo htmlspecialchars($etape['sous_titre'] ?? ''); ?>">
          </div>
          <div class="row">
            <div class="col-md-3">
              <div class="admin-form-group">
                <label>Nom du champ</label>
                <input type="text" name="champ" class="admin-input" value="<?php echo htmlspecialchars($etape['champ']); ?>">
              </div>
            </div>
            <div class="col-md-3">
              <div class="admin-form-group">
                <label>Type</label>
                <select name="choix_multiple" class="admin-input">
                  <option value="0" <?php echo !$etape['choix_multiple'] ? 'selected' : ''; ?>>Choix unique</option>
                  <option value="1" <?php echo $etape['choix_multiple'] ? 'selected' : ''; ?>>Multi-choix</option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="admin-form-group">
                <label>Auto-avance</label>
                <select name="avance_auto" class="admin-input">
                  <option value="1" <?php echo $etape['avance_auto'] ? 'selected' : ''; ?>>Oui</option>
                  <option value="0" <?php echo !$etape['avance_auto'] ? 'selected' : ''; ?>>Non</option>
                </select>
              </div>
            </div>
            <div class="col-md-1">
              <div class="admin-form-group">
                <label>Ordre</label>
                <input type="number" name="ordre" class="admin-input" value="<?php echo $etape['ordre']; ?>">
              </div>
            </div>
            <div class="col-md-2">
              <div class="admin-form-group">
                <label>État</label>
                <select name="etat" class="admin-input">
                  <option value="1" <?php echo $etape['etat'] ? 'selected' : ''; ?>>Actif</option>
                  <option value="0" <?php echo !$etape['etat'] ? 'selected' : ''; ?>>Inactif</option>
                </select>
              </div>
            </div>
          </div>
          <div class="text-xs-right">
            <button type="submit" class="admin-btn admin-btn-primary">Enregistrer</button>
          </div>
        </form>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Options &amp; Critères de recommandation produit</div>
      </div>
      <div class="admin-card-body">
        <?php if (!empty($options)): ?>
        <div class="table-responsive" style="margin-bottom:2rem;">
          <table class="admin-table">
            <thead>
              <tr>
                <th style="width:45px;">Ordre</th>
                <th>Label</th>
                <th>Icône FA</th>
                <th>Catégorie cible</th>
                <th>Mots-clés (titre/carac.)</th>
                <th style="width:90px;">Prix min</th>
                <th style="width:90px;">Prix max</th>
                <th style="width:45px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($options as $opt): ?>
              <tr>
                <td><input type="number" value="<?php echo $opt['ordre']; ?>" style="width:50px; padding:4px; border:1px solid var(--color-border); border-radius:6px; text-align:center;" onchange="updateOption(<?php echo $opt['id']; ?>,'ordre',this.value)"></td>
                <td><input type="text" value="<?php echo htmlspecialchars($opt['label']); ?>" style="width:100%; min-width:130px; padding:6px 8px; border:1px solid var(--color-border); border-radius:6px;" onchange="updateOption(<?php echo $opt['id']; ?>,'label',this.value)"></td>
                <td><input type="text" value="<?php echo htmlspecialchars($opt['icone'] ?? ''); ?>" placeholder="fa fa-home" style="width:100%; min-width:100px; padding:6px 8px; border:1px solid var(--color-border); border-radius:6px;" onchange="updateOption(<?php echo $opt['id']; ?>,'icone',this.value)"></td>
                <td>
                  <select style="width:100%; min-width:120px; padding:6px 8px; border:1px solid var(--color-border); border-radius:6px;" onchange="updateOption(<?php echo $opt['id']; ?>,'critere_categorie',this.value)">
                    <option value="0">-- Héritée --</option>
                    <?php foreach ($cats_list as $cl): ?>
                      <option value="<?php echo $cl['id']; ?>" <?php echo intval($opt['critere_categorie'] ?? 0) === $cl['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cl['titre']); ?></option>
                    <?php endforeach; ?>
                  </select>
                </td>
                <td><input type="text" value="<?php echo htmlspecialchars($opt['critere_motcle'] ?? ''); ?>" placeholder="Ex: 5G, AMOLED, RTX" style="width:100%; min-width:130px; padding:6px 8px; border:1px solid var(--color-border); border-radius:6px;" onchange="updateOption(<?php echo $opt['id']; ?>,'critere_motcle',this.value)"></td>
                <td><input type="number" step="1" value="<?php echo $opt['critere_prix_min'] !== null ? htmlspecialchars($opt['critere_prix_min']) : ''; ?>" placeholder="Min" style="width:82px; padding:6px; border:1px solid var(--color-border); border-radius:6px;" onchange="updateOption(<?php echo $opt['id']; ?>,'critere_prix_min',this.value)"></td>
                <td><input type="number" step="1" value="<?php echo $opt['critere_prix_max'] !== null ? htmlspecialchars($opt['critere_prix_max']) : ''; ?>" placeholder="Max" style="width:82px; padding:6px; border:1px solid var(--color-border); border-radius:6px;" onchange="updateOption(<?php echo $opt['id']; ?>,'critere_prix_max',this.value)"></td>
                <td>
                  <a href="index.php?r=diagnostic_etapes&form_id=<?php echo $backFormId; ?>&action=del_option&id=<?php echo $opt['id']; ?>"
                     onclick="return confirm('Supprimer cette option ?')"
                     class="p-1 text-red-600 hover:text-red-900" title="Supprimer">✕</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>

        <div style="border:1px dashed var(--color-border); border-radius:0.75rem; padding:1.25rem;">
          <h5 style="font-weight:700; margin-bottom:1rem; color:var(--color-primary);">+ Ajouter une option</h5>
          <form method="POST">
            <input type="hidden" name="action" value="add_option">
            <div class="row">
              <div class="col-md-4"><div class="admin-form-group"><label>Label affiché *</label><input type="text" name="label" class="admin-input" required placeholder="Ex: Gaming / Haute performance"></div></div>
              <div class="col-md-3"><div class="admin-form-group"><label>Valeur stockée</label><input type="text" name="valeur" class="admin-input" placeholder="Laisser vide = label"></div></div>
              <div class="col-md-3"><div class="admin-form-group"><label>Icône FontAwesome</label><input type="text" name="icone" class="admin-input" placeholder="fa-solid fa-gamepad"></div></div>
              <div class="col-md-2"><div class="admin-form-group"><label>Ordre</label><input type="number" name="ordre" class="admin-input" value="<?php echo $next_opt_ordre; ?>"></div></div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <div class="admin-form-group">
                  <label>Catégorie cible (optionnel)</label>
                  <select name="critere_categorie" class="admin-input">
                    <option value="0">-- Héritée du questionnaire --</option>
                    <?php foreach ($cats_list as $cl): ?>
                      <option value="<?php echo $cl['id']; ?>"><?php echo htmlspecialchars($cl['titre']); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="admin-form-group">
                  <label>Mots-clés de recommandation</label>
                  <input type="text" name="critere_motcle" class="admin-input" placeholder="Ex: RTX, 16Go, SSD">
                </div>
              </div>
              <div class="col-md-2"><div class="admin-form-group"><label>Budget min (DT)</label><input type="number" step="1" name="critere_prix_min" class="admin-input" placeholder="Ex: 1000"></div></div>
              <div class="col-md-2"><div class="admin-form-group"><label>Budget max (DT)</label><input type="number" step="1" name="critere_prix_max" class="admin-input" placeholder="Ex: 2500"></div></div>
            </div>
            <button type="submit" class="admin-btn admin-btn-primary">Ajouter l'option</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function updateOption(oid, field, value) {
    var fd = new FormData();
    fd.append('action','update_option');
    fd.append('oid', oid);
    fd.append('field', field);
    fd.append('value', value);
    fetch(window.location.href, {method:'POST', body:fd})
      .then(r => r.json())
      .then(d => { if(d.ok && typeof showToast === 'function') showToast('Option mise à jour', 'success'); });
}
</script>
