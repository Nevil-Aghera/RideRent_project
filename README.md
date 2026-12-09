# 🚗 RideRent — Complete Car & Bike Rental Booking System

A full-stack, enterprise-grade Car & Bike Rental Booking platform built with **React 19 + Vite** on the frontend, **Laravel 12 / PHP** REST APIs on the backend, and **MySQL (MariaDB)** via XAMPP.

---

## 🌟 Key Features Implemented 

### 1. Customer Website
- **Branding & Hero Search**: Rent a Car & Rent a Bike categories, multi-city selector (Ahmedabad, Surat, Vadodara, Rajkot, Mumbai), branch pickup point selection, and date/time pickers.
- **Rental Options**:
  - **Self-Drive (Without Driver)**: Free kilometre allowance per hour (e.g., 10-15 km/hr), extra-km rate, driving licence & ID requirement, and refundable security deposit.
  - **Chauffeur (With Driver)**: Professional driver included, hourly driver charge, customer driving licence not required (only ID proof needed).
- **Vehicle Catalog**: Live inventory from MySQL database, filters for category (cars/bikes), fuel types (Petrol, Diesel, Electric), transmission (Manual, Automatic), and search query.
- **Dynamic Price Breakdown**: Real-time formula calculation validating hours, rental rates, included free kilometres, driver charges, 18% GST, and refundable security deposit.
- **OTP Verification & Confirmation**: 6-digit mobile OTP verification required before final booking confirmation.
- **Printable / Downloadable Booking Voucher**: Printable tax invoice receipt with booking code (`RR-YYYYMM-XXXX`), customer info, vehicle specs, and pickup instructions.
- **Customer Account Area**:
  - **My Bookings**: Filter upcoming, ongoing, completed, and cancelled bookings. Clearly displays **Owner Rejection Reason** if a request is rejected.
  - **My Documents**: Upload driving licence and Govt ID proofs (Aadhaar, Passport, Voter ID); live verification status (`pending`, `approved`, `rejected`).
  - **Payments & Refund Tracking**: Audit trail of payments and security deposit refunds.
  - **Profile Settings**: Manage name, mobile number, address, and driving licence details.
- **Informational Pages**: About Us, Services, Interactive Contact Form, and Rental Terms & Policies.

### 2. Admin Panel
- **Sidebar Navigation**:
  - **Dashboard**: Live real-time KPIs (Total fleet, available/booked/maintenance vehicles, customers, employees, active rentals, total revenue, deposits held, and refunds paid).
  - **Owner Approval & Rejection**: Dedicated permission-controlled workflow. Review pending requests with vehicle & customer details. One-click approval, or rejection requiring a **mandatory rejection reason** displayed directly to the customer.
  - **Vehicle Management**: Full CRUD for cars and bikes. Set hourly rate, daily rate, free km allowance, extra km rate, security deposit, driver charges, specifications, and toggle maintenance status.
  - **All Bookings**: Comprehensive booking management with search, status filters, and lifecycle management.
  - **Pickup & Return Management**: Record vehicle handover (starting odometer and condition notes -> Ongoing) and vehicle return (ending odometer, extra km calculation, damages, and automated security deposit refund -> Completed).
  - **Customer Management**: Customer directory, total bookings count, document records, and block/unblock control.
  - **Employee Management**: Staff, drivers, and branch managers; duty assignment to bookings for handover, return, or chauffeur duties.
  - **Document Verification**: Review customer documents (driving licence, Aadhaar, passport) with approve and reject-with-reason actions.
  - **Payment Management**: Transaction ledger tracking amounts, payment methods, security deposits, and refunds.
  - **Reports & Analytics**: Daily/weekly/monthly revenue reports, fleet utilisation metrics, and print/export to PDF.
  - **System Settings**: Dynamic configuration for GST tax rates, cancellation policy, fuel policy, and helpline contacts.
  - **System Diagnostics**: Built-in 1-click live backend API health and MySQL database connectivity test panel.

---

## 📁 Project Directory Structure

