# Digitalized Pension System

A web-based pension management system built with PHP and MySQL.

## Features

- Admin authentication and session management
- Add, edit, and delete pensioners
- Payment tracking and management
- Dashboard with statistics overview
- View all pensioners with detailed information

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server (XAMPP recommended)

## Installation

1. Clone this repository:
   ```bash
   git clone https://github.com/DorineBarchok/Pension-project.git
   ```

2. Place the project in your web server directory (e.g., `htdocs` for XAMPP)

3. Create a MySQL database named `digitalized_pensionsystem`

4. Import the database schema:
   - Create the `admin` table:
     ```sql
     CREATE TABLE admin (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
     );
     ```
   - Create the `pensioners` table:
     ```sql
     CREATE TABLE pensioners (
       id INT AUTO_INCREMENT PRIMARY KEY,
       full_name VARCHAR(100) NOT NULL,
       gender VARCHAR(20),
       age INT,
       id_number VARCHAR(50) NOT NULL,
       phone VARCHAR(20),
       address TEXT,
       pension_amount DECIMAL(10,2),
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
     );
     ```
   - Create the `payments` table:
     ```sql
     CREATE TABLE payments (
       id INT AUTO_INCREMENT PRIMARY KEY,
       pensioner_id INT NOT NULL,
       amount DECIMAL(10,2) NOT NULL,
       payment_date DATE NOT NULL,
       status ENUM('Pending','Paid') NOT NULL DEFAULT 'Pending',
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       INDEX (pensioner_id),
       FOREIGN KEY (pensioner_id) REFERENCES pensioners(id) ON DELETE CASCADE
     );
     ```

5. Update database credentials in `config/db.php` if needed

6. Create an admin user:
   ```sql
   INSERT INTO admin (username, password) 
   VALUES ('admin', '$2y$10$mdFtHtnwkYI4JMFR4W7V9OorrWnWSYtowMOxSyH.NZrA3qFXVEwlC');
   ```
   Default password: `admin123`

## Usage

1. Start your web server and MySQL service
2. Navigate to `http://localhost/digitalized_pension_system/`
3. Login with admin credentials
4. Use the navigation menu to access different features

## Project Structure

```
Digitalized_pension_system/
├── config/
│   └── db.php          # Database configuration
├── pages/
│   ├── dashboard.php   # Main dashboard
│   ├── add_pensioner.php
│   ├── manage_pensioners.php
│   ├── view_pensioners.php
│   ├── edit_pensioner.php
│   ├── delete_pensioner.php
│   ├── payment.php
│   ├── mark_paid.php
│   ├── get_stats.php
│   └── logout.php
├── assets/
│   └── style.css       # Stylesheet
└── index.php           # Login page
```

## License

This project is open source and available for educational purposes.

