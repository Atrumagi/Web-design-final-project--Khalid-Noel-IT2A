<?php
$pageTitle = 'Log In | Sentinel Academy';
require __DIR__ . '/includes/header.php';

$error = '';
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin.php' : 'index.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        require __DIR__ . '/config/database.php';
        $statement = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ?');
        $statement->execute([$email]);
        $user = $statement->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
            exit;
        }
        $error = 'Incorrect email address or password.';
    }
}
?>
<section class="auth-section">
    <div class="auth-card reveal">
        <p class="eyebrow"><span></span> Member access</p>
        <h1>Welcome back</h1>
        <p>Sign in to continue to Sentinel Academy.</p>
        <?php if ($error): ?><div class="form-errors" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <label>Email address<input type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
            <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
            <button class="button button-primary" type="submit">Log in <span aria-hidden="true">&rarr;</span></button>
        </form>
        <p class="auth-switch">New here? <a href="register.php">Create an account</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
