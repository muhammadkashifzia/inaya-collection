# Fix CSRF Token Mismatch Error

## Error: {"message": "CSRF token mismatch."}

This happens when frontend and backend can't share cookies properly.

---

## 🔍 Root Causes

1. **SESSION_DOMAIN** incorrect
2. **SANCTUM_STATEFUL_DOMAINS** missing domains
3. **SESSION_SECURE_COOKIE** wrong setting
4. **CORS configuration** incorrect
5. **Cookie not being sent** from frontend

---

## ✅ Quick Fix - Backend .env Settings

### **On Server: `/home/eastlogic/api.gulmaria.com/.env`**

**Update these settings:**

```env
# Session Configuration
SESSION_DRIVER=database
SESSION_DOMAIN=.gulmaria.com
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=none

# Sanctum Configuration
SANCTUM_STATEFUL_DOMAINS=gulmaria.com,admin.gulmaria.com,www.gulmaria.com

# CORS Configuration
CORS_ALLOWED_ORIGINS=https://gulmaria.com,https://admin.gulmaria.com,https://www.gulmaria.com

# App URLs
APP_URL=https://api.gulmaria.com
FRONTEND_URL=https://gulmaria.com
ADMIN_URL=https://admin.gulmaria.com
```

**Key Points:**
- `SESSION_DOMAIN` has dot prefix: `.gulmaria.com` (allows subdomains)
- `SESSION_SECURE_COOKIE=true` (for HTTPS)
- `SESSION_SAME_SITE=none` (allows cross-domain)
- All domains included in `SANCTUM_STATEFUL_DOMAINS`

---

## 🔧 Additional Fixes

### **Fix 1: Clear Config Cache on Server**

**SSH or cPanel Terminal:**
```bash
cd /home/eastlogic/api.gulmaria.com
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

**Or via GitHub Actions:** Push any change to trigger deployment

---

### **Fix 2: Check Sanctum Config**

**File:** `backend/config/sanctum.php`

Should have:

```php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
    '%s%s',
    'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
    Sanctum::currentApplicationUrlWithPort()
))),
```

This reads from `.env` → No change needed if `.env` is correct

---

### **Fix 3: Check CORS Config**

**File:** `backend/config/cors.php`

Should allow credentials:

```php
'supports_credentials' => true,
```

Already correct in Laravel - no change needed

---

## 🌐 Frontend Configuration

### **Check Frontend .env**

**File:** `app/.env.production`

```env
NEXT_PUBLIC_API_URL=https://api.gulmaria.com
API_URL=https://api.gulmaria.com
NEXT_PUBLIC_SITE_URL=https://gulmaria.com
```

**File:** `admin/.env.production`

```env
VITE_API_URL=https://api.gulmaria.com
```

---

## 🔄 CSRF Flow (How it Should Work)

### **Correct Flow:**

1. **Frontend requests CSRF cookie:**
   ```
   GET https://api.gulmaria.com/sanctum/csrf-cookie
   ```

2. **Backend sets cookies:**
   - `XSRF-TOKEN` (readable by JS)
   - `laravel_session` (HttpOnly)

3. **Frontend sends token in header:**
   ```
   X-XSRF-TOKEN: [token from cookie]
   ```

4. **Backend validates:** Token matches session ✅

---

## 🧪 Test CSRF Setup

### **Test 1: Check CSRF Cookie Endpoint**

```bash
curl -i https://api.gulmaria.com/sanctum/csrf-cookie \
  -H "Origin: https://gulmaria.com" \
  -H "Referer: https://gulmaria.com/"
```

**Expected:**
```
HTTP/2 204 No Content
set-cookie: XSRF-TOKEN=...
set-cookie: laravel_session=...
```

---

### **Test 2: Check Session Domain**

**Cookies should have:**
```
Domain=.gulmaria.com
Secure
SameSite=None
```

---

### **Test 3: Browser Console**

**On https://gulmaria.com - Open DevTools:**

```javascript
// Check if cookies exist
document.cookie

