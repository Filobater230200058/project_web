@echo off
title Test Socialite Installation

echo ==========================================
echo Testing Socialite Installation
echo ==========================================

php test-socialite.php

echo.
echo If both classes were found, Socialite is properly installed.
echo If not, try running install-socialite-fix.bat again.
echo.
pause