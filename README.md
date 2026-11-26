<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>


# InternTrack

A web app for tracking internship applications. Add every application, move it through the stages, and see where your search stands on a dashboard.

## Features

- Register, log in, and log out (Laravel Breeze)
- Applications board with four columns: Applied, Interview, Offer, Rejected
- Add, edit, and delete applications
- Change an application's stage in one click
- Search by company or position
- Dashboard with stage counts, a pipeline bar, and upcoming interviews
- Each user can only see and change their own applications
- Automated feature tests

## Built with

- Laravel 12
- MySQL
- Blade and Tailwind CSS
- PHPUnit

## Run it locally

1. Clone the project and open the folder:
   ```
   git clone https://github.com/jinethmaliyage/interntrack.git
   cd interntrack
   ```
2. Install the packages:
   ```
   composer install
   npm install
   ```
3. Create your environment file and app key:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
4. Create a MySQL database named `interntrack`, then set the `DB_` values in `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=interntrack
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Create the tables:
   ```
   php artisan migrate
   ```
6. Start the app in two terminals:
   ```
   php artisan serve
   npm run dev
   ```
7. Open http://127.0.0.1:8000 and register an account.

## Run the tests

```
php artisan test
```

## Author

Chanithi Jinethma Liyanage