// Should show:
// XSRF-TOKEN=...; laravel_session=...
```

---

## 🚨 Common Mistakes

### **Mistake 1: SESSION_DOMAIN without dot**

❌ Wrong:
```env
SESSION_DOMAIN=gulmaria.com
```

✅ Correct:
```env
SESSION_DOMAIN=.gulmaria.com
```

**Why:** Dot allows cookies to work on subdomains (api.gulmaria.com, admin.gulmaria.com)

---

### **Mistake 2: SESSION_SECURE_COOKIE on HTTP**

❌ Wrong (if using HTTPS):
```env
SESSION_SECURE_COOKIE=false
```

✅ Correct (for HTTPS):
```env
SESSION_SECURE_COOKIE=true
```

---

### **Mistake 3: Missing Domain in SANCTUM_STATEFUL_DOMAINS**

❌ Wrong:
```env
SANCTUM_STATEFUL_DOMAINS=gulmaria.com
```

✅ Correct:
```env
SANCTUM_STATEFUL_DOMAINS=gulmaria.com,admin.gulmaria.com,www.gulmaria.com
```

---

### **Mistake 4: Wrong SAME_SITE Setting**

❌ Wrong (for cross-domain):
```env
SESSION_SAME_SITE=lax
```

✅ Correct:
```env
SESSION_SAME_SITE=none
```

**Note:** `none` requires `SESSION_SECURE_COOKIE=true`

---

## 📋 Complete Backend .env Template

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.gulmaria.com

# Session & Cookies
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_DOMAIN=.gulmaria.com
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=none
SESSION_PATH=/

# Sanctum
SANCTUM_STATEFUL_DOMAINS=gulmaria.com,admin.gulmaria.com,www.gulmaria.com

# CORS
CORS_ALLOWED_ORIGINS=https://gulmaria.com,https://admin.gulmaria.com,https://www.gulmaria.com

# Frontend URLs
FRONTEND_URL=https://gulmaria.com
ADMIN_URL=https://admin.gulmaria.com

# Database
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# SMTP (Already working)
MAIL_MAILER=smtp
MAIL_HOST=mail.eastlogic.com
MAIL_PORT=587
MAIL_USERNAME=info@eastlogic.com
MAIL_PASSWORD=".SlJP8Y[IwC@m;E{"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@eastlogic.com
MAIL_FROM_NAME="Gulmaria"
```

---

## 🔧 Step-by-Step Fix

### **Step 1: Update Server .env**

1. cPanel File Manager
2. Open: `/home/eastlogic/api.gulmaria.com/.env`
3. Update settings (use template above)
4. Save

---

### **Step 2: Clear Cache**

**Method A: Push deployment**
```bash
git commit --allow-empty -m "fix: CSRF token configuration"
git push origin dev
```

**Method B: SSH/Terminal**
```bash
cd ~/api.gulmaria.com
php artisan config:clear
php artisan cache:clear
```

---

### **Step 3: Test Contact Form**

1. Go to: https://gulmaria.com/pages/contact-us
2. Fill form
3. Submit
4. Should work ✅

---

## 🐛 Debug Mode

### **Temporarily Enable Debug (DO NOT LEAVE ON)**

**In .env:**
```env
APP_DEBUG=true
```

**Submit form again** - will show detailed error

**After debugging:**
```env
APP_DEBUG=false
```

---

## 🎯 Verification Checklist

After fix, verify:

- [ ] CSRF cookie endpoint returns 204
- [ ] Cookies set with correct domain
- [ ] Cookies have `Secure` flag
- [ ] `SameSite=None` on cookies
- [ ] Contact form submits successfully
- [ ] No CSRF error in console
- [ ] Email received at gulmariacollection@gmail.com

---

## 🚀 Quick Fix Command Summary

**On server via SSH/Terminal:**

```bash
cd /home/eastlogic/api.gulmaria.com

# Update .env (use template above)
nano .env

# Or use cPanel File Manager

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Verify
php artisan config:show session
php artisan config:show sanctum
```

---

**Most likely fix:** Update `SESSION_DOMAIN=.gulmaria.com` and `SESSION_SAME_SITE=none` in server .env file!

