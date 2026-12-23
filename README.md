# demo

This is a demo project using agentic AI.

BrightPath Tuition Centre is a small XAMPP site: a public landing page plus registration and login stored in MySQL.

## Pages

| File | Purpose |
| --- | --- |
| `index.html` | Landing page |
| `register.php` | Create an account |
| `login.php` | Sign in |
| `dashboard.php` | Page shown after login |
| `logout.php` | End the session |
| `config.php` | Database connection and session helpers |

Open the site at [http://localhost/demo/](http://localhost/demo/) while Apache is running.

## Setup

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Clone this repository into the XAMPP web root, for example `C:\xampp\htdocs\demo`.
3. Create the database. In phpMyAdmin, or with the MySQL client:

```sql
CREATE DATABASE IF NOT EXISTS brightpath
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE brightpath;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
```

4. Check `config.php`. It expects the local XAMPP defaults: host `127.0.0.1`, database `brightpath`, user `root`, and an empty password. Change those values if your MySQL login is different.
5. Visit [http://localhost/demo/register.php](http://localhost/demo/register.php), create an account, then sign in.

Passwords are stored with `password_hash()`. The enquiry form on the landing page only checks fields in the browser; it does not save to the database yet.

## Repository

Remote: [https://github.com/sitisalwani/demo](https://github.com/sitisalwani/demo)
