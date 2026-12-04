#!/usr/bin/env bash
set -e

cd /var/www/html

# Configure Apache to listen on Render's dynamic $PORT (default 80)
PORT="${PORT:-80}"
sed -i "s/Listen [0-9]\+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]\+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage and cache directories exist and are writable
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Support Render's native DATABASE_URL as DB_URL fallback and auto-detect pgsql/mysql driver
if [ -z "${DB_URL}" ] && [ -n "${DATABASE_URL}" ]; then
    export DB_URL="${DATABASE_URL}"
fi
if [ -n "${DB_URL}" ] && [ -z "${DB_CONNECTION}" ]; then
    case "${DB_URL}" in
        postgres://*|postgresql://*) export DB_CONNECTION=pgsql ;;
        mysql://*) export DB_CONNECTION=mysql ;;
    esac
fi

# If running with SQLite fallback locally, ensure database file exists
if [ "${DB_CONNECTION}" = "sqlite" ] && [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
    chown www-data:www-data database/database.sqlite
fi

# Create public storage symlink (idempotent)
php artisan storage:link --force || php artisan storage:link || true

# Run database migrations
php artisan migrate --force

# Optionally seed demo products/users on first deploy if AUTO_SEED=true and categories table is empty
if [ "${AUTO_SEED}" = "true" ]; then
    CATEGORY_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo \App\Models\Category::count();" 2>/dev/null || echo "0")
    if [ "${CATEGORY_COUNT}" = "0" ]; then
        php artisan db:seed --force
    fi
fi

# Clear stale caches then cache config, routes, and views for production
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start Apache web server in foreground
exec apache2-foreground

