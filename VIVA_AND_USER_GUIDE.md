# CampusFind — Complete Viva Defense & User Guide

Welcome! This guide explains **every technical term**, **every database table and column**, **every PHP/HTML/CSS/JS file**, and **how to run and use the entire website** step by step—so you can confidently explain and demonstrate CampusFind in your university Web Technology viva without needing to Google anything.

---

## Part 1: Plain-English Glossary (Every Term Explained Simply)

| Term | Simple Meaning (What to Say in Viva) |
| :--- | :--- |
| **MVC (Model–View–Controller)** | A clean way to organize code into 3 parts: **Model** talks to the database, **Controller** handles logic/sessions/decisions, and **View** shows the HTML page. Our folder structure follows the faculty's `MVC version` example. |
| **MySQLi (`mysqli_connect`)** | PHP's built-in MySQL driver used to connect PHP to the MySQL database and run queries. |
| **Prepared Statement (`mysqli_prepare`)** | A safe SQL query where placeholders (`?`) are sent separately from user input (`mysqli_stmt_bind_param`). This stops **SQL Injection** attacks (where someone types SQL code inside a login or search box). |
| **Primary Key (`id`)** | A unique ID number automatically given to every row (`AUTO_INCREMENT`) so each user, item, claim, or report can be identified unambiguously. |
| **Foreign Key (`FOREIGN KEY`)** | A column in one table that points to the Primary Key of another table (for example, `items.user_id` points to `users.id`), linking who posted which item. |
| **`ON DELETE CASCADE`** | A database rule meaning: if a user is deleted, MySQL automatically deletes their items/claims/reports too so no broken links remain. |
| **`ENUM`** | A restricted list of allowed words (for example, `role` can only be `'student'` or `'admin'`). Invalid values are blocked by MySQL. |
| **Index (`INDEX`)** | Like a book's index at the back—makes searching/filtering columns like `item_name`, `category`, `location`, and `status` much faster. |
| **InnoDB** | MySQL's default table engine that supports Foreign Keys (`ON DELETE CASCADE`) and reliable transactions. |
| **Session (`$_SESSION`)** | Temporary server-side memory for a logged-in user. Once you log in, PHP remembers your `user_id`, `full_name`, `student_id`, and `role` across pages until you click Logout. |
| **`session_regenerate_id(true)`** | Gives the user a brand-new session ID right after login so attackers cannot hijack an old session ID (**Session Fixation** protection). |
| **`password_hash()` & `password_verify()`** | `password_hash()` scrambles a password into an irreversible **bcrypt** string before saving to MySQL. `password_verify()` checks a typed password against that stored hash during login. |
| **XSS & `htmlspecialchars()`** | **XSS (Cross-Site Scripting)** happens if a user submits `<script>...</script>` in a text box and the browser runs it. Our helper function `e()` wraps `htmlspecialchars()` to turn `<` and `>` into harmless text. |
| **CSRF Token (`csrf_token`)** | A secret random code stored in `$_SESSION` and placed inside hidden form inputs. It proves a POST request came from our own website form, not a fake external site. |
| **GET vs POST** | **GET** puts parameters in the URL (used for searching, filtering, and viewing pages like `item_details.php?id=4`). **POST** sends data privately inside the request body (used for login, creating, editing, approving, or deleting data). |
| **AJAX (`XMLHttpRequest`)** | Lets JavaScript send a background request to `controllers/search.php` as you type and update only the results area (`innerHTML`) without reloading the whole page. |
| **`enctype="multipart/form-data"`** | Required HTML form attribute whenever a form uploads a file (like an item photo). |
| **MIME Check (`finfo`)** | Checks the *real file content* on the server (not just the `.jpg` filename extension) so nobody can rename a `.php` script to `hack.jpg` and upload it. |
| **CSS Variables (`:root`)** | Reusable color names (`--navy`, `--blue`, `--orange`, `--green`) defined once at the top of `style.css`. |
| **CSS Flexbox & Grid** | **Flexbox** arranges items in one row/column (navbar, topbar, buttons). **Grid** creates 2D rows and columns (sidebar + content layout, 4 stat cards, 3-column item cards). |

---

## Part 2: Database Architecture (`database/campusfind.sql`)

The database is named **`campusfind_db`** and uses **4 connected tables**:

```mermaid
erDiagram
    users ||--o{ items : "posts (user_id)"
    users ||--o{ claims : "submits (claimant_id)"
    items ||--o{ claims : "receives (item_id)"
    users ||--o{ reports : "flags (reporter_id)"
    items ||--o{ reports : "is flagged in (item_id)"
```

