<?php
require_once dirname(__DIR__, 2) . '/includes/diagnostic-schema.php';
diagnostic_ensure_schema();

// Créer / modifier un questionnaire
if (isset($_POST['form_action']) && $_POST['form_action'] === 'save_form') {
    $fid   = intval($_POST['form_id_edit'] ?? 0);
    $titre = formReception($_POST['form_titre'] ?? '');
    $desc  = formReception($_POST['form_desc'] ?? '');
    $cat   = intval($_POST['form_categorie'] ?? 0);
    $icone = formReception($_POST['form_icone'] ?? 'fa-solid fa-wand-magic-sparkles');
    $reco  = intval($_POST['form_reco'] ?? 1);
    $actif = intval($_POST['form_actif'] ?? 1);
    $slug  = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $titre), '-'));

    if ($titre !== '') {
        if ($fid > 0) {
            executeRequete("UPDATE `diagnostic_formulaires` SET `titre`='$titre', `slug`='$slug', `description`='$desc', `id_categorie`=$cat, `icone`='$icone', `mode_recommandation`=$reco, `actif`=$actif WHERE `id`=$fid");
        } else {
            executeRequete("INSERT INTO `diagnostic_formulaires` (`titre`, `slug`, `description`, `id_categorie`, `icone`, `mode_recommandation`, `actif`, `ordre`) VALUES ('$titre', '$slug', '$desc', $cat, '$icone', $reco, $actif, 20)");
            $fid = intval(mysqli_insert_id($connexion));
        }
    }
    echo "<script>window.location.href='index.php?r=diagnostic_etapes&form_id=" . max(1, $fid) . "';</script>";
    exit;
}

// Supprimer un questionnaire (si > 1)
if (isset($_GET['action']) && $_GET['action'] === 'del_form' && isset($_GET['fid'])) {
    $fid = intval($_GET['fid']);
    $resCnt = executeRequete("SELECT COUNT(*) AS n FROM diagnostic_formulaires");
    $cnt = ($resCnt && ($rc = mysqli_fetch_assoc($resCnt))) ? intval($rc['n']) : 1;
    if ($cnt > 1 && $fid > 0) {
        $resEt = executeRequete("SELECT id FROM diagnostic_etapes WHERE id_formulaire = $fid");
        while ($resEt && ($er = mysqli_fetch_assoc($resEt))) {
            executeRequete("DELETE FROM diagnostic_options WHERE id_etape = " . intval($er['id']));
        }
        executeRequete("DELETE FROM diagnostic_etapes WHERE id_formulaire = $fid");
        executeRequete("DELETE FROM diagnostic_formulaires WHERE id = $fid");
    }
    echo "<script>window.location.href='index.php?r=diagnostic_etapes';</script>";
    exit;
}

// Suppression d'une option
if (isset($_GET['action']) && $_GET['action'] === 'del_option' && isset($_GET['id'])) {
    executeRequete("DELETE FROM diagnostic_options WHERE id = " . intval($_GET['id']));
    $backForm = intval($_GET['form_id'] ?? 1);
    echo "<script>window.location.href='index.php?r=diagnostic_etapes&form_id=$backForm';</script>";
    exit;
}

// Suppression d'une étape + ses options
if (isset($_GET['action']) && $_GET['action'] === 'del_etape' && isset($_GET['id'])) {
    $eid = intval($_GET['id']);
    executeRequete("DELETE FROM diagnostic_options WHERE id_etape = $eid");
    executeRequete("DELETE FROM diagnostic_etapes WHERE id = $eid");
    $backForm = intval($_GET['form_id'] ?? 1);
    echo "<script>window.location.href='index.php?r=diagnostic_etapes&form_id=$backForm';</script>";
    exit;
}

