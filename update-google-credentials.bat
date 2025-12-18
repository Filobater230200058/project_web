@echo off
title Update Google Credentials

echo ==========================================
echo Update Google Social Login Credentials
echo ==========================================

echo.
echo To fix the "Missing required parameter: client_id" error:
echo.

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

echo Now, let's update your .env file:
echo ================================
echo.

set /p clientId="Enter your Google Client ID: "
set /p clientSecret="Enter your Google Client Secret: "

echo.
echo Updating .env file...
echo.

powershell -Command "(gc .env) -replace 'GOOGLE_CLIENT_ID=', 'GOOGLE_CLIENT_ID=%clientId%' | Out-File -encoding ASCII .env"
powershell -Command "(gc .env) -replace 'GOOGLE_CLIENT_SECRET=', 'GOOGLE_CLIENT_SECRET=%clientSecret%' | Out-File -encoding ASCII .env"

echo.
echo Google credentials updated successfully!
echo.

echo Next steps:
echo 1. Run clear-cache.bat
echo 2. Restart your server
echo 3. Test Google login again
echo.

pause