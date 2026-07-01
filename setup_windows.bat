@echo off
cls
echo ========================================
echo SETUP PROJECT UAS REKAYASA WEB
echo CRUD DATA CAMPAIGN IKLAN - VERSI MENARIK
echo ========================================
echo.
echo Pastikan Laragon sudah Start All.
echo Database yang digunakan: db_uas_241011750094
echo.
pause

echo Membuat database jika belum ada...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_uas_241011750094;"

echo Membersihkan cache konfigurasi...
php artisan config:clear
php artisan cache:clear

echo Install dependency jika diperlukan...
composer install

echo Generate app key jika diperlukan...
php artisan key:generate

echo Membuat tabel dan data awal...
php artisan migrate:fresh --seed

echo Membuat storage link untuk gambar...
php artisan storage:link

echo Menjalankan server Laravel...
php artisan serve

pause
