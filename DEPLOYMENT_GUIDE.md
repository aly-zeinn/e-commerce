# Laravel E-commerce Project - Deployment Guide

## 📋 Deployment Methods

This guide covers two deployment methods:
1. **Manual File Upload** (Traditional method)
2. **Git Deployment via cPanel** (Recommended - see below)

---

## 🚀 Git Deployment via cPanel (Recommended)

If you're using **GitHub + cPanel Git integration**, you can skip the manual file upload steps, but you still need to complete the setup steps.

### ✅ What You DON'T Need to Do:
- ❌ Manual file upload via FTP
- ❌ Creating deployment packages
- ❌ Excluding files manually (Git handles this via .gitignore)

### ✅ What You STILL Need to Do:
All the setup steps below (composer install, npm build, .env configuration, migrations, etc.)

### Git Deployment Steps in cPanel:

#### 1. **Push to GitHub**
```bash
git add .
git commit -m "Deploy to production"
git push origin main  # or master
```

#### 2. **Set Up Git in cPanel**
1. Log into cPanel
2. Go to **"Git Version Control"** or **"Git™ Version Control"**
3. Click **"Create"**
4. Enter your repository URL: `https://github.com/yourusername/your-repo.git`
5. Set the **Repository Path**: `/home/username/public_html` (or your project directory)
6. Choose **Branch**: `main` or `master`
7. Click **"Create"**

#### 3. **Clone Repository** (First Time)
If cPanel doesn't auto-clone, use SSH/Terminal:
```bash
cd /home/username/public_html
git clone https://github.com/yourusername/your-repo.git .
```

#### 4. **Pull Updates** (Future Deployments)
In cPanel Git interface, click **"Pull or Deploy"** or use terminal:
```bash
cd /home/username/public_html
git pull origin main
```

#### 5. **Complete Setup Steps** (See below)
After cloning, you still need to:
- Install dependencies (composer, npm)
- Configure .env
- Run migrations
- Build assets
- Set permissions
- Optimize application

#### 6. **Future Deployments (Updates)**
When you push new changes to GitHub:
1. In cPanel, go to Git Version Control
2. Click **"Pull or Deploy"** button
3. **OR** use SSH terminal: `cd /home/username/public_html && git pull origin main`
4. **Then run these commands** (if needed):
   ```bash
   composer install --no-dev --optimize-autoloader  # If composer.json changed
   npm install && npm run build                    # If package.json changed
   php artisan migrate --force                     # If new migrations exist
   php artisan config:cache                        # Clear and recache config
   php artisan route:cache                         # Clear and recache routes
   php artisan view:cache                          # Clear and recache views
   ```

---

## 📁 Manual File Upload (Traditional Method)

### Files to Upload

### ✅ **INCLUDE These Files and Folders:**

```
📁 app/                    # Application code
📁 bootstrap/              # Framework bootstrap files
📁 config/                 # Configuration files
📁 database/               # Migrations and seeders
   ├── migrations/         # Database migrations
   ├── seeders/           # Database seeders
   └── factories/         # Model factories
📁 public/                # Public assets (document root)
   ├── assets/            # Static assets (CSS, JS, images)
   ├── index.php          # Entry point
   ├── favicon.ico
   └── robots.txt
📁 resources/              # Views, language files, assets
   ├── views/             # Blade templates
   ├── lang/              # Language files
   ├── css/               # Source CSS
   └── js/                # Source JavaScript
📁 routes/                 # Route definitions
📁 storage/                # Storage (WITHOUT logs and cache)
   ├── app/               # Application storage
   └── framework/         # Framework files (cache, sessions, views)
📁 tests/                  # Test files (optional)
📄 artisan                 # Artisan command-line tool
📄 composer.json           # PHP dependencies
📄 composer.lock           # Locked PHP dependencies
📄 package.json            # Node.js dependencies
📄 vite.config.js          # Vite configuration
📄 phpunit.xml             # PHPUnit configuration
📄 README.md               # Documentation
```

### ❌ **EXCLUDE These Files and Folders:**

```
❌ vendor/                 # Will be installed via composer
❌ node_modules/           # Will be installed via npm
❌ storage/logs/           # Log files (create empty folder)
❌ storage/framework/cache/ # Cache files (create empty folders)
❌ storage/framework/sessions/ # Session files (create empty folders)
❌ storage/framework/views/ # Compiled views (create empty folders)
❌ bootstrap/cache/        # Cache files (create empty folders)
❌ .env                    # Environment file (create new on server)
❌ .git/                   # Git repository (if exists)
❌ .gitignore              # Git ignore file
❌ .DS_Store               # macOS files
❌ Thumbs.db               # Windows files
❌ *.log                   # Log files
```

