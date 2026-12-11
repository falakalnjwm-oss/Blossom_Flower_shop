Blossom Flower Shop

Project Description

Blossom is a flower shop website where customers can create accounts, log in, view flowers and bouquets, and place orders. The admin can manage products and customer orders.

Requirements

* XAMPP
* Apache
* MySQL
* Web Browser

How to Run the Project

1. Copy the Blossom folder into C:\xampp\htdocs\.
2. Open XAMPP and start Apache and MySQL.
3. Open http://localhost/phpmyadmin.
4. Create a database named blossom_db.
5. Import the blossom_db.sql file into the database.
6. Check the database connection settings in config/database.php.
7. Open the website at:

http://localhost/blossom/Index.html

Main Pages

* Index.html: Home page.
* about.html: About the shop.
* flowers.php: Displays flowers and bouquets.
* register.php: Creates a new account.
* account.php: Login page.
* order.php: Place an order.

Admin Account

To access the admin pages:

1. Create an account using the Register page.
2. Open phpMyAdmin and select blossom_db.
3. Open the SQL tab and run this command. Replace the example email with the email used during registration:

UPDATE users
SET role = 'admin'
WHERE email = 'your-email@example.com';

4. Log out and log in again.
5. Open the admin page:

http://localhost/blossom/admin/products.php

The instructor can create their own account and use the same steps to get admin access. They can choose their own email and password.

Admin Pages

* products.php: View all products.
* add_product.php: Add a new product.
* edit_product.php: Edit product information.
* delete_product.php: Delete a product.
* orders.php: View customer orders.
* edit_order.php: View order details and update order status.
* delete_order.php: Delete an order.

Database Tables

The database contains four tables:

* users: Stores customer and admin accounts.
* products: Stores flowers and bouquets.
* orders: Stores customer orders.
* order_items: Stores the products included in each order.

Notes

* Product images are stored in the img folder.
* PHP and PDO are used for database connection.
* Passwords are stored as hashed values.
* The project runs locally using XAMPP.