<?php
$pageTitle = 'Create Account | Sentinel Academy';
require __DIR__ . '/includes/header.php';

$error = '';
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (strlen($name) < 2) $error = 'Please enter your name.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Please enter a valid email address.';
        elseif (strlen($password) < 8) $error = 'Password must contain at least 8 characters.';
        else {
            require __DIR__ . '/config/database.php';
            $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = 'An account already exists with that email address.';
            } else {
                $insert = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
                $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $success = true;
            }
        }
    }
}
?>
<section class="auth-section">
    <div class="auth-card reveal">
        <p class="eyebrow"><span></span> Member access</p>
        <h1>Create account</h1>
        <?php if ($success): ?>
            <div class="success-message compact-success" role="status"><h2>Account created</h2><p>You can now sign in.</p><a class="button button-primary" href="login.php">Log in</a></div>
        <?php else: ?>
            <p>Join the Sentinel learning community.</p>
            <?php if ($error): ?><div class="form-errors" role="alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <label>Full name<input type="text" name="name" required minlength="2" autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>"></label>
                <label>Email address<input type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
                <label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
                <button class="button button-primary" type="submit">Create account <span aria-hidden="true">&rarr;</span></button>
            </form>
            <p class="auth-switch">Already registered? <a href="login.php">Log in</a></p>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
