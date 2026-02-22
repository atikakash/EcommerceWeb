# eCommerce Website Specification - Core PHP MVC

## 1. Project Overview

**Project Name:** ShopMax - Ecommerce Website  
**Project Type:** Full-stack eCommerce Web Application  
**Technology Stack:** Core PHP (No Framework), MySQL, PDO, Bootstrap 5  
**Architecture:** MVC (Model-View-Controller)  
**Target Users:** Online shoppers and store administrators

---

## 2. UI/UX Specification

### Color Palette
- **Primary:** #2563eb (Blue)
- **Primary Dark:** #1d4ed8
- **Primary Light:** #3b82f6
- **Secondary:** #10b981 (Emerald Green)
- **Accent:** #f59e0b (Amber)
- **Dark:** #1f2937
- **Light:** #f9fafb
- **White:** #ffffff
- **Gray Light:** #e5e7eb
- **Gray:** #6b7280
- **Error:** #ef4444
- **Success:** #22c55e
- **Warning:** #f59e0b

### Typography
- **Primary Font:** 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif
- **Heading Font:** 'Poppins', sans-serif (Google Font)
- **Body Font Size:** 16px
- **Heading Sizes:** H1: 2.5rem, H2: 2rem, H3: 1.5rem, H4: 1.25rem

### Spacing System
- **Base Unit:** 0.25rem (4px)
- **Section Padding:** 4rem (top/bottom)
- **Card Padding:** 1.5rem
- **Component Margin:** 1rem

### Responsive Breakpoints
- **Mobile:** < 576px
- **Tablet:** 576px - 991px
- **Desktop:** >= 992px

---

## 3. Database Schema

### Tables

#### users
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| first_name | VARCHAR(50) | NOT NULL |
| last_name | VARCHAR(50) | NOT NULL |
| email | VARCHAR(100) | UNIQUE, NOT NULL |
| password | VARCHAR(255) | NOT NULL |
| phone | VARCHAR(20) | NULL |
| address | TEXT | NULL |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

#### admins
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| username | VARCHAR(50) | UNIQUE, NOT NULL |
| email | VARCHAR(100) | UNIQUE, NOT NULL |
| password | VARCHAR(255) | NOT NULL |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

#### categories
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(100) | NOT NULL |
| slug | VARCHAR(100) | UNIQUE, NOT NULL |
| description | TEXT | NULL |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

#### products
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(200) | NOT NULL |
| slug | VARCHAR(200) | UNIQUE, NOT NULL |
| description | TEXT | NULL |
| price | DECIMAL(10,2) | NOT NULL |
| quantity | INT | DEFAULT 0 |
| image | VARCHAR(255) | NULL |
| category_id | INT | FOREIGN KEY -> categories(id) |
| status | ENUM('active', 'inactive') | DEFAULT 'active' |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

#### carts
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| user_id | INT | FOREIGN KEY -> users(id), NULLABLE |
| session_id | VARCHAR(100) | NULL (for guest users) |
| product_id | INT | FOREIGN KEY -> products(id) |
| quantity | INT | DEFAULT 1 |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

#### orders
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| user_id | INT | FOREIGN KEY -> users(id) |
| order_number | VARCHAR(50) | UNIQUE, NOT NULL |
| total_amount | DECIMAL(10,2) | NOT NULL |
| shipping_name | VARCHAR(100) | NOT NULL |
| shipping_email | VARCHAR(100) | NOT NULL |
| shipping_phone | VARCHAR(20) | NOT NULL |
| shipping_address | TEXT | NOT NULL |
| status | ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') | DEFAULT 'pending' |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

#### order_items
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| order_id | INT | FOREIGN KEY -> orders(id) |
| product_id | INT | FOREIGN KEY -> products(id) |
| product_name | VARCHAR(200) | NOT NULL |
| product_price | DECIMAL(10,2) | NOT NULL |
| quantity | INT | NOT NULL |
| subtotal | DECIMAL(10,2) | NOT NULL |

---

## 4. Functionality Specification

### Frontend Features

#### Authentication
- User registration with validation (first_name, last_name, email, password)
- User login with session handling
- Logout functionality
- Password hashing using password_hash()
- Session-based authentication

#### Shopping
- Browse products on home page (featured products)
- Shop page with all products
- Pagination (12 products per page)
- Category filtering
- Search functionality
- Product details page

#### Cart
- Add to cart (with quantity)
- Update quantity in cart
- Remove items from cart
- Calculate total price
- Cart persists for logged-in users

#### Checkout & Orders
- Checkout form (shipping info)
- Order creation
- Order confirmation page
- User dashboard (view orders)
- Edit profile

### Admin Panel Features

#### Authentication
- Separate admin login
- Secure authentication with password_hash()
- Session-based auth

#### Dashboard
- Total users count
- Total products count
- Total orders count
- Total revenue

#### Product Management
- Add product (name, description, price, quantity, category, image)
- Edit product
- Delete product
- Image upload with validation

#### Category Management
- Add category
- Edit category
- Delete category
- View all categories

#### Order Management
- View all orders
- View order details
- Update order status

#### User Management
- View all users
- View user details

---

## 5. Security Requirements

1. **Password Hashing:** Use password_hash() for all passwords
2. **Prepared Statements:** Use PDO prepared statements for all queries
3. **Input Validation:** Validate all user inputs
4. **Input Sanitization:** Sanitize all outputs
5. **CSRF Protection:** Generate and validate CSRF tokens
6. **Session Security:** Secure session configuration
7. **File Upload:** Validate file types and sizes

---

## 6. Folder Structure

```
/EcommerceWeb
    /app
        /controllers
            HomeController.php
            ShopController.php
            ProductController.php
            CartController.php
            AuthController.php
            OrderController.php
            UserController.php
            AdminController.php
        /models
            Database.php
            User.php
            Admin.php
            Category.php
            Product.php
            Cart.php
            Order.php
        /views
            /frontend
                /layouts
                    header.php
                    footer.php
                /home
                    index.php
                /shop
                    index.php
                /product
                    details.php
                /cart
                    index.php
                /checkout
                    index.php
                    success.php
                /auth
                    login.php
                    register.php
                /user
                    dashboard.php
                    profile.php
                    orders.php
                    order_details.php
            /admin
                /layouts
                    header.php
                    sidebar.php
                    footer.php
                /dashboard
                    index.php
                /products
                    index.php
                    create.php
                    edit.php
                /categories
                    index.php
                    create.php
                    edit.php
                /orders
                    index.php
                    details.php
                /users
                    index.php
                /auth
                    login.php
    /config
        database.php
    /public
        /assets
            /css
                style.css
            /js
                main.js
            /images
                /products
                /uploads
    index.php
    .htaccess
```

---

## 7. Acceptance Criteria

1. ✅ User can register and login
2. ✅ User can browse products
3. ✅ User can filter by category
4. ✅ User can search products
5. ✅ User can add products to cart
6. ✅ User can update cart quantity
7. ✅ User can remove items from cart
8. ✅ User can checkout and place order
9. ✅ User can view order history
10. ✅ Admin can login
11. ✅ Admin can manage products
12. ✅ Admin can manage categories
13. ✅ Admin can view and update orders
14. ✅ All forms use CSRF protection
15. ✅ All queries use prepared statements
16. ✅ Responsive design works on all devices
