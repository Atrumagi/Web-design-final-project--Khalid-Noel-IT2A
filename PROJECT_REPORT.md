# Sentinel Academy - Project Report

## 1. Introduction and project objectives

This project delivers a responsive cybersecurity training website for Sentinel Academy, a fictional organization. Objectives include presenting the organization and its programs, collecting training inquiries, providing secure account access, managing contact submissions, and demonstrating modern HTML, CSS, JavaScript, PHP, MySQL, and Git practices.

## 2. Organization description

Sentinel Academy provides practical cybersecurity education for employees, technical teams, and organizational leaders. The fictional brand communicates readiness through clear service categories, human-centered learning, and measurable outcomes.

## 3. Technologies used

- HTML5 for semantic and accessible page structure
- CSS3 for responsive layouts using Grid, Flexbox, media queries, transitions, and visual effects
- JavaScript for mobile navigation, reveal animations, form validation support, and back-to-top behavior
- PHP for server-side rendering, authentication, sessions, validation, and CRUD operations
- MySQL with PDO for persistent account and contact data
- Git/GitHub for incremental version control
- Google Fonts as an external typography resource

No CMS or third-party framework was used; the project is a custom implementation.

## 4. Design and implementation process

The visual direction uses black surfaces, neon green accents, and dark neutral panels. Shared PHP includes maintain consistent navigation and footer content. CSS variables create reusable colors and spacing, while breakpoints support desktop and mobile layouts. JavaScript enhances navigation and transitions and renders an animated `0` and `1` matrix wallpaper on the home hero.
The home page includes a career-pathway showcase that automatically cycles through seven roles: Ethical Hacker, Digital Forensics Analyst, Chief Information Security Officer, Cybersecurity Architect, SOC Analyst, Security Engineer, and Cloud Security Specialist. Each role has a direct visual icon and users can also select each role manually.

The site contains Home, About, Programs, Learning Lab, Contact, and Login pages. Registration and an administrator dashboard provide additional server-side functionality.

The Learning Lab adds a career-matching quiz, a fictional phishing-awareness challenge, browser-stored achievement badges, and an educational security-readiness checklist. Client-side progress stays in `localStorage`; no activity answers are transmitted to the server.

## 5. Database design

`sql/schema.sql` creates the `sentinel_academy` database and two tables:

- `users`: stores ID, name, email, password hash, role, and creation timestamp
- `contact_messages`: stores sender details, selected program, message, status, and creation timestamp

The `email` fields are unique where appropriate. Contact status supports `new`, `read`, and `closed`. PDO is configured to throw exceptions and disable emulated prepared statements.

## 6. Security and validation

Passwords are stored using `password_hash()` and verified with `password_verify()`. User and contact input is trimmed and validated, SQL statements use parameter binding, and rendered text uses `htmlspecialchars()`. Each form uses a CSRF session token. The dashboard requires both login and the `admin` role.

## 7. Testing and deployment

Before deployment:

1. Import `sql/schema.sql`.
2. Configure Apache and MySQL in XAMPP.
3. Verify all internal navigation links.
4. Submit a valid and invalid contact form.
5. Create an account, log in, and confirm password hashing.
6. Promote one account to admin and verify dashboard CRUD actions.
7. Test 320 px, tablet, and desktop widths.
8. Check browser console and server logs.
9. Complete each Learning Lab activity, verify badges and progress persist after reload, and confirm the readiness check requires all answers.

The site is hosted on InfinityFree's free PHP/MySQL plan at [https://sentinelacademy.rf.gd](https://sentinelacademy.rf.gd). The home page loads, the hosted database schema was imported, a live contact-form submission returned the success message, and account registration/login were confirmed. These tests confirm PHP-to-MySQL connectivity and authentication. Complete the remaining live checks for Learning Lab interactions, mobile layout, and admin access before final submission. The hosting configuration file containing database credentials is excluded from Git; HTTPS should remain enabled for live sessions.

## 8. Git history

The repository should show incremental commits for structure, shared components, public pages, database/authentication, administration, styling, and documentation. Major features should be developed and merged through separate branches.

## 9. AI use disclosure

Copilot AI assistance was used to generate and refine project structure, PHP/PDO patterns, responsive CSS, JavaScript enhancements, database setup, and report language. The author reviewed, configured, tested, and accepted the final implementation.

## 10. Reflection and conclusion

The project demonstrates that a complete PHP/MySQL website can combine a polished interface with practical server-side functionality and interactive browser-only learning. Future improvements could include email delivery, password reset, rate limiting, server-side image uploads, analytics, and automated tests.
