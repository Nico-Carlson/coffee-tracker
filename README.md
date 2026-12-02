# Pour-Over Coffee Tracker

A web application built with vanilla PHP, MySQL/MariaDB, and custom CSS to log coffees, dial in brew parameters, and track brew history across seven brew methods.

---

## Features

- **Bean Management:** Add and delete coffees with roaster, roast level, process, tasting notes, and an optional bag photo.
- **Brew Logging:** Record method, dose, water weight, water temperature (°F), grind size, bloom time, total time, rating (1–5), and notes.
- **Brew History:** Review, edit, and delete past brews.
- **Metrics Dashboard:** Brew count, average rating, brew ratio, and flow rate, broken down by roast and by coffee, with a date range filter.
- **Admin Settings:** Admins set the default brew values for each method.
- **Images in the Database:** Bag photos are validated, resized with PHP GD, stored as BLOBs, and served only to their owner.
- **Security:** Bcrypt password hashing, prepared statements, output escaping, and CSRF tokens on state-changing forms.
- **Responsive UI:** Layouts for desktop, tablet, and phone.

---

## Tech Stack

- **Backend:** PHP 8.x (native PDO)
- **Database:** MySQL / MariaDB
- **Frontend:** Vanilla HTML5, CSS3

---

## Screenshots

### Coffee Inventory
![Coffees Dashboard](docs/screenshots/newBrew.png)

### Brew History
![Brew History Log](docs/screenshots/brewHistory.png)

### Logging a New Brew
![New Brew Form](docs/screenshots/coffeeList.png)

---

## Project Structure

```text
├── assets/
│   └── coffee.css              # Responsive stylesheet
├── database/
│   ├── migrations/             # Numbered SQL migrations
│   └── seeds/DemoSeeder.php    # Demo data (CLI only)
├── delete/
│   ├── deleteBrew.php          # Brew deletion handler
│   └── deleteCoffee.php        # Coffee deletion handler
├── docs/screenshots/           # README images
├── includes/
│   ├── auth.php                # Login and admin checks
│   ├── brewNav.php             # Logged-in navigation
│   ├── db_connect.example.php  # Database connection template
│   ├── helpers.php             # Validation, escaping, CSRF, image processing
│   └── signInNav.php           # Guest navigation
├── admin.php                   # Per-method brew defaults (admins)
├── brewHistory.php             # Brew log
├── coffees.php                 # Coffee list and creation
├── editBrew.php                # Edit a brew
├── errors.php                  # Error page
├── image.php                   # Serves bag photos to their owner
├── index.php                   # Landing page
├── login.php                   # Log in
├── logout.php                  # Log out
├── metrics.php                 # Metrics dashboard
├── newBrew.php                 # New brew form
├── newUser.php                 # Registration
├── schema.sql                  # Tables and brew method seed data
├── DEVLOG.md                   # Decisions and gotchas
└── README.md
```

## Setup

Requires PHP 8.x with the `pdo_mysql`, `gd` and `fileinfo` extensions, and MySQL or MariaDB.

1. Clone the repository:

```bash
git clone https://github.com/Nico-Carlson/coffee-tracker.git
cd coffee-tracker
```

2. Create the database and load the schema:

```bash
mysql -u root -p -e "CREATE DATABASE wp_miniSite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p wp_miniSite < schema.sql
```

3. Copy the connection template, then edit it with your database name, user and password:

```bash
cp includes/db_connect.example.php includes/db_connect.php
```

4. Start the server and open <http://localhost:8000>:

```bash
php -S localhost:8000
```

With XAMPP on Linux, use `/opt/lampp/bin/mysql` and `/opt/lampp/bin/php`.

### Optional

Load demo data (creates the user `demo` with password `demo-password-123`; local use only):

```bash
php database/seeds/DemoSeeder.php
```

Make a registered user an admin, then log in again:

```sql
UPDATE tblUser SET isAdmin = 1 WHERE username = 'your_username';
```