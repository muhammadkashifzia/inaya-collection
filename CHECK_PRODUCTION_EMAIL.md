# Production Email Configuration Check

## Website: https://gulmaria.com
## API: https://api.gulmaria.com

---

## Steps to Verify Production Configuration

### 1. SSH into Production Server

```bash
ssh username@your-server-ip
cd /path/to/gulmaria/backend
```

---

### 2. Check Current Store Email

```bash
php artisan tinker --execute "
  use App\Services\SettingsService;
  \$settings = app(SettingsService::class);
  echo 'Store Email: ' . \$settings->get('store.email') . PHP_EOL;
  echo 'Store Name: ' . \$settings->get('store.name') . PHP_EOL;
"
```

**Expected Output:**
```
Store Email: gulmariacollection@gmail.com
Store Name: Gulmaria
```

---

### 3. Check SMTP Configuration

```bash
cat .env | grep MAIL_
```

**Expected Output:**
```
MAIL_MAILER=smtp
MAIL_HOST=mail.eastlogic.com
MAIL_PORT=587
MAIL_USERNAME=info@eastlogic.com
MAIL_PASSWORD=.SlJP8Y[IwC@m;E{
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@eastlogic.com
MAIL_FROM_NAME="Gulmaria"
```

---

### 4. Test Email Sending

```bash
php artisan tinker --execute "
  use Illuminate\Support\Facades\Mail;
  Mail::raw('Production test from Gulmaria', function(\$msg) {
    \$msg->to('gulmariacollection@gmail.com')
        ->subject('Production Email Test - ' . now());
  });
  echo 'Test email sent! Check Gmail inbox.' . PHP_EOL;
"
```

---

### 5. Test Contact Form Flow

```bash
php artisan tinker --execute "
  use App\Models\ContactMessage;
  use App\Mail\ContactMessageMail;
  use Illuminate\Support\Facades\Mail;
  use App\Services\SettingsService;
  
  \$contact = new ContactMessage([
    'name' => 'Production Test User',
    'email' => 'test@example.com',
    'phone' => '0300 1234567',
    'subject' => 'Production Contact Form Test',
    'message' => 'This is a test from production server to verify email delivery.'
  ]);
  
  \$settings = app(SettingsService::class);
  \$storeEmail = \$settings->get('store.email');
  \$storeName = \$settings->get('store.name');
  
  echo 'Sending to: ' . \$storeEmail . PHP_EOL;
  
  Mail::to(\$storeEmail)->send(
    new ContactMessageMail(\$contact, \$storeName)
  );
  
  echo 'Contact form email sent!' . PHP_EOL;
"
```

---

### 6. Check Laravel Logs

```bash
tail -f storage/logs/laravel.log
```

Look for:
- Email sending confirmations
- SMTP connection errors
- Any exceptions

---

### 7. Update Store Email (If Needed)

**If store email is NOT `gulmariacollection@gmail.com`:**

```bash
php artisan tinker --execute "
  use App\Services\SettingsService;
  use Illuminate\Support\Facades\Cache;
  
  \$service = app(SettingsService::class);
  \$service->update([
    'store' => [
      'name' => 'Gulmaria',
      'email' => 'gulmariacollection@gmail.com'
    ]
  ]);
  
  Cache::forget('store_settings.all');
  
  echo 'Store email updated to: gulmariacollection@gmail.com' . PHP_EOL;
"
```

---

### 8. Clear All Caches

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

---

## Common Issues & Solutions

### Issue 1: Store Email Wrong

**Check:**
```bash
php artisan tinker --execute "
  echo app(\App\Services\SettingsService::class)->get('store.email');
"
```

**Fix:**
```bash
php artisan tinker --execute "
  app(\App\Services\SettingsService::class)->update([
    'store' => ['email' => 'gulmariacollection@gmail.com']
  ]);
"
```

---

### Issue 2: SMTP Not Configured

**Check `.env` file:**
```bash
cat .env | grep -A 10 MAIL_
```

