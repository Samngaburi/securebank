# 🏦 SecureBank - Advanced Banking Management System

A professional banking application built with **Laravel 11** and **Tailwind CSS**. This platform provides a secure environment for users to manage accounts and track financial transactions using a clean, Blade-based interface.

## 🌟 Core Features

### For Users
- **Secure Authentication:** Robust login, registration, and password recovery via **Laravel Breeze (Blade)**.
- **Dashboard Overview:** Real-time balance updates and account summaries.
- **Account Management:** Support for **Savings** (with APY) and **Checking** accounts.
- **Transactions:** Seamless Deposits, Withdrawals, and Transfers with automated logging.
- **Tailwind UI:** A responsive, modern interface styled with **Tailwind CSS**[cite: 3, 4].

### For Administrators
- **Admin Portal:** Specialized access to oversee all accounts and system-wide transactions.
- **User Management:** Monitor active users and account statuses[cite: 4].

---

## 🛠️ Technical Stack

- **Backend:** Laravel 11 (PHP 8.2+)[cite: 3, 4]
- **Frontend:** Laravel Blade Templates[cite: 3]
- **Styling:** Tailwind CSS[cite: 3, 4]
- **Database:** PostgreSQL (Primary) / MySQL[cite: 3, 4]
- **Security:** CSRF Protection, Bcrypt Hashing, Server-side validation[cite: 3, 4]

---

## 🚀 Installation & Setup Guide

Follow these steps exactly to get the project running on your local machine:

### 1. Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- XAMPP / PostgreSQL

### 2. Clone and Install Dependencies
```bash
# Clone the repository
git clone [https://github.com/Samngaburi/securebank.git](https://github.com/Samngaburi/securebank.git)
cd securebank

# Install Backend dependencies
composer install

# Install Frontend dependencies
npm install

# Create the .env file from the example
cp .env.example .env

# Generate the application encryption key
php artisan key:generate

Open the .env file and update these lines with your actual database credentials:


DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=securebank
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Require the Breeze package
composer require laravel/breeze --dev

# Install the Blade/Tailwind stack
php artisan breeze:install blade

php artisan migrate --seed

php artisan serve

npm run dev