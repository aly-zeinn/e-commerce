#!/bin/bash

# Laravel E-commerce Deployment Script
# This script prepares and deploys the Laravel application

echo "🚀 Starting Laravel E-commerce Deployment..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if .env exists
if [ ! -f .env ]; then
    echo -e "${YELLOW}⚠️  .env file not found. Creating from .env.example...${NC}"
    if [ -f .env.example ]; then
        cp .env.example .env
        echo -e "${GREEN}✓ Created .env file${NC}"
        echo -e "${YELLOW}⚠️  Please edit .env file with your production settings!${NC}"
    else
        echo -e "${RED}✗ .env.example not found. Please create .env manually.${NC}"
        exit 1
    fi
fi

# Install Composer dependencies
echo -e "\n${YELLOW}📦 Installing Composer dependencies...${NC}"
if composer install --no-dev --optimize-autoloader; then
    echo -e "${GREEN}✓ Composer dependencies installed${NC}"
else
    echo -e "${RED}✗ Composer installation failed${NC}"
    exit 1
fi

# Install NPM dependencies
echo -e "\n${YELLOW}📦 Installing NPM dependencies...${NC}"
if npm install; then
    echo -e "${GREEN}✓ NPM dependencies installed${NC}"
else
    echo -e "${RED}✗ NPM installation failed${NC}"
    exit 1
fi

# Build assets
echo -e "\n${YELLOW}🔨 Building assets...${NC}"
if npm run build; then
    echo -e "${GREEN}✓ Assets built successfully${NC}"
else
    echo -e "${RED}✗ Asset build failed${NC}"
    exit 1
fi

# Generate application key if not set
if grep -q "APP_KEY=$" .env || ! grep -q "APP_KEY=" .env; then
    echo -e "\n${YELLOW}🔑 Generating application key...${NC}"
    php artisan key:generate
    echo -e "${GREEN}✓ Application key generated${NC}"
fi

# Set permissions
echo -e "\n${YELLOW}🔐 Setting directory permissions...${NC}"
chmod -R 755 storage bootstrap/cache
chmod -R 755 public
echo -e "${GREEN}✓ Permissions set${NC}"

# Create storage link
echo -e "\n${YELLOW}🔗 Creating storage symlink...${NC}"
php artisan storage:link
echo -e "${GREEN}✓ Storage symlink created${NC}"

# Run migrations
read -p "Do you want to run database migrations? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    echo -e "\n${YELLOW}🗄️  Running database migrations...${NC}"
    php artisan migrate --force
    echo -e "${GREEN}✓ Migrations completed${NC}"
fi

# Clear and cache configuration
echo -e "\n${YELLOW}⚡ Optimizing application...${NC}"
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo -e "${GREEN}✓ Application optimized${NC}"

# Clear old caches
echo -e "\n${YELLOW}🧹 Clearing old caches...${NC}"
php artisan cache:clear
php artisan view:clear
echo -e "${GREEN}✓ Caches cleared${NC}"

echo -e "\n${GREEN}✅ Deployment completed successfully!${NC}"
echo -e "\n${YELLOW}⚠️  Don't forget to:${NC}"
echo "   1. Update .env file with production settings"
echo "   2. Configure your web server document root to point to 'public/' folder"
echo "   3. Test your application"

