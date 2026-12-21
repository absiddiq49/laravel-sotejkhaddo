@echo off
title SotejKhaddo Laravel Server (Local + Wi-Fi)
cd /d "%~dp0"
echo =========================================================
echo   Sotej Khaddo Laravel Server Running!
echo =========================================================
echo   This PC:       http://127.0.0.1:8000
echo   Admin Panel:   http://127.0.0.1:8000/admin/login
echo   Same Wi-Fi:    Open http://YOUR-PC-IP:8000 on phone
echo                  (Run 'ipconfig' to check IPv4 Address)
echo ---------------------------------------------------------
echo   Admin Login:   admin@sotejkhaddo.com / password
echo   Press Ctrl+C to stop.
echo =========================================================
"C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe" -d extension=pdo_sqlite -d extension=sqlite3 -S 0.0.0.0:8000 -t public server.php
pause
