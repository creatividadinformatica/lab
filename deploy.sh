#!/bin/bash
# Publica el Lab: trae lo último de main. Lo corre el cron de Hestia cada minuto.
cd "$(dirname "$0")" || exit 1
git fetch -q origin main
if [ "$(git rev-parse HEAD)" != "$(git rev-parse origin/main)" ]; then
  git reset -q --hard origin/main
  echo "$(date '+%F %T') publicado $(git rev-parse --short HEAD)" >> deploy.log
fi
