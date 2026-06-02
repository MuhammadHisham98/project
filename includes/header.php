<?php require_once __DIR__ . '/auth.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'School Management System') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/styles.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <?php if (current_user()): ?>
        <?php require __DIR__ . '/sidebar.php'; ?>
    <?php endif; ?>
    <main class="app-main">
        <div class="container-fluid py-4">
            <?php require __DIR__ . '/flash.php'; ?>
