Tour Companion - XAMPP PHP/MySQL Project

Setup
1. Install XAMPP and start Apache + MySQL.
2. Copy this project to your XAMPP htdocs folder (e.g., C:\\xampp\\htdocs\\tour-companion).
3. Import the `tour_companion.sql` file using phpMyAdmin or MySQL CLI to create the database and tables.
4. Edit `includes/db.php` if your MySQL credentials are different.
5. Run `admin/create_admin.php` once (visit in browser) to create an admin account (default: admin@example.com / AdminPass123).
6. Open `http://localhost/tour-companion/` in your browser.

Notes
- Frontend HTML/CSS kept as-is where possible; server-side endpoints were added to handle forms.
- For production, harden sessions, HTTPS, and secure cookie flags.

Quick tests
- Register a user via registration.php
- Login via login.php
- Admin export: login as admin and open admin/export-users.php to download CSV
