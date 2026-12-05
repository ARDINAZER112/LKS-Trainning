#!/usr/bin/env bash
# Menyiapkan backend Laravel lengkap dari file kustom di folder ini.
# Syarat: PHP 8.2+, Composer, MySQL/MariaDB berjalan.
# Pakai:  cd backend && bash setup.sh
set -e

DB_NAME="${DB_DATABASE:-fwc_ticketing_system}"
DB_USER="${DB_USERNAME:-root}"
DB_PASS="${DB_PASSWORD:-}"

if [ ! -f artisan ]; then
  echo ">> Membuat skeleton Laravel 11 ..."
  composer create-project laravel/laravel _skeleton "^11.0" --no-interaction
  # salin file skeleton yang belum ada (file kustom kita TIDAK ditimpa)
  cp -rn _skeleton/. .
  rm -rf _skeleton
fi

echo ">> Install Sanctum ..."
composer require laravel/sanctum --no-interaction

# File kustom wajib menang atas skeleton (cp -n tidak menimpa, tapi bootstrap sudah ada di sini)
[ -f .env ] || cp .env.example .env
php artisan key:generate --force

echo ">> Import database ..."
MYSQL="mysql -u$DB_USER"
[ -n "$DB_PASS" ] && MYSQL="$MYSQL -p$DB_PASS"
$MYSQL -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
$MYSQL "$DB_NAME" < ../database/db-dump.sql

php artisan config:clear
echo
echo "Selesai. Jalankan:  php artisan serve --port=9000"
echo "Admin : http://localhost:9000/login   (admin@webtech.id)"
echo "API   : http://localhost:9000/api/fixtures"
