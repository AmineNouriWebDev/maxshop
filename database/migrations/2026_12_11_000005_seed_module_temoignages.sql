-- =============================================================================
-- 2026_12_11_000005_seed_module_temoignages.sql
-- Enregistre le module « Témoignages & avis WhatsApp » dans `site_modules`.
--
-- Le module est actif par défaut, mais les blocs d'accueil correspondants
-- restent inactifs : rien ne change sur le front tant que l'admin ne les
-- active pas explicitement.
--
-- Réversible : DELETE FROM site_modules WHERE code = 'temoignages';
-- =============================================================================

INSERT INTO `site_modules` (`code`, `actif`)
SELECT 'temoignages', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `site_modules` WHERE `code` = 'temoignages');
