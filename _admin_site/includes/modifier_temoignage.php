<?php
$tm_id = intval($_GET['id'] ?? 0);
$temoignage = temoignage_get($tm_id);
if (!$temoignage) {
    echo '<div class="alert alert-danger">Témoignage introuvable.</div>';
    return;
}

if (isset($_POST['action']) && $_POST['action'] === 'mod') {
    $type         = ($_POST['type'] ?? 'avis') === 'whatsapp' ? 'whatsapp' : 'avis';
    $nom          = formReception($_POST['nom'] ?? '');
    $ville        = formReception($_POST['ville'] ?? '');
    $note         = max(1, min(5, intval($_POST['note'] ?? 5)));
    $message      = formReception($_POST['message'] ?? '');
    $produit_id   = intval($_POST['produit_id'] ?? 0);
    $source_url   = formReception($_POST['source_url'] ?? '');
    $consentement = !empty($_POST['consentement']) ? '1' : '0';
    $etat         = ($_POST['etat'] ?? '0') === '1' ? '1' : '0';
    $ordre        = intval($_POST['ordre'] ?? 0);

    if ($nom !== '' && $message !== '') {
        executeRequete("UPDATE `temoignages` SET
            `type` = '" . $type . "',
            `nom` = '" . $nom . "',
            `ville` = '" . $ville . "',
            `note` = '" . $note . "',
            `message` = '" . $message . "',
            `produit_id` = '" . $produit_id . "',
            `source_url` = '" . $source_url . "',
            `consentement` = '" . $consentement . "',
            `etat` = '" . $etat . "',
            `ordre` = '" . $ordre . "'
            WHERE `id` = '" . intval($tm_id) . "'");

        $photo = temoignage_upload_image('photo', $tm_id, 'photo');
        if ($photo !== '') {
            executeRequete("UPDATE `temoignages` SET `photo` = '" . $photo . "' WHERE `id` = '" . intval($tm_id) . "'");
        }
        $capture = temoignage_upload_image('capture', $tm_id, 'capture');
        if ($capture !== '') {
            executeRequete("UPDATE `temoignages` SET `capture` = '" . $capture . "' WHERE `id` = '" . intval($tm_id) . "'");
        }
    }

    echo '<script>window.location = "index.php?r=temoignages";</script>';
    exit;
}

$photo_url = $temoignage['photo'] !== '' ? (preg_match('#^https?://#i', $temoignage['photo']) ? $temoignage['photo'] : '../media/site/' . $temoignage['photo']) : '';
$capture_url = $temoignage['capture'] !== '' ? (preg_match('#^https?://#i', $temoignage['capture']) ? $temoignage['capture'] : '../media/site/' . $temoignage['capture']) : '';
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">Modifier le témoignage #<?php echo intval($tm_id); ?></div>
            </div>
            <div class="admin-card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Type <span class="text-danger">*</span></label>
                                <select name="type" class="admin-input">
                                    <option value="avis" <?php if ($temoignage['type'] === 'avis') echo 'selected'; ?>>Avis texte</option>
                                    <option value="whatsapp" <?php if ($temoignage['type'] === 'whatsapp') echo 'selected'; ?>>Capture WhatsApp</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Nom du client <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="admin-input" required value="<?php echo htmlspecialchars($temoignage['nom']); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Ville</label>
                                <input type="text" name="ville" class="admin-input" value="<?php echo htmlspecialchars($temoignage['ville']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>Note / 5</label>
                                <select name="note" class="admin-input">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <option value="<?php echo $i; ?>" <?php if (intval($temoignage['note']) === $i) echo 'selected'; ?>><?php echo str_repeat('★', $i) . str_repeat('☆', 5 - $i); ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Produit lié <small style="color:var(--color-text-muted);">(optionnel)</small></label>
                                <input type="number" name="produit_id" class="admin-input" min="0" value="<?php echo intval($temoignage['produit_id']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="admin-form-group">
                                <label>Lien vers l'avis original <small style="color:var(--color-text-muted);">(optionnel)</small></label>
                                <input type="url" name="source_url" class="admin-input" value="<?php echo htmlspecialchars($temoignage['source_url']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Message <span class="text-danger">*</span></label>
                        <textarea name="message" class="admin-input" rows="4" required><?php echo htmlspecialchars($temoignage['message']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Photo du client</label>
                                <?php if ($photo_url !== ''): ?>
                                    <div style="position:relative; display:inline-block; margin-bottom:8px;">
                                        <img src="<?php echo htmlspecialchars($photo_url); ?>" style="max-width:110px; border-radius:8px; border:1px solid var(--color-border);">
                                        <a href="index.php?r=temoignages&action=supp_image&field=photo&id=<?php echo intval($tm_id); ?>" onclick="return confirm('Supprimer cette photo ?');" title="Supprimer" style="position:absolute; top:-8px; right:-8px; background:#ef5350; color:#fff; border-radius:50%; width:20px; height:20px; display:flex; align-items:center; justify-content:center; text-decoration:none; font-size:.75rem;">×</a>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="photo" class="admin-input" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Capture WhatsApp</label>
                                <?php if ($capture_url !== ''): ?>
                                    <div style="position:relative; display:inline-block; margin-bottom:8px;">
                                        <img src="<?php echo htmlspecialchars($capture_url); ?>" style="max-width:110px; border-radius:8px; border:1px solid var(--color-border);">
                                        <a href="index.php?r=temoignages&action=supp_image&field=capture&id=<?php echo intval($tm_id); ?>" onclick="return confirm('Supprimer cette capture ?');" title="Supprimer" style="position:absolute; top:-8px; right:-8px; background:#ef5350; color:#fff; border-radius:50%; width:20px; height:20px; display:flex; align-items:center; justify-content:center; text-decoration:none; font-size:.75rem;">×</a>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="capture" class="admin-input" accept="image/*">
                                <small class="form-text text-muted">Masquez le numéro et les données personnelles.</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>Ordre</label>
                                <input type="number" name="ordre" value="<?php echo intval($temoignage['ordre']); ?>" class="admin-input">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>État</label>
                                <select name="etat" class="admin-input">
                                    <option value="1" <?php if ($temoignage['etat'] === '1') echo 'selected'; ?>>Actif</option>
                                    <option value="0" <?php if ($temoignage['etat'] !== '1') echo 'selected'; ?>>Inactif</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label style="font-weight:400; cursor:pointer;">
                            <input type="checkbox" name="consentement" value="1" <?php if ($temoignage['consentement'] === '1') echo 'checked'; ?>>
                            Le client a donné son accord pour publier cet avis
                        </label>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="admin-btn admin-btn-primary">Enregistrer</button>
                        <button type="button" class="admin-btn" onclick="location.href='index.php?r=temoignages'">Annuler</button>
                    </div>
                    <input type="hidden" name="action" value="mod">
                </form>
            </div>
        </div>
    </div>
</div>