### Table 1: `users` (Accounts for Students & Admin)
- `id`: Unique user ID (`INT AUTO_INCREMENT PRIMARY KEY`).
- `full_name`: User's full name (`VARCHAR(100)`).
- `student_id`: University ID like `22-46101-1` (`VARCHAR(30) UNIQUE` — prevents duplicate IDs).
- `email`: Login email (`VARCHAR(120) UNIQUE` — prevents duplicate emails).
- `password`: Encrypted bcrypt password hash (`VARCHAR(255)`).
- `role`: `ENUM('student', 'admin')` — separates normal students from administrators. Note: one student account can act as **both** Item Owner and Item Finder.
- `status`: `ENUM('active', 'deactivated')` — lets the admin block suspicious accounts.
- `created_at`: Automatic timestamp when registered.

### Table 2: `items` (Lost & Found Reports)
- `id`: Unique item report ID (`PRIMARY KEY`).
- `user_id`: Foreign key to `users(id)` — identifies who reported the item.
- `item_name`: Title like `"Black Leather Wallet"`.
- `category`: `ENUM` of the 8 allowed categories (`Electronics`, `Wallets and money`, `ID cards and documents`, `Books and stationery`, `Bags`, `Keys`, `Clothing`, `Other`).
- `description`: Detailed text description.
- `report_type`: `ENUM('lost', 'found')` — separates lost items from found items.
- `location`: Campus place (e.g., `University Library`, `Cafeteria`).
- `item_date`: Date lost or found (`DATE`).
- `image`: Path to photo (`uploads/items/...` or default `assets/images/placeholder.png`).
- `contact_preference`: Private contact info (hidden from public until a claim is accepted).
- `status`: `ENUM('pending', 'active', 'resolved', 'rejected')`:
  - `pending`: Newly submitted; waiting for admin approval.
  - `active`: Approved by admin; visible in public search.
  - `resolved`: Item returned/recovered.
  - `rejected`: Declined by admin.

### Table 3: `claims` (Ownership Claims on Found Items)
- `id`: Unique claim ID (`PRIMARY KEY`).
- `item_id`: Foreign key to `items(id)` — which found item is being claimed.
- `claimant_id`: Foreign key to `users(id)` — which student is claiming it.
- `message`: Claimant's explanation.
- `identifying_detail`: Secret proof detail (e.g., `"Blue metro card inside left slot"`).
- `contact_info`: Claimant's phone/email.
- `status`: `ENUM('pending', 'accepted', 'rejected', 'completed')`.

### Table 4: `reports` (Flagged/Suspicious Listings for Admin Review)
- `id`: Unique flag ID (`PRIMARY KEY`).
- `reporter_id`: Foreign key to `users(id)` — student who flagged the post.
- `item_id`: Foreign key to `items(id)` — flagged listing.
- `reason`: Why the user flagged it.
- `status`: `ENUM('pending', 'reviewed', 'dismissed')`.

---

## Part 3: Code Section-by-Section Mapping

Every feature maps cleanly to a **Controller** (logic), **Model** (database), and **View** (HTML):

### A. Entry Point & Core Plumbing
- `index.php`: Redirects the root URL straight to `controllers/home.php`.
- `models/db.php`: Connects PHP to MySQL (`campusfind_db`) via `mysqli_connect` and sets `utf8mb4` charset.
- `controllers/auth_check.php`: Included by every controller. Starts PHP sessions, defines `e()` (XSS escaping), `requireLogin()` / `requireAdmin()` (authorization), `csrfToken()` / `verifyCsrf()` (CSRF defense), `setFlash()` / `getFlash()` (success/error banners), and `handleImageUpload()` (validates size <= 2 MB, extension, real MIME via `finfo_file`, and `getimagesize()`, then saves a unique `uniqid()` filename in `uploads/items/`).

