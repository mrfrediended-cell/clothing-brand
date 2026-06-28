# AURA | Premium Clothing Brand

AURA is a high-end luxury e-commerce application built with **Laravel**. It features a modern, sleek aesthetic with dark glassmorphism and gold accents. The platform includes a fully dynamic product catalog, a secure administrative dashboard, and a seamless checkout experience.

## 🌟 Key Features

### 1. Storefront (Frontend)
- **Premium Aesthetic**: Custom UI/UX built from scratch utilizing CSS variables (`var(--color-gold)`) and modern typography.
- **Dynamic Hero Section**: The main headline, subtitle, and background images are fetched dynamically from the database.
- **Featured Collection**: A grid of dynamic products loaded directly from the database.
- **Quick Wallet Checkout**: A bug-free, animated modal that simulates premium payment processing (PayPal, Credit/Debit) right on the homepage.
- **Dark/Light Mode**: Smooth theme toggling saved via LocalStorage.

### 2. Admin Dashboard (Backend)
- **Secure Authentication**: Built on top of Laravel Breeze with strict middleware protecting the `/admin` routes.
- **User Management System**: Admins can view registered users and instantly **Ban/Unban** them. Banned users are securely logged out and prevented from re-entering.
- **Product Management**: Full CRUD capabilities for the store's inventory. Includes a secure image upload system that automatically routes photos to the public directory.
- **Frontend Customization**: Admins can update the homepage's Hero Section text and imagery without touching any code.

## 🛠️ Technology Stack
- **Framework**: Laravel 11.x
- **Language**: PHP 8.2+
- **Database**: MySQL (via XAMPP)
- **Frontend**: Blade Templating, Vanilla CSS3, Vanilla ES6 JavaScript
- **Local Server**: Apache (via XAMPP)

## 🚀 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/mrfrediended-cell/clothing-brand.git
   ```

2. **Install Composer Dependencies:**
   ```bash
   composer install
   ```

3. **Environment Setup:**
   Copy the `.env.example` file and rename it to `.env`. Update your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=clothing_brand
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Run Migrations & Seeders:**
   This will build the database tables and populate the default products and admin user.
   ```bash
   php artisan migrate --seed
   ```

6. **Serve the Application:**
   If you aren't using XAMPP Apache directly, you can run:
   ```bash
   php artisan serve
   ```

## 🔒 Security Implementations
- **Mass Assignment Protection**: All models use `$fillable` arrays.
- **Session Invalidation**: When an admin bans a user, a global middleware `EnsureUserIsNotBanned` intercepts any active sessions and logs them out instantly.
- **Route Protection**: Admin routes are shielded by an `IsAdmin` middleware.

---
*Built to redefine luxury web experiences.*
