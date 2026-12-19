# Food Ordering System

A PHP and MySQL web application for user authentication, browsing available meals, and placing orders using PDO prepared statements.

## Architecture
- **Presentation:** `register.php`, `login.php`, `order.php`
- **Business Logic:** Input validation, session handling, and server-side total price calculation
- **Data Access:** MySQL database (`food_ordering_db`) with `users`, `meals`, and `orders` tables

## Setup & Run (XAMPP)
1. Copy the project folder into `htdocs`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Import the database schema (`.sql`) into `food_ordering_db` via `phpMyAdmin`.
4. Open the application in your browser and test registration, login, and ordering.