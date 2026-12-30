# Jutta: Shoe Marketplace

Jutta is a shoe marketplace where people can sign up as a buyer or a seller. Sellers list shoes, and buyers search, review and order them. We built it as a team for a class project in fall 2025.

It's written in plain PHP, JavaScript and CSS with a MySQL/MariaDB database, and no frameworks.

## What it does

**Buyers**
- Browse men's, women's and kids' shoes
- Filter by type, size, color and price, and search from the home page
- Rate and review shoes
- Add shoes to a cart, check out and get a printable receipt

**Sellers**
- List shoes with a price, sizes, color and location
- Have a profile page showing all their listings, and delete the ones they no longer want

**Accounts**
- Passwords are hashed, and sign-up requires a strong one
- Users are logged out after 5 minutes without activity
- Each user can see their own logins, logouts and orders

## How checkout works

The browser sends the product IDs and quantities, and the server looks up the prices in the database. The order, its items and the activity log entry are saved in one transaction, so a failed checkout doesn't leave half an order behind.

## Tech

- **Back end:** PHP with PDO prepared statements
- **Front end:** HTML, CSS, JavaScript
- **Database:** MySQL / MariaDB

## Running it

The easiest way is with [XAMPP](https://www.apachefriends.org/).

1. Put this folder in `htdocs` and start Apache and MySQL.
2. In phpMyAdmin, create a database called `jutta_marketplace` and import `jutta_marketplace.sql`.
3. If your MySQL login isn't the XAMPP default, change it in `config.php`.
4. Open http://localhost/jutta-marketplace

Demo accounts, for local use only:

| Role | Username | Password |
|---|---|---|
| Seller | `demo_seller` | `DemoPass123!` |
| Buyer | `demo_buyer` | `DemoPass123!` |

## Not finished yet

- Checkout is a demo. No payment is taken, so don't enter a real card number.
- The contact form shows a thank-you message but doesn't send anything.
- Password reset is only a placeholder.
