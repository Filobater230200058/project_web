@echo off
title Setup Google Login for Any Account

echo ==========================================
echo Setup Google Login for Any Account
echo ==========================================

echo.
echo This script will help you set up Google login for ANY Google account.
echo.

echo Step 1: Get Your Google Credentials
echo -------------------------------
echo 1. Go to https://console.developers.google.com/
echo 2. Sign in with any Google account
echo 3. Follow the instructions in GOOGLE_SETUP_INSTRUCTIONS.md
echo 4. Create OAuth 2.0 credentials with:
echo    - Application type: Web application
echo    - Redirect URI: http://localhost/auth/google/callback
echo 5. Copy your Client ID and Client Secret
echo.

pause

echo.
echo Step 2: Enter Your Google Credentials
echo ---------------------------------
echo.

set /p clientId="Enter your Google Client ID: "
set /p clientSecret="Enter your Google Client Secret: "

echo.
echo Updating .env file...
echo.

if NOT "%clientId%"=="" (
    powershell -Command "(gc .env) -replace 'GOOGLE_CLIENT_ID=', 'GOOGLE_CLIENT_ID=%clientId%' | Out-File -encoding ASCII .env"
    echo ✓ Google Client ID updated
) else (
    echo ⚠ Google Client ID not provided
)

if NOT "%clientSecret%"=="" (
    powershell -Command "(gc .env) -replace 'GOOGLE_CLIENT_SECRET=', 'GOOGLE_CLIENT_SECRET=%clientSecret%' | Out-File -encoding ASCII .env"
    echo ✓ Google Client Secret updated
) else (
    echo ⚠ Google Client Secret not provided
)

echo.
echo Step 3: Clear Cache
echo ----------------
php artisan config:clear
php artisan cache:clear

echo.
echo Setup Complete!
echo ===============
echo.
echo Next steps:
echo 1. Make sure your Google app is published (see GOOGLE_SETUP_INSTRUCTIONS.md)
echo 2. Restart your server
echo 3. Test Google login with any Google account
echo.

echo Your Google login should now work with ANY Google account!
echo The "Missing required parameter: client_id" error should be gone.
echo.

pause