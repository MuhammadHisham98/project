<?php
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '', '/');
$navItems = [
    ['dashboard.php', 'bi-grid-1x2', 'Dashboard'],
    ['students/', 'bi-people', 'Students'],
    ['guardians/', 'bi-person-hearts', 'Guardians'],
    ['teachers/', 'bi-person-workspace', 'Teachers'],
    ['classes/', 'bi-building', 'Classes'],
    ['subjects/', 'bi-journal-bookmark', 'Subjects'],
    ['class-subjects/', 'bi-diagram-3', 'Class Subjects'],
    ['attendance/', 'bi-calendar-check', 'Attendance'],
];
?>
<aside class="app-sidebar">
    <a class="brand" href="<?= e(url('dashboard.php')) ?>">
        <span class="brand-mark"><i class="bi bi-mortarboard"></i></span>
        <span>School MS</span>
    </a>
    <nav class="nav flex-column gap-2">
        <?php foreach ($navItems as [$path, $icon, $label]): ?>
            <?php $active = str_contains($currentPath, trim($path, '/')); ?>
            <a class="nav-link <?= $active ? 'active' : '' ?>" href="<?= e(url($path)) ?>">
                <i class="bi <?= e($icon) ?>"></i>
                <span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>
        <?php if (is_admin()): ?>
            <a class="nav-link <?= str_contains($currentPath, 'users') ? 'active' : '' ?>" href="<?= e(url('users/')) ?>">
                <i class="bi bi-person-gear"></i>
                <span>Users</span>
            </a>
            <a class="nav-link <?= str_contains($currentPath, 'activity-logs') ? 'active' : '' ?>" href="<?= e(url('activity-logs/')) ?>">
                <i class="bi bi-activity"></i>
                <span>Activity Logs</span>
            </a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-user">
        <div class="sidebar-user__avatar"><i class="bi bi-person"></i></div>
        <div class="sidebar-user__meta">
            <div><?= e(current_user()['name'] ?? '') ?></div>
            <small><?= e(current_user()['role'] ?? '') ?></small>
        </div>
        <a class="btn btn-sm btn-outline-light mt-3 w-100" href="<?= e(url('logout.php')) ?>">
            <i class="bi bi-box-arrow-right me-1"></i>Logout
        </a>
    </div>
</aside>
