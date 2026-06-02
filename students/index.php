<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

if (is_post() && ($_POST['action'] ?? '') === 'delete') {
    require_admin();
    $id = (int) ($_POST['id'] ?? 0);
    try {
        $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
        $stmt->execute([$id]);
        log_activity($pdo, 'delete_student', 'students', $id, 'Deleted student record.');
        flash('success', 'Student deleted.');
    } catch (PDOException $error) {
        flash('danger', 'Student cannot be deleted because it is used by another record.');
    }
    redirect('students/');
}

$students = $pdo->query('
    SELECT students.*, classes.class_name
    FROM students
    JOIN classes ON classes.id = students.class_id
    ORDER BY students.full_name
')->fetchAll();

$pageTitle = 'Students';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Students</h1>
    <a class="btn btn-primary" href="<?= e(url('students/create.php')) ?>">Add Student</a>
</div>
<section class="panel">
    <input class="form-control mb-3" placeholder="Search students..." data-table-search="#students-table">
    <div class="table-responsive">
        <table class="table align-middle" id="students-table">
            <thead>
            <tr>
                <th>Photo</th>
                <th>Number</th>
                <th>Name</th>
                <th>Class</th>
                <th>Phone</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><img class="avatar" src="<?= e(url($student['photo'] ?: 'assets/img/default-avatar.svg')) ?>" alt=""></td>
                    <td><?= e($student['student_number']) ?></td>
                    <td><?= e($student['full_name']) ?></td>
                    <td><?= e($student['class_name']) ?></td>
                    <td><?= e($student['phone']) ?></td>
                    <td><?= e($student['status']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('students/show.php?id=' . $student['id'])) ?>">View</a>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('students/edit.php?id=' . $student['id'])) ?>">Edit</a>
                        <?php if (is_admin()): ?>
                            <form class="d-inline" method="post" data-confirm="Delete this student?">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e((string) $student['id']) ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
