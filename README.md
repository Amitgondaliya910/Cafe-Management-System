# Cafe Management System (CafePremium)

A full-stack **Cafe Management System** built with **PHP, MySQL, Bootstrap 5, and JavaScript**, featuring role-based portals for **Admin, Staff, and Customers** with live order tracking, menu catalog management, table management, analytics, and customer reviews.

---

## Key Features

### Public Website
- **Home Page (`index.php`):** Featured categories, active offers, and customer reviews showcase.
- **Menu (`menu.php`):** Interactive menu browsing with categories, item details, and pricing.
- **Gallery (`gallery.php`):** Cafe ambience, kitchen, events, and food showcase.
- **About & FAQs (`about.php`, `faqs.php`):** Brand story and frequently asked questions.
- **Contact (`contact.php`):** Customer inquiry form saved directly to the database.

### Customer Portal (`customer/`)
- **Authentication (`auth/`):** Customer registration (`customer_register.php`), BCrypt-secured login (`login.php`), password reset flow (`forgot-password.php`, `reset-password.php`), and logout (`logout.php`).
- **Ordering (`customer_menu.php`, `place_order.php`):** Browse items and place orders online.
- **Live Order Tracking (`my_orders.php`, `check_status.php`, `get_customer_orders.php`, `cancel_order.php`):** Track live order status and cancel eligible orders.
- **Profile Management (`profile.php`, `view_profile.php`, `update_profile.php`):** View and update personal details and profile photo.
- **Reviews (`includes/review_modal.php`, `includes/submit_review.php`):** Submit ratings and feedback.

### Staff Portal (`staff/`)
- **Table Dashboard (`s_dashboard.php`):** Monitor cafe table occupancy (`cafe_tables`).
- **Live Order Queue (`manage_orders.php`, `get_live_orders.php`):** Real-time incoming orders via AJAX with status updates.
- **Order History (`order_history.php`):** Review completed and historical orders.

### Admin Portal (`admin/`)
- **Dashboard & Analytics (`dashboard.php`, `analytics.php`):** Overview KPIs and sales/performance insights.
- **Catalog & Categories (`catalog.php`, `categories.php`):** Manage menu items, pricing, availability, and categories.
- **Order & Customer Management (`orders.php`, `customers.php`):** Oversee all orders and registered users.
- **Gallery & Messages (`gallery.php`, `messages.php`):** Manage cafe gallery images and view customer contact messages.

---

## Tech Stack

- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Font Awesome 6, Vanilla JavaScript (AJAX / Fetch)
- **Backend:** Core PHP (MySQLi Prepared Statements, `password_hash` / `password_verify` with BCrypt, session-based role authorization)
- **Database:** MySQL / MariaDB (`cafe_management`) — 12 tables:
  `users`, `categories`, `menu_items`, `offers`, `offer_items`, `cafe_tables`, `orders`, `order_items`, `order_history`, `customer_reviews`, `gallery`, `contact_messages`
- **Local Server:** XAMPP (Apache + MySQL)

---

## Project Structure

```text
Cafe_management/
├── admin/                  # Admin dashboard, catalog, categories, orders, analytics, gallery, messages
├── staff/                  # Staff live order queue, table status, order history
├── customer/               # Customer dashboard, menu, orders, profile management
├── auth/                   # Login, registration, password reset, logout, terms & privacy
├── includes/               # Shared DB connection, header, footer, review modal & handler
├── assets/                 # CSS, JS, and static site/gallery images
├── uploads/                # Menu item images and user profile uploads (profiles/ ignored in Git)
├── index.php               # Landing page
├── menu.php                # Public menu page
├── gallery.php             # Public gallery page
├── about.php               # About page
├── faqs.php                # FAQs page
├── contact.php             # Contact page
├── place_order.php         # Order placement handler
├── dfd_diagram.php         # Data Flow Diagram reference page
└── cafe_management (2).sql # MySQL database schema & seed data
```

---

## Local Setup Guide (XAMPP)

1. **Clone the repository** into your XAMPP `htdocs` directory:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Amitgondaliya910/Cafe-Management-System.git
   ```

2. **Start Apache and MySQL** from the **XAMPP Control Panel**.

3. **Create and import the database:**
   - Open `http://localhost/phpmyadmin` in your browser.
   - Create a new database named `cafe_management`.
   - Select `cafe_management`, go to the **Import** tab, and import `cafe_management (2).sql`.

4. **Verify database configuration** in `includes/db.php`:
   ```php
   $host = 'localhost';
   $dbname = 'cafe_management';
   $username = 'root';
   $password = '';
   ```

5. **Ensure upload directory exists:**
   - Make sure `uploads/profiles/` exists inside the project root for customer profile photo uploads.

6. **Run the project** in your browser:
   ```text
   http://localhost/Cafe-Management-System/
   ```

---

## Role Access Notes

- **Customer:** Register a new account via `auth/customer_register.php` and sign in at `auth/login.php`.
- **Admin & Staff:** Seeded accounts (`admin@cafepremium.com` and `staff@cafepremium.com`) are included in `cafe_management (2).sql` for local testing.

---

## Author

- **Amit Gondaliya** — [GitHub](https://github.com/Amitgondaliya910)
