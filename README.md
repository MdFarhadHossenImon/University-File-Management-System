<div align="center">

<img src="Final%20Project/assets/images/logofinal.png" alt="Logo" width="110" />

# 🏫 University File Management System

**A PHP and MySQL web app for Southern University Bangladesh that keeps course outlines, quizzes, exam questions and answer papers organized by department, teacher, course and year.**

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-2.2-06B6D4?logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/Runs%20on-XAMPP-FB7A24?logo=xampp&logoColor=white)

### 🚀 [Run it in GitHub Codespaces](https://codespaces.new/MdFarhadHossenImon/University-File-Management-System)

Opens a ready-made copy with PHP and MySQL. You need a free GitHub account, and the first start takes a few minutes.

</div>

---

## 📌 About

Students often lose track of old question papers and course materials. This system gives the university **one central place** to store and find them.

Admins upload files and tag them with **department, teacher, course, year and file type**. Students sign in, filter down to exactly what they need, preview it in the browser and download it.

## ✨ Features

### 👤 Authentication and roles
- Register and log in with securely hashed passwords (`password_hash`)
- Two roles: **Administrator** and **Student**
- Session-based access control through `auth_middleware.php`

### 📁 File management
- **Upload** (admin only): PDF, DOC/DOCX, PPT/PPTX, JPG/PNG/GIF up to **10 MB**
- **Categorize** each file as Course Outline, Quiz, Midterm, Final, Exam Questions or Answer Paper
- **Preview** images and PDFs in a modal without leaving the page
- **Download** any file with one click
- **Delete** (admin only)
- Unique file names on the server so uploads never overwrite each other

### 🔎 Smart filtering
- Filter by **department, teacher, course and year**
- Dependent dropdowns: picking a department loads its teachers, and picking a teacher loads their courses (AJAX via `get_teachers.php` and `get_courses.php`)
- Friendly success and error messages after every action

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP (PDO) |
| Database | MySQL / MariaDB |
| Frontend | HTML, Tailwind CSS 2.2, Font Awesome |
| Interactivity | Vanilla JavaScript (fetch / AJAX) |
| Local server | XAMPP / WAMP / LAMP |

## 🗄️ Database Schema

```text
departments ──< teachers ──< courses ──< files
     │                          ▲
     └──────────────────────────┘
users (admin | user)
```

| Table | Key columns |
|---|---|
| `users` | username, email, password (hashed), role |
| `departments` | name |
| `teachers` | name, department_id |
| `courses` | name, department_id, teacher_id |
| `files` | name, type, file_path, year, size, course_id, upload_date |

## 🚀 Getting Started

### Quick start with Docker

```bash
git clone https://github.com/MdFarhadHossenImon/University-File-Management-System.git
cd University-File-Management-System
docker compose up --build
```

Open **http://localhost:8080** and sign in with a demo account below.

### Set up with XAMPP

You need [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP 7.4+ + MySQL stack)

1. **Clone** the repo into your web root (for XAMPP that is `htdocs`):
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/MdFarhadHossenImon/University-File-Management-System.git
   ```
2. **Create the database**: open phpMyAdmin and import `Final Project/config/setup.sql`. This creates `university_file_system` with sample departments, teachers, courses and users.
3. *(Optional)* **Load the full course list**: open `config/insertTecher.php` and then `config/insertCourse.php` in the browser to add more teachers and courses.
4. **Check the connection** settings in `Final Project/config/database.php` (host, database name, user and password).
5. **Open** the app:
   ```
   http://localhost/University-File-Management-System/Final%20Project/
   ```

### 🔑 Demo accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@university.edu` | `admin123` |
| Student | `user@university.edu` | `user123` |

> ⚠️ Change these passwords and the database credentials before deploying anywhere public.

## 📂 Project Structure

```text
docker-compose.yml         # App + database for Docker and Codespaces
Dockerfile
Final Project/
├── index.php              # Redirects to login or dashboard
├── dashboard.php          # Main UI: filters, file grid, preview, upload modal
├── upload.php             # Validates and saves uploaded files (admin)
├── download.php           # Streams a file to the browser
├── delete_file.php        # Removes a file and its record (admin)
├── get_teachers.php       # AJAX: teachers for a department
├── get_courses.php        # AJAX: courses for a department / teacher
├── error.php              # Generic error page
├── auth/
│   ├── login.php          # Login + registration screen
│   ├── register.php       # Creates a new account
│   ├── logout.php         # Ends the session
│   └── auth_middleware.php# Login and admin guards
├── config/
│   ├── database.php       # PDO connection
│   ├── setup.sql          # Schema + sample data
│   ├── insertTecher.php   # Seeds teachers
│   └── insertCourse.php   # Seeds courses
├── assets/images/         # Logo
└── uploads/               # Uploaded files are stored here
```

## 🔮 Future Improvements

- 🔍 Full-text search by file name
- 🗂️ Admin panel to manage departments, teachers and courses
- 📊 Download statistics
- ☁️ Cloud storage for uploads

## 👨‍💻 Author

**Md Farhad Hossen Imon**: [GitHub](https://github.com/MdFarhadHossenImon) · [LinkedIn](https://www.linkedin.com/in/md-farhad-hossen-imon-403a25259/)

<div align="center">

⭐ If you like this project, give it a star!

</div>
