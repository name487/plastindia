# Greenmedia Online Order - Shared Hosting Deployment Guide

This guide covers step-by-step deployment to shared hosting (cPanel, Plesk, etc.).

## Pre-Deployment Checklist

- ✅ All assets pre-compiled in `public/build/`
- ✅ Database migrations ready
- ✅ `.env` file template provided
- ✅ No npm/Node.js required on server (everything pre-built)
- ✅ PHP 8.2+ required
- ✅ MySQL/MariaDB required

---

## Step 1: Upload Files to Shared Hosting

### Using FTP/SFTP:
1. Connect to your hosting via FTP (FileZilla, WinSCP, or hosting control panel)
2. Upload **all files** from your local project to the hosting server
3. **Typical path on cPanel:** `/home/username/public_html/` or `/home/username/greenmedia/`

### Important: Keep `public/` as Your Web Root
- **If using cPanel:** Point your domain to the `public` folder in "Addon Domains" or root
- **Alternative:** All HTTP requests should point to `public/index.php`

---

## Step 2: Database Setup

### Create MySQL Database:
1. **Via cPanel:**
   - Go to MySQL Databases
   - Create new database (e.g., `greenmedia_db`)
   - Create new MySQL user (e.g., `greenmedia_user`)
   - Add user to database with ALL privileges

2. **Note database credentials:**
   - Database name: `greenmedia_db`
   - Database user: `greenmedia_user`
   - Database password: (set your secure password)
   - Host: Usually `localhost`

---

## Step 3: Configure `.env` File

1. **Copy `.env.example` to `.env`:**
   ```bash
   cp .env.example .env
   ```

2. **Edit `.env` with your settings:**
   ```
   APP_NAME=Greenmedia
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=greenmedia_db
   DB_USERNAME=greenmedia_user
   DB_PASSWORD=your_secure_password_here

   MAIL_MAILER=smtp
   MAIL_HOST=smtp.your-email-provider.com
   MAIL_PORT=587
   MAIL_USERNAME=your-email@yourdomain.com
   MAIL_PASSWORD=email_password
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=noreply@yourdomain.com
   ```

3. **Generate app key:**
   ```bash
   php artisan key:generate
   ```
   (This updates the `APP_KEY` in `.env`)

---

## Step 4: Set File Permissions

**Via SSH/Terminal (if available):**
```bash
# Navigate to project root
cd /home/username/public_html/

# Set storage permissions
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/

# Set .env file permissions
chmod 600 .env

# Ensure public folder is readable
chmod -R 755 public/
```

**Via FTP (alternative):**
- Right-click folder → Properties → Set Permissions (755 for folders, 644 for files)
- **Critical folders:** `storage/`, `bootstrap/cache/` need write permissions (775)

---

## Step 5: Run Database Migrations

**Via SSH/Terminal:**
```bash
php artisan migrate
```

**If no SSH access:**
- Create a temporary PHP file (`migrate.php`) in project root:
```php
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$status = $kernel->call('migrate', ['--force' => true]);
exit($status);
?>
```
- Visit `https://yourdomain.com/migrate.php` in browser
- **Delete the file immediately after**

---

## Step 6: Create Admin User (Via Seeder)

**Via SSH:**
```bash
php artisan db:seed --class=AdminSeeder
```

**Via PHP script (if no SSH):**
```php
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$status = $kernel->call('db:seed', ['--class' => 'AdminSeeder', '--force' => true]);
exit($status);
?>
```

**Default Admin Credentials:**
- Email: `admin@example.com`
- Password: `password`
- **Change password immediately after login!**

---

## Step 7: Create Storage Symlink

**Via SSH:**
```bash
php artisan storage:link
```

**Via PHP script (if no SSH):**
```php
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$status = $kernel->call('storage:link', [], null);
exit($status);
?>
```

This creates a symbolic link from `public/storage` to `storage/app/public` for image uploads.

---

## Step 8: Set Up HTTPS

