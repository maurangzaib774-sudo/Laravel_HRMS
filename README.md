# Laravel HRM System

This is a simplified Human Resource Management system built with Laravel.

## Features

- User Authentication using Laravel Breeze
- CRUD operations for Employees
- List and Create for Departments and Skills
- Eloquent Relationships (Employee belongs to Department, Employee has many Skills)
- Server-side Validation
- Blade Templating
- jQuery for dynamic skill addition/removal, department filtering, and email uniqueness check

## Installation

1. Ensure PHP 8.2+, Composer, and Node.js are installed.
2. Clone or set up the project.
3. Run `composer install`
4. Copy `.env.example` to `.env` and configure your database (SQLite recommended for simplicity).
5. Run `php artisan key:generate`
6. Run `php artisan migrate`
7. Run `npm install && npm run build`
8. Run `php artisan serve`

## Usage

- Register/Login via the authentication system.
- Access the HRM module from the dashboard.
- Manage Employees: Create, Read, Update, Delete with department and skills.
- Filter employees by department dynamically.
- Manage Departments and Skills: List and Create.

## Requirements Met

- MVC Architecture
- Resourceful Routing
- Validation
- Blade Views
- jQuery Interactions
- Secure Authentication

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Authors

Author: [Adam Lloyd] - [adamlloyd9510@outlook.com]
