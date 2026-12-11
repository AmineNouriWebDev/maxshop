-- ============================================================
-- Nouveaux blocs d'accueil « tendance 2026 » (inactifs par défaut)
--  13 = FAQ accordéon
--  14 = Produits en onglets (nouveautés / mieux notés / promos / coups de cœur)
--  15 = Bento éditorial (catégories, univers, images)
--  16 = Chiffres clés animés (preuve sociale)
--  17 = Marques / logos défilants
--  18 = Compte à rebours / offre flash
--
-- Idempotent : les types et les blocs de démonstration ne sont créés
-- qu'une seule fois. Les blocs sont créés avec etat=0 et
-- affichage_accueil=0 : le super admin les active quand il le souhaite.
-- ============================================================

INSERT INTO `liste_sections` (`id`, `titre`, `etat`) VALUES
  (13, 'FAQ accordéon', 1),
  (14, 'Produits en onglets', 1),
  (15, 'Bento éditorial', 1),
  (16, 'Chiffres clés', 1),
  (17, 'Marques', 1),
  (18, 'Compte à rebours', 1)
ON DUPLICATE KEY UPDATE `titre` = VALUES(`titre`), `etat` = VALUES(`etat`);

-- Sécurité : garantir que les nouveaux types sont visibles dans l'admin.
UPDATE `liste_sections` SET `etat` = '1' WHERE `id` BETWEEN 13 AND 18;

-- ── Bloc 13 : FAQ ────────────────────────────────────────────
INSERT INTO `bloc_accueil`
(`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`, `lien`, `lienen`,
 `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`, `type_section`, `ordre`, `etat`, `auteur`,
 `datecreation`, `icone`, `badge_titre`, `options`)
SELECT 'Questions fréquentes', '', '', '', '', '', 'faq', '', '', '',
       '1', '0', '4', '1', '13', '20', '0', '0',
       '', 'fa-solid fa-circle-question', '',
       '{"bg":"default","bg_image":"","padding":"md","title_align":"left","title_size":"md","columns":4,"limit":0,"layout":"grid","mobile_hidden":"0","desktop_hidden":"0","faq_open":"1","tabs":"recent,best,promo","bento_layout":"feature","brands_source":"auto","countdown_end":"","countdown_text":"","countdown_cta":"Voir les offres","countdown_link":"","countdown_coupon":""}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `titre` = 'Questions fréquentes');

-- ── Bloc 14 : Produits en onglets ───────────────────────────
INSERT INTO `bloc_accueil`
(`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`, `lien`, `lienen`,
 `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`, `type_section`, `ordre`, `etat`, `auteur`,
 `datecreation`, `icone`, `badge_titre`, `options`)
SELECT 'Nos sélections', '', '', '', '', '', 'selections', '', '', '',
       '1', '0', '4', '1', '14', '21', '0', '0',
       '', 'fa-solid fa-table-columns', '',
       '{"bg":"default","bg_image":"","padding":"md","title_align":"left","title_size":"md","columns":3,"limit":6,"layout":"grid","mobile_hidden":"0","desktop_hidden":"0","faq_open":"1","tabs":"recent,best,promo","bento_layout":"feature","brands_source":"auto","countdown_end":"","countdown_text":"","countdown_cta":"Voir les offres","countdown_link":"","countdown_coupon":""}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `titre` = 'Nos sélections');

-- ── Bloc 15 : Bento éditorial ───────────────────────────────
INSERT INTO `bloc_accueil`
(`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`, `lien`, `lienen`,
 `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`, `type_section`, `ordre`, `etat`, `auteur`,
 `datecreation`, `icone`, `badge_titre`, `options`)
SELECT 'Explorez nos univers', '', '', '', '', '', 'univers', '', '', '',
       '1', '0', '4', '1', '15', '22', '0', '0',
       '', 'fa-solid fa-shapes', '',
       '{"bg":"default","bg_image":"","padding":"md","title_align":"left","title_size":"md","columns":4,"limit":6,"layout":"grid","mobile_hidden":"0","desktop_hidden":"0","faq_open":"1","tabs":"recent,best,promo","bento_layout":"feature","brands_source":"auto","countdown_end":"","countdown_text":"","countdown_cta":"Voir les offres","countdown_link":"","countdown_coupon":""}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `titre` = 'Explorez nos univers');

