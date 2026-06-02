<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM subjects WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    require_admin();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete') {
            $stmt = $pdo->prepare('DELETE FROM subjects WHERE id = ?');
            $stmt->execute([$id]);
            log_activity($pdo, 'delete_subject', 'subjects', $id, 'Deleted subject record.');
            flash('success', 'Subject deleted.');
        } else {
            $name = trim($_POST['subject_name'] ?? '');
            $code = trim($_POST['subject_code'] ?? '');
            $description = trim($_POST['description'] ?? '');
            if ($name === '' || $code === '') {
                throw new RuntimeException('Subject name and code are required.');
            }

            if ($action === 'update') {
                $stmt = $pdo->prepare('UPDATE subjects SET subject_name = ?, subject_code = ?, description = ? WHERE id = ?');
                $stmt->execute([$name, $code, $description, $id]);
                log_activity($pdo, 'update_subject', 'subjects', $id, 'Updated subject ' . $name . '.');
                flash('success', 'Subject updated.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO subjects (subject_name, subject_code, description) VALUES (?, ?, ?)');
                $stmt->execute([$name, $code, $description]);
                $newId = (int) $pdo->lastInsertId();
                log_activity($pdo, 'create_subject', 'subjects', $newId, 'Created subject ' . $name . '.');
                flash('success', 'Subject created.');
            }
        }
    } catch (Throwable $error) {
        flash('danger', $error instanceof PDOException ? 'Subject code must be unique and subject must not be in use before delete.' : $error->getMessage());
    }
    redirect('subjects/');
}

$subjects = $pdo->query('SELECT * FROM subjects ORDER BY subject_name')->fetchAll();
$pageTitle = 'Subjects';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Subjects</h1>
<div class="row g-3">
    <div class="col-lg-4">
        <section class="panel">
            <h2 class="h5"><?= $edit ? 'Edit Subject' : 'Add Subject' ?></h2>
            <form method="post" data-client-validate novalidate>
                <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? '')) ?>">
                <label class="form-label">Subject name</label>
                <input class="form-control mb-3" name="subject_name" value="<?= e($edit['subject_name'] ?? '') ?>" required>
                <label class="form-label">Subject code</label>
                <input class="form-control mb-3" name="subject_code" value="<?= e($edit['subject_code'] ?? '') ?>" required>
                <label class="form-label">Description</label>
                <textarea class="form-control mb-3" name="description" rows="4"><?= e($edit['description'] ?? '') ?></textarea>
                <button class="btn btn-primary" type="submit"><?= $edit ? 'Update' : 'Create' ?></button>
                <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= e(url('subjects/')) ?>">Cancel</a><?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="panel">
            <input class="form-control mb-3" placeholder="Search subjects..." data-table-search="#subjects-table">
            <table class="table" id="subjects-table">
                <thead><tr><th>Name</th><th>Code</th><th>Description</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($subjects as $subject): ?>
                    <tr>
                        <td><?= e($subject['subject_name']) ?></td>
                        <td><?= e($subject['subject_code']) ?></td>
                        <td><?= e($subject['description']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('subjects/?edit=' . $subject['id'])) ?>">Edit</a>
                            <?php if (is_admin()): ?>
                                <form class="d-inline" method="post" data-confirm="Delete this subject?">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e((string) $subject['id']) ?>">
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

