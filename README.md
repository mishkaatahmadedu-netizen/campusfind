# CampusFind — A Campus Lost & Found Website

A simple, beginner-friendly university Web Technology project built with **HTML5, CSS3, Vanilla JavaScript, PHP (MySQLi), and MySQL** following the faculty's MVC folder pattern (`index.php` -> `controllers/` -> `models/` -> `views/` + AJAX live search).

## Folder Structure

- `index.php` — Redirects to `controllers/home.php`
- `models/` — Database connection (`db.php`) and data classes (`User.php`, `Item.php`, `Claim.php`, `Report.php`)
- `controllers/` — Request handling, session/CSRF/upload checks, and routing to views
- `views/` — HTML5 templates and reusable header/sidebar/footer partials
- `assets/css/style.css` — Responsive Grid/Flexbox stylesheet
- `assets/js/script.js` — Client-side validation, image preview, delete confirmation, and `XMLHttpRequest` live search
- `assets/images/placeholder.png` — Default photo for items without an uploaded image
- `uploads/items/` — Stores uploaded item photos
- `database/campusfind.sql` — Creates `campusfind_db` and inserts sample users, items, claims, and flagged reports

## Setup in XAMPP

1. Copy the `campusfind` folder into `C:\xampp\htdocs\campusfind`.
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Click **Import**, choose `C:\xampp\htdocs\campusfind\database\campusfind.sql`, and click **Import**.
5. Open `http://localhost/campusfind/` in your browser.

## Sample Accounts (from `campusfind.sql`)

- **Administrator**: `admin@campusfind.edu` / `admin123`
- **Student (Owner & Finder)**: `rahim@student.edu` / `student123`
- **Other Students**: `karim@student.edu` / `student123`, `hasan@student.edu` / `student123`, `nusrat@student.edu` / `student123`
