@echo off
echo Setting up Social Login...
echo 1. Installing Laravel Socialite package...
composer require laravel/socialite
echo.
echo 2. Running migration to add social login columns...
php artisan migrate
echo.
echo Setup complete! 
echo.
echo Next steps:
echo 1. Register your application with Google, LinkedIn, and Microsoft
echo 2. Fill in the credentials in your .env file
echo 3. Test the social login functionality
pause