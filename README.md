# Student Registration System

A colorful PHP-based student registration system with admin dashboard.

## Features
- Student registration form
- Admin login and dashboard
- View all registered students
- Colorful modern UI

## Setup Instructions

### 1. Database Setup
- Import `database.sql` into your MySQL database
- Create an admin account using `create_admin.php`

### 2. Configuration
- Copy `config.example.php` to `config.php`
- Update database credentials in `config.php`

### 3. Deployment Options

#### Option A: Free Hosting (InfinityFree, 000webhost)
- Upload all files via FTP
- Import database.sql via phpMyAdmin
- Update config.php with hosting database credentials

#### Option B: Heroku (with ClearDB MySQL)
- Install Heroku CLI
- Add ClearDB MySQL addon
- Update config.php to use Heroku environment variables

#### Option C: AWS/DigitalOcean
- Set up LAMP stack
- Clone repository
- Configure database and web server

## Usage
- **Students**: Access index.php to register
- **Admin**: Login via admin_login.php to view registrations

## Security Notes
- Never commit config.php to GitHub
- Use strong passwords for admin accounts
- Enable HTTPS in production
