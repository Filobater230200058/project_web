@echo off
echo ==========================================
echo Socialite Diagnostic Tool
echo ==========================================

php diagnose-socialite.php

echo.
echo Next steps:
echo 1. If Socialite is not installed, run: composer require laravel/socialite
echo 2. If credentials are missing, register your app with the providers
echo 3. Add credentials to your .env file
echo 4. Run refresh-and-test.bat to test again

pause