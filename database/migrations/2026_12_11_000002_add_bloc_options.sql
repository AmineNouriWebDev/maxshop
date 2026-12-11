-- =============================================================================
-- 2026_12_11_000002_add_bloc_options.sql
-- Ajoute une colonne JSON `options` aux blocs d'accueil.
--
-- Objectif : stocker les options d'affichage avancées (fond, espacement,
-- alignement du titre, limite, tri, visibilité mobile/desktop) sans multiplier
-- les colonnes. Le front lit ces options avec des valeurs par défaut : un bloc
-- sans option se comporte exactement comme avant.
-- =============================================================================

ALTER TABLE `bloc_accueil`
    ADD COLUMN IF NOT EXISTS `options` JSON NULL AFTER `badge_titre`;
