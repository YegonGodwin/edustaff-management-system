<?php
$errors = $_SESSION['errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);

function getValue($key, $deployment, $oldInput, $default = '') {
    return $oldInput[$key] ?? ($deployment[$key] ?? $default);
}
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/deployments">Deployments</a></li>
            <li class="breadcrumb-item active">Create New Deployment</li>
        </ol>
    </nav>
    <h1 class="h2">
        <i class="bi bi-plus-circle"></i> Create New Deployment
    </h1>
    <p class="text-muted">Assign a teacher to a school</p>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="/teacher-management-system/public/deployments/store" class="needs-validation" novalidate>
            <div class="row g-3">
                <!-- Teacher Selection -->
                <div class="col-12">
                    <h5 class="border-bottom pb-2"><i class="bi bi-person"></i> Teacher Information</h5>
                </div>

                <div class="col-md-12">
                    <label for="teacher_id" class="form-label">Select Teacher <span class="text-danger">*</span></label>
                    <select class="form-select <?= isset($errors['teacher_id']) ? 'is-invalid' : '' ?>" 
                            id="teacher_id" 
                            name="teacher_id" 
                            required>
                        <option value="">Choose a teacher...</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?= $teacher['id'] ?>" 
                                    <?= (getValue('teacher_id', $deployment, $oldInput) == $teacher['id'] || 
                                        ($preSelectedTeacher && $preSelectedTeacher['id'] == $teacher['id'])) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($teacher['teacher_number'] . ' - ' . $teacher['first_name'] . ' ' . $teacher['last_name']) ?>
                                (<?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['teaching_level']))) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['teacher_id'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['teacher_id'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- School Selection -->
                <div class="col-12 mt-4">
                    <h5 class="border-bottom pb-2"><i class="bi bi-building"></i> School Information</h5>
                </div>

                <div class="col-md-12">
                    <label for="school_id" class="form-label">Select School <span class="text-danger">*</span></label>
                    <select class="form-select <?= isset($errors['school_id']) ? 'is-invalid' : '' ?>" 
                            id="school_id" 
                            name="school_id" 
                            required>
                        <option value="">Choose a school...</option>
                        <?php foreach ($schools as $school): ?>
                            <option value="<?= $school['id'] ?>" 
                                    <?= (getValue('school_id', $deployment, $oldInput) == $school['id'] ||
                                        (!empty($preSelectedSchool) && $preSelectedSchool['id'] == $school['id'])) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($school['school_name'] . ' - ' . $school['county']) ?>
                                (<?= htmlspecialchars(ucwords(str_replace('_', ' ', $school['school_type']))) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['school_id'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['school_id'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Deployment Details -->
                <div class="col-12 mt-4">
                    <h5 class="border-bottom pb-2"><i class="bi bi-clipboard-data"></i> Deployment Details</h5>
                </div>

                <div class="col-md-6">
                    <label for="position" class="form-label">Position/Role <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control <?= isset($errors['position']) ? 'is-invalid' : '' ?>" 
                           id="position" 
                           name="position" 
                           placeholder="e.g., Mathematics Teacher, Head of Department"
                           value="<?= htmlspecialchars(getValue('position', $deployment, $oldInput)) ?>"
                           required>
                    <?php if (isset($errors['position'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['position'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label for="subject" class="form-label">Subject(s)</label>
                    <input type="text" 
                           class="form-control" 
                           id="subject" 
                           name="subject" 
                           placeholder="e.g., Mathematics, Physics"
                           value="<?= htmlspecialchars(getValue('subject', $deployment, $oldInput)) ?>">
                </div>

                <div class="col-md-6">
                    <label for="deployment_date" class="form-label">Deployment Date <span class="text-danger">*</span></label>
                    <input type="date" 
                           class="form-control <?= isset($errors['deployment_date']) ? 'is-invalid' : '' ?>" 
                           id="deployment_date" 
                           name="deployment_date" 
                           value="<?= htmlspecialchars(getValue('deployment_date', $deployment, $oldInput)) ?>"
                           required>
                    <?php if (isset($errors['deployment_date'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['deployment_date'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label for="end_date" class="form-label">End Date (Optional)</label>
                    <input type="date" 
                           class="form-control <?= isset($errors['end_date']) ? 'is-invalid' : '' ?>" 
                           id="end_date" 
                           name="end_date" 
                           value="<?= htmlspecialchars(getValue('end_date', $deployment, $oldInput)) ?>">
                    <small class="text-muted">Leave blank for permanent/ongoing deployments</small>
                    <?php if (isset($errors['end_date'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['end_date'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label for="deployment_type" class="form-label">Deployment Type</label>
                    <select class="form-select" id="deployment_type" name="deployment_type">
                        <option value="permanent" <?= getValue('deployment_type', $deployment, $oldInput, 'permanent') === 'permanent' ? 'selected' : '' ?>>Permanent</option>
                        <option value="temporary" <?= getValue('deployment_type', $deployment, $oldInput) === 'temporary' ? 'selected' : '' ?>>Temporary</option>
                        <option value="replacement" <?= getValue('deployment_type', $deployment, $oldInput) === 'replacement' ? 'selected' : '' ?>>Replacement</option>
                        <option value="secondment" <?= getValue('deployment_type', $deployment, $oldInput) === 'secondment' ? 'selected' : '' ?>>Secondment</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="deployment_status" class="form-label">Initial Status</label>
                    <select class="form-select" id="deployment_status" name="deployment_status">
                        <option value="pending" <?= getValue('deployment_status', $deployment, $oldInput, 'pending') === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="active" <?= getValue('deployment_status', $deployment, $oldInput) === 'active' ? 'selected' : '' ?>>Active</option>
                    </select>
                    <small class="text-muted">Set to "Active" if deployment is immediate</small>
                </div>

                <div class="col-md-12">
                    <label for="deployment_order_number" class="form-label">Deployment Order Number</label>
                    <input type="text" 
                           class="form-control" 
                           id="deployment_order_number" 
                           name="deployment_order_number" 
                           placeholder="e.g., DO/2024/001"
                           value="<?= htmlspecialchars(getValue('deployment_order_number', $deployment, $oldInput)) ?>">
                </div>

                <div class="col-md-12">
                    <label for="deployment_reason" class="form-label">Deployment Reason</label>
                    <textarea class="form-control" 
                              id="deployment_reason" 
                              name="deployment_reason" 
                              rows="2"
                              placeholder="Reason for this deployment..."><?= htmlspecialchars(getValue('deployment_reason', $deployment, $oldInput)) ?></textarea>
                </div>

                <div class="col-md-12">
                    <label for="notes" class="form-label">Additional Notes</label>
                    <textarea class="form-control" 
                              id="notes" 
                              name="notes" 
                              rows="3"
                              placeholder="Any additional information..."><?= htmlspecialchars(getValue('notes', $deployment, $oldInput)) ?></textarea>
                </div>

                <!-- Form Actions -->
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Deployment
                    </button>
                    <a href="/teacher-management-system/public/deployments" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Form validation
(function() {
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();

// Validate end date is after start date
document.getElementById('end_date').addEventListener('change', function() {
    const startDate = document.getElementById('deployment_date').value;
    const endDate = this.value;
    
    if (startDate && endDate && new Date(endDate) < new Date(startDate)) {
        alert('End date must be after deployment date');
        this.value = '';
    }
});
</script>
