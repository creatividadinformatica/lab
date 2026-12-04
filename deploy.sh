#!/bin/bash
# Publica el sitio: trae lo último de main y, si hubo cambios, copia public/ al destino.
# Uso: deploy.sh DESTINO
DEST="$1"
if [ -z "$DEST" ] || [ ! -d "$DEST" ]; then
  echo "Uso: deploy.sh DESTINO" >&2
  exit 1
fi
cd "$(dirname "$0")" || exit 1
git fetch -q origin main || exit 1
if [ "$(git rev-parse HEAD)" != "$(git rev-parse origin/main)" ] || [ ! -f "$DEST/acuario/index.html" ]; then
  git reset -q --hard origin/main
  rsync -a --delete --exclude='.well-known' public/ "$DEST"/
  echo "$(date '+%F %T') publicado $(git rev-parse --short HEAD)" >> deploy.log
fi
