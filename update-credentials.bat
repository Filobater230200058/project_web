@echo off
title Update Social Login Credentials

echo ==========================================
echo Update Social Login Credentials
echo ==========================================

echo.
echo This script will help you update your social login credentials.
echo.

echo 1. Open your .env file in a text editor
echo 2. Find the "SOCIAL LOGIN CREDENTIALS" section
echo 3. Replace the placeholder values with your actual credentials
echo.

echo Instructions for each provider:
echo ================================
echo.

echo GOOGLE:
echo 1. Go to https://console.developers.google.com/
echo 2. Create OAuth 2.0 credentials
echo 3. Set redirect URI to: http://localhost/auth/google/callback
echo 4. Copy Client ID and Client Secret
echo.

echo LINKEDIN:
echo 1. Go to https://www.linkedin.com/developers/
echo 2. Create a new app
echo 3. Add redirect URL: http://localhost/auth/linkedin/callback
echo 4. Copy Client ID and Client Secret
echo.

echo MICROSOFT:
echo 1. Go to https://portal.azure.com/
echo 2. Register a new application
echo 3. Add redirect URI: http://localhost/auth/microsoft/callback
echo 4. Copy Application ID and create a client secret
echo.

echo.
echo After updating your credentials:
echo 1. Save the .env file
echo 2. Run clear-cache.bat
echo 3. Restart your server
echo 4. Test the social login buttons
echo.

pause