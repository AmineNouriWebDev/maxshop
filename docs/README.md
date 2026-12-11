# Documentation MaxShop / Offipro

Ce dossier centralise la vision produit, l'audit technique et la feuille de route.
Il sert aussi de **mémoire de projet** : chaque réalisation doit être cochée et
journalisée dans [`ROADMAP.md`](./ROADMAP.md).

## Sommaire

| Document | Rôle |
|---|---|
| [`AUDIT-TECHNIQUE.md`](./AUDIT-TECHNIQUE.md) | Audit complet de l'existant (sécurité, perf, architecture, SEO, UX, dette) |
| [`ARCHITECTURE-CIBLE.md`](./ARCHITECTURE-CIBLE.md) | Architecture recommandée, décision React, rôles, white-label, installateur |
| [`ROADMAP.md`](./ROADMAP.md) | Feuille de route vivante + journal des réalisations |
| [`INSTALLATION-CLIENT.md`](./INSTALLATION-CLIENT.md) | Procédure d'installation d'une instance vierge pour un nouveau client |
| [`MODULES-ET-PRESETS.md`](./MODULES-ET-PRESETS.md) | Modules optionnels (configurateurs, blog, etc.) et presets métier par type de commerce |
| [`BACKLOG-PAGE-ACCUEIL.md`](./BACKLOG-PAGE-ACCUEIL.md) | Backlog page d'accueil, blocs, témoignages WhatsApp, footer et config générale |
| [`SUPER-ADMIN-MENUS.md`](./SUPER-ADMIN-MENUS.md) | Matrice de visibilité des menus admin / super admin et réorganisation cible |
| [`AI-WORKFLOW.md`](./AI-WORKFLOW.md) | Méthode de travail avec des modèles IA gratuits (budget limité) |

## Règles de tenue à jour

1. Toute tâche terminée est cochée dans `ROADMAP.md` et ajoutée au **Journal des réalisations**.
2. Toute décision structurante est ajoutée dans `ARCHITECTURE-CIBLE.md` (section « Décisions »).
3. Aucun secret (mot de passe, clé API, token) ne doit être écrit dans ces fichiers.
4. Les documents décrivent l'état **réel** du code, pas l'état rêvé.

## Contexte rapide

- Application e-commerce PHP / MySQL, rendue côté serveur.
- Front public : 43 pages PHP, mélange Bootstrap 4 + Tailwind 4 + CSS custom.
- Administration : 116 routes dans un seul `switch`, ~126 fichiers d'includes.
- Base : 69 tables, `site_configuration` à ~80 colonnes, 16 thèmes.
- Volumétrie : ~123 700 lignes de PHP (hors librairies), ~3 100 médias (≈ 404 Mo) après nettoyage des orphelins.
- Catalogue de démonstration : 240 produits (3 par catégorie) + conserve les produits commandés et associés.
- Coordonnées publiques centralisées dans `includes/site-info.php` (header, top-bar, footer, contact, JSON-LD).
- Modules optionnels par site (`site_modules`) avec presets métier ; témoignages/avis WhatsApp inclus.
- Un seul site par instance aujourd'hui ; pas d'installateur ni de rôles fins.
