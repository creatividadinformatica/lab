#!/bin/bash
# Publica el Lab. Lo corre el cron de Hestia cada minuto:
#   bash ~/apps/lab/deploy.sh ~/web/lab.creatividadinformatica.cl/public_html
# Trae lo último de main y, si hubo cambios, copia la carpeta public/ al sitio.
DEST="$1"
if [ -z "$DEST" ] || [ ! -d "$DEST" ]; then
  echo "Uso: deploy.sh /ruta/al/public_html" >&2
  exit 1
fi
cd "$(dirname "$0")" || exit 1
git fetch -q origin main || exit 1
if [ "$(git rev-parse HEAD)" != "$(git rev-parse origin/main)" ] || [ ! -f "$DEST/acuario/index.html" ]; then
  git reset -q --hard origin/main
  rsync -a --delete --exclude='.well-known' public/ "$DEST"/
  echo "$(date '+%F %T') publicado $(git rev-parse --short HEAD)" >> deploy.log
fi
