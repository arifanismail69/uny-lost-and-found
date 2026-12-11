@echo off
title UNY Lost and Found - Server (JANGAN DITUTUP selama aplikasi dipakai)
cd /d "%~dp0aplikasi"

echo.
echo  ==============================================
echo   UNY Lost and Found sedang dinyalakan...
echo   Browser akan terbuka otomatis.
echo.
echo   Untuk MEMATIKAN: tutup jendela hitam ini.
echo  ==============================================
echo.

rem Buka browser setelah 3 detik (memberi waktu server menyala)
start "" cmd /c "timeout /t 3 /nobreak >nul & start http://127.0.0.1:8000"

php artisan serve --port=8000

echo.
echo  Server berhenti. Jika muncul pesan "port sudah dipakai",
echo  berarti aplikasi sudah menyala di jendela lain: buka saja
echo  http://127.0.0.1:8000 di browser.
pause
