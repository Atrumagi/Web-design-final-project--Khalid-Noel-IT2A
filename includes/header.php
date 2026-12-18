<?php
require_once __DIR__ . '/bootstrap.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sentinel Academy provides practical cybersecurity training for individuals and organizations.">
    <title><?= e($pageTitle ?? 'Sentinel Academy') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="site-header">
    <div class="nav-wrap container">
        <a class="brand" href="index.php" aria-label="Sentinel Academy home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 40 40"><path d="M20 3 34 8v10c0 9.2-5.7 15.8-14 19-8.3-3.2-14-9.8-14-19V8l14-5Z"/><path d="M20 10v20M13 18l7-4 7 4"/></svg>
            </span>
            <span>Sentinel <strong>Academy</strong></span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
        <nav id="primary-nav" class="primary-nav" aria-label="Primary navigation">
            <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
            <a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">About</a>
            <a class="<?= $currentPage === 'services.php' ? 'active' : '' ?>" href="services.php">Programs</a>
            <a class="<?= $currentPage === 'learning-lab.php' ? 'active' : '' ?>" href="learning-lab.php">Learning Lab</a>
            <a class="<?= $currentPage === 'resources.php' ? 'active' : '' ?>" href="resources.php">Resources</a>
            <a class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
            <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to light theme" aria-pressed="false">
                <span aria-hidden="true" data-theme-icon>☼</span><span data-theme-label>Light mode</span>
            </button>
            <?php if (isLoggedIn()) : ?>
                <?php if (isAdmin()) : ?>
                    <a class="<?= $currentPage === 'admin.php' ? 'active' : '' ?>" href="admin.php">Admin</a>
                <?php endif; ?>
                <a class="nav-login" href="logout.php">Log out</a>
            <?php else: ?>
                <a class="nav-login <?= $currentPage === 'login.php' ? 'active' : '' ?>" href="login.php">Log in</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="main-content">