-- ── Bloc 16 : Chiffres clés ─────────────────────────────────
INSERT INTO `bloc_accueil`
(`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`, `lien`, `lienen`,
 `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`, `type_section`, `ordre`, `etat`, `auteur`,
 `datecreation`, `icone`, `badge_titre`, `options`)
SELECT 'La confiance en chiffres', '', '', '', '', '', 'chiffres', '', '', '',
       '1', '0', '3', '1', '16', '23', '0', '0',
       '', 'fa-solid fa-chart-simple', '',
       '{"bg":"soft","bg_image":"","padding":"md","title_align":"center","title_size":"md","columns":4,"limit":0,"layout":"grid","mobile_hidden":"0","desktop_hidden":"0","faq_open":"1","tabs":"recent,best,promo","bento_layout":"feature","brands_source":"auto","countdown_end":"","countdown_text":"","countdown_cta":"Voir les offres","countdown_link":"","countdown_coupon":""}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `titre` = 'La confiance en chiffres');

-- ── Bloc 17 : Marques ───────────────────────────────────────
INSERT INTO `bloc_accueil`
(`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`, `lien`, `lienen`,
 `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`, `type_section`, `ordre`, `etat`, `auteur`,
 `datecreation`, `icone`, `badge_titre`, `options`)
SELECT 'Les marques que nous distribuons', '', '', '', '', '', 'marques', '', '', '',
       '1', '0', '6', '1', '17', '24', '0', '0',
       '', 'fa-solid fa-trademark', '',
       '{"bg":"default","bg_image":"","padding":"sm","title_align":"center","title_size":"md","columns":4,"limit":12,"layout":"carousel","mobile_hidden":"0","desktop_hidden":"0","faq_open":"1","tabs":"recent,best,promo","bento_layout":"feature","brands_source":"auto","countdown_end":"","countdown_text":"","countdown_cta":"Voir les offres","countdown_link":"","countdown_coupon":""}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `titre` = 'Les marques que nous distribuons');

-- ── Bloc 18 : Compte à rebours ──────────────────────────────
INSERT INTO `bloc_accueil`
(`titre`, `titreen`, `contenu`, `contenuen`, `image`, `photo`, `ancre`, `ancreen`, `lien`, `lienen`,
 `affichage_titre`, `affichage_accueil`, `num_col`, `num_rows`, `type_section`, `ordre`, `etat`, `auteur`,
 `datecreation`, `icone`, `badge_titre`, `options`)
SELECT 'Offre flash', '', '', '', '', '', 'offre-flash', '', '', '',
       '1', '0', '12', '1', '18', '25', '0', '0',
       '', 'fa-solid fa-bolt', 'Offre limitée',
       '{"bg":"default","bg_image":"","padding":"md","title_align":"left","title_size":"md","columns":4,"limit":0,"layout":"grid","mobile_hidden":"0","desktop_hidden":"0","faq_open":"1","tabs":"recent,best,promo","bento_layout":"feature","brands_source":"auto","countdown_end":"2027-12-31T23:59","countdown_text":"Jusqu''à -40% sur une sélection high-tech. Stocks limités.","countdown_cta":"Voir les offres","countdown_link":"boutique","countdown_coupon":"MAX40"}'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `bloc_accueil` WHERE `titre` = 'Offre flash');

-- ── Contenus de démonstration : FAQ ─────────────────────────
INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, '', '', '', 'Comment passer commande ?',
       'Ajoutez vos articles au panier, choisissez votre mode de livraison puis validez le paiement. Vous recevez une confirmation immédiatement.',
       'fa-solid fa-bag-shopping', 1
FROM `bloc_accueil` b
WHERE b.titre = 'Questions fréquentes'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Comment passer commande ?');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, '', '', '', 'Quels sont les délais de livraison ?',
       'La plupart des commandes sont expédiées sous 24h ouvrées. Le délai dépend ensuite de votre région : 1 à 3 jours en Tunisie.',
       'fa-solid fa-truck-fast', 2
