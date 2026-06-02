<?php

require_once __DIR__ . '/../includes/auth.php';

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Access Denied') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/styles.css')) ?>" rel="stylesheet">
</head>
<body>
<main class="error-page">
    <section class="error-card">
        <div class="error-card__icon"><i class="bi bi-shield-lock"></i></div>
        <p class="error-card__code">403</p>
        <h1>Access Denied</h1>
        <p class="error-card__text">
            Your account does not have permission to open this page. If you need access, contact an administrator.
        </p>
        <div class="error-card__actions">
            <a class="btn btn-primary" href="<?= e(url('dashboard.php')) ?>">
                <i class="bi bi-grid-1x2 me-2"></i>Back to Dashboard
            </a>
            <button class="btn btn-outline-secondary" type="button" onclick="history.back()">
                <i class="bi bi-arrow-left me-2"></i>Go Back
            </button>
        </div>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
