@echo off
chcp 65001 >nul
title MOU Dashboard — Installer

echo.
echo  ╔══════════════════════════════════════╗
echo  ║        MOU Dashboard  v1.0           ║
echo  ║        by Afif Syaifullah            ║
echo  ╚══════════════════════════════════════╝
echo.

:: ── Cek PHP ──────────────────────────────────────────
php -v >nul 2>&1
if errorlevel 1 (
    echo  [ERROR] PHP tidak ditemukan. Pastikan PHP ada di PATH.
    pause & exit /b 1
)
echo  [OK] PHP ditemukan.

:: ── Cek Composer ─────────────────────────────────────
composer -V >nul 2>&1
if errorlevel 1 (
    echo  [ERROR] Composer tidak ditemukan. Install di https://getcomposer.org
    pause & exit /b 1
)
echo  [OK] Composer ditemukan.
echo.

:: ── Input Konfigurasi Database ────────────────────────
echo  ═══ Konfigurasi Database ═══
set /p DB_HOST="  Host         [localhost] : "
if "%DB_HOST%"=="" set DB_HOST=localhost

set /p DB_PORT="  Port         [3306]      : "
if "%DB_PORT%"=="" set DB_PORT=3306

set /p DB_USER="  Username     [root]      : "
if "%DB_USER%"=="" set DB_USER=root

set /p DB_PASS="  Password     (kosong OK) : "

set /p DB_NAME="  Nama Database [mou_db]   : "
if "%DB_NAME%"=="" set DB_NAME=mou_db

echo.

:: ── Buat Database ─────────────────────────────────────
echo  [..] Membuat database "%DB_NAME%"...
if "%DB_PASS%"=="" (
    mysql -h%DB_HOST% -P%DB_PORT% -u%DB_USER% -e "CREATE DATABASE IF NOT EXISTS \`%DB_NAME%\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
) else (
    mysql -h%DB_HOST% -P%DB_PORT% -u%DB_USER% -p%DB_PASS% -e "CREATE DATABASE IF NOT EXISTS \`%DB_NAME%\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
)
if errorlevel 1 (
    echo  [ERROR] Gagal konek ke MySQL. Pastikan MySQL berjalan dan kredensial benar.
    pause & exit /b 1
)
echo  [OK] Database "%DB_NAME%" siap.

:: ── Setup .env ────────────────────────────────────────
echo  [..] Menyiapkan file .env...
if not exist ".env" (
    if not exist ".env.example" (
        echo  [ERROR] File .env.example tidak ditemukan.
        pause & exit /b 1
    )
    copy /Y ".env.example" ".env" >nul
    echo  [OK] .env dibuat dari .env.example
) else (
    echo  [OK] .env sudah ada, memperbarui konfigurasi DB...
)

:: Tulis konfigurasi DB ke .env pakai PowerShell
powershell -NoProfile -Command ^
  "$env = Get-Content '.env' -Raw;" ^
  "$env = $env -replace '(?m)^DB_CONNECTION=.*', 'DB_CONNECTION=mysql';" ^
  "$env = $env -replace '(?m)^DB_HOST=.*',       'DB_HOST=%DB_HOST%';" ^
  "$env = $env -replace '(?m)^DB_PORT=.*',       'DB_PORT=%DB_PORT%';" ^
  "$env = $env -replace '(?m)^DB_DATABASE=.*',   'DB_DATABASE=%DB_NAME%';" ^
  "$env = $env -replace '(?m)^DB_USERNAME=.*',   'DB_USERNAME=%DB_USER%';" ^
  "$env = $env -replace '(?m)^DB_PASSWORD=.*',   'DB_PASSWORD=%DB_PASS%';" ^
  "Set-Content '.env' $env -NoNewline"

echo  [OK] Konfigurasi DB berhasil ditulis.

:: ── Composer Install ──────────────────────────────────
echo.
echo  [..] Menginstall dependencies Composer...
composer install --no-interaction --prefer-dist
if errorlevel 1 (
    echo  [ERROR] composer install gagal.
    pause & exit /b 1
)
echo  [OK] Dependencies terinstall.

:: ── App Key ───────────────────────────────────────────
echo.
echo  [..] Membuat application key...
php artisan key:generate --force
echo  [OK] Key dibuat.

:: ── Migrate + Seed ───────────────────────────────────
echo.
echo  [..] Menjalankan migrasi dan seeder...
php artisan migrate --seed --force
if errorlevel 1 (
    echo  [ERROR] Migrasi gagal. Cek koneksi database.
    pause & exit /b 1
)
echo  [OK] Database siap.

:: ── Storage Link ─────────────────────────────────────
echo.
echo  [..] Membuat storage symlink...
php artisan storage:link --force
echo  [OK] Storage link selesai.

:: ── Selesai ───────────────────────────────────────────
echo.
echo  ╔══════════════════════════════════════╗
echo  ║       Instalasi Selesai!             ║
echo  ╚══════════════════════════════════════╝
echo.
echo  Jalankan server:
echo    php artisan serve
echo.
echo  Akun default:
echo    admin   / admin123   ^(Administrator^)
echo    afif    / 12345      ^(User^)
echo.
echo  Akses: http://localhost:8000
echo.
pause
