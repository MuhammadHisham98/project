<aside class="app-sidebar">
    <a class="brand" href="<?= e(url('dashboard.php')) ?>">School MS</a>
    <nav class="nav flex-column gap-1">
        <a class="nav-link" href="<?= e(url('dashboard.php')) ?>">Dashboard</a>
        <a class="nav-link" href="<?= e(url('students/')) ?>">Students</a>
        <a class="nav-link" href="<?= e(url('guardians/')) ?>">Guardians</a>
        <a class="nav-link" href="<?= e(url('teachers/')) ?>">Teachers</a>
        <a class="nav-link" href="<?= e(url('classes/')) ?>">Classes</a>
        <a class="nav-link" href="<?= e(url('subjects/')) ?>">Subjects</a>
        <a class="nav-link" href="<?= e(url('class-subjects/')) ?>">Class Subjects</a>
        <a class="nav-link" href="<?= e(url('attendance/')) ?>">Attendance</a>
        <?php if (is_admin()): ?>
            <a class="nav-link" href="<?= e(url('users/')) ?>">Users</a>
            <a class="nav-link" href="<?= e(url('activity-logs/')) ?>">Activity Logs</a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-user">
        <div><?= e(current_user()['name'] ?? '') ?></div>
        <small><?= e(current_user()['role'] ?? '') ?></small>
        <a class="btn btn-sm btn-outline-light mt-2 w-100" href="<?= e(url('logout.php')) ?>">Logout</a>
    </div>
</aside>

