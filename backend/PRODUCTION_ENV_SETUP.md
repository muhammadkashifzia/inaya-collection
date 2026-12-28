# Production .env Setup Guide

## 🚀 Server Setup for api.gulmaria.com

---

## 📂 File Location

**Server path:** `/home/eastlogic/api.gulmaria.com/.env`

---

## ⚡ Quick Setup Steps

### **Step 1: Copy Example File**

**In cPanel File Manager:**
1. Navigate to: `/home/eastlogic/api.gulmaria.com/`
2. Find: `.env.production.example`
3. Right-click → Copy
4. Rename to: `.env`

**OR create new `.env` file and paste content below**

---

### **Step 2: Generate APP_KEY**

**Method A: Via Terminal/SSH**
```bash
cd /home/eastlogic/api.gulmaria.com
php artisan key:generate
```

**Method B: Locally generate and copy**
```bash
cd backend
php artisan key:generate --show
# Copy the output and paste in server .env
```

---

### **Step 3: Update Database Credentials**

**Get from cPanel → MySQL Databases:**

```env
DB_DATABASE=your_actual_database_name
DB_USERNAME=your_actual_database_user
DB_PASSWORD=your_actual_database_password
```

---

## 📝 Complete Production .env File

**Copy this entire content to `/home/eastlogic/api.gulmaria.com/.env`:**

```env
APP_NAME="Gulmaria API"
APP_ENV=production
APP_KEY=base64:GENERATE_THIS_USING_php_artisan_key:generate
APP_DEBUG=false
APP_URL=https://api.gulmaria.com

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=daily
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=YOUR_DATABASE_NAME_HERE
DB_USERNAME=YOUR_DATABASE_USER_HERE
DB_PASSWORD=YOUR_DATABASE_PASSWORD_HERE

# ⚠️ CRITICAL FOR CSRF FIX - DO NOT CHANGE
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=.gulmaria.com
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=none

# ⚠️ CRITICAL FOR CSRF FIX - DO NOT CHANGE
SANCTUM_STATEFUL_DOMAINS=gulmaria.com,admin.gulmaria.com,www.gulmaria.com

# Frontend URLs
FRONTEND_URL=https://gulmaria.com
ADMIN_URL=https://admin.gulmaria.com

# ⚠️ CRITICAL FOR CSRF FIX - DO NOT CHANGE
CORS_ALLOWED_ORIGINS=https://gulmaria.com,https://admin.gulmaria.com,https://www.gulmaria.com

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=database

CACHE_STORE=database

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# SMTP Configuration (Already tested and working)
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=mail.eastlogic.com
MAIL_PORT=587
MAIL_USERNAME=info@eastlogic.com
MAIL_PASSWORD=".SlJP8Y[IwC@m;E{"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="info@eastlogic.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"

# Admin Account
ADMIN_EMAIL=admin@gulmaria.com
ADMIN_PASSWORD=CHOOSE_SECURE_PASSWORD_HERE

# Next.js storefront on-demand cache revalidation
NEXTJS_REVALIDATION_URL=https://gulmaria.com/api/revalidate
NEXTJS_REVALIDATION_SECRET=GENERATE_RANDOM_SECRET_HERE

# Web Push VAPID keys
VAPID_PUBLIC_KEY=BLFyKhOXmvzBA3LFJu5X1tGE76MN2R3jh1ihexja6pK67V-5l8npqjt37poB7zKDVZ1g24YxTLPbrF4hVFowT40
VAPID_PRIVATE_KEY=VZGf_TdN4Cat8UUn6XPQPrBq5YrhXHflJoMtWdh0c8I

# PostEx Courier Integration
POSTEX_API_KEY=NDkxNmE1MDZiZWFlNGMwYWE3NzJjZmQ4YjczMzMwNGQ6MGFlYjg0ZDQ5NzkzNGFiOWFmNTNhOGVmZjgxODgzMmI=
POSTEX_BASE_URL=https://api.postex.pk/services/integration/api/order
POSTEX_PICKUP_ADDRESS_CODE=001
```

---

## 🔧 After Creating .env File

### **1. Set File Permissions**

**In cPanel File Manager:**
- Right-click `.env`
- Change Permissions
- Set to: `600`
- Click "Change Permissions"

---

### **2. Clear Caches**

**Push any commit to trigger auto-deployment, OR via SSH:**

