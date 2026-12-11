-- =============================================================================
-- 2026_12_11_000004_create_temoignages.sql
-- Module « Témoignages clients » et « Avis WhatsApp ».
--
-- - Table `temoignages` : avis texte classiques ET captures WhatsApp.
-- - Deux types de blocs d'accueil (11 = avis, 12 = WhatsApp), désactivés par
--   défaut pour ne rien imposer aux sites existants.
-- - Trois exemples d'avis, eux aussi inactifs, pour tester l'admin.
--
-- Réversible : DROP TABLE temoignages; DELETE FROM liste_sections WHERE id IN (11,12);
-- =============================================================================

CREATE TABLE IF NOT EXISTS `temoignages` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `type` enum('avis','whatsapp') NOT NULL DEFAULT 'avis',
    `nom` varchar(120) NOT NULL,
    `ville` varchar(120) NOT NULL DEFAULT '',
    `note` tinyint(1) NOT NULL DEFAULT 5,
    `message` text NOT NULL,
    `photo` varchar(255) NOT NULL DEFAULT '',
    `capture` varchar(255) NOT NULL DEFAULT '',
    `produit_id` int(11) NOT NULL DEFAULT 0,
    `source_url` varchar(255) NOT NULL DEFAULT '',
    `consentement` enum('0','1') NOT NULL DEFAULT '0',
    `etat` enum('0','1') NOT NULL DEFAULT '1',
    `ordre` int(11) NOT NULL DEFAULT 0,
    `datecreation` varchar(20) NOT NULL DEFAULT '',
    `auteur` varchar(50) NOT NULL DEFAULT '',
    PRIMARY KEY (`id`),
    KEY `type_etat` (`type`, `etat`),
    KEY `ordre` (`ordre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Types de blocs. Les IDs 11/12 sont utilisés par le rendu front.
INSERT INTO `liste_sections` (`id`, `titre`, `etat`)
SELECT 11, 'Témoignages clients', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `liste_sections` WHERE `id` = 11);

INSERT INTO `liste_sections` (`id`, `titre`, `etat`)
SELECT 12, 'Avis WhatsApp', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `liste_sections` WHERE `id` = 12);

-- Bloc avis (inactif par défaut).
INSERT INTO `bloc_accueil`
    (`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`,
     `lien`, `lienen`, `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`,
     `type_section`, `ordre`, `etat`, `auteur`, `datecreation`, `icone`, `badge_titre`, `options`)
SELECT
    'Ils nous font confiance', '', '', '', '', '', 'avis-clients', '', '', '',
    '1', '0', 4, 1, '11',
    COALESCE((SELECT MAX(`ordre`) FROM `bloc_accueil`), 0) + 1,
    '0', 0, '', 'fa-solid fa-star', '',
    '{"bg":"default","padding":"md","title_align":"center","columns":3,"limit":9}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `type_section` = '11');

-- Bloc WhatsApp (inactif par défaut).
INSERT INTO `bloc_accueil`
    (`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`,
     `lien`, `lienen`, `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`,
     `type_section`, `ordre`, `etat`, `auteur`, `datecreation`, `icone`, `badge_titre`, `options`)
SELECT
    'Avis WhatsApp', '', '', '', '', '', 'avis-whatsapp', '', '', '',
    '1', '0', 3, 1, '12',
    COALESCE((SELECT MAX(`ordre`) FROM `bloc_accueil`), 0) + 2,
    '0', 0, '', 'fa-brands fa-whatsapp', '',
    '{"bg":"default","padding":"md","title_align":"center","columns":3,"limit":9}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `type_section` = '12');

-- Exemples d'avis (inactifs + consentement à confirmer par l'admin).
INSERT INTO `temoignages`
    (`type`, `nom`, `ville`, `note`, `message`, `consentement`, `etat`, `ordre`, `datecreation`)
SELECT * FROM (
    SELECT 'avis' AS `type`, 'Exemple client 1' AS `nom`, 'Tunis' AS `ville`, 5 AS `note`,
           'Commande reçue en 24h, produit conforme et bien emballé. Je recommande !' AS `message`,
           '0' AS `consentement`, '0' AS `etat`, 1 AS `ordre`, '' AS `datecreation`
    UNION ALL
    SELECT 'avis', 'Exemple client 2', 'Sfax', 5,
           'Très bon accueil en boutique et conseils utiles avant l''achat.',
           '0', '0', 2, ''
    UNION ALL
    SELECT 'avis', 'Exemple client 3', 'Sousse', 4,
           'Livraison rapide. Le service client a répondu à mes questions sur WhatsApp.',
           '0', '0', 3, ''
    UNION ALL
    SELECT 'whatsapp', 'Exemple client WhatsApp', 'Tunis', 5,
           'Bonjour, je confirme la réception du colis. Tout est parfait, merci beaucoup !',
           '0', '0', 4, ''
) AS demo
WHERE NOT EXISTS (SELECT 1 FROM `temoignages` LIMIT 1);
