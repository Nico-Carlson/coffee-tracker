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
│   └── coffee.css              # Custom responsive stylesheet
├── delete/
│   ├── deleteBrew.php          # Brew deletion handler
│   └── deleteCoffee.php        # Coffee deletion handler
├── includes/
│   ├── auth.php                # Session authentication checks
│   ├── brewNav.php             # Authenticated navigation bar
│   ├── db_connect.example.php  # Database connection template
│   ├── helpers.php             # Input validation, sanitization, formatters
│   └── signInNav.php           # Guest/Public navigation bar
├── brewHistory.php             # Full user brew log
├── coffees.php                 # Coffee inventory & creation
├── editBrew.php                # Brew modification form
├── errors.php                  # Global error display
├── index.php                   # Landing page
├── login.php                   # Authentication login form
├── logout.php                  # Session termination
├── newBrew.php                 # Pour-over parameter entry form
├── newUser.php                 # User registration form
├── schema.sql                  # Database table definitions
└── README.md
```

# Setup & Installation

1. Clone the repository
Bash

```
git clone [https://github.com/](https://github.com/)<your-username>/coffee-tracker.git
cd coffee-tracker
```

2. Configure the database

Import schema.sql into your MySQL/MariaDB server:
```Bash
mysql -u root -p < schema.sql
```

3. Set up database credentials

Copy the template configuration file:
```Bash
cp includes/db_connect.example.php includes/db_connect.php
```

Open includes/db_connect.php in your text editor and update your host, database name, user, and password:
PHP

$host     = '127.0.0.1';
$dbName   = 'wp_miniSite'; // Or your local database name
$user     = 'your_db_user';$password = 'your_db_password';

4. Run the application

Start the built-in PHP development server:
```Bash
php -S localhost:8000
```
Navigate to http://localhost:8000 in your web browser.
