<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$classes = $pdo->query('SELECT id, class_name FROM classes ORDER BY class_name')->fetchAll();

if (is_post()) {
    $data = [
        'class_id' => (int) ($_POST['class_id'] ?? 0),
        'student_number' => trim($_POST['student_number'] ?? ''),
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'date_of_birth' => trim($_POST['date_of_birth'] ?? ''),
        'gender' => $_POST['gender'] ?? '',
        'address' => trim($_POST['address'] ?? ''),
        'status' => $_POST['status'] ?? 'active',
    ];

    try {
        if (!$data['class_id'] || $data['student_number'] === '' || $data['full_name'] === '' || $data['phone'] === '' || $data['date_of_birth'] === '' || !in_array($data['gender'], ['male', 'female'], true)) {
            throw new RuntimeException('Please fill all required fields.');
        }
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Student email is invalid.');
        }

        $photo = upload_image('photo', 'student');
        $stmt = $pdo->prepare('
            INSERT INTO students (class_id, student_number, full_name, email, phone, date_of_birth, gender, address, photo, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([$data['class_id'], $data['student_number'], $data['full_name'], $data['email'] ?: null, $data['phone'], $data['date_of_birth'], $data['gender'], $data['address'], $photo, $data['status']]);
        $id = (int) $pdo->lastInsertId();
        log_activity($pdo, 'create_student', 'students', $id, 'Created student ' . $data['full_name'] . '.');
        flash('success', 'Student created.');
        redirect('students/');
    } catch (Throwable $error) {
        flash('danger', $error instanceof PDOException ? 'Student number already exists or selected class is invalid.' : $error->getMessage());
    }
}

$pageTitle = 'Add Student';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Add Student</h1>
<section class="panel">
    <form method="post" enctype="multipart/form-data" data-client-validate novalidate>
        <?php require __DIR__ . '/form.php'; ?>
        <button class="btn btn-primary" type="submit">Save Student</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('students/')) ?>">Cancel</a>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

