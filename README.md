# Glamour Parlour - Salon Management System

A comprehensive Parlour (Salon) Management Website built with **Laminas MVC Framework** (PHP 8.x) featuring a modular architecture, Bootstrap 5 frontend with dark/light mode, and a full-featured admin panel.

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?logo=php&logoColor=white)
![Laminas](https://img.shields.io/badge/Laminas-MVC-68B604?logo=laminas&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)

---

## ✨ Features

### Frontend
- **Responsive Design** - Mobile-first with Bootstrap 5.3
- **Dark/Light Mode** - Toggle theme with localStorage persistence
- **Services Catalog** - Browse by category with detailed pages
- **Gallery** - Filterable image gallery with lightbox
- **Testimonials** - Customer reviews with star ratings
- **Contact Form** - With validation and spam protection
- **Pricing Page** - Service packages and pricing tables
- **AOS Animations** - Smooth scroll-based animations

### Admin Panel
- **Dashboard** - Overview stats (customers, revenue, messages, services)
- **Service Management** - Full CRUD with categories and images
- **Category Management** - Organize services into categories
- **Customer Management** - Track customers, visits, and spending
- **Gallery Management** - Upload and manage portfolio images
- **Testimonial Management** - Approve and feature testimonials
- **Message Center** - View and manage contact form submissions
- **Site Settings** - Configure all website settings (name, contact, social, SEO, etc.)
- **Authentication** - Login, register, forgot/reset password

### Architecture
- **Modular Structure** - 3 independent modules (Application, Admin, Auth)
- **Repository Pattern** - Clean data access abstraction
- **Service Layer** - Business logic separation
- **Factory Pattern** - Laminas service manager integration
- **View Helpers** - Custom helpers (settings, etc.)

---

## 📋 Requirements

- **PHP** >= 8.0
- **MySQL** >= 5.7 / MariaDB >= 10.3
- **Composer** >= 2.0
- **Apache** with `mod_rewrite` enabled (XAMPP recommended)

---

## 🚀 Installation

### 1. Clone / Download

Place the project in your web server directory:
```bash
# For XAMPP
cd /Applications/XAMPP/xamppfiles/htdocs/Projects/zend/
# or on Windows: cd C:\xampp\htdocs\Projects\zend\

git clone <repository-url> prl
cd prl
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Create Database

Import the schema using MySQL:
```bash
mysql -u root < data/schema.sql
```

Or via phpMyAdmin:
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "Import"
3. Select `data/schema.sql`
4. Click "Go"

This creates the `parlour_db` database with all tables and sample data.

### 4. Configure Database

Copy the local config template:
```bash
cp config/autoload/local.php.dist config/autoload/local.php
```

Edit `config/autoload/local.php` if your database credentials differ from the defaults:
```php
return [
    'db' => [
        'hostname' => 'localhost',
        'database' => 'parlour_db',
        'username' => 'root',
        'password' => '',
    ],
];
```

### 5. Set Permissions

```bash
chmod -R 775 data/cache
chmod -R 775 public/uploads
```

### 6. Apache Configuration

Make sure `mod_rewrite` is enabled. The `.htaccess` file in `/public` handles URL rewriting.

For XAMPP, access the site at:
```
http://localhost/Projects/zend/prl/public/
```

Or set up a virtual host:
```apache
<VirtualHost *:80>
    ServerName parlour.local
    DocumentRoot "/path/to/prl/public"
    
    <Directory "/path/to/prl/public">
        DirectoryIndex index.php
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

---

## 🔑 Default Login

| Field    | Value              |
|----------|--------------------|
| Username | `admin`            |
| Email    | `admin@parlour.com`|
| Password | `admin123`         |
| Role     | `admin`            |

---

## 📁 Project Structure

```
prl/
├── config/
│   ├── application.config.php      # Module loading configuration
│   ├── container.php               # Service container bootstrap
│   └── autoload/
│       ├── global.php              # Global app config (DB, sessions, views)
│       ├── local.php               # Local overrides (gitignored)
│       └── local.php.dist          # Local config template
│
├── data/
│   ├── schema.sql                  # Complete database schema with sample data
│   └── cache/                      # Application cache directory
│
├── module/
│   ├── Application/                # Frontend module
│   │   ├── config/module.config.php
│   │   ├── src/
│   │   │   ├── Module.php
│   │   │   ├── Controller/         # IndexController, ServiceController, ContactController
│   │   │   ├── Entity/             # Category, Service, Testimonial, Gallery, etc.
│   │   │   ├── Form/               # ContactForm
│   │   │   ├── Repository/         # Data access layer
│   │   │   ├── Service/            # Business logic layer
│   │   │   └── View/Helper/        # Custom view helpers (SettingHelper)
│   │   └── view/
│   │       ├── layout/layout.phtml # Main frontend layout
│   │       ├── application/        # Frontend page views
│   │       └── error/              # 404 and error templates
│   │
│   ├── Admin/                      # Admin panel module
│   │   ├── config/module.config.php
│   │   ├── src/
│   │   │   ├── Module.php
│   │   │   ├── Controller/         # Dashboard, Service, Category, Customer, etc.
│   │   │   ├── Entity/             # Admin-specific entities
│   │   │   ├── Repository/         # Admin-specific data access
│   │   │   └── Service/            # Admin-specific business logic
│   │   └── view/
│   │       ├── layout/admin.phtml  # Admin panel layout with sidebar
│   │       └── admin/              # Admin page views (CRUD forms)
│   │
│   └── Auth/                       # Authentication module
│       ├── config/module.config.php
│       ├── src/
│       │   ├── Module.php
│       │   ├── Adapter/            # AuthAdapter for Laminas Authentication
│       │   ├── Controller/         # AuthController (login, register, etc.)
│       │   ├── Entity/             # User entity
│       │   ├── Form/               # LoginForm, RegisterForm
│       │   ├── Repository/         # UserRepository
│       │   └── Service/            # AuthService
│       └── view/
│           ├── layout/auth.phtml   # Auth pages layout
│           └── auth/auth/          # Login, register, forgot/reset password views
│
├── public/
│   ├── index.php                   # Application entry point
│   ├── .htaccess                   # URL rewriting rules
│   ├── css/style.css               # Complete custom stylesheet
│   ├── js/main.js                  # Frontend JavaScript utilities
│   └── uploads/                    # User uploaded files
│       ├── gallery/
│       ├── services/
│       ├── categories/
│       └── testimonials/
│
├── composer.json
├── .gitignore
└── README.md
```

---

## 🗄️ Database Tables

| Table              | Purpose                              |
|--------------------|--------------------------------------|
| `users`            | Admin/staff user accounts            |
| `categories`       | Service categories                   |
| `services`         | Individual services with pricing     |
| `customers`        | Customer records and history         |
| `testimonials`     | Customer reviews and ratings         |
| `gallery`          | Portfolio images                     |
| `contact_messages` | Contact form submissions             |
| `settings`         | Site-wide configuration key/values   |
| `sessions`         | User session storage                 |
| `password_resets`  | Password reset tokens                |

---

## 🛣️ Route Reference

### Frontend Routes
| Route Name | URL | Description |
|------------|-----|-------------|
| `home` | `/` | Homepage |
| `about` | `/about` | About page |
| `services` | `/services` | Services listing |
| `services/detail` | `/services/:slug` | Service detail page |
| `services/category` | `/services/category/:slug` | Services by category |
| `pricing` | `/pricing` | Pricing page |
| `gallery` | `/gallery` | Photo gallery |
| `testimonials` | `/testimonials` | Customer testimonials |
| `contact` | `/contact` | Contact form |

### Admin Routes
| Route Name | URL | Description |
|------------|-----|-------------|
| `admin` | `/admin` | Admin dashboard |
| `admin/services` | `/admin/services[/:action[/:id]]` | Manage services |
| `admin/categories` | `/admin/categories[/:action[/:id]]` | Manage categories |
| `admin/customers` | `/admin/customers[/:action[/:id]]` | Manage customers |
| `admin/gallery` | `/admin/gallery[/:action[/:id]]` | Manage gallery |
| `admin/testimonials` | `/admin/testimonials[/:action[/:id]]` | Manage testimonials |
| `admin/messages` | `/admin/messages[/:action[/:id]]` | Manage messages |
| `admin/settings` | `/admin/settings[/:action]` | Site settings |

### Auth Routes
| Route Name | URL | Description |
|------------|-----|-------------|
| `login` | `/login` | Login page |
| `logout` | `/logout` | Logout action |
| `register` | `/register` | Registration page |
| `forgot-password` | `/forgot-password` | Forgot password |
| `reset-password` | `/reset-password[/:token]` | Reset password |

---

## 🎨 Theme System

The application supports **light** and **dark** modes:

- Theme preference is stored in `localStorage`
- Toggle via the sun/moon icon in the navbar
- CSS custom properties handle all color transitions
- Both frontend and admin panel support theming
- Uses Bootstrap 5's `data-bs-theme` attribute

---

## 🔧 Development

### PHP Built-in Server
```bash
composer serve
# or
php -S 0.0.0.0:8080 -t public
```

### Adding a New Module
1. Create directory structure under `module/`
2. Add `Module.php` and `config/module.config.php`
3. Register in `config/application.config.php`
4. Add PSR-4 autoload entry in `composer.json`

---

## 📝 License

BSD-3-Clause

---

## 🙏 Credits

- [Laminas Framework](https://getlaminas.org/)
- [Bootstrap 5](https://getbootstrap.com/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [AOS - Animate On Scroll](https://michalsnik.github.io/aos/)
- [Google Fonts](https://fonts.google.com/)
