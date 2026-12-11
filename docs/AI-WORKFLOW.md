# Travailler avec des modèles IA gratuits (budget limité)

Ce projet est gros (≈ 124 k lignes PHP, 69 tables). Les modèles gratuits ont une
fenêtre de contexte et un quota limités. La méthode ci-dessous évite les échecs
coûteux et permet d'avancer régulièrement.

---

## 1. Règles d'or

1. **Une tâche = un fichier ou un petit groupe de fichiers.**
   Ne jamais demander « refactorise l'admin » ou « migre tout en React ».
2. **Extraire avant de modifier.** Un fichier de 1 000+ lignes doit d'abord être
   découpé en morceaux compréhensibles.
3. **Donner le contexte exact.** Fichiers, schéma SQL, extrait, contraintes,
   critère d'acceptation. Pas de « voici mon projet, fais quelque chose ».
4. **Demander un diff ou un patch**, pas une réécriture complète.
5. **Vérifier systématiquement** : `php -l`, `curl`, requête SQL, test manuel.
6. **Committer petit et souvent**, avec l'ID de la roadmap (`P0-03`).
7. **Ne jamais coller de secrets** (clés API, mots de passe, tokens) dans un prompt.
8. **Mettre à jour la roadmap** après chaque réussite.

---

## 2. Répartition des modèles

| Type de tâche | Modèle recommandé | Pourquoi |
|---|---|---|
| Audit, architecture, sécurité | Modèle le plus capable disponible | Raisonnement long |
| Refactor ciblé, bug complexe | Modèle capable | Contexte et logique |
| CSS, composants, docs, tests | Modèle gratuit rapide | Tâches locales et vérifiables |
| Génération de boilerplate | Modèle gratuit | Peu de risque |
| Revue de code | Modèle différent de celui qui a écrit | Regard neuf |

> Alterner les modèles sur les tâches sensibles. Un modèle gratuit peut très bien
> écrire un composant ou un test, rarement une migration de sécurité complète.

---

## 3. Le « contexte pack »

Avant chaque demande, préparer un paquet de contexte minimal :

```text
1. Objectif de la tâche (1 phrase)
2. ID roadmap (ex. P0-03)
3. Fichiers concernés (chemins exacts + extraits)
4. Schéma des tables concernées
5. Contraintes (PHP 8.1, pas de framework, compatibilité existante)
6. Ce qu'il ne faut PAS toucher
7. Critère d'acceptation vérifiable
8. Format de sortie attendu (diff, fichier complet, commandes)
```

### Script utilitaire

Le script `scripts/context.sh` génère ce paquet (détection automatique de PHP via
Docker ou en local) :

```bash
./scripts/context.sh P0-03 \
  --files "_admin_site/login.php,connec.php" \
  --tables "editor,clients" \
  > /tmp/opencode/context-P0-03.md
```

Il produit : arbre du projet, version PHP, extraits des fichiers, schéma des tables,
et rappel des conventions.

### Scripts d'audit et de maintenance

| Script | Rôle | Sécurité |
|---|---|---|
| `scripts/media-audit.php` | Liste les médias orphelins (BDD + code), `--json`, `--apply` | Dry-run par défaut ; archive `tar.gz` + manifeste CSV avant suppression |
| `scripts/catalog-slim.php` | Réduit le catalogue à N produits/catégorie, `--keep=N`, `--mode=disable\|delete`, `--archive-only` | Archive SQL + images avant toute modification ; conserve produits commandés et associés |

> Toujours lancer ces scripts **sans `--apply`** d'abord, lire le résumé, puis
> appliquer. Les archives sont dans `storage/` (ignoré par Git).

---

## 4. Modèles de prompts

### 4.1 Audit / analyse ciblée

```text
Contexte : application e-commerce PHP 8.1 / MySQL, sans framework.
Tâche : analyser uniquement le fichier <chemin>.
Objectif : identifier les risques de sécurité et les bugs, sans réécrire.
Contraintes : ne propose que des changements compatibles avec l'existant.
Sortie : liste numérotée (gravité, ligne, problème, correction minimale).
Ne modifie aucun autre fichier.
```

### 4.2 Correction de bug

```text
Contexte : <extrait de code> + <comportement observé> + <comportement attendu>.
Tâche : proposer le correctif minimal.
Contraintes : pas de refactor global, pas de nouvelle dépendance.
Sortie : diff unifié + explication en 3 lignes + commande de test.
```

### 4.3 Nouvelle fonctionnalité

```text
Contexte : <fichiers existants> + <schéma>.
Tâche : implémenter <fonctionnalité> en respectant les patterns existants.
Contraintes : PHP 8.1, requêtes préparées pour tout nouveau SQL, CSRF si formulaire.
Sortie : liste des fichiers à créer/modifier, puis contenu complet de chaque fichier.
Inclure un test manuel pas à pas.
```

