# Shared Hosting Deployment Checklist

## ✅ Before You Start

- [ ] You have hosting with PHP 8.2+
- [ ] Your hosting has MySQL/MariaDB
- [ ] You have FTP/SFTP or file manager access
- [ ] Your domain is pointing to your hosting

---

## ✅ Local Preparation (On Your Computer)

### 1. Build Production Assets
```bash
npm run build
```
This creates compiled CSS/JS in `public/build/` - **do not skip this!**

### 2. Verify Key Files Exist
- [ ] `public/build/manifest.json` exists
- [ ] `public/build/assets/app-*.css` exists
- [ ] `public/build/assets/app-*.js` exists
- [ ] `.env.example` is present
- [ ] `vendor/` folder is present
- [ ] `shared-hosting-setup.php` is present

### 3. Clean Up (Optional)
```bash
# Remove development files (saves upload time)
rm -rf node_modules/
rm -f package-lock.json
```

---

## ✅ Upload to Hosting

### 4. Using FTP/SFTP
1. Open FileZilla or your FTP client
2. Connect with hosting credentials
3. Navigate to `/public_html/` or `/public_html/greenmedia/`
4. **Upload all files** EXCEPT:
   - ❌ `node_modules/` (already in vendor/)
   - ❌ `.git/` folder
   - ❌ `storage/logs/` (will create automatically)

**Estimated upload:** 5-15 minutes (depending on connection)

### 5. Verify Folder Structure After Upload
```
/public_html/
├── app/
├── bootstrap/
├── config/
├── database/
├── resources/
├── routes/
├── storage/           ← Check permissions!
├── vendor/            ← All dependencies here
├── public/
│   ├── build/         ← Compiled assets
│   └── index.php
├── .env               ← Create from .env.example
├── .htaccess
└── shared-hosting-setup.php
```

---

## ✅ Hosting Configuration

### 6. Create MySQL Database
**Via cPanel:**
1. Go to **MySQL Databases**
2. Create database: `greenmedia_db`
3. Create user: `greenmedia_user`
4. Create strong password
5. Add user to database with ALL privileges
6. Note down the credentials

**Save these:**
- Database name: `_________________`
- Username: `_________________`
- Password: `_________________`
- Host: `localhost` (usually)

### 7. Set Web Root to `public/` Folder
**Via cPanel:**
1. Go to **Addon Domains** or **Domains**
2. Point your domain to `public/` subfolder
   - Example: `/home/username/public_html/greenmedia/public`
3. Save changes

**Or via .htaccess in root:**
Create `/public_html/.htaccess`:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

---

## ✅ Server Configuration

### 8. Set File Permissions (Via FTP Properties)
Using FTP right-click → Properties → Permissions:

| Folder | Permission | Notes |
|--------|-----------|-------|
| `storage/` | 755 or 775 | **Must be writable** |
| `bootstrap/cache/` | 755 or 775 | **Must be writable** |
| `public/` | 755 | Read-only |
| `.env` | 600 or 644 | Configuration file |

**Or via SSH (if available):**
```bash
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
chmod 600 .env
chmod -R 755 public/
```

### 9. Create `.env` File
1. Download `.env.example`
2. Rename to `.env`
3. Edit with your details:

```env
APP_NAME=Greenmedia
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=greenmedia_db
DB_USERNAME=greenmedia_user
DB_PASSWORD=YourSecurePassword123

MAIL_MAILER=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=your-email@yourdomain.com
MAIL_PASSWORD=email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
```

4. Upload `.env` to hosting root

### 10. Configure HTTPS/SSL
**Via cPanel:**
1. Go to **AutoSSL** or **SSL/TLS**
2. Install free SSL certificate
3. Update `.env`:
   ```
   APP_URL=https://yourdomain.com
   ```

---

## ✅ Initial Setup (On Hosting)

### 11. Run Setup Wizard
1. Visit: `https://yourdomain.com/shared-hosting-setup.php`
2. Click buttons in order:
   - ✅ Generate Application Key
   - ✅ Run Database Migrations
   - ✅ Create Admin User
   - ✅ Create Storage Symlink
   - ✅ Clear Cache

