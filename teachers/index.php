<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

if (is_post() && ($_POST['action'] ?? '') === 'delete') {
    require_admin();
    $id = (int) ($_POST['id'] ?? 0);
    try {
        $lookup = $pdo->prepare('SELECT user_id FROM teachers WHERE id = ?');
        $lookup->execute([$id]);
        $userId = $lookup->fetchColumn();

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('DELETE FROM teachers WHERE id = ?');
        $stmt->execute([$id]);
        if ($userId) {
            $userStmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $userStmt->execute([(int) $userId]);
        }
        log_activity($pdo, 'delete_teacher', 'teachers', $id, 'Deleted teacher record.');
        if ($userId) {
            log_activity($pdo, 'delete_teacher_user', 'users', (int) $userId, 'Deleted linked teacher login account.');
        }
        $pdo->commit();
        flash('success', 'Teacher deleted.');
    } catch (PDOException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('danger', 'Teacher cannot be deleted because it is used by another record.');
    }
    redirect('teachers/');
}

$teachers = $pdo->query('
    SELECT teachers.*, users.username
    FROM teachers
    LEFT JOIN users ON users.id = teachers.user_id
    ORDER BY teachers.full_name
')->fetchAll();
$pageTitle = 'Teachers';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Teachers</h1>
    <a class="btn btn-primary" href="<?= e(url('teachers/create.php')) ?>">Add Teacher</a>
</div>
<section class="panel">
    <input class="form-control mb-3" placeholder="Search teachers..." data-table-search="#teachers-table">
    <div class="table-responsive">
        <table class="table align-middle" id="teachers-table">
            <thead><tr><th>Photo</th><th>Name</th><th>Login</th><th>Email</th><th>Phone</th><th>Specialization</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($teachers as $teacher): ?>
                <tr>
                    <td><img class="avatar" src="<?= e(url($teacher['photo'] ?: 'assets/img/default-avatar.svg')) ?>" alt=""></td>
                    <td><?= e($teacher['full_name']) ?></td>
                    <td><?= e($teacher['username'] ?? '-') ?></td>
                    <td><?= e($teacher['email']) ?></td>
                    <td><?= e($teacher['phone']) ?></td>
                    <td><?= e($teacher['specialization']) ?></td>
                    <td><?= e($teacher['status']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('teachers/edit.php?id=' . $teacher['id'])) ?>">Edit</a>
                        <?php if (is_admin()): ?>
                            <form class="d-inline" method="post" data-confirm="Delete this teacher?">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e((string) $teacher['id']) ?>">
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
