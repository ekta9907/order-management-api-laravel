# Laravel Order Management API

## Project Overview

A RESTful Order Management API developed using Laravel 11 and MySQL.

The application supports role-based authentication, product management, customer orders, stock management, payment webhook verification, queued email notifications, and sales reporting.

## Technologies

- PHP 8.3
- Laravel 11
- MySQL
- Laravel Sanctum
- Laravel Queue
- PHPUnit / Pest

## Installation

1. Clone the repository:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
cd order-management-api
```

2. Install dependencies:

```bash
composer install
```

3. Create environment configuration:

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure your MySQL database and other environment variables in `.env`.

5. Run migrations and seeders:

```bash
php artisan migrate --seed
```

6. Start Laravel:

```bash
php artisan serve
```

## Queue Worker

Run in a separate terminal:

```bash
php artisan queue:work --tries=3
```

## Scheduler

Run locally:

```bash
php artisan schedule:work
```

## Run Tests

```bash
php artisan test
```

## API Documentation

See the Postman collection in the `postman/` directory for request examples.

## Authentication

The application uses Laravel Sanctum bearer tokens.

Roles:
- Admin
- Customer

## Features

- User registration and login
- Role-based access control
- Admin product CRUD
- Customer product listing with pagination and search
- Order creation with stock validation with request
- Database transactions and row locking
- Queued order confirmation emails
- HMAC-SHA256 payment webhook 
- Idempotent payment processing
- Admin top-selling product report
- Automatic cancellation of old pending orders
