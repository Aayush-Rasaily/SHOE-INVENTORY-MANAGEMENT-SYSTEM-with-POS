# Point-of-Sale-and-Inventory-Management-System
THE FOOT'S NEPAL POINT OF SALE AND INVENTORY MANAGEMENT SYSTEM (TFN)
http://localhost/Point-of-Sale-and-Inventory-Management-System/

# Shoe Inventory & POS Management System  
_A Complete Warehouse & Billing Solution for The Foot's Nepal_

## 📌 Overview
This web-based system is designed to help **The Foot’s Nepal** manage their **warehouse stock, shoe sizes, POS billing, user activities, and history tracking**.  
It is fully functional and runs **offline using XAMPP**, making it ideal for **small retail shops and warehouses**.

---

## ⚙️ Technologies Used

| Layer       | Technologies           |
|-------------|------------------------|
| Frontend    | HTML, CSS, Bootstrap, JS |
| Backend     | PHP 8 |
| Database    | MySQL / MariaDB |
| Extra Tools | Chart.js, Barcode (JsBarcode / PHP Composer) |

---

## 🧠 Features

### ✔ Authentication Module
- Secure login with session control  
- Admin / Staff roles  
- User logs (login/logout history)

### ✔ Product & Inventory Management  
- Add / Update / Delete products  
- Track shoe size-wise stock  
- Stock In / Stock Out  
- Real-time quantity monitoring  
- Low-stock warning (red row)

### ✔ POS Billing System  
- Fast billing interface  
- Add to cart, discount, checkout  
- Auto stock deduction  
- Saves transaction history

### ✔ History Panel (“Inventory CCTV”)  
Stores complete record of every change:
- Product
- Size
- Old stock / New stock
- Added / Removed quantity
- Type: Stock-In | Stock-Out | POS Sale
- Done by (user name)
- Timestamp

### ✔ Barcode System *(Future / Optional)*
- Barcode auto-generated while adding products  
- JsBarcode / PHP Composer support  
- Scan barcode → fetch product details  
- Faster POS billing like supermarkets  

---

## 🏗️ Project Folder Structure
Point-of-Sale-and-Inventory-Management-System/
│── index.php
│── view-products.php
│── functions/
│ ├── stock-in.php
│ ├── stock-out.php
│ ├── barcode.php
│ └── pos-transaction.php
│── vendor/ (created via Composer)
│── assets/
│ ├── css/
│ ├── js/
│ └── img/
│── database/
│ └── db_hash.sql


---

## 🗄 Database Tables

| Table Name     | Purpose |
|----------------|--------------------------------------------|
| products       | Stores product details |
| inventory      | Stock management |
| history        | Tracks every stock change |
| transaction    | POS sale records |
| users          | Admins & staff accounts |
| user_logs      | Login/logout history |

---

## 🛠 Installation (Localhost / XAMPP)

1. Copy the folder into:

2. Import database:
- Open `phpMyAdmin`
- Create DB `db_hash`
- Import `db_hash.sql`

3. Start Apache & MySQL in XAMPP

4. Open Browser:


---

## 🧪 Use Test Login
| Role  | Username | Password |
|-------|----------|----------|
| Admin | admin    | admin123 |
| Staff | staff    | staff123 |

---

## 🚀 Future Improvements
- Add QR / Barcode label printing  
- API to connect mobile app  
- Advanced security (bcrypt hashing)  
- GST invoice generation  
- PDF bill printing  
- Warehouse analytics with AI  

---

## 📜 License
This project is made for **department-level academic purpose** for expo/presentation.

---

## 👨‍💻 Developed By
**Aayush**  
3rd Year – Department of AIDS  
CMR Institute of Technology  

---

> _“Digitizing warehouse today, powering retail tomorrow!”_  
🔥
## 📸 Screenshots

### 🖥️ Login Page
![Login Page](screenshots/login.png)

### 📊 Dashboard (Analytics)
![Dashboard](screenshots/dashboard.png)

### 📦 Product View with Barcode
![Product View](screenshots/products.png)

### 📦 Product History
![Product View](screenshots/history.png)

### 📦 Inventory
![Product View](screenshots/inventory.png)
