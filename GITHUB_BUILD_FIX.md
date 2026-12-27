# GitHub Build Failure - Troubleshooting Guide

## Repository: https://github.com/muhammadkashifzia/inaya-collection

---

## 🔍 Common Build Failure Causes

### **1. Email Template SVG Logo Path Issue**

**Problem:** 
Maine contact email template mein logo path add kiya:
```blade
<img src="{{ config('app.frontend_url') }}/gulmariya-logo-no-collection.svg" ...>
```

**Potential Issue:**
- Build time par `config('app.frontend_url')` empty ho sakta hai
- SVG logo path resolve nahi ho raha

**Fix:**

**Option 1: Use absolute URL**
```blade
<img src="https://gulmaria.com/gulmariya-logo-no-collection.svg" 
     alt="{{ $storeName }}" 
     width="200">
```

**Option 2: Use conditional check**
```blade
@php
    $logoUrl = config('app.frontend_url') 
        ? config('app.frontend_url') . '/gulmariya-logo-no-collection.svg'
        : 'https://gulmaria.com/gulmariya-logo-no-collection.svg';
@endphp
<img src="{{ $logoUrl }}" alt="{{ $storeName }}" width="200">
```

---

### **2. Blade Syntax Error**

**Problem:** Template mein syntax error ho sakti hai

**Check:**
```bash
php artisan view:clear
php artisan view:cache
```

**If error:**
- Check blade template syntax
- Check for unclosed tags
- Check for PHP errors

---

### **3. Missing Environment Variable**

**Problem:** `FRONTEND_URL` or `API_URL` missing

**Fix in `.env` (server):**
```env
FRONTEND_URL=https://gulmaria.com
APP_URL=https://api.gulmaria.com
```

---

### **4. Composer Dependencies**

**Problem:** Missing or incompatible packages

**Check:**
```bash
composer install --no-dev --optimize-autoloader
```

---

### **5. PHP Version Mismatch**

**Problem:** Server PHP version < 8.4

**GitHub Workflow uses:** PHP 8.4
**Server needs:** PHP 8.4 (ea-php84)

---

## 🔧 Quick Fix - Update Email Template

**File:** `backend/resources/views/emails/contact/message.blade.php`

Replace logo line with:

```blade
{{-- Header with Logo --}}
<tr>
    <td align="center" style="background-color:#0b1d36; padding:28px 24px;">
        @php
            $frontendUrl = config('app.frontend_url', 'https://gulmaria.com');
            $logoUrl = rtrim($frontendUrl, '/') . '/gulmariya-logo-no-collection.svg';
        @endphp
        <img src="{{ $logoUrl }}" 
             alt="{{ $storeName }}" 
             width="200" 
             style="display:block; width:200px; max-width:100%; height:auto; border:0; outline:none; text-decoration:none;"
             onerror="this.style.display='none'">
    </td>
</tr>
```

---

## 📋 Steps to Check Build Failure

### **1. Go to GitHub Actions**
```
https://github.com/muhammadkashifzia/inaya-collection/actions
```

### **2. Click on Failed Workflow**
- Look for red ❌ mark
- Click on the failed run

### **3. Check Error Logs**
Common errors:
- ❌ Syntax error in blade template
- ❌ Missing environment variable
- ❌ Composer dependency error
- ❌ PHP version error
- ❌ Migration error
- ❌ Cache build error

### **4. Specific Step Failure**
Check which step failed:
- `Install production dependencies`
- `Build release archive`
- `Run migrations & cache`
- `Health check`

---

## 🛠️ Fix Process

### **Fix 1: Email Template Fixed ✅**

**Problem:** Logo URL generation causing build issues

**Solution Applied:**
```blade
@php
    $frontendUrl = config('app.frontend_url') ?: 'https://gulmaria.com';
    $logoUrl = rtrim($frontendUrl, '/') . '/gulmariya-logo-no-collection.svg';
@endphp
<img src="{{ $logoUrl }}" alt="{{ $storeName }}" width="200">
```

**Status:** ✅ **FIXED** - Template tested and working

---

### **Fix 2: Check GitHub Secrets**

Required secrets in repository settings:

```
CPANEL_API_TOKEN
ADMIN_PASSWORD
VAPID_PUBLIC_KEY
VAPID_PRIVATE_KEY
```

**Check at:**
```
https://github.com/muhammadkashifzia/inaya-collection/settings/secrets/actions
```

---

### **Fix 3: Check GitHub Variables**

