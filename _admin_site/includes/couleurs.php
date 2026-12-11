<?php
/* ── Auto-create table if not exists ── */
executeRequete("CREATE TABLE IF NOT EXISTS `couleurs` (
    `id`     INT(11) NOT NULL AUTO_INCREMENT,
    `nom`    VARCHAR(100) NOT NULL,
    `code`   VARCHAR(20)  NOT NULL DEFAULT '#000000',
    `ordre`  INT(11)      NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

/* ── Delete ── */
if (isset($_GET['supprimer']) && $_GET['supprimer'] != '') {
    executeRequete("DELETE FROM `couleurs` WHERE `id`='" . (int) $_GET['supprimer'] . "'");
    phpToastRedirect('Couleur supprimée.', 'index.php?r=couleurs', 'success');
}

$res = executeRequete("SELECT c.*, COUNT(pc.idproduit) AS nb_produits FROM `couleurs` c LEFT JOIN produit_couleurs pc ON pc.idcouleur = c.id GROUP BY c.id ORDER BY c.nom ASC");
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);">
                        <path fill-rule="evenodd" d="M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5zM7.5 12a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zm5.25-1.5a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm5.25 1.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" clip-rule="evenodd" />
                    </svg>
                    Couleurs disponibles
                </div>
                <a href="index.php?r=ncouleur" class="admin-btn admin-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Ajouter une couleur
                </a>
            </div>
            <div class="admin-card-body">
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(158px,1fr));gap:16px;">
                <?php while ($c = mysqli_fetch_assoc($res)): ?>
                    <div style="border:1.5px solid var(--color-border);border-radius:16px;padding:18px 12px 12px;text-align:center;background:var(--color-bg-secondary,rgba(0,0,0,.015));transition:transform .15s,box-shadow .15s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 24px rgba(15,23,42,.10)';" onmouseout="this.style.transform='';this.style.boxShadow='';">
                        <div style="width:54px;height:54px;border-radius:50%;background:<?php echo htmlspecialchars($c['code']); ?>;border:2px solid rgba(15,23,42,.12);margin:0 auto 10px;box-shadow:inset 0 2px 6px rgba(255,255,255,.35),0 4px 10px rgba(15,23,42,.15);"></div>
                        <div style="font-weight:700;font-size:.95rem;line-height:1.25;"><?php echo htmlspecialchars($c['nom']); ?></div>
                        <button type="button" onclick="copierCodeCouleur('<?php echo htmlspecialchars($c['code'], ENT_QUOTES, 'UTF-8'); ?>')" title="Cliquer pour copier le code" style="background:none;border:none;color:var(--color-text-muted);font-family:monospace;font-size:.78rem;cursor:pointer;padding:2px 4px;"><?php echo htmlspecialchars($c['code']); ?></button>
                        <div style="color:var(--color-text-muted);font-size:.75rem;margin:2px 0 10px;"><?php echo intval($c['nb_produits']); ?> produit(s)</div>
                        <div style="display:flex;gap:6px;justify-content:center;">
                            <a href="index.php?r=mcouleur&amp;id=<?php echo intval($c['id']); ?>" class="admin-btn admin-btn-ghost btn-sm" title="Modifier"><i class="fa fa-pencil"></i></a>
                            <a href="javascript:void(0);" class="admin-btn admin-btn-ghost btn-sm" style="color:#dc2626;" title="Supprimer" onclick="confirmGlobalDelete('index.php?r=couleurs&amp;supprimer=<?php echo intval($c['id']); ?>')"><i class="fa fa-trash"></i></a>
                        </div>
                    </div>
                <?php endwhile; ?>
                </div>
                <?php if (mysqli_num_rows($res) === 0): ?>
                    <div class="admin-empty-state"><p style="margin:0;font-size:0.875rem;">Aucune couleur pour le moment.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
function copierCodeCouleur(code) {
    function confirme() {
        if (typeof showToast === 'function') { showToast('Code ' + code + ' copié.', 'success'); }
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(confirme).catch(confirme);
    } else {
        confirme();
    }
}
</script>
