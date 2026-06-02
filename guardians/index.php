<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

$students = $pdo->query('SELECT id, full_name FROM students ORDER BY full_name')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM student_guardians WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    require_admin();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete') {
            $stmt = $pdo->prepare('DELETE FROM student_guardians WHERE id = ?');
            $stmt->execute([$id]);
            log_activity($pdo, 'delete_guardian', 'student_guardians', $id, 'Deleted guardian record.');
            flash('success', 'Guardian deleted.');
        } else {
            $studentId = (int) ($_POST['student_id'] ?? 0);
            $name = trim($_POST['guardian_name'] ?? '');
            $relationship = trim($_POST['relationship'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $address = trim($_POST['address'] ?? '');
            if (!$studentId || $name === '' || $relationship === '' || $phone === '') {
                throw new RuntimeException('Student, guardian name, relationship, and phone are required.');
            }
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('Guardian email is invalid.');
            }

            if ($action === 'update') {
                $stmt = $pdo->prepare('UPDATE student_guardians SET student_id = ?, guardian_name = ?, relationship = ?, phone = ?, email = ?, address = ? WHERE id = ?');
                $stmt->execute([$studentId, $name, $relationship, $phone, $email ?: null, $address, $id]);
                log_activity($pdo, 'update_guardian', 'student_guardians', $id, 'Updated guardian ' . $name . '.');
                flash('success', 'Guardian updated.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO student_guardians (student_id, guardian_name, relationship, phone, email, address) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$studentId, $name, $relationship, $phone, $email ?: null, $address]);
                $newId = (int) $pdo->lastInsertId();
                log_activity($pdo, 'create_guardian', 'student_guardians', $newId, 'Created guardian ' . $name . '.');
                flash('success', 'Guardian created.');
            }
        }
    } catch (Throwable $error) {
        flash('danger', $error instanceof PDOException ? 'Selected student is invalid.' : $error->getMessage());
    }
    redirect('guardians/');
}

$guardians = $pdo->query('
    SELECT student_guardians.*, students.full_name AS student_name
    FROM student_guardians
    JOIN students ON students.id = student_guardians.student_id
    ORDER BY student_guardians.guardian_name
')->fetchAll();

$pageTitle = 'Guardians';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Student Guardians</h1>
<div class="row g-3">
    <div class="col-lg-4">
        <section class="panel">
            <h2 class="h5"><?= $edit ? 'Edit Guardian' : 'Add Guardian' ?></h2>
            <form method="post" data-client-validate novalidate>
                <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? '')) ?>">
                <label class="form-label">Student</label>
                <select class="form-select mb-3" name="student_id" required>
                    <option value="">Select student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= e((string) $student['id']) ?>" <?= selected($edit['student_id'] ?? '', $student['id']) ?>><?= e($student['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="form-label">Guardian name</label>
                <input class="form-control mb-3" name="guardian_name" value="<?= e($edit['guardian_name'] ?? '') ?>" required>
                <label class="form-label">Relationship</label>
                <input class="form-control mb-3" name="relationship" value="<?= e($edit['relationship'] ?? '') ?>" required>
                <label class="form-label">Phone</label>
                <input class="form-control mb-3" name="phone" value="<?= e($edit['phone'] ?? '') ?>" required>
                <label class="form-label">Email</label>
                <input class="form-control mb-3" type="email" name="email" value="<?= e($edit['email'] ?? '') ?>">
                <label class="form-label">Address</label>
                <textarea class="form-control mb-3" name="address"><?= e($edit['address'] ?? '') ?></textarea>
                <button class="btn btn-primary" type="submit"><?= $edit ? 'Update' : 'Create' ?></button>
                <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= e(url('guardians/')) ?>">Cancel</a><?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="panel">
            <input class="form-control mb-3" placeholder="Search guardians..." data-table-search="#guardians-table">
            <table class="table" id="guardians-table">
                <thead><tr><th>Name</th><th>Student</th><th>Relationship</th><th>Phone</th><th>Email</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($guardians as $guardian): ?>
                    <tr>
                        <td><?= e($guardian['guardian_name']) ?></td>
                        <td><?= e($guardian['student_name']) ?></td>
                        <td><?= e($guardian['relationship']) ?></td>
                        <td><?= e($guardian['phone']) ?></td>
                        <td><?= e($guardian['email']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('guardians/?edit=' . $guardian['id'])) ?>">Edit</a>
                            <?php if (is_admin()): ?>
                                <form class="d-inline" method="post" data-confirm="Delete this guardian?">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e((string) $guardian['id']) ?>">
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

