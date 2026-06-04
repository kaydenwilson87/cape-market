# Cape Market

Cape Market is a C2C e-commerce marketplace website that allows users to buy and sell products online. The platform allows normal users to browse products, add products to a cart, place orders, and create their own product listings. Admin users can manage users, manage products, and view marketplace statistics.

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP / Apache
- phpMyAdmin
- VS Code

## Main Features

- User registration and login
- Password hashing
- User sessions
- User profile dropdown
- Users can buy and sell products
- Product image uploads
- Product categories
- Search, filter, and sort products
- Dynamic cart using PHP sessions
- Checkout and order saving
- My Orders page
- Admin dashboard
- User management
- Product management
- Marketplace statistics
- Responsive design for desktop, tablet, and mobile

## Database Name

cape_market

## Important Database Tables

- users
- products
- categories
- orders
- order_items

## Test Accounts

Admin Account:
Email: admin@test.com
Password: Password123

Normal User Account:
Email: user@test.com
Password: Password123

Buyer User Account:
Email: buyer@test.com
Password: Password123

## How to Run Locally

1. Start XAMPP.
2. Start Apache and MySQL.
3. Place the project folder inside:

   C:\xampp\htdocs\cape-market

4. Open phpMyAdmin:

   http://localhost/phpmyadmin

5. Create a database called:

   cape_market

6. Import the SQL file from:

   database/cape_market.sql

7. Open the website in a browser:

   http://localhost/cape-market

## Admin Access

Only users with the role `admin` can access the admin dashboard.

Admin dashboard path:

http://localhost/cape-market/admin/dashboard.php

## Notes

This website was coded from scratch using VS Code. No CMS tools such as WordPress, Wix, Shopify, or Joomla were used.