#!/bin/bash
# SETUP SCRIPT - Otomatis setup aplikasi

echo "========================================"
echo "Pengaduan Bullying Sekolah - Setup Script"
echo "========================================"
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check PHP
echo -e "${YELLOW}[1/6] Checking PHP...${NC}"
if ! command -v php &> /dev/null; then
    echo -e "${RED}PHP not installed!${NC}"
    exit 1
fi
PHP_VERSION=$(php -v | head -n 1)
echo -e "${GREEN}✓ $PHP_VERSION${NC}"

# Check Composer
echo ""
echo -e "${YELLOW}[2/6] Checking Composer...${NC}"
if ! command -v composer &> /dev/null; then
    echo -e "${RED}Composer not installed!${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Composer installed${NC}"

# Install PHP dependencies
echo ""
echo -e "${YELLOW}[3/6] Installing PHP dependencies...${NC}"
if composer install --optimize-autoloader --no-dev; then
    echo -e "${GREEN}✓ PHP dependencies installed${NC}"
else
    echo -e "${RED}✗ Failed to install PHP dependencies${NC}"
    exit 1
fi

# Install Node dependencies
echo ""
echo -e "${YELLOW}[4/6] Installing Node dependencies...${NC}"
if npm install; then
    echo -e "${GREEN}✓ Node dependencies installed${NC}"
else
    echo -e "${RED}✗ Failed to install Node dependencies${NC}"
    exit 1
fi

# Setup environment
echo ""
echo -e "${YELLOW}[5/6] Setting up environment...${NC}"
if [ ! -f .env ]; then
    cp .env.example .env
    echo -e "${GREEN}✓ .env created from .env.example${NC}"
else
    echo -e "${YELLOW}⚠ .env already exists${NC}"
fi

php artisan key:generate
echo -e "${GREEN}✓ Application key generated${NC}"

# Database setup
echo ""
echo -e "${YELLOW}[6/6] Setting up database...${NC}"
echo -e "${YELLOW}Pilih opsi:${NC}"
echo "1) Setup database baru (dengan migrate fresh)"
echo "2) Hanya jalankan migrate"
echo "3) Skip (manual setup nanti)"
read -p "Pilih (1-3): " db_option

case $db_option in
    1)
        echo -e "${YELLOW}Running migrations fresh with seed...${NC}"
        php artisan migrate:fresh --seed
        echo -e "${GREEN}✓ Database seeded dengan data demo${NC}"
        ;;
    2)
        echo -e "${YELLOW}Running migrations...${NC}"
        php artisan migrate
        echo -e "${GREEN}✓ Migrations completed${NC}"
        ;;
    3)
        echo -e "${YELLOW}⚠ Skipping database setup${NC}"
        ;;
esac

# Build assets
echo ""
echo -e "${YELLOW}Building frontend assets...${NC}"
npm run build
echo -e "${GREEN}✓ Assets built${NC}"

# Create storage link
echo ""
echo -e "${YELLOW}Creating storage link...${NC}"
php artisan storage:link
echo -e "${GREEN}✓ Storage link created${NC}"

# Optimize
echo ""
echo -e "${YELLOW}Optimizing application...${NC}"
php artisan config:cache
php artisan route:cache
echo -e "${GREEN}✓ Application optimized${NC}"

echo ""
echo "========================================"
echo -e "${GREEN}✓ SETUP COMPLETE!${NC}"
echo "========================================"
echo ""
echo "Next steps:"
echo "1. Edit .env with your database credentials"
echo "2. Run: php artisan serve"
echo "3. Open: http://localhost:8000/login"
echo ""
echo "Demo Accounts:"
echo "  Admin:      admin / admin123"
echo "  Siswa:      ahmad_rijal / siswa123"
echo "  Guru:       budi_santoso / guru123"
echo "  Kesiswaan:  kesiswaan / kesiswaan123"
echo ""
echo "Documentation:"
echo "  - QUICK_REFERENCE.md    (Quick commands)"
echo "  - APLIKASI_PENGADUAN.md (Feature docs)"
echo "  - TESTING_GUIDE.md      (Testing guide)"
echo "  - DEPLOYMENT_GUIDE.md   (Production setup)"
echo ""