// Ordre étape (up/down dans le même questionnaire)
if (isset($_GET['action']) && in_array($_GET['action'], ['up', 'down'], true) && isset($_GET['id'])) {
    $eid = intval($_GET['id']);
    $res = executeRequete("SELECT ordre, id_formulaire FROM diagnostic_etapes WHERE id=$eid");
    $row = mysqli_fetch_assoc($res);
    if ($row) {
        $ord = intval($row['ordre']);
        $fid_ord = intval($row['id_formulaire']);
        if ($_GET['action'] === 'up') {
            $res2 = executeRequete("SELECT id, ordre FROM diagnostic_etapes WHERE id_formulaire=$fid_ord AND ordre < $ord ORDER BY ordre DESC LIMIT 1");
        } else {
            $res2 = executeRequete("SELECT id, ordre FROM diagnostic_etapes WHERE id_formulaire=$fid_ord AND ordre > $ord ORDER BY ordre ASC LIMIT 1");
        }
        $other = $res2 ? mysqli_fetch_assoc($res2) : null;
        if ($other) {
            executeRequete("UPDATE diagnostic_etapes SET ordre=" . intval($other['ordre']) . " WHERE id=$eid");
            executeRequete("UPDATE diagnostic_etapes SET ordre=$ord WHERE id=" . intval($other['id']));
        }
    }
    $backForm = intval($_GET['form_id'] ?? ($row['id_formulaire'] ?? 1));
    echo "<script>window.location.href='index.php?r=diagnostic_etapes&form_id=$backForm';</script>";
    exit;
}

// Toggle état étape
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $eid = intval($_GET['id']);
    executeRequete("UPDATE diagnostic_etapes SET etat = 1-etat WHERE id=$eid");
    $backForm = intval($_GET['form_id'] ?? 1);
    echo "<script>window.location.href='index.php?r=diagnostic_etapes&form_id=$backForm';</script>";
    exit;
}

$formulaires = diagnostic_get_formulaires(false);
$activeFormId = intval($_GET['form_id'] ?? ($formulaires[0]['id'] ?? 1));
$currentForm = null;
foreach ($formulaires as $f) {
    if (intval($f['id']) === $activeFormId) {
        $currentForm = $f;
        break;
    }
}
if (!$currentForm && !empty($formulaires)) {
    $currentForm = $formulaires[0];
    $activeFormId = intval($currentForm['id']);
}

$cats_map = [];
$resCats = executeRequete("SELECT id, titre, idparent FROM `categories_blog` WHERE `etat`='1' ORDER BY `titre` ASC");
while ($resCats && ($cr = mysqli_fetch_assoc($resCats))) {
    $cats_map[intval($cr['id'])] = afficheChamp($cr['titre']);
}

