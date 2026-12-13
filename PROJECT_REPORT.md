# Sentinel Academy - Web Design Final Project Report

## 1. Introduction and project objectives

Sentinel Academy is a responsive website for a fictional cybersecurity training organization. The project demonstrates how HTML, CSS, JavaScript, PHP, and MySQL can be combined to present an organization, describe its services, collect inquiries, authenticate users, and provide interactive learning activities.

The objectives were to:

- Build a consistent, accessible website that works on desktop and mobile screens.
- Use PHP and MySQL for account management, contact messages, and administrator tools.
- Add interactive JavaScript activities that support cybersecurity awareness.
- Organize the source code clearly and track development with Git.
- Deploy the website to a public PHP/MySQL host and test its key features.

## 2. Organization description

Sentinel Academy is a fictional cybersecurity education organization serving employees, technical teams, and organizational leaders. Its training programs introduce practical security skills and help people recognize common risks. The site's dark surfaces and neon-green accents support a technology-focused visual identity.

## 3. Technologies used

- **HTML5** for semantic page structure and accessible form controls.
- **CSS3** for responsive layouts, reusable styles, transitions, and visual effects.
- **JavaScript** for navigation, animations, interactive quizzes, and browser-stored activity progress.
- **PHP** for shared page templates, sessions, validation, authentication, and administrator functions.
- **MySQL and PDO** for persistent accounts and contact submissions.
- **Git and GitHub** for version control and incremental development.
- **Google Fonts** for typography.

This is a custom PHP implementation; no CMS or third-party framework was used.

## 4. Design and implementation

The visual theme uses black and dark-green surfaces with neon-green highlights. Shared PHP header and footer files keep navigation consistent. CSS variables, Grid, Flexbox, and media queries support reusable styling and responsive layouts. The home page includes a JavaScript animated binary background and an interactive showcase of seven cybersecurity career paths.

The site includes Home, About, Programs, Learning Lab, Contact, and Login pages, with registration and a protected administrator dashboard.

The Learning Lab contains a career matcher, an educational security-readiness checklist, browser-local achievement badges, and a phishing-awareness activity. The activity rotates through ten fictional messages: six suspicious and four legitimate. Each retry selects a different message, and feedback explains its warning signs or signs of legitimacy. Message links are illustrations only; the exercise uses reserved `.example` domains and does not send answers to the server.

## 5. File organization

- Root-level PHP files provide the public pages, authentication, and administrator dashboard.
- `css/` contains the site's stylesheet.
- `js/` contains the interactive behavior.
- `includes/` contains shared page templates and application setup.
- `config/` contains database configuration examples and access protections.
- `sql/` contains local and hosted database schemas.

The private hosting database configuration is not included in the repository or deployment ZIP.

## 6. Database design

The local schema in `sql/schema.sql` creates the `sentinel_academy` database and two tables:

- `users` stores a user's name, unique email, password hash, role, and creation timestamp.
- `contact_messages` stores sender details, selected program, message, status, and creation timestamp.

Both tables use auto-incrementing IDs. Contact-message status is limited to `new`, `read`, or `closed`. The hosted schema creates the tables in the database selected in the hosting control panel.

## 7. Security and validation

Passwords are stored using PHP's `password_hash()` and checked with `password_verify()`. Database operations use PDO prepared statements. Forms validate input and use session-based CSRF tokens, and rendered user content is escaped with `htmlspecialchars()`. Administrator pages require an authenticated account with the `admin` role. Private database credentials are kept outside tracked source files.

## 8. Testing and deployment

The website is hosted on InfinityFree at [https://sentinelacademy.rf.gd](https://sentinelacademy.rf.gd).

| Test | Result |
|---|---|
| Hosted home page and navigation | Verified |
| Hosted database schema import and database connection | Verified through successful form and account operations |
| Hosted contact form submission | Verified; success message displayed |
| Hosted account registration and login | Verified |
| Learning Lab phishing challenge | Verified after deployment; retry displays a different fictional message and gives scenario-specific feedback |
| Local Learning Lab answer and badge behavior | Verified; correct answers award progress, and incorrect answers do not |
| Local Learning Lab at 375 px viewport | Verified; no horizontal page overflow |
| PHP syntax for the changed Learning Lab and shared footer | Verified with PHP lint |
| Hosted administrator dashboard access and contact-message viewing | Verified by the project owner |

For a local setup, start Apache and MySQL in XAMPP, import `sql/schema.sql` through phpMyAdmin, and open the project from `http://localhost/`. For hosting, import `sql/schema-hosted.sql` into the selected database, configure the private `config/database.local.php` file on the server, and upload the project files to the web root. HTTPS should remain enabled for live sessions.

## 9. Version control

Git was used to track incremental changes to the site, including page structure, shared components, authentication and database features, design improvements, deployment documentation, and Learning Lab activities. The repository history records these changes in separate commits and feature merges.

## 10. AI use disclosure

AI assistance was used during development for implementation suggestions, code changes, debugging, and documentation. The project author reviewed and tested the resulting code and configured the deployment. Representative prompts used during the work included:

- “i wanna add cybersecurity career options and make the section more visual and interactive how can i go about doing this.”
- “i want to bascially add interactive activities to the Learning Lab, including a career quiz and phishing awareness exercise.”
- “i wanna make the the challenge in the learning part of the website show a different fictional message when the user tries again, using about ten possible messages, how can i go about doing this.”
- “how can i deploy the PHP/MySQL website on InfinityFree.”
-"i wanna add admin dashboard’s CRUD features what reccomendations do u hv for me"

These are representative prompt excerpts, not a complete transcript.

## 11. Reflection and conclusion

The project brought together front-end design, server-side PHP, database-backed forms and accounts, and browser-based interactive learning. Testing the public deployment also demonstrated that uploaded files and browser caching can affect whether visitors see the latest code. Future improvements could include automated tests and password recovery.
