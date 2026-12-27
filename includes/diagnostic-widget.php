<?php
/**
 * includes/diagnostic-widget.php
 * Widget interactif multi-questionnaires (Diagnostic & Recommandation produits).
 * Embarquable dans bloc_accueil (type 19) ou sur diagnostic-securite.php.
 */
require_once(__DIR__ . '/diagnostic-schema.php');
diagnostic_ensure_schema();

$diag_all_forms = diagnostic_get_formulaires(true);
$diag_requested_form = isset($diag_form_id) ? intval($diag_form_id) : 0;
if ($diag_requested_form <= 0 && isset($_GET['form']) && is_numeric($_GET['form'])) {
    $diag_requested_form = intval($_GET['form']);
}

// Charger les étapes actives de chaque formulaire actif
$diag_forms_data = [];
foreach ($diag_all_forms as $fm) {
    $fid = intval($fm['id']);
    if ($diag_requested_form > 0 && $fid !== $diag_requested_form) {
        continue;
    }
    $steps = [];
    $res_steps = executeRequete("SELECT * FROM `diagnostic_etapes` WHERE `etat` = '1' AND `id_formulaire` = $fid ORDER BY `ordre` ASC, `id` ASC");
    while ($res_steps && ($st = mysqli_fetch_assoc($res_steps))) {
        $eid = intval($st['id']);
        $opts = [];
        $res_opts = executeRequete("SELECT * FROM `diagnostic_options` WHERE `id_etape` = $eid ORDER BY `ordre` ASC, `id` ASC");
        while ($res_opts && ($op = mysqli_fetch_assoc($res_opts))) {
            $opts[] = [
                'id'     => intval($op['id']),
                'label'  => (string) $op['label'],
                'valeur' => (string) ($op['valeur'] !== '' ? $op['valeur'] : $op['label']),
                'icone'  => (string) ($op['icone'] ?? ''),
            ];
        }
        $steps[] = [
            'id'             => $eid,
            'question'       => (string) $st['question'],
            'sous_titre'     => (string) ($st['sous_titre'] ?? ''),
            'champ'          => (string) $st['champ'],
            'choix_multiple' => intval($st['choix_multiple'] ?? 0) === 1,
            'avance_auto'    => intval($st['avance_auto'] ?? 1) === 1,
            'options'        => $opts,
        ];
    }
    $diag_forms_data[] = [
        'form'  => $fm,
        'steps' => $steps,
    ];
}

// Fallback si le formulaire demandé est introuvable
if (empty($diag_forms_data)) {
    $diag_forms_data[] = [
        'form'  => [
            'id'                  => 1,
            'titre'               => 'Diagnostic & Conseil sur mesure',
            'description'         => 'Décrivez votre besoin pour recevoir notre recommandation personnalisée.',
            'icone'               => 'fa-solid fa-wand-magic-sparkles',
            'mode_recommandation' => 1,
        ],
        'steps' => [],
    ];
}

