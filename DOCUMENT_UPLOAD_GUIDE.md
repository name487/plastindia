# Document Upload System - Shared Hosting Guide

## Overview

The order document system allows admins to upload PDF files or add direct links for three document types per order:
- PI (Proforma Invoice)
- Invoice
- Docket No

Customers can download PDFs or view linked documents from their order details page.

## No Terminal Access Required

This system is designed for **shared hosting with NO terminal access needed**:

✅ Files stored directly in `public/documents/` folder
✅ Works with standard FTP/File Manager
✅ No symlinks or artisan commands needed
✅ Just create the directories via FTP if missing

## Directory Structure

```
public/
├── documents/
│   ├── pi/           → Proforma Invoice PDFs
│   ├── invoice/      → Invoice PDFs
│   └── docket/       → Docket No PDFs
```

## Shared Hosting Setup (No SSH)

### Option 1: Via File Manager (cPanel/Plesk)
1. Login to cPanel/Plesk
2. Go to File Manager
3. Navigate to `public_html` folder
4. Create folder `documents` (if not exists)
5. Inside `documents`, create 3 folders: `pi`, `invoice`, `docket`
6. Set permissions to `755` (readable/writable by server)

### Option 2: Via FTP
1. Connect via FTP client (FileZilla, WinSCP, etc.)
2. Navigate to `public_html/`
3. Create `documents` folder
4. Create `pi`, `invoice`, `docket` subfolders
5. Set permissions to `755` using FTP client

### Option 3: Already Included
The folders are pre-created in the codebase. You only need to set proper permissions (755).

## How It Works

### Admin Uploads Document

**Process:**
1. Admin logs into admin panel → Orders
2. Clicks "Edit" on an order
3. Uploads PDF file OR enters document URL
4. System stores file in `public/documents/{type}/filename.pdf`
5. Database saves path like `documents/pi/pi_123_1709312400.pdf`

**File Naming:**
- Pattern: `{type}_{order_id}_{timestamp}.pdf`
- Example: `pi_123_1709312400.pdf`
- Prevents filename collisions

### Customer Views Document

**Process:**
1. Customer views their order details
2. Documents section shows available files
3. Clicks download link for PDF files
4. Or clicks link to view document URL

**URL Format:**
- File: `https://yourdomain.com/documents/pi/pi_123_1709312400.pdf`
- Link: `https://drive.google.com/...` (external link)

## File Upload Limits

Set in `php.ini` on your shared hosting:

```ini
upload_max_filesize = 10M      # Max single file
post_max_size = 20M            # Max form submission
memory_limit = 128M            # PHP memory
```

Contact your hosting provider to increase if needed.

## Backup & Cleanup

### Important: Backup Documents Before Migration
```bash
# Documents are NOT in version control (see .gitignore)
# Always backup public/documents/ folder before:
# - Migrating hosting
# - Deploying code
# - Clearing caches
```

### Clean Old Files
Manually delete old documents via FTP/File Manager:
1. FTP into hosting
2. Navigate to `public/documents/{type}/`
3. Delete unwanted PDF files
4. Manually delete old records from database if needed

## Security Notes

✅ **Safe:** PDFs are intentionally public (customers need to download)
✅ **No Validation:** Admin uploads any file (you're responsible for content)
✅ **File Access:** Direct URL access via web server (no permission checks)

⚠️ **Not Recommended:** Don't store sensitive files (passwords, keys)
⚠️ **Size:** Limit file size in php.ini to prevent abuse

## Troubleshooting

### "Permission Denied" Error
- **Cause:** Directory permissions incorrect
- **Fix:** Set folder to `755` via FTP/File Manager

### "File Not Found" When Downloading
- **Cause:** File deleted or path incorrect
- **Fix:** Check if file exists in FTP, check database path

### File Upload Fails Silently
- **Cause:** Max upload size exceeded
- **Fix:** Check `php.ini` settings or file size

### URL Returns 404
- **Cause:** File path in database doesn't match actual file
- **Fix:** Re-upload document through admin panel

## Database Fields

Orders table stores both file path AND external link:

```php
// Database columns
'pi_file'      → 'documents/pi/pi_123_1709312400.pdf' (or NULL)
'pi_link'      → 'https://example.com/pi.pdf' (or NULL)
'invoice_file' → 'documents/invoice/...' (or NULL)
'invoice_link' → 'https://example.com/invoice.pdf' (or NULL)
'docket_file'  → 'documents/docket/...' (or NULL)
'docket_link'  → 'https://example.com/docket.pdf' (or NULL)
```

You can use either file upload OR external link for each document type.

## API Endpoints

Document downloads are handled via standard web server routes:
- No API endpoints needed
- Files are direct URLs via web server
- Customers access via their browser

## Migration Checklist

When deploying to shared hosting:

- [ ] Create `public/documents/` folder
- [ ] Create `pi/`, `invoice/`, `docket/` subfolders
- [ ] Set folder permissions to `755`
- [ ] Verify PHP upload limits in `php.ini`
- [ ] Test admin document upload
- [ ] Test customer document download
- [ ] Backup documents folder regularly

## Support

If documents don't work:
1. Check folder exists: `public/documents/{pi,invoice,docket}/`
2. Check permissions: Should be `755`
3. Check file upload size limits in `php.ini`
4. Check database path matches file location
5. Contact hosting support if folders won't create

---

**Last Updated:** March 2026
**Environment:** Shared Hosting Compatible (No SSH/Terminal Required)
