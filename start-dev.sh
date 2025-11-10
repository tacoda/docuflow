#!/bin/bash

# DocuFlow Development Startup Script
# This script starts all required services for development

echo "🚀 Starting DocuFlow Development Environment"
echo ""

# Check if we're in the right directory
if [ ! -d "backend" ] || [ ! -d "frontend" ]; then
    echo "❌ Error: Please run this script from the docuflow root directory"
    exit 1
fi

# Function to check if a command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Check prerequisites
echo "📋 Checking prerequisites..."

if ! command_exists php; then
    echo "❌ PHP is not installed"
    exit 1
fi

if ! command_exists composer; then
    echo "❌ Composer is not installed"
    exit 1
fi

if ! command_exists node && ! command_exists bun; then
    echo "❌ Node.js or Bun is not installed"
    exit 1
fi

echo "✅ All prerequisites met"
echo ""

# Check if backend is set up
if [ ! -f "backend/.env" ]; then
    echo "⚠️  Backend .env file not found. Creating from example..."
    cd backend
    cp .env.example .env
    php artisan key:generate
    cd ..
fi

# Check if database exists
if [ ! -f "backend/database/database.sqlite" ]; then
    echo "⚠️  Database not found. Running migrations..."
    cd backend
    php artisan migrate
    cd ..
fi

# Check if frontend is set up
if [ ! -f "frontend/.env" ]; then
    echo "⚠️  Frontend .env file not found. Creating..."
    echo "NUXT_PUBLIC_API_BASE=http://localhost:8000/api" > frontend/.env
fi

echo ""
echo "🎯 Starting services..."
echo ""
echo "This will open 3 terminal tabs/windows:"
echo "  1. Laravel API Server (http://localhost:8000)"
echo "  2. Laravel Queue Worker"
echo "  3. Nuxt Frontend (http://localhost:3000)"
echo ""

# Detect OS and open terminals accordingly
if [[ "$OSTYPE" == "darwin"* ]]; then
    # macOS
    echo "🍎 Detected macOS - Using Terminal.app"
    
    # Start Laravel server
    osascript -e "tell application \"Terminal\" to do script \"cd $(pwd)/backend && php artisan serve\""
    
    # Start Queue worker
    osascript -e "tell application \"Terminal\" to do script \"cd $(pwd)/backend && php artisan queue:work\""
    
    # Start Frontend
    osascript -e "tell application \"Terminal\" to do script \"cd $(pwd)/frontend && bun run dev\""
    
elif [[ "$OSTYPE" == "linux-gnu"* ]]; then
    # Linux
    echo "🐧 Detected Linux"
    
    if command_exists gnome-terminal; then
        gnome-terminal --tab -- bash -c "cd $(pwd)/backend && php artisan serve; exec bash"
        gnome-terminal --tab -- bash -c "cd $(pwd)/backend && php artisan queue:work; exec bash"
        gnome-terminal --tab -- bash -c "cd $(pwd)/frontend && bun run dev; exec bash"
    else
        echo "⚠️  Please start these commands manually in separate terminals:"
        echo ""
        echo "Terminal 1: cd backend && php artisan serve"
        echo "Terminal 2: cd backend && php artisan queue:work"
        echo "Terminal 3: cd frontend && bun run dev"
    fi
else
    # Other OS
    echo "⚠️  Unsupported OS. Please start these commands manually in separate terminals:"
    echo ""
    echo "Terminal 1: cd backend && php artisan serve"
    echo "Terminal 2: cd backend && php artisan queue:work"
    echo "Terminal 3: cd frontend && bun run dev"
fi

echo ""
echo "✨ DocuFlow is starting up!"
echo ""
echo "📝 Once all services are running:"
echo "   • Frontend: http://localhost:3000"
echo "   • Backend API: http://localhost:8000"
echo ""
echo "💡 Press Ctrl+C in each terminal to stop the services"
echo ""
