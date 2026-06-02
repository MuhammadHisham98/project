<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

if (is_post()) {
    $teacher = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'specialization' => trim($_POST['specialization'] ?? ''),
        'hire_date' => trim($_POST['hire_date'] ?? ''),
        'status' => $_POST['status'] ?? 'active',
        'username' => trim($_POST['username'] ?? ''),
        'password' => $_POST['password'] ?? '',
    ];

    try {
        if ($teacher['full_name'] === '' || !filter_var($teacher['email'], FILTER_VALIDATE_EMAIL) || $teacher['phone'] === '' || $teacher['specialization'] === '' || $teacher['hire_date'] === '') {
            throw new RuntimeException('Please enter valid teacher details.');
        }
        if ($teacher['username'] === '' || strlen($teacher['password']) < 6) {
            throw new RuntimeException('Teacher username is required and password must be at least 6 characters.');
        }

        $pdo->beginTransaction();

        $userStmt = $pdo->prepare('INSERT INTO users (name, username, email, password_hash, role, status) VALUES (?, ?, ?, ?, "teacher", ?)');
        $userStmt->execute([$teacher['full_name'], $teacher['username'], $teacher['email'], password_hash($teacher['password'], PASSWORD_DEFAULT), $teacher['status']]);
        $userId = (int) $pdo->lastInsertId();

        $photo = upload_image('photo', 'teacher');
        $stmt = $pdo->prepare('INSERT INTO teachers (user_id, full_name, email, phone, specialization, hire_date, photo, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $teacher['full_name'], $teacher['email'], $teacher['phone'], $teacher['specialization'], $teacher['hire_date'], $photo, $teacher['status']]);
        $id = (int) $pdo->lastInsertId();
        log_activity($pdo, 'create_teacher', 'teachers', $id, 'Created teacher ' . $teacher['full_name'] . '.');
        log_activity($pdo, 'create_teacher_user', 'users', $userId, 'Created login account for teacher ' . $teacher['full_name'] . '.');
        $pdo->commit();
        flash('success', 'Teacher created.');
        redirect('teachers/');
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('danger', $error instanceof PDOException ? 'Teacher email or username already exists.' : $error->getMessage());
    }
}

$pageTitle = 'Add Teacher';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Add Teacher</h1>
<section class="panel">
    <form method="post" enctype="multipart/form-data" data-client-validate novalidate>
        <?php require __DIR__ . '/form.php'; ?>
        <button class="btn btn-primary" type="submit">Save Teacher</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('teachers/')) ?>">Cancel</a>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
