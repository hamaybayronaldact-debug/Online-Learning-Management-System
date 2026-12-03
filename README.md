# Online Learning Management System (OLMS)

## Project Description
The Online Learning Management System (OLMS) is a web-based system developed to help manage learning-related information. It allows users to organize student records, courses, teachers, assignments, learning materials, and student submissions.

## Features
- User Registration and Login
- Student Management
- Course Management
- Teacher Management
- Assignment Management
- Learning Materials Management
- Student Submission Management
- Dashboard

## Technologies Used
- PHP
- Laravel
- SQLite
- HTML
- CSS
- JavaScript
- Tailwind CSS

## Installation and Setup

1. Clone or download this repository.
2. Open the project folder in Visual Studio Code.
3. Install PHP dependencies:

   composer install

4. Install JavaScript dependencies:

   npm install

5. Copy the environment file:

   cp .env.example .env

6. Generate the application key:

   php artisan key:generate

7. Create the SQLite database file and configure the database in the .env file.
8. Run the database migrations:

   php artisan migrate

9. Build the frontend assets:

   npm run build

10. Start the Laravel development server:

    php artisan serve

11. Open the local address shown in the terminal in your web browser.

## Developed By
OLMS Project Group

## Purpose
This project was developed as a Web Technologies 2 final project.
