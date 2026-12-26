@echo off
title VCM AI QR - Local PHP Server
echo Starting VCM AI QR at http://localhost:8000 ...
echo Press Ctrl+C to stop.
echo.
start "" "http://localhost:8000/panel"
php -S localhost:8000 -t public public/router.php
pause
