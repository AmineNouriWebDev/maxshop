-- =============================================================================
-- 2026_12_11_000003_clean_contact_config.sql
-- Nettoie les doublons de coordonnées dans site_configuration.
--
-- Contexte :
--   - `adresse_contact` contenait parfois un e-mail alors que `email_contact`
--     existe déjà (libellé historique trompeur).
--   - On ne supprime aucune colonne : on vide seulement les valeurs aberrantes.
--
-- Réversible : sauvegarder la table avant exécution.
--   mysqldump ... site_configuration > site_configuration-before.sql
-- =============================================================================

-- Si l'e-mail principal est vide mais que `adresse_contact` contient un e-mail,
-- on récupère la valeur avant de vider le doublon.
UPDATE `site_configuration`
SET `email_contact` = `adresse_contact`
WHERE (`email_contact` IS NULL OR `email_contact` = '')
  AND `adresse_contact` LIKE '%@%';

-- `adresse_contact` ne doit plus contenir d'e-mail : c'est un complément d'adresse.
UPDATE `site_configuration`
SET `adresse_contact` = ''
WHERE `adresse_contact` LIKE '%@%';
