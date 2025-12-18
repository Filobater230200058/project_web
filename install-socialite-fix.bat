@echo off
title Installing Laravel Socialite

echo ==========================================
echo Installing Laravel Socialite Package
echo ==========================================

echo.
echo Step 1: Installing Socialite via Composer...
echo --------------------------------------------
composer require laravel/socialite

echo.
echo Step 2: Publishing Socialite configuration (if needed)...
echo --------------------------------------------------------
php artisan vendor:publish --provider="Laravel\Socialite\SocialiteServiceProvider" --tag=config

echo.
echo Step 3: Dumping autoload files...
echo ---------------------------------
composer dump-autoload

echo.
echo Step 4: Clearing caches...
echo --------------------------
php artisan config:clear
php artisan cache:clear

echo.
echo Installation complete!
echo ======================
echo.
echo Next steps:
echo 1. Run complete-social-login-setup.bat to test
echo 2. Add your provider credentials to .env file
echo.
pause