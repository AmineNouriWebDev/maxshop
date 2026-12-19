-- =============================================================================
-- 2026_12_19_000017_activate_home_demo_blocks.sql
-- Active les blocs de démonstration (ids 45 à 52 : Témoignages clients,
-- Avis WhatsApp, FAQ accordéon, Produits en onglets, Bento éditorial,
-- Chiffres clés, Marques, Compte à rebours) et les avis d'exemple
-- (consentement + état actif), afin que ces sections apparaissent
-- sur la page d'accueil.
--
-- Les blocs de démonstration sont créés avec etat=0 et
-- affichage_accueil=0 : ils restent inactifs tant que cette
-- migration n'est pas exécutée.
--
-- Réversible : mettre à 0 les blocs 45-52 et les avis d'exemple.
-- =============================================================================

UPDATE `bloc_accueil`
SET `etat` = '1', `affichage_accueil` = '1'
WHERE `id` BETWEEN 45 AND 52;

UPDATE `temoignages`
SET `consentement` = '1', `etat` = '1'
WHERE `nom` LIKE 'Exemple client%';
