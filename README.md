# student-portal-laravel

A Laravel project demonstrating the use of Blade templating engine, including reusable layout templates, partial views, conditional statements, and loop rendering.

---

## Overview

This project was developed as part of a laboratory activity focused on Laravel Blade templates. It demonstrates core Blade features through a Student Portal interface, including displaying data passed from routes, conditional logic based on scores, and looping through a list of students — all sharing a single reusable layout template.

---

## Requirements

- PHP 8.2 or higher
- Composer
- Laravel 13.x

---

## Installation

Clone the repository:

```bash
git clone https://github.com/Joshua-Yel/student-portal-laravel.git
cd student-portal-laravel
```

Install PHP dependencies:

```bash
composer install
```

Copy the environment file and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

Start the development server:

```bash
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`.

---

## Project Structure

```
student-portal/
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php         # Main layout template used by all pages
│   ├── partials/
│   │   └── navbar.blade.php      # Navigation partial included in layout
│   ├── display.blade.php         # Displaying Data page
│   ├── conditionals.blade.php    # Conditionals page
│   └── loops.blade.php           # Loops page
├── routes/
│   └── web.php                   # All application routes with data passed to views
```

---

## Features

### Layout Template

A single master layout (`layouts/app.blade.php`) is shared across all pages. It contains the page title, navigation bar, a `@yield('content')` section for page-specific content, and a footer.

### Navigation Partial

The navigation bar is extracted into a separate partial file (`partials/navbar.blade.php`) and included in the layout using `@include('partials.navbar')`. It contains links to all three pages.

### Displaying Data Page

Route: `/display`

Demonstrates passing data from a route to a Blade view using `compact()`. Displays a student's full profile including name, student ID, course, year level, email, and enrollment status in a structured table.

### Conditionals Page

Route: `/conditionals`

Demonstrates Blade `@if`, `@elseif`, and `@else` directives. Evaluates a student score against the following grading scale:

| Score Range | Result |
|-------------|--------|
| 90 and above | Excellent |
| 75 to 89 | Passed |
| Below 75 | Failed |

### Loops Page

Route: `/loops`

Demonstrates the Blade `@foreach` directive by iterating through a list of students. Displays each student's number, name, course, and year level in a formatted table. The numbering is handled using the loop index (`$index + 1`).

---

## Student Tasks Completed

| Task | Description | Status |
|------|-------------|--------|
| Task 1 | Added two more students to the loops page | Done |
| Task 2 | Modified loop page to display numbered students | Done |
| Task 3 | Improved conditional logic with three-tier grading | Done |
| Task 4 | Added footer section to the layout template | Done |

---

## Screenshots

### Displaying Data Page

<img width="1915" height="1038" alt="image" src="https://github.com/user-attachments/assets/248afa29-58d1-4c96-99f1-5e67d524742f" />


### Conditionals Page

<img width="1918" height="1034" alt="image" src="https://github.com/user-attachments/assets/a58a9555-d3a4-45c9-984e-965d5aaab618" />


### Loops Page

<img width="1913" height="1035" alt="image" src="https://github.com/user-attachments/assets/a78d20c5-dfb5-4f0b-9c1f-9bdcbececd7d" />


---

## Routes

```php
Route::get('/display', function () { ... });
Route::get('/conditionals', function () { ... });
Route::get('/loops', function () { ... });
```

---

## Built With

- [Laravel 13](https://laravel.com)
- [Blade Templating Engine](https://laravel.com/docs/blade)
- SQLite
