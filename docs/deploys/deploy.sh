#!/bin/bash
# Script de despliegue en producción para Skeleton Laravel Project
# Uso: bash docs/deploys/deploy.sh
# Requiere: git, composer, pnpm, php 8.5

set -euo pipefail

cleanup() {
    php artisan up || true
}
trap cleanup EXIT

echo "=== Iniciando despliegue ==="

# 1. Activar modo mantenimiento
php artisan down --retry=60

# 2. Actualizar código fuente
git pull origin main

# 3. Instalar dependencias PHP (sin dev)
composer install --no-dev --optimize-autoloader --no-interaction

# 4. Instalar dependencias JS y compilar assets con pnpm
pnpm install --frozen-lockfile
pnpm run build

# 5. Asegurar enlace simbólico de storage
if [ ! -L public/storage ]; then
    php artisan storage:link
fi

# 6. Ejecutar migraciones pendientes
php artisan migrate --force

# 7. Regenerar cachés de Laravel y Filament
php artisan optimize
php artisan filament:optimize

# 8. Regenerar sitemap y llms.txt
# Nota de seguridad: scribe:generate NO se ejecuta en producción para evitar
# exposición accidental de datos reales; la documentación API se genera en local
# con ejemplos sintéticos y se despliega ya versionada.
php artisan sitemap:generate
php artisan llms:generate

# 9. Reiniciar workers de colas
php artisan queue:restart

echo "=== Despliegue completado ==="
