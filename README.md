<div align="center">

# 🅿️ Parking & Fleet Manager — PHP & MySQL CRUD System

**A relational RTL Persian parking and fleet assignment management system built with PHP 8, MySQL/MariaDB Stored Procedures, and Bootstrap 5.**

**سامانه مدیریت پارکینگ و ناوگان خودرویی با رابط کاربری راست‌چین، ساخته‌شده با PHP 8، رویه‌های ذخیره‌شده MySQL/MariaDB و بوت‌استرپ ۵.**

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL / MariaDB](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3%20RTL-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-22C55E?style=for-the-badge)](LICENSE)

[English](#-english-documentation) • [فارسی](#-مستندات-فارسی)

</div>

---

## 📸 Visual Showcase / پیش‌نمایش تصویری

<p align="center">
  <img src="assets/screenshots/dashboard.png" alt="Parking Manager Dashboard" width="88%" />
</p>

<p align="center">
  <img src="assets/screenshots/assignments.png" alt="Vehicle Assignments" width="88%" />
</p>

<details>
  <summary>🚗 View Vehicles, Drivers & Database ER Diagram / مشاهده صفحات خودروها، رانندگان و نمودار ER</summary>
  <p align="center">
    <img src="assets/screenshots/vehicles.png" alt="Vehicles Management" width="88%" />
  </p>
  <p align="center">
    <img src="assets/screenshots/drivers.png" alt="Drivers Management" width="88%" />
  </p>
  <p align="center">
    <img src="docs/ER.png" alt="Parking Manager ER Diagram" width="75%" />
  </p>
</details>

---

## 🇬🇧 English Documentation

### Overview & Key Features

**Parking & Fleet Manager** streamlines the management of personnel, licensed drivers, registered vehicles/equipment, and vehicle usage assignments using MySQL/MariaDB Stored Procedures.

- **Live Operations Dashboard (`index.php`):** Displays KPI counts for registered vehicles, active assignments, drivers, staff, and persons along with recent assignments.
- **5 Relational CRUD Modules (23 Stored Procedures):**
  - **Persons (`person.php`):** Base identity records (national ID, name, father's name, gender, phone, email).
  - **Employees (`employe.php`):** Role, salary, and hire date linked to `person`.
  - **Drivers (`driver.php`):** Skill level, license number, license grade (`پایه ۱/۲/۳`), and city linked to `person`.
  - **Vehicles & Equipment (`sub_equ.php`):** Register vehicle type, model, registration date, technical notes, and supervising employee.
  - **Vehicle Usage Assignments (`use_equ.php`):** Assign registered vehicles to licensed drivers across start/end date ranges with mission notes.
- **Security & Portability Upgrades:**
  - Fixed database name mismatch (`parksql` across both `parksql.sql` and `db_connecting.php`) and replaced MySQL 8-only collations with portable `utf8mb4_unicode_ci` + removed hardcoded `DEFINER` clauses.
  - Added `.env` credential loading, session-based CSRF tokens on every POST form, strict HTML escaping (`e()`), shared RTL layout (`includes/layout.php`), and live client-side table search.

### Tech Stack

- **Backend:** PHP 8.1+ (`mysqli`, strict types, sessions)
- **Database:** MySQL 8.0+ / MariaDB 10.6+ (InnoDB, 23 Stored Procedures)
- **Frontend:** Bootstrap 5.3 RTL, Font Awesome 6, Vazirmatn typography, Vanilla JavaScript

### Getting Started

#### Prerequisites
- PHP **8.1+** with `mysqli` extension
- MySQL **8.0+** or MariaDB **10.6+**

#### Installation & Running Locally

```bash
# 1. Clone the repository
git clone https://github.com/eh3anm/parking-manger.git
cd parking-manger

# 2. Import the database schema, stored procedures, and sample records
mysql -u root -p < parksql.sql

# 3. Configure environment variables
cp .env.example .env

# 4. Run the built-in PHP development server
php -S 127.0.0.1:8000 -t project
```

Open `http://127.0.0.1:8000` in your browser.

### Usage Walkthrough

1. View fleet counts and recent assignments on the **Dashboard** (`index.php`).
2. Add base identities in **اشخاص (`person.php`)**, then register them as **کارمندان (`employe.php`)** or **رانندگان (`driver.php`)**.
3. Log fleet vehicles in **ثبت خودرو (`sub_equ.php`)** and assign them to drivers with date windows in **تخصیص و استفاده (`use_equ.php`)**.

### Project Structure

```text
parking-manger/
├── assets/
│   └── screenshots/
│       ├── assignments.png
│       ├── dashboard.png
│       ├── drivers.png
│       └── vehicles.png
├── docs/
│   └── ER.png                   # Entity-Relationship diagram
├── project/
│   ├── assets/style.css         # Shared Slate & Blue RTL stylesheet
│   ├── includes/layout.php      # Shared sidebar & HTML layout helpers
│   ├── db_connecting.php        # .env loader, mysqli connection & CSRF helpers
│   ├── index.php                # Live KPI overview dashboard
│   ├── main.html                # Redirect shim to index.php
│   ├── person.php               # Persons CRUD
│   ├── employe.php              # Employees CRUD
│   ├── driver.php               # Drivers CRUD
│   ├── sub_equ.php              # Vehicles & equipment CRUD
│   └── use_equ.php              # Vehicle usage assignments CRUD
├── parksql.sql                  # Portable MySQL/MariaDB schema, procs & seed data
├── .env.example
├── LICENSE                      # MIT License
└── README.md
```

---

<div dir="rtl">

## 🇮🇷 مستندات فارسی

### معرفی و ویژگی‌های کلیدی

سامانه **مدیریت پارکینگ و ناوگان (Parking & Fleet Manager)** یک وب‌اپلیکیشن راست‌چین برای مدیریت اشخاص، کارمندان، رانندگان، خودروها و ثبت تخصیص مأموریت‌ها با **PHP 8** و **۲۳ رویه ذخیره‌شده MySQL/MariaDB** است.

- **داشبورد عملیاتی (`index.php`):** نمایش آمار لحظه‌ای خودروها، تخصیص‌ها، رانندگان، کارمندان و جدول آخرین تخصیص‌ها.
- **۵ ماژول کامل CRUD:**
  - **اشخاص (`person.php`):** ثبت کد ملی، مشخصات هویتی، تماس و ایمیل.
  - **کارمندان (`employe.php`):** مدیریت سمت، حقوق و تاریخ استخدام.
  - **رانندگان (`driver.php`):** ثبت سطح مهارت، شماره گواهینامه، پایه گواهینامه و آدرس.
  - **ثبت خودرو و تجهیزات (`sub_equ.php`):** ثبت نوع، مدل، کارمند تحویل‌گیرنده و توضیحات فنی.
  - **تخصیص و استفاده (`use_equ.php`):** اختصاص خودرو به راننده در بازه زمانی مشخص با توضیحات مأموریت.
- **ارتقاهای امنیتی و فنی:** یکسان‌سازی نام دیتابیس (`parksql`)، سازگاری کامل `parksql.sql` با هر دو نسخه MySQL و MariaDB، خواندن تنظیمات از `.env`، محافظت CSRF در همه فرم‌ها، جلوگیری از XSS و جستجوی زنده در جداول.

### راه‌اندازی و اجرا

</div>

```bash
# ۱. کلون کردن مخزن
git clone https://github.com/eh3anm/parking-manger.git
cd parking-manger

# ۲. وارد کردن پایگاه داده، رویه‌های ذخیره‌شده و داده‌های نمونه
mysql -u root -p < parksql.sql

# ۳. کپی تنظیمات محیطی
cp .env.example .env

# ۴. اجرای سرور داخلی PHP
php -S 127.0.0.1:8000 -t project
```

---

## 📄 License & Author / مجوز و نویسنده

- **License:** Distributed under the **MIT License**. See [`LICENSE`](LICENSE) for full details.
- **مجوز:** این پروژه تحت مجوز **MIT** منتشر شده است. برای جزئیات بیشتر فایل [`LICENSE`](LICENSE) را مطالعه کنید.
- **Author / نویسنده:** [Ehsan Khodadust (`@eh3anm`)](https://github.com/eh3anm)
