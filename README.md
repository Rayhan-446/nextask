# NexTask

NexTask is a task management web application I built for my Cybersecurity Lab at Bangladesh University of Business and Technology. Users can register, sign in, create tasks with due dates, and see their own tasks on a dashboard. I made the application deliberately vulnerable so I could study how common web security flaws arise in an app I had built myself.

> **Educational use only.** Run NexTask in an isolated local lab with disposable accounts and test data. Keep it off public servers.

## Features

- User registration, login, and logout
- Dashboard with task counts and recent tasks
- Task creation and a task list for each signed-in user
- Due dates and a dashboard summary based on those dates
- A deliberately vulnerable environment for studying web application security

## What I learned from the security assessment

In my lab report, I traced each finding from the application behavior back to the code that caused it. I learned to check how the server handles database input, what the browser renders, and how the application verifies the intent of a signed-in user.

| Finding | What I learned | How I would mitigate it |
| --- | --- | --- |
| **SQL injection (SQLi)** | When user input is assembled into a SQL statement, it can change what the database executes. The impact depends in part on the permissions of the database account. | Use prepared statements with bound parameters for all user input. Validate fields on the server and grant the application account only the database permissions it needs. |
| **Cross-site scripting (XSS)** | Reflected XSS comes from input returned in a response. Stored XSS can persist in saved content and affect people who view it later. Both showed me to check where the app displays untrusted content. | Encode output for the context where it appears, such as HTML text or an attribute. Add a restrictive Content Security Policy as another layer of defense. |
| **Cross-site request forgery (CSRF)** | A browser can attach a session cookie to a request the user never intended to make. A valid session establishes who is signed in, while account changes also need protection against unwanted requests. | Validate an anti-CSRF token on state-changing requests, set an appropriate `SameSite` cookie policy, and require re-authentication for sensitive account changes. |

The assessment also taught me to use PHP’s `password_hash()` and `password_verify()` for password storage and verification. I would apply these controls across the app and retest the signup, login, and task flows after making changes. The repository contains the lab version. The mitigations above describe the hardening work proposed in the assessment.

## Technologies used

- PHP with MySQLi
- MariaDB / MySQL
- Apache2
- HTML, CSS, and JavaScript
- Kali Linux for the lab environment

## Requirements

- Apache2 and PHP with the MySQLi extension (`php-mysql` on Debian/Kali)
- MariaDB or MySQL running locally
- Git

The Apache paths and service commands below are for a Debian-based lab machine using MariaDB.

## Installation guide

### 1. Clone the repository

```bash
git clone https://github.com/Rayhan-446/nextask.git
cd nextask
```

### 2. Copy the application to Apache’s document root

Run these commands from the cloned repository. They keep the Git checkout and database dump outside the web root.

```bash
sudo install -d /var/www/html/nextask/includes
sudo install -m 644 ./*.php /var/www/html/nextask/
sudo install -m 644 includes/db.php /var/www/html/nextask/includes/db.php
```

### 3. Start Apache and MariaDB

```bash
sudo systemctl start apache2 mariadb
sudo systemctl status apache2 mariadb
```

To have the services start when the lab VM boots, run `sudo systemctl enable apache2 mariadb`.

## Database setup

### 4. Open the database console

```bash
sudo mysql
```

### 5. Create the database and tables

The schema below matches the login, registration, and task queries in the repository. It starts with empty tables so you can register a new lab account.

```sql
CREATE DATABASE nextask CHARACTER SET utf8mb4;
USE nextask;

CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE tasks (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    due_date DATE,
    user_id INT
);
```

The [short import guide](SETUP.md) describes the bundled MariaDB dump, which replaces the application tables and imports sample rows. Use the empty schema above for a fresh lab setup.

### 6. Create a local database account and verify the tables

Choose a local database password and use the same value in the PHP connection settings.

```sql
CREATE USER 'nextask_user'@'localhost' IDENTIFIED BY 'replace-with-your-local-password';
GRANT SELECT, INSERT ON nextask.* TO 'nextask_user'@'localhost';

SHOW TABLES;
SELECT COUNT(*) AS users_count FROM users;
SELECT COUNT(*) AS tasks_count FROM tasks;
EXIT;
```

## Database configuration

Edit the connection file Apache uses.

```bash
sudo nano /var/www/html/nextask/includes/db.php
```

```php
<?php

$conn = mysqli_connect(
    'localhost',
    'nextask_user',
    'replace-with-your-local-password',
    'nextask'
);

if (!$conn) {
    die('Database connection failed.');
}
```

## Set permissions

On Debian/Kali, allow Apache’s `www-data` group to read the connection file.

```bash
sudo chown root:www-data /var/www/html/nextask/includes/db.php
sudo chmod 640 /var/www/html/nextask/includes/db.php
```

## Open the project and sign in

1. Visit `http://localhost/nextask/` in your lab VM.
2. Register a disposable lab account and sign in with its email address.
3. Create a task with a due date. Check that it appears in your task list and on the dashboard.

The original lab guide included a seeded admin account. The current checkout uses email login and gives accounts the same task screens.

## GitHub upload guide

The cloned repository already has its GitHub remote configured. To save and push a README update, run these commands from the clone using an account with write access.

```bash
git add README.md
git commit -m "Update NexTask README"
git push origin main
```

## Author

Rayhan  
CSE Student  
Bangladesh University of Business and Technology
