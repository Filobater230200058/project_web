@echo off
title Fix Google Login Error

echo ==========================================
echo Fix Google Login Error
echo ==========================================

echo.
echo This script will help you fix the "Missing required parameter: client_id" error.
echo.

echo Step 1: Clearing all caches...
echo ----------------------------
php artisan config:clear
php artisan cache:clear

echo.
echo Step 2: Let's update your Google credentials
echo ----------------------------------------
echo.

echo Please enter your Google credentials:
echo (If you don't have them yet, follow the instructions below)
echo.

set /p clientId="Google Client ID (or press Enter to skip): "
set /p clientSecret="Google Client Secret (or press Enter to skip): "

if NOT "%clientId%"=="" (
    echo.
    echo Updating Google Client ID...
    powershell -Command "(gc .env) -replace 'GOOGLE_CLIENT_ID=', 'GOOGLE_CLIENT_ID=%clientId%' | Out-File -encoding ASCII .env"
)

if NOT "%clientSecret%"=="" (
    echo.
    echo Updating Google Client Secret...
    powershell -Command "(gc .env) -replace 'GOOGLE_CLIENT_SECRET=', 'GOOGLE_CLIENT_SECRET=%clientSecret%' | Out-File -encoding ASCII .env"
)

echo.
echo Step 3: Clearing cache again...
echo -----------------------------
php artisan config:clear
php artisan cache:clear

echo.
echo Step 4: How to get Google credentials (if you don't have them):
echo ------------------------------------------------------------
echo 1. Go to https://console.developers.google.com/
echo 2. Create a new project or select an existing one
echo 3. Enable the Google+ API
echo 4. Go to "Credentials" in the left sidebar
echo 5. Click "Create Credentials" and select "OAuth client ID"
echo 6. Choose "Web application" as the application type
echo 7. Set the authorized redirect URI to: http://localhost/auth/google/callback
echo 8. Click "Create"
echo 9. Copy the Client ID and Client Secret
echo.

echo Step 5: After getting credentials:
echo ---------------------------------
echo 1. Run this script again and enter your credentials
echo 2. Run clear-cache.bat
echo 3. Restart your server
echo 4. Test Google login again
echo.

echo Done! If you entered credentials, they've been updated.
echo If you didn't enter credentials, follow the instructions above to get them.
echo.

pause