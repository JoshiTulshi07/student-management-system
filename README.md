# Student Management System

A simple web-based **Student Management System** built using **PHP, MySQL, HTML, and CSS**. It supports full CRUD (Create, Read, Update, Delete) operations to manage student profiles and academic records.

## Features
- **View Students:** Displays a list of all registered students (`index.php`).
- **Add Student:** Registration form with validation to add new student details (`add_student.php`, `insert_data.php`).
- **View Profile:** Displays complete personal and academic details of a selected student (`view_data.php`).
- **Update Record:** Edit and update existing student information (`update_data.php`).
- **Delete Record:** Remove a student's record from both database tables (`delete_data.php`).

## Tech Stack
- **Frontend:** HTML5, CSS3
- **Backend:** PHP
- **Database:** MySQL (phpMyAdmin)
- **Server:** XAMPP (Apache)

## How to Run Locally
1. Clone or download this repository into your `C:\xampp\htdocs\` folder.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Create a new database named **`internship`**.
5. Go to the **Import** tab and import the `database/internship.sql` file.
6. Open your browser and visit:
   `http://localhost/student-management-system/`
