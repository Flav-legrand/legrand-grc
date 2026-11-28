#!/bin/sh
# Démarrage de la démonstration publique (Kubernetes) : base SQLite dans /data.
# Au premier démarrage du pod, installe le schéma, les 93 mesures et les données fictives.
# Les mots de passe admin / RSSI / auditeur sont générés et visibles UNE fois dans les journaux du pod :
#   kubectl -n legrand-grc logs deployment/grc | head -20
set -e
DB_FILE="${DB_DSN#sqlite:}"
if [ ! -s "$DB_FILE" ]; then
  php /var/www/app/database/install.php
  chown -R www-data:www-data "$(dirname "$DB_FILE")"
fi
exec apache2-foreground
