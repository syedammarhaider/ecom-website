# Password Reset Email Fix

## Problem Identified
- Mail configuration is set to `log` mode (emails are logged, not sent)
- Password reset is being throttled due to multiple attempts

## Solution Steps

### 1. Update Your .env File
Replace these lines in your `.env` file:

**CURRENT (WRONG):**
```
MAIL_MAILER=log
```

**FIXED OPTIONS:**

**Option A: Use Mailtrap (Recommended for Testing)**
```
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-actual-mailtrap-username
MAIL_PASSWORD=your-actual-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=test@yourapp.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Option B: Use Gmail**
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail-address@gmail.com
MAIL_PASSWORD=your-gmail-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-gmail-address@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 2. Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan config:cache
```

### 3. Test Again
Try the password reset form with a real email address.

## Mailtrap Setup (if using Option A)
1. Go to https://mailtrap.io/
2. Create a free account
3. Get your SMTP credentials from the dashboard
4. Replace the placeholder credentials in your .env file

## Gmail Setup (if using Option B)
1. Enable 2-factor authentication on your Gmail
2. Go to Google Account settings → Security → App passwords
3. Generate a new app password
4. Use that app password (not your regular password)

## Verification
After updating the .env file, run:
```bash
php artisan config:clear
```

Then test the password reset form. You should receive the email in your Mailtrap inbox or Gmail inbox depending on which option you chose.
