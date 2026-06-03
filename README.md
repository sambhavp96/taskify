# Taskify - Drag-and-Drop Task Manager

A Laravel-based task management web application.

## Setup Instructions

### Installation Steps

1. **Install Dependencies**:
   Open a terminal in the project root and run:
   ```
   composer install
   ```

2. **Configure Environment Variables**:
   ```
   cp .env.example .env
   ```
   Generate the application key:
   ```
   php artisan key:generate
   ```

3. **Configure the Database**:
   Open the `.env` file and adjust your database connection settings.

4. **Create the Database**:
   Log in to MySQL and create the database specified:

5. **Run Migrations**:
   Run the database migrations to create the tables:
   ```
   php artisan migrate
   ```

## Running Tests
To run the tests, execute:
```
php artisan test
```