**Fix: Update .env:**
```env
MAIL_MAILER=smtp
MAIL_HOST=mail.eastlogic.com
MAIL_PORT=587
MAIL_USERNAME=info@eastlogic.com
MAIL_PASSWORD=".SlJP8Y[IwC@m;E{"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@eastlogic.com
MAIL_FROM_NAME="Gulmaria"
```

Then:
```bash
php artisan config:clear
```

---

### Issue 3: Emails Not Sending

**Check firewall:**
```bash
telnet mail.eastlogic.com 587
```

**Check SMTP credentials:**
```bash
php artisan tinker --execute "
  use Illuminate\Support\Facades\Mail;
  try {
    Mail::raw('Test', function(\$m) {
      \$m->to('test@example.com')->subject('Test');
    });
    echo 'SMTP working!' . PHP_EOL;
  } catch (\Exception \$e) {
    echo 'Error: ' . \$e->getMessage() . PHP_EOL;
  }
"
```

---

### Issue 4: Gmail Not Receiving

**Check Gmail spam folder**

**Check Laravel logs:**
```bash
grep -i "mail\|smtp" storage/logs/laravel.log | tail -20
```

**Check store email is correct:**
```bash
php artisan tinker --execute "
  use App\Services\SettingsService;
  echo app(SettingsService::class)->get('store.email');
"
```

---

## Database Direct Check

**If SSH access available:**

```bash
mysql -u username -p database_name

SELECT * FROM store_settings WHERE `key` = 'store';
```

Look for email in the JSON value.

---

## Alternative: Admin Panel Update

1. Login to admin panel: `https://admin.gulmaria.com` (or wherever admin is hosted)
2. Go to **Settings** → **Store Settings**
3. Update **Store Email** to: `gulmariacollection@gmail.com`
4. Save

---

## Quick Test from Browser

**Use contact form:**
1. Go to: https://gulmaria.com/pages/contact-us
2. Fill form:
   - Name: Test User
   - Email: your-test@email.com
   - Phone: 0300 1234567
   - Subject: Test
   - Message: Testing contact form email delivery
3. Submit
4. Check `gulmariacollection@gmail.com` inbox (wait 30 seconds)

---

## Verification Checklist

```bash
# Run these commands on production server:

✅ Check store email:
php artisan tinker --execute "echo app(\App\Services\SettingsService::class)->get('store.email');"

✅ Check SMTP config:
php artisan config:show mail

✅ Test email sending:
php artisan tinker --execute "Mail::raw('Test', fn(\$m) => \$m->to('gulmariacollection@gmail.com')->subject('Test'));"

✅ Check logs:
tail -20 storage/logs/laravel.log

✅ Clear caches:
php artisan optimize:clear
```

---

## Expected Configuration

### Backend .env (Production)
```env
MAIL_MAILER=smtp
MAIL_HOST=mail.eastlogic.com
MAIL_PORT=587
MAIL_USERNAME=info@eastlogic.com
MAIL_PASSWORD=.SlJP8Y[IwC@m;E{
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@eastlogic.com
MAIL_FROM_NAME="Gulmaria"
```

### Database (store_settings table)
```json
{
  "key": "store",
  "value": {
    "name": "Gulmaria",
    "email": "gulmariacollection@gmail.com",
    "phone": "+923035143500"
  }
}
```

### Contact Form Flow
```
User fills form at: https://gulmaria.com/pages/contact-us
         ↓
Next.js sends to: https://api.gulmaria.com/api/v1/contact
         ↓
Laravel ContactController processes
         ↓
Saves to database (contact_messages table)
         ↓
Sends email via SMTP (mail.eastlogic.com:587)
         ↓
Email delivered to: gulmariacollection@gmail.com ✅
```

---

## Need Help?

If you don't have SSH access or facing issues:

1. Contact your hosting provider
2. Use cPanel file manager to edit `.env`
3. Use phpMyAdmin to check `store_settings` table
4. Use admin panel to update settings
5. Check hosting email logs

---

**Last Updated:** $(Get-Date -Format "dd MMM yyyy")

