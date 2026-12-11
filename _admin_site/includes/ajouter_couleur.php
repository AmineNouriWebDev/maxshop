<?php
/* ── Auto-create table ── */
executeRequete("CREATE TABLE IF NOT EXISTS `couleurs` (
    `id`     INT(11) NOT NULL AUTO_INCREMENT,
    `nom`    VARCHAR(100) NOT NULL,
    `code`   VARCHAR(20)  NOT NULL DEFAULT '#000000',
    `ordre`  INT(11)      NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if (!function_exists('couleur_normaliser_code')) {
    function couleur_normaliser_code($code, $fallback = '#000000')
    {
        $code = trim((string) $code);
        if (preg_match('/^#([0-9a-fA-F]{6})$/', $code)) {
            return strtolower($code);
        }
        if (preg_match('/^#([0-9a-fA-F]{3})$/', $code, $m)) {
            return strtolower('#' . $m[1][0] . $m[1][0] . $m[1][1] . $m[1][1] . $m[1][2] . $m[1][2]);
        }
        if (preg_match('/^[a-zA-Z]+$/', $code)) {
            return $code; // nom de couleur CSS (ex : Cyan)
        }
        return $fallback;
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'ajt') {
    $nom = formReception($_POST['nom']);
    $code = couleur_normaliser_code($_POST['code'] ?? '#000000');
    executeRequete("INSERT INTO `couleurs` (`nom`,`code`,`code_hexa`) VALUES ('$nom','$code','$code')");
    phpToastRedirect('Couleur ajoutée avec succès.', 'index.php?r=couleurs', 'success');
}
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);"><path fill-rule="evenodd" d="M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5zM7.5 12a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zm5.25-1.5a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm5.25 1.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" clip-rule="evenodd" /></svg>
                    Ajouter une couleur
                </div>
                <a href="index.php?r=couleurs" class="admin-btn admin-btn-ghost btn-sm"><i class="fa fa-arrow-left"></i> Retour aux couleurs</a>
            </div>
            <div class="admin-card-body" style="max-width:640px;">
                <form method="POST">
                    <input type="hidden" name="action" value="ajt">
                    <div class="admin-form-group">
                        <label for="couleurNom">Nom de la couleur <span style="color:#dc2626;">*</span></label>
                        <input type="text" id="couleurNom" name="nom" class="admin-input" placeholder="Ex : Rouge, Bleu Nuit, Vert…" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Code couleur (hexadécimal) <span style="color:#dc2626;">*</span></label>
                        <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                            <div id="colorPreview" style="width:56px;height:56px;border-radius:50%;background:#000000;border:2px solid rgba(15,23,42,.15);box-shadow:0 4px 12px rgba(15,23,42,.18);flex-shrink:0;"></div>
                            <input type="color" id="colorPicker" value="#000000" style="width:52px;height:46px;padding:3px;border:1.5px solid var(--color-border,#D1C8F0);border-radius:10px;cursor:pointer;background:#fff;" title="Choisir une couleur">
                            <input type="text" name="code" id="colorText" value="#000000" class="admin-input" placeholder="#RRGGBB" style="max-width:170px;font-family:monospace;">
                        </div>
                        <small style="display:block;color:var(--color-text-muted);margin-top:6px;">Cliquez sur le sélecteur ou saisissez un code hexadécimal — l’aperçu se met à jour en direct.</small>
                    </div>
                    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:22px;">
                        <a href="index.php?r=couleurs" class="admin-btn admin-btn-ghost">Annuler</a>
                        <button type="submit" class="admin-btn admin-btn-primary"><i class="fa fa-save" style="margin-right:6px;"></i>Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    var picker = document.getElementById('colorPicker');
    var text = document.getElementById('colorText');
    var preview = document.getElementById('colorPreview');
    if (!picker || !text || !preview) { return; }
    picker.addEventListener('input', function () { text.value = this.value; preview.style.background = this.value; });
    text.addEventListener('input', function () {
        preview.style.background = this.value;
        if (/^#[0-9a-fA-F]{6}$/.test(this.value.trim())) { picker.value = this.value.trim(); }
    });
})();
</script>
