# TaskFlow — Mini Task Manager

**TaskFlow** is a simple, responsive task management web application built with Laravel and MySQL. It allows users to manage their daily tasks efficiently by creating, updating, viewing, and deleting tasks. Users can also track task progress through different statuses using a clean dashboard.

## Features

- User registration, login, and logout
- Create, view, edit, and delete tasks (CRUD)
- Add a title, description, status, and due date to each task
- Filter tasks by Pending, In Progress, and Completed
- Dashboard showing task counts by status
- Form validation and error messages
- Responsive layout for desktop and mobile
- User-specific task management
- Seeder for sample users and tasks

## Tech Stack

- **Backend:** PHP, Laravel
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Development Environment:** XAMPP

## Installation

### 1. Clone the repository

```bash
git clone YOUR_REPOSITORY_URL
cd TaskFlow
```

Replace `YOUR_REPOSITORY_URL` with your GitHub repository URL.

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Create the database

Start MySQL using XAMPP and create a database named `taskflow`.

Update your `.env` file with your local database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the username and password if your MySQL configuration differs.

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Seed the database (Optional)

TaskFlow includes a custom seeder called `TaskflowSeeder` that creates sample users and tasks.

Run the following command to insert sample data:

```bash
php artisan db:seed --class=TaskflowSeeder
```

**Sample Seeder Data:**

- 5 sample users
- 20 sample tasks
- 4 tasks assigned to each user
- Different task statuses: Pending, In Progress, and Completed

**Demo Login Credentials:**

All seeded users share the same password.

| User | Email | Password |
|---|---|---|
| Ali Khan | ali@gmail.com | password123 |
| Ahmed Ali | ahmed@gmail.com | password123 |
| Sara Khan | sara@gmail.com | password123 |
| Usman Malik | usman@gmail.com | password123 |
| Ayesha Noor | ayesha@gmail.com | password123 |

> **Note:** These are development/demo credentials only. Do not use these passwords in production.

### 7. Start the application

```bash
php artisan serve
```

Open the application in your browser:

http://127.0.0.1:8000

You can log in using one of the demo accounts above or register a new account.

## Screenshots

Add screenshots of your actual application to the `screenshots` folder.

**Login Page**

![Login Page](screenshots/login.png)

**Dashboard**

![Dashboard](screenshots/dashboard.png)

**Task List**

![Task List](screenshots/task-list.png)

## Database Structure

TaskFlow uses two main database tables:

### Users Table

Stores user information:

- id
- name
- email
- password
- email_verified_at
- remember_token
- created_at
- updated_at

### Tasks Table

Stores task information:

- id
- user_id
- title
- description
- status
- due_date
- created_at
- updated_at

Each task belongs to a user through the `user_id` foreign key.

## Approach and Challenges

I used Laravel's MVC architecture to organize routes, controllers, models, and views. MySQL stores user and task data, while Laravel handles authentication, validation, and task operations.

One of the main challenges was associating tasks with their respective users and ensuring that users could manage only their own tasks. I also worked on task status management, filtering, database relationships, and creating a responsive interface.

## Author

**Abdullah Arain**
