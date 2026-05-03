# Invoice Generator Pro — WordPress Plugin

A professional invoice generation plugin for WordPress. Create clients, generate PDF invoices, and send them by email directly from your WordPress admin.

## Installation

1. Upload the `invoice-generator` folder to `/wp-content/plugins/`
2. Activate the plugin from **Plugins → Installed Plugins** in your WordPress admin
3. The plugin will automatically create the necessary database tables on activation

## First Steps

### 1. Configure Settings
Go to **Invoices → Settings** and fill in:
- **Company Name** — Appears on every invoice
- **Your Name (CEO)** — Signs the invoice
- **Company Email** — Used as the From address
- **Company Address & Phone** — Printed on PDF invoices
- **Currency Symbol** — Default is `€`, change to `$`, `£`, etc.
- **Invoice Number Prefix** — Default is `INV` → produces `INV-2025-0001`

### 2. Add Clients
Go to **Invoices → Clients** and click **Add Client**. Fill in:
- Shop / Business Name
- Contact Name
- Email Address
- Complete Address (Street, City, ZIP, Country)

### 3. Create an Invoice
Go to **Invoices → New Invoice**:
1. Select a client from the dropdown
2. Choose the invoice month
3. Enter a description, quantity, and unit price
4. The **total is computed automatically**
5. Click **Generate Invoice**

### 4. Download & Send
After generating:
- Click **Download PDF** to save the invoice file
- Review and edit the pre-filled email
- Click **Send Invoice by Email** to dispatch it via WordPress mail

## Email Configuration
The plugin uses WordPress's `wp_mail()` function. For reliable email delivery, install an SMTP plugin such as:
- **WP Mail SMTP** (free)
- **Postman SMTP**
- **FluentSMTP**

Configure it with your mail provider (Gmail, SendGrid, Mailgun, etc.).

## Requirements
- WordPress 5.6+
- PHP 7.4+
- MySQL 5.7+ or MariaDB 10.3+

## Features
- ✅ Client management (create, edit, delete)
- ✅ Invoice form with automatic total calculation
- ✅ Professional PDF generation (client-side, no dependencies)
- ✅ Email sending with PDF attachment via wp_mail
- ✅ Invoice history dashboard with revenue stats
- ✅ Sequential invoice numbering (prefix-YEAR-XXXX)
- ✅ Configurable company branding
- ✅ Currency symbol configuration
- ✅ Notes / payment terms field

## Support
Configure settings first, then add clients, then create invoices. For email issues, ensure your WordPress installation can send mail (test via **Tools → Email Test** or your SMTP plugin's test function).