// Chargement des étapes du questionnaire sélectionné
$etapes = [];
$res = executeRequete("SELECT * FROM diagnostic_etapes WHERE id_formulaire = $activeFormId ORDER BY ordre ASC, id ASC");
while ($res && ($e = mysqli_fetch_assoc($res))) {
    $resOpts = executeRequete("SELECT * FROM diagnostic_options WHERE id_etape={$e['id']} ORDER BY ordre ASC");
    $e['options'] = [];
    while ($resOpts && ($o = mysqli_fetch_assoc($resOpts))) $e['options'][] = $o;
    $etapes[] = $e;
}
?>
<div class="row">
  <div class="col-12">
    <!-- Gestionnaire des questionnaires multi-univers -->
    <div class="admin-card" style="margin-bottom:1.25rem;">
      <div class="admin-card-header" style="flex-wrap:wrap; gap:0.75rem;">
        <div class="admin-card-title">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;color:var(--color-primary);">
            <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm11.378-3.917c-.89-.777-2.366-.777-3.255 0a.75.75 0 01-.988-1.129c1.454-1.272 3.776-1.272 5.23 0 1.513 1.324 1.513 3.518 0 4.842a3.75 3.75 0 01-.837.552c-.676.328-1.028.774-1.028 1.152v.75a.75.75 0 01-1.5 0v-.75c0-1.279 1.06-2.107 1.875-2.502.182-.088.351-.199.503-.331.83-.727.83-1.857 0-2.584zM12 18a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd"/>
          </svg>
          Questionnaires &amp; Conseillers d'achat (Smartphones, PC, Vidéosurveillance…)
        </div>
        <button type="button" class="admin-btn admin-btn-ghost" style="font-size:0.8rem;" onclick="toggleDiagFormEditor(0)">
          + Nouveau questionnaire
        </button>
      </div>
      <div class="admin-card-body">
        <div style="display:flex; flex-wrap:wrap; gap:0.5rem; align-items:center;">
          <?php foreach ($formulaires as $f): $isCur = (intval($f['id']) === $activeFormId); ?>
            <a href="index.php?r=diagnostic_etapes&form_id=<?php echo intval($f['id']); ?>"
               class="admin-btn <?php echo $isCur ? 'admin-btn-primary' : 'admin-btn-ghost'; ?>"
               style="font-size:0.82rem; padding:0.45rem 0.9rem; text-decoration:none; opacity:<?php echo $f['actif'] ? '1' : '0.6'; ?>;">
              <?php if (!empty($f['icone'])): ?><i class="<?php echo htmlspecialchars($f['icone']); ?>"></i><?php endif; ?>
              <?php echo htmlspecialchars($f['titre']); ?>
              <?php if (intval($f['id_categorie']) > 0 && isset($cats_map[intval($f['id_categorie'])])): ?>
                <span style="font-size:0.7rem; opacity:0.85;">(<?php echo htmlspecialchars($cats_map[intval($f['id_categorie'])]); ?>)</span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>

        <?php if ($currentForm): ?>
        <div style="margin-top:0.85rem; padding-top:0.85rem; border-top:1px solid var(--color-border); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;">
          <div style="font-size:0.82rem; color:var(--color-text-secondary);">
            <strong>Actif :</strong> <?php echo $currentForm['actif'] ? 'Oui' : 'Non'; ?> ·
            <strong>Recommandation auto produits :</strong> <?php echo $currentForm['mode_recommandation'] ? 'Activée' : 'Désactivée'; ?> ·
            <strong>Catégorie cible :</strong> <?php echo intval($currentForm['id_categorie']) > 0 ? htmlspecialchars($cats_map[intval($currentForm['id_categorie'])] ?? '#'.$currentForm['id_categorie']) : 'Tout le catalogue'; ?>
          </div>
          <div style="display:flex; gap:0.45rem;">
            <button type="button" class="admin-btn admin-btn-ghost" style="font-size:0.78rem; padding:0.35rem 0.7rem;" onclick="toggleDiagFormEditor(<?php echo intval($currentForm['id']); ?>)">
              Modifier ce questionnaire
            </button>
            <?php if (count($formulaires) > 1): ?>
            <a href="javascript:void(0);"
               onclick="confirmGlobalDelete('index.php?r=diagnostic_etapes&action=del_form&fid=<?php echo intval($currentForm['id']); ?>')"
               class="admin-btn admin-btn-ghost" style="font-size:0.78rem; padding:0.35rem 0.7rem; color:#ef4444;">
              Supprimer
            </a>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Éditeur inline nouveau/modif questionnaire -->
        <div id="diag-form-editor" style="display:none; margin-top:1rem; padding:1rem; border-radius:0.75rem; background:var(--color-bg-alt,#f8fafc); border:1px solid var(--color-border);">
          <form method="POST">
            <input type="hidden" name="form_action" value="save_form">
            <input type="hidden" name="form_id_edit" id="dfe_id" value="0">
            <div class="row">
              <div class="col-md-4">
                <div class="admin-form-group">
                  <label>Titre du questionnaire *</label>
                  <input type="text" name="form_titre" id="dfe_titre" class="admin-input" required placeholder="Ex: Trouvez votre Smartphone">
                </div>
              </div>
              <div class="col-md-3">
                <div class="admin-form-group">
                  <label>Catégorie catalogue cible</label>
                  <select name="form_categorie" id="dfe_cat" class="admin-input">
                    <option value="0">-- Tout le catalogue --</option>
                    <?php foreach ($cats_map as $cid => $ctitle): ?>
                      <option value="<?php echo $cid; ?>"><?php echo htmlspecialchars($ctitle); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2">
                <div class="admin-form-group">
                  <label>Recommandation auto</label>
                  <select name="form_reco" id="dfe_reco" class="admin-input">
                    <option value="1">Oui (Top produits)</option>
                    <option value="0">Non (Devis seul)</option>
                  </select>
                </div>
              </div>
              <div class="col-md-2">
                <div class="admin-form-group">
                  <label>Icône FA</label>
                  <input type="text" name="form_icone" id="dfe_icone" class="admin-input" value="fa-solid fa-wand-magic-sparkles">
                </div>
              </div>
              <div class="col-md-1">
                <div class="admin-form-group">
                  <label>Actif</label>
                  <select name="form_actif" id="dfe_actif" class="admin-input">
                    <option value="1">Oui</option>
                    <option value="0">Non</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="admin-form-group">
              <label>Description courte</label>
              <input type="text" name="form_desc" id="dfe_desc" class="admin-input" placeholder="Ex: Quel smartphone ou PC correspond à votre budget et usage ?">
            </div>
            <div style="display:flex; gap:0.5rem;">
              <button type="submit" class="admin-btn admin-btn-primary">Enregistrer le questionnaire</button>
              <button type="button" class="admin-btn admin-btn-ghost" onclick="document.getElementById('diag-form-editor').style.display='none'">Annuler</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Étapes du questionnaire actif -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">
          Étapes — <?php echo htmlspecialchars($currentForm['titre'] ?? 'Diagnostic'); ?>
        </div>
        <a href="index.php?r=ndiagnostic_etape&form_id=<?php echo $activeFormId; ?>" class="admin-btn admin-btn-primary" style="font-size:0.8rem;">
          + Ajouter une étape
        </a>
      </div>
      <div class="admin-card-body">
        <p style="color:var(--color-text-secondary); font-size:0.875rem; margin-bottom:1rem;">
          Configurez les questions et associez éventuellement des <strong>mots-clés / budget / catégories</strong> à chaque réponse pour recommander automatiquement les bons produits à la fin du questionnaire.
        </p>

        <?php if (empty($etapes)): ?>
          <p class="text-center p-4">Aucune étape dans ce questionnaire. Cliquez sur « + Ajouter une étape » pour commencer.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="admin-table">
              <thead>
                <tr>
                  <th style="width:50px;">Ordre</th>
                  <th>Question &amp; Options</th>
                  <th>Champ</th>
                  <th>Type</th>
                  <th style="width:80px;">État</th>
                  <th class="text-nowrap" style="width:140px;">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($etapes as $idx => $etape): ?>
                <tr style="<?php echo !$etape['etat'] ? 'opacity:0.5;' : ''; ?>">
                  <td>
                    <div style="display:flex; flex-direction:column; gap:2px; align-items:center;">
                      <a href="index.php?r=diagnostic_etapes&form_id=<?php echo $activeFormId; ?>&action=up&id=<?php echo $etape['id']; ?>" title="Monter" style="color:var(--color-text-secondary); text-decoration:none; line-height:1;">▲</a>
                      <span style="font-weight:700; color:var(--color-primary);"><?php echo $idx+1; ?></span>
                      <a href="index.php?r=diagnostic_etapes&form_id=<?php echo $activeFormId; ?>&action=down&id=<?php echo $etape['id']; ?>" title="Descendre" style="color:var(--color-text-secondary); text-decoration:none; line-height:1;">▼</a>
                    </div>
                  </td>
                  <td>
                    <strong><?php echo htmlspecialchars($etape['question']); ?></strong>
                    <?php if ($etape['sous_titre']): ?>
                      <br><small style="color:var(--color-text-secondary);"><?php echo htmlspecialchars($etape['sous_titre']); ?></small>
                    <?php endif; ?>
                    <div style="margin-top:0.5rem; display:flex; flex-wrap:wrap; gap:0.35rem;">
                      <?php foreach ($etape['options'] as $opt):
                        $hasCrit = !empty($opt['critere_motcle']) || intval($opt['critere_categorie'] ?? 0) > 0 || $opt['critere_prix_min'] !== null || $opt['critere_prix_max'] !== null;
                      ?>
                        <span style="display:inline-flex; align-items:center; gap:4px; background:color-mix(in srgb,var(--color-primary) 8%,transparent); padding:2px 8px; border-radius:999px; font-size:0.75rem;">
                          <?php if ($opt['icone']): ?><i class="<?php echo htmlspecialchars($opt['icone']); ?>"></i><?php endif; ?>
                          <?php echo htmlspecialchars($opt['label']); ?>
                          <?php if ($hasCrit): ?><span title="Critères de recommandation configurés" style="color:#059669;font-weight:700;">★</span><?php endif; ?>
                          <a href="index.php?r=diagnostic_etapes&form_id=<?php echo $activeFormId; ?>&action=del_option&id=<?php echo $opt['id']; ?>"
                             onclick="return confirm('Supprimer cette option ?')"
                             style="color:#ef4444; text-decoration:none; font-weight:700; margin-left:2px;">×</a>
                        </span>
                      <?php endforeach; ?>
                      <a href="index.php?r=mdiagnostic_etape&id=<?php echo $etape['id']; ?>"
                         style="display:inline-flex; align-items:center; gap:4px; background:var(--color-border); padding:2px 8px; border-radius:999px; font-size:0.75rem; text-decoration:none; color:var(--color-text-primary);">
                        + option
                      </a>
                    </div>
                  </td>
                  <td><code><?php echo htmlspecialchars($etape['champ']); ?></code></td>
                  <td>
                    <?php if ($etape['choix_multiple']): ?>
                      <span class="badge" style="background:#f59e0b; color:#fff; padding:2px 8px; border-radius:999px; font-size:0.72rem;">Multi-choix</span>
                    <?php else: ?>
                      <span class="badge" style="background:#3b82f6; color:#fff; padding:2px 8px; border-radius:999px; font-size:0.72rem;">Choix unique</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="index.php?r=diagnostic_etapes&form_id=<?php echo $activeFormId; ?>&action=toggle&id=<?php echo $etape['id']; ?>"
                       style="display:inline-block; width:36px; height:20px; border-radius:10px; background:<?php echo $etape['etat'] ? '#10b981' : '#9ca3af'; ?>; position:relative; cursor:pointer; transition:0.2s; text-decoration:none;">
                      <span style="position:absolute; top:2px; <?php echo $etape['etat'] ? 'right:2px' : 'left:2px'; ?>; width:16px; height:16px; border-radius:50%; background:#fff;"></span>
                    </a>
                  </td>
                  <td>
                    <div class="action-buttons">
                      <a href="index.php?r=mdiagnostic_etape&id=<?php echo $etape['id']; ?>" class="p-1 text-blue-600 hover:text-blue-900" title="Modifier">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                      </a>
                      <a href="javascript:void(0);" onclick="confirmGlobalDelete('index.php?r=diagnostic_etapes&form_id=<?php echo $activeFormId; ?>&action=del_etape&id=<?php echo $etape['id']; ?>')" class="p-1 text-red-600 hover:text-red-900" title="Supprimer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                      </a>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
                <tr style="background:color-mix(in srgb,var(--color-border) 30%,transparent);">
                  <td style="text-align:center;"><strong style="color:var(--color-text-secondary);"><?php echo count($etapes)+1; ?></strong></td>
                  <td>
                    <strong>Recommandations produits &amp; Vos coordonnées</strong>
                    <br><small style="color:var(--color-text-secondary);">Étape finale automatique — Affiche les produits recommandés + Formulaire contact</small>
                  </td>
                  <td><code>coordonnees</code></td>
                  <td><span style="background:#6b7280; color:#fff; padding:2px 8px; border-radius:999px; font-size:0.72rem;">Automatique</span></td>
                  <td>—</td>
                  <td>—</td>
                </tr>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
