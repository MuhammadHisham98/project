<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

$teachers = $pdo->query('SELECT id, full_name FROM teachers ORDER BY full_name')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM classes WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    require_admin();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete') {
            $stmt = $pdo->prepare('DELETE FROM classes WHERE id = ?');
            $stmt->execute([$id]);
            log_activity($pdo, 'delete_class', 'classes', $id, 'Deleted class record.');
            flash('success', 'Class deleted.');
        } else {
            $teacherId = (int) ($_POST['teacher_id'] ?? 0) ?: null;
            $className = trim($_POST['class_name'] ?? '');
            $gradeLevel = trim($_POST['grade_level'] ?? '');
            $academicYear = trim($_POST['academic_year'] ?? '');
            if ($className === '' || $gradeLevel === '' || $academicYear === '') {
                throw new RuntimeException('Class name, grade level, and academic year are required.');
            }

            if ($action === 'update') {
                $stmt = $pdo->prepare('UPDATE classes SET teacher_id = ?, class_name = ?, grade_level = ?, academic_year = ? WHERE id = ?');
                $stmt->execute([$teacherId, $className, $gradeLevel, $academicYear, $id]);
                log_activity($pdo, 'update_class', 'classes', $id, 'Updated class ' . $className . '.');
                flash('success', 'Class updated.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO classes (teacher_id, class_name, grade_level, academic_year) VALUES (?, ?, ?, ?)');
                $stmt->execute([$teacherId, $className, $gradeLevel, $academicYear]);
                $newId = (int) $pdo->lastInsertId();
                log_activity($pdo, 'create_class', 'classes', $newId, 'Created class ' . $className . '.');
                flash('success', 'Class created.');
            }
        }
    } catch (Throwable $error) {
        flash('danger', $error instanceof PDOException ? 'Class cannot be deleted because it is used by another record.' : $error->getMessage());
    }
    redirect('classes/');
}

$classes = $pdo->query('
    SELECT classes.*, teachers.full_name AS teacher_name, COUNT(students.id) AS student_count
    FROM classes
    LEFT JOIN teachers ON teachers.id = classes.teacher_id
    LEFT JOIN students ON students.class_id = classes.id
    GROUP BY classes.id
    ORDER BY classes.class_name
')->fetchAll();

$pageTitle = 'Classes';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Classes</h1>
<div class="row g-3">
    <div class="col-lg-4">
        <section class="panel">
            <h2 class="h5"><?= $edit ? 'Edit Class' : 'Add Class' ?></h2>
            <form method="post" data-client-validate novalidate>
                <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? '')) ?>">
                <label class="form-label">Class name</label>
                <input class="form-control mb-3" name="class_name" value="<?= e($edit['class_name'] ?? '') ?>" required>
                <label class="form-label">Grade level</label>
                <input class="form-control mb-3" name="grade_level" value="<?= e($edit['grade_level'] ?? '') ?>" required>
                <label class="form-label">Academic year</label>
                <input class="form-control mb-3" name="academic_year" value="<?= e($edit['academic_year'] ?? '2025-2026') ?>" required>
                <label class="form-label">Homeroom teacher</label>
                <select class="form-select mb-3" name="teacher_id">
                    <option value="">No teacher</option>
                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?= e((string) $teacher['id']) ?>" <?= selected($edit['teacher_id'] ?? '', $teacher['id']) ?>><?= e($teacher['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-primary" type="submit"><?= $edit ? 'Update' : 'Create' ?></button>
                <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= e(url('classes/')) ?>">Cancel</a><?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="panel">
            <input class="form-control mb-3" placeholder="Search classes..." data-table-search="#classes-table">
            <table class="table" id="classes-table">
                <thead><tr><th>Name</th><th>Grade</th><th>Teacher</th><th>Year</th><th>Students</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($classes as $class): ?>
                    <tr>
                        <td><?= e($class['class_name']) ?></td>
                        <td><?= e($class['grade_level']) ?></td>
                        <td><?= e($class['teacher_name'] ?? '-') ?></td>
                        <td><?= e($class['academic_year']) ?></td>
                        <td><?= e((string) $class['student_count']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('classes/?edit=' . $class['id'])) ?>">Edit</a>
                            <?php if (is_admin()): ?>
                                <form class="d-inline" method="post" data-confirm="Delete this class?">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e((string) $class['id']) ?>">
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

