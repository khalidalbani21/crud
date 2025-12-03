# Project README

## Overview
This project demonstrates a simple CRUD application built using PHP and MySQL. It serves as a starter template for beginners who want to learn backend web development using XAMPP.

## Features
- Create data
- Read or display data
- Update existing data
- Delete data
- Clean and simple UI

## Requirements
- XAMPP (PHP 7+ and MySQL)
- Web browser
- Code editor (VS Code recommended)

## Installation
1. Download project dari GitHub (**Download ZIP**).
2. Ekstrak folder ke:
```
C:/xampp/htdocs/your_project_name/
```
3. Buka **phpMyAdmin**, buat database baru `crud_db`.
4. Import file **crud_db.sql** (sudah tersedia di project ini).
5. Jalankan project di browser:
```
http://localhost/your_project_name
```

## Project Structure
```
/your_project_name
│── index.php        # Display all users
│── add.php          # Add new user
│── edit.php         # Edit existing user
│── delete.php       # Delete user
│── db.php           # Database connection
│── style.css        # Basic styles
```

## How to Use
1. Open homepage → list of users.
2. Click **Add User** to insert new data.
3. Click **Edit** to update existing data.
4. Click **Delete** to remove a data entry.
