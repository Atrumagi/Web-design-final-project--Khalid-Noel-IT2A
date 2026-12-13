# Sentinel Academy - Web Design Final Project

Sentinel Academy is a fictional cybersecurity training organization. This project uses HTML5, CSS3, JavaScript, PHP, and MySQL.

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

## Database connection

The default settings in `config/database.php` use MySQL host `127.0.0.1`, database `sentinel_academy`, user `root`, and an empty password. Environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` can override these values.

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

The Learning Lab offers a three-question career matcher, a fictional phishing-awareness exercise, and a five-practice security readiness snapshot. Activity completion badges and progress are stored in the visitor's browser with `localStorage`; no quiz responses or organization details are sent to the server. The readiness check is educational and is not a formal security audit.