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
    ];

    try {
        if ($teacher['full_name'] === '' || !filter_var($teacher['email'], FILTER_VALIDATE_EMAIL) || $teacher['phone'] === '' || $teacher['specialization'] === '' || $teacher['hire_date'] === '') {
            throw new RuntimeException('Please enter valid teacher details.');
        }
        $photo = upload_image('photo', 'teacher');
        $stmt = $pdo->prepare('INSERT INTO teachers (full_name, email, phone, specialization, hire_date, photo, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$teacher['full_name'], $teacher['email'], $teacher['phone'], $teacher['specialization'], $teacher['hire_date'], $photo, $teacher['status']]);
        $id = (int) $pdo->lastInsertId();
        log_activity($pdo, 'create_teacher', 'teachers', $id, 'Created teacher ' . $teacher['full_name'] . '.');
        flash('success', 'Teacher created.');
        redirect('teachers/');
    } catch (Throwable $error) {
        flash('danger', $error instanceof PDOException ? 'Teacher email already exists.' : $error->getMessage());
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

