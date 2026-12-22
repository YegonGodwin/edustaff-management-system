<?php
$basePath = '/teacher-management-system/public';
$errors = $_SESSION['errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);

$isEdit = !empty($school['id']);
$formAction = $isEdit
    ? "{$basePath}/schools/{$school['id']}/update"
    : "{$basePath}/schools/store";
$cancelUrl = $isEdit
    ? "{$basePath}/schools/{$school['id']}"
    : "{$basePath}/schools";

$val = static function (string $key, mixed $default = '') use ($school, $oldInput): string {
    return (string)($oldInput[$key] ?? ($school[$key] ?? $default));
};
?>

<form method="POST" action="<?= $formAction ?>" class="needs-validation" novalidate>
    <div class="row g-4">
        <!-- Basic Identity -->
        <div class="col-12">
            <h2 class="h6 fw-bold text-dark pb-2 mb-0 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-building text-primary"></i> Institution Identity
            </h2>
        </div>

        <div class="col-md-4">
            <label for="school_code" class="form-label fw-semibold small">School Code <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control text-uppercase <?= isset($errors['school_code']) ? 'is-invalid' : '' ?>"
                   id="school_code"
                   name="school_code"
                   maxlength="20"
                   placeholder="e.g., SCH016"
                   value="<?= htmlspecialchars($val('school_code')) ?>"
                   required>
            <?php if (isset($errors['school_code'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['school_code']) ?></div>
            <?php else: ?>
                <div class="form-text">Unique code (3–20 alphanumeric characters).</div>
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <label for="school_name" class="form-label fw-semibold small">School Name <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control <?= isset($errors['school_name']) ? 'is-invalid' : '' ?>"
                   id="school_name"
                   name="school_name"
                   maxlength="200"
                   placeholder="e.g., Kisumu Girls High School"
                   value="<?= htmlspecialchars($val('school_name')) ?>"
                   required>
            <?php if (isset($errors['school_name'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['school_name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <label for="school_type" class="form-label fw-semibold small">School Type <span class="text-danger">*</span></label>
            <select class="form-select <?= isset($errors['school_type']) ? 'is-invalid' : '' ?>"
                    id="school_type"
                    name="school_type"
                    required>
                <option value="">Select type...</option>
                <?php
                $types = [
                    'primary' => 'Primary',
                    'secondary' => 'Secondary',
                    'high_school' => 'High School',
                    'college' => 'College / Institute',
                    'mixed' => 'Mixed',
                ];
                $selectedType = $val('school_type');
                foreach ($types as $key => $label):
                ?>
                    <option value="<?= $key ?>" <?= $selectedType === $key ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['school_type'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['school_type']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <label for="status" class="form-label fw-semibold small">Status</label>
            <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" id="status" name="status">
                <?php $selectedStatus = $val('status', 'active'); ?>
                <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $selectedStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                <option value="closed" <?= $selectedStatus === 'closed' ? 'selected' : '' ?>>Closed</option>
            </select>
            <?php if (isset($errors['status'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['status']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <label for="principal_name" class="form-label fw-semibold small">Principal / Head Teacher</label>
            <input type="text"
                   class="form-control"
                   id="principal_name"
                   name="principal_name"
                   maxlength="100"
                   placeholder="e.g., Dr. Jane Doe"
                   value="<?= htmlspecialchars($val('principal_name')) ?>">
        </div>

        <!-- Capacity & Enrollment -->
        <div class="col-12 mt-2">
            <h2 class="h6 fw-bold text-dark pb-2 mb-0 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart-line text-primary"></i> Enrollment &amp; Staffing Capacity
            </h2>
        </div>

        <div class="col-md-6">
            <label for="total_students" class="form-label fw-semibold small">Total Students</label>
            <input type="number"
                   class="form-control <?= isset($errors['total_students']) ? 'is-invalid' : '' ?>"
                   id="total_students"
                   name="total_students"
                   min="0"
                   value="<?= htmlspecialchars($val('total_students', '0')) ?>">
            <?php if (isset($errors['total_students'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['total_students']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="teacher_capacity" class="form-label fw-semibold small">Teacher Seat Capacity</label>
            <input type="number"
                   class="form-control <?= isset($errors['teacher_capacity']) ? 'is-invalid' : '' ?>"
                   id="teacher_capacity"
                   name="teacher_capacity"
                   min="0"
                   value="<?= htmlspecialchars($val('teacher_capacity', '0')) ?>">
            <?php if (isset($errors['teacher_capacity'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['teacher_capacity']) ?></div>
            <?php else: ?>
                <div class="form-text">Target number of deployed teachers for this institution.</div>
            <?php endif; ?>
        </div>

        <!-- Location -->
        <div class="col-12 mt-2">
            <h2 class="h6 fw-bold text-dark pb-2 mb-0 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-geo-alt text-primary"></i> Location &amp; Contact
            </h2>
        </div>

        <div class="col-md-4">
            <label for="county" class="form-label fw-semibold small">County <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control <?= isset($errors['county']) ? 'is-invalid' : '' ?>"
                   id="county"
                   name="county"
                   maxlength="50"
                   placeholder="e.g., Nairobi"
                   value="<?= htmlspecialchars($val('county')) ?>"
                   required>
            <?php if (isset($errors['county'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['county']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <label for="sub_county" class="form-label fw-semibold small">Sub-County</label>
            <input type="text"
                   class="form-control"
                   id="sub_county"
                   name="sub_county"
                   maxlength="50"
                   placeholder="e.g., Westlands"
                   value="<?= htmlspecialchars($val('sub_county')) ?>">
        </div>

        <div class="col-md-4">
            <label for="ward" class="form-label fw-semibold small">Ward</label>
            <input type="text"
                   class="form-control"
                   id="ward"
                   name="ward"
                   maxlength="50"
                   placeholder="e.g., Parklands"
                   value="<?= htmlspecialchars($val('ward')) ?>">
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label fw-semibold small">Official Email</label>
            <input type="email"
                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   id="email"
                   name="email"
                   maxlength="100"
                   placeholder="admin@school.ac.ke"
                   value="<?= htmlspecialchars($val('email')) ?>">
            <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="phone" class="form-label fw-semibold small">Official Phone</label>
            <input type="tel"
                   class="form-control"
                   id="phone"
                   name="phone"
                   maxlength="20"
                   placeholder="e.g., 0712345678"
                   value="<?= htmlspecialchars($val('phone')) ?>">
        </div>

        <div class="col-12">
            <label for="address" class="form-label fw-semibold small">Physical Address</label>
            <textarea class="form-control"
                      id="address"
                      name="address"
                      rows="2"
                      placeholder="Street, postal box, landmark..."><?= htmlspecialchars($val('address')) ?></textarea>
        </div>

        <!-- Actions -->
        <div class="col-12 pt-3 border-top d-flex justify-content-end gap-2">
            <a href="<?= $cancelUrl ?>" class="btn btn-white">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Save Changes' : 'Create School' ?>
            </button>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
});
</script>
