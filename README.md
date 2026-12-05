# Apex Custom Furniture & Commercial Interiors Ltd — Operations & Workshop Portal

A full-stack Laravel 12 enterprise web application built for **Apex Custom Furniture & Commercial Interiors Ltd (Kampala)** to manage corporate client orders, custom furniture specifications, design revisions, raw material reservations, workshop craftsman scheduling, commercial 18% VAT invoicing, partial/final payment receipts, RESTful JSON APIs, and executive PDF/CSV reporting.

---

## Key System Features

1. **6-Role Access Control (RBAC)**:
   - **Administrator**: Full control over product categories, staff profiles & roles, raw material inventory, corporate clients, custom orders, workshop schedules, billing, and executive reports.
   - **Sales Manager**: Corporate client registration, custom order creation with live stock/workload validation, and workshop production scheduling.
   - **Furniture Designer**: Order specification management, CAD/PDF blueprint uploads, and automatic design revision incrementation (`Rev 1`, `Rev 2`, etc.).
   - **Workshop Craftsman**: Assigned workshop bay schedules, daily capacity tracking, and production stage progression (`In Production` → `Quality Check` → `Ready for Delivery` → `Delivered`).
   - **Accountant**: Commercial 18% VAT invoice generation, partial deposit & final balance receipts, and financial PDF/CSV reporting.
   - **Corporate Client**: Restricted self-service portal to track order progress, download design specifications, and view VAT invoice statements & deposit receipts.
2. **Workshop Capacity & Stock Protection**:
   - Blocks overlapping workstation bay bookings (`Bay A`–`Bay D`).
   - Enforces craftsman daily working hour capacity limits.
   - Automatically reserves raw materials upon order creation and alerts when stock falls below reorder levels.
3. **Live AJAX & RESTful JSON API (`routes/api.php`)**:
   - Real-time material availability and craftsman workload checker (`/orders/check-resources` & `/api/v1/resources/check`).
   - Live Chart.js dashboard polling (`/dashboard/live-data`) and RESTful summary endpoints (`/api/v1/dashboard/summary`, `/api/v1/orders`).
4. **Executive Reports & PDF / CSV Exports**:
   - Date-filtered Sales, Active Production Pipeline, and Unpaid Receivables reports with instant **PDF** and **CSV/Excel** downloads.

---

## Installation & Environment Setup

1. **Clone the Repository** into your web server root (`C:\xampp\htdocs\apex-furniture`):
   ```bash
   git clone https://github.com/Nukaash/apex-furniture
   cd apex-furniture
   ```
2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```
3. **Configure Environment (`.env`)**:
   Copy `.env.example` to `.env` and configure your MySQL database parameters:
   ```env
   APP_NAME="Apex Interiors"
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=apex_furniture
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Generate Application Key, Link Storage & Seed Database**:
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```
5. **Start the Development Server**:
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

---

## Seeded Demo Accounts (Password: `password123`)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@apexinteriors.co.ug` | `password123` |
| **Sales Manager** | `sales@apexinteriors.co.ug` | `password123` |
| **Furniture Designer** | `designer@apexinteriors.co.ug` | `password123` |
| **Craftsman (Joinery)** | `craftsman@apexinteriors.co.ug` | `password123` |
| **Craftsman (Upholstery)** | `upholstery@apexinteriors.co.ug` | `password123` |
| **Accountant** | `accounts@apexinteriors.co.ug` | `password123` |
| **Corporate Client** | `client@stanbicdemo.co.ug` | `password123` |

---

## System Module Screenshots

### 1. Authentication Portal
![Login Screen](screenshots/login.png)

### 2. Operations Dashboard & Live Analytics
![Operations Dashboard](screenshots/dashboard.png)

### 3. Custom Furniture Orders & Revision Tracking
![Custom Orders](screenshots/orders.png)

### 4. Workshop Production Schedule & Bay Allocation
![Production Schedule](screenshots/schedule.png)

### 5. Commercial Invoicing & Executive Reports (PDF & CSV)
![Reports and Exports](screenshots/reports.png)