```text
RideRent/
├── frontend/                     # React 19 + Vite SPA
│   ├── src/
│   │   ├── components/
│   │   │   ├── Navbar.jsx               # Top navigation & session pill
│   │   │   ├── CustomerHome.jsx         # Hero search, filters & vehicle catalog
│   │   │   ├── VehicleDetailsModal.jsx  # Specs, rates & policies modal
│   │   │   ├── BookingModal.jsx         # Stepper booking with dynamic pricing & OTP
│   │   │   ├── ReceiptModal.jsx         # Printable booking voucher / tax invoice
│   │   │   ├── CustomerDashboard.jsx    # My bookings, documents & profile
│   │   │   ├── AuthModal.jsx            # Password & mobile OTP authentication
│   │   │   ├── AdminPanel.jsx           # 12-module protected admin portal
│   │   │   └── InfoPages.jsx            # About, Services, Contact & Terms
│   │   ├── App.jsx                      # Main application entry point
│   │   ├── App.css                      # Modern responsive styling & glassmorphism
│   │   └── index.css                    # Base styles
│   ├── package.json
│   └── vite.config.js
├── backend/                      # Laravel 12.x REST API
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── AuthController.php       # Login, register, OTP & profile
│   │   │   ├── BookingController.php    # Pricing, bookings, owner workflow, pickup/return
│   │   │   ├── CityController.php       # Cities & pickup points
│   │   │   ├── CustomerController.php   # Customer listing & block/unblock
│   │   │   ├── DocumentController.php   # Driving licence & ID verification
│   │   │   ├── EmployeeController.php   # Staff, drivers & duty assignments
│   │   │   ├── HealthController.php     # Diagnostics & DB test
│   │   │   ├── PaymentController.php    # Transactions & deposit refunds
│   │   │   ├── ReportController.php     # Dashboard stats, revenue & utilisation
│   │   │   ├── SettingController.php    # Platform policies & GST
│   │   │   └── VehicleController.php    # Fleet inventory CRUD & filters
│   │   └── Models/                      # Eloquent models (User, Vehicle, Booking, etc.)
│   ├── config/cors.php                  # CORS configuration for frontend
│   └── routes/api.php                   # All REST API endpoints (/api/*)
├── database/
│   ├── riderent.sql                     # Base schema
│   └── riderent_upgrade.sql             # Full upgraded schema aligned with report
└── README.md
```

---

## 🚀 Running the Application on Windows

### 1. Start MySQL in XAMPP
Open **XAMPP Control Panel** and click **Start** next to **MySQL**.

*(Optional if schema is already upgraded)*:
```powershell
Get-Content C:\xampp\htdocs\RideRent\database\riderent_upgrade.sql | C:\xampp\mysql\bin\mysql.exe -u root
```

### 2. Start the Laravel Backend API
Open a terminal in `C:\xampp\htdocs\RideRent\backend`:
```powershell
php artisan serve --host=127.0.0.1 --port=8000
```
Backend API will be online at: **`http://127.0.0.1:8000`**

### 3. Start the React Frontend
Open a terminal in `C:\xampp\htdocs\RideRent\frontend`:
```powershell
npm run dev
```
Customer Website will be online at: **`http://localhost:5173`**

---

## 🌐 URLs & Testing Endpoints

| Portal / Endpoint | URL | Description |
|---|---|---|
| **Customer Website** | [http://localhost:5173](http://localhost:5173) | Main rental booking portal |
| **Admin Panel** | [http://localhost:5173](http://localhost:5173) *(click Admin Panel)* | Protected management portal |
| **Backend Health** | [http://127.0.0.1:8000/api/health](http://127.0.0.1:8000/api/health) | API health verification |
| **Database Test** | [http://127.0.0.1:8000/api/db-test](http://127.0.0.1:8000/api/db-test) | Live MySQL connection check |
| **Dashboard Stats** | [http://127.0.0.1:8000/api/reports/dashboard-stats](http://127.0.0.1:8000/api/reports/dashboard-stats) | Real-time analytics |

---

## 🔑 Default Test Accounts

| Role | Email / Login | Password | Test Feature |
|---|---|---|---|
| **Administrator** | `admin@riderent.com` | `password123` | Full Admin Panel, Owner Approvals, Vehicle CRUD |
| **Customer (John)** | `john@example.com` | `password123` | Bookings, Document uploads, Receipt viewing |
| **Mobile OTP Login** | Any 10-digit mobile | OTP shown on screen / `123456` | OTP verification test |
