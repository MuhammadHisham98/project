<?php

require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'Dashboard';

$metrics = [
    'Students' => 'students',
    'Teachers' => 'teachers',
    'Classes' => 'classes',
    'Subjects' => 'subjects',
    'Users' => 'users',
];

$counts = [];
foreach ($metrics as $label => $table) {
    $counts[$label] = (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
}

$logs = $pdo->query('
    SELECT activity_logs.*, users.name AS user_name
    FROM activity_logs
    LEFT JOIN users ON users.id = activity_logs.user_id
    ORDER BY activity_logs.created_at DESC
    LIMIT 8
')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Overview of school records and recent activity.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($counts as $label => $count): ?>
        <div class="col-12 col-sm-6 col-xl">
            <div class="metric">
                <span class="text-muted"><?= e($label) ?></span>
                <strong class="d-block"><?= e((string) $count) ?></strong>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <section class="panel">
            <h2 class="h5 mb-3">Recent Activity</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= e($log['user_name'] ?? 'System') ?></td>
                            <td><?= e($log['action']) ?></td>
                            <td><?= e($log['description']) ?></td>
                            <td><?= e($log['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$logs): ?>
                        <tr><td colspan="4" class="text-muted">No activity yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        <section class="panel">
            <h2 class="h5 mb-3">Quick Links</h2>
            <div class="d-grid gap-2">
                <a class="btn btn-outline-primary" href="<?= e(url('students/create.php')) ?>">Add Student</a>
                <a class="btn btn-outline-primary" href="<?= e(url('teachers/create.php')) ?>">Add Teacher</a>
                <a class="btn btn-outline-primary" href="<?= e(url('attendance/create.php')) ?>">Record Attendance</a>
            </div>
        </section>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

