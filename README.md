# Shelter

Shelter is a web application for managing shelter centers and the people staying in them. It helps staff organize family records, individuals, needs, arrivals, facilities, and reports.

## Features

- Login and user access control
- Dashboard with shelter information
- Manage families and individuals
- Record and follow up on needs
- Record arrivals
- Manage shelter facilities
- Manage staff permissions
- View reports and activity
- Update profile and password

## Built With

- PHP
- Laravel 8
- MySQL
- HTML, CSS, and JavaScript
- Bootstrap

## Requirements

- PHP and Composer
- MySQL
- Node.js and npm

## Installation

1. Clone or download the project.
2. Open a terminal in the project folder.
3. Install PHP packages:

    ```bash
    composer install
    ```

4. Create the environment file:

    ```bash
    cp .env.example .env
    ```

    On Windows, you can copy `.env.example` and rename the copy to `.env`.

5. Generate the application key:

    ```bash
    php artisan key:generate
    ```

6. Create a MySQL database and update the database settings in `.env`.
7. Run the database migrations:

    ```bash
    php artisan migrate
    ```

8. Install and build frontend assets if required:

    ```bash
    npm install
    npm run dev
    ```

9. Start the Laravel development server:

    ```bash
    php artisan serve
    ```

10. Open the local URL shown in the terminal, usually `http://127.0.0.1:8000`.

## Main Sections

- Dashboard
- Families
- Individuals
- Needs
- Arrivals
- Facilities
- Permissions
- Reports
- Activity Log
- Profile

## Project Structure

- `app/` - Application code and controllers
- `config/` - Application configuration
- `database/` - Migrations, seeders, and factories
- `public/` - Public files and assets
- `resources/` - Views and frontend resources
- `routes/` - Application routes
- `tests/` - Automated tests

## Notes

- Do not upload your `.env` file or private credentials to GitHub.
- The commands may need to be run using the PHP version required by the project's Composer dependencies.

## Contributors

Add the project contributors here.
