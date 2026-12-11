-- ============================================================
-- Permissions déléguées aux administrateurs
--
-- Le super admin conserve tous les droits. Il peut en plus
-- accorder des capacités précises à un admin (thème, modules,
-- paramètres, comptes, types de blocs, paiement, SEO...).
--
-- On stocke la liste blanche des clés de permission dans une
-- colonne JSON légère (TEXT) pour rester réversible et éviter
-- une grosse migration RBAC tant que P2-01 n'est pas faite.
-- ============================================================

ALTER TABLE `editor`
  ADD COLUMN IF NOT EXISTS `permissions` TEXT NULL DEFAULT NULL;

-- Le compte historique devient super admin.
UPDATE `editor`
   SET `editor_group` = 'super_admin'
 WHERE `editor_user_name` = 'admin'
   AND (`editor_group` IS NULL OR `editor_group` <> 'super_admin');

-- Les autres comptes existants restent des admins standards.
UPDATE `editor`
   SET `editor_group` = 'admin'
 WHERE `editor_group` IS NULL OR `editor_group` = '';