var __diagForms = <?php echo json_encode($formulaires, JSON_UNESCAPED_UNICODE); ?>;
function toggleDiagFormEditor(id) {
  var box = document.getElementById('diag-form-editor');
  if (!box) return;
  box.style.display = 'block';
  if (id > 0) {
    var f = __diagForms.find(function (x) { return parseInt(x.id, 10) === parseInt(id, 10); });
    if (f) {
      document.getElementById('dfe_id').value = f.id;
      document.getElementById('dfe_titre').value = f.titre || '';
      document.getElementById('dfe_desc').value = f.description || '';
      document.getElementById('dfe_cat').value = f.id_categorie || 0;
      document.getElementById('dfe_reco').value = f.mode_recommandation || 1;
      document.getElementById('dfe_icone').value = f.icone || 'fa-solid fa-wand-magic-sparkles';
      document.getElementById('dfe_actif').value = f.actif || 1;
      return;
    }
  }
  document.getElementById('dfe_id').value = 0;
  document.getElementById('dfe_titre').value = '';
  document.getElementById('dfe_desc').value = '';
  document.getElementById('dfe_cat').value = 0;
  document.getElementById('dfe_reco').value = 1;
  document.getElementById('dfe_icone').value = 'fa-solid fa-wand-magic-sparkles';
  document.getElementById('dfe_actif').value = 1;
}
</script>
