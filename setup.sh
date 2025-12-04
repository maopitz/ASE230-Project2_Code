#!/bin/bash

echo "=========================================="
echo "Docker Setup - Laravel Student Management API"
echo "=========================================="
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed!"
    echo "Please install Docker Desktop from: https://www.docker.com/products/docker-desktop/"
    exit 1
fi

echo "✓ Docker is installed"
echo ""

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker is not running!"
    echo "Please start Docker Desktop and try again."
    exit 1
fi

echo "✓ Docker is running"
echo ""

# Copy environment file for Docker
if [ ! -f .env ]; then
    echo "📝 Creating .env file from .env.docker..."
    cp .env.docker .env
    echo "✓ .env file created"
    echo ""
    echo "⚠️  Please generate APP_KEY by running:"
    echo "   php artisan key:generate"
    echo ""
fi

# Stop any existing containers
echo "🛑 Stopping existing containers..."
docker-compose down
echo "✓ Containers stopped"
echo ""

# Build Docker images
echo "🏗️  Building Docker images..."
docker-compose build
if [ $? -ne 0 ]; then
    echo "❌ Docker build failed!"
    exit 1
fi
echo "✓ Docker images built"
echo ""

# Start containers
echo "🚀 Starting Docker containers..."
docker-compose up -d
if [ $? -ne 0 ]; then
    echo "❌ Failed to start containers!"
    exit 1
fi
echo "✓ Containers started"
echo ""

# Wait for MySQL to be ready
echo "⏳ Waiting for MySQL to be ready..."
sleep 10
echo "✓ MySQL should be ready"
echo ""

# Run migrations
echo "🗄️  Running database migrations..."
docker-compose exec app php artisan migrate --force
if [ $? -ne 0 ]; then
    echo "❌ Migration failed!"
    exit 1
fi
echo "✓ Migrations completed"
echo ""

# Seed database
echo "🌱 Seeding database..."
docker-compose exec app php artisan db:seed --force
if [ $? -ne 0 ]; then
    echo "⚠️  Warning: Database seeding failed (optional)"
else
    echo "✓ Database seeded"
fi
echo ""

# Show running containers
echo "📋 Running containers:"
docker-compose ps
echo ""

echo "=========================================="
echo "✅ Docker Setup Complete!"
echo "=========================================="
echo ""
echo "Services available at:"
echo "  - Laravel API:  http://localhost:8000"
echo "  - phpMyAdmin:   http://localhost:8080"
echo "  - MySQL:        localhost:3307"
echo ""
echo "To stop containers: docker-compose down"
echo "To view logs: docker-compose logs -f"
echo "=========================================="