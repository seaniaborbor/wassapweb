# Heritage CMS - Complete Organization Management System

A professional, production-ready Content Management System built for NGOs, non-profits, and organizations in Liberia and beyond.

---

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Default Credentials](#default-credentials)
- [Project Structure](#project-structure)
- [Modules](#modules)
- [API Routes](#api-routes)
- [Theme Customization](#theme-customization)
- [Security Features](#security-features)
- [Backup & Maintenance](#backup--maintenance)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)
- [Support](#support)

---

## Overview

**Heritage CMS** is a comprehensive, all-in-one management system designed specifically for organizations to manage their operations, members, donations, content, and communications efficiently. Built with the "Humanitarian Archive" design theme, it combines vintage elegance with modern functionality.

### Why Heritage CMS?

- 🎯 **Purpose-built for NGOs** – Designed with the Liberian and African context in mind
- 💰 **Affordable** – Complete solution at only $100/year
- 📱 **Responsive** – Works perfectly on all devices
- 🔒 **Secure** – Enterprise-grade security features
- 🎨 **Beautiful** – Professional heritage/vintage design
- 🚀 **Ready to Go** – Fully configured and production-ready

---

## Features

### Core Features

| Module | Description |
|--------|-------------|
| 🔐 **Authentication** | Secure login, registration, password reset with role-based access |
| 📊 **Dashboard** | Real-time analytics, statistics, charts, and activity feeds |
| 📝 **Content Management** | Blog posts, categories, tags with SEO optimization |
| 👥 **Member Management** | Full member profiles, status tracking, bulk actions, CSV export |
| 💰 **Donation Management** | Record, verify, track donations with multiple payment methods |
| 📧 **Newsletter System** | Subscriber management, bulk email sending, CSV import/export |
| 📄 **Document Management** | File upload, categorization, download tracking |
| 🖼️ **Gallery** | Image upload, categories, bulk upload, reordering |
| 👨‍💼 **Team Management** | Staff profiles with social media links |
| ❓ **FAQ Management** | Q&A with categories and drag-and-drop ordering |
| 📬 **Contact Management** | Incoming messages, replies, status tracking |
| 🔍 **SEO Management** | Meta tags, sitemap generation, robots.txt |
| 📋 **Audit Logs** | Complete activity tracking with search and export |
| 📈 **Analytics** | Page views, visitor statistics, device tracking |
| 🎨 **Theme Customization** | Colors, typography, layout, custom CSS/JS |
| 💾 **Backup Manager** | Database and full system backups |

### Public Website Features

- 🏠 **Home Page** – Dynamic carousel, impact statistics, latest news, events, gallery highlights
- ℹ️ **About Page** – Organization story, mission, vision, core values, focus areas
- 👥 **Team Page** – Leadership, board members, staff with social links
- 🖼️ **Gallery Page** – Image gallery with categories and lightbox viewer
- 📰 **News Page** – Article listing with categories, tags, and search
- 📅 **Events Page** – Upcoming events with calendar and registration
- 📬 **Contact Page** – Contact form with auto-reply
- 👤 **Membership Page** – Registration with membership plans
- 💰 **Donate Page** – Donation form with multiple payment methods
- 📄 **Documents Page** – Downloadable resources with categories
- ❓ **FAQ Page** – Searchable FAQ with categories
- 🔒 **Privacy & Terms** – Privacy policy and terms pages

---

## Technology Stack

### Backend
- **Framework:** CodeIgniter 4.7.3
- **PHP Version:** 8.2+
- **Database:** MySQL 5.7+
- **Libraries:**
  - CodeIgniter Email Library
  - File Upload Library
  - Session Management

### Frontend
- **CSS Framework:** Bootstrap 5.3
- **Icons:** Bootstrap Icons 1.11
- **JavaScript Libraries:**
  - jQuery 3.7.0
  - DataTables 1.13.4
  - Chart.js
  - AOS (Animate On Scroll)
  - Owl Carousel 2.3.4
  - CKEditor 5
  - Toastr Notifications

### Design System
- **Theme:** "Humanitarian Archive" – Vintage/Heritage Design
- **Color Palette:**
  - Navy: `#223A5E`
  - Gold: `#C2A878`
  - Parchment: `#F7F3EA`
  - Cream: `#FAF8F2`
  - Earth: `#8B6A4D`
  - Forest: `#335C4B`
- **Typography:**
  - Headings: Cormorant Garamond
  - Body: Inter
  - Stats: Libre Baskerville
  - Captions: Source Sans Pro

---

## System Requirements

### Minimum Requirements
- PHP 8.2 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- 256MB RAM (recommended: 512MB+)
- 100MB disk space (recommended: 500MB+)

### PHP Extensions Required
- `intl`
- `mbstring`
- `curl`
- `json`
- `fileinfo`
- `gd` (for image processing)
- `mysqli` or `pdo_mysql`
- `zip`
- `openssl`

### Recommended Hosting
- Any standard web hosting with PHP and MySQL
- VPS or dedicated server for larger organizations

---

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/heritage-cms.git
cd heritage-cms
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the example environment file and configure it:

```bash
cp env .env
```

Edit `.env` with your database credentials and settings:

```env
# Database
database.default.hostname = localhost
database.default.database = heritage_cms
database.default.username = root
database.default.password = your_password
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306

# Site Settings
app.baseURL = 'https://yourdomain.com/'
```

### 4. Create Database

```sql
CREATE DATABASE heritage_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run Migrations

```bash
php spark migrate
```

### 6. Run Seeders

```bash
php spark db:seed DatabaseSeeder
```

### 7. Set Permissions

```bash
chmod -R 755 writable/
chmod -R 755 public/assets/uploads/
```

### 8. Start Development Server

```bash
php spark serve
```

The application will be available at `http://localhost:8080`

---

## Configuration

### Base Configuration

**File:** `app/Config/App.php`

```php
public $baseURL = 'https://yourdomain.com/';
public $indexPage = '';
public $timezone = 'Africa/Monrovia';
```

### Database Configuration

**File:** `.env` or `app/Config/Database.php`

```php
public $default = [
    'DSN'      => '',
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'heritage_cms',
    'DBDriver' => 'MySQLi',
    'DBPrefix' => '',
    'pConnect' => false,
    'DBDebug'  => (ENVIRONMENT !== 'production'),
];
```

### Email Configuration

**File:** `app/Config/Email.php`

```php
public $fromEmail = 'noreply@yourdomain.com';
public $fromName = 'Heritage CMS';
public $protocol = 'smtp';
public $SMTPHost = 'smtp.yourhost.com';
public $SMTPPort = 587;
public $SMTPUser = 'your-email@domain.com';
public $SMTPPass = 'your-password';
public $SMTPCrypto = 'tls';
```

---

## Database Setup

### Migration Commands

```bash
# Run all migrations
php spark migrate

# Rollback last migration
php spark migrate:rollback

# Refresh all migrations
php spark migrate:refresh
```

### Seeder Commands

```bash
# Run all seeders
php spark db:seed DatabaseSeeder

# Run specific seeder
php spark db:seed RoleSeeder
php spark db:seed SuperAdminSeeder
```

---

## Default Credentials

### Super Admin Account

| Field | Value |
|-------|-------|
| **Email** | `admin@example.com` |
| **Password** | `Admin@123456` |

### Admin Dashboard

URL: `http://localhost:8080/admin/login`

**Important:** Change these credentials immediately after installation!

---

## Project Structure

```
heritage-cms/
├── app/
│   ├── Config/           # Configuration files
│   ├── Controllers/      # All controllers
│   │   ├── Admin/        # Admin controllers
│   │   ├── Auth/         # Authentication controllers
│   │   └── Public/       # Public website controllers
│   ├── Database/
│   │   ├── Migrations/   # Database migrations
│   │   └── Seeds/        # Database seeders
│   ├── Filters/          # Security filters
│   ├── Helpers/          # Helper functions
│   ├── Language/         # Language files
│   ├── Libraries/        # Custom libraries
│   ├── Models/           # Database models
│   └── Views/
│       ├── admin/        # Admin views
│       │   ├── layouts/  # Admin layouts
│       │   └── [modules]/
│       ├── auth/         # Authentication views
│       └── public/       # Public website views
│           ├── layouts/  # Public layouts
│           └── [pages]/
├── public/
│   └── assets/
│       ├── css/          # Compiled CSS
│       ├── js/           # JavaScript files
│       ├── images/       # Image assets
│       └── uploads/      # User uploads
├── writable/             # Writable files
│   ├── backups/          # Database backups
│   ├── logs/             # Error logs
│   └── session/          # Session files
├── .env                  # Environment configuration
├── composer.json         # PHP dependencies
└── spark                 # CodeIgniter CLI tool
```

---

## Modules

### 1. Authentication
- Login/Logout
- Password Reset
- Remember Me
- Session Management

### 2. User Management
- Create/Edit/Delete Users
- Role Assignment
- Status Management
- Profile Management

### 3. Content Management
- Blog Posts (CRUD)
- Categories (Hierarchical)
- Tags (Flexible tagging)
- SEO Metadata
- Featured Images

### 4. Member Management
- Full Member Profiles
- Status Tracking
- Bulk Actions
- CSV Import/Export
- Email Communication

### 5. Donation Management
- Record Donations
- Verification Workflow
- Multiple Payment Methods
- Transaction Tracking
- Export Reports

### 6. Newsletter System
- Subscriber Management
- Bulk Email Sending
- CSV Import/Export
- Test Mode

### 7. Team Management
- Staff Profiles
- Social Media Links
- Drag-and-Drop Ordering

### 8. Gallery Management
- Image Upload
- Bulk Upload
- Category Organization
- Lightbox Viewer

### 9. Events Management
- Event Creation
- Calendar View
- Registration

### 10. FAQ Management
- Q&A with Categories
- Drag-and-Drop Ordering

### 11. Document Management
- File Upload (PDF, Word, Excel, PPT, Images, Zip)
- Download Tracking
- Category Organization

### 12. Audit Logs
- Activity Tracking
- Search & Filter
- Export Logs

### 13. Analytics
- Visitor Statistics
- Device Tracking
- Page Views
- Bounce Rate

### 14. Theme Customization
- Colors
- Typography
- Layout
- Custom CSS/JS

### 15. Backup Manager
- Database Backup
- Full System Backup
- Backup Restore
- Automated Cleanup

---

## API Routes

### Public Routes

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/` | Home page |
| GET | `/about` | About page |
| GET | `/team` | Team page |
| GET | `/gallery` | Gallery page |
| GET | `/news` | News listing |
| GET | `/news/(:segment)` | Single news |
| GET | `/events` | Events listing |
| GET | `/contact` | Contact page |
| POST | `/contact/send` | Send contact form |
| GET | `/membership` | Membership page |
| POST | `/membership/register` | Register membership |
| GET | `/donate` | Donation page |
| POST | `/donate/submit` | Submit donation |

### Admin Routes

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/admin/dashboard` | Admin dashboard |
| GET | `/admin/posts` | Manage posts |
| GET | `/admin/members` | Manage members |
| GET | `/admin/donations` | Manage donations |
| GET | `/admin/users` | Manage users |
| GET | `/admin/settings` | Website settings |
| GET | `/admin/backup` | Backup manager |

### Authentication Routes

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/login` | Login page |
| POST | `/login/authenticate` | Authenticate user |
| GET | `/logout` | Logout |
| GET | `/forgot-password` | Forgot password |
| POST | `/forgot-password/send` | Send reset link |
| GET | `/reset-password/(:any)` | Reset password |

---

## Theme Customization

### Color Variables

**File:** `public/assets/css/public-theme.css`

```css
:root {
    --paper: #F7F3EA;
    --cream: #FAF8F2;
    --ink: #1F1F1F;
    --navy: #223A5E;
    --forest: #335C4B;
    --earth: #8B6A4D;
    --gold: #C2A878;
    --terracotta: #B45E3C;
    --olive: #66734D;
}
```

### Font Configuration

**File:** `app/Views/public/layouts/main.php`

```html
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
```

### Custom CSS/JS

Add custom CSS at:
- `public/assets/css/custom.css`
- Or use the theme settings panel in admin

---

## Security Features

### Implemented Security

1. ✅ **CSRF Protection** – All forms protected
2. ✅ **XSS Filtering** – Input sanitization
3. ✅ **SQL Injection Prevention** – Query binding
4. ✅ **Session Security** – Secure session handling
5. ✅ **Password Hashing** – bcrypt encryption
6. ✅ **Role-Based Access Control** – Granular permissions
7. ✅ **SSL/HTTPS Ready** – Force HTTPS option
8. ✅ **Audit Logging** – All actions tracked
9. ✅ **Backup System** – Regular backups
10. ✅ **Input Validation** – Server-side validation

### Recommended Security Practices

1. Change default admin credentials immediately
2. Enable HTTPS/SSL
3. Set appropriate file permissions
4. Use strong passwords
5. Keep software updated
6. Regular security audits
7. Enable logging

---

## Backup & Maintenance

### Database Backup

```bash
# Manual backup via CLI
php spark backup:database

# Or via MySQL
mysqldump -u root -p heritage_cms > backup.sql
```

### File Backup

```bash
# Backup entire application
tar -czf heritage-cms-backup.tar.gz /path/to/heritage-cms
```

### Scheduled Backups (Cron)

```bash
# Daily backup at 2:00 AM
0 2 * * * php /path/to/heritage-cms/spark backup:database
```

### Maintenance Commands

```bash
# Clear cache
php spark cache:clear

# Clear logs
php spark logs:clear

# Optimize database
php spark db:optimize

# Run migrations
php spark migrate
```

---

## Troubleshooting

### Common Issues

#### 1. 500 Internal Server Error
- Check file permissions (`chmod -R 755 writable/`)
- Check PHP error logs
- Verify `.env` configuration

#### 2. Database Connection Error
- Verify database credentials in `.env`
- Check if database exists
- Ensure MySQL service is running

#### 3. 404 Page Not Found
- Check routes configuration
- Verify controller and view files exist
- Ensure baseURL is correct

#### 4. Session Issues
- Check `writable/session/` permissions
- Clear session files
- Verify session configuration

#### 5. Image Upload Issues
- Check `public/assets/uploads/` permissions
- Verify file size limits
- Check allowed file types

### Debug Mode

Enable debug mode in `.env`:

```env
CI_ENVIRONMENT = development
```

Check logs at:
```
writable/logs/log-YYYY-MM-DD.log
```

---

## Contributing

### Development Setup

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests
5. Submit a pull request

### Coding Standards

- Follow PSR-12 coding standards
- Use meaningful variable names
- Add PHPDoc comments
- Write clean, readable code
- Add comments for complex logic

### Reporting Issues

When reporting issues, please include:
- PHP version
- Database version
- Error messages
- Steps to reproduce
- Expected vs actual behavior

---

## License

Heritage CMS is **proprietary software**.

**Copyright © 2026 Classic Concept Design**

All rights reserved. Unauthorized copying, distribution, modification, or commercial use of this software is strictly prohibited without prior written permission from the copyright holder.

For licensing inquiries, contact: **tarnueatatalx@gmail.com**

---

## Support

### Contact Information

- **Developer:** Classic Concept Design
- **Phone:** 0775 577 736
- **Email:** tarnueatatalx@gmail.com
- **Location:** Monrovia, Liberia

### Support Hours
- Monday – Friday: 8:00 AM – 6:00 PM
- Saturday: 9:00 AM – 2:00 PM
- Sunday: Closed

### Available Support
- 📞 Phone Support
- 📧 Email Support
- 💬 WhatsApp Support
- 📱 Remote Assistance

---

## Changelog

### Version 1.0.0 (July 2026)
- Initial release
- Complete CMS functionality
- Heritage theme design
- All 22 modules implemented
- Public website pages
- Admin dashboard
- Security features
- Backup system

---

## Acknowledgements

- **CodeIgniter 4** – PHP Framework
- **Bootstrap 5** – CSS Framework
- **All Contributors** – Who made this project possible

---

## Visit Us Online

🌐 **Website:** [Coming Soon]  
📧 **Email:** tarnueatatalx@gmail.com  
📞 **Phone:** 0775 577 736  

---

**Built with ❤️ in Monrovia, Liberia**

---

*"Empowering Organizations Across Liberia"*