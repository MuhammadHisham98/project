<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

$classes = $pdo->query('SELECT id, class_name FROM classes ORDER BY class_name')->fetchAll();
$subjects = $pdo->query('SELECT id, subject_name FROM subjects ORDER BY subject_name')->fetchAll();
$teachers = $pdo->query('SELECT id, full_name FROM teachers ORDER BY full_name')->fetchAll();
$edit = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM class_subjects WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    require_admin();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete') {
            $stmt = $pdo->prepare('DELETE FROM class_subjects WHERE id = ?');
            $stmt->execute([$id]);
            log_activity($pdo, 'delete_assignment', 'class_subjects', $id, 'Deleted class subject assignment.');
            flash('success', 'Assignment deleted.');
        } else {
            $classId = (int) ($_POST['class_id'] ?? 0);
            $subjectId = (int) ($_POST['subject_id'] ?? 0);
            $teacherId = (int) ($_POST['teacher_id'] ?? 0);
            $academicYear = trim($_POST['academic_year'] ?? '');
            if (!$classId || !$subjectId || !$teacherId || $academicYear === '') {
                throw new RuntimeException('Class, subject, teacher, and academic year are required.');
            }

            if ($action === 'update') {
                $stmt = $pdo->prepare('UPDATE class_subjects SET class_id = ?, subject_id = ?, teacher_id = ?, academic_year = ? WHERE id = ?');
                $stmt->execute([$classId, $subjectId, $teacherId, $academicYear, $id]);
                log_activity($pdo, 'update_assignment', 'class_subjects', $id, 'Updated class subject assignment.');
                flash('success', 'Assignment updated.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO class_subjects (class_id, subject_id, teacher_id, academic_year) VALUES (?, ?, ?, ?)');
                $stmt->execute([$classId, $subjectId, $teacherId, $academicYear]);
                $newId = (int) $pdo->lastInsertId();
                log_activity($pdo, 'create_assignment', 'class_subjects', $newId, 'Created class subject assignment.');
                flash('success', 'Assignment created.');
            }
        }
    } catch (Throwable $error) {
        flash('danger', $error instanceof PDOException ? 'This assignment already exists or references invalid records.' : $error->getMessage());
    }
    redirect('class-subjects/');
}

$assignments = $pdo->query('
    SELECT class_subjects.*, classes.class_name, subjects.subject_name, teachers.full_name AS teacher_name
    FROM class_subjects
    JOIN classes ON classes.id = class_subjects.class_id
    JOIN subjects ON subjects.id = class_subjects.subject_id
    JOIN teachers ON teachers.id = class_subjects.teacher_id
    ORDER BY classes.class_name, subjects.subject_name
')->fetchAll();

$pageTitle = 'Class Subjects';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Class Subject Assignments</h1>
<div class="row g-3">
    <div class="col-lg-4">
        <section class="panel">
            <h2 class="h5"><?= $edit ? 'Edit Assignment' : 'Add Assignment' ?></h2>
            <form method="post" data-client-validate novalidate>
                <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? '')) ?>">
                <label class="form-label">Class</label>
                <select class="form-select mb-3" name="class_id" required>
                    <option value="">Select class</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= e((string) $class['id']) ?>" <?= selected($edit['class_id'] ?? '', $class['id']) ?>><?= e($class['class_name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="form-label">Subject</label>
                <select class="form-select mb-3" name="subject_id" required>
                    <option value="">Select subject</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= e((string) $subject['id']) ?>" <?= selected($edit['subject_id'] ?? '', $subject['id']) ?>><?= e($subject['subject_name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="form-label">Teacher</label>
                <select class="form-select mb-3" name="teacher_id" required>
                    <option value="">Select teacher</option>
                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?= e((string) $teacher['id']) ?>" <?= selected($edit['teacher_id'] ?? '', $teacher['id']) ?>><?= e($teacher['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="form-label">Academic year</label>
                <input class="form-control mb-3" name="academic_year" value="<?= e($edit['academic_year'] ?? '2025-2026') ?>" required>
                <button class="btn btn-primary" type="submit"><?= $edit ? 'Update' : 'Create' ?></button>
                <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= e(url('class-subjects/')) ?>">Cancel</a><?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="panel">
            <input class="form-control mb-3" placeholder="Search assignments..." data-table-search="#assignments-table">
            <table class="table" id="assignments-table">
                <thead><tr><th>Class</th><th>Subject</th><th>Teacher</th><th>Year</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($assignments as $assignment): ?>
                    <tr>
                        <td><?= e($assignment['class_name']) ?></td>
                        <td><?= e($assignment['subject_name']) ?></td>
                        <td><?= e($assignment['teacher_name']) ?></td>
                        <td><?= e($assignment['academic_year']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('class-subjects/?edit=' . $assignment['id'])) ?>">Edit</a>
                            <?php if (is_admin()): ?>
                                <form class="d-inline" method="post" data-confirm="Delete this assignment?">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e((string) $assignment['id']) ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

