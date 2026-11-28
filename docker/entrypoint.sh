#!/bin/sh
set -e

cd /var/www/html

if [ ! -d vendor ]; then
    echo "[entrypoint] Menginstal dependensi Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ -f .env ]; then
    if ! grep -qE '^APP_KEY=base64:.+' .env; then
        echo "[entrypoint] Menghasilkan APP_KEY..."
        php artisan key:generate --force --no-interaction
    fi
elif [ ! -f .env ] && [ -f .env.docker.example ]; then
    echo "[entrypoint] Menyalin .env.docker.example ke .env..."
    cp .env.docker.example .env
    php artisan key:generate --force --no-interaction
fi

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "[entrypoint] Menunggu koneksi database..."
    until php -r "
        \$h = getenv('DB_HOST') ?: 'mysql';
        \$p = getenv('DB_PORT') ?: '3306';
        \$u = getenv('DB_USERNAME') ?: 'laravel';
        \$pw = getenv('DB_PASSWORD') ?: 'secret';
        new PDO(\"mysql:host=\$h;port=\$p\", \$u, \$pw);
    " 2>/dev/null; do
        sleep 2
    done
    echo "[entrypoint] Menjalankan migrasi..."
    php artisan migrate --force --no-interaction
fi

exec "$@"