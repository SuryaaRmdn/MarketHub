#!/usr/bin/env bash
set -e

SOURCE_DIR="$(cd "$(dirname "$0")" && pwd)"
APP="$HOME/markethub-app"

DB_NAME="${DB_NAME:-markethub}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-}"

echo "=== Instalasi MarketHub ==="

if [ ! -f "$APP/artisan" ]; then
    if [ -d "$APP" ]; then
        echo "Folder $APP sudah ada tetapi belum berisi Laravel."
        echo "Periksa folder tersebut terlebih dahulu."
        exit 1
    fi

    composer create-project laravel/laravel "$APP" "^12.0"
fi

echo "Menyalin file MarketHub..."
cp -r "$SOURCE_DIR/overlay/." "$APP"/

cd "$APP"

echo "Menyiapkan database..."
MYSQL_ARGS=(-u"$DB_USER")

if [ -n "$DB_PASS" ]; then
    MYSQL_ARGS+=("-p$DB_PASS")
fi

mariadb "${MYSQL_ARGS[@]}" -e \
"CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4;"

sed -i '/^DB_/d' .env

cat >> .env <<ENV
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=$DB_NAME
DB_USERNAME=$DB_USER
DB_PASSWORD=$DB_PASS
ENV

echo "Menjalankan migrasi dan seeder..."
php artisan migrate:fresh --seed --force

php artisan storage:link || true

echo "MarketHub selesai dipasang."
echo "Alamat: http://127.0.0.1:8000"

php artisan serve
