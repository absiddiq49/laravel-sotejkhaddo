@echo off
title SotejKhaddo Cloudflare Tunnel (Public HTTPS Link)
cd /d "%~dp0"
echo Starting free Cloudflare Tunnel to http://127.0.0.1:8000 ...
echo Make sure start-server.bat is running first!
echo Copy the https://....trycloudflare.com link shown below to share with anyone.
echo.
"%~dp0cloudflared.exe" tunnel --url http://127.0.0.1:8000
pause
