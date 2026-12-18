#!/usr/bin/env bash
# Copia de seguridad en GitHub de todo lo que hay en el árbol de trabajo, también lo que aún no tiene commit.
#
# Sube una foto del árbol a la rama origin/respaldo/<rama actual>, sin tocar la rama, el índice ni los ficheros.
# Cada foto es un commit cuyos padres son el HEAD de ese momento y la foto anterior: la rama de respaldo guarda
# el historial de fotos. Si nada ha cambiado desde la última, no sube nada.
#
# No sube lo que ignora .gitignore (.env, vendor…) ni storage/app/documental/ (documentos de clientes).
# Lo lanza cron cada 30 minutos (crontab -l); a mano: tools/respaldo.sh
set -euo pipefail

cd "$(dirname "$0")/.."
rama=$(git symbolic-ref --short -q HEAD || echo sin-rama)
destino="respaldo/${rama//\//-}"
ultima_ref="refs/respaldo/${rama//\//-}"

indice=$(mktemp)
trap 'rm -f "$indice"' EXIT
cp "$(git rev-parse --git-path index)" "$indice"
export GIT_INDEX_FILE="$indice"
git add -A -- . ':(exclude)storage/app/documental'
arbol=$(git write-tree)
unset GIT_INDEX_FILE

ultima=$(git rev-parse -q --verify "$ultima_ref" || true)
if [ -n "$ultima" ] && [ "$(git rev-parse "$ultima^{tree}")" = "$arbol" ]; then
    exit 0 # sin cambios desde la última foto
fi

padres=(-p HEAD)
[ -n "$ultima" ] && padres+=(-p "$ultima")
foto=$(git commit-tree "$arbol" "${padres[@]}" -m "Respaldo automático de $rama ($(date '+%Y-%m-%d %H:%M'))")

git push -q origin "$foto:refs/heads/$destino"
git update-ref "$ultima_ref" "$foto"
echo "$(date '+%Y-%m-%d %H:%M') respaldo $destino → ${foto:0:7}"
# prueba
