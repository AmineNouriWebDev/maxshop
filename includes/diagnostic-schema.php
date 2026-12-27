<?php
/**
 * includes/diagnostic-schema.php
 * Auto-migration idempotente pour les questionnaires multi-univers
 * et le moteur de recommandation produits du Diagnostic.
 */

if (!function_exists('diagnostic_ensure_schema')) {
    function diagnostic_ensure_schema(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        global $connexion;
        if (!($connexion instanceof mysqli)) {
            return;
        }

        // 1. Table des questionnaires / univers (Caméras, Smartphones, PC, etc.)
        @mysqli_query(
            $connexion,
            "CREATE TABLE IF NOT EXISTS `diagnostic_formulaires` (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // 2. Colonnes sur diagnostic_etapes
        $c1 = @mysqli_query($connexion, "SHOW COLUMNS FROM `diagnostic_etapes` LIKE 'id_formulaire'");
        if ($c1 && mysqli_num_rows($c1) === 0) {
            @mysqli_query($connexion, "ALTER TABLE `diagnostic_etapes` ADD COLUMN `id_formulaire` int(11) NOT NULL DEFAULT 1 AFTER `id`");
        }

        // 3. Critères produit sur diagnostic_options
        $optCols = [
            'critere_categorie' => "ALTER TABLE `diagnostic_options` ADD COLUMN `critere_categorie` int(11) NOT NULL DEFAULT 0",
            'critere_motcle'    => "ALTER TABLE `diagnostic_options` ADD COLUMN `critere_motcle` varchar(255) NOT NULL DEFAULT ''",
            'critere_prix_min'  => "ALTER TABLE `diagnostic_options` ADD COLUMN `critere_prix_min` decimal(10,3) NULL DEFAULT NULL",
            'critere_prix_max'  => "ALTER TABLE `diagnostic_options` ADD COLUMN `critere_prix_max` decimal(10,3) NULL DEFAULT NULL",
        ];
        foreach ($optCols as $col => $sql) {
            $chk = @mysqli_query($connexion, "SHOW COLUMNS FROM `diagnostic_options` LIKE '$col'");
            if ($chk && mysqli_num_rows($chk) === 0) {
                @mysqli_query($connexion, $sql);
            }
        }

        // 4. Suivi questionnaire + produits recommandés sur diagnostic_demandes
        $demCols = [
            'id_formulaire'        => "ALTER TABLE `diagnostic_demandes` ADD COLUMN `id_formulaire` int(11) NOT NULL DEFAULT 1",
            'formulaire_titre'     => "ALTER TABLE `diagnostic_demandes` ADD COLUMN `formulaire_titre` varchar(255) NOT NULL DEFAULT ''",
            'produits_recommandes' => "ALTER TABLE `diagnostic_demandes` ADD COLUMN `produits_recommandes` text NULL",
        ];
        foreach ($demCols as $col => $sql) {
            $chk = @mysqli_query($connexion, "SHOW COLUMNS FROM `diagnostic_demandes` LIKE '$col'");
            if ($chk && mysqli_num_rows($chk) === 0) {
                @mysqli_query($connexion, $sql);
            }
        }

        // 5. Questionnaire initial par défaut si la table est vide
        $resCnt = @mysqli_query($connexion, "SELECT COUNT(*) AS n FROM `diagnostic_formulaires`");
        $rowCnt = $resCnt ? mysqli_fetch_assoc($resCnt) : null;
        if ($rowCnt && intval($rowCnt['n']) === 0) {
            @mysqli_query(
                $connexion,
                "INSERT INTO `diagnostic_formulaires` (`id`, `titre`, `slug`, `description`, `id_categorie`, `icone`, `mode_recommandation`, `actif`, `ordre`)
                 VALUES (1, 'Diagnostic & Conseil sur mesure', 'conseil-general', 'Répondez à quelques questions pour trouver la solution la plus adaptée à vos besoins.', 0, 'fa-solid fa-wand-magic-sparkles', 1, 1, 1)"
            );
        }
    }
}

if (!function_exists('diagnostic_get_formulaires')) {
    function diagnostic_get_formulaires(bool $onlyActive = false): array
    {
        diagnostic_ensure_schema();
        global $connexion;
        if (!($connexion instanceof mysqli)) {
            return [];
        }
        $where = $onlyActive ? "WHERE `actif` = 1" : "";
        $res = @mysqli_query($connexion, "SELECT * FROM `diagnostic_formulaires` $where ORDER BY `ordre` ASC, `id` ASC");
        $list = [];
        while ($res && ($row = mysqli_fetch_assoc($res))) {
            $list[] = $row;
        }
        return $list;
    }
}

if (!function_exists('diagnostic_get_formulaire')) {
    function diagnostic_get_formulaire(int $id): ?array
    {
        diagnostic_ensure_schema();
        global $connexion;
        if (!($connexion instanceof mysqli) || $id <= 0) {
            return null;
        }
        $res = @mysqli_query($connexion, "SELECT * FROM `diagnostic_formulaires` WHERE `id` = " . intval($id) . " LIMIT 1");
        return ($res && ($row = mysqli_fetch_assoc($res))) ? $row : null;
    }
}
