# ShopMax - Ecommerce Website

A full-stack eCommerce web application built with Core PHP using MVC architecture.

## Features

### Frontend
- User registration and authentication
- Browse products (home & shop pages)
- Category filtering
- Search functionality
- Product details
- Shopping cart (add, update, remove items)
- Checkout and order placement
- User dashboard (orders, profile)

### Admin Panel
- Admin authentication
- Dashboard with stats (users, products, orders, revenue)
- Product management (create, edit, delete)
- Category management (create, edit, delete)
- Order management (view, update status)
- User management

## Tech Stack

- **PHP** (Core PHP - No Framework)
- **MySQL** (Database)
- **PDO** (Database Access)
- **Bootstrap 5** (UI Framework)
- **MVC Architecture**

## Installation

1. **Start XAMPP** - Ensure Apache and MySQL are running

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a database named `shopmax_db`
   - Import `database.sql`

3. **Configure Database**
   - Edit `config/database.php` if needed
   - Default credentials: `root` / no password

4. **Access the Site**
   - Frontend: http://localhost/EcommerceWeb/
   - Admin: http://localhost/EcommerceWeb/admin

## Default Admin Login

Check the `database.sql` file or create an admin user directly in the database.

## Project Structure

```
/EcommerceWeb
    /app
        /controllers    - PHP controllers
        /models         - Database models
        /views          - Frontend & Admin views
    /config             - Database configuration
    /public             - Static assets (CSS, JS, images)
    index.php           - Main entry point
    .htaccess           - URL rewriting
```

## Security

- Password hashing with `password_hash()`
- PDO prepared statements
- Input validation & sanitization
- CSRF token protection
- Session-based authentication

## License

MIT
