@echo off
title SotejKhaddo Laravel Server
cd /d "%~dp0"
echo Starting SotejKhaddo at http://127.0.0.1:8000 ...
echo Admin Login: http://127.0.0.1:8000/admin/login (admin@sotejkhaddo.com / password)
echo Press Ctrl+C to stop.
"C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe" -d extension=pdo_sqlite -d extension=sqlite3 -S 127.0.0.1:8000 -t public server.php
pause
