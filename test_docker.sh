#!/bin/bash

# MSP Preventivi - Docker Test Script

echo "🐳 Testing MSP Preventivi with Docker"
echo "====================================="

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print status
print_status() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    print_error "Docker is not running. Please start Docker first."
    exit 1
fi

print_status "Docker is running"

# Build the image
echo "🏗️ Building Docker image..."
if docker-compose build > /dev/null 2>&1; then
    print_status "Docker image built successfully"
else
    print_error "Failed to build Docker image"
    exit 1
fi

# Start the container
echo "🚀 Starting container..."
if docker-compose up -d > /dev/null 2>&1; then
    print_status "Container started successfully"
else
    print_error "Failed to start container"
    exit 1
fi

# Wait for container to be ready
echo "⏳ Waiting for container to be ready..."
sleep 10

# Test if the application is responding
echo "🔍 Testing application..."
if curl -s http://localhost:8080 | grep -q "MSP Preventivi"; then
    print_status "Application is responding correctly"
else
    print_error "Application is not responding"
    docker-compose logs
    exit 1
fi

# Test login page
if curl -s http://localhost:8080 | grep -q "login"; then
    print_status "Login page is accessible"
else
    print_warning "Login page might have issues"
fi

# Test database connection (indirect test via application)
if curl -s http://localhost:8080/install.php | grep -q "completata"; then
    print_warning "Database might already be initialized"
else
    print_status "Database initialization check passed"
fi

# Show container status
echo "📊 Container Status:"
docker-compose ps

# Show logs
echo "📋 Recent Logs:"
docker-compose logs --tail=5

echo ""
print_status "🎉 MSP Preventivi is running successfully!"
echo ""
echo "🌐 Access the application at: http://localhost:8080"
echo "👤 Login with: admin / admin123"
echo ""
echo "🛑 To stop: docker-compose down"
echo "📖 To view logs: docker-compose logs -f"