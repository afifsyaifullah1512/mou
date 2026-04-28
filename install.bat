@echo off
chcp 65001 >nul 2>&1
title MOU Dashboard - Installer

echo.
echo  =========================================
echo   MOU Dashboard v1.0
echo   by Afif Syaifullah
echo  =========================================
echo.

:: ── Cek PHP ──────────────────────────────────────────
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP tidak ditemukan. Pastikan PHP ada di PATH.
    pause
    exit /b 1
)
echo [OK] PHP ditemukan.

:: ── Cek Composer ─────────────────────────────────────
where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Composer tidak ditemukan. Install di https://getcomposer.org
    pause
    exit /b 1
)
echo [OK] Composer ditemukan.

echo.
echo --- Konfigurasi Database ---

set /p DB_HOST="  Host         (default: localhost) : "
if "%DB_HOST%"=="" set DB_HOST=localhost

set /p DB_PORT="  Port         (default: 3306)      : "
if "%DB_PORT%"=="" set DB_PORT=3306

set /p DB_USER="  Username     (default: root)      : "
if "%DB_USER%"=="" set DB_USER=root

set /p DB_PASS="  Password     (kosong jika blank)  : "

set /p DB_NAME="  Nama Database (default: mou_db)  : "
if "%DB_NAME%"=="" set DB_NAME=mou_db

echo.
echo [..] Membuat database %DB_NAME%...

if "%DB_PASS%"=="" (
    mysql -h%DB_HOST% -P%DB_PORT% -u%DB_USER% --execute="CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
) else (
    mysql -h%DB_HOST% -P%DB_PORT% -u%DB_USER% -p%DB_PASS% --execute="CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
)

if %errorlevel% neq 0 (
    echo [ERROR] Gagal konek ke MySQL. Pastikan MySQL berjalan dan kredensial benar.
    pause
    exit /b 1
)
echo [OK] Database %DB_NAME% siap.

echo.
echo [..] Menyiapkan file .env...

if not exist ".env" (
    if not exist ".env.example" (
        echo [ERROR] File .env.example tidak ditemukan.
        pause
        exit /b 1
    )
    copy /Y ".env.example" ".env" >nul
    echo [OK] .env dibuat dari .env.example
) else (
    echo [OK] .env sudah ada, memperbarui konfigurasi DB...
)

:: Update .env pakai PowerShell
powershell -NoProfile -ExecutionPolicy Bypass -Command "$f='.env'; $c=Get-Content $f -Raw; $c=$c -replace '(?m)^DB_CONNECTION=.*','DB_CONNECTION=mysql'; $c=$c -replace '(?m)^DB_HOST=.*','DB_HOST=%DB_HOST%'; $c=$c -replace '(?m)^DB_PORT=.*','DB_PORT=%DB_PORT%'; $c=$c -replace '(?m)^DB_DATABASE=.*','DB_DATABASE=%DB_NAME%'; $c=$c -replace '(?m)^DB_USERNAME=.*','DB_USERNAME=%DB_USER%'; $c=$c -replace '(?m)^DB_PASSWORD=.*','DB_PASSWORD=%DB_PASS%'; Set-Content $f $c -NoNewline"

echo [OK] Konfigurasi DB berhasil ditulis ke .env

echo.
echo [..] Menginstall dependencies Composer...
composer install --no-interaction --prefer-dist
if %errorlevel% neq 0 (
    echo [ERROR] composer install gagal.
    pause
    exit /b 1
)
echo [OK] Dependencies terinstall.

echo.
echo [..] Membuat application key...
php artisan key:generate --force
echo [OK] Key dibuat.

echo.
echo [..] Menjalankan migrasi dan seeder...
php artisan migrate --seed --force
if %errorlevel% neq 0 (
    echo [ERROR] Migrasi gagal. Cek koneksi database.
    pause
    exit /b 1
)
echo [OK] Database siap.

echo.
echo [..] Membuat storage symlink...
php artisan storage:link --force
echo [OK] Storage link selesai.

echo.
echo  =========================================
echo   Instalasi Selesai!
echo  =========================================
echo.
echo  Jalankan server:
echo    php artisan serve
echo.
echo  Akun default:
echo    admin   / admin123   (Administrator)
echo    afif    / 12345      (User)
echo.
echo  Akses: http://localhost:8000
echo.
pause