```bash
cd /home/eastlogic/api.gulmaria.com
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

### **3. Test Configuration**

```bash
php artisan config:show session
php artisan config:show sanctum
```

**Should show:**
- `session.domain` = `.gulmaria.com`
- `session.secure` = `true`
- `session.same_site` = `none`

---

## ⚠️ Critical Settings for CSRF Fix

**These 3 settings MUST be exactly as shown:**

```env
SESSION_DOMAIN=.gulmaria.com          # ← Dot at start is CRITICAL
SESSION_SECURE_COOKIE=true             # ← Must be true for HTTPS
SESSION_SAME_SITE=none                 # ← Must be none for cross-domain
```

**Why:**
- **Dot (.gulmaria.com):** Allows cookies on api.gulmaria.com and gulmaria.com
- **Secure=true:** Required for HTTPS
- **SameSite=none:** Allows cross-domain cookie sharing

---

## ✅ Verification Checklist

After setup, verify:

- [ ] `.env` file exists at `/home/eastlogic/api.gulmaria.com/.env`
- [ ] `APP_KEY` is generated (not empty, starts with `base64:`)
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `DB_HOST=localhost` (NOT 127.0.0.1)
- [ ] Database credentials correct
- [ ] `SESSION_DOMAIN=.gulmaria.com` (with dot)
- [ ] `SESSION_SECURE_COOKIE=true`
- [ ] `SESSION_SAME_SITE=none`
- [ ] File permissions: 600
- [ ] Config cache cleared

---

## 🧪 Test After Setup

### **Test 1: Health Check**
```
https://api.gulmaria.com/up
```
Should return: `200 OK`

---

### **Test 2: CSRF Cookie**
```bash
curl -i https://api.gulmaria.com/sanctum/csrf-cookie \
  -H "Origin: https://gulmaria.com" \
  -H "Referer: https://gulmaria.com/"
```

Should return: `204 No Content` with `set-cookie` headers

---

### **Test 3: Contact Form**
1. Go to: https://gulmaria.com/pages/contact-us
2. Fill and submit form
3. Should succeed ✅
4. Email should arrive at: gulmariacollection@gmail.com

---

## 🚨 Common Errors & Fixes

### **Error: "CSRF token mismatch"**

**Check:**
```env
SESSION_DOMAIN=.gulmaria.com  # ← Must have dot
SESSION_SECURE_COOKIE=true     # ← Must be true
SESSION_SAME_SITE=none         # ← Must be none
```

**Fix:** Update values and clear cache

---

### **Error: "Database connection failed"**

**Check:**
- `DB_HOST=localhost` (not 127.0.0.1)
- Database credentials correct
- Database exists
- User has permissions

---

### **Error: "APP_KEY is empty"**

**Fix:**
```bash
php artisan key:generate
```

---

## 📊 Variables to Customize

**Must update:**
- `APP_KEY` - Generate with `php artisan key:generate`
- `DB_DATABASE` - Your actual database name
- `DB_USERNAME` - Your actual database user
- `DB_PASSWORD` - Your actual database password
- `ADMIN_PASSWORD` - Choose secure password
- `NEXTJS_REVALIDATION_SECRET` - Random string

**Do NOT change (CSRF will break):**
- `SESSION_DOMAIN=.gulmaria.com`
- `SESSION_SECURE_COOKIE=true`
- `SESSION_SAME_SITE=none`
- `SANCTUM_STATEFUL_DOMAINS`
- `CORS_ALLOWED_ORIGINS`

---

## 🔄 Auto-Deployment via GitHub

**After .env is set up once:**

1. GitHub workflow will auto-deploy on push to `dev` branch
2. Workflow verifies .env exists
3. Workflow runs migrations
4. Workflow clears caches
5. Deployment complete ✅

**Manual trigger:**
```bash
git commit --allow-empty -m "deploy: trigger production deployment"
git push origin dev
```

---

## 📞 Need Help?

**If setup fails:**

1. Check GitHub Actions logs
2. Check Laravel logs: `/home/eastlogic/api.gulmaria.com/storage/logs/`
3. Enable debug temporarily: `APP_DEBUG=true` (remember to disable after)
4. Test CSRF endpoint (curl command above)

---

**Setup complete? Test contact form at https://gulmaria.com/pages/contact-us** ✅