1. **Via cPanel AutoSSL:**
   - Go to AutoSSL
   - Install SSL certificate (usually free with hosting)
   - Update `APP_URL` in `.env` to `https://yourdomain.com`

2. **Force HTTPS in `.env`:**
   ```
   APP_URL=https://yourdomain.com
   FORCE_HTTPS=true
   ```

3. **Update `config/app.php`:**
   ```php
   'url' => env('APP_URL', 'https://yourdomain.com'),
   ```

---

## Step 9: Configure Web Server

### For Apache (.htaccess already included):
- Ensure `mod_rewrite` is enabled
- `.htaccess` in `public/` folder handles URL routing
- Verify by accessing `https://yourdomain.com/` (should work without `/public/`)

### For Nginx (if applicable):
- Add to server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

---

## Step 10: Verify Installation

Check these URLs:

| URL | Expected |
|-----|----------|
| `https://yourdomain.com/` | Homepage with products |
| `https://yourdomain.com/register` | Registration form |
| `https://yourdomain.com/login` | Login form |
| `https://yourdomain.com/admin/login` | Admin login |
| `https://yourdomain.com/api/v1/categories` | JSON API response |

---

## Troubleshooting

### "500 Internal Server Error"
- Check `storage/logs/laravel.log` for errors
- Verify database credentials in `.env`
- Ensure `storage/` and `bootstrap/cache/` have write permissions

### "No input file specified"
- Verify web root points to `public/` folder
- Check `.htaccess` exists in `public/` folder
- Enable Apache `mod_rewrite`

### "SQLSTATE[HY000]: General error: 1030 Got error..."
- Storage/database quota exceeded
- Contact hosting provider

### Images not uploading
- Verify `storage/app/public/` exists and is writable
- Check storage symlink: `ls -la public/storage`
- Verify upload limits in PHP (php.ini)

### Composer/npm issues
- **Not needed!** All dependencies pre-installed locally
- Just upload `vendor/` folder and `public/build/` folder

---

## Production Settings

### Important .env Settings:
```
APP_ENV=production
APP_DEBUG=false
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
```

### Disable Routes/Tinker in Production:
```
TINKER_ENABLED=false
```

### Configure Error Logging:
```
LOG_CHANNEL=single
LOG_LEVEL=error
```

---

## Maintenance Commands (Via SSH if available)

```bash
# Clear all caches
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Backup database before major updates
mysqldump -u greenmedia_user -p greenmedia_db > backup.sql

# View error logs
tail -f storage/logs/laravel.log
```

---

## File Structure After Upload

```
/home/username/public_html/
├── app/
├── bootstrap/
├── config/
├── database/
├── resources/
├── routes/
├── storage/              ← Must be writable (chmod 775)
│   ├── app/public/       ← Product images uploaded here
│   └── logs/
├── vendor/               ← Pre-installed, upload as-is
├── public/               ← Web root points here
│   ├── build/            ← Pre-compiled CSS/JS (do not modify)
│   ├── storage/          ← Symlink to storage/app/public
│   └── index.php
├── .env                  ← Configure with hosting details
├── .htaccess             ← Apache rewrite rules
└── artisan
```

---

## Security Checklist

- [ ] Change default admin password
- [ ] Set `APP_DEBUG=false` in production
- [ ] Update `APP_URL` to your domain
- [ ] Configure HTTPS/SSL
- [ ] Set strong database password
- [ ] Delete any temporary PHP files (`migrate.php`, etc.)
- [ ] Set proper file permissions
- [ ] Configure CORS if needed for API
- [ ] Disable directory listing (in .htaccess)
- [ ] Regular backups of database and uploads

---

## Support & Issues

- **Laravel Docs:** https://laravel.com/docs/11
- **Hosting Provider Support:** Contact your cPanel/hosting provider
- **Check Logs:** `storage/logs/laravel.log`

---

**Last Updated:** 2026-03-01
