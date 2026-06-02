<?php

require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('
    SELECT students.*, classes.class_name
    FROM students
    JOIN classes ON classes.id = students.class_id
    WHERE students.id = ?
');
$stmt->execute([$id]);
$student = $stmt->fetch();
if (!$student) {
    http_response_code(404);
    exit('Student not found');
}

$guardiansStmt = $pdo->prepare('SELECT * FROM student_guardians WHERE student_id = ? ORDER BY guardian_name');
$guardiansStmt->execute([$id]);
$guardians = $guardiansStmt->fetchAll();

$pageTitle = 'Student Details';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><?= e($student['full_name']) ?></h1>
    <a class="btn btn-outline-secondary" href="<?= e(url('students/')) ?>">Back</a>
</div>
<div class="row g-3">
    <div class="col-lg-4">
        <section class="panel">
            <img class="img-fluid rounded mb-3" src="<?= e(url($student['photo'] ?: 'assets/img/default-avatar.svg')) ?>" alt="">
            <dl>
                <dt>Student number</dt><dd><?= e($student['student_number']) ?></dd>
                <dt>Class</dt><dd><?= e($student['class_name']) ?></dd>
                <dt>Status</dt><dd><?= e($student['status']) ?></dd>
            </dl>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="panel mb-3">
            <h2 class="h5">Contact</h2>
            <p>Email: <?= e($student['email'] ?: '-') ?></p>
            <p>Phone: <?= e($student['phone']) ?></p>
            <p>Address: <?= e($student['address'] ?: '-') ?></p>
        </section>
        <section class="panel">
            <h2 class="h5">Guardians</h2>
            <table class="table">
                <thead><tr><th>Name</th><th>Relationship</th><th>Phone</th><th>Email</th></tr></thead>
                <tbody>
                <?php foreach ($guardians as $guardian): ?>
                    <tr>
                        <td><?= e($guardian['guardian_name']) ?></td>
                        <td><?= e($guardian['relationship']) ?></td>
                        <td><?= e($guardian['phone']) ?></td>
                        <td><?= e($guardian['email']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