## Server Requirements

- **PHP**: 8.2 or higher
- **Extensions**: BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PCRE, PDO, Tokenizer, XML
- **Database**: MySQL 5.7+ / MariaDB 10.3+ / PostgreSQL / SQLite
- **Web Server**: Apache with mod_rewrite or Nginx
- **Composer**: Latest version
- **Node.js & NPM**: For building assets (if not pre-built)

## Deployment Steps

### ⚡ For Git Deployment (GitHub + cPanel)

**Skip steps 1-2** (Git handles file transfer). Start from step 3:

### 📤 For Manual Upload

**Complete all steps below:**

#### 1. **Prepare Files Locally**

Before uploading, create a deployment package:

```bash
# Remove development files
rm -rf vendor/
rm -rf node_modules/
rm -rf storage/logs/*
rm -rf storage/framework/cache/*
rm -rf storage/framework/sessions/*
rm -rf storage/framework/views/*
rm -rf bootstrap/cache/*
rm -rf .git/
rm .env
```

#### 2. **Upload Files to Server**

Upload all files (except excluded ones) to your server:
- **Shared Hosting**: Upload to `public_html/` or root directory
- **VPS/Cloud**: Upload to `/var/www/html/` or your project directory

### 🔧 Common Setup Steps (Both Methods)

#### 3. **Set Directory Permissions**

```bash
chmod -R 755 storage bootstrap/cache
chmod -R 755 public
```

### 4. **Install Dependencies**

```bash
# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies (if needed)
npm install

# Build assets
npm run build
```

### 5. **Configure Environment**

Create `.env` file on server:

```bash
cp .env.example .env  # If .env.example exists
# OR create manually
```

Configure `.env` file with:
```env
APP_NAME="Your E-commerce"
APP_ENV=production
APP_KEY=                    # Generate with: php artisan key:generate
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Storage configuration
FILESYSTEM_DISK=public
```

### 6. **Generate Application Key**

```bash
php artisan key:generate
```

### 7. **Run Migrations**

```bash
php artisan migrate --force
```

### 8. **Create Storage Link**

```bash
php artisan storage:link
```

### 9. **Optimize Application**

```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### 10. **Configure Web Server**

#### Apache (.htaccess in public folder)
Ensure `public/.htaccess` exists with:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/your/project/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Important Notes

1. **Document Root**: Point your web server's document root to the `public/` folder, NOT the project root.

2. **Storage**: Ensure `storage/` and `bootstrap/cache/` folders are writable by the web server.

3. **Database**: Create the database and configure credentials in `.env` before running migrations.

4. **Assets**: If you pre-built assets locally, include `public/build/` folder. Otherwise, build on server.

5. **Security**:
   - Set `APP_DEBUG=false` in production
   - Keep `.env` file secure (not publicly accessible)
   - Use strong database passwords

6. **Backup**: Always backup your database and uploaded files before deployment.

## Quick Deployment Checklist

### For Git Deployment:
- [ ] Push code to GitHub
- [ ] Set up Git repository in cPanel
- [ ] Clone/Pull repository in cPanel
- [ ] Set correct permissions on storage and bootstrap/cache
- [ ] Install Composer dependencies (`composer install --no-dev`)
- [ ] Install NPM dependencies and build assets (`npm install && npm run build`)
- [ ] Create and configure `.env` file
- [ ] Generate application key (`php artisan key:generate`)
- [ ] Run database migrations (`php artisan migrate --force`)
- [ ] Create storage symlink (`php artisan storage:link`)
- [ ] Clear and cache config, routes, views
- [ ] Configure web server document root to `public/`
- [ ] Test the application

### For Manual Upload:
- [ ] Prepare files (remove vendor, node_modules, logs, cache)
- [ ] Upload all files (excluding vendor, node_modules, logs, cache)
- [ ] Set correct permissions on storage and bootstrap/cache
- [ ] Install Composer dependencies
- [ ] Install NPM dependencies and build assets
- [ ] Create and configure `.env` file
- [ ] Generate application key
- [ ] Run database migrations
- [ ] Create storage symlink
- [ ] Clear and cache config, routes, views
- [ ] Configure web server document root to `public/`
- [ ] Test the application

## Troubleshooting

- **500 Error**: Check file permissions, `.env` configuration, and error logs
- **Assets not loading**: Ensure `public/build/` exists or run `npm run build`
- **Storage files not accessible**: Run `php artisan storage:link`
- **Database connection error**: Verify `.env` database credentials

