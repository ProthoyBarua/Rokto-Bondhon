# 🩸 রক্তবন্ধন (ROKTO-Bondhon)
### Blood Donor Finder & Management System

**ROKTO-Bondhon** is a web-based Blood Donor Finder application developed to help people find blood donors quickly and efficiently across Bangladesh. It allows users to register as blood donors, search for available donors, and manage donor information through a simple and user-friendly interface.

The application is built using PHP and MySQL, with HTML, CSS, and JavaScript for the frontend.

## ✨ Features

- **Donor Registration:** Register new donors with their name, mobile number, blood group, district, gender, and last donation date.
- **Quick Donor Search:** Find donors instantly using their name or mobile number.
- **Blood Group Filtering:** Filter donors by specific blood groups.
- **District Filtering:** Find donors based on their district.
- **Donor Directory:** View all registered donors in one place.
- **Update Donor Information:** Edit existing donor details whenever necessary.
- **Delete Donor Records:** Remove donor information when it is no longer needed.
- **User-Friendly Interface:** Simple and easy-to-use interface for managing donor information.

## 📄 Application Pages

| File | Description |
|---|---|
| `home.php` | Landing page with donor search form and blood group quick filters. |
| `index.php` | Donor registration form. |
| `view.php` | Displays the complete donor directory with search, filtering, editing, and deletion options. |
| `edit.php` | Allows users to update existing donor information. |

## 🛠️ Technologies Used

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Local Development Environment:** XAMPP
- **Database Management:** phpMyAdmin

## ⚙️ Installation & Setup

Follow these steps to run the project on your local machine.

### Prerequisites

Make sure you have installed:

- [XAMPP](https://www.apachefriends.org/)
- A modern web browser (Chrome, Firefox, Edge, etc.)

### Step 1: Clone the Repository

Open your terminal and run:

```bash
git clone <https://github.com/ProthoyBarua/Rokto-Bondhon.git>
```

Alternatively, download the repository as a ZIP file and extract it.

### Step 2: Move the Project

Copy the project folder into your XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\ROKTO -Bondhon
```

### Step 3: Start XAMPP

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### Step 4: Create the Database

1. Open phpMyAdmin:

   `http://localhost/phpmyadmin`

2. Create a new database named:

   `blood_donation`

3. Select the newly created database.
4. Go to the **Import** tab.
5. Choose the `schema.sql` file from the project directory.
6. Click **Import** to create the required database tables.

### Step 5: Run the Application

Open your browser and visit:

```text
http://localhost/ROKTO%20-Bondhon/home.php
```

The application should now be running locally.

## 🗂️ Project Structure

```text
ROKTO-Bondhon/
│
├── home.php       # Landing page and donor search
├── index.php      # Donor registration
├── view.php       # Donor directory and management
├── edit.php       # Update donor information
├── schema.sql     # Database structure
│
└── README.md      # Project documentation
```

*Note: The project structure above reflects the main files. Additional assets and configuration files may exist in the repository.*

## 🎯 Project Objective

The main objective of ROKTO-Bondhon is to make blood donor information easier to access and manage. By providing quick search and filtering options, the application aims to connect people who need blood with potential donors and support blood donation awareness in Bangladesh.