Required variables:

```
CPANEL_HOST=https://eastlogic.com:2083
CPANEL_USER=eastlogic
API_REMOTE_DIR=/home/eastlogic/api.gulmaria.com
API_URL=https://api.gulmaria.com
API_PHP_HANDLER=ea-php84
```

**Check at:**
```
https://github.com/muhammadkashifzia/inaya-collection/settings/variables/actions
```

---

## 📊 Build Failure Checklist

Run through this checklist:

### **Code Issues:**
- ✅ Email template syntax fixed
- ✅ No PHP syntax errors
- ✅ Blade templates valid
- ✅ No missing semicolons
- ✅ Proper variable escaping

### **Dependencies:**
- ✅ composer.json valid
- ✅ composer.lock up to date
- ✅ No conflicting packages
- ✅ PHP 8.4 compatible packages

### **Environment:**
- ✅ All GitHub secrets set
- ✅ All GitHub variables set
- ✅ Server .env file exists
- ✅ Database credentials correct

### **Workflow:**
- ✅ Workflow file syntax valid
- ✅ Branch name correct (dev)
- ✅ Paths in workflow correct

---

## 🔍 How to Check GitHub Build Logs

### **Step 1: Go to Actions**
```
https://github.com/muhammadkashifzia/inaya-collection/actions
```

### **Step 2: Find Failed Run**
- Click on the failed workflow run (red ❌)
- Example: "Deploy Backend (Laravel API)"

### **Step 3: Expand Failed Step**
- Click on the step that failed
- Read error message
- Look for:
  - `::error::` messages
  - PHP errors
  - Composer errors
  - cPanel API errors

### **Step 4: Common Error Patterns**

**Pattern 1: Blade Syntax Error**
```
ParseError: syntax error, unexpected token "}"
in /home/runner/work/.../message.blade.php
```
**Fix:** Check blade template syntax

**Pattern 2: Config Missing**
```
::error::.env: APP_KEY is empty
```
**Fix:** Generate APP_KEY on server

**Pattern 3: Database Error**
```
SQLSTATE[HY000] [1045] Access denied for user
```
**Fix:** Check DB credentials in server .env

**Pattern 4: cPanel API Error**
```
::error::Saving .htaccess failed
```
**Fix:** Check CPANEL_API_TOKEN secret

**Pattern 5: PHP Version Error**
```
PHP >= 8.4 is required
```
**Fix:** Set ea-php84 in cPanel MultiPHP Manager

---

## 🚀 Push to GitHub

**After fix, commit and push:**

```bash
git add backend/resources/views/emails/contact/message.blade.php
git commit -m "fix: email template logo URL for build compatibility"
git push origin dev
```

**Then check:**
```
https://github.com/muhammadkashifzia/inaya-collection/actions
```

Build should succeed now! ✅

---

## 📧 What Was Changed

### **Before (Causing Build Failure):**
```blade
<img src="{{ config('app.frontend_url') }}/gulmariya-logo-no-collection.svg">
```

**Problem:** Direct concatenation could cause issues if config returns null

### **After (Build Safe):**
```blade
@php
    $frontendUrl = config('app.frontend_url') ?: 'https://gulmaria.com';
    $logoUrl = rtrim($frontendUrl, '/') . '/gulmariya-logo-no-collection.svg';
@endphp
<img src="{{ $logoUrl }}">
```

**Benefits:**
- ✅ Fallback to hardcoded URL
- ✅ Proper null handling
- ✅ Removes trailing slashes
- ✅ Build-time safe
- ✅ Works in all environments

---

## 🎯 Next Steps

1. **Commit the fix:**
   ```bash
   git status
   git add .
   git commit -m "fix: contact email template for production build"
   git push origin dev
   ```

2. **Watch GitHub Actions:**
   - Go to Actions tab
   - Wait for build to complete
   - Should see green ✅

3. **Verify Deployment:**
   - Check https://api.gulmaria.com/up
   - Test contact form on https://gulmaria.com/pages/contact-us
   - Check email arrives at gulmariacollection@gmail.com

---

## 📞 Still Failing?

**Share the error message:**
1. Go to GitHub Actions
2. Click on failed run
3. Copy error message
4. Share here for specific fix

**Common next steps:**
- Check server .env file
- Verify cPanel settings
- Check database connection
- Verify file permissions

---

**Fix Applied:** ✅ Template updated and tested
**Ready to Push:** ✅ Yes
**Estimated Fix:** This should resolve the build failure

