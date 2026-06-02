<?php

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect('dashboard.php');
}

$rememberedUsername = $_COOKIE['remember_username'] ?? '';

if (is_post()) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? AND status = "active" LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];

        if ($remember) {
            setcookie('remember_username', $username, time() + 60 * 60 * 24 * 30, '/');
        } else {
            setcookie('remember_username', '', time() - 3600, '/');
        }

        log_activity($pdo, 'login', 'users', (int) $user['id'], $user['name'] . ' logged in.');
        redirect('dashboard.php');
    }

    flash('danger', 'Invalid username or password.');
    $rememberedUsername = $username;
}

$pageTitle = 'Login';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/styles.css')) ?>" rel="stylesheet">
</head>
<body>
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-mark mb-3"><i class="bi bi-mortarboard"></i></div>
        <h1 class="h4 mb-1">School Management System</h1>
        <p class="text-muted mb-4">Sign in to manage school operations.</p>
        <?php require __DIR__ . '/includes/flash.php'; ?>
        <form method="post" data-client-validate novalidate>
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" name="username" value="<?= e($rememberedUsername) ?>" required>
                <div class="invalid-feedback">Username is required.</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <input class="form-control" id="password" name="password" type="password" required>
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                </div>
                <div class="invalid-feedback">Password is required.</div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" <?= $rememberedUsername ? 'checked' : '' ?>>
                <label class="form-check-label" for="remember">Remember username</label>
            </div>
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-box-arrow-in-right me-2"></i>Login</button>
            <a class="btn btn-link w-100 mt-2" href="<?= e(url('register.php')) ?>">Create account</a>
        </form>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
