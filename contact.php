<?php
$pageTitle = 'Contact | Sentinel Academy';
require __DIR__ . '/includes/header.php';

$messageSent = false;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $organization = trim($_POST['organization'] ?? '');
        $interest = trim($_POST['interest'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (strlen($name) < 2) $errors[] = 'Please enter your name.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
        if (!in_array($interest, ['Security Essentials','Defensive Operations','Incident Readiness','General inquiry'], true)) $errors[] = 'Please select a valid program.';
        if (strlen($message) < 20) $errors[] = 'Please provide at least 20 characters about your training needs.';

        if (!$errors) {
            require __DIR__ . '/config/database.php';
            $statement = $pdo->prepare('INSERT INTO contact_messages (name, email, organization, interest, message) VALUES (?, ?, ?, ?, ?)');
            $statement->execute([$name, $email, $organization ?: null, $interest, $message]);
            $messageSent = true;
        }
    }
}

$selectedInterest = match ($_GET['interest'] ?? '') {
    'security-essentials' => 'Security Essentials',
    'defensive-operations' => 'Defensive Operations',
    'incident-readiness' => 'Incident Readiness',
    default => 'General inquiry',
};
?>
<section class="page-hero compact">
    <div class="container narrow reveal">
        <p class="eyebrow"><span></span> Contact us</p>
        <h1>Let’s build a stronger security culture.</h1>
    </div>
</section>
<section class="section contact-section">
    <div class="container contact-grid">
        <aside class="contact-details reveal">
            <p class="eyebrow"><span></span> Start a conversation</p>
            <h2>Tell us what your team needs.</h2>
            <p>We will help you identify the right training path.</p>
            <div class="contact-method"><span>Email</span><a href="mailto:hello@sentinelacademy.test">hello@sentinelacademy.test</a></div>
            <div class="contact-method"><span>Hours</span><strong>Mon–Fri, 9:00–17:00</strong></div>
        </aside>
        <div class="form-panel reveal">
            <?php if ($messageSent): ?>
                <div class="success-message" role="status">
                    <span aria-hidden="true">&#10003;</span>
                    <h2>Message received</h2>
                    <p>Thank you. Our training team will respond within two business days.</p>
                    <a class="text-link" href="index.php">Return home &rarr;</a>
                </div>
            <?php else: ?>
                <?php if ($errors): ?>
                    <div class="form-errors" role="alert"><strong>Please correct the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>
                <form method="post" novalidate data-validate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <div class="form-row">
                        <label>Full name <span>*</span><input type="text" name="name" required minlength="2" autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>"></label>
                        <label>Email address <span>*</span><input type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
                    </div>
                    <label>Organization <input type="text" name="organization" autocomplete="organization" value="<?= e($_POST['organization'] ?? '') ?>"></label>
                    <label>I'm interested in
                        <select name="interest" required>
                            <?php foreach (['Security Essentials','Defensive Operations','Incident Readiness','General inquiry'] as $option): ?>
                                <option <?= $selectedInterest === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Message <span>*</span><textarea name="message" rows="5" required minlength="20" placeholder="Tell us about your goals..."><?= e($_POST['message'] ?? '') ?></textarea></label>
                    <button class="button button-primary" type="submit">Send message <span aria-hidden="true">&rarr;</span></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
