<?php
/**
 * fction_temoignages.php — helpers du module témoignages / avis WhatsApp.
 */

function temoignage_get($id)
{
    $id = intval($id);
    if ($id <= 0) {
        return [];
    }
    $res = executeRequete("SELECT * FROM `temoignages` WHERE `id` = '" . $id . "' LIMIT 1");
    return ($res && ($row = mysqli_fetch_assoc($res))) ? $row : [];
}

function temoignage_toggle($id)
{
    $id = intval($id);
    $row = temoignage_get($id);
    if (!$row) {
        return;
    }
    $new = ($row['etat'] === '1') ? '0' : '1';
    executeRequete("UPDATE `temoignages` SET `etat` = '" . $new . "' WHERE `id` = '" . $id . "'");
}

/**
 * Archivage réversible : on ne supprime jamais la ligne ni les fichiers.
 */
function temoignage_archiver($id)
{
    $id = intval($id);
    executeRequete("UPDATE `temoignages` SET `etat` = '0' WHERE `id` = '" . $id . "'");
}

/**
 * Upload d'une image d'avis. Retourne le nom de fichier ou ''.
 */
function temoignage_upload_image($field, $id, $prefix = 'photo')
{
    if (empty($_FILES[$field]) || empty($_FILES[$field]['type'])) {
        return '';
    }

    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($_FILES[$field]['type'], $allowed, true)) {
        return '';
    }

    $extension = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $base_name = intval($id) . '-tem-' . preg_replace('/[^a-z0-9]+/', '-', nett(pathinfo($_FILES[$field]['name'], PATHINFO_FILENAME)));
    $base_name = trim($base_name, '-');
    if ($base_name === '') {
        $base_name = intval($id) . '-tem-' . $prefix;
    }
    $dest_base = "../media/site/" . $base_name;

    $webp = convertAndSaveWebP($_FILES[$field]['tmp_name'], $dest_base);
    if ($webp) {
        return $webp;
    }

    $destination = $base_name . '.' . $extension;
    if (copy($_FILES[$field]['tmp_name'], "../media/site/" . $destination)) {
        return $destination;
    }

    return '';
}

function temoignage_supprimer_image($id, $field)
{
    $allowed_fields = ['photo', 'capture'];
    if (!in_array($field, $allowed_fields, true)) {
        return;
    }
    $row = temoignage_get($id);
    if ($row && !empty($row[$field])) {
        $path = "../media/site/" . basename($row[$field]);
        if (is_file($path)) {
            @unlink($path);
        }
        executeRequete("UPDATE `temoignages` SET `" . $field . "` = '' WHERE `id` = '" . intval($id) . "'");
    }
}

/**
 * Nombre d'avis par état, pour les compteurs de la liste admin.
 *
 * @return array<string, int>
 */
function temoignage_stats()
{
    $stats = ['total' => 0, 'publies' => 0, 'attente_consentement' => 0, 'whatsapp' => 0];
    $res = executeRequete("SELECT type, etat, consentement FROM `temoignages`");
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $stats['total']++;
        if ($row['etat'] === '1' && $row['consentement'] === '1') {
            $stats['publies']++;
        }
        if ($row['consentement'] !== '1') {
            $stats['attente_consentement']++;
        }
        if ($row['type'] === 'whatsapp') {
            $stats['whatsapp']++;
        }
    }
    return $stats;
}
