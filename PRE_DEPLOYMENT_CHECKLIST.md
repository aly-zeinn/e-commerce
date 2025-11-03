# Pre-Deployment Checklist

Use this checklist before deploying your Laravel e-commerce project to production.

## ✅ Code Preparation

- [ ] All code is committed to Git
- [ ] All sensitive files are in `.gitignore` (`.env`, `storage/logs/*`, etc.)
- [ ] `.env.example` file exists with all required variables
- [ ] No hardcoded credentials or API keys in code
- [ ] Debug mode is disabled in production (`APP_DEBUG=false`)

## ✅ Files to Verify

- [ ] `composer.json` and `composer.lock` are up to date
- [ ] `package.json` is up to date
- [ ] `public/.htaccess` exists (for Apache)
- [ ] Storage directories have `.gitkeep` files
- [ ] All necessary migrations are in `database/migrations/`

## ✅ Security

- [ ] `.env` file is NOT committed to Git (check `.gitignore`)
- [ ] Strong database passwords configured
- [ ] `APP_KEY` is set (will be generated on first deploy)
- [ ] Production URLs configured correctly
- [ ] HTTPS is enabled (if applicable)

## ✅ Database

- [ ] Database is created on production server
- [ ] Database user has proper permissions
- [ ] Database credentials are ready for `.env` file
- [ ] Backup strategy is in place

## ✅ Assets

- [ ] All images are uploaded and accessible
- [ ] CSS/JS files are ready for build
- [ ] Font files are included
- [ ] Static assets in `public/assets/` are included

## ✅ Testing

- [ ] Application works locally
- [ ] All features tested
- [ ] No console errors
- [ ] Database migrations tested

## ✅ Server Requirements

- [ ] PHP 8.2+ installed
- [ ] Required PHP extensions installed (pdo, mbstring, openssl, etc.)
- [ ] Composer available on server
- [ ] Node.js and NPM available (for asset building)
- [ ] Web server configured (Apache/Nginx)
- [ ] Database server ready (MySQL/MariaDB)

## ✅ Deployment Method

### For Git Deployment:
- [ ] Repository is pushed to GitHub/GitLab
- [ ] cPanel Git integration is configured
- [ ] Repository URL is correct
- [ ] Branch name is correct (main/master)

### For Manual Upload:
- [ ] Files are prepared (vendor, node_modules excluded)
- [ ] Deployment package is ready
- [ ] FTP credentials are available

## 📋 Post-Deployment Steps

After deployment, verify:

- [ ] Application loads without errors
- [ ] Database connection works
- [ ] Storage symlink is created (`php artisan storage:link`)
- [ ] Images/files are accessible
- [ ] All routes work correctly
- [ ] Admin dashboard accessible
- [ ] Forms submit correctly
- [ ] No 500 errors in logs

## 🚨 Important Notes

1. **Never commit `.env` file** - It contains sensitive information
2. **Document root must point to `public/` folder** - Not the project root
3. **Set proper permissions** - `storage/` and `bootstrap/cache/` must be writable
4. **Backup before deployment** - Always backup database and files before deploying
5. **Test thoroughly** - Test all features after deployment

## 📞 Quick Reference

### Essential Commands:
```bash
# Install dependencies
composer install --no-dev --optimize-autoloader
npm install && npm run build

# Setup
php artisan key:generate
php artisan migrate --force
php artisan storage:link

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### File Permissions:
```bash
chmod -R 755 storage bootstrap/cache
chmod -R 755 public
```

### Check Environment:
```bash
php artisan env  # Check current environment
php artisan config:show app  # Check app configuration
```

