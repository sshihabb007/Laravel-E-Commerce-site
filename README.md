<div align="center">
  <h1>📱 Shihab Smartphone Shop</h1>
  <p>A fully functional E-commerce application for discovering, managing, and purchasing modern smartphones.</p>
  <p><b>Developer:</b> MEHEDI HASAN SHIHAB (sshihabb007)</p>
</div>

---

## 🌟 Overview
Shihab Smartphone Shop is a premium web application designed to handle the browsing and purchasing of mobile devices. Originally built using raw PHP, SQL, Javascript, AJAX, and CSS, the entire architecture has been meticulously migrated to the modern **Laravel** MVC Framework.

It features a responsive, dynamic UI complete with advanced search, brand filtering, modern dropdowns powered by `Choices.js`, and comprehensive user/admin functionality.

## ✨ Features

### 🛒 For Customers
- **Authentication:** Secure Login and Registration system.
- **Product Discovery:** Browse hundreds of smartphones.
- **Advanced Search:** Real-time search bar to filter phones by Model Name.
- **Brand Filtering:** Dedicated sidebar to isolate phones from specific manufacturers (e.g., Xiaomi, Apple, Asus).
- **Shopping Cart:** Add products to a persistent shopping cart.
- **Order Tracking:** Checkout and view your complete "Order History".
- **Profile Management:** Update personal details like First Name, Last Name, and Phone Number.

### 🛡️ For Administrators
- **Global Order Overview:** View the "Order By User" panel to track all purchases happening across the site.
- **Inventory Management (Add Product):** Add new smartphones into the database utilizing a sleek, searchable `Choices.js` dropdown menu.
- **Inventory Editing (Update Product):** Seamlessly find and modify existing models in the database.

## 🛠️ Technology Stack
- **Backend:** Laravel Framework (PHP)
- **Frontend:** HTML5, Vanilla CSS (`hp.css`), Blade Templating Engine
- **Database:** MySQL (Eloquent ORM Migrations & Seeders)
- **UI Enhancements:** Choices.js (for premium interactive dropdowns)

---

## 🚀 Quick Start & Installation

1. **Clone/Download the Repository** into your local server environment (e.g., XAMPP `htdocs`).
2. **Configure Environment:** Ensure your `.env` file matches your local MySQL database credentials.
3. **Run Migrations & Seeders:** 
   Execute the following command to build the database tables and automatically import all the smartphones, brands, and default users:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. **Start the Server:**
   ```bash
   php artisan serve
   ```
   Navigate to `http://localhost:8000` in your web browser.

## 🔑 Default Login Credentials
A default Administrator account is automatically generated when you run the database seeder.

- **Email:** `admin@shihab.com`
- **Password:** `password`

*(Using this account will unlock the "Add Product", "Update Product", and "Order By User" administrative tabs in the navigation bar).*

---
*Built with ❤️ by Mehedi Hasan Shihab.*
