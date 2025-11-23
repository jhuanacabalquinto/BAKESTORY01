# BakeStory

BakeStory is a simple PHP/MySQL web application for a bakery-style site. It includes:

- Home page
- About page
- Best Sellers
- Packages
- Gallery
- Contact form (stores inquiries in the database)
- Basic authentication (admin and users)

## Requirements

- XAMPP (or any Apache + PHP + MySQL stack)
  - PHP 7.4+ (or compatible with your XAMPP)
  - MySQL / MariaDB

## Project Structure

- `index.php` – Home page
- `about.php` – About page
- `best_sellers.php` – Best sellers listing
- `packages.php` – Packages listing
- `gallery.php` – Gallery page
- `contact.php` – Contact page
- `contact_process.php` – Contact form handler
- `login.php`, `register.php`, `profile.php`, `logout.php` – Auth & profile pages
- `includes/` – Shared files (e.g. `db_connect.php`)
- `assets/` – CSS, JS, images, etc.
- `bakestory.sql` – Database schema and sample data

## Setup Instructions

1. **Copy project into XAMPP**
   - Place the `bakestory` folder in: `C:/xampp/htdocs/`

2. **Start XAMPP services**
   - Start **Apache**
   - Start **MySQL**

3. **Create and import the database**
   1. Open phpMyAdmin: `http://localhost/phpmyadmin`
   2. Click **Databases** → create a database named **`bakestory`**
   3. Click the `bakestory` database in the left sidebar
   4. Go to the **Import** tab
   5. Select `bakestory.sql` from the project root
   6. Click **Go** to import

   After import you should see tables like: `admin`, `users`, `products`, `packages`, `gallery`, `inquiries`.

4. **Database connection configuration**

   The connection is defined in `includes/db_connect.php`:

   ```php
   $servername = "localhost";
   $username   = "root";
   $password   = ""; // default XAMPP password
   $dbname     = "bakestory";
   ```

   Adjust `$username`, `$password`, or `$dbname` if your MySQL setup is different.

5. **Run the application**

   Open a browser and visit:

   - `http://localhost/bakestory/` (home page)
   - `http://localhost/bakestory/contact.php` (contact form)

## Default Admin Account

`bakestory.sql` seeds one admin user:

- Email: `admin@bakestory.com`
- Password: `admin123`

Use this to log into any admin-only areas (if present in your version of the project).

## Troubleshooting

- **Error: Unknown database 'bakestory'**
  - Make sure you created the `bakestory` database and imported `bakestory.sql`.
- **Error: Unknown database 'bake_story'**
  - Update `includes/db_connect.php` and set `$dbname = "bakestory";` (or match your actual DB name).

If you run into other errors, note the exact message and line number, then fix the configuration or share the error for debugging.
