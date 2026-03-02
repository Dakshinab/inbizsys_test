# InBizSys - Supplier Management System

A simple CRUD application built with Laravel, Livewire, and Tailwind CSS.

---

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- MySQL
- XAMPP or any local server

---

## Installation

**1. Install PHP dependencies**

```bash
composer install
```

**2. Install Node dependencies**

```bash
npm install
```

**3. Set up environment file**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure database in `.env`**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inbizsys_test
DB_USERNAME=root
DB_PASSWORD=
```

**5. Create the database**

Open phpMyAdmin and create a database named `inbizsys_test`.

**6. Run migrations**

```bash
php artisan migrate
```

**7. Build frontend assets**

```bash
npm run build
```

**8. Start the server**

```bash
php artisan serve
```

Visit: http://127.0.0.1:8000

---

## Features

- Add new suppliers with form validation
- View all suppliers in a table
- Edit existing supplier details
- Delete suppliers with a confirmation prompt
- Unique email validation per supplier

---

## Supplier Fields

- Name - Required - Min 2 characters
- Email - Required - Must be unique
- Company - Optional
- Phone - Optional
- Address - Optional

---

## Project Structure

```
app/
    Http/Livewire/Suppliers.php          CRUD logic
    Models/Supplier.php                  Eloquent model
database/
    migrations/
        ..._create_suppliers_table.php   Table schema
resources/
    views/
        layouts/app.blade.php            Main layout
        livewire/suppliers.blade.php     UI components
routes/
    web.php                              Application routes
```

---

## Tech Stack

- Backend - Laravel 12
- Frontend - Livewire 4, Blade
- Styling - Tailwind CSS
- Database - MySQL
- Build - Vite
