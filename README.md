<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## TeamBoard — Internal Employee Directory & Notice Board

**TeamBoard** is a lightweight internal communication, staff directory, and document-sharing web application built with the **Laravel** framework for **CENP6310**.

---

## Core Features

* **Authentication & Access Control:** Secure employee registration, login, password hashing, CSRF protection, and `auth` middleware protecting all internal routes.
* **Employee Directory (`/employees`):** Searchable and department-filterable staff directory displaying employee names, job titles, departments, email addresses, and phone numbers.
* **Company Notice Board (`/announcements`):** Full CRUD notice board allowing authenticated staff to post, categorize (*General, IT Notice, HR Update, Urgent*), pin important announcements to the top, and delete their own posts.
* **Document Sharing (`/documents`):** Internal file repository supporting secure uploads (PDF, DOC, DOCX, XLS, XLSX, TXT, PNG, JPG up to 10 MB), one-click file downloads, and author-only deletions.
* **Automated Feature Testing:** Test suite verifying guest access restrictions, directory search filtering, announcement creation, and file upload handling.

---

## Tech Stack & Architecture

* **Backend:** PHP 8.x, Laravel 13, Laravel Breeze (Authentication)
* **Frontend:** Blade Templates, Tailwind CSS, Vite
* **Database:** SQLite / MySQL with Eloquent ORM (`users`, `announcements`, and `documents` tables)
* **Testing:** PHPUnit / Pest (`php artisan test`)

---

## Quick Setup Guide

1. **Clone the repository:**
   ```bash
   git clone https://github.com
   cd teamboard
   ```

2. **Install PHP and frontend dependencies:**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Configure environment variables:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run database migrations and seed sample data:**
   ```bash
   php artisan migrate --seed
   ```

5. **Link public storage and start the development server:**
   ```bash
   php artisan storage:link
   php artisan serve
   ```

6. **Log in with default test credentials:**
   * **URL:** `http://127.0.0.1:8000`
   * **Email:** `admin@teamboard.test`
   * **Password:** `password`

---

## Group Members (CENP6310)

* **Member 1 (Team Lead):** [Your Name] — Repository Setup, Database Schema & Authentication
* **Member 2:** [Teammate 2 Name] — Database Seeders & Sample Data
* **Member 3:** [Teammate 3 Name] — Employee Directory & Department Filtering
* **Member 4:** [Teammate 4 Name] — Company Notice Board (Announcements)
* **Member 5:** [Teammate 5 Name] — Document Sharing, Validation & Automated Tests