FROM `bloc_accueil` b
WHERE b.titre = 'Questions fréquentes'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Quels sont les délais de livraison ?');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, '', '', '', 'Puis-je payer à la livraison ?',
       'Oui, le paiement à la livraison est disponible dans la majorité des zones. Vous pouvez aussi payer en ligne de façon sécurisée.',
       'fa-solid fa-wallet', 3
FROM `bloc_accueil` b
WHERE b.titre = 'Questions fréquentes'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Puis-je payer à la livraison ?');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, '', '', '', 'Comment contacter le service client ?',
       'Notre équipe répond par téléphone et WhatsApp du lundi au samedi. Vous pouvez aussi utiliser le formulaire de la page Contact.',
       'fa-solid fa-headset', 4
FROM `bloc_accueil` b
WHERE b.titre = 'Questions fréquentes'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Comment contacter le service client ?');

-- ── Contenus de démonstration : bento ───────────────────────
INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, 'media/products/3928-produits-smartphone-nokia-c32-4g-128go-noir.jpg', 'Découvrir', 'boutique', 'Smartphones', 'Les modèles du moment', 'fa-solid fa-mobile-screen', 1
FROM `bloc_accueil` b
WHERE b.titre = 'Explorez nos univers'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Smartphones');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, 'media/products/3967-produits-pc-portable-dell-vostro-3520-i3-12e-gen-8g-512go-ssd-noir.jpg', 'Découvrir', 'boutique', 'Ordinateurs', 'Bureautique et gaming', 'fa-solid fa-laptop', 2
FROM `bloc_accueil` b
WHERE b.titre = 'Explorez nos univers'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Ordinateurs');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, 'media/products/3997-produits-pc-portable-asus-vivobook-15-x1504va-i3-13gen-4go-256go-ssd-silver-1-1.jpg', 'Découvrir', 'boutique', 'Accessoires', 'Pour compléter votre setup', 'fa-solid fa-keyboard', 3
FROM `bloc_accueil` b
WHERE b.titre = 'Explorez nos univers'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Accessoires');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, 'media/products/3977-produits-pc-de-bureau-hp-pro-290-g9-i3-12e-gen-8go-512go-ssd-noir.jpg', 'Découvrir', 'boutique', 'Bureaux & pros', 'Des configurations fiables', 'fa-solid fa-desktop', 4
FROM `bloc_accueil` b
WHERE b.titre = 'Explorez nos univers'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Bureaux & pros');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, 'media/products/4008-produits-smartphone-oppo-a3-8go-256go-violet.jpg', 'Découvrir', 'boutique', 'Nouveautés', 'Les dernières arrivées', 'fa-solid fa-sparkles', 5
FROM `bloc_accueil` b
WHERE b.titre = 'Explorez nos univers'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = 'Nouveautés');

-- ── Contenus de démonstration : chiffres clés ───────────────
INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, '', '', '', '12 000', 'Clients satisfaits', 'fa-solid fa-users', 1
FROM `bloc_accueil` b
WHERE b.titre = 'La confiance en chiffres'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = '12 000');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, '', '', '', '4,9/5', 'Note moyenne', 'fa-solid fa-star', 2
FROM `bloc_accueil` b
WHERE b.titre = 'La confiance en chiffres'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = '4,9/5');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, '', '', '', '24h', 'Expédition rapide', 'fa-solid fa-truck-fast', 3
FROM `bloc_accueil` b
WHERE b.titre = 'La confiance en chiffres'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = '24h');

INSERT INTO `liste_section_content` (`idbloc`, `photo`, `photo_mobile`, `photo_tablet`, `lien_url`, `titre_bouton`, `lien`, `titre`, `contenu`, `icone`, `ordre`)
SELECT b.id, '', NULL, NULL, '', '', '', '15 ans', 'D''expérience', 'fa-solid fa-medal', 4
FROM `bloc_accueil` b
WHERE b.titre = 'La confiance en chiffres'
  AND NOT EXISTS (SELECT 1 FROM `liste_section_content` c WHERE c.idbloc = b.id AND c.titre = '15 ans');
