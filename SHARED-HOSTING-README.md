# 🚀 Greenmedia - Shared Hosting Quick Start

**This project is ready for shared hosting deployment!**

---

## 📚 Documentation Files

Follow these guides in order:

### 1. **[SHARED-HOSTING-CHECKLIST.md](SHARED-HOSTING-CHECKLIST.md)** ⭐ START HERE
A step-by-step checklist with everything you need to do before uploading, during upload, and after deployment.
- Pre-deployment local setup
- FTP upload instructions
- Hosting configuration
- Initial server setup
- Testing & verification

### 2. **[DEPLOYMENT.md](DEPLOYMENT.md)**
Detailed technical guide with troubleshooting.
- Complete deployment instructions
- Database setup
- .env configuration
- File permissions
- Security checklist
- Common issues & fixes

### 3. **shared-hosting-setup.php**
Web-based setup wizard (if you don't have SSH access).
- Generates application key
- Runs database migrations
- Creates admin user
- Sets up storage symlink
- Clears caches

---

## ⚡ Quick Summary

### What You Need
- ✅ PHP 8.2 or higher
- ✅ MySQL/MariaDB database
- ✅ FTP/SFTP access
- ✅ HTTPS certificate (SSL)

### What's Included
- ✅ Pre-compiled CSS/JS in `public/build/` (no npm on server!)
- ✅ All dependencies in `vendor/` folder
- ✅ Ready-to-use database migrations
- ✅ Admin panel with authentication
- ✅ REST API for mobile apps
- ✅ Web-based setup wizard

### What You Don't Need
- ❌ Node.js on shared hosting
- ❌ npm or Composer on server
- ❌ SSH access (optional, but helpful)
- ❌ Advanced server knowledge

---

## 🎯 Deployment Steps (Quick Version)

1. **Prepare locally:**
   ```bash
   npm run build
   ```

2. **Upload all files via FTP** to `/public_html/`

3. **Create MySQL database** in cPanel
   - Name: `greenmedia_db`
   - User: `greenmedia_user`

4. **Create `.env` file:**
   - Copy `.env.example` → `.env`
   - Update database credentials
   - Update domain URL

5. **Set file permissions:**
   - `storage/` → 755
   - `bootstrap/cache/` → 755

6. **Run setup** (choose one):
   - **Option A (No SSH):** Visit `https://yourdomain.com/shared-hosting-setup.php`
   - **Option B (With SSH):** Run artisan commands manually

7. **Delete `shared-hosting-setup.php`** after setup!

8. **Test at:**
   - https://yourdomain.com/ (website)
   - https://yourdomain.com/admin (admin panel)
   - https://yourdomain.com/api/v1/categories (API)

---

## 🔐 Default Credentials

After setup, login with:
- **Email:** `admin@example.com`
- **Password:** `password`

⚠️ **Change password immediately!**

---

## 📖 Full Documentation

- **Step-by-step guide:** See [SHARED-HOSTING-CHECKLIST.md](SHARED-HOSTING-CHECKLIST.md)
- **Technical details:** See [DEPLOYMENT.md](DEPLOYMENT.md)
- **API documentation:** Check routes in `routes/api.php`

---

## ✅ Pre-Upload Verification

Before uploading, verify these files exist locally:

```bash
# Check build files
ls public/build/manifest.json
ls public/build/assets/

# Check vendor (dependencies)
ls vendor/composer.json

# Check setup wizard
ls shared-hosting-setup.php

# Check documentation
ls DEPLOYMENT.md
ls SHARED-HOSTING-CHECKLIST.md
```

All should exist without errors.

---

## 🆘 Need Help?

1. **Check troubleshooting** in [DEPLOYMENT.md](DEPLOYMENT.md)
2. **View error logs** at `storage/logs/laravel.log`
3. **Contact hosting support** for server-specific issues

---

## 🎉 You're Ready!

Everything is prepared for shared hosting. No special knowledge needed. Just follow the checklist!

**[Start with SHARED-HOSTING-CHECKLIST.md →](SHARED-HOSTING-CHECKLIST.md)**

---

**Last Updated:** 2026-03-01
