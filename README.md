<div align="center">

# 🚀 CELEP — C++ E-Learning & Interactive Course Platform

**A Modern, Full-Stack Learning Management System (LMS) for Mastering C++ from Zero to Hero.**

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)](https://alpinejs.dev)
[![Midtrans](https://img.shields.io/badge/Midtrans-Payment_Gateway-002D62?style=for-the-badge&logo=paypal&logoColor=white)](https://midtrans.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

<p align="center">
  <a href="#-about-celep">About</a> •
  <a href="#-key-features">Key Features</a> •
  <a href="#-curriculum-overview">Curriculum</a> •
  <a href="#-tech-stack">Tech Stack</a> •
  <a href="#-installation--setup">Getting Started</a> •
  <a href="#-payment-gateway-integration">Payment Gateway</a> •
  <a href="#-license">License</a>
</p>

---

</div>

## 📖 About CELEP

**CELEP** (*C++ E-Learning Platform*) is an interactive, modern, full-stack educational web application designed to deliver an intuitive and structured journey into **C++ Programming**. Engineered with a clean cyber-dark aesthetic, gamified progression tracking, hands-on coding modules, interactive quizzes, automated digital certification, and seamless Midtrans payment gateway integration.

Whether you are a computer science student, a self-taught enthusiast, or a software engineer brushing up on systems programming, CELEP provides an end-to-end curriculum spanning from basic syntax to real-world object-oriented capstone projects.

---

## ✨ Key Features

### 🎓 1. Structured 6-Tier Curriculum
- **Level 1 — Introduction to C++ & Development Environment**: Core language paradigms, history, setting up IDEs (Code::Blocks, VS Code, MinGW, GCC), and writing your first program.
- **Level 2 — Variables, Data Types & I/O Operations**: Memory allocation basics, primitive data types, input/output streams (`cin`, `cout`), and operators.
- **Level 3 — Control Flow & Conditional Logic**: Decision making with `if`, `else if`, `else`, nested conditions, and `switch-case`.
- **Level 4 (PRO) — Iterations & Loops**: Mastering `for`, `while`, and `do-while` loops, break/continue jump statements, and pattern generation.
- **Level 5 (PRO) — Modular Programming & Functions**: Function declarations, parameter passing (by value vs by reference), return types, scopes, and recursion.
- **Level 6 (PRO) — Real-World Capstone Project**: Building an end-to-end Point of Sale (POS) Cashier System in C++ featuring dynamic data structures (`struct`, `vector`) and persistent File Handling (`fstream`).

### ⚡ 2. Interactive Quizzes & Real-Time Scoring
- Multiple-choice exercises at the end of each level.
- Instant score computation and validation.
- Automated progress tracking persisted directly into the user database.

### 🏆 3. Comprehensive Final Exam & Automated Certificate
- Dedicated final assessment (**Ujian Akhir**) covering all curriculum competencies.
- Instant generation of verifiable, downloadable **Digital PDF Certificates** for PRO graduates.

### 💳 4. Seamless Midtrans Payment Gateway Integration
- Secure transaction checkout powered by **Midtrans Snap API**.
- Multi-channel support: **QRIS, GoPay, DANA, ShopeePay, Virtual Accounts (BCA, Mandiri, BNI, BRI, Permata), and Credit Cards**.
- Automated webhook and callback verification with sandbox testing mode for reliable payment reconciliation.

### 📊 5. Student Profile & Analytics Dashboard
- Personalized learning metrics: completion percentages, current level indicator, and exam records.
- Transaction history log with downloadable payment invoices.
- In-place profile editor (name, email, password update).

### 🛡️ 6. Role-Based Access Control (RBAC)
- Multi-role architecture: **Student (Free / PRO)** and **Administrator**.
- Protected administrative panel for managing curriculum, users, and transactions.
- Middleware-secured routes preventing unauthorized access to premium modules.

### 🎨 7. Modern Cyber-Dark UI / UX Design
- Tailwind CSS styling with an immersive dark-theme palette (`#090d16` background, amber accents).
- Glassmorphism sticky navigation bar with responsive drawer navigation.
- High-contrast, syntax-highlighted code blocks with *JetBrains Mono* typography.

---

## 📚 Curriculum Overview

| Level | Topic | Status | Assessment | Deliverables |
| :---: | :--- | :---: | :---: | :--- |
| **01** | Introduction & IDE Installation | <kbd>Free</kbd> | Quiz Level 1 | Setup IDE & Compiler, Hello World |
| **02** | Variables & Data Types | <kbd>Free</kbd> | Quiz Level 2 | Memory basics, I/O Operations |
| **03** | Conditional Statements & Logic | <kbd>Free</kbd> | Quiz Level 3 | If-Else branches, Switch logic |
| **04** | Loops & Repetitive Structures | <kbd>PRO ⭐</kbd> | Quiz Level 4 | Loop algorithms, Pattern printers |
| **05** | Functions & Modularity | <kbd>PRO ⭐</kbd> | Quiz Level 5 | Reusable code, Pass-by-reference |
| **06** | Capstone Project: POS Cashier CLI | <kbd>PRO ⭐</kbd> | Capstone Review | Full C++ Console Application with File I/O |
| **EXAM** | Comprehensive Certification Exam | <kbd>PRO ⭐</kbd> | Final Exam | **Verifiable PDF Certificate** |

---

## 🛠️ Tech Stack & Architecture

- **Backend Framework**: [Laravel 10](https://laravel.com) (PHP 8.2+)
- **Frontend Framework**: [Tailwind CSS 3](https://tailwindcss.com) + [Alpine.js](https://alpinejs.dev)
- **Database**: MySQL / MariaDB with Eloquent ORM
- **Payment Processing**: [Midtrans Snap API](https://midtrans.com) (PHP SDK)
- **Typography & Styling**: Google Fonts (*Plus Jakarta Sans*, *JetBrains Mono*), Glassmorphism UI
- **Development Tooling**: Laragon / Composer / Git

---

## 🚀 Installation & Setup

Follow these steps to run CELEP locally on your machine:

### 1. Prerequisites
Ensure you have the following installed:
- **PHP** >= 8.1 (PHP 8.2 recommended)
- **Composer** (latest)
- **MySQL** or **MariaDB** (via Laragon, XAMPP, or Docker)

### 2. Clone the Repository
```bash
git clone https://github.com/your-username/celep.git
cd celep
```

### 3. Install Dependencies
```bash
composer install
```

### 4. Configure Environment Variables
Copy the `.env.example` file to create your `.env`:
```bash
cp .env.example .env
```
Generate an application encryption key:
```bash
php artisan key:generate
```

### 5. Setup Database & Midtrans Configuration
Open `.env` in your text editor and update your database and Midtrans credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=celep
DB_USERNAME=root
DB_PASSWORD=

# Midtrans Configuration
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### 6. Run Migrations & Seeders
Execute database migrations and populate default course curriculum:
```bash
php artisan migrate --seed
```

### 7. Link Public Storage & Clear View Cache
```bash
php artisan storage:link
php artisan view:clear
```

### 8. Run the Development Server
```bash
php artisan serve
```
Visit **`http://localhost:8000`** in your browser.

---

## 💳 Payment Gateway Integration (Midtrans)

CELEP includes full lifecycle integration with **Midtrans Payment Gateway**:

1. **Checkout Initiation**: The user initiates upgrade to PRO on `/premium`. A unique transaction token is generated through Midtrans Snap API.
2. **Customer Payment**: The user completes payment using QRIS, E-Wallet (GoPay, DANA, ShopeePay), or Bank Transfer (BCA, Mandiri, BNI, etc.).
3. **Instant Verification**: 
   - **Frontend Return Callback**: Handled by `/payment/success` with transaction status checking.
   - **Backend Webhook**: Secured notification handler updating user membership to `isPremium = true` and creating an invoice record in `transactions`.

---

## 📁 Project Structure

```plaintext
celep/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php        # User Authentication (Login, Register, Logout)
│   │   │   ├── MateriController.php      # Course Curriculum & Lesson Delivery
│   │   │   ├── PaymentController.php     # Midtrans Checkout & Webhook Handlers
│   │   │   ├── UserController.php         # Student Profile, Invoices & Dashboard
│   │   │   └── AdminController.php        # Admin Panel & Management Controls
│   │   └── Middleware/                   # Authentication & Premium Gatekeepers
│   └── Models/                           # Eloquent Models (User, Transaction, Materi, Quiz)
├── config/
│   └── midtrans.php                      # Midtrans Configuration Wrapper
├── database/
│   ├── migrations/                       # Database Schema Definitions
│   └── seeders/                          # Curriculum & Sample Data Seeders
├── resources/
│   └── views/
│       ├── auth/                         # Login & Registration Blade Views
│       ├── components/                   # Reusable UI (Navbar, Footer, Alerts)
│       ├── layouts/                      # Master Blade Layout (app.blade.php)
│       ├── materi/                       # Lesson Modules, Quizzes & Capstone Views
│       └── pages/                        # Landing, Syllabus, Profile, and Checkout Views
└── routes/
    └── web.php                           # Application HTTP Routes & Middleware Groups
```

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!
Feel free to check the [issues page](https://github.com/your-username/celep/issues) if you want to contribute.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is open-sourced under the **[MIT License](LICENSE)**.

---

<div align="center">
  <sub>Built with ❤️ for passionate C++ developers worldwide. Powered by Laravel & Tailwind CSS.</sub>
</div>
