# Taskify - Drag-and-Drop Task Manager

A Laravel-based task management web application that supports creating, editing, and deleting tasks, organizing them into projects, and sorting them using a native HTML5 drag-and-drop interface.

## Features
- **Task CRUD**: Create, view, edit, and delete tasks.
- **Project Filtering**: Group tasks into projects and filter the list by a specific project.
- **Drag-and-Drop Reordering**: Drag tasks to change their priority. Sorting is saved automatically in the database without any external packages.
- **Package-Free Frontend**: Built entirely using native HTML5 Drag and Drop API and vanilla JavaScript. No NPM installations required.

---

## Setup Instructions

### Prerequisites
Make sure you have the following installed on your machine:
- PHP >= 8.2
- Composer
- MySQL Server

### Installation Steps

1. **Install Dependencies**:
   Open a terminal in the project root and run:
   ```bash
   composer install
   ```

2. **Configure Environment Variables**:
   Copy the example environment file:
   ```bash
   cp .env.example .env
   ```
   Generate the application key:
   ```bash
   php artisan key:generate
   ```

3. **Configure the Database**:
   Open the `.env` file and adjust your database connection settings. By default, it is configured for a local MySQL database named `taskify`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=taskify
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Create the Database**:
   Log in to MySQL and create the database specified in your `.env` (e.g. `taskify`):
   ```sql
   CREATE DATABASE taskify;
   ```

5. **Run Migrations**:
   Run the database migrations to create the tables:
   ```bash
   php artisan migrate
   ```

6. **Start the Development Server**:
   Start the Laravel local server:
   ```bash
   php artisan serve
   ```
   Open your browser and navigate to `http://localhost:8000`.

---

## Running Tests
The project comes with a comprehensive feature test suite verifying the database relationships, task CRUD, project filtering, and the drag-and-drop order updates. Tests run in an isolated in-memory SQLite database and do not affect your local MySQL data.

To run the tests, execute:
```bash
php artisan test
```
