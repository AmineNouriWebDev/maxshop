-- ============================================================
-- Hub super admin SEO / Suivi / PWA (page seoHub)
--
-- Nouveaux réglages stockés dans site_configuration, éditables
-- uniquement par le super admin (permission systeme.seo) :
--   suivi   : GA4, GTM, verification Bing, mode consentement
--   partage : image OG par defaut, cartes Twitter
--   schema  : activation des donnees structurees par type
--   PWA     : application installable (nom, couleurs, icones)
-- Les champs historiques analytics / google_search_console /
-- facebook_pixel / theme_color restent reutilises tels quels.
-- ============================================================

ALTER TABLE site_configuration
    ADD COLUMN IF NOT EXISTS ga4_id VARCHAR(30) NULL,
    ADD COLUMN IF NOT EXISTS gtm_id VARCHAR(30) NULL,
    ADD COLUMN IF NOT EXISTS bing_verification VARCHAR(64) NULL,
    ADD COLUMN IF NOT EXISTS ga_consent_mode TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS og_default_image VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS twitter_enabled TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS twitter_handle VARCHAR(30) NULL,
    ADD COLUMN IF NOT EXISTS twitter_card VARCHAR(20) NOT NULL DEFAULT 'summary_large_image',
    ADD COLUMN IF NOT EXISTS schema_org_enabled TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS schema_website TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS schema_organization TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS schema_store TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS schema_product TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS schema_breadcrumb TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS schema_faq TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS pwa_enabled TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS pwa_name VARCHAR(80) NULL,
    ADD COLUMN IF NOT EXISTS pwa_short_name VARCHAR(30) NULL,
    ADD COLUMN IF NOT EXISTS pwa_description VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS pwa_background_color VARCHAR(10) NOT NULL DEFAULT '#ffffff',
    ADD COLUMN IF NOT EXISTS pwa_display VARCHAR(20) NOT NULL DEFAULT 'standalone',
    ADD COLUMN IF NOT EXISTS pwa_orientation VARCHAR(20) NOT NULL DEFAULT 'portrait-primary',
    ADD COLUMN IF NOT EXISTS pwa_icon_192 VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS pwa_icon_512 VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS pwa_icon_maskable VARCHAR(255) NULL;
