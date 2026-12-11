-- ============================================================
-- Marques : rattachement aux catégories parentes uniquement
--
-- Décision (11/12/2026) : une marque est affectée à une catégorie
-- parente (idparent = 0). Les sous-catégories héritent des marques
-- de leur catégorie parente. Les liaisons existantes sur des
-- sous-catégories sont donc remontées sur leur racine, sans doublon.
-- ============================================================

-- 1) Créer les liaisons sur la racine de chaque catégorie existante
INSERT INTO categories_marques (idcategorie, idmarque)
SELECT DISTINCT t.root_id, t.idmarque
FROM (
    SELECT
        cm.idmarque,
        CASE
            WHEN cb.idparent = 0 THEN cb.id
            WHEN p1.id IS NULL OR IFNULL(p1.idparent, 0) = 0 THEN cb.idparent
            ELSE IFNULL(p2.id, p1.idparent)
        END AS root_id
    FROM categories_marques cm
    JOIN categories_blog cb ON cb.id = cm.idcategorie
    LEFT JOIN categories_blog p1 ON p1.id = cb.idparent
    LEFT JOIN categories_blog p2 ON p2.id = p1.idparent
) t
WHERE t.root_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM categories_marques existing
      WHERE existing.idcategorie = t.root_id
        AND existing.idmarque = t.idmarque
  );

-- 2) Supprimer les liaisons portées par des sous-catégories
DELETE FROM categories_marques
WHERE idcategorie IN (SELECT id FROM categories_blog WHERE idparent <> 0);

-- 3) Dédoublonner les racines (sécurité avant clé unique)
DELETE cm1 FROM categories_marques cm1
JOIN categories_marques cm2
  ON cm1.idcategorie = cm2.idcategorie
 AND cm1.idmarque = cm2.idmarque
 AND cm1.id > cm2.id;

-- 4) Intégrité : une marque une seule fois par catégorie
ALTER TABLE categories_marques
    ADD UNIQUE KEY uq_cat_marque (idcategorie, idmarque),
    ADD KEY idx_cm_marque (idmarque);
