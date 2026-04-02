#!/bin/sh
set -e

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
touch storage/logs/.gitkeep 2>/dev/null || true

if [ -n "$(id -u www-data 2>/dev/null)" ]; then
    chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
fi

if [ ! -f vendor/autoload.php ] && [ -f composer.json ]; then
    echo "[docker-entrypoint] Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
    if [ -n "$(id -u www-data 2>/dev/null)" ]; then
        chown -R www-data:www-data vendor 2>/dev/null || true
    fi
fi

exec "$@"
