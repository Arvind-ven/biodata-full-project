# Online Bio-data Creation, Customization and Management System

**Student:** ARVIND R | **USN:** 1EP24CS018 | **Academic year:** 2026-27

## What is included?

1. Registration, password hashing, login and PHP sessions.
2. Bio-data form, photo upload and server-side validation.
3. PHP with PDO and a MySQL/MariaDB database.
4. Font, size, color and layout customization.
5. Live JavaScript preview and saved preview page.
6. Save, retrieve and update bio-data for the signed-in user.
7. PDF download through Dompdf (one-time Composer install); browser Print > Save as PDF fallback.
8. Extra features: private photo access, three layout themes, responsive design, CSRF tokens and input checks.
9. Demonstration checklist below.

## Setup on Windows with XAMPP

1. Install XAMPP from https://www.apachefriends.org/download.html and use its Control Panel to start **Apache** and **MySQL** (MariaDB in recent XAMPP releases).
2. Copy the entire `biodata_full_project` folder to `C:\xampp\htdocs\biodata_full_project`.
3. Visit `http://localhost/phpmyadmin` and choose **Import**. Import `database.sql`. It creates the `biodata_lab` database and its two tables.
4. Open `config.php`. Default local XAMPP credentials are `root` with an empty password. Change DB_USER and DB_PASS if yours are different.
5. Visit **http://localhost/biodata_full_project/** (do not double-click the PHP files).
6. Register a test account, log in, fill in bio-data, select a photo, customize styles and save.
7. Click **Preview** to retrieve the saved record, then **Edit** to update it.
8. For true server-side PDF download, install Composer from https://getcomposer.org/ then open a terminal inside this project folder and run `composer install`. This installs the Dompdf dependency defined in `composer.json`. Until then, use **Print > Save as PDF** from the preview page.

**Note:** XAMPP already includes PHP and a MySQL-compatible MariaDB database. You do not need to install a separate MySQL server. VS Code edits the files, but Apache executes PHP.

## File guide

- `index.php` - landing page
- `register.php`, `login.php`, `logout.php` - account and sessions
- `config.php` - PDO connection and shared functions
- `dashboard.php` - bio-data form and customization
- `save.php` - insert/update, validation, photo upload
- `preview.php` - retrieve and display saved bio-data
- `photo.php` - authenticated photo display
- `export_pdf.php` - Dompdf download
- `style.css` - all page styles
- `app.js` - live preview and photo preview
- `database.sql` - database schema
- `uploads/.htaccess` - blocks direct access to uploaded photos on Apache

## Live demonstration (Topic 9)

1. Register an account.
2. Log out and log back in.
3. Enter bio-data and upload a photo.
4. Change font, size, color and layout; observe live preview.
5. Save; open Preview; show that details are retrieved from the database.
6. Edit a detail; save again; show the update.
7. Download the PDF (after Composer setup), or use browser Print > Save as PDF.
8. Log out; try opening dashboard again to show it redirects to Login.

## Scope and safety

This is a **local academic demonstration**, not a production-ready identity system. Do not expose it publicly without HTTPS, hardened server configuration, rate limiting, upload malware scanning and further security review. Never commit real passwords, user records or photos to GitHub. The `uploads` folder must remain writable by Apache. This ZIP contains **source code only**, not the XAMPP installer, Composer executable or downloaded `vendor/` dependencies.
