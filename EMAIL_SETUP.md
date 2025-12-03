# Email Notification Setup Guide

## PHPMailer Configuration for Carlitos Hotel & Resto

### What's New
- Email notifications are now sent to guests when their booking status is updated
- Uses PHPMailer with SMTP for reliable email delivery

### Configuration Steps

#### 1. Update Email Credentials in `admin_bookings.php`

Open `admin_bookings.php` and find these lines (around line 15-19):

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com'); // Change this
define('SMTP_PASSWORD', 'your-app-password'); // Change this
define('FROM_EMAIL', 'your-email@gmail.com'); // Change this
define('FROM_NAME', 'Carlitos Hotel & Resto');
```

#### 2. For Gmail Users

**Step 1: Enable 2-Step Verification**
1. Go to your Google Account settings
2. Navigate to Security
3. Enable 2-Step Verification

**Step 2: Generate App Password**
1. Go to https://myaccount.google.com/apppasswords
2. Select "Mail" as the app
3. Select "Other" as the device and name it "Hotel System"
4. Click "Generate"
5. Copy the 16-character password
6. Use this password in `SMTP_PASSWORD`

**Step 3: Update the configuration**
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'yourhotel@gmail.com');
define('SMTP_PASSWORD', 'your-16-char-app-password');
define('FROM_EMAIL', 'yourhotel@gmail.com');
define('FROM_NAME', 'Carlitos Hotel & Resto');
```

#### 3. For Other Email Providers

**Outlook/Hotmail:**
```php
define('SMTP_HOST', 'smtp-mail.outlook.com');
define('SMTP_PORT', 587);
```

**Yahoo Mail:**
```php
define('SMTP_HOST', 'smtp.mail.yahoo.com');
define('SMTP_PORT', 587);
```

**Custom SMTP Server:**
```php
define('SMTP_HOST', 'mail.yourdomain.com');
define('SMTP_PORT', 587); // or 465 for SSL
```

### Email Notification Features

When a booking status is updated, the guest will receive an email with:
- Personalized greeting
- Status update message
- Booking details (ID, room, dates)
- Professional HTML formatted email
- Plain text fallback for email clients that don't support HTML

### Status-Specific Messages

- **Pending**: Notification that booking is pending confirmation
- **Confirmed**: Congratulations on confirmed booking
- **Checked-In**: Welcome message
- **Checked-Out**: Thank you message
- **Cancelled**: Cancellation confirmation

### Testing Email

1. Update a booking status in the admin panel
2. Check if the success message says "Email notification sent to guest"
3. Check the guest's email inbox (and spam folder)

### Troubleshooting

**Email not sending?**
- Check SMTP credentials are correct
- Verify Gmail App Password is generated correctly
- Check if firewall allows port 587
- Enable error reporting to see detailed errors

**Emails going to spam?**
- Add SPF and DKIM records to your domain (for production)
- Use a verified sending domain
- Ensure "From" address matches authenticated email

### Security Notes

⚠️ **Important**: Never commit email passwords to version control
- Consider using environment variables for production
- Use `.env` file with `vlucas/phpdotenv` for better security

### Production Recommendations

For production environments:
1. Use environment variables instead of hardcoded credentials
2. Set up proper SPF, DKIM, and DMARC records
3. Use a transactional email service (SendGrid, Mailgun, AWS SES)
4. Add email logging for troubleshooting
5. Implement email queue system for better performance

---

**Need Help?** Contact your system administrator or web developer.
