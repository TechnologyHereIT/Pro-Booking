<div align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <br>
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white" alt="jQuery">
</div>

<h1 align="center">🏢 Pro Booking — Smart Office & Staff Booking Platform</h1>

<p align="center">
  <strong>A comprehensive Laravel-based platform for booking fully-equipped offices and professional staff on demand.</strong>
  <br>
  Streamline your workspace management with real-time availability, dynamic pricing, and multi-role dashboards.
</p>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Key Features](#-key-features)
- [Screenshots](#-screenshots)
- [Tech Stack](#-tech-stack)
- [System Architecture](#-system-architecture)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Roles & Permissions](#-roles--permissions)
- [User Guides](#-user-guides)
  - [For Admin](#for-admin)
  - [For Companies](#for-companies)
  - [For Staff Members](#for-staff-members)
- [Translation System](#-translation-system)
- [API Endpoints](#-api-endpoints)
- [Database Schema](#-database-schema)
- [Contributing](#-contributing)
- [License](#-license)

---

## 📖 Overview

**Pro Booking** is a fully-featured booking management system built with Laravel. It allows companies and individuals to:

- **Search & book** offices in **15+ cities** across Saudi Arabia
- **Hire professional staff** (receptionists, executive assistants, IT support, etc.)
- **Add extra services** (meeting rooms, printing, hospitality, technical support)
- **Real-time availability** checking with conflict detection
- **Dynamic price calculation** with configurable tax and service fees

The system features **three distinct dashboards** — Admin, Company, and Staff — each with tailored tools and permissions.

---

## ✨ Key Features

### 🏢 Office Booking
- Browse offices by city with real images from storage
- View capacity, hourly & daily pricing
- Real-time availability check with overlap detection
- Drag-and-drop like selection UI

### 👥 Staff Management
- Hire approved professionals on-demand
- Staff availability calendar
- Automatic capacity validation (max staff per office)
- Price calculation per hour per staff member

### 🛠️ Extra Services
- 6+ configurable services (reception, printing, hospitality, IT support, etc.)
- Admin-managed CRUD with active/inactive toggle
- Services appear dynamically on the booking page
- Fixed or per-session pricing

### 🔐 Multi-Role System
| Role | Access |
|------|--------|
| **Admin** | Full system control: manage users, offices, bookings, contracts, finance, services, settings |
| **Company** | Dashboard, booking management, company settings, wallet/finance |
| **Staff** | Personal dashboard, task list, schedule, financial reports |

### 💰 Smart Pricing Engine
- Office price: per hour × duration
- Staff price: per hour × duration per staff member
- Service fee: configurable percentage (default 5%)
- Tax: configurable percentage (default 15%)
- All calculated client-side and server-side for security

### 📊 Admin Dashboard
- Overview statistics (total bookings, users, revenue)
- User management (approve/reject/interview)
- Office management (CRUD with image upload)
- Booking management (status updates, reviews)
- Contract management (create, send, approve, download PDF)
- Finance tracking (transactions, staff salary payments)
- System settings (app name, colors, tax rates, theme)
- **Service management** (add/edit/delete/toggle services)
- **Staff management** (view staff, review unpaid hours, pay salaries)

### 🏢 Company Dashboard
- Overview statistics (bookings, contracts, revenue)
- Booking management (create, view, cancel)
- Company settings (profile, contact info, commercial registration)
- Wallet management (add funds, view transactions)
- Finance reports (income, expenses, net balance)
- Contract management (view active contracts)

### 👨‍💼 Staff Dashboard
- Personal statistics (bookings, working hours, earnings)
- Task management (view assigned bookings)
- Schedule view (calendar view of bookings)
- Financial reports (earnings, salary payments)
- Staff settings (profile, password change)

### 📱 Responsive Design
- Built with **Tailwind CSS** for mobile-first responsive UI
- RTL support for Arabic language
- Dark/light theme toggle
- Customizable primary color and sidebar style

### 🌍 Multi-Language Support
- **Bilingual system**: Arabic (RTL) and English (LTR)
- Laravel localization with JSON translation files
- Automatic language switching
- All dashboard pages fully translated
- Translation files: `resources/lang/ar.json` and `resources/lang/en.json`

### 💳 Wallet & Finance System
- **Company Wallet**: Add funds, view transaction history, manage balance
- **Staff Wallet**: Track earnings, view salary payments, financial reports
- **Payment Integration**: Support for Moyasar payment gateway and bank transfers
- **Transaction Logging**: Complete audit trail for all financial transactions

---

## 📸 Screenshots

> *(Add your screenshots here)*

| Home Page | Booking Page | Admin Dashboard |
|-----------|--------------|-----------------|
| Modern hero with stats | 5-step booking form | Analytics & controls |

---

## 🛠️ Tech Stack

| Technology | Purpose |
|------------|---------|
| **Laravel 12** | PHP framework (MVC architecture) |
| **MySQL** | Database |
| **Tailwind CSS** | Utility-first CSS framework |
| **Font Awesome 4** | Icon library |
| **jQuery** | DOM manipulation & AJAX |
| **Google Fonts (Cairo)** | Arabic-optimized typography |
| **Jetstream** | Authentication scaffolding |

---

## 🏗️ System Architecture

```
Pro_Booking/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # Admin panel controllers
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── OfficeController.php
│   │   │   │   ├── BookingController.php
│   │   │   │   ├── ContractController.php
│   │   │   │   ├── FinanceController.php
│   │   │   │   └── ServiceController.php    ← NEW
│   │   │   ├── Api/
│   │   │   │   └── BookingController.php    # REST API endpoints
│   │   │   ├── DashboardController.php       # Company & Staff dashboards
│   │   │   └── HomeController.php            # Public pages
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/
│   │       ├── StoreOfficeRequest.php
│   │       └── UpdateBookingStatusRequest.php
│   ├── Models/
│   │   ├── Booking.php
│   │   ├── City.php
│   │   ├── Office.php
│   │   ├── Service.php            ← Service model
│   │   ├── User.php
│   │   ├── Package.php
│   │   └── Setting.php
│   └── Policies/
│       └── BookingPolicy.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php          # Public layout
│   │   ├── admin.blade.php        # Admin layout
│   │   └── staff.blade.php        # Staff layout
│   ├── home.blade.php             # Homepage (modern design)
│   ├── home/
│   │   ├── booking.blade.php      # Booking form
│   │   └── index.blade.php
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   └── dashboard/
│       ├── admin.blade.php
│       ├── bookings.blade.php
│       ├── offices.blade.php
│       ├── users.blade.php
│       ├── staff.blade.php
│       ├── contracts.blade.php
│       ├── finance.blade.php
│       ├── services.blade.php     ← NEW (Service management)
│       └── ...
├── routes/
│   ├── web.php                    # Web routes
│   └── api.php                    # API routes
└── public/
    └── storage/                   # Uploaded images
```

---

## 🚀 Installation

### Prerequisites
- PHP ≥ 8.1
- Composer
- MySQL ≥ 5.7
- Node.js & NPM (optional, for custom assets)

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/your-username/pro-booking.git
cd pro-booking

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=BookSys
DB_USERNAME=root
DB_PASSWORD=your_password

# 5. Generate application key
php artisan key:generate

# 6. Run migrations (creates all tables)
php artisan migrate

# 7. Create storage symlink (for uploaded images)
php artisan storage:link

# 8. Seed default data (optional)
php artisan db:seed --class=SettingSeeder  # System settings
php artisan db:seed --class=CitySeeder     # Saudi cities
# OR manually add:
# - Cities (15 Saudi cities)
# - Services (6 services via add_services.php script)

# 9. Start development server
php artisan serve --host=0.0.0.0 --port=8000
```

---

## ⚙️ Configuration

### System Settings (Admin Panel → Settings)
| Setting | Key | Default | Description |
|---------|-----|---------|-------------|
| App Name | `app_name` | Pro Booking | Brand name shown site-wide |
| Primary Color | `primary_color` | indigo | Theme color (indigo/blue/purple/etc.) |
| Theme Mode | `theme_mode` | light | light/dark mode |
| Service Fee | `service_fee_percent` | 5 | Percentage added to subtotal |
| Tax Rate | `tax_percent` | 15 | VAT or sales tax percentage |
| Min Booking | `min_booking_hours` | 1 | Minimum hours per booking |
| Max Booking | `max_booking_hours` | 12 | Maximum hours per booking |

---

## 👥 Roles & Permissions

### Admin
- Full CRUD on all entities
- User approval workflow (approve/reject/interview)
- System configuration
- Financial oversight
- Staff salary management
- Service management
- Office management

### Company
- Book offices and staff
- View booking history
- Company profile & settings
- Wallet & financial reports
- Contract management
- Add funds to wallet

### Staff
- View assigned tasks & schedule
- Personal dashboard
- Financial data (salary, wallet)
- Update profile settings
- View earnings and payments

---

## 📘 User Guides

### For Admin

**1. Manage Services** (`/dashboard/services`)
- **Add**: Click "إضافة خدمة" → fill name, description, price, price type, icon → Save
- **Edit**: Click edit icon on any service row → modify fields → Save
- **Delete**: Click delete icon → confirm → service removed
- **Toggle**: Click the active/inactive badge to enable/disable a service

**2. Manage Offices** (`/dashboard/offices`)
- Add offices with images, capacity, pricing (per hour & per day)
- Link offices to cities

**3. Manage Bookings** (`/dashboard/bookings`)
- View all bookings with status filters
- Update status (pending → confirmed → completed/cancelled)
- Review completed bookings

**4. System Settings** (`/dashboard/settings`)
- Configure app name, theme, colors
- Set tax and service fee percentages
- Adjust booking duration limits

### For Companies
1. **Register** as a Company account
2. Wait for **Admin approval**
3. **Log in** and access the Company Dashboard
4. Click **"حجز جديد"** to start a booking
5. Select **city → date/time → duration**
6. Choose an **office** from available options
7. Select **staff members** (optional)
8. Add **extra services** (optional)
9. Confirm contact details → **Submit booking**
10. Track booking status in **"سجل الحجوزات"**
11. **Manage Wallet**: Add funds via payment gateway or bank transfer
12. **View Finance**: Check income, expenses, and net balance
13. **Update Settings**: Edit company profile, contact info, and commercial registration

### For Staff Members
1. **Register** as a Staff account
2. Wait for **Admin approval** and interview
3. Log in to view the **Staff Dashboard**
4. Check **"مهامي"** for assigned tasks
5. View **"الجدول الزمني"** for your schedule
6. Track **financial data** in محفظتي section
7. **View Earnings**: Check monthly earnings, working hours, and salary payments
8. **Update Settings**: Edit profile, change password, update contact information

---

## � Translation System

The system uses Laravel's localization with JSON files for easy multi-language support.

### Translation Files
- **Arabic**: `resources/lang/ar.json`
- **English**: `resources/lang/en.json`

### Adding New Translation Keys

1. **Add to both files**: Always add the same key to both `ar.json` and `en.json`
2. **Use in Blade templates**: Use the `__('key')` helper function
   ```blade
   <h1>{{ __('company_finance_page') }}</h1>
   ```
3. **Use in JavaScript**: Use the `__('key')` helper in script tags
   ```javascript
   const title = '{{ __('company_finance_page') }}';
   ```

### Translation Key Naming Convention
- Use snake_case for keys: `company_finance_page`, `total_completed_bookings`
- Group related keys with prefixes: `company_`, `staff_`, `admin_`
- Be descriptive: `pending_approval_message` instead of `message1`

### Currently Translated Pages
- All dashboard pages (Admin, Company, Staff)
- Company finance and settings pages
- Staff finance, schedule, tasks, and settings pages
- Wallet pages for both Company and Staff
- AJAX modal for staff salary review

---

## �� API Endpoints

All API routes are prefixed with `/api/booking/`:

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/booking/services` | Get all active services |
| `GET` | `/api/booking/cities` | Get all active cities |
| `GET` | `/api/booking/offices/{cityId}` | Get offices by city (with availability) |
| `GET` | `/api/booking/staff/{cityId}` | Get available staff by city (with date filter) |
| `POST` | `/api/booking/calculate-price` | Calculate total price server-side |
| `POST` | `/api/booking/check-availability` | Check if office/staff is available |
| `POST` | `/api/booking/store` | Create a new booking (rate-limited: 10/min) |

**Example Response (`GET /api/booking/services`):**
```json
[
  {
    "id": 1,
    "name": "استقبال زوار",
    "description": "خدمة استقبال الزوار والعملاء باحترافية",
    "price": "200.00",
    "price_type": "per_hour",
    "icon": "handshake-o"
  }
]
```

---

## 🗄️ Database Schema

### Key Tables

**`offices`**
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| city_id | bigint | FK → cities.id |
| name | varchar | Office name |
| capacity | int | Max staff capacity |
| price_per_hour | decimal | Hourly rate |
| price_per_day | decimal | Daily rate |
| image | varchar | Image path (storage/offices/) |
| is_active | boolean | Availability status |

**`services`**
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | varchar | Service name |
| description | text | Service description |
| price | decimal | Service price |
| price_type | varchar | per_hour / per_day / fixed |
| icon | varchar | FontAwesome icon name |
| is_active | boolean | Active status |

**`bookings`**
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| office_id | bigint | FK → offices.id |
| user_id | bigint | FK → users.id (nullable for guests) |
| start_at | datetime | Booking start time |
| duration_hours | int | Duration in hours |
| total_price | decimal | Calculated total |
| status | enum | pending/confirmed/completed/cancelled |

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Coding Standards
- Follow [PSR-12](https://www.php-fig.org/psr/psr-12/) coding standards
- Use Laravel conventions for controllers, models, and routes
- Write RTL-compatible HTML for Arabic support
- Use Tailwind utility classes over custom CSS where possible

---

## 📄 License

This project is proprietary software. All rights reserved.

---

<div align="center">
  <p>Built with ❤️ using Laravel</p>
  <p>
    <a href="http://127.0.0.1:8000/">🌐 Live Demo</a>
  </p>
</div>