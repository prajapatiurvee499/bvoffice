@echo off
REM OfficeManager installer for Windows. Usage: install.bat my-app
set APP=%1
if "%APP%"=="" set APP=bvinfy-app
call composer create-project laravel/laravel %APP% || exit /b 1
for %%d in (app config database public resources routes) do xcopy /E /I /Y "%~dp0%%d" "%APP%\%%d" >nul
cd %APP%
php artisan migrate --seed --force
echo.
echo Done. Start the server:  cd %APP% ^&^& php artisan serve
echo Open http://127.0.0.1:8000   Login: admin@bvinfy.com / Admin@12345
