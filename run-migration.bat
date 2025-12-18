@echo off
echo Running migration to add social login columns...
php artisan migrate
echo Migration complete. Please run this script by double-clicking it.
pause