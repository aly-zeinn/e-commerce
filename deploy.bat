@echo off
REM Laravel E-commerce Deployment Script for Windows
REM This script prepares and deploys the Laravel application

echo.
echo ========================================
echo Laravel E-commerce Deployment Script
echo ========================================
echo.

REM Check if .env exists
if not exist .env (
    echo [WARNING] .env file not found. Creating from .env.example...
    if exist .env.example (
        copy .env.example .env >nul
        echo [OK] Created .env file
        echo [WARNING] Please edit .env file with your production settings!
    ) else (
        echo [ERROR] .env.example not found. Please create .env manually.
        pause
        exit /b 1
    )
)

REM Install Composer dependencies
echo.
echo [INFO] Installing Composer dependencies...
call composer install --no-dev --optimize-autoloader
if %errorlevel% neq 0 (
    echo [ERROR] Composer installation failed
    pause
    exit /b 1
)
echo [OK] Composer dependencies installed

REM Install NPM dependencies
echo.
echo [INFO] Installing NPM dependencies...
call npm install
if %errorlevel% neq 0 (
    echo [ERROR] NPM installation failed
    pause
    exit /b 1
)
echo [OK] NPM dependencies installed

REM Build assets
echo.
echo [INFO] Building assets...
call npm run build
if %errorlevel% neq 0 (
    echo [ERROR] Asset build failed
    pause
    exit /b 1
)
echo [OK] Assets built successfully

REM Generate application key if not set
findstr /C:"APP_KEY=" .env | findstr /C:"APP_KEY=$" >nul
if %errorlevel% equ 0 (
    echo.
    echo [INFO] Generating application key...
    php artisan key:generate
    echo [OK] Application key generated
)

REM Create storage link
echo.
echo [INFO] Creating storage symlink...
php artisan storage:link
echo [OK] Storage symlink created

REM Run migrations
echo.
set /p run_migrations="Do you want to run database migrations? (y/n): "
if /i "%run_migrations%"=="y" (
    echo [INFO] Running database migrations...
    php artisan migrate --force
    echo [OK] Migrations completed
)

REM Clear and cache configuration
echo.
echo [INFO] Optimizing application...
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo [OK] Application optimized

REM Clear old caches
echo.
echo [INFO] Clearing old caches...
php artisan cache:clear
php artisan view:clear
echo [OK] Caches cleared

echo.
echo ========================================
echo [SUCCESS] Deployment completed!
echo ========================================
echo.
echo [IMPORTANT] Don't forget to:
echo   1. Update .env file with production settings
echo   2. Configure your web server document root to point to 'public/' folder
echo   3. Test your application
echo.
pause

