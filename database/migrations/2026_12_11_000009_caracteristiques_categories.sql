-- ============================================================
-- Caractéristiques rattachées à des catégories
--
-- Une caractéristique (RAM, taille d'écran, ...) peut être affectée
-- à une ou plusieurs catégories depuis sa fiche (page
-- ?r=caracteristiques). Sur la page d'ajout de produit, seules les
-- caractéristiques affectées à la catégorie choisie (ou à ses
-- catégories parentes) sont proposées.
-- Une caractéristique sans aucune affectation reste proposée
-- partout (comportement historique, rétrocompatible).
-- ============================================================

CREATE TABLE IF NOT EXISTS caracteristiques_categories (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    idcaracteristique INT NOT NULL,
    idcategorie      INT NOT NULL,
    UNIQUE KEY uq_carac_cat (idcaracteristique, idcategorie),
    KEY idx_cc_categorie (idcategorie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
