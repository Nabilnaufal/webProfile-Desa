<p align="center">
  <img src="./public/images/desa-marindal-2-seal.png" alt="Desa Marindal 2 Official Seal" width="260">
</p>

<h1 align="center">Desa Marindal 2 — Village Profile</h1>

<p align="center">
  Official village profile and information portal for Desa Marindal 2.
</p>

<p align="center">
  <img alt="Laravel" src="https://img.shields.io/badge/Backend-Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Style-Tailwind_CSS_4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white">
  <img alt="Alpine.js" src="https://img.shields.io/badge/Interactivity-Alpine.js-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white">
  <img alt="Vite" src="https://img.shields.io/badge/Build-Vite_8-646CFF?style=for-the-badge&logo=vite&logoColor=white">
  <img alt="Intervention Image" src="https://img.shields.io/badge/Images-Intervention_Image-FF6B6B?style=for-the-badge&logo=php&logoColor=white">
</p>

## Overview

Desa Marindal 2 is a village profile website that publishes official information to residents and visitors. It combines a public information portal with an admin panel for village staff.

The public side presents the village profile, government structure, village units and their members, news, agenda, gallery, and contact form. The admin side manages every section, with role-based access and account activation.

## Features

- Public home page with the latest village information.
- Village profile page.
- Village units with member listings and detail pages.
- Government structure page.
- News list and detail pages.
- Agenda page for upcoming village events.
- Photo gallery.
- Contact form with rate limiting (5 submissions per minute).
- Visitor tracking for public pages.
- Admin dashboard with CRUD for profile content, units, members, government, news, gallery, agenda, and contacts.
- Site settings managed by a superadmin.
- Role-based access with `superadmin` and `admin` roles.
- Active-account and verified-email middleware for the admin area.
- Automatic image processing through Intervention Image.
- Password-changed email notification.

## Roles

| Role | Capabilities |
| --- | --- |
| Public visitor | Browse the profile, units, government, news, agenda, gallery, and contact page. |
| Admin | Manage profile content, units, members, government, news, gallery, agenda, and contact messages. |
| Superadmin | Everything an admin can do, plus user management and site settings. |

## Tech Stack

| Layer | Technology | Purpose |
| --- | --- | --- |
| Framework | [Laravel 13](https://laravel.com/) | Routing, authentication, validation, and Blade views |
| Language | [PHP 8.3+](https://www.php.net/) | Application runtime |
| Styling | [Tailwind CSS 4](https://tailwindcss.com/) | UI styling |
| Interactivity | [Alpine.js](https://alpinejs.dev/) | Lightweight client-side behavior |
| Build | [Vite 8](https://vite.dev/) | Asset bundling |
| Images | [Intervention Image 4](https://image.intervention.io/) | Upload resizing and processing |
| Database | SQLite by default, MySQL supported | Data storage |

## Project Structure

```text
.
|-- app/
|   |-- Http/Controllers/
|   |   |-- admin/             # Dashboard and content management
|   |   |-- Auth/              # Authentication and password reset
|   |   `-- user/              # Public pages
|   |-- Http/Middleware/       # Active account, superadmin, visitor tracking
|   |-- Models/                # ProfilDesa, UnitDesa, Agenda, News, Gallery, Contact, Visitor
|   |-- Notifications/         # Password changed notification
|   `-- Services/ImageService.php
|-- database/
|   |-- migrations/
|   `-- seeders/               # Superadmin and demo data
|-- resources/views/           # Public and admin Blade templates
|-- routes/web.php             # Public and admin routes
|-- public/assets/             # CSS and JavaScript
`-- README.md
```

## Requirements

- PHP 8.3+ with the `pdo_sqlite` or `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, and GD or Imagick extensions.
- [Composer](https://getcomposer.org/).
- [Node.js 20+](https://nodejs.org/) and npm.
- SQLite (default) or MySQL.

## Installation

```bash
git clone https://github.com/Nabilnaufal/webProfile-Desa.git
cd webProfile-Desa
composer install
cp .env.example .env
php artisan key:generate
```

Set the database connection in `.env`, then run:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

The application is available at `http://localhost:8000`.

## Environment Variables

| Variable | Description |
| --- | --- |
| `APP_NAME` | Site name, for example `Desa Marindal 2` |
| `APP_URL` | Public base URL |
| `APP_TIMEZONE` | Application timezone |
| `DB_CONNECTION` | `sqlite` or `mysql` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database connection settings |
| `SESSION_DRIVER`, `QUEUE_CONNECTION`, `CACHE_STORE` | Session, queue, and cache drivers |
| `MAIL_MAILER` and related mail variables | Mail delivery settings |

## Local Superadmin Account

`php artisan migrate --seed` creates a local superadmin account for development:

| Field | Value |
| --- | --- |
| Email | `superadmin@desa.test` |
| Password | `vario techno` |

Change this password before deploying. The seeder also creates a test user through the default factory.

## Useful Commands

| Command | Description |
| --- | --- |
| `php artisan serve` | Start the local development server |
| `php artisan migrate --seed` | Create tables and load demo data |
| `php artisan migrate:fresh --seed` | Reset the database and reload demo data |
| `npm run dev` | Start the Vite development server |
| `npm run build` | Build production assets |
| `php artisan test` | Run the test suite |

## Notes

- Public contact messages are stored in the database and listed in the admin panel.
- Public page visits are recorded through the visitor tracking middleware.
- Keep `.env`, uploaded images, and storage artifacts out of version control.
- Run `php artisan storage:link` if uploaded images must be served from the `public/storage` path.
