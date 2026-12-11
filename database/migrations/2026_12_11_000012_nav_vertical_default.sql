-- ============================================================
-- Barre verticale du menu principal : etat par defaut
--
-- nav_vertical_default : expanded (icones + libelles) | collapsed
-- (icones seules). Reglable depuis Administration > Parametres,
-- et le visiteur peut replier/deplier la barre (preference
-- conservee dans son navigateur).
-- ============================================================

ALTER TABLE site_configuration
    ADD COLUMN IF NOT EXISTS nav_vertical_default VARCHAR(20) NOT NULL DEFAULT 'expanded';
