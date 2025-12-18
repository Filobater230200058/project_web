@echo off
title Test Google Fix

echo ==========================================
echo Test Google Login Fix
echo ==========================================

php test-google-fix.php

echo.
echo Next steps:
echo 1. Get your Google credentials from https://console.developers.google.com/
echo 2. Update your .env file with the credentials
echo 3. Run clear-cache.bat
echo 4. Restart your server
echo.

pause