### 12. Or Use SSH (If Available)
```bash
ssh user@yourdomain.com
cd public_html/greenmedia

php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
php artisan storage:link
php artisan cache:clear
```

---

## ✅ Final Steps

### 13. Delete Setup Script
⚠️ **CRITICAL:** Delete `shared-hosting-setup.php` immediately!
- Via FTP: Right-click → Delete
- Via SSH: `rm shared-hosting-setup.php`

### 14. Test Your Website
Visit these URLs and verify they work:

| URL | What to Check |
|-----|---------------|
| `https://yourdomain.com/` | Homepage loads with products |
| `https://yourdomain.com/register` | Registration form displays |
| `https://yourdomain.com/login` | Login form displays |
| `https://yourdomain.com/admin/login` | Admin login page shows |
| `https://yourdomain.com/api/v1/categories` | JSON API response (not 404) |

### 15. Admin Login
- Email: `admin@example.com`
- Password: `password`
- **Change password immediately!** (Click name → Logout in admin panel)

---

## ✅ Post-Deployment

### 16. Update Admin Password
1. Login to `https://yourdomain.com/admin`
2. Find your account settings or use database:
   ```bash
   php artisan tinker
   ```
   ```php
   $admin = App\Models\Admin::first();
   $admin->password = Hash::make('NewPassword123');
   $admin->save();
   ```

### 17. Configure Email
Update `.env` with your email provider:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com        # or your provider
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
```

### 18. Backup Database Regularly
**Via cPanel:**
1. Go to **Backup**
2. Download automatic backups daily/weekly

**Via SSH:**
```bash
mysqldump -u greenmedia_user -p greenmedia_db > backup.sql
```

### 19. Monitor Error Logs
Check regularly for issues:
- Access via FTP: `storage/logs/laravel.log`
- Or via SSH: `tail -f storage/logs/laravel.log`

### 20. Update Security Settings

Create `.htaccess` in `public_html/` to hide sensitive files:
```apache
# Deny access to .env and other sensitive files
<FilesMatch "^\.env|^\.git|storage/logs/">
    Order allow,deny
    Deny from all
</FilesMatch>

# Disable directory listing
Options -Indexes
```

---

## 🆘 Troubleshooting

### 500 Error / Blank Page
- Check `storage/logs/laravel.log` for error details
- Verify `.env` database credentials
- Ensure `storage/` and `bootstrap/cache/` are writable

### "No input file specified"
- Verify web root points to `public/` folder
- Check `.htaccess` exists in `public/` folder
- Enable Apache `mod_rewrite` (contact hosting support)

### Database Connection Error
- Verify MySQL user and password in `.env`
- Check database name matches cPanel
- Ensure database user has privileges
- Verify `localhost` is correct host

### Images Not Uploading
- Check `storage/app/public/` is writable
- Verify `public/storage` symlink exists
- Check PHP upload limits in `.env` or hosting

### Email Not Sending
- Verify SMTP credentials in `.env`
- Check email provider allows SMTP (Gmail requires app password)
- Monitor logs: `storage/logs/laravel.log`

---

## 📋 Verification Checklist

- [ ] All files uploaded to hosting
- [ ] `.env` configured with database credentials
- [ ] Database created and migrations run
- [ ] Admin user created (admin@example.com / password)
- [ ] File permissions set correctly (storage/ is writable)
- [ ] HTTPS/SSL installed
- [ ] `shared-hosting-setup.php` deleted
- [ ] Website loads without 500 errors
- [ ] Admin login works
- [ ] API endpoint responds with JSON
- [ ] Admin password changed
- [ ] Email configured (optional)
- [ ] Backup system set up

---

## 🚀 You're Live!

Your Greenmedia store is now running on shared hosting!

- **Public Site:** https://yourdomain.com
- **Admin Panel:** https://yourdomain.com/admin
- **API Docs:** In DEPLOYMENT.md section "REST API"

---

**Last Updated:** 2026-03-01
**Support:** Check DEPLOYMENT.md for detailed guides
