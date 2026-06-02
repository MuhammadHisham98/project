<?php $teacher = $teacher ?? []; ?>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full name</label>
        <input class="form-control" name="full_name" value="<?= e($teacher['full_name'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" type="email" value="<?= e($teacher['email'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Login username</label>
        <input class="form-control" name="username" value="<?= e($teacher['username'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Login password <?= !empty($teacher['id']) ? '(leave blank to keep current)' : '' ?></label>
        <div class="input-group">
            <input class="form-control" id="teacher-password" name="password" type="password" <?= empty($teacher['id']) ? 'required minlength="6"' : '' ?>>
            <button class="btn btn-outline-secondary" type="button" data-toggle-password="#teacher-password" aria-label="Show password"><i class="bi bi-eye"></i></button>
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input class="form-control" name="phone" value="<?= e($teacher['phone'] ?? '') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Specialization</label>
        <input class="form-control" name="specialization" value="<?= e($teacher['specialization'] ?? '') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Hire date</label>
        <input class="form-control" name="hire_date" type="date" value="<?= e($teacher['hire_date'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select class="form-select" name="status">
            <option value="active" <?= selected($teacher['status'] ?? 'active', 'active') ?>>Active</option>
            <option value="inactive" <?= selected($teacher['status'] ?? '', 'inactive') ?>>Inactive</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Photo</label>
        <input class="form-control" type="file" name="photo" accept="image/png,image/jpeg,image/webp" data-preview-input="#teacher-preview">
    </div>
    <div class="col-12">
        <img id="teacher-preview" class="avatar" src="<?= e(url($teacher['photo'] ?? 'assets/img/default-avatar.svg')) ?>" alt="">
    </div>
</div>
<hr>
