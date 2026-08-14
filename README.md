# ☕ POS Coffee Shop System

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

A modern **Point of Sale (POS)** and Inventory Management Application tailored for coffee shops, built using **Laravel 11**, featuring a sleek **Neo-Espresso Dark Mode UI** and a **Sanctum-Protected RESTful API**.

---

## 🌟 Key Features

### 🛒 Real-Time POS Kasir
- **Interactive Cart System**: Automatic price calculations, item quantity adjustment, and change calculations.
- **Payment Options**: Supports **Cash** and **QRIS** payments.
- **Receipt Printing**: Dedicated thermal receipt view (`/kasir/{transaksi}/print`).

### 📦 Product & Stock Management
- **Product Management**: Full CRUD capabilities with high-resolution image upload support.
- **Quick Stock Adjustments**: Instant stock updates with audit trail logging.
- **Audit Logs**: Every stock movement is tracked in `stok_logs` with timestamps and handler ID.

### 📊 Analytics & Reporting
- **Live KPI Dashboard**: Overview of today's total sales, transaction counts, products, and categories.
- **Low Stock Warning**: Automated alerts for products with stock $\le 10$ units.
- **Sales Trend Charts**: Interactive 7-day sales trends & category distributions powered by Chart.js.
- **Excel Export**: Export sales reports directly to `.xlsx` format.

### 🔒 Security & Performance
- **Race Condition Prevention**: Atomic transactions with `lockForUpdate()` preventing negative stock during concurrent checkouts.
- **Optimized Queries**: Single `groupBy` aggregate query for dashboard charts (eliminating N+1 query loops).
- **Sanctum API Protection**: Secure Bearer Token authentication for API endpoints.
- **Role-Based Access Control (RBAC)**: Distinct permissions for **Admin** and **Kasir**.

---

## 🛠 Tech Stack

- **Backend**: Laravel 11.x, PHP 8.3+
- **Database**: MySQL / MariaDB
- **Authentication**: Session Authentication (Web) & Laravel Sanctum (API)
- **Frontend**: Blade, Bootstrap 5, Neo-Espresso Dark Theme, DataTables JS, Chart.js, SweetAlert2
- **Excel Processing**: Maatwebsite / Laravel-Excel

---

## 🚀 Quick Start Guide

### Prerequisites
- PHP $\ge 8.3$ (`pdo_mysql`, `fileinfo`, `gd` enabled)
- Composer 2.x
- MySQL / MariaDB

### Installation

1. **Clone the Repository**
   ```bash
   git clone https://github.com/your-username/pos-coffee-shop.git
   cd pos-coffee-shop
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Setup Database in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pos_coffee_shop
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Create Storage Link**
   ```bash
   php artisan storage:link
   ```

7. **Start Local Development Server**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` in your browser.

---

## 🔑 Default Credentials

| Role | Email | Password | Access Level |
|---|---|---|---|
| **Admin** | `admin@coffeeshop.com` | `password` | Full Access (Dashboard, Products, Users, Logs, Reports) |
| **Kasir** | `kasir@coffeeshop.com` | `password` | POS Checkout & Profile Settings |

---

## 📡 RESTful API Endpoints Summary

All API endpoints are prefixed with `/api`. Protected routes require the `Authorization: Bearer <TOKEN>` header.

| Method | Endpoint | Access | Description |
|---|---|---|---|
| `POST` | `/api/auth/login` | Public | Authenticate & receive Bearer Token |
| `POST` | `/api/auth/logout` | Authenticated | Revoke active token |
| `GET` | `/api/auth/me` | Authenticated | Retrieve current user profile |
| `GET` | `/api/dashboard/summary` | Authenticated | Get today's KPI metrics |
| `GET` | `/api/dashboard/chart` | Authenticated | Get 7-day sales trend & category data |
| `GET` | `/api/produk` | Authenticated | List products (with search/filters) |
| `POST` | `/api/produk` | Admin | Create new product (Multipart Image) |
| `POST/PUT` | `/api/produk/{id}` | Admin | Update product details |
| `DELETE` | `/api/produk/{id}` | Admin | Delete product |
| `GET` | `/api/transaksi` | Authenticated | Transaction history |
| `POST` | `/api/transaksi` | Authenticated | Execute POS Checkout |

---

## 🧪 Testing

Run the automated PHPUnit test suite:

```bash
php artisan test
```

```
Tests:    28 passed (59 assertions)
Duration: ~2.5s
```

---

## 📄 Complete Documentation

For in-depth technical documentation, database ERD schemas, and architecture details, refer to [DOKUMENTASI_PROJECT_POS.md](DOKUMENTASI_PROJECT_POS.md).

---

## 📝 License

This project is licensed under the [MIT License](LICENSE).
