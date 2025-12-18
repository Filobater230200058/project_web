@echo off
title Social Login Setup and Test

echo ==========================================
echo Complete Social Login Setup and Test
echo ==========================================

echo.
echo Step 1: Diagnosing Socialite installation...
echo ------------------------------------------
php diagnose-socialite.php

echo.
echo Step 2: Installing/Updating dependencies...
echo ------------------------------------------
composer install

echo.
echo Step 3: Clearing all caches...
echo ------------------------------------------
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo.
echo Step 4: Running database migrations...
echo ------------------------------------------
php artisan migrate

echo.
echo Step 5: Starting the Laravel development server...
echo --------------------------------------------------
echo.
echo To test social login:
echo 1. Open your browser and go to http://localhost:8000/login
echo 2. Click on Google, LinkedIn, or Microsoft buttons
echo 3. If you get errors, check the troubleshooting guide
echo.
echo Press Ctrl+C to stop the server
echo.
php artisan serve

pause