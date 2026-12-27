EVENTHUB — Two Databases + Sessions/Cookies + File Upload
=========================================================

SETUP (XAMPP)
1. Copy "eventhub" folder into htdocs
   (e.g. C:\xampp\htdocs\eventhub)
2. Start Apache + MySQL
3. Open http://localhost/phpmyadmin
4. Click "Import" -> choose database.sql -> click "Go"
   This creates BOTH databases:
     - eventhub        (public: users, events, registrations)
     - eventhub_admin  (admin: admins, admin_log)
5. Make sure "uploads/" folder exists (with .gitkeep)
6. Open http://localhost/eventhub/index.php

ADMIN LOGIN
   URL:      http://localhost/eventhub/login.php
   Email:    admin@eventhub.com
   Password: admin123
   Login As: Admin

USER LOGIN
   Sign up first at signup.php, then login as User.

ADMIN ABILITIES
   - Add new event (with optional banner upload)
   - Delete event (cascades its registrations)
   - Cancel any registration
   - Delete any registration permanently
   - View recent admin activity (admin_log)

USER ABILITIES
   - Sign up / login / logout (with 3-attempt lockout)
   - Browse events, view details
   - Register (guest or logged in)
   - View own registrations
   - Cancel own registration (ownership checked)

SECURITY FIXES INCLUDED
   - Remember-me cookie read back to pre-fill login email
   - Cookie "secure" flag only set on HTTPS (works on localhost)
   - User can only cancel own bookings
   - Admin session regenerated on login
   - Admin actions logged in eventhub_admin.admin_log

IF ADMIN HASH DOESN'T MATCH admin123:
   php -r "echo password_hash('admin123', PASSWORD_DEFAULT);"
   Paste result into database.sql admins INSERT and re-import.