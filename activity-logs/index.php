<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$logs = $pdo->query('
    SELECT activity_logs.*, users.name AS user_name
    FROM activity_logs
    LEFT JOIN users ON users.id = activity_logs.user_id
    ORDER BY activity_logs.created_at DESC
    LIMIT 200
')->fetchAll();

$pageTitle = 'Activity Logs';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Activity Logs</h1>
<section class="panel">
    <input class="form-control mb-3" placeholder="Search logs..." data-table-search="#logs-table">
    <div class="table-responsive">
        <table class="table align-middle" id="logs-table">
            <thead><tr><th>User</th><th>Action</th><th>Entity</th><th>Entity ID</th><th>Description</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= e($log['user_name'] ?? 'System') ?></td>
                    <td><?= e($log['action']) ?></td>
                    <td><?= e($log['entity_type']) ?></td>
                    <td><?= e((string) $log['entity_id']) ?></td>
                    <td><?= e($log['description']) ?></td>
                    <td><?= e($log['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

