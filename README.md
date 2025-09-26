ERP System

A Role-Based ERP (Enterprise Resource Planning) System built with Laravel 🚀.
This system is designed for small to medium-sized businesses to efficiently manage daily operations. It provides separate dashboards and features based on user roles:

👤 User Roles

Admin: Full system access with advanced reporting & activity monitoring.

Manager: Manages products, vendors, purchases, and customers.

Salesperson: Handles sales processing and invoice generation.

📊 Key Features

Role-Based Dashboards (Admin, Manager, Salesperson)

Customer, Vendor & Product Management

Sales & Invoice Management (with PDF download option)

Stock & Inventory Reports

Purchases Management

Secure Authentication & Role Permissions (via Laravel middleware)

🛠️ Tech Stack

Framework: Laravel

Frontend: Blade Templates, Bootstrap/Tailwind (as per your design)

Database: MySQL

Authentication: Laravel Breeze / Fortify (role-based)

📷 Screenshots


🔹 Admin Dashboard

<img width="1364" height="614" alt="image" src="https://github.com/user-attachments/assets/957362c3-4eb9-4c38-8e85-789032339f39" />



🔹 Manager Dashboard

🔹 Sales Dashboard

🚀 Getting Started

Clone the repository

git clone https://github.com/your-username/erp-system.git
cd erp-system


Install dependencies

composer install
npm install && npm run dev


Configure environment

cp .env.example .env
php artisan key:generate


Run migrations & seeders

php artisan migrate --seed


Start the server

php artisan serve

🔐 Default Roles (Seeder)

Admin → Full access

Manager → Manage products, vendors, purchases, customers

Salesperson → Sales & invoices

📌 Conclusion

This ERP is a full-fledged, role-based system that helps businesses streamline operations like sales, inventory, vendors, and reporting — all in one platform.
