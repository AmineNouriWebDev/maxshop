-- ============================================================
-- Questionnaires multi-univers & Moteur de Recommandation
-- ============================================================

CREATE TABLE IF NOT EXISTS `diagnostic_formulaires` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `titre` varchar(255) NOT NULL,
    `slug` varchar(120) NOT NULL DEFAULT '',
    `description` text NULL,
    `id_categorie` int(11) NOT NULL DEFAULT 0,
    `icone` varchar(80) NOT NULL DEFAULT 'fa-solid fa-wand-magic-sparkles',
    `mode_recommandation` tinyint(1) NOT NULL DEFAULT 1,
    `actif` tinyint(1) NOT NULL DEFAULT 1,
    `ordre` int(11) NOT NULL DEFAULT 10,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `actif_ordre` (`actif`, `ordre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `diagnostic_formulaires` (`id`, `titre`, `slug`, `description`, `id_categorie`, `icone`, `mode_recommandation`, `actif`, `ordre`)
SELECT 1, 'Diagnostic & Conseil sur mesure', 'conseil-general', 'Répondez à quelques questions pour trouver la solution la plus adaptée à vos besoins.', 0, 'fa-solid fa-wand-magic-sparkles', 1, 1, 1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `diagnostic_formulaires`);
