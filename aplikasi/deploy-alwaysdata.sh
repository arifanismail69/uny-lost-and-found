#!/usr/bin/env bash
set -euo pipefail

# Jalankan script ini dari dalam folder aplikasi di SSH Alwaysdata:
#   bash deploy-alwaysdata.sh

if [ ! -f .env ]; then
    echo "File .env belum ada. Salin dulu dari .env.alwaysdata.example lalu isi kredensial DB:"
    echo "  cp .env.alwaysdata.example .env && nano .env"
    exit 1
fi

if ! grep -qE '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

# Free plan Alwaysdata memiliki RAM 256 MB, jadi matikan batas memori Composer
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

if [ ! -e public/storage ]; then
    php artisan storage:link || true
fi

php artisan migrate --force

# Isi data demo hanya jika tabel users masih kosong
if php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    exit(App\Models\User::count() === 0 ? 0 : 1);
'; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Deploy selesai."
