# GDA Courses & Registration Plugin

A complete WordPress plugin for Good Drivers Academy with course registrations, Stripe integration, user management, and scheduling.

## Features

- **Course Registrations**: Drivers Ed, DIP, 3-Hour Safe & Sober, Private Driving Lesson
- **Stripe Integration**: Secure payment processing with webhook support
- **User Management**: Student, Instructor, and Admin roles
- **BTW Scheduling**: Behind-the-wheel session management
- **Export Functions**: CSV, XLSX, and PDF exports
- **Email Notifications**: SMTP configuration and automated emails
- **Security**: reCAPTCHA, nonce validation, and input sanitization

## Installation

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Configure settings in GDA → Settings

## Configuration

### Stripe Setup
1. Go to GDA → Settings → Stripe
2. Add your Stripe keys (test/live)
3. Configure webhook URL: `https://yourdomain.com/?gda_stripe_webhook=1`
4. Set webhook events to: `checkout.session.completed`

### SMTP Setup
1. Go to GDA → Settings → SMTP
2. Configure your email server settings
3. Test email delivery

### reCAPTCHA Setup
1. Get keys from Google reCAPTCHA
2. Add keys in GDA → Settings → reCAPTCHA
3. Enable reCAPTCHA protection

## Webhook Configuration

**Webhook URL**: `https://yourdomain.com/?gda_stripe_webhook=1`
**Events**: `checkout.session.completed`

## Test Cards (Stripe Test Mode)

- **Success**: 4242 4242 4242 4242
- **Decline**: 4000 0000 0000 0002
- **3D Secure**: 4000 0025 0000 3155

## Troubleshooting

### Common Issues

1. **Webhook not working**: Check URL and events in Stripe dashboard
2. **Emails not sending**: Verify SMTP settings and credentials
3. **PDF generation fails**: Ensure Dompdf is properly bundled
4. **Forms not submitting**: Check reCAPTCHA configuration

### Caching Issues

- Clear all caches (browser, CDN, WordPress)
- Disable caching plugins temporarily
- Check WAF rules for webhook endpoint

## Support

For technical support, contact the development team.

## Version

1.0.0 - Initial release
