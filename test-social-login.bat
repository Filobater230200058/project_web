@echo off
echo ==========================================
echo Social Login Test Setup
echo ==========================================

echo.
echo 1. Installing Laravel Socialite (if not already installed)...
composer require laravel/socialite

echo.
echo 2. Running database migrations...
php artisan migrate

echo.
echo 3. Clearing all caches...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo.
echo 4. Starting the Laravel development server...
echo Please visit http://localhost:8000/login to test social login
echo Press Ctrl+C to stop the server
echo.
php artisan serve

pause