# Sentinel Academy - Web Design Final Project

Sentinel Academy is a fictional cybersecurity training organization. This project uses HTML5, CSS3, JavaScript, PHP, and MySQL.

Live site: [https://sentinelacademy.rf.gd](https://sentinelacademy.rf.gd)

Project report: [PROJECT_REPORT.md](PROJECT_REPORT.md)

## Pages

- `index.php` - Home
- `about.php` - Organization description
- `services.php` - Training programs
- `learning-lab.php` - Career quiz, phishing-awareness challenge, achievement badges, and security readiness check
- `contact.php` - Database-backed contact form
- `login.php` and `register.php` - Member authentication
- `admin.php` - Protected administrator dashboard

## Local setup

1. Install or start XAMPP.
2. Copy this folder into `C:\xampp\htdocs\`.
3. Start Apache and MySQL.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import `sql/schema.sql`.
6. Open `http://localhost/Web-design-final-project--Khalid-Noel-IT2A/`.

## Public deployment (InfinityFree)

This project requires a PHP/MySQL host; GitHub Pages does not execute PHP. InfinityFree currently advertises PHP and MySQL on its free hosting plan. Create your own account at [InfinityFree](https://www.infinityfree.com/) and keep its control-panel, FTP, and database credentials private.

1. Create a free hosting account and choose a free subdomain. Enable its SSL/HTTPS option when available.
2. Create a MySQL database in the hosting control panel. Note the database host, database name, username, and password.
3. In the host's phpMyAdmin, select the newly created database and import `sql/schema-hosted.sql`.
4. Copy `config/database.local.example.php` to `config/database.local.php` on the host. Enter the database values from the control panel. `database.local.php` is intentionally excluded from Git; never commit or share the populated file.
5. Upload the project files and folders to the hosting account's web root. Do not upload `.git`, local database files, or development-only data. Keep the `.htaccess` protection files in place.
6. Visit the site's HTTPS URL and verify the home page, navigation, contact form, account registration/login, Learning Lab interactions, and admin dashboard.
7. Register a member account, then use the selected database's phpMyAdmin to promote that account to administrator:

   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'your-account-email@example.com';
   ```

   Sign out and back in to test the admin dashboard. Use an account you control and remove test messages/users afterward.
8. Add the final hosted URL and test results to `PROJECT_REPORT.md`.

The readiness check is educational and should not be used as a formal security audit. For a public demo, use test data only. The PHP session cookie is marked `Secure` automatically when the request uses HTTPS.

## Database connection

The local defaults in `config/database.php` use MySQL host `127.0.0.1`, database `sentinel_academy`, user `root`, and an empty password. On the host, use the untracked `config/database.local.php` file or set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.

## Administrator account

Register a normal account through `register.php`, then run this SQL:

```sql
USE sentinel_academy;
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

Log out and log in again to access `admin.php`.

## Security features

- Passwords use `password_hash()` and `password_verify()`.
- Database queries use PDO prepared statements.
- Forms use CSRF session tokens.
- Admin routes require an authenticated administrator role.
- Output uses `htmlspecialchars()` to prevent XSS.

## Visual theme

The interface uses a black, neon-green, and dark-surface color scheme. The home hero includes a lightweight animated JavaScript canvas that renders falling `0` and `1` characters as a live matrix-style wallpaper.

The home page also includes an animated career-pathway showcase with ethical hacking, digital forensics, cybersecurity leadership, cybersecurity architecture, SOC analysis, security engineering, and cloud security. Direct SVG role icons and tabs update the featured role and skills.

## Interactive Learning Lab

The Learning Lab offers a three-question career matcher, a phishing-awareness exercise with ten fictional suspicious and legitimate email scenarios, and a five-practice security readiness snapshot. Each retry selects a different message, and feedback explains the clues. Activity completion badges and progress are stored in the visitor's browser with `localStorage`; no quiz responses or organization details are sent to the server. The readiness check is educational and is not a formal security audit.