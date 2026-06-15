# Restaurant Management System

## Overview
This project is a **Restaurant Management System** built using Laravel. It provides functionality for administrators to manage restaurant operations efficiently, including categories, menus, contact information, and orders. For users, the website serves as an online platform to explore the restaurant menu and place food orders, making it easy to enjoy the restaurant's offerings from anywhere.

---

## Features
- **Category Management**: Admins can create, update, and delete categories for organizing the menu.
- **Menu Management**: Add, edit, and delete menu items with details like pricing, description, and categories.
- **Contact Management**: Manage the restaurant's contact information, including phone numbers, addresses, working hours, and social media handles.
- **Order Management**: View and process customer orders efficiently.
- **Explore Menu**: Customers can browse the restaurant's menu, filter by categories, and view detailed information about each item.
- **Online Food Ordering**: Users can add menu items to their cart, place orders online, and receive confirmation for their orders.
- **Responsive Design**: The website is fully responsive, ensuring it works seamlessly on all devices.
- **Dynamic Content**: Admins can update information like working hours, addresses, and phone numbers dynamically.

---

## Tools & Technologies Used
- **Laravel Framework**: PHP framework for building robust web applications.
- **MySQL**: Database for storing restaurant data (menus, orders, contact info, etc.).
- **AdminLTE 3**: For the admin dashboard interface.
- **HTML5 & CSS3**: For building the front-end structure and design.
- **JavaScript & jQuery**: For interactive elements and dynamic behavior.
- **Bootstrap**: For responsive design and layout.

---

## Libraries Used
- **ezyang/htmlpurifier**: Standards-compliant HTML filter written in PHP.
- **intervention/image-laravel**: Laravel integration of Intervention Image for image manipulation.
- **yajra/laravel-datatables-oracle**: jQuery DataTables API for Laravel.
- **stripe/stripe-php**: Stripe PHP library for payment processing.

---

## How to Run This Project on Your Local Machine

### **Step 1: Clone the Repository**
```bash
git clone https://github.com/seddik1212/restaurant-management-system.git
cd restaurant-management-system
```

### **Step 2: Install Dependencies**
```bash
composer install
```

### **Step 3: Set Up the Environment**
1. Copy `.env-example` to `.env`:
```bash
copy .env-example .env
```
2. Generate app key:
```bash
php artisan key:generate
```
3. Configure your `.env` file:
```plaintext
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_restaurant
DB_USERNAME=root
DB_PASSWORD=

STRIPE_SECRET=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret
GOOGLE_MAPS_API_KEY=your_google_maps_api_key
```

### **Step 4: Set Up the Database**
1. Create a new MySQL database named `laravel_restaurant`.
2. Run migrations:
```bash
php artisan migrate:fresh
```

### **Step 5: Storage Link**
```bash
php artisan storage:link
```

### **Step 6: Start the Application**
```bash
php artisan serve
```
Visit the application at `http://127.0.0.1:8000`.

### **Step 7: Create an Admin User**
1. Edit `database/seeders/UserSeeder.php` and set your credentials.
2. Run:
```bash
php artisan db:seed --class=UserSeeder
```

---

## Security
Best practices are employed according to the latest Laravel 11 documentation, including proper data encryption and authentication to ensure security and privacy of user data.

---

## Credits
- **BootstrapDash**: Admin dashboard template.
- **Templatemagic**: Front-end template inspiration.