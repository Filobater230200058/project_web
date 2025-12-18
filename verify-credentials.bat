@echo off
title Verify Social Login Credentials

echo ==========================================
echo Verify Social Login Credentials
echo ==========================================

php verify-credentials.php

echo.
echo If any credentials show as not set, please update them in your .env file.
echo Run update-credentials.bat for instructions on how to get credentials.
echo.
pause