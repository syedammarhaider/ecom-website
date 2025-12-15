# Complete Mail Setup Instructions

## Current Status
✓ Mail configuration updated to SMTP mode  
✗ Still using placeholder Mailtrap credentials

## Quick Fix Options

### Option 1: Get Real Mailtrap Credentials (Recommended)
1. Go to https://mailtrap.io/
2. Sign up for free account
3. Go to your inbox → SMTP Settings
4. Copy the credentials and update your .env file:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-actual-username  # Replace with real one
MAIL_PASSWORD=your-actual-password  # Replace with real one
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=test@yourapp.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Option 2: Use Gmail (If you have Gmail)
1. Enable 2-factor authentication on your Gmail
2. Go to Google Account → Security → App passwords
3. Generate new app password
4. Update .env file:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail@gmail.com
MAIL_PASSWORD=your-app-password  # Use app password, not regular password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-gmail@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Option 3: Use Log Mode for Testing (Temporary)
If you just want to see if the system works without real email:

```env
MAIL_MAILER=log
```

Then check your Laravel log file to see the email content.

## After Updating Credentials
Run these commands:
```bash
php artisan config:clear
php artisan cache:clear
```

## Test Your Setup
Try the password reset form again or run:
```bash
php test_mail_send.php
```

## Verify Email Delivery
- **Mailtrap**: Check your Mailtrap inbox
- **Gmail**: Check your Gmail inbox (including spam folder)
- **Log mode**: Check `storage/logs/laravel.log`

The password reset functionality is working perfectly - you just need valid mail credentials to actually send emails.
