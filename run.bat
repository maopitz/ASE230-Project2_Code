@echo off
echo ==========================================
echo Laravel Student Management API - Deployment
echo ==========================================
echo.

REM Check if .env file exists
if not exist .env (
    echo Error: .env file not found!
    echo Please copy .env.example to .env and configure your database settings.
    exit /b 1
)

echo [OK] .env file found
echo.

REM Install Composer dependencies
echo [1/7] Installing Composer dependencies...
call composer install --optimize-autoloader --no-dev
if %errorlevel% neq 0 (
    echo [FAILED] Composer install failed!
    exit /b 1
)
echo [OK] Composer dependencies installed
echo.

REM Generate application key if not set
findstr /C:"APP_KEY=base64:" .env >nul
if %errorlevel% neq 0 (
    echo [2/7] Generating application key...
    php artisan key:generate
    echo [OK] Application key generated
    echo.
)

REM Run database migrations
echo [3/7] Running database migrations...
php artisan migrate --force
if %errorlevel% neq 0 (
    echo [FAILED] Migration failed!
    exit /b 1
)
echo [OK] Migrations completed
echo.

REM Seed database
echo [4/7] Seeding database...
php artisan db:seed --force
if %errorlevel% neq 0 (
    echo [WARNING] Database seeding failed (optional)
) else (
    echo [OK] Database seeded
)
echo.

REM Clear caches
echo [5/7] Clearing caches...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo [OK] Caches cleared
echo.

REM Cache configuration
echo [6/7] Caching configuration...
php artisan config:cache
php artisan route:cache
echo [OK] Configuration cached
echo.

REM Start server
echo [7/7] Starting Laravel development server...
echo ==========================================
echo.
echo API will be available at: http://127.0.0.1:8000
echo Press Ctrl+C to stop the server
echo.

php artisan serve --host=127.0.0.1 --port=8000