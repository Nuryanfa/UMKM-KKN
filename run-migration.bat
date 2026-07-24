@echo off
echo =============================================================
echo   MIGRASI & SEEDING DATABASE UMKM-KKN
echo =============================================================
echo.
cd /d C:\laragon\www\UMKM-KKN

echo [1/3] Menjalankan composer dump-autoload (update helper)...
composer dump-autoload

echo.
echo [2/3] Menjalankan Migrasi Database (Menghapus data lama jika ada)...
php artisan migrate:fresh

echo.
echo [3/3] Menjalankan Seeder (Data Master & Demo)...
php artisan db:seed

echo.
echo =============================================================
echo   SELESAI! Database telah berhasil disiapkan.
echo   Silahkan push ke github dengan:
echo   git add .
echo   git commit -m "feat: setup database, models, seeders"
echo   git push
echo =============================================================
pause
