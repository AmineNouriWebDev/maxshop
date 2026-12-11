-- ============================================================
-- Traçabilité du stock
--
-- Le stock ne se modifie qu'à la création du produit (quantité
-- initiale) puis depuis le gestionnaire de stock. Chaque mouvement
-- est journalisé ici : création, ajustement manuel, commande,
-- annulation de commande, validation...
-- Le compteur ne descend jamais sous 0 et l'état de stock
-- (produits.etat_stock) est resynchronisé sur les quantités réelles.
-- ============================================================

CREATE TABLE IF NOT EXISTS stock_mouvements (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    idproduit         INT NOT NULL,
    idvariation       INT NULL DEFAULT NULL,
    ancienne_quantite INT NOT NULL DEFAULT 0,
    nouvelle_quantite INT NOT NULL DEFAULT 0,
    delta             INT NOT NULL DEFAULT 0,
    source            VARCHAR(32) NOT NULL,
    motif             VARCHAR(255) NULL,
    auteur            VARCHAR(120) NULL,
    datecreation      DATETIME NOT NULL,
    KEY idx_sm_produit_date (idproduit, datecreation),
    KEY idx_sm_date (datecreation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Le compteur du stock s'arrête toujours à 0
UPDATE produits SET quantite = GREATEST(quantite, 0);
UPDATE produit_variations SET quantite = GREATEST(quantite, 0);

-- Resynchroniser l'état de stock sur les quantités réelles
UPDATE produits p
SET p.etat_stock = IF(
    p.quantite + COALESCE((SELECT SUM(v.quantite) FROM produit_variations v WHERE v.idproduit = p.id), 0) > 0,
    '1', '0'
);
