<?php
/**
 * Admin — Modules du site
 *
 * Permet d'activer/désactiver les fonctionnalités optionnelles.
 * Les modules désactivés renvoient une 404 propre côté front.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['csrf_modules'])) {
    $_SESSION['csrf_modules'] = bin2hex(random_bytes(32));
}

$modulesMessage = '';
$modulesErreur  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modules_action'])) {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_modules'], (string) $token)) {
        $modulesErreur = 'Jeton de sécurité invalide. Rechargez la page.';
    } elseif ($_POST['modules_action'] === 'reset') {
        modules_reinitialiser();
        $modulesMessage = 'Modules réinitialisés aux valeurs par défaut.';
    } else {
        $coches = $_POST['modules'] ?? [];
        if (!is_array($coches)) {
            $coches = [];
        }
        foreach (modules_definitions() as $code => $def) {
            module_definir($code, isset($coches[$code]));
        }
        $modulesMessage = 'Configuration des modules enregistrée.';
    }
}

$modules = modules_tous();
$groupes = [
    'catalogue' => 'Catalogue & offres',
    'outils'    => 'Outils & configurateurs',
    'contenu'   => 'Contenu',
    'marketing' => 'Marketing',
];
?>
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.5rem;height:1.5rem;color:var(--color-primary);">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25A2.25 2.25 0 0 0 10.5 18v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25V18A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75H18a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    Modules du site
                </div>
            </div>
            <div class="admin-card-body">
                <p style="color:#64748b;margin:0 0 1.25rem;max-width:760px;">
                    Activez uniquement les fonctionnalités utiles à ce client. Les modules désactivés
                    ne sont pas accessibles sur le site public (404) et n'apparaissent pas dans le sitemap.
                    <strong>Les configurateurs sont désactivés par défaut</strong> : activez-les seulement
                    si le commerce en a besoin.
                </p>

                <?php if ($modulesMessage): ?>
                    <div class="admin-alert admin-alert-success" style="margin-bottom:1.25rem;">
                        <?php echo htmlspecialchars($modulesMessage, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                <?php if ($modulesErreur): ?>
                    <div class="admin-alert admin-alert-danger" style="margin-bottom:1.25rem;">
                        <?php echo htmlspecialchars($modulesErreur, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php?r=modules">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_modules'], ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="modules_action" value="save">

                    <?php foreach ($groupes as $groupeCode => $groupeLabel):
                        $items = array_filter($modules, static fn($m) => $m['categorie'] === $groupeCode);
                        if (!$items) { continue; }
                    ?>
                        <h3 style="font-size:0.95rem;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin:1.75rem 0 .75rem;">
                            <?php echo htmlspecialchars($groupeLabel, ENT_QUOTES, 'UTF-8'); ?>
                        </h3>

                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1rem;">
                            <?php foreach ($items as $code => $m): ?>
                                <?php $inputId = 'module_' . preg_replace('~[^a-z0-9_]~', '_', $code); ?>
                                <label for="<?php echo $inputId; ?>"
                                       style="display:flex;gap:.9rem;align-items:flex-start;padding:1rem 1.1rem;border:1px solid #e2e8f0;border-radius:.85rem;background:<?php echo $m['actif'] ? '#f0fdf4' : '#fff'; ?>;cursor:pointer;transition:border-color .15s,background .15s;">
                                    <input type="checkbox"
                                           id="<?php echo $inputId; ?>"
                                           name="modules[<?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?>]"
                                           value="1"
                                           <?php echo $m['actif'] ? 'checked' : ''; ?>
                                           style="margin-top:.2rem;width:1.15rem;height:1.15rem;accent-color:#6366f1;flex-shrink:0;">
                                    <span style="min-width:0;">
                                        <span style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                                            <strong style="color:#0f172a;font-size:.92rem;"><?php echo htmlspecialchars($m['label'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <?php if (!$m['disponible']): ?>
                                                <span style="font-size:.68rem;font-weight:600;padding:.15rem .45rem;border-radius:999px;background:#fef3c7;color:#92400e;">Bientôt</span>
                                            <?php endif; ?>
                                            <span style="font-size:.68rem;color:#94a3b8;">défaut : <?php echo $m['defaut'] ? 'actif' : 'inactif'; ?></span>
                                        </span>
                                        <span style="display:block;color:#64748b;font-size:.82rem;line-height:1.4;margin-top:.3rem;">
                                            <?php echo htmlspecialchars($m['description'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>

                    <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #e2e8f0;">
                        <button type="submit" class="admin-btn admin-btn-primary">Enregistrer</button>
                        <button type="submit" name="modules_action" value="reset" class="admin-btn admin-btn-ghost"
                                onclick="return confirm('Réinitialiser tous les modules aux valeurs par défaut ?');">
                            Réinitialiser
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
