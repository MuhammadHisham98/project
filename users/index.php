<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

if (is_post()) {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete') {
            if ($id === (int) current_user()['id']) {
                throw new RuntimeException('You cannot delete your own account.');
            }
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$id]);
            log_activity($pdo, 'delete_user', 'users', $id, 'Deleted user account.');
            flash('success', 'User deleted.');
        } else {
            $name = trim($_POST['name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['role'] ?? 'user';
            $status = $_POST['status'] ?? 'active';
            $password = $_POST['password'] ?? '';

            if ($name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ['admin', 'teacher', 'user'], true) || !in_array($status, ['active', 'inactive'], true)) {
                throw new RuntimeException('Please enter valid user details.');
            }

            if ($action === 'update') {
                if ($password !== '') {
                    $stmt = $pdo->prepare('UPDATE users SET name = ?, username = ?, email = ?, password_hash = ?, role = ?, status = ? WHERE id = ?');
                    $stmt->execute([$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), $role, $status, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE users SET name = ?, username = ?, email = ?, role = ?, status = ? WHERE id = ?');
                    $stmt->execute([$name, $username, $email, $role, $status, $id]);
                }
                log_activity($pdo, 'update_user', 'users', $id, 'Updated user ' . $name . '.');
                flash('success', 'User updated.');
            } else {
                if (strlen($password) < 6) {
                    throw new RuntimeException('Password must be at least 6 characters.');
                }
                $stmt = $pdo->prepare('INSERT INTO users (name, username, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), $role, $status]);
                $newId = (int) $pdo->lastInsertId();
                log_activity($pdo, 'create_user', 'users', $newId, 'Created user ' . $name . '.');
                flash('success', 'User created.');
            }
        }
    } catch (Throwable $error) {
        flash('danger', $error instanceof PDOException ? 'Username or email already exists, or user is referenced by system records.' : $error->getMessage());
    }
    redirect('users/');
}

$users = $pdo->query('SELECT * FROM users ORDER BY name')->fetchAll();
$pageTitle = 'Users';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Users</h1>
<div class="row g-3">
    <div class="col-lg-4">
        <section class="panel">
            <h2 class="h5"><?= $edit ? 'Edit User' : 'Add User' ?></h2>
            <form method="post" data-client-validate novalidate>
                <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? '')) ?>">
                <label class="form-label">Name</label>
                <input class="form-control mb-3" name="name" value="<?= e($edit['name'] ?? '') ?>" required>
                <label class="form-label">Username</label>
                <input class="form-control mb-3" name="username" value="<?= e($edit['username'] ?? '') ?>" required>
                <label class="form-label">Email</label>
                <input class="form-control mb-3" type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required>
                <label class="form-label">Password <?= $edit ? '(leave blank to keep current)' : '' ?></label>
                <div class="input-group mb-3">
                    <input class="form-control" id="user-password" type="password" name="password" <?= $edit ? '' : 'required minlength="6"' ?>>
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="#user-password">Show</button>
                </div>
                <label class="form-label">Role</label>
                <select class="form-select mb-3" name="role">
                    <option value="user" <?= selected($edit['role'] ?? 'user', 'user') ?>>User</option>
                    <option value="teacher" <?= selected($edit['role'] ?? '', 'teacher') ?>>Teacher</option>
                    <option value="admin" <?= selected($edit['role'] ?? '', 'admin') ?>>Admin</option>
                </select>
                <label class="form-label">Status</label>
                <select class="form-select mb-3" name="status">
                    <option value="active" <?= selected($edit['status'] ?? 'active', 'active') ?>>Active</option>
                    <option value="inactive" <?= selected($edit['status'] ?? '', 'inactive') ?>>Inactive</option>
                </select>
                <button class="btn btn-primary" type="submit"><?= $edit ? 'Update' : 'Create' ?></button>
                <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= e(url('users/')) ?>">Cancel</a><?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="panel">
            <input class="form-control mb-3" placeholder="Search users..." data-table-search="#users-table">
            <table class="table" id="users-table">
                <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= e($user['name']) ?></td>
                        <td><?= e($user['username']) ?></td>
                        <td><?= e($user['email']) ?></td>
                        <td><?= e($user['role']) ?></td>
                        <td><?= e($user['status']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('users/?edit=' . $user['id'])) ?>">Edit</a>
                            <form class="d-inline" method="post" data-confirm="Delete this user?">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e((string) $user['id']) ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
