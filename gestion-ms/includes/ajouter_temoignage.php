<?php
if (isset($_POST['action']) && $_POST['action'] === 'ajt') {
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
    $datecreation = date('Y-m-d H:i:s');
    $auteur       = auteur_id();

    if ($nom !== '' && $message !== '') {
        $requete = "INSERT INTO `temoignages`
            (`type`, `nom`, `ville`, `note`, `message`, `produit_id`, `source_url`, `consentement`, `etat`, `ordre`, `datecreation`, `auteur`)
            VALUES
            ('" . $type . "', '" . $nom . "', '" . $ville . "', '" . $note . "', '" . $message . "', '" . $produit_id . "', '" . $source_url . "', '" . $consentement . "', '" . $etat . "', '" . $ordre . "', '" . $datecreation . "', '" . $auteur . "')";
        executeRequete($requete);
        $new_id = mysqli_insert_id($connexion);

        $photo = temoignage_upload_image('photo', $new_id, 'photo');
        if ($photo !== '') {
            executeRequete("UPDATE `temoignages` SET `photo` = '" . $photo . "' WHERE `id` = '" . intval($new_id) . "'");
        }
        $capture = temoignage_upload_image('capture', $new_id, 'capture');
        if ($capture !== '') {
            executeRequete("UPDATE `temoignages` SET `capture` = '" . $capture . "' WHERE `id` = '" . intval($new_id) . "'");
        }
    }

    echo '<script>window.location = "index.php?r=temoignages";</script>';
    exit;
}
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">Ajouter un témoignage</div>
            </div>
            <div class="admin-card-body">
                <div class="alert alert-info" style="background:color-mix(in srgb, var(--color-primary) 8%, #fff); border:1px solid color-mix(in srgb, var(--color-primary) 20%, #fff); border-radius:8px; padding:12px 16px; margin-bottom:16px; font-size:.875rem;">
                    Un avis n'est publié que si <strong>Consentement = Oui</strong> et <strong>État = Actif</strong>. Vérifiez l'orthographe et masquez les données personnelles des captures WhatsApp.
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Type <span class="text-danger">*</span></label>
                                <select name="type" class="admin-input">
                                    <option value="avis">Avis texte</option>
                                    <option value="whatsapp">Capture WhatsApp</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Nom du client <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="admin-input" required placeholder="Ex : Sonia B.">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Ville</label>
                                <input type="text" name="ville" class="admin-input" placeholder="Ex : Tunis">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>Note / 5</label>
                                <select name="note" class="admin-input">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <option value="<?php echo $i; ?>" <?php if ($i === 5) echo 'selected'; ?>><?php echo str_repeat('★', $i) . str_repeat('☆', 5 - $i); ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Produit lié <small style="color:var(--color-text-muted);">(optionnel)</small></label>
                                <input type="number" name="produit_id" class="admin-input" min="0" placeholder="ID du produit">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="admin-form-group">
                                <label>Lien vers l'avis original <small style="color:var(--color-text-muted);">(optionnel)</small></label>
                                <input type="url" name="source_url" class="admin-input" placeholder="https://...">
                            </div>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Message <span class="text-danger">*</span></label>
                        <textarea name="message" class="admin-input" rows="4" required placeholder="Le contenu de l'avis..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Photo du client <small style="color:var(--color-text-muted);">(optionnel)</small></label>
                                <input type="file" name="photo" class="admin-input" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="admin-form-group">
                                <label>Capture WhatsApp <small style="color:var(--color-text-muted);">(type WhatsApp)</small></label>
                                <input type="file" name="capture" class="admin-input" accept="image/*">
                                <small class="form-text text-muted">Capture d'écran de la conversation, données personnelles masquées.</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>Ordre</label>
                                <input type="number" name="ordre" value="<?php echo afficheMaxOrdre('temoignages', 1); ?>" class="admin-input">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="admin-form-group">
                                <label>État</label>
                                <select name="etat" class="admin-input">
                                    <option value="1">Actif</option>
                                    <option value="0" selected>Inactif</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label style="font-weight:400; cursor:pointer;">
                            <input type="checkbox" name="consentement" value="1">
                            Le client a donné son accord pour publier cet avis
                        </label>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="admin-btn admin-btn-primary">Enregistrer</button>
                        <button type="button" class="admin-btn" onclick="location.href='index.php?r=temoignages'">Annuler</button>
                    </div>
                    <input type="hidden" name="action" value="ajt">
                </form>
            </div>
        </div>
    </div>
</div>
