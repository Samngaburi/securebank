# 🏦 SecureBank - Advanced Banking Management System

# SecureBank - Advanced Banking Management System

SecureBank is a full-stack, enterprise-grade banking application built with Laravel 12, Laravel Breeze, and Tailwind CSS. The platform provides a secure digital banking environment where end users can establish financial accounts, execute real-time monetary transactions, download statements, and track their complete ledger history. Additionally, SecureBank features a dedicated administrative portal that allows operations teams to monitor global liquidity, manage user access, audit transactions, and enforce security policies.

The platform leverages PostgreSQL as its primary transactional database, uses Laravel Breeze for robust authentication scaffolding, and incorporates extensions for PDF statement downloads (DomPDF) and Progressive Web App (PWA) functionality.

---

## Table of Contents

- Features
- Access Credentials
- System Architecture & Tech Stack
- Prerequisites & Requirements
- Detailed Installation Guide
- PostgreSQL Database Configuration
- License

---

## Features

### User Experience & Financial Management

- Account Creation & Provisioning: Users can create and manage multiple bank account types including Savings Accounts (featuring automated APY interest calculations) and Checking Accounts.
- Account Tracking & Portfolio Overview: Real-time dashboard providing a unified view of total net worth, individual account balances, account numbers, and active status indicators.
- Transaction Execution Engine: Perform instant deposits, balance withdrawals with server-side overdrawing checks, and direct account-to-account funds transfers.
- Interactive Ledger & PDF Statements: Detailed chronological transaction history complete with unique reference IDs, sender/receiver details, timestamps, and downloadable PDF statements powered by DomPDF.
- PWA & Mobile Responsiveness: Mobile-optimized Progressive Web App integration enabling users to install and access their bank portal seamlessly on any device.

### Administrative & System Control Panel

- Operations Control Center: Comprehensive oversight dashboard displaying total bank deposits, global transaction counts, active account metrics, and overall platform liquidity.
- User Access Management: Administrative capability to inspect customer profiles, register new accounts manually, modify account permissions, or deactivate/remove users from the system.
- Global Transaction Auditing: Searchable and filterable master ledger showing all deposits, withdrawals, and transfers across the bank for compliance, flag reviews, and fraud prevention.
- System Monitoring: Real-time application logging and queue management integration for tracking background task execution.

---

## Access Credentials

After running database migrations and seeders (php artisan migrate --seed), you can sign into the application using the following default accounts:

### User Account Credentials
- Portal URL: http://127.0.0.1:8000/login
- Email Address: samuel@example.com
- Password: password123

### Administrator Credentials
- Portal URL: http://127.0.0.1:8000/admin/login
- Email Address: administrator@bank.com
- Password: AdminPass123!

---

## System Architecture & Tech Stack

- Framework: Laravel 12.0
- Authentication: Laravel Breeze 2.3 (Blade Stack)
- Database Engine: PostgreSQL (Primary database for relational transactions)
- PDF Generation: Barryvdh Laravel DomPDF 3.1
- Progressive Web App: Erag Laravel PWA 1.9
- Development Tools: Laravel Pail, Laravel Pint, Laravel Sail, PestPHP 3.8
- Frontend Stack: Laravel Blade Templates, Tailwind CSS, Vite, Alpine.js
- Package Management: Composer (PHP 8.2+) & NPM (Node.js 18+)

---

## Prerequisites & Requirements

Before setting up SecureBank, verify that your local environment meets the following specifications:

- PHP: Version >= 8.2 with PDO, OpenSSL, Mbstring, Tokenizer, XML, Ctype, and BCMath extensions enabled.
- Database: PostgreSQL >= 13.0 installed and running locally.
- Composer: Version >= 2.0 installed globally.
- Node.js & NPM: Node.js >= 18.x and NPM >= 9.x for asset compilation.
- Git: Installed on your local machine.

---

## Detailed Installation Guide

Follow these step-by-step instructions to set up SecureBank on your machine.

### 1. Clone the Repository

Open your terminal and clone the repository:

```bash
git clone https://github.com/Samngaburi/securebank.git
cd securebank
```

### 2. Install Dependencies

Install PHP dependencies using Composer:

```bash
composer install
```

Install frontend JavaScript dependencies using NPM:

```bash
npm install
```

### 3. Configure Environment Variables

Create your environment configuration file:

Linux / macOS / PowerShell:
```bash
cp .env.example .env
```

Windows Command Prompt:
```cmd
copy .env.example .env
```

Open the .env file and configure your PostgreSQL database parameters:

```env
APP_NAME=SecureBank
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# PostgreSQL Database Settings
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=securebank
DB_USERNAME=postgres
DB_PASSWORD=your_postgres_password
```

Generate a fresh application encryption key:

```bash
php artisan key:generate
```

### 4. Database Setup & Migrations

Ensure your PostgreSQL service is running. Open psql, pgAdmin, or DBeaver and create the target database:

```sql
CREATE DATABASE securebank;
```

Run database migrations along with the seeders to populate default user and admin accounts in terminal:

```bash
php artisan migrate --seed
```

### 5. Build Frontend Assets

Compile Tailwind CSS styles and assets for development:

```bash
npm run dev
```

### 6. Run the Application

Start the local server environment:

```bash
php artisan serve
```

Access the application in your browser:

```text
http://127.0.0.1:8000
```

---

## PostgreSQL Database Configuration

SecureBank relies on PostgreSQL for strict transactional integrity and relational data safety. Ensure your database connection settings inside .env match your local PostgreSQL server configuration:

- Default PostgreSQL Port: 5432
- Connection Driver: pgsql
- Encoding: UTF8

If you experience connection issues, verify that the pgsql extension is enabled in your php.ini file:

```ini
extension=pdo_pgsql
extension=pgsql
```

---

## License

The SecureBank application is open-sourced software licensed under the MIT license.
