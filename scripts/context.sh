#!/usr/bin/env bash
# ============================================================
# scripts/context.sh — génère un "contexte pack" pour un modèle IA
# ============================================================
# Usage :
#   ./scripts/context.sh P0-03 \
#       --files "_admin_site/login.php,connec.php" \
#       --tables "editor,clients" \
#       --notes "Remplacer MD5 par password_hash"
#
# Options :
#   --files   liste de fichiers séparés par des virgules (chemins relatifs)
#   --tables  liste de tables dont on veut le schéma
#   --notes   note libre ajoutée en tête
#   --max-lines  nombre max de lignes par fichier (défaut 400)
#
# Le script n'inclut JAMAIS env.php, .env, ni les fichiers de secrets.
# ============================================================
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
TASK_ID="${1:-TASK}"; shift || true

FILES=""
TABLES=""
NOTES=""
MAX_LINES=400

while [[ $# -gt 0 ]]; do
  case "$1" in
    --files)   FILES="$2"; shift 2 ;;
    --tables)  TABLES="$2"; shift 2 ;;
    --notes)   NOTES="$2"; shift 2 ;;
    --max-lines) MAX_LINES="$2"; shift 2 ;;
    *) echo "Option inconnue : $1" >&2; exit 1 ;;
  esac
done

DB_HOST="${CONTEXT_DB_HOST:-base_de_donnees}"
DB_USER="${CONTEXT_DB_USER:-root}"
DB_PASS="${CONTEXT_DB_PASS:-root}"
DB_NAME="${CONTEXT_DB_NAME:-maxshop_db}"
DB_CONTAINER="${CONTEXT_DB_CONTAINER:-maxshop_db}"

echo "# Contexte — ${TASK_ID}"
echo
echo "Généré le : $(date -Iseconds)"
echo "Racine    : ${ROOT}"
if [[ -n "$NOTES" ]]; then
  echo
  echo "## Notes"
  echo
  echo "$NOTES"
fi

echo
echo "## Environnement"
echo
echo '```'
if command -v php >/dev/null 2>&1; then
  php -v | head -1
elif docker ps --format '{{.Names}}' 2>/dev/null | grep -qx "maxshop_app"; then
  docker exec maxshop_app php -v | head -1
else
  echo "php indisponible"
fi
echo '```'

echo
echo "## Arborescence (profondeur 2, hors node_modules/assets/dist/ckfinder)"
echo
echo '```'
( cd "$ROOT" && find . -maxdepth 2 \
    -path ./node_modules -prune -o \
    -path ./assets -prune -o \
    -path ./dist -prune -o \
    -path ./_admin_site/ckfinder -prune -o \
    -path ./.git -prune -o \
    -print | sort | sed 's|^\./||' | head -300 )
echo '```'

if [[ -n "$FILES" ]]; then
  echo
  echo "## Fichiers demandés"
  IFS=',' read -ra FILE_ARR <<< "$FILES"
  for f in "${FILE_ARR[@]}"; do
    f="$(echo "$f" | xargs)"
    [[ -z "$f" ]] && continue
    case "$f" in
      env.php|.env|*.secret|*secret*) echo; echo "### $f — IGNORÉ (secret)"; continue ;;
    esac
    echo
    echo "### $f"
    if [[ -f "$ROOT/$f" ]]; then
      echo
      echo '```php'
      sed -n "1,${MAX_LINES}p" "$ROOT/$f"
      total=$(wc -l < "$ROOT/$f")
      if (( total > MAX_LINES )); then
        echo "... [tronqué : ${total} lignes au total]"
      fi
      echo '```'
    else
      echo "_Fichier introuvable._"
    fi
  done
fi

if [[ -n "$TABLES" ]]; then
  echo
  echo "## Schéma des tables"
  for t in $(echo "$TABLES" | tr ',' ' '); do
    echo
    echo "### $t"
    echo
    echo '```sql'
    if docker ps --format '{{.Names}}' 2>/dev/null | grep -qx "$DB_CONTAINER"; then
      docker exec "$DB_CONTAINER" mysql -h "$DB_HOST" -u"$DB_USER" -p"$DB_PASS" \
        -e "SHOW CREATE TABLE \`${DB_NAME}\`.\`${t}\`\G" 2>/dev/null | sed 's/^/  /'
    elif command -v mysql >/dev/null 2>&1; then
      mysql -h "$DB_HOST" -u"$DB_USER" -p"$DB_PASS" \
        -e "SHOW CREATE TABLE \`${DB_NAME}\`.\`${t}\`\G" 2>/dev/null | sed 's/^/  /'
    else
      echo "  (base indisponible : définir CONTEXT_DB_* ou démarrer le conteneur)"
    fi
    echo '```'
  done
fi

echo
echo "## Rappels"
echo
cat <<'EOF'
- PHP 8.1, pas de framework, pas d'autoload obligatoire.
- Tout nouveau SQL doit utiliser des requêtes préparées.
- Tout formulaire doit inclure un token CSRF.
- Ne pas modifier les fichiers hors périmètre.
- Ne jamais exposer de secrets ni d'erreurs SQL.
- Fournir la commande de vérification et un diff minimal.
EOF
