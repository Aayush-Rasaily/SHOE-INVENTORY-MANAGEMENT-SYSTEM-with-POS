# Setup Instructions for Point of Sale and Inventory Management System

## Prerequisites

1. **PHP 7.4 or higher** - Download from https://www.php.net/downloads.php
   - Or install XAMPP (includes PHP, MySQL, Apache): https://www.apachefriends.org/

2. **MySQL/MariaDB** - For database
   - Included with XAMPP
   - Or download separately: https://dev.mysql.com/downloads/

## Installation Steps

### Option 1: Using XAMPP (Recommended for Windows)

1. Download and install XAMPP from https://www.apachefriends.org/
2. Start Apache and MySQL from XAMPP Control Panel
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Create a new database named `db_hash`
5. Import the SQL file from `database/db_hash.sql` into the `db_hash` database
6. Copy this project folder to `C:\xampp\htdocs\`
7. Access the application at: `http://localhost/Point-of-Sale-and-Inventory-Management-System/`

### Option 2: Using PHP Built-in Server

1. Install PHP and add it to your system PATH
2. Install and start MySQL/MariaDB
3. Create database `db_hash` and import `database/db_hash.sql`
4. Navigate to the project folder in terminal
5. Run: `php -S localhost:8000`
6. Access the application at: `http://localhost:8000/`

## Database Setup

1. Start MySQL service
2. Create database:
   ```sql
   CREATE DATABASE db_hash;
   ```
3. Import the SQL file:
   - Use phpMyAdmin: Import `database/db_hash.sql`
   - Or command line: `mysql -u root -p db_hash < database/db_hash.sql`

## Default Database Configuration

The application uses these default settings (found in `functions/` files):
- Host: `localhost`
- Database: `db_hash`
- Username: `root`
- Password: `` (empty)

To change these, you'll need to update the database connection strings in all files in the `functions/` directory.

## Accessing the Application

1. Open your web browser
2. Navigate to:
   - XAMPP: `http://localhost/Point-of-Sale-and-Inventory-Management-System/`
   - PHP Server: `http://localhost:8000/`
3. You'll see the login page
4. You'll need to create an account first using the register page

## First Time Setup

1. Go to the register page to create your first account
2. The first account created will be an Admin account (level 0)
3. Subsequent accounts will be Cashier accounts (level 1)

## Troubleshooting

- **PHP not found**: Install PHP and add it to system PATH, or use XAMPP
- **Database connection error**: Make sure MySQL is running and database `db_hash` exists
- **Page not loading**: Check that Apache (XAMPP) or PHP server is running
- **Login not working**: Make sure the database is imported and contains the `users` table

