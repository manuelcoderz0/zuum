<p align="center">
  <img src="assets/images/logo_icon/logo.svg" width="200" alt="Zuum Logo">
</p>

# Zuum - Web Hosting Control Panel

Zuum is a comprehensive web hosting control panel built with [Laravel](https://laravel.com). It provides a unified platform for managing hosting services, domains, billing, and customer accounts through a single interface.

## Features

### Hosting Server Integration
- **cPanel** - Full integration with cPanel server management
- **DirectAdmin** - Manage DirectAdmin-based hosting accounts
- **Plesk** - Plesk server provisioning and management

### Domain Registrar Support
- **Namecheap** - Domain registration, transfer, and management
- **Namesilo** - Domain provisioning via Namesilo API
- **CoCCA** - EPP-based domain registration using the NetEpp protocol
- **Resell** (ResellerClub) - Wholesale domain reseller integration
- **ConnectWhmcs** - WHMCS Connect integration
- **Custom** - Pluggable custom registrar support

### Domain Management
- Domain search and availability checking
- Domain registration, transfer, and renewal
- WHOIS management
- Nameserver configuration
- Domain pricing management
- TLD import and management

### Billing & Payments
- Invoice generation and management
- Multi-gateway payment support (PayPal, Stripe, Coinbase, Binance, Flutterwave, and many more)
- Automated recurring billing
- Transaction history
- Deposit system

### Customer Management
- User registration and authentication
- Role-based access control (admin, staff, users)
- Customer dashboard
- Support ticket system
- Email notification system
- Login history and activity logs

### Admin Features
- Admin dashboard with analytics
- Product and service management
- Order management and provisioning
- Server group management
- Staff account management
- Cron job automation
- SEO management
- Language and localization (English, Spanish, Hindi)
- Frontend page editor
- System configuration

### Automation
- Automated service provisioning
- Cron-based task scheduling
- Email automation
- Domain renewal automation
- Invoice and payment reminders
- Suspension/termination automation

## Tech Stack

- **Backend:** PHP 8.x, Laravel
- **Frontend:** Svelte, JavaScript, Blade templates, Vite
- **Database:** MySQL/MariaDB
- **Build Tools:** Vite, pnpm
- **Packaging:** Composer (PHP), npm/pnpm (Node.js)

## Requirements

- PHP 8.1 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Composer
- Node.js & pnpm
- Apache/Nginx with mod_rewrite

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/manuelcoderz0/zuum.git
   cd zuum/core
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install Node.js dependencies:
   ```bash
   pnpm install
   ```

4. Environment setup:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Configure your database credentials in `.env`

6. Run migrations:
   ```bash
   php artisan migrate --seed
   ```

7. Build frontend assets:
   ```bash
   pnpm run build
   ```

8. Serve the application:
   ```bash
   php artisan serve
   ```

## License

Proprietary software. All rights reserved.