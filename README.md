# Hostel Management System (CRUD Application)

A web-based **Hostel Management System** built with **PHP** and **MySQL**. This application replaces manual paper-based record-keeping by providing a digital portal for both **Administrators** and **Students** to manage room allocations, registrations, fee payments, and hostel bookings efficiently.

---

## Table of Contents
- [Features](#features)
- [Folder Structure](#folder-structure)
- [How the App Works (Workflow)](#how-the-app-works-workflow)
- [Database Setup](#database-setup)
- [Installation & Running Locally](#installation--running-locally)
- [Technologies Used](#technologies-used)

---

## Features

### 👑 Admin Module
* **Dashboard Overview:** Displays high-level stats (total rooms, registered students, active bookings, pending payments).
* **Room Management (CRUD):** Add, update, view, and delete room details (e.g., room number, block, capacity, monthly cost).
* **Student Management (CRUD):** Register new students, view student profiles, assign or transfer rooms, and remove student records upon checkout.
* **Booking Approval:** Accept or decline student room requests in real time.
* **Payment Tracking:** Monitor pending and paid hostel fees.

### 🎓 Student Module
* **Self-Registration & Authentication:** Secure registration, login, and profile updating.
* **Room Requesting:** View available rooms and submit room booking requests.
* **Dashboard:** Check assigned room details, block number, room capacity, and fee payment status.
* **Fee Payment:** View fee breakdowns and upload payment receipts.

---

## Folder Structure

The project follows a modular, Model-View-Controller (MVC-inspired) folder structure to separate database logic, controllers, user views, and public static assets:

```text
hostel-management-system/
│
├── config/                  # Server & database configurations
│   ├── db.php               # MySQL database connection (PDO/MySQLi)
│   └── constants.php        # App URL, base path constants, global variables
│
├── assets/                  # Public static web assets
│   ├── css/                 # Custom layout & theme stylesheets
│   │   ├── style.css        # Main frontend UI design
│   │   └── admin.css        # Dashboard and table layout styles
│   ├── js/                  # Client-side JavaScript & validation
│   │   ├── main.js          # Interactive UI and form validations
│   │   └── ajax.js          # Async CRUD requests
│   └── images/              # System icons, hostel photos, logos
│
├── includes/                # Shared layout & security components
│   ├── header.php           # Global top navigation bar
│   ├── footer.php           # Common page footer
│   ├── sidebar.php          # Contextual navigation sidebar (Admin/Student)
│   └── auth_check.php       # Session verification & route access guard
│
├── controllers/             # Core backend business & CRUD logic
│   ├── AuthController.php   # Login, registration, session destruction
│   ├── StudentController.php# Student CRUD operations
│   ├── RoomController.php   # Room allocation, CRUD, & status checks
│   └── PaymentController.php# Payment processing & receipt verifications
│
├── views/                   # User interface templates (HTML/PHP render views)
│   ├── auth/                # Authentication views
│   │   ├── login.php        # Login form
│   │   └── register.php     # Student registration form
│   ├── admin/               # Administrator portal views
│   │   ├── dashboard.php    # Admin analytics dashboard
│   │   ├── manage-rooms.php # CRUD table for room management
│   │   ├── manage-students.php# CRUD table for student profiles
│   │   └── manage-bookings.php# Pending booking request management
│   └── student/             # Student portal views
│       ├── dashboard.php    # Student overview
│       ├── my-room.php      # Allocated room details
│       └── pay-fee.php      # Fee payment and status submission
│
├── database/                # Database scripts
│   └── database.sql         # Exported SQL schema and sample data dump
│
├── uploads/                 # Storage for user-uploaded files (Receipts, Student IDs)
│   └── .gitkeep             # Ensures empty folder is tracked in Git
│
├── .gitignore               # Files and directories ignored by Git
├── .htaccess                # Apache routing, URL rewriting, and directory security
├── index.php                # Main entry point / Landing page
└── README.md                # Project documentation
```


# THE APP'S WORKFLOW
```text
[ Visitor ] ──► Registers Account ──► Logs in as Student
                                         │
                                         ▼
                                Browse Available Rooms
                                         │
                                         ▼
                                Submit Booking Request
                                         │
                                         ▼
[ Admin ] ◄── Receives Request ──► Approves / Allocates Room
                                         │
                                         ▼
[ Student ] ◄── Sees Assigned Room ──► Pays Fee & Uploads Receipt
```