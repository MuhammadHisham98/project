<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('
    SELECT teachers.*, users.username
    FROM teachers
    LEFT JOIN users ON users.id = teachers.user_id
    WHERE teachers.id = ?
');
$stmt->execute([$id]);
$teacher = $stmt->fetch();
if (!$teacher) {
    http_response_code(404);
    exit('Teacher not found');
}

if (is_post()) {
    $teacher = array_merge($teacher, [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'specialization' => trim($_POST['specialization'] ?? ''),
        'hire_date' => trim($_POST['hire_date'] ?? ''),
        'status' => $_POST['status'] ?? 'active',
        'username' => trim($_POST['username'] ?? ''),
        'password' => $_POST['password'] ?? '',
    ]);

    try {
        if ($teacher['full_name'] === '' || !filter_var($teacher['email'], FILTER_VALIDATE_EMAIL) || $teacher['phone'] === '' || $teacher['specialization'] === '' || $teacher['hire_date'] === '') {
            throw new RuntimeException('Please enter valid teacher details.');
        }
        if ($teacher['username'] === '') {
            throw new RuntimeException('Teacher username is required.');
        }

        $pdo->beginTransaction();

        if ($teacher['user_id']) {
            if ($teacher['password'] !== '') {
                $userStmt = $pdo->prepare('UPDATE users SET name = ?, username = ?, email = ?, password_hash = ?, role = "teacher", status = ? WHERE id = ?');
                $userStmt->execute([$teacher['full_name'], $teacher['username'], $teacher['email'], password_hash($teacher['password'], PASSWORD_DEFAULT), $teacher['status'], $teacher['user_id']]);
            } else {
                $userStmt = $pdo->prepare('UPDATE users SET name = ?, username = ?, email = ?, role = "teacher", status = ? WHERE id = ?');
                $userStmt->execute([$teacher['full_name'], $teacher['username'], $teacher['email'], $teacher['status'], $teacher['user_id']]);
            }
            $userId = (int) $teacher['user_id'];
        } else {
            if (strlen($teacher['password']) < 6) {
                throw new RuntimeException('Password is required when creating a login account for this teacher.');
            }
            $userStmt = $pdo->prepare('INSERT INTO users (name, username, email, password_hash, role, status) VALUES (?, ?, ?, ?, "teacher", ?)');
            $userStmt->execute([$teacher['full_name'], $teacher['username'], $teacher['email'], password_hash($teacher['password'], PASSWORD_DEFAULT), $teacher['status']]);
            $userId = (int) $pdo->lastInsertId();
        }

        $photo = upload_image('photo', 'teacher') ?: $teacher['photo'];
        $stmt = $pdo->prepare('UPDATE teachers SET user_id = ?, full_name = ?, email = ?, phone = ?, specialization = ?, hire_date = ?, photo = ?, status = ? WHERE id = ?');
        $stmt->execute([$userId, $teacher['full_name'], $teacher['email'], $teacher['phone'], $teacher['specialization'], $teacher['hire_date'], $photo, $teacher['status'], $id]);
        log_activity($pdo, 'update_teacher', 'teachers', $id, 'Updated teacher ' . $teacher['full_name'] . '.');
        log_activity($pdo, 'update_teacher_user', 'users', $userId, 'Updated login account for teacher ' . $teacher['full_name'] . '.');
        $pdo->commit();
        flash('success', 'Teacher updated.');
        redirect('teachers/');
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('danger', $error instanceof PDOException ? 'Teacher email or username already exists, or record is used by another module.' : $error->getMessage());
    }
}

$pageTitle = 'Edit Teacher';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Edit Teacher</h1>
<section class="panel">
    <form method="post" enctype="multipart/form-data" data-client-validate novalidate>
        <?php require __DIR__ . '/form.php'; ?>
        <button class="btn btn-primary" type="submit">Update Teacher</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('teachers/')) ?>">Cancel</a>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
