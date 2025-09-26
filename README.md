# ERP System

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

<img width="1366" height="615" alt="image" src="https://github.com/user-attachments/assets/85fb5e9e-6cb6-49ad-b99c-de5c30b992b4" />

<img width="1366" height="615" alt="image" src="https://github.com/user-attachments/assets/ea03e10d-9dc3-43ab-9b7b-60b63ee0d480" />


🔹 Manager Dashboard


<img width="1366" height="616" alt="image" src="https://github.com/user-attachments/assets/2be2f562-e631-4931-af10-ac2847cdb685" />

<img width="1364" height="616" alt="image" src="https://github.com/user-attachments/assets/2391bb52-47f2-4fa9-944e-5abb3dd52c60" />


🔹 Sales Dashboard

<img width="1366" height="611" alt="image" src="https://github.com/user-attachments/assets/1e299904-f803-4b50-8516-c5ee58023221" />

<img width="1366" height="613" alt="image" src="https://github.com/user-attachments/assets/fb6b7cb6-eef0-4179-aa60-9f6de5f275ee" />

<img width="1366" height="613" alt="image" src="https://github.com/user-attachments/assets/7abab088-af0b-4db7-9db9-0fbec5c37274" />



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
