@echo off
title Update Google Credentials in .env

echo ==========================================
echo Update Google Credentials in .env File
echo ==========================================

echo.
echo Please enter your Google credentials:
echo -----------------------------------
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
echo Update complete!
echo.

echo Next steps:
echo 1. Run clear-cache.bat
echo 2. Restart your server
echo 3. Test Google login again
echo.

pause