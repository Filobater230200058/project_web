@echo off
title Testing Social Login After Install

echo ==========================================
echo Testing Social Login After Socialite Install
echo ==========================================

echo.
echo Step 1: Clearing all caches...
echo -------------------------------
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo.
echo Step 2: Running database migrations...
echo ------------------------------------
php artisan migrate

echo.
echo Step 3: Dumping autoload files...
echo --------------------------------
composer dump-autoload

echo.
echo Step 4: Starting the Laravel development server...
echo ------------------------------------------------
echo.
echo To test social login:
echo 1. Open your browser and go to http://localhost:8000/login
echo 2. Click on Google, LinkedIn, or Microsoft buttons
echo 3. If you get errors, check that you've added credentials to .env
echo.
echo Press Ctrl+C to stop the server
echo.
php artisan serve

pause