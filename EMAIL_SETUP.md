# Email Configuration Guide

This application supports multiple email drivers for testing and production.

## Configuration Options

### 1. Log Driver (Default - For Development)
Emails are logged to `storage/logs/laravel.log` instead of being sent.

**Configuration:**
```env
MAIL_MAILER=log
```

### 2. Mailtrap (Recommended for Testing)
Mailtrap is a fake SMTP server for testing emails without sending real emails.

**Setup Steps:**
1. Sign up for a free account at [mailtrap.io](https://mailtrap.io)
2. Create an inbox
3. Copy your SMTP credentials

**Configuration in `.env`:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 3. SMTP (For Production)
For production, use a real SMTP service like Gmail, SendGrid, or AWS SES.

**Example Gmail Configuration:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Note:** For Gmail, you need to use an [App Password](https://support.google.com/accounts/answer/185833) instead of your regular password.

## Testing Email

After placing an order, the system will automatically send an order confirmation email. You can:

1. **With Log Driver:** Check `storage/logs/laravel.log` for the email content
2. **With Mailtrap:** Check your Mailtrap inbox to see the email
3. **With SMTP:** Check the recipient's email inbox

## Email Templates

Order confirmation emails use the template located at:
`resources/views/emails/order-confirmation.blade.php`

You can customize this template to match your brand.

## Troubleshooting

If emails are not being sent:

1. Check your `.env` file has the correct mail configuration
2. Clear config cache: `php artisan config:clear`
3. Check `storage/logs/laravel.log` for any errors
4. Verify SMTP credentials are correct
5. Check firewall/network settings if using external SMTP

