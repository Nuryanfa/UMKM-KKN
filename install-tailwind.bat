@echo off
echo =============================================================
echo   INSTALL TAILWIND CSS - UMKM KKN
echo =============================================================
echo.
cd /d C:\laragon\www\UMKM-KKN

echo [1/2] Menjalankan npm install...
npm install

echo.
echo [2/2] Menambahkan Tailwind, PostCSS, dan Autoprefixer...
npm install -D tailwindcss postcss autoprefixer

echo.
echo =============================================================
echo   SELESAI! Silakan jalankan 'npm run dev' di terminal terpisah
echo   untuk mulai meng-compile CSS dan Vite.
echo =============================================================
pause
