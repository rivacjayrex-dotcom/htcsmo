@echo off
setlocal
cd /d "%~dp0"

set "PHP_EXE=%~dp0runtime\php\php.exe"
if not exist "%PHP_EXE%" (
    echo Portable PHP was not found. See PORTABLE-DEMO.md.
    pause
    exit /b 1
)

if exist ".env" (
    findstr /C:"PORTABLE_DEMO_CONFIG=1" .env >nul
    if errorlevel 1 (
        echo Existing .env is not marked as the portable demo configuration.
        echo For a clean USB package, remove .env from the package copy and run this script again.
        echo Do not remove or overwrite your development .env in the working project.
        pause
        exit /b 1
    )
) else (
    copy ".env.portable.example" ".env" >nul
    if errorlevel 1 (
        echo Could not create .env from .env.portable.example.
        pause
        exit /b 1
    )
)

if not exist "database\database.sqlite" type nul > "database\database.sqlite"

if not exist "storage\framework\cache" mkdir "storage\framework\cache"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\logs" mkdir "storage\logs"

findstr /C:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
    "%PHP_EXE%" artisan key:generate --force
    if errorlevel 1 goto failed
)

"%PHP_EXE%" artisan config:clear
if errorlevel 1 goto failed

echo Creating/updating the demo database tables...
"%PHP_EXE%" artisan migrate --force
if errorlevel 1 goto failed

echo.
echo Database initialized. Add your approved demo catalog and demo records before packaging.
echo To create the built-in workflow accounts, set SEED_ACCOUNT_PASSWORD in .env first,
echo then run: runtime\php\php.exe artisan db:seed --force
echo Do not include real user data, live passwords, API keys, or production database credentials.
pause
exit /b 0

:failed
echo Demo preparation failed. Check runtime\php\php.ini and the required extensions in PORTABLE-DEMO.md.
pause
exit /b 1
