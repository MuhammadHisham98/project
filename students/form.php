<?php $student = $student ?? []; ?>
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Student number</label>
        <input class="form-control" name="student_number" value="<?= e($student['student_number'] ?? '') ?>" required>
    </div>
    <div class="col-md-8">
        <label class="form-label">Full name</label>
        <input class="form-control" name="full_name" value="<?= e($student['full_name'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Class</label>
        <select class="form-select" name="class_id" required>
            <option value="">Select class</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?= e((string) $class['id']) ?>" <?= selected($student['class_id'] ?? '', $class['id']) ?>><?= e($class['class_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" value="<?= e($student['email'] ?? '') ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input class="form-control" name="phone" value="<?= e($student['phone'] ?? '') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Date of birth</label>
        <input class="form-control" type="date" name="date_of_birth" value="<?= e($student['date_of_birth'] ?? '') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Gender</label>
        <select class="form-select" name="gender" required>
            <option value="">Select gender</option>
            <option value="male" <?= selected($student['gender'] ?? '', 'male') ?>>Male</option>
            <option value="female" <?= selected($student['gender'] ?? '', 'female') ?>>Female</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select class="form-select" name="status">
            <option value="active" <?= selected($student['status'] ?? 'active', 'active') ?>>Active</option>
            <option value="inactive" <?= selected($student['status'] ?? '', 'inactive') ?>>Inactive</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Photo</label>
        <input class="form-control" type="file" name="photo" accept="image/png,image/jpeg,image/webp" data-preview-input="#student-preview">
    </div>
    <div class="col-12">
        <img id="student-preview" class="avatar mb-2" src="<?= e(url($student['photo'] ?? 'assets/img/default-avatar.svg')) ?>" alt="">
        <label class="form-label">Address</label>
        <textarea class="form-control" name="address" rows="3"><?= e($student['address'] ?? '') ?></textarea>
    </div>
</div>
<hr>
