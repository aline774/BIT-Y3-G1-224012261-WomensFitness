FITHER — ONLINE WOMEN'S FITNESS PROGRAM
========================================

REQUIREMENTS
- XAMPP (Apache and MySQL)
- PHP 8+ recommended
- MySQL / MariaDB

INSTALLATION
1. Extract the online_womens_fitness folder into:
   C:\xampp\htdocs\
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Import database.sql.
   This creates the database womens_fitness and all required tables.
5. If your MySQL username/password differs from the XAMPP defaults,
   update config.php.
6. Open http://localhost/online_womens_fitness/

FIRST TRAINER ACCOUNT
For this starter version, registration offers trainer or member account types.
For a real deployment, trainer registration should be restricted and approved.
To change a registered account to trainer in phpMyAdmin:
  UPDATE users SET role='trainer' WHERE email='your-email@example.com';

FEATURES
- Member/trainer registration and login
- Password hashing and session-based access control
- Trainer program creation
- Program search
- Member enrolment
- Trainer weekly workout creation
- Per-member workout completion and progress percentage
- Responsive layout for mobile and desktop
# DEMO VIDEO
youtube:https://youtu.be/xwmTFMsZcyk

DATABASE TABLES
- users
- programs
- enrolments
- workouts
- workout_logs (stores each member's completed workouts)

IMPORTANT
This is a learning-project starter application. Before public deployment,
add CSRF protection, email verification, password reset, stricter trainer
approval, HTTPS, rate limiting, validation and production database credentials.


UPDATED FEATURES
- Dedicated administrator dashboard with system statistics and program reports
- CSV export for program performance reports
- Dedicated trainer dashboard with program, workout and member-progress views
- Member dashboard remains separate
- Welcome modal after successful registration and login
- Interactive search, dismissible notifications, form feedback and confirmation support

ADMIN ACCOUNT SETUP (NO DATABASE SCHEMA CHANGES)
1. Import/use your existing womens_fitness database as before.
2. Open http://localhost/online_womens_fitness/setup_admin.php once.
3. Admin login:
   Email: admin@fither.local
   Password: FitHerAdmin@2026
4. IMPORTANT: Delete setup_admin.php immediately after the account is created.
5. Log in and open Admin reports from the navigation.

The admin account is stored as a normal users row with the existing member enum value;
PHP recognizes the configured ADMIN_EMAIL as the administrator. Do not change database.sql.
Change ADMIN_EMAIL in config.php if you use a different admin email. Change the starter
password by updating the account through a secure password-management process before
using this outside a local learning environment.


LATEST UPDATE
- Home page: role chooser (member / trainer / admin), live statistics, latest programs,
  rotating headline, and a signed-in banner linking to your own dashboard.
- Login: choose Admin, Trainer or Member. Opening a protected page while logged out sends
  you to login with that role pre-selected; after login you return to the page you wanted.
  If the account's role differs from the tab chosen, the correct tab is selected for you.
- Welcome dialog: "Welcome back, <name>!" with a "Continue to dashboard" button
  (Esc, the X button and clicking outside also close it). Numbers animate after it closes.
- Dashboards: animated counters, search, filter chips, sortable columns, "show more",
  CSV export of the current view; admin has tabs, clickable stat cards and an account
  detail dialog (email / copy email). No database changes are needed.
