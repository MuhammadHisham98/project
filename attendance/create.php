<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

$classes = $pdo->query('SELECT id, class_name FROM classes ORDER BY class_name')->fetchAll();
$students = $pdo->query('SELECT id, class_id, full_name FROM students WHERE status = "active" ORDER BY full_name')->fetchAll();

if (is_post()) {
    $classId = (int) ($_POST['class_id'] ?? 0);
    $studentId = (int) ($_POST['student_id'] ?? 0);
    $date = trim($_POST['attendance_date'] ?? '');
    $status = $_POST['status'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    try {
        if (!$classId || !$studentId || $date === '' || !in_array($status, ['present', 'absent', 'late', 'excused'], true)) {
            throw new RuntimeException('Class, student, date, and status are required.');
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM students WHERE id = ? AND class_id = ?');
        $stmt->execute([$studentId, $classId]);
        if ((int) $stmt->fetchColumn() === 0) {
            throw new RuntimeException('Selected student does not belong to the selected class.');
        }

        $stmt = $pdo->prepare('INSERT INTO attendance (student_id, class_id, recorded_by, attendance_date, status, notes) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$studentId, $classId, current_user()['id'], $date, $status, $notes]);
        $id = (int) $pdo->lastInsertId();
        log_activity($pdo, 'create_attendance', 'attendance', $id, 'Recorded attendance.');
        flash('success', 'Attendance recorded.');
        redirect('attendance/');
    } catch (Throwable $error) {
        flash('danger', $error instanceof PDOException ? 'Attendance for this student and date already exists.' : $error->getMessage());
    }
}

$pageTitle = 'Record Attendance';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Record Attendance</h1>
<section class="panel">
    <form method="post" data-client-validate novalidate>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Class</label>
                <select class="form-select" name="class_id" data-class-filter required>
                    <option value="">Select class</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= e((string) $class['id']) ?>"><?= e($class['class_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Student</label>
                <select class="form-select" name="student_id" data-student-select required>
                    <option value="">Select student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= e((string) $student['id']) ?>" data-class-id="<?= e((string) $student['class_id']) ?>"><?= e($student['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Date</label>
                <input class="form-control" type="date" name="attendance_date" value="<?= e(date('Y-m-d')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" required>
                    <option value="present">Present</option>
                    <option value="absent">Absent</option>
                    <option value="late">Late</option>
                    <option value="excused">Excused</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="notes" rows="3"></textarea>
            </div>
        </div>
        <hr>
        <button class="btn btn-primary" type="submit">Save Attendance</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('attendance/')) ?>">Cancel</a>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

