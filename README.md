# Purchasing System

A web-based Purchasing application built with Laravel and Tailwind CSS. This project was developed as a skill test, focusing on managing Master Customers and complex Purchase Orders (Headers and Details).

## 🚀 Features

- **Master Customer Management**: Manage customer profiles and data efficiently.
- **Purchase Order Management**: 
  - Manage PO Headers (order numbers, dates, status).
  - Manage PO Details (line items, quantities, pricing).
- **Modern Stack**: Front-end beautifully styled with Tailwind CSS via Vite.
- **Robust Backend**: Backed by the latest features of Laravel (PHP ^8.3).

## 🛠️ Tech Stack

- **Backend**: Laravel ^13.0, PHP ^8.3
- **Frontend**: Tailwind CSS ^4.0, Vite, Blade Templates
- **Database**: MySQL / SQLite (configured via `.env`)

## ⚙️ Local Setup

Follow these steps to set up the project on your local machine:

1. **Clone the repository:**
   ```bash
   git clone <your-repository-url>
   cd purchasing-app
   ```

2. **Install PHP Dependencies:**
   ```bash
   composer install
   ```

3. **Install Frontend Dependencies:**
   ```bash
   npm install
   ```

4. **Environment Setup:**
   Duplicate the `.env.example` file and generate a fresh application key.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Configuration:**
   Update the `.env` file with your database credentials. 
   
6. **Run Migrations (and Seeders):**
   ```bash
   php artisan migrate --seed
   ```

7. **Run the Development Servers:**
   Open two terminals.
   In the first one:
   ```bash
   php artisan serve
   ```
   In the second one:
   ```bash
   npm run dev
   ```
   Access the app at `http://localhost:8000`.

## 👨‍💻 Author

**Ubaydillah**
Developed as part of a technical skill test.
