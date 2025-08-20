# Aplikasi Pemesanan Kendaraan 

## Username & Password Demo
| Role      | Email                 | Password |
|-----------|-----------------------|----------|
| Admin     | admin@example.com     | password |
| Approver1 | approver1@example.com | password |
| Approver2 | approver2@example.com | password |

## Tech Stack
- PHP 8.3
- Laravel 11
- MySQL 8.0
- Tailwind CSS
- Chart.js
- Laravel Excel

## Panduan Instalasi
```bash
git clone https://github.com/intelpentium/vehicle-booking.git
cd vehicle-booking
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
