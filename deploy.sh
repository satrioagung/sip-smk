#!/bin/bash
# ===================================================================
# deploy.sh — Script Deploy Production
# Sistem SPP Multi-Lembaga
#
# Penggunaan: bash deploy.sh [--fresh]
# --fresh : migrate:fresh (HAPUS SEMUA DATA) — hati-hati!
#
# Jalankan setelah git pull pada server production.
# ===================================================================

set -e  # Hentikan jika ada error

APP_DIR="/var/www/html/lembaga-app"
PHP="php8.2"

echo "🚀 Memulai deploy Sistem SPP..."
echo "   Direktori: $APP_DIR"
echo "   Waktu: $(date '+%d/%m/%Y %H:%M:%S')"
echo ""

cd "$APP_DIR"

# ─────────────────────────────────────────────────────────────────
# 1. MAINTENANCE MODE
# ─────────────────────────────────────────────────────────────────
echo "⏳ Mengaktifkan maintenance mode..."
$PHP artisan down --render="errors.maintenance" --retry=60 || true

# ─────────────────────────────────────────────────────────────────
# 2. INSTALL DEPENDENCIES
# ─────────────────────────────────────────────────────────────────
echo "📦 Install Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction --quiet

# ─────────────────────────────────────────────────────────────────
# 3. DATABASE MIGRATION
# ─────────────────────────────────────────────────────────────────
if [ "$1" == "--fresh" ]; then
    echo "⚠️  Menjalankan migrate:fresh (SEMUA DATA DIHAPUS)..."
    $PHP artisan migrate:fresh --seed --force
else
    echo "🗃️  Menjalankan migration..."
    $PHP artisan migrate --force
fi

# ─────────────────────────────────────────────────────────────────
# 4. STORAGE LINK
# ─────────────────────────────────────────────────────────────────
echo "🔗 Membuat storage symlink..."
$PHP artisan storage:link --force 2>/dev/null || true

# ─────────────────────────────────────────────────────────────────
# 5. CLEAR SEMUA CACHE LAMA
# ─────────────────────────────────────────────────────────────────
echo "🧹 Membersihkan cache lama..."
$PHP artisan cache:clear
$PHP artisan config:clear
$PHP artisan route:clear
$PHP artisan view:clear
$PHP artisan event:clear

# ─────────────────────────────────────────────────────────────────
# 6. BUILD CACHE PRODUCTION
# ─────────────────────────────────────────────────────────────────
echo "⚡ Membangun cache production..."
$PHP artisan config:cache
$PHP artisan route:cache
$PHP artisan view:cache
$PHP artisan event:cache
$PHP artisan optimize

# ─────────────────────────────────────────────────────────────────
# 7. RESTART QUEUE WORKERS
# ─────────────────────────────────────────────────────────────────
echo "🔄 Merestart queue workers..."
$PHP artisan queue:restart
supervisorctl restart spp-worker:* 2>/dev/null || true

# ─────────────────────────────────────────────────────────────────
# 8. PERMISSIONS
# ─────────────────────────────────────────────────────────────────
echo "🔒 Mengatur permissions..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# ─────────────────────────────────────────────────────────────────
# 9. NONAKTIFKAN MAINTENANCE MODE
# ─────────────────────────────────────────────────────────────────
echo "✅ Menonaktifkan maintenance mode..."
$PHP artisan up

echo ""
echo "🎉 Deploy berhasil! Sistem SPP siap melayani."
echo "   Waktu selesai: $(date '+%d/%m/%Y %H:%M:%S')"
