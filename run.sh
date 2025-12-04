#!/bin/bash

echo "=========================================="
echo "Laravel Student Management API - Deployment"
echo "=========================================="
echo ""

# Check if .env file exists
if [ ! -f .env ]; then
    echo "❌ Error: .env file not found!"
    echo "Please copy .env.example to .env and configure your database settings."
    exit 1
fi

echo "✓ .env file found"
echo ""

# Install Composer dependencies
echo "📦 Installing Composer dependencies..."
composer install --optimize-autoloader --no-dev
if [ $? -ne 0 ]; then
    echo "❌ Composer install failed!"
    exit 1
fi
echo "✓ Composer dependencies installed"
echo ""

# Generate application key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate
    echo "✓ Application key generated"
    echo ""
fi

# Run database migrations
echo "🗄️  Running database migrations..."
php artisan migrate --force
if [ $? -ne 0 ]; then
    echo "❌ Migration failed!"
    exit 1
fi
echo "✓ Migrations completed"
echo ""

# Seed database (optional - comment out if not needed)
echo "🌱 Seeding database..."
php artisan db:seed --force
if [ $? -ne 0 ]; then
    echo "⚠️  Warning: Database seeding failed (this is optional)"
else
    echo "✓ Database seeded"
fi
echo ""

# Clear and cache configuration
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo "✓ Caches cleared"
echo ""

echo "📝 Caching configuration..."
php artisan config:cache
php artisan route:cache
echo "✓ Configuration cached"
echo ""

# Set proper permissions (Linux/Mac)
if [[ "$OSTYPE" != "msys" && "$OSTYPE" != "win32" ]]; then
    echo "🔒 Setting permissions..."
    chmod -R 755 storage bootstrap/cache
    echo "✓ Permissions set"
    echo ""
fi

# Start the Laravel development server
echo "=========================================="
echo "🚀 Starting Laravel development server..."
echo "=========================================="
echo ""
echo "API will be available at: http://127.0.0.1:8000"
echo "Press Ctrl+C to stop the server"
echo ""

php artisan serve --host=127.0.0.1 --port=8000