#!/usr/bin/env bash
# Keluar jika ada perintah yang gagal
set -e

# 1. Install dependensi PHP tanpa dev-packages (tema Filament dikompilasi dari folder vendor)
composer install --no-dev --optimize-autoloader

# 2. Install dependensi Node & compile Tailwind CSS assets
npm ci
npm run build

# 3. Cache konfigurasi Laravel untuk mempercepat performa
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 4. Storage Link & Jalankan Migrasi Database
php artisan storage:link || true
php artisan migrate --force

# 5. Pindahkan bukti transfer lama ke penyimpanan privat (aman dijalankan berulang)
php artisan payments:privatize-proofs
