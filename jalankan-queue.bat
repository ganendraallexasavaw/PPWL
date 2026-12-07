@echo off
title Laravel Queue Worker - Perpustakaan KMID
color 0b
echo ======================================================================
echo   LARAVEL QUEUE WORKER (MODUL PRAKTIKUM EMAIL & QUEUE)
echo ======================================================================
echo.
echo [STATUS] Worker Antrean Background Sedang Berjalan (Standby)...
echo [INFO]   Setiap kali ada pendaftaran / login di web, email akan
echo          langsung diproses dan dikirim otomatis ke Gmail!
echo.
echo * Catatan: Biarkan jendela ini tetap terbuka saat menguji web.
echo ======================================================================
echo.
C:\laragon\bin\php\php-8.5\php.exe artisan queue:work --tries=3
pause
