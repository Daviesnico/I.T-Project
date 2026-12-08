SCIRMS - Smart Community Issue Reporting & Management System

INSTALL / UPDATE (XAMPP)
1. Make a backup copy of your current C:\xampp\htdocs\SCIRMS folder.
2. Extract this ZIP. Copy the inner SCIRMS project folder into C:\xampp\htdocs\SCIRMS (or another folder name of your choice). Do not copy the outer packaging folders.
3. Keep your existing MySQL database named scirms_db. Do NOT import the SQL dump over your live database and do NOT drop or recreate tables.
4. Confirm config/database.php uses localhost, database scirms_db, username root and your local MySQL password.
5. Start Apache and MySQL in XAMPP.
6. Open http://localhost/SCIRMS/ (or use the folder name you selected). Sign in with your existing account. The application now determines its base URL from its installed folder.

UPLOADS
The complaint form automatically creates uploads/evidence if it is missing. It accepts up to 3 JPG, PNG or WebP images, maximum 5 MB each. If uploads fail, ensure the folder C:\xampp\htdocs\SCIRMS\uploads\evidence exists and is writable by Apache.

ADMIN SETUP
Public registration creates citizen accounts only. To promote a trusted existing account to administrator, use phpMyAdmin > scirms_db > SQL and run (replace the email):
UPDATE users SET role='admin', account_status='active' WHERE email='your-admin-email@example.com';
For a field officer, use role='officer' instead. Then sign out and sign back in.

IMPORTANT
- The included database_backup_scirms_db.sql is a BACKUP/reference only. It contains a snapshot of the schema and sample records from the uploaded project. Do not import it into an already populated database.
- This package is based on the SCIRMS ZIP and SQL export previously provided. It does not replace or modify your live database automatically.
- Before public internet deployment, configure HTTPS, non-default database credentials, server-side backups, stricter upload scanning, rate limiting and production error logging.

FEATURES IN THIS BUILD
Citizen: registration, login, dashboard, complaint submission, optional photo evidence, complaint list, detail/history, notifications, profile.
Admin: dashboard, complaint search/filter, status/priority updates, officer assignment, user role/status management, reports, printable analytics, activity logs.
Officer: assigned complaint list, progress updates, resolution workflow, citizen notifications.
Shared: PDO prepared statements, password hashing, role checks, CSRF tokens on forms, session ID regeneration, activity logging.
