@echo off
echo ==========================================
echo Docker Setup - Laravel Student Management API
echo ==========================================
echo.

REM Check if Docker is installed
docker --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Docker is not installed!
    echo Please install Docker Desktop from: https://www.docker.com/products/docker-desktop/
    exit /b 1
)

echo [OK] Docker is installed
echo.

REM Check if Docker is running
docker info >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Docker is not running!
    echo Please start Docker Desktop and try again.
    exit /b 1
)

echo [OK] Docker is running
echo.

REM Copy environment file
if not exist .env (
    echo [1/7] Creating .env file...
    copy .env.docker .env
    echo [OK] .env file created
    echo.
)

REM Stop existing containers
echo [2/7] Stopping existing containers...
docker-compose down
echo [OK] Containers stopped
echo.

REM Build Docker images
echo [3/7] Building Docker images...
docker-compose build
if %errorlevel% neq 0 (
    echo [FAILED] Docker build failed!
    exit /b 1
)
echo [OK] Docker images built
echo.

REM Start containers
echo [4/7] Starting Docker containers...
docker-compose up -d
if %errorlevel% neq 0 (
    echo [FAILED] Failed to start containers!
    exit /b 1
)
echo [OK] Containers started
echo.

REM Wait for MySQL to be ready with health check
echo [5/7] Waiting for MySQL to be ready...
set MAX_TRIES=30
set TRIES=0

:WAIT_FOR_MYSQL
set /a TRIES+=1
if %TRIES% gtr %MAX_TRIES% (
    echo [ERROR] MySQL failed to start after %MAX_TRIES% attempts
    exit /b 1
)

docker-compose exec -T db mysqladmin ping -h localhost -u root -proot --silent >nul 2>&1
if %errorlevel% neq 0 (
    echo Waiting for MySQL... (attempt %TRIES%/%MAX_TRIES%)
    timeout /t 2 /nobreak >nul
    goto WAIT_FOR_MYSQL
)
echo [OK] MySQL is ready
echo.

REM Run migrations
echo [6/7] Running database migrations...
docker-compose exec -T app php artisan migrate --force
if %errorlevel% neq 0 (
    echo [FAILED] Migration failed!
    echo.
    echo Troubleshooting:
    echo 1. Check if MySQL container is running: docker-compose ps
    echo 2. Check MySQL logs: docker-compose logs db
    echo 3. Try running manually: docker-compose exec app php artisan migrate --force
    exit /b 1
)
echo [OK] Migrations completed
echo.

REM Seed database
echo [7/7] Seeding database...
docker-compose exec -T app php artisan db:seed --force
if %errorlevel% neq 0 (
    echo [WARNING] Database seeding failed (optional)
) else (
    echo [OK] Database seeded
)
echo.

REM Show running containers
echo [INFO] Running containers:
docker-compose ps
echo.

echo ==========================================
echo [SUCCESS] Docker Setup Complete!
echo ==========================================
echo.
echo Services available at:
echo   - Laravel API:  http://localhost:8000
echo   - phpMyAdmin:   http://localhost:8080
echo   - MySQL:        localhost:3307
echo.
echo To stop containers: docker-compose down
echo To view logs: docker-compose logs -f
echo To test API: curl http://localhost:8000/api/students
echo ==========================================