-- ============================================================
-- Bloc d'accueil « Diagnostic / Besoins client » (type 19)
-- Permet de placer le questionnaire diagnostic configurable
-- n'importe où dans la page d'accueil via bloc_accueil.
-- ============================================================

INSERT INTO `liste_sections` (`id`, `titre`, `etat`)
SELECT 19, 'Diagnostic / Besoins client', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `liste_sections` WHERE `id` = 19);

INSERT INTO `bloc_accueil`
(`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`, `lien`, `lienen`,
 `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`, `type_section`, `ordre`, `etat`, `auteur`,
 `datecreation`, `icone`, `badge_titre`, `options`)
SELECT 'Trouvez la solution adaptée à vos besoins', '', '', '', '', '', 'diagnostic', '', '', '',
       '1', '0', '4', '1', '19', '25', '0', '0',
       '', 'fa-solid fa-clipboard-question', 'Conseil gratuit',
       '{"bg":"tinted","bg_image":"","padding":"md","title_align":"center","title_size":"lg","subtitle":"Répondez à quelques questions pour recevoir une recommandation sur mesure.","header_style":"badge-pill","card_style":"modern","badge_anim":"shimmer","columns":4,"limit":0,"layout":"grid","gap":"md","anim":"fade-up","mobile_hidden":"0","desktop_hidden":"0"}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `type_section` = '19');
