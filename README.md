# 📰 NewsPortal

A Laravel-powered News Portal designed to provide a centralized platform for publishing, managing, and exploring news articles.

## 📖 About the Project

**NewsPortal** is a web-based news management application developed using the Laravel framework. The project aims to simplify digital news publishing by providing an organized platform for managing news content and presenting information to readers.

The application is built with a focus on backend development, database management, role-based access control, and maintainable web application architecture.

## ✨ Key Technologies

- **PHP 8.2+** – Server-side programming language.
- **Laravel 11** – Backend web application framework.
- **Filament 3** – Administrative panel framework.
- **MySQL / SQLite** – Database support (depending on configuration).
- **Composer** – PHP dependency management.
- **Node.js & NPM** – Frontend asset management.

## 🛠️ Key Technical Components

- Laravel MVC architecture.
- Database migrations and Eloquent ORM.
- Administrative interface powered by Filament.
- Role and permission management.
- Application routing and middleware.
- Backend validation and application structure.
- Nepali date support through a Laravel package.

## 🚀 Installation & Setup

Follow these steps to run the project locally.

### Prerequisites

Make sure you have installed:

- PHP 8.2 or higher
- Composer
- Node.js and NPM
- MySQL or SQLite

### 1. Clone the repository

```bash
git clone https://github.com/sohanpokhrel/NewsPortal.git
```

### 2. Navigate to the project directory

```bash
cd NewsPortal
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install frontend dependencies

```bash
npm install
```

### 5. Configure environment variables

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database credentials in the `.env` file.

### 6. Run database migrations

```bash
php artisan migrate
```

### 7. Build frontend assets

```bash
npm run build
```

### 8. Start the development server

```bash
php artisan serve
```

Open the application at:

http://127.0.0.1:8000

## 📂 Project Structure

```text
NewsPortal/
│
├── app/
│   ├── Models/
│   ├── Http/
│   └── Providers/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
│
├── routes/
├── storage/
├── tests/
│
├── artisan
├── composer.json
└── README.md
```

## 🎯 Project Objectives

- Develop a practical full-stack web application using Laravel.
- Understand MVC architecture and backend development.
- Work with database migrations and ORM.
- Explore administrative panel development.
- Implement structured access control.
- Improve problem-solving and software development skills.

## 🔮 Future Improvements

- Advanced news search and filtering.
- News categories and tags.
- Reader comments and interactions.
- Search engine optimization.
- REST API integration.
- Improved analytics and reporting.
- Enhanced user experience and accessibility.

## 👨‍💻 Developer

**Sohan Pokhrel**

GitHub: [@sohanpokhrel](https://github.com/sohanpokhrel)

Project Repository: [NewsPortal](https://github.com/sohanpokhrel/NewsPortal)

## 📄 License

This project is distributed under the MIT License, subject to the project's actual licensing terms.

---

⭐ If you find this project interesting, consider giving the repository a star!