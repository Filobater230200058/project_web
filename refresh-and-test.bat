@echo off
echo ==========================================
echo Refreshing Configuration and Testing Social Login
echo ==========================================

echo.
echo 1. Clearing all caches...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo.
echo 2. Running database migrations...
php artisan migrate

echo.
echo 3. Starting the Laravel development server...
echo Please visit http://localhost:8000/login to test social login
echo Press Ctrl+C to stop the server
echo.
php artisan serve

pause