### B. Models (`models/`)
- `models/User.php`: `findByEmail()`, `findByStudentId()`, `register()`, `updateProfile()`, `updatePassword()`, `getAllUsers()`, `setStatus()`, `countStudents()`.
- `models/Item.php`: `categories()`, `create()`, `findById()`, `getRecentActive()`, `searchItems()` (dynamic prepared query for keyword, category, location, date, status), `getByUser()`, `countUserItems()`, `update()`, `deleteByOwner()`, `deleteByAdmin()`, `setStatus()`, `getAllForAdmin()`, `countAll()`.
- `models/Claim.php`: `create()`, `hasPendingClaim()` (prevents duplicate pending claims), `hasApprovedClaim()` (unlocks finder's private contact), `findByIdWithItem()`, `getByClaimant()`, `getForFinder()`, `countActiveForClaimant()`, `setStatus()`, `getAllForAdmin()`, `countPending()`.
- `models/Report.php`: `create()`, `getAll()`, `setStatus()`.

### C. Authentication (`controllers/` + `views/`)
- `controllers/register.php` + `views/register.php`: Validates form + CSRF, checks duplicate email and student ID, hashes password with `password_hash($password, PASSWORD_DEFAULT)`, inserts student with `role = 'student'`.
- `controllers/login.php` + `views/login.php`: Verifies password with `password_verify()`, checks `status === 'active'`, calls `session_regenerate_id(true)`, and redirects `admin` -> `admin_dashboard.php` or `student` -> `dashboard.php`.
- `controllers/logout.php`: Calls `session_unset()` and `session_destroy()`, then redirects to `login.php`.

### D. Public Homepage & Live Search
- `controllers/home.php` + `views/home.php`: Displays hero intro, Lost/Found CTA buttons, search bar, 3 recent active lost items, 3 recent active found items, and "How It Works".
- `controllers/lost_items.php` & `controllers/found_items.php` + `views/items_list.php`: Filter lost/found items using GET parameters (`keyword`, `category`, `location`, `item_date`, `status`).
- `controllers/search.php` + `views/search_rows.php` + `liveSearchItems()` in `assets/js/script.js`: Live AJAX search using `XMLHttpRequest` (`POST`) returning HTML card fragments without refreshing the page.

### E. Student Dashboard, Reporting & Claims
- `controllers/dashboard.php` + `views/dashboard.php`: Computes 4 summary counts (`My Lost Items`, `My Found Items`, `Active Claims`, `Items Recovered`), recent activity table, 2 recent claim cards, and 3 recent campus items.
- `controllers/report_lost.php` & `controllers/report_found.php` + `views/item_form.php`: Submits new lost/found reports (`status = 'pending'` until admin approves) with optional image upload and JS image preview (`previewItemImage()`).
- `controllers/edit_report.php` & `controllers/delete_report.php`: Enforces ownership (`$item['user_id'] == $_SESSION['user_id']`) before allowing edits or deletes.
- `controllers/item_details.php` + `views/item_details.php`: Shows item details, hides `contact_preference` unless viewer is owner, admin, or accepted claimant, and allows flagging suspicious posts into `reports`.
- `controllers/submit_claim.php` + `views/submit_claim.php`: Prevents claiming own item, duplicate pending claims, or non-active items.
- `controllers/my_reports.php` + `views/my_reports.php` + `controllers/claim_action.php`: Displays student's own reports AND claims received on their found items so the finder can click **Accept**, **Reject**, or **Mark Returned** (setting claim -> `completed` and item -> `resolved`).
- `controllers/my_claims.php` + `views/my_claims.php`: Shows submitted claims and reveals the finder's contact preference once accepted.
- `controllers/profile.php` + `views/profile.php`: Updates name, email, and optional password (role is read-only).

### F. Administrator Panel (Guarded by `requireAdmin()`)
- `controllers/admin_dashboard.php` + `views/admin_dashboard.php`: Shows 5 counts (Total Students, Lost Reports, Found Reports, Pending Claims, Resolved Items) and pending items awaiting approval.
- `controllers/admin_reports.php` + `views/admin_reports.php`: Filter all reports and **Approve**, **Reject**, or **Remove** any report.
- `controllers/admin_claims.php` + `views/admin_claims.php`: View all claim requests and proof details across campus.
- `controllers/admin_users.php` + `views/admin_users.php`: View all users and **Deactivate** / **Activate** suspicious student accounts.
- `controllers/admin_reviews.php` + `views/admin_reviews.php`: Review flagged content reports and reject fake listings or dismiss reports.

---

## Part 4: Step-by-Step User Guide (How to Run & Use Every Section)

### Step 1: Start XAMPP & Import Database
1. Copy the `campusfind` folder into `C:\xampp\htdocs\campusfind`.
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`, click **Import**, select `C:\xampp\htdocs\campusfind\database\campusfind.sql`, and click **Import**.
4. Open `http://localhost/campusfind/` in your browser.

### Step 2: Public Homepage (`controllers/home.php`)
![CampusFind Homepage Annotated](./docs/images/01_homepage_annotated.png)

1. **Public Navbar (`views/partials/public_header.php`)**: Lets visitors jump between Home, Browse Lost Items, Browse Found Items, Login, and Register (or Dashboard/Logout when signed in).
2. **Lost / Found Buttons**: Quick shortcuts to report a lost or found item (redirects to `login.php` if not logged in).
3. **Search Bar**: Submits your keyword via GET directly to `found_items.php`.
4. **Active Lost & Found Cards**: Automatically loaded from MySQL (`Item::getRecentActive()`) showing only `active` (approved) listings.

### Step 3: Student Dashboard (`controllers/dashboard.php`)
Log in with Student account **`rahim@student.edu` / `student123`** (or register a new student):

![CampusFind Student Dashboard Annotated](./docs/images/02_student_dashboard_annotated.png)

1. **Fixed Sidebar (`views/partials/sidebar_layout_top.php`)**: Highlights the current active tab in blue and provides one-click navigation across all student features.
2. **Student Session Header**: Shows initials (`RA`), name (`Rahim Ahmed`), and role (`Student`) loaded from `$_SESSION`.
3. **Welcome Banner Buttons**: Orange **Report Lost Item** (`report_lost.php`) and Green **Report Found Item** (`report_found.php`).
4. **Live MySQL Stat Cards**: Real-time counts queried from `items` and `claims` for the logged-in student (`My Lost Items`, `My Found Items`, `Active Claims`, `Items Recovered`).
5. **Recent Activity & My Recent Claims**: Lists the student's reports with color-coded badges (`Active` blue, `Pending` orange, `Resolved` green) and recent claim status cards.

### Step 4: Browse, Search & Claim Found Items (`controllers/found_items.php`)
![CampusFind Browse Found Items Annotated](./docs/images/03_found_items_annotated.png)

1. **+ Report Found Form**: Opens `report_found.php` so any student who finds an item on campus can post it with an optional photo.
2. **GET + AJAX Live Filter (`controllers/search.php`)**: As you type a keyword/location or change Category/Date/Status, `liveSearchItems()` sends a background `XMLHttpRequest` to `search.php` and updates the grid instantly. Clicking **Clear** resets all filters.
3. **View Details & Submit Claim**:
   - Click **View Details** (`item_details.php?id=...`) to read the full description (private contact stays hidden) or flag a suspicious listing.
   - Click **Submit Claim** (`submit_claim.php?item_id=...`) to enter your claim message, private proof detail, and contact info.
   - Then the finder (`karim@student.edu` / `student123`) opens **My Reports** -> **Claims Received for My Found Items** to click **Accept** or **Reject**, and later **Mark Returned** after physical handover!

### Step 5: Administrator Dashboard (`controllers/admin_dashboard.php`)
Log in with Admin account **`admin@campusfind.edu` / `admin123`**:

![CampusFind Admin Dashboard Annotated](./docs/images/04_admin_dashboard_annotated.png)

1. **Admin-Only Menu (`requireAdmin()`)**: Only users with `$_SESSION["role"] === "admin"` can access `admin_*.php` pages; students are redirected back to `dashboard.php`.
2. **System-Wide MySQL Stats**: Live counts of Total Students, Lost Reports, Found Reports, Pending Claims, and Resolved Items.
3. **Approve / Reject Pending Reports**: New student submissions start as `pending` so the admin can **Approve** (making them `active` on public listings) or **Reject** fake/inappropriate posts. Admins can also manage all claims (`admin_claims.php`), deactivate suspicious accounts (`admin_users.php`), and review user-flagged content (`admin_reviews.php`).

---

## Part 5: Likely Viva Questions & Simple Answers

1. **Why does one student account handle both Lost and Found items?**
   > Because any student can lose an item today and find someone else's item tomorrow. Instead of forcing two accounts, `items.report_type` (`lost` or `found`) separates the listings under the same `users.id`.
2. **How do you prevent SQL Injection?**
   > Every query taking user input uses `mysqli_prepare()` and `mysqli_stmt_bind_param()`, so user input is never concatenated into SQL strings.
3. **How do you prevent XSS (Cross-Site Scripting)?**
   > Every value printed inside HTML views passes through our `e()` helper (`htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`).
4. **How do you protect uploaded images so someone can't upload a `.php` shell?**
   > `handleImageUpload()` in `auth_check.php` checks 4 things: file size <= 2 MB, allowed extension (`jpg/jpeg/png/webp`), actual file MIME type via `finfo_file()`, and real image dimensions via `getimagesize()`, and renames the file using `uniqid()`.
5. **How do you keep private contact information safe?**
   > In `item_details.php`, `contact_preference` is hidden from public visitors and only revealed to the item owner, admin, or a student whose claim was `accepted` or `completed`.
6. **What happens when an item is returned?**
   > In `claim_action.php`, when the finder clicks **Mark Returned**, `claims.status` becomes `'completed'` and `items.status` becomes `'resolved'`, so it leaves active search listings while staying in the owner's history.
