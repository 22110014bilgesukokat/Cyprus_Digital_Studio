# Cyprus Digital Studio

A modern, multilingual digital agency website developed as an internship project.

Cyprus Digital Studio is designed for a Cyprus-based digital agency offering services such as social media management, content creation, digital marketing, web design and SEO.

The project includes a responsive public website, multilingual support, a service request/contact system and a secure administration panel for managing customer inquiries.

## ✨ Features

- Modern and responsive user interface
- Multilingual website
  - Turkish
  - English
  - Russian
  - Arabic
- RTL (Right-to-Left) layout support for Arabic
- Service presentation sections
- Service request/contact system
- PHP & MySQL backend
- Secure administrator login
- Customer request management
- Request detail pages
- Search and service filtering
- Date-based filtering
- CSV export functionality
- Request deletion
- Language selection in the admin panel

## 🛠 Technologies Used

### Frontend

- HTML5
- CSS3
- JavaScript

### Backend

- PHP
- MySQL
- PDO

### Development Tools

- Visual Studio Code
- MAMP
- phpMyAdmin
- Git & GitHub

## 🌍 Multilingual Support

The website is available in four languages:

| Language | Support |
| --- | --- |
| Turkish | ✅ |
| English | ✅ |
| Russian | ✅ |
| Arabic | ✅ RTL |

Arabic pages use a dedicated Right-to-Left layout to provide a natural browsing experience for Arabic-speaking users.

## 🔐 Administration Panel

The project contains a separate administration panel that is not linked directly from the public website.

Administrators can:

- Log in securely
- View submitted customer requests
- Search requests
- Filter requests by service
- Filter requests by date
- View request details
- Delete requests
- Export request data as CSV
- Change the administration panel language

This separation keeps the public website focused on visitors while providing a dedicated management interface for administrators.

## 🗄 Database

The project uses MySQL with the following main tables:

- `admins`
- `quote_requests`

A database structure file is included:

`database/schema.sql`

The schema contains the required table structures without publishing private production data.

## ⚙️ Local Installation

1. Clone the repository.

2. Place the project inside your local web server directory.

3. Create a MySQL database named:

   `cyprus_digital_studio`

4. Import:

   `database/schema.sql`

5. Copy:

   `config/database.example.php`

   and rename the copy to:

   `config/database.php`

6. Update the database credentials inside `config/database.php` according to your local environment.

7. Start Apache and MySQL.

8. Open the project through your local server.

> `config/database.php` is excluded from Git to prevent local database credentials from being published.

## 📸 Screenshots

### Website

Main website interface.

![Cyprus Digital Studio Homepage](screenshots/homepage.jpg)

### About Section

About section and agency services.

![Cyprus Digital Studio About Section](screenshots/about.jpg)

### Arabic / RTL Support

Arabic version demonstrating Right-to-Left layout support.

![Cyprus Digital Studio Arabic RTL](screenshots/arabic-rtl.jpg)

### Administration Panel

Customer request management interface.

![Cyprus Digital Studio Administration Panel](screenshots/admin-requests.jpg)

### Request Details

Administrator request detail interface.

![Cyprus Digital Studio Request Details](screenshots/admin-request-details.jpg)

## 📁 Project Structure

```text
CYPRUS_DIGITAL_STUDIO/
├── actions/
├── admin/
├── ar/
├── config/
│   ├── database.example.php
│   └── database.php        # ignored by Git
├── database/
│   └── schema.sql
├── en/
├── images/
├── ru/
├── screenshots/
│   ├── homepage.jpg
│   ├── about.jpg
│   ├── arabic-rtl.jpg
│   ├── admin-requests.jpg
│   └── admin-request-details.jpg
├── .gitignore
├── index.html
├── script.js
├── style.css
└── README.md
```

## 🎓 Project Purpose

This project was developed as part of an internship project to demonstrate practical full-stack web development skills.

It combines frontend development, multilingual interface design, PHP backend development, MySQL database integration and administration panel functionality in a single project.

## 🔒 Security Notes

Sensitive local configuration files are excluded through `.gitignore`.

The repository does not include local database credentials or private database records.

## 👩‍💻 Author

Developed by **Bilgesu Kökat**

Internship Project — 2026