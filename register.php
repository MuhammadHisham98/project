<?php

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect('dashboard.php');
}

if (is_post()) {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        flash('danger', 'Please enter valid registration details. Password must be at least 6 characters.');
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, username, email, password_hash, role) VALUES (?, ?, ?, ?, "user")');
            $stmt->execute([$name, $username, $email, password_hash($password, PASSWORD_DEFAULT)]);
            log_activity($pdo, 'register', 'users', (int) $pdo->lastInsertId(), $name . ' registered.');
            flash('success', 'Account created. You can log in now.');
            redirect('login.php');
        } catch (PDOException $error) {
            flash('danger', 'Username or email already exists.');
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/styles.css')) ?>" rel="stylesheet">
</head>
<body>
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-mark mb-3"><i class="bi bi-person-plus"></i></div>
        <h1 class="h4 mb-1">Create Account</h1>
        <p class="text-muted mb-4">Create a staff account for system access.</p>
        <?php require __DIR__ . '/includes/flash.php'; ?>
        <form method="post" data-client-validate novalidate>
            <div class="mb-3">
                <label class="form-label" for="name">Full name</label>
                <input class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <input class="form-control" id="password" name="password" type="password" minlength="6" required>
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                </div>
            </div>
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-person-check me-2"></i>Register</button>
            <a class="btn btn-link w-100 mt-2" href="<?= e(url('login.php')) ?>">Back to login</a>
        </form>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
