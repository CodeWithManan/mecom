<<<<<<< HEAD
# MeCom — Multi-Vendor E-Commerce Marketplace

MeCom is a multi-vendor e-commerce marketplace built with **Laravel 10**. It allows multiple vendors to register, manage their own products and orders, while admins oversee the entire platform — categories, brands, shipping, coupons, blog, and site settings — from a dedicated backend panel.

## ✨ Features

**Storefront (Frontend)**
- Product browsing with categories, sub-categories, and brands
- Shopping cart & checkout (via `hardevine/shoppingcart`)
- Stripe payment integration
- Wishlist and product comparison
- Product reviews & ratings
- Coupon codes
- Blog with categories and posts
- Sliders, banners, and SEO metadata per page
- Shipping by division / state / district

**Vendor Panel**
- Vendor product management (add/edit/delete own products, multiple images)
- Vendor order management

**Admin Panel**
- Role & permission management (via `spatie/laravel-permission`)
- Category, sub-category, and brand management
- Order management and reports
- Coupon management
- Blog management
- Shipping area (division/state/district) management
- Site settings management
- Active user tracking
- Returns management

**Auth**
- Laravel Breeze-based authentication (login, registration, email verification, password reset)

## 🛠️ Tech Stack

- **Backend:** Laravel 10 (PHP 8.1+)
- **Auth:** Laravel Breeze, Laravel Sanctum
- **Roles & Permissions:** Spatie Laravel Permission
- **Payments:** Stripe (`stripe/stripe-php`)
- **Cart:** `hardevine/shoppingcart`
- **PDF generation:** `barryvdh/laravel-dompdf`
- **Image handling:** Intervention Image
- **Frontend build:** Vite, Tailwind CSS, Alpine.js
- **Database:** MySQL

## 🚀 Getting Started

### Prerequisites

- PHP >= 8.1
- Composer
- MySQL
- Node.js & npm

### Installation

```bash
# Clone the repository
git clone https://github.com/yourusername/mecom.git
cd mecom

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Copy the environment file and generate an app key
cp .env.example .env
php artisan key:generate

# Configure your database and Stripe keys in .env, then run migrations
php artisan migrate --seed

# Link storage for uploaded images
php artisan storage:link

# Build frontend assets
npm run build
# (or, during development)
npm run dev

# Start the development server
php artisan serve
```

The app will be available at `http://127.0.0.1:8000`.

## 🔐 Environment Variables

Key variables to configure in your `.env` file:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mecom
DB_USERNAME=root
DB_PASSWORD=

STRIPE_KEY=
STRIPE_SECRET=

MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
```

## 📁 Project Structure

```
mecom/
├── app/
│   ├── Http/Controllers/
│   │   ├── Backend/       # Admin panel controllers (categories, orders, coupons, etc.)
│   │   ├── Frontend/      # Storefront controllers (cart, index)
│   │   ├── User/          # Customer account controllers (wishlist, reviews, Stripe)
│   │   └── Auth/          # Authentication controllers
│   └── Models/            # Eloquent models (Products, Orders, Category, etc.)
├── database/
│   ├── migrations/        # Database schema
│   └── seeders/           # Seed data
├── resources/views/       # Blade templates
├── routes/                # web.php, api.php, auth.php
└── public/                # Public assets, uploads, admin/frontend theme assets
```

## 🤝 Contributing

Contributions are welcome. Fork the repo, create a feature branch, and open a pull request. For larger changes, please open an issue first to discuss what you'd like to change.

## 📄 License

This project is open-sourced software.
=======
# mecom
Multi-vendor e-commerce platform built with Laravel — supports vendor registration, product management, orders, and a unified marketplace for buyers and sellers.
>>>>>>> 7e96e975df3d64b3c3fdb74c770e18d2f4ee0865