### 4.4 Refactor / extraction

```text
Contexte : le fichier <chemin> fait <N> lignes et mélange SQL/HTML/logique.
Tâche : extraire uniquement <partie> dans <nouveau fichier>.
Contraintes : comportement identique, aucun changement de sortie HTML.
Sortie : nouveau fichier + diff du fichier d'origine + procédure de vérification.
```

### 4.5 Tests

```text
Contexte : <fichier/fonction>.
Tâche : écrire des tests de fumée (curl + assertions) et/ou unitaires.
Contraintes : pas de framework lourd, exécutables en local.
Sortie : fichiers de test + commande d'exécution + résultat attendu.
```

### 4.6 Migration de données

```text
Contexte : tables <A> et <B>, colonnes <...>.
Tâche : écrire une migration idempotente qui <objectif>.
Contraintes : sauvegarde préalable, rollback fourni, aucune perte de données.
Sortie : script SQL up + down + procédure de vérification.
```

---

## 5. Découpage d'une tâche (exemple réel)

**Tâche P0-03 — Remplacer MD5 par `password_hash`.**

Découpage :

1. **P0-03a** : ajouter les helpers `hashPassword()` / `verifyPassword()` dans un
   fichier dédié, avec fallback MD5 pour l'existant. → 1 fichier, testable.
2. **P0-03b** : utiliser les helpers dans `_admin_site/login.php` + migration
   transparente. → 1 fichier.
3. **P0-03c** : utiliser les helpers dans `connexion.php` / `inscription.php`.
4. **P0-03d** : script de migration des comptes existants.
5. **P0-03e** : suppression des colonnes en clair.

Chaque sous-tâche est une demande séparée, avec son propre test. On ne demande
jamais les 5 d'un coup.

---

## 6. Definition of Done (à joindre à chaque tâche)

- [ ] `php -l` passe sur les fichiers modifiés.
- [ ] La page/route concernée répond sans erreur.
- [ ] Le comportement attendu est vérifié manuellement (décrit dans la tâche).
- [ ] Aucun secret ni donnée personnelle dans le code/les logs.
- [ ] Aucune régression sur les pages voisines.
- [ ] La roadmap est mise à jour (case + journal).
- [ ] Commit avec l'ID de tâche.

---

## 7. Conventions de commit

```text
<type>(<ID>): <description courte>

Types : feat, fix, chore, docs, refactor, perf, test, security
Exemples :
  security(P0-03): hash admin passwords with password_hash
  fix(P0-08): move sitemap generation out of admin bootstrap
  docs(P3-09): add client installation checklist
```

---

## 8. Garde-fous à rappeler au modèle

- Ne pas modifier les fichiers hors périmètre.
- Ne pas introduire de dépendance sans validation.
- Ne pas supprimer de fonctionnalité existante.
- Ne pas exposer d'erreurs SQL ou de secrets.
- Ne pas réécrire un fichier entier si un patch suffit.
- Toujours fournir la commande de vérification.
- Signaler les hypothèses et les points bloquants.

---

## 9. Suivi du budget IA

Tenir un mini-tableau (dans ce fichier ou la roadmap) :

| Date | Tâche | Modèle | Tentatives | Résultat | Temps |
|---|---|---|---|---:|---|
| 2026-12-11 | Audit initial | — | 1 | OK | — |
| 2026-12-11 | P0-15 slim catalogue + médias | — | 3 | OK | — |
| 2026-12-11 | P3-11 modules + P3-12 presets | — | 1 | OK | — |
| 2026-12-11 | P1-11 coordonnées + P4-13 carte + P5-10 options blocs | — | 1 | OK | `php -l`, pages 200 |
| 2026-12-11 | P4-14/P4-15 témoignages + WhatsApp | — | 1 | OK | CRUD + rendu temporaire |
| 2026-12-11 | P5-12 blocs 13–18 + P2-04 matrice menus | — | 1 | OK | `php -l`, blocs rendus 200 puis inactifs |

Conseils :

- Grouper les petites questions dans un même prompt.
- Réutiliser les context packs existants.
- Éviter les prompts « exploratoires » sur tout le dépôt.
- Préférer `grep`/lecture locale pour trouver les fichiers avant de solliciter le modèle.
- Demander d'abord un plan, puis valider, puis coder.

---

## 10. Rituel hebdomadaire

1. Choisir 1 à 3 tâches de la roadmap (chemin critique).
2. Préparer les context packs.
3. Implémenter avec le modèle adapté.
4. Vérifier et committer.
5. Mettre à jour `ROADMAP.md` (cases + journal).
6. Noter les blocages pour la semaine suivante.
