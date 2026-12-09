@echo off
setlocal
cd /d "%~dp0"

set "PHP_EXE=%~dp0runtime\php\php.exe"
if not exist "%PHP_EXE%" (
    echo Portable PHP was not found.
    echo Place the PHP 8.2+ Windows runtime in runtime\php\php.exe.
    echo See PORTABLE-DEMO.md for packaging instructions.
    pause
    exit /b 1
)

if not exist ".env" (
    echo The demo has not been prepared yet. Run Prepare Demo.bat first.
    pause
    exit /b 1
)

if not exist "vendor\autoload.php" (
    echo Composer dependencies are missing. Include the vendor folder in the USB package.
    pause
    exit /b 1
)

if not exist "public\build\manifest.json" (
    echo Compiled frontend assets are missing. Include public\build in the USB package.
    pause
    exit /b 1
)

if not exist "database\database.sqlite" (
    echo The demo SQLite database is missing. Run Prepare Demo.bat first.
    pause
    exit /b 1
)

"%PHP_EXE%" -r "exit(extension_loaded('pdo_sqlite') && extension_loaded('sqlite3') ? 0 : 1);"
if errorlevel 1 (
    echo Portable PHP must enable the pdo_sqlite and sqlite3 extensions.
    echo See PORTABLE-DEMO.md for the required PHP extensions.
    pause
    exit /b 1
)

echo Starting the HTC Supply Management System on this computer...
start "" /b cmd /c "timeout /t 3 /nobreak >nul & start http://127.0.0.1:8000"
"%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8000
pause
