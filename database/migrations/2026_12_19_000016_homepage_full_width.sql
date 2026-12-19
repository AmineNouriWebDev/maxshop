-- =============================================================================
-- 2026_12_19_000016_homepage_full_width.sql
-- Page d'accueil en pleine largeur sur desktop.
--
-- Le conteneur homepage n'est plus plafonné par défaut : la valeur « full »
-- correspond désormais à max-width: none (100 % de la largeur disponible), avec
-- les marges internes responsives existantes pour ne jamais coller les bords
-- sur mobile. Les thèmes existants encore sur l'ancienne valeur par défaut
-- « wide » sont basculés vers « full » ; « boxed » et « wide » restent
-- sélectionnables dans le Thème Manager.
-- =============================================================================

ALTER TABLE `site_theme`
    MODIFY COLUMN `home_container` VARCHAR(12) NOT NULL DEFAULT 'full';

UPDATE `site_theme`
   SET `home_container` = 'full'
 WHERE `home_container` = 'wide';
