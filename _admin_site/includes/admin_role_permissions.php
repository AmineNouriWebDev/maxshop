<?php
/**
 * Bloc « Rôle & permissions » du formulaire administrateur.
 * Inclus par ajouter_admin.php et modifier_admin.php.
 *
 * Variables attendues :
 *   $target_admin_id       (int)    compte en cours d'édition (0 en création)
 *   $current_role          (string) 'admin' | 'super_admin'
 *   $current_permissions   (array)  permissions accordées
 */
if (!admin_is_super()) {
    return;
}

$target_admin_id = intval($target_admin_id ?? 0);
$current_role = ($current_role ?? 'admin') === 'super_admin' ? 'super_admin' : 'admin';
$current_permissions = is_array($current_permissions ?? null) ? $current_permissions : [];
$is_target_super = ($current_role === 'super_admin');
?>
<hr class="border-primary" style="margin:1.75rem 0 1.25rem;">

<div class="row">
  <div class="col-md-6">
    <div class="admin-form-group">
      <label>Rôle du compte</label>
      <select name="editor_role" id="editor_role" class="admin-input">
        <option value="admin" <?php if ($current_role === 'admin') echo 'selected'; ?>>Admin (accès métier)</option>
        <option value="super_admin" <?php if ($current_role === 'super_admin') echo 'selected'; ?>>Super admin (tous les droits)</option>
      </select>
      <small class="form-text text-muted">
        Le super admin possède tous les droits. Un admin ne voit que les écrans métier
        et les permissions cochées ci-dessous.
      </small>
    </div>
  </div>
</div>

<div class="admin-card-title mt-6 mb-2 text-lg">Permissions accordées à cet admin</div>
<p class="text-muted" style="font-size:.8125rem; margin-top:-.25rem;">
  Ces autorisations sont réservées au super admin et permettent de déléguer
  ponctuellement un écran sans changer le rôle du compte.
</p>

<div id="admin-permissions-box" style="opacity:<?php echo $is_target_super ? '.55' : '1'; ?>;">
  <?php foreach (admin_permission_groups() as $group_label => $permissions): ?>
    <div class="admin-card-title mt-6 mb-3" style="font-size:1rem;"><?php echo htmlspecialchars($group_label); ?></div>
    <div class="row">
      <?php foreach ($permissions as $perm_key => $perm_meta): ?>
        <div class="col-md-6" style="margin-bottom:.75rem;">
          <label style="font-weight:400; cursor:pointer; display:flex; gap:.6rem; align-items:flex-start;">
            <input type="checkbox"
                   class="perm-check"
                   name="permissions[]"
                   value="<?php echo htmlspecialchars($perm_key); ?>"
                   <?php if ($is_target_super || in_array($perm_key, $current_permissions, true)) echo 'checked'; ?>
                   <?php if ($is_target_super) echo 'disabled'; ?>
                   style="margin-top:.25rem;">
            <span>
              <strong style="display:block; font-size:.875rem;"><?php echo htmlspecialchars($perm_meta['label']); ?></strong>
              <span style="display:block; font-size:.75rem; color:var(--admin-text-muted, #6b7280);">
                <?php echo htmlspecialchars($perm_meta['description']); ?>
              </span>
            </span>
          </label>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</div>

<script>
(function () {
  var role = document.getElementById('editor_role');
  var box = document.getElementById('admin-permissions-box');
  if (!role || !box) return;

  function syncPermissions() {
    var isSuper = role.value === 'super_admin';
    box.style.opacity = isSuper ? '0.55' : '1';
    box.querySelectorAll('.perm-check').forEach(function (cb) {
      cb.disabled = isSuper;
      if (isSuper) cb.checked = true;
    });
  }

  role.addEventListener('change', syncPermissions);
  syncPermissions();
})();
</script>
