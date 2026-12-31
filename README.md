# IIMP

IIMP (IITA IT Maintenance Portal) is a portal for logging IT equipment and tracking maintenance requests and work orders.

A Laravel web application for tracking equipment and maintenance work inside an organisation. Staff log equipment by department and unit, raise maintenance requests, and follow them through work orders to completion, with role-based access for different users.

## Features

- **Equipment register:** add devices with name, code, serial number and model, linked to a department and unit, and view each device's details.
- **Maintenance requests:** create and view maintenance requests, and see the work orders raised against each one.
- **Work orders:** create and track work orders, with a log of updates and assigned maintenance technicians.
- **Users and roles:** manage users, with roles and permissions handled by spatie/laravel-permission.
- **Dashboard:** a summary view of activity across the app.
- **Authentication:** login, registration and password reset through Laravel UI.

## Tech stack

- PHP 8.0.2+ and Laravel 9
- MySQL
- Laravel UI (Bootstrap 5), Vite, Sass
- Laravel Sanctum, spatie/laravel-permission
- PHPUnit for tests

## About this project

This is a partial version of a personal project, shared as a code sample. Some modules and the full database setup aren't included, so a fresh install won't run every feature. Most of my professional work is under NDA or belongs to my employers.