$diag_uid = isset($diag_widget_id) ? preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $diag_widget_id) : 'diag-main';
$diag_comparateur_actif = (!function_exists('module_actif') || module_actif('comparateur'));
$diag_client_nom = '';
$diag_client_prenom = '';
$diag_client_tel = '';
if (!empty($_SESSION['client_id'])) {
    if (function_exists('nomClient'))    $diag_client_nom = (string) nomClient($_SESSION['client_id']);
    if (function_exists('prenomClient')) $diag_client_prenom = (string) prenomClient($_SESSION['client_id']);
    if (function_exists('telClient'))    $diag_client_tel = (string) telClient($_SESSION['client_id']);
}
?>
<style>
.dg-card {
  background: var(--shop-surface, #fff);
  border: 1px solid var(--shop-border, #e2e8f0);
  border-radius: 1.5rem;
  box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
  padding: 1.75rem;
  max-width: 920px;
  margin: 0 auto;
}
@media (max-width: 640px) { .dg-card { padding: 1.15rem; border-radius: 1.15rem; } }

.dg-form-tabs {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 0.5rem;
  margin-bottom: 1.25rem;
}
.dg-form-tab {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.5rem 1rem;
  border-radius: 999px;
  border: 1.5px solid var(--shop-border, #e2e8f0);
  background: var(--shop-bg-base, #f8fafc);
  color: var(--shop-text-primary, #0f172a);
  font-size: 0.84rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 180ms ease;
  font-family: inherit;
}
.dg-form-tab:hover { border-color: var(--shop-primary, #5A31F4); color: var(--shop-primary, #5A31F4); }
.dg-form-tab.is-active {
  background: linear-gradient(135deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9));
  border-color: transparent;
  color: #fff;
  box-shadow: 0 6px 16px color-mix(in srgb, var(--shop-primary, #5A31F4) 26%, transparent);
}

.dg-progress-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
  margin-bottom: 0.65rem;
  font-size: 0.8rem;
  font-weight: 700;
  color: var(--shop-text-secondary, #64748b);
}
.dg-progress-track {
  width: 100%;
  height: 7px;
  background: var(--shop-bg-alt, #f1f5f9);
  border-radius: 999px;
  overflow: hidden;
  margin-bottom: 1.5rem;
}
.dg-progress-bar {
  height: 100%;
  border-radius: 999px;
  background: linear-gradient(90deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9));
  transition: width 280ms cubic-bezier(.22,1,.36,1);
}
.dg-step { display: none; animation: dgFadeUp 220ms ease; }
.dg-step.is-active { display: block; }
@keyframes dgFadeUp { from { opacity:0; transform: translateY(8px); } to { opacity:1; transform: translateY(0); } }
.dg-question {
  font-size: clamp(1.1rem, 2.2vw, 1.45rem);
  font-weight: 800;
  color: var(--shop-text-primary, #0f172a);
  margin: 0 0 0.35rem;
  line-height: 1.25;
}
.dg-subtitle {
  font-size: 0.88rem;
  color: var(--shop-text-secondary, #64748b);
  margin: 0 0 1.25rem;
}
.dg-options-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
  gap: 0.75rem;
}
@media (max-width: 520px) {
  .dg-options-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.55rem; }
}
.dg-option-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.55rem;
  padding: 1rem 0.85rem;
  border-radius: 1rem;
  border: 1.5px solid var(--shop-border, #e2e8f0);
  background: var(--shop-bg-base, #f8fafc);
  color: var(--shop-text-primary, #0f172a);
  font-weight: 650;
  font-size: 0.88rem;
  text-align: center;
  cursor: pointer;
  transition: all 180ms ease;
  font-family: inherit;
  min-height: 92px;
}
.dg-option-btn:hover {
  border-color: var(--shop-primary, #5A31F4);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
}
.dg-option-btn.is-selected {
  border-color: var(--shop-primary, #5A31F4);
  background: color-mix(in srgb, var(--shop-primary, #5A31F4) 11%, var(--shop-surface, #fff));
  color: var(--shop-primary, #5A31F4);
  box-shadow: 0 8px 22px color-mix(in srgb, var(--shop-primary, #5A31F4) 18%, transparent);
}
.dg-option-ico {
  width: 38px; height: 38px; border-radius: 0.75rem;
  background: color-mix(in srgb, var(--shop-primary, #5A31F4) 10%, transparent);
  color: var(--shop-primary, #5A31F4);
  display: flex; align-items: center; justify-content: center; font-size: 1.05rem;
}

/* Recommandations produits */
.dg-reco-wrap { margin-bottom: 1.5rem; }
.dg-reco-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 0.85rem;
  margin-top: 0.85rem;
}
.dg-reco-card {
  display: flex; flex-direction: column;
  border: 1.5px solid var(--shop-border, #e2e8f0);
  border-radius: 1rem;
  background: var(--shop-bg-base, #f8fafc);
  padding: 0.85rem;
  transition: border-color 180ms ease, transform 180ms ease;
}
.dg-reco-card:hover { border-color: var(--shop-primary, #5A31F4); transform: translateY(-2px); }
.dg-reco-img {
  height: 110px; background: #fff; border-radius: 0.75rem; padding: 0.5rem;
  display: flex; align-items: center; justify-content: center; margin-bottom: 0.6rem;
}
.dg-reco-img img { max-height: 100%; max-width: 100%; object-fit: contain; }
.dg-reco-title {
  font-size: 0.84rem; font-weight: 700; color: var(--shop-text-primary);
  line-height: 1.3; margin-bottom: 0.4rem;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
  text-decoration: none;
}
.dg-reco-tags { display: flex; flex-wrap: wrap; gap: 0.25rem; margin-bottom: 0.5rem; }
.dg-reco-tag {
  font-size: 0.68rem; font-weight: 700; padding: 2px 7px; border-radius: 999px;
  background: color-mix(in srgb, #10b981 13%, transparent); color: #059669;
}
.dg-reco-price { font-size: 1rem; font-weight: 800; color: var(--shop-primary); margin-top: auto; }
.dg-reco-actions { display: flex; gap: 0.4rem; margin-top: 0.6rem; }
.dg-reco-btn {
  flex: 1; height: 34px; border-radius: 0.65rem; border: none;
  background: var(--shop-primary, #5A31F4); color: #fff; font-size: 0.76rem; font-weight: 700;
  display: inline-flex; align-items: center; justify-content: center; gap: 0.3rem; cursor: pointer;
}
.dg-reco-cmp {
  width: 34px; height: 34px; border-radius: 0.65rem;
  border: 1.5px solid var(--shop-border, #e2e8f0); background: var(--shop-surface, #fff);
  color: var(--shop-text-primary); display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
}
.dg-reco-cmp.active { background: var(--shop-primary); border-color: var(--shop-primary); color: #fff; }

.dg-lead-divider {
  margin: 1.25rem 0 1rem;
  padding: 0.9rem 1rem;
  border-radius: 1rem;
  background: color-mix(in srgb, var(--shop-primary, #5A31F4) 6%, var(--shop-bg-base, #f8fafc));
  border: 1px solid color-mix(in srgb, var(--shop-primary, #5A31F4) 18%, transparent);
}
.dg-form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.85rem;
}
@media (max-width: 600px) { .dg-form-grid { grid-template-columns: 1fr; } }
.dg-field label {
  display: block; font-size: 0.78rem; font-weight: 700;
  color: var(--shop-text-secondary, #475569); margin-bottom: 0.3rem;
}
.dg-input {
  width: 100%; height: 42px; padding: 0 0.85rem; border-radius: 0.75rem;
  border: 1.5px solid var(--shop-border, #e2e8f0);
  background: var(--shop-surface, #fff); color: var(--shop-text-primary, #0f172a);
  font-size: 0.9rem; font-family: inherit; outline: none; transition: border-color 180ms ease;
}
.dg-input:focus { border-color: var(--shop-primary, #5A31F4); }
textarea.dg-input { height: auto; padding: 0.65rem 0.85rem; min-height: 74px; resize: vertical; }
.dg-nav {
  display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;
  margin-top: 1.4rem; padding-top: 1rem; border-top: 1px solid var(--shop-border, #e2e8f0);
}
.dg-btn-prev {
  display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.6rem 1rem;
  border-radius: 0.8rem; border: 1.5px solid var(--shop-border, #e2e8f0);
  background: transparent; color: var(--shop-text-primary, #0f172a);
  font-weight: 600; font-size: 0.86rem; cursor: pointer;
}
.dg-btn-next {
  display: inline-flex; align-items: center; gap: 0.45rem; margin-left: auto;
  padding: 0.68rem 1.35rem; border-radius: 0.85rem; border: none;
  background: linear-gradient(135deg, var(--shop-primary, #5A31F4), var(--shop-secondary, #0EA5E9));
  color: #fff; font-weight: 700; font-size: 0.9rem; cursor: pointer;
  box-shadow: 0 8px 20px color-mix(in srgb, var(--shop-primary, #5A31F4) 26%, transparent);
}
.dg-btn-next:disabled { opacity: 0.55; cursor: not-allowed; }
.dg-success-box { display: none; text-align: center; padding: 1.5rem 1rem; }
.dg-success-ico {
  width: 56px; height: 56px; border-radius: 999px;
  background: color-mix(in srgb, #10b981 14%, transparent); color: #10b981;
  display: inline-flex; align-items: center; justify-content: center; margin-bottom: 0.85rem;
}
</style>

<div class="dg-card" id="<?php echo htmlspecialchars($diag_uid); ?>">
  <?php if (count($diag_forms_data) > 1): ?>
  <div class="dg-form-tabs" role="tablist">
    <?php foreach ($diag_forms_data as $fIdx => $fd): $fm = $fd['form']; ?>
      <button type="button"
              class="dg-form-tab <?php echo $fIdx === 0 ? 'is-active' : ''; ?>"
              data-switch-form="<?php echo intval($fm['id']); ?>">
        <?php if (!empty($fm['icone'])): ?><i class="<?php echo htmlspecialchars($fm['icone']); ?>"></i><?php endif; ?>
        <span><?php echo htmlspecialchars($fm['titre']); ?></span>
      </button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="dg-progress-head">
    <span class="dg-step-label">Étape <strong class="dg-step-cur">1</strong> sur <strong class="dg-step-total">1</strong></span>
    <span class="dg-pct-label">100%</span>
  </div>
  <div class="dg-progress-track">
    <div class="dg-progress-bar" style="width: 100%;"></div>
  </div>

  <div class="dg-wizard-body">
    <div class="dg-dynamic-steps"></div>

    <!-- Étape finale : Recommandations + Coordonnées -->
    <div class="dg-step" data-final="1">
      <div class="dg-reco-wrap" style="display:none;">
        <h3 class="dg-question" style="margin-bottom:0.25rem;">Nos produits recommandés pour vous</h3>
        <p class="dg-subtitle" style="margin-bottom:0.5rem;">Sélectionnés automatiquement selon vos critères.</p>
        <div class="dg-reco-grid"></div>
      </div>

      <div class="dg-lead-divider">
        <h3 class="dg-question" style="font-size:1.15rem; margin-bottom:0.25rem;">Recevoir un conseil ou devis personnalisé</h3>
        <p class="dg-subtitle" style="margin-bottom:0.85rem;">Un expert technique étudie vos réponses et vous répond rapidement gratuitement.</p>

        <div class="dg-form-grid">
          <div class="dg-field">
            <label for="<?php echo $diag_uid; ?>-nom">Nom *</label>
            <input type="text" id="<?php echo $diag_uid; ?>-nom" class="dg-input" value="<?php echo htmlspecialchars($diag_client_nom); ?>" placeholder="Votre nom" required>
          </div>
          <div class="dg-field">
            <label for="<?php echo $diag_uid; ?>-prenom">Prénom</label>
            <input type="text" id="<?php echo $diag_uid; ?>-prenom" class="dg-input" value="<?php echo htmlspecialchars($diag_client_prenom); ?>" placeholder="Votre prénom">
          </div>
          <div class="dg-field">
            <label for="<?php echo $diag_uid; ?>-tel">Téléphone *</label>
            <input type="tel" id="<?php echo $diag_uid; ?>-tel" class="dg-input" value="<?php echo htmlspecialchars($diag_client_tel); ?>" placeholder="Ex: 20 123 456" required>
          </div>
          <div class="dg-field">
            <label for="<?php echo $diag_uid; ?>-adresse">Ville / Gouvernorat</label>
            <input type="text" id="<?php echo $diag_uid; ?>-adresse" class="dg-input" placeholder="Ex: Tunis, Sfax...">
          </div>
        </div>

        <div class="dg-field" style="margin-top:0.85rem;">
          <label for="<?php echo $diag_uid; ?>-notes">Détails supplémentaires (budget, contraintes, usage…)</label>
          <textarea id="<?php echo $diag_uid; ?>-notes" class="dg-input" placeholder="Précisez tout autre besoin utile..."></textarea>
        </div>

        <label style="display:inline-flex; align-items:center; gap:0.5rem; margin-top:0.75rem; font-size:0.84rem; font-weight:600; cursor:pointer;">
          <input type="checkbox" id="<?php echo $diag_uid; ?>-wa" checked style="width:16px;height:16px;accent-color:var(--shop-primary,#5A31F4);">
          Disponible sur WhatsApp sur ce numéro
        </label>

        <div class="dg-error-msg" style="display:none; margin-top:0.75rem; padding:0.65rem 0.9rem; border-radius:0.75rem; background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; font-size:0.84rem; font-weight:600;"></div>
      </div>
    </div>

    <div class="dg-nav">
      <button type="button" class="dg-btn-prev" style="display:none;">← Retour</button>
      <button type="button" class="dg-btn-next">Continuer →</button>
    </div>
  </div>

  <div class="dg-success-box">
    <div class="dg-success-ico">
      <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
    </div>
    <h3 class="dg-question" style="margin-bottom:0.4rem;">Demande envoyée avec succès !</h3>
    <p class="dg-subtitle dg-success-text" style="margin-bottom:1.2rem;">Merci ! Notre équipe a bien reçu vos besoins et vous contactera très rapidement.</p>
    <button type="button" class="dg-btn-prev dg-reset-btn" style="margin:0 auto;">Nouvelle demande</button>
  </div>
</div>

<script>
(function () {
  var root = document.getElementById('<?php echo htmlspecialchars($diag_uid); ?>');
  if (!root || root.dataset.diagInit) return;
  root.dataset.diagInit = '1';

  var formsData = <?php echo json_encode($diag_forms_data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
  var canCompare = <?php echo $diag_comparateur_actif ? 'true' : 'false'; ?>;
  var baseUrl = '<?php echo defined("CHEMIN") ? CHEMIN : "/"; ?>';

  var dynStepsBox = root.querySelector('.dg-dynamic-steps');
  var finalStep = root.querySelector('.dg-step[data-final="1"]');
  var recoWrap = root.querySelector('.dg-reco-wrap');
  var recoGrid = root.querySelector('.dg-reco-grid');
  var prevBtn = root.querySelector('.dg-btn-prev');
  var nextBtn = root.querySelector('.dg-btn-next');
  var stepCurEl = root.querySelector('.dg-step-cur');
  var stepTotalEl = root.querySelector('.dg-step-total');
  var pctEl = root.querySelector('.dg-pct-label');
  var barEl = root.querySelector('.dg-progress-bar');
  var wizardBody = root.querySelector('.dg-wizard-body');
  var successBox = root.querySelector('.dg-success-box');
  var errBox = root.querySelector('.dg-error-msg');
  var resetBtn = root.querySelector('.dg-reset-btn');

  var activeFormIdx = 0;
  var curIdx = 0;
  var answers = {};
  var chosenOptionsByStep = {};
  var lastRecommended = [];
  var stepNodes = [];

  function esc(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function renderForm(idx) {
    activeFormIdx = idx;
    curIdx = 0;
    answers = {};
    chosenOptionsByStep = {};
    lastRecommended = [];
    if (recoWrap) recoWrap.style.display = 'none';
    if (recoGrid) recoGrid.innerHTML = '';

    var fd = formsData[idx] || formsData[0];
    var steps = fd.steps || [];

    var html = steps.map(function (st, sIdx) {
      var sub = st.sous_titre || (st.choix_multiple ? 'Plusieurs choix possibles' : 'Sélectionnez l\'option qui correspond le mieux à votre besoin');
      var optsHtml = '';
      if (st.options && st.options.length > 0) {
        optsHtml = '<div class="dg-options-grid">' + st.options.map(function (op) {
          var ico = op.icone
            ? '<i class="' + esc(op.icone) + '"></i>'
            : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>';
          return '<button type="button" class="dg-option-btn" data-opt-id="' + op.id + '" data-val="' + esc(op.valeur) + '">'
            + '<span class="dg-option-ico">' + ico + '</span>'
            + '<span>' + esc(op.label) + '</span>'
            + '</button>';
        }).join('') + '</div>';
      } else {
        optsHtml = '<input type="text" class="dg-input dg-free-input" placeholder="Saisissez votre réponse...">';
      }
      return '<div class="dg-step" data-step-idx="' + sIdx + '" data-step-id="' + st.id + '" data-champ="' + esc(st.champ) + '" data-question="' + esc(st.question) + '" data-multi="' + (st.choix_multiple ? '1' : '0') + '" data-auto="' + ((!st.choix_multiple && st.avance_auto) ? '1' : '0') + '">'
        + '<h3 class="dg-question">' + esc(st.question) + '</h3>'
        + '<p class="dg-subtitle">' + esc(sub) + '</p>'
        + optsHtml
        + '</div>';
    }).join('');

    dynStepsBox.innerHTML = html;
    stepNodes = Array.prototype.slice.call(dynStepsBox.querySelectorAll('.dg-step'));
    stepNodes.push(finalStep);

    bindStepInputs();
    updateUI();
  }

  function bindStepInputs() {
    dynStepsBox.querySelectorAll('.dg-step').forEach(function (stepEl) {
      var sid = stepEl.getAttribute('data-step-id');
      var champ = stepEl.getAttribute('data-champ') || '';
      var question = stepEl.getAttribute('data-question') || champ;
      var isMulti = stepEl.getAttribute('data-multi') === '1';
      var isAuto = stepEl.getAttribute('data-auto') === '1';

      stepEl.querySelectorAll('.dg-option-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var oid = parseInt(btn.getAttribute('data-opt-id'), 10);
          var val = btn.getAttribute('data-val') || btn.textContent.trim();
          if (isMulti) {
            btn.classList.toggle('is-selected');
            var sel = Array.prototype.slice.call(stepEl.querySelectorAll('.dg-option-btn.is-selected'));
            answers[champ] = { question: question, values: sel.map(function (b) { return b.getAttribute('data-val') || b.textContent.trim(); }) };
            chosenOptionsByStep[sid] = sel.map(function (b) { return parseInt(b.getAttribute('data-opt-id'), 10); });
          } else {
            stepEl.querySelectorAll('.dg-option-btn').forEach(function (b) { b.classList.remove('is-selected'); });
            btn.classList.add('is-selected');
            answers[champ] = { question: question, values: [val] };
            chosenOptionsByStep[sid] = oid ? [oid] : [];
            if (isAuto && curIdx < stepNodes.length - 1) {
              setTimeout(function () { goToStep(curIdx + 1); }, 180);
            }
          }
        });
      });

      var freeInput = stepEl.querySelector('.dg-free-input');
      if (freeInput) {
        freeInput.addEventListener('input', function () {
          var v = freeInput.value.trim();
          answers[champ] = { question: question, values: v ? [v] : [] };
        });
      }
    });
  }

  function loadRecommendations() {
    var fd = formsData[activeFormIdx] || formsData[0];
    var formInfo = fd.form || {};
    if (parseInt(formInfo.mode_recommandation || 0, 10) !== 1 || stepNodes.length <= 1) {
      if (recoWrap) recoWrap.style.display = 'none';
      return;
    }

    var allOptIds = [];
    Object.keys(chosenOptionsByStep).forEach(function (k) {
      (chosenOptionsByStep[k] || []).forEach(function (oid) {
        if (oid > 0) allOptIds.push(oid);
      });
    });

    recoWrap.style.display = 'block';
    recoGrid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:1rem;color:var(--shop-text-secondary);font-size:0.85rem;">Recherche des meilleurs produits selon vos critères…</div>';

    fetch(baseUrl + 'ajax/diagnostic_recommend.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ form_id: parseInt(formInfo.id || 1, 10), option_ids: allOptIds })
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
      if (!data || !data.ok || !data.products || data.products.length === 0) {
        recoWrap.style.display = 'none';
        lastRecommended = [];
        return;
      }
      lastRecommended = data.products;
      recoGrid.innerHTML = data.products.map(function (p) {
        var tags = (p.matches || []).map(function (m) {
          return '<span class="dg-reco-tag">' + esc(m) + '</span>';
        }).join('');
        var cmpBtn = canCompare
          ? '<button type="button" class="dg-reco-cmp compare-ol" data-compare-id="' + p.id + '" onclick=\'compareToggle(' + p.id + ', ' + JSON.stringify(p.titre) + ', ' + JSON.stringify(p.photo) + ')\' title="Comparer"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 0-2-2V9m0 0h18"/></svg></button>'
          : '';
        return '<div class="dg-reco-card">'
          + '<a href="' + esc(p.lien) + '" class="dg-reco-img"><img src="' + esc(p.photo) + '" alt="' + esc(p.titre) + '" loading="lazy"></a>'
          + '<a href="' + esc(p.lien) + '" class="dg-reco-title">' + esc(p.titre) + '</a>'
          + (tags ? '<div class="dg-reco-tags">' + tags + '</div>' : '')
          + '<div class="dg-reco-price">' + esc(p.prix_formate) + (p.has_promo ? ' <span style="text-decoration:line-through;color:#94a3b8;font-size:0.75rem;font-weight:500;">' + esc(p.prix_barre_formate) + '</span>' : '') + '</div>'
          + '<div class="dg-reco-actions">'
            + '<button type="button" class="dg-reco-btn" onclick="addToCart(' + p.id + ', \'1\')">'
              + '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>'
              + ' Ajouter'
            + '</button>'
            + cmpBtn
          + '</div>'
        + '</div>';
      }).join('');
    })
    .catch(function () {
      recoWrap.style.display = 'none';
    });
  }

  function goToStep(nextIdx) {
    curIdx = Math.max(0, Math.min(stepNodes.length - 1, nextIdx));
    updateUI();
    if (stepNodes[curIdx] && stepNodes[curIdx].getAttribute('data-final') === '1') {
      loadRecommendations();
    }
  }

  function updateUI() {
    stepNodes.forEach(function (s, idx) { s.classList.toggle('is-active', idx === curIdx); });
    var pct = Math.round(((curIdx + 1) / Math.max(1, stepNodes.length)) * 100);
    if (stepCurEl) stepCurEl.textContent = String(curIdx + 1);
    if (stepTotalEl) stepTotalEl.textContent = String(stepNodes.length);
    if (pctEl) pctEl.textContent = pct + '%';
    if (barEl) barEl.style.width = pct + '%';
    prevBtn.style.display = curIdx > 0 ? 'inline-flex' : 'none';
    var isFinal = stepNodes[curIdx] && stepNodes[curIdx].getAttribute('data-final') === '1';
    nextBtn.textContent = isFinal ? 'Envoyer ma demande ✓' : 'Suivant →';
  }

  root.querySelectorAll('.dg-form-tab').forEach(function (tab, idx) {
    tab.addEventListener('click', function () {
      root.querySelectorAll('.dg-form-tab').forEach(function (t) { t.classList.remove('is-active'); });
      tab.classList.add('is-active');
      successBox.style.display = 'none';
      wizardBody.style.display = 'block';
      renderForm(idx);
    });
  });

  prevBtn.addEventListener('click', function () {
    if (curIdx > 0) goToStep(curIdx - 1);
  });

  nextBtn.addEventListener('click', function () {
    var active = stepNodes[curIdx];
    if (!active) return;

    if (active.getAttribute('data-final') !== '1') {
      if (curIdx < stepNodes.length - 1) goToStep(curIdx + 1);
      return;
    }

    var nom = document.getElementById('<?php echo $diag_uid; ?>-nom').value.trim();
    var prenom = document.getElementById('<?php echo $diag_uid; ?>-prenom').value.trim();
    var tel = document.getElementById('<?php echo $diag_uid; ?>-tel').value.trim();
    var adresse = document.getElementById('<?php echo $diag_uid; ?>-adresse').value.trim();
    var notes = document.getElementById('<?php echo $diag_uid; ?>-notes').value.trim();
    var wa = document.getElementById('<?php echo $diag_uid; ?>-wa').checked;

    errBox.style.display = 'none';
    if (!nom || !tel) {
      errBox.textContent = 'Merci de renseigner votre nom et votre numéro de téléphone.';
      errBox.style.display = 'block';
      return;
    }

    var fd = formsData[activeFormIdx] || formsData[0];
    var formInfo = fd.form || {};

    nextBtn.disabled = true;
    var oldLabel = nextBtn.textContent;
    nextBtn.textContent = 'Envoi en cours…';

    fetch(baseUrl + 'ajax/diagnostic_submit.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        form_id: parseInt(formInfo.id || 1, 10),
        form_titre: formInfo.titre || '',
        nom: nom,
        prenom: prenom,
        telephone: tel,
        whatsapp: wa ? 1 : 0,
        adresse: adresse,
        notes: notes,
        answers: answers,
        recommended: lastRecommended
      })
    })
    .then(function (r) { return r.json().then(function (d) { return { status: r.status, data: d }; }); })
    .then(function (res) {
      nextBtn.disabled = false;
      nextBtn.textContent = oldLabel;
      if (!res.data || !res.data.ok) {
        errBox.textContent = (res.data && res.data.message) ? res.data.message : 'Une erreur est survenue.';
        errBox.style.display = 'block';
        return;
      }
      wizardBody.style.display = 'none';
      successBox.style.display = 'block';
      var st = successBox.querySelector('.dg-success-text');
      if (st && res.data.message) st.textContent = res.data.message;
    })
    .catch(function () {
      nextBtn.disabled = false;
      nextBtn.textContent = oldLabel;
      errBox.textContent = 'Erreur réseau lors de l\'envoi.';
      errBox.style.display = 'block';
    });
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      errBox.style.display = 'none';
      successBox.style.display = 'none';
      wizardBody.style.display = 'block';
      renderForm(activeFormIdx);
    });
  }

  renderForm(0);
})();
</script>
