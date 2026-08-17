# Barber Management System (BMS) — Feature Specification

**Version**: 1.0
**Status**: Draft
**Date**: July 2026
**Tech Stack**: Laravel 11, Livewire v3, MySQL, Laravel Sanctum, Redis

---

## 1. Overview

Barber Management System (BMS) adalah aplikasi web untuk operasional barbershop secara digital: booking pelanggan, transaksi (POS), membership, data pelanggan, hingga laporan penjualan. Menggantikan pencatatan manual berbasis Excel.

## 2. Objectives

- Menghilangkan pencatatan manual menggunakan Excel
- Mempermudah pengelolaan jadwal booking
- Mengurangi human error saat transaksi
- Mempermudah pencatatan data pelanggan
- Mengelola membership pelanggan
- Menyediakan laporan bisnis secara real-time
- Menjadi fondasi untuk pengembangan fitur lanjutan

## 3. User Roles & Permissions

| Role | Permissions |
|---|---|
| **Owner** | Dashboard, Booking, Customer, Membership, POS, Reports, Employee, Settings |
| **Cashier** | Dashboard, Booking, Customer, Membership, POS |
| **Barber** | Today's Schedule, Customer History, Customer Notes, Complete Service |
| **Administrator** | Services, Products, Employees, Membership, Settings |

## 4. Modules

### Module 1 — Dashboard
**Objective**: Ringkasan operasional harian secara real-time.

- **Revenue Summary**: Today's Revenue, Monthly Revenue
- **Customer Summary**: Total Customers Today, Walk-in Customers, Booking Customers
- **Booking Summary**: Today's Bookings, Waiting, In Service, Completed, Cancelled
- **Employee Summary**: Active Barbers, Barber Performance
- **Recent Activities**: Recent Bookings, Recent Transactions

### Module 2 — Booking Management
**Objective**: Mengelola seluruh proses reservasi pelanggan.

- **Calendar View**: Daily Timeline, Weekly Timeline, Schedule per Barber
- **Booking Input**: Walk-in Booking, Future Booking, Select Date/Time/Barber/Service, Customer Notes
- **Booking Status**: Booked, Confirmed, Waiting, In Service, Completed, Cancelled, No Show
- **Booking Actions**: Create, Edit, Reschedule, Cancel, Check In, Start Service, Complete Service
- **Validation**: Prevent Double Booking, Prevent Barber Conflict, Booking Time Validation

### Module 3 — Customer Management
**Objective**: Menyimpan informasi pelanggan beserta histori kunjungan.

- **Customer Profile**: Name, Phone Number, Gender, Birthday
- **Customer History**: Visit History, Total Visits, Total Spending, Favorite Barber, Favorite Service, Last Visit
- **Customer Notes**: Hair Style Preference, Hair Type, Allergy Notes, Additional Notes

### Module 4 — Membership
**Objective**: Meningkatkan customer retention melalui sistem membership.

- **Membership Package** (fields: Package Name, Description, Price, Duration, Total Visits, Benefits). Contoh: Silver, Gold, Platinum
- **Customer Membership**: Membership Status, Remaining Visits, Expired Date, Membership History
- **Membership Transaction**: Purchase, Renewal, Usage
- **Automatic Validation**: Membership Expired, Remaining Visit Validation

### Module 5 — Point of Sales (POS)
**Objective**: Mengelola transaksi pelanggan.

- **Transaction**: Select Customer / Walk-in, Select Services, Add Products, Manual Discount, Membership Discount, Notes
- **Payment**: Cash, QRIS, Debit Card, Credit Card, E-Wallet
- **Receipt**: Print Receipt, Download PDF
- **Transaction Status**: Paid, Pending, Cancelled, Refunded

### Module 6 — Service Management
**Objective**: Mengelola seluruh layanan yang tersedia.

- **Service Category**: CRUD Category
- **Service** (fields: Service Name, Category, Duration, Price, Description, Active Status). Contoh: Haircut, Hair Wash, Hair Coloring, Beard Trim, Hair Spa

### Module 7 — Product Management
**Objective**: Mengelola produk yang dijual kepada pelanggan.

- **Product Category**: CRUD Category
- **Product** (fields: SKU, Product Name, Category, Selling Price, Cost Price, Current Stock, Minimum Stock, Active Status)

### Module 8 — Employee Management
**Objective**: Mengelola data karyawan.

- **Barber**: Personal Information, Working Schedule, Specialty, Active Status
- **Cashier**: Employee Information
- **Administrator**: Employee Information

### Module 9 — Reports
**Objective**: Memberikan laporan operasional dan penjualan.

- **Sales Report**: Daily, Weekly, Monthly, Custom Date
- **Booking Report**: Booking Summary, Cancellation, No Show
- **Customer Report**: New Customers, Returning Customers, Customer Visits
- **Membership Report**: Active Membership, Expired Membership, Membership Sales
- **Employee Report**: Barber Performance, Revenue per Barber
- **Export**: Excel, PDF

### Module 10 — Settings
**Objective**: Mengelola konfigurasi sistem.

- **Business Profile**: Business Name, Logo, Address, Phone Number
- **Branch**: Branch Name, Address
- **Payment Method**: Cash, QRIS, Debit, Credit Card, E-Wallet
- **Business Hours**: Opening Hour, Closing Hour
- **Receipt Template**: Header, Footer, Notes

## 5. Non-Functional Requirements

- **Performance**: Response time < 2 seconds, minimum 50 concurrent users
- **Security**: RBAC, Password Hashing, Activity Logging, CSRF Protection
- **Availability**: 99.9% Uptime
- **Backup**: Daily Database Backup

## 6. MVP Success Metrics

**Operational**
- 100% booking dilakukan melalui sistem
- 100% transaksi dilakukan melalui POS
- Tidak ada konflik jadwal barber
- Mengurangi waktu pencatatan transaksi

**Business**
- Seluruh data pelanggan terdigitalisasi
- Membership dapat dikelola dalam sistem
- Laporan harian tersedia secara real-time
- Mengurangi penggunaan Excel untuk operasional harian
