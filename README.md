# Bahan Chemical Management System - Laravel Backend

Sistem manajemen bahan kimia berbasis Laravel 11 dengan interface web admin dan API untuk aplikasi mobile Flutter.

## 🚀 Fitur Utama

### 🔐 Authentication & Authorization
- **Multi-role system**: Admin dan User
- **Laravel Sanctum**: Token-based authentication untuk API
- **Session-based auth**: Untuk web admin panel
- **Permission-based access**: Admin dapat mengelola semua data, User hanya data sendiri

### 🧪 Material Management
- **CRUD Operations**: Create, Read, Update, Delete materials
- **Advanced Filtering**: Search, filter by department, expiry status
- **Expiry Tracking**: Automatic detection untuk expired dan expiring soon materials
- **QR Code Generation**: Generate QR code untuk setiap material
- **Long Polling**: Real-time updates tanpa WebSocket

### 👥 User Management (Admin Only)
- **User CRUD**: Complete user management interface
- **Role Management**: Assign admin/user roles
- **Material Ownership**: Track materials created by each user
- **Activity Monitoring**: View user activity dan material statistics

### 📧 Email Notifications
- **Automated Alerts**: Daily notifications untuk expired materials
- **Manual Triggers**: Admin dapat kirim notifications on-demand
- **Personalized**: Different notifications untuk admin dan material owners
- **Beautiful Templates**: HTML email templates dengan styling

### 📊 Dashboard & Analytics
- **Real-time Statistics**: Materials, users, expiry status
- **Department Analytics**: Materials distribution by department
- **Recent Activity**: Latest materials dan user activities
- **Quick Actions**: Fast access ke common tasks

### 📱 Mobile API
- **RESTful API**: Complete API untuk Flutter mobile app
- **JSON Responses**: Structured dan consistent responses
- **Error Handling**: Proper error messages dan status codes
- **Rate Limiting**: Built-in protection against abuse

## 🏗️ Teknologi Stack

- **Framework**: Laravel 11
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum
- **Queue**: Database queue driver
- **Mail**: SMTP mail driver
- **Cache**: File cache driver
- **Storage**: Local file storage
- **Frontend**: Blade Templates + Tailwind CSS
- **Icons**: Font Awesome

## 📋 Requirements

- PHP 8.2 atau lebih tinggi
- Composer
- MySQL 8.0 atau MariaDB 10.4
- Node.js 18+ (untuk asset compilation)
- Web server (Apache/Nginx)

## 🛠️ Installation

### 1. Clone Repository
```bash
git clone <repository-url>
cd bahan-chemical-backend
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
```bash
cp .env.example .env
```

Edit `.env` file:
```env
# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bahan_chemical
DB_USERNAME=root
DB_PASSWORD=

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"

# Queue Configuration
QUEUE_CONNECTION=database

# App Configuration
APP_NAME="Bahan Chemical Management"
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE bahan_chemical;
exit

# Run migrations
php artisan migrate

# Seed initial data
php artisan db:seed
```

### 6. Create Storage Symlink
```bash
php artisan storage:link
```

### 7. Install Queue Tables
```bash
php artisan queue:table
php artisan migrate
```

### 8. Compile Assets (Optional)
```bash
npm run dev
# or for production
npm run build
```

## 🚀 Running the Application

### Development Server
```bash
# Web application
php artisan serve

# Queue worker (for email processing)
php artisan queue:work

# Task scheduler (for automated notifications)
php artisan schedule:work
```

### Production Setup
1. Configure web server (Apache/Nginx)
2. Set up supervisor untuk queue worker
3. Set up cron job untuk scheduler:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## 👤 Default Users

Setelah seeding, tersedia users berikut:

### Admin User
- **Username**: admin
- **Email**: admin@example.com
- **Password**: password
- **Role**: admin

### Regular User
- **Username**: user
- **Email**: user@example.com
- **Password**: password
- **Role**: user

## 📚 API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication
Semua API endpoints (kecuali login) memerlukan Bearer token:
```
Authorization: Bearer {token}
```

### Main Endpoints

#### Authentication
- `POST /login` - Login user
- `POST /logout` - Logout user
- `GET /user` - Get authenticated user info

#### Materials
- `GET /materials` - List materials (with pagination & filters)
- `POST /materials` - Create new material
- `GET /materials/{id}` - Get material details
- `PUT /materials/{id}` - Update material
- `DELETE /materials/{id}` - Delete material
- `GET /materials/{id}/qr` - Generate QR code
- `GET /materials/poll` - Long polling untuk real-time updates

#### User Management (Admin only)
- `POST /register` - Create new user
- `GET /admin/users` - List users
- `GET /admin/users/{id}` - Get user details
- `PUT /admin/users/{id}` - Update user
- `DELETE /admin/users/{id}` - Delete user

### Response Format
```json
{
    "success": true,
    "data": {
        // Response data
    },
    "message": "Success message"
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        // Validation errors (jika ada)
    }
}
```

## 🎨 Web Admin Panel

### URL Access
```
http://localhost:8000
```

### Features
- **Dashboard**: Overview statistics dan quick actions
- **Materials Management**: Full CRUD dengan advanced filtering
- **User Management**: Admin-only user management
- **QR Code Generation**: View dan download QR codes
- **Email Notifications**: Manual trigger untuk expired notifications

## 📧 Email Notifications

### Automated Schedule
- **Daily at 8:00 AM** (Asia/Jakarta timezone)
- Mengirim ke semua admin users
- Include expired dan expiring soon materials

### Manual Trigger
Admin dapat trigger notifications melalui:
- Web admin panel dashboard
- API endpoint: `POST /api/admin/notifications/expired-materials`

### Email Content
- **HTML Template**: Responsive design dengan styling
- **Material Details**: Code, description, storage, quantities, expiry dates
- **Quick Links**: Direct links ke material management
- **Safety Reminders**: Important safety information

## 🔧 Artisan Commands

### Email Notifications
```bash
# Send expired materials notifications
php artisan materials:send-expired-notifications

# Force send (even if no expired materials)
php artisan materials:send-expired-notifications --force
```

### Database
```bash
# Fresh migration with seeding
php artisan migrate:fresh --seed

# Rollback migrations
php artisan migrate:rollback
```

---

**Laravel Backend untuk Bahan Chemical Management System siap digunakan! 🎉**

Selanjutnya dapat dikembangkan aplikasi mobile Flutter yang akan mengkonsumsi API ini.