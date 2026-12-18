# Sentinel Academy - Web Design Final Project Report

## 1. Introduction and project objectives

For my final project, I made a website for Sentinel Academy, a fictional cybersecurity training organization. I wanted the site to introduce the organization and its courses, let people send questions, and give visitors a few ways to learn about cybersecurity.

My main goals were to build a responsive website, connect PHP to a MySQL database, add account registration and login, and include interactive JavaScript activities.

## 2. Organization description

Sentinel Academy is a fictional organization that offers cybersecurity training to individuals and teams. Its programs cover practical topics such as security basics, defensive operations, and incident readiness. I chose this idea because it gave me a way to combine a business-style website with useful learning activities.

## 3. Technologies used

- **HTML5** for the page structure and forms.
- **CSS3** for the black and neon-green design, responsive layouts, and animations.
- **JavaScript** for navigation, visual effects, quizzes, and saving Learning Lab progress and theme preference in the browser.
- **PHP** for page templates, form handling, user accounts, and the admin dashboard.
- **MySQL and PDO** for storing user accounts and contact messages.
- **Git and GitHub** to track and publish project changes.

I built the site with PHP rather than using a CMS or framework.

## 4. Design and implementation

I chose a black background with neon-green accents to give the site a cybersecurity look. The home page has an animated binary background, and I added a subtler version to the banners on the About, Programs, Learning Lab, Resources, and Contact pages. The animation respects reduced-motion settings. The home page also lets visitors explore seven cybersecurity career paths using either the keyboard or mouse; the career rotation pauses while a visitor is using that section. The site has Home, About, Programs, Learning Lab, Resources, Contact, Login, and Registration pages.

The Learning Lab is where I added the interactive features: a career quiz, a security-readiness checklist, achievement badges, a three-question security knowledge check, and a phishing-awareness challenge. The challenge has ten fictional email examples—some suspicious and some legitimate. When a visitor retries, it shows a different example and explains the clues. The example links are not clickable, and the messages use reserved `.example` addresses. Activity progress and the dark/light theme preference are saved in the visitor's browser.

I also added a searchable resource library with links to official CISA, NIST, and OWASP guidance, plus a program comparison and FAQ section to help visitors find a suitable starting point.

I used shared PHP files for the site header and footer so the navigation and page layout stay consistent. The main folders are `css/`, `js/`, `includes/`, `config/`, and `sql/`.

## 5. Database design

The SQL files create two tables:

- `users` stores a name, unique email, password hash, and account role.
- `contact_messages` stores the sender's details, selected program, message, status, and submission date.

The admin dashboard uses the contact-message status values `new`, `read`, and `closed`. The local schema creates the database, while the hosted schema is imported into a database created through the hosting control panel.

## 6. Security

Passwords are stored as hashes using `password_hash()` and checked with `password_verify()`. I used PDO prepared statements for database queries, CSRF tokens on forms, and output escaping with `htmlspecialchars()`. The admin page checks that the signed-in user has the admin role. I kept the hosting database credentials out of the GitHub repository.

## 7. Testing and deployment

I deployed the website to InfinityFree at [https://sentinelacademy.rf.gd](https://sentinelacademy.rf.gd). I tested the main features on the live site and the interactive layout locally.

| What I tested | Result |
|---|---|
| Home page and navigation | Working on the hosted site |
| Contact form and database connection | Submitted a message and saw the success confirmation |
| Account registration and login | Working on the hosted site |
| Learning Lab phishing challenge | Confirmed that retry changes the message and shows feedback |
| Admin dashboard | Signed in and confirmed that contact messages can be viewed |
| Public pages at a mobile viewport | No horizontal overflow on the tested home, programs, Learning Lab, and Resources pages |
| Career section keyboard navigation | Arrow-key selection changes the active career |
| Reduced-motion preference | Animated matrix background is disabled |
| Resource library filters and search | Confirmed categories filter the cards and search can show an empty state |
| Program comparison and FAQs | Confirmed the responsive table and expandable answers render |
| Dark/light theme | Confirmed the choice toggles and remains saved after reload |
| Theme styles on public pages | Checked both palettes across home, About, Programs, Learning Lab, Resources, Contact, Login, and Registration |
| Animated page banners | Confirmed the animation appears on the five inner-page banners and is disabled when reduced motion is requested |
| Security knowledge check | Confirmed missing answers are requested, answer explanations display, and completion updates local progress |
| PHP syntax for the changed pages and shared header/footer | Passed PHP lint |

For local development, I used XAMPP, started Apache and MySQL, imported `sql/schema.sql` through phpMyAdmin, and opened the project through `localhost`. For hosting, I imported `sql/schema-hosted.sql` and configured the database connection on the server. I used HTTPS for the live site.

## 8. Version control

I used Git to save changes as I worked on the pages, database features, design, interactive activities, and deployment documentation. I also pushed the project to GitHub so the code and its development history are available in the repository.

## 9. AI use disclosure

I used AI as a coding helper during the project for ideas, implementation, troubleshooting, and editing. Some examples of prompts I used were:

- “Help me build my final website using HTML, CSS, JavaScript, PHP, and MySQL.”
- “Can we make the site black and neon green and add an animated binary background?”
- “Can the career section show cybersecurity jobs and be more interactive?”
- “Can we add activities to the Learning Lab, including a career quiz and phishing challenge?”
- “Can the phishing challenge show a different message when someone tries again?”
- “Can we add a cybersecurity resource library, program comparison and FAQ, a dark/light theme, and another learning quiz?”
- “Can we add the animated background to the other pages too and make sure it works?”
- “How do I deploy a PHP and MySQL website on InfinityFree?”

I reviewed the changes and tested the site's forms, login, Learning Lab, and hosted admin message viewing.

## 10. Reflection and conclusion

The part I found most challenging was getting the hosted version to match the one on my computer. I learned that changing local files does not update the live site by itself, and that a browser can keep using an older cached JavaScript file. I fixed the update and then confirmed that the challenge changed messages on the live site.

Overall, this project helped me practice front-end design, PHP, database integration, and deployment in one website. I also learned how cached CSS and JavaScript can make a live site look like it did not update, so I version the asset URLs to prompt browsers to fetch changes. If I continue working on it, I would add features such as password recovery and more automated testing.
