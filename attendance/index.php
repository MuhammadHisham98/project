<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

$classes = $pdo->query('SELECT id, class_name FROM classes ORDER BY class_name')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM attendance WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete') {
            require_admin();
            $stmt = $pdo->prepare('DELETE FROM attendance WHERE id = ?');
            $stmt->execute([$id]);
            log_activity($pdo, 'delete_attendance', 'attendance', $id, 'Deleted attendance record.');
            flash('success', 'Attendance deleted.');
        } elseif ($action === 'update') {
            $status = $_POST['status'] ?? '';
            $notes = trim($_POST['notes'] ?? '');
            if (!in_array($status, ['present', 'absent', 'late', 'excused'], true)) {
                throw new RuntimeException('Attendance status is invalid.');
            }
            $stmt = $pdo->prepare('UPDATE attendance SET status = ?, notes = ? WHERE id = ?');
            $stmt->execute([$status, $notes, $id]);
            log_activity($pdo, 'update_attendance', 'attendance', $id, 'Updated attendance record.');
            flash('success', 'Attendance updated.');
        }
    } catch (Throwable $error) {
        flash('danger', $error->getMessage());
    }
    redirect('attendance/');
}

$where = [];
$params = [];
if (!empty($_GET['class_id'])) {
    $where[] = 'attendance.class_id = ?';
    $params[] = (int) $_GET['class_id'];
}
if (!empty($_GET['attendance_date'])) {
    $where[] = 'attendance.attendance_date = ?';
    $params[] = $_GET['attendance_date'];
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("
    SELECT attendance.*, students.full_name AS student_name, classes.class_name, users.name AS recorded_by_name
    FROM attendance
    JOIN students ON students.id = attendance.student_id
    JOIN classes ON classes.id = attendance.class_id
    JOIN users ON users.id = attendance.recorded_by
    {$whereSql}
    ORDER BY attendance.attendance_date DESC, classes.class_name, students.full_name
");
$stmt->execute($params);
$records = $stmt->fetchAll();

$pageTitle = 'Attendance';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Attendance</h1>
    <a class="btn btn-primary" href="<?= e(url('attendance/create.php')) ?>">Record Attendance</a>
</div>

<section class="panel mb-3">
    <form class="row g-2" method="get">
        <div class="col-md-5">
            <select class="form-select" name="class_id">
                <option value="">All classes</option>
                <?php foreach ($classes as $class): ?>
                    <option value="<?= e((string) $class['id']) ?>" <?= selected($_GET['class_id'] ?? '', $class['id']) ?>><?= e($class['class_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <input class="form-control" type="date" name="attendance_date" value="<?= e($_GET['attendance_date'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-primary w-100" type="submit">Filter</button>
        </div>
    </form>
</section>

<section class="panel">
    <input class="form-control mb-3" placeholder="Search attendance..." data-table-search="#attendance-table">
    <div class="table-responsive">
        <table class="table align-middle" id="attendance-table">
            <thead><tr><th>Date</th><th>Student</th><th>Class</th><th>Status</th><th>Recorded By</th><th>Notes</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($records as $record): ?>
                <tr>
                    <td><?= e($record['attendance_date']) ?></td>
                    <td><?= e($record['student_name']) ?></td>
                    <td><?= e($record['class_name']) ?></td>
                    <td>
                        <?php if ($edit && (int) $edit['id'] === (int) $record['id']): ?>
                            <form class="d-flex gap-2" method="post">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?= e((string) $record['id']) ?>">
                                <select class="form-select form-select-sm" name="status">
                                    <?php foreach (['present', 'absent', 'late', 'excused'] as $status): ?>
                                        <option value="<?= e($status) ?>" <?= selected($record['status'], $status) ?>><?= e($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                        <?php else: ?>
                            <?= e($record['status']) ?>
                        <?php endif; ?>
                    </td>
                    <td><?= e($record['recorded_by_name']) ?></td>
                    <td>
                        <?php if ($edit && (int) $edit['id'] === (int) $record['id']): ?>
                                <input class="form-control form-control-sm" name="notes" value="<?= e($record['notes']) ?>">
                        <?php else: ?>
                            <?= e($record['notes']) ?>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?php if ($edit && (int) $edit['id'] === (int) $record['id']): ?>
                                <button class="btn btn-sm btn-primary" type="submit">Save</button>
                                <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('attendance/')) ?>">Cancel</a>
                            </form>
                        <?php else: ?>
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('attendance/?edit=' . $record['id'])) ?>">Edit</a>
                            <?php if (is_admin()): ?>
                                <form class="d-inline" method="post" data-confirm="Delete this attendance record?">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e((string) $record['id']) ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

