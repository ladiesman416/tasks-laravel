# Tasks for Today Management System (Laravel)

A Laravel rebuild of the TSA1 Tasks for Today Management System, using migrations, a seeder, Eloquent models, and Blade views.

## Pages
| URL | Description |
| --- | --- |
| / | Welcome page, showing only today's tasks |
| /tasks | Task list, showing every task ordered by date |
| /profile | Profile page, showing the single user record |
| /about | About page |

## Requirements
- PHP (version required by Laravel 13)
- Composer

## Setup
1. Clone the repository and open the folder:
   ```
   git clone https://github.com/ladiesman416/tasks-laravel.git
   cd tasks-laravel
   ```
2. Install dependencies:
   ```
   composer install
   ```
3. Create the environment file and app key:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
   (Mac/Linux: use `cp` instead of `copy`.)
4. Create the SQLite database file:
   ```
   type nul > database\database.sqlite
   ```
   (Mac/Linux: `touch database/database.sqlite`.)
5. Run the migrations and seeder:
   ```
   php artisan migrate --seed
   ```
6. Start the server and open http://127.0.0.1:8000:
   ```
   php artisan serve
   ```

## Database
- `tasks`: title, status (default `pending`), task_date, timestamps
- `users`: username (unique), full_name, email, timestamps
- The seeder creates 9 tasks over 4 dates (including today) and 1 user.