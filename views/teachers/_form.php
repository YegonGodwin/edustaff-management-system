<?php
$errors = $_SESSION['errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);

$isEdit = !empty($teacher['id']);
$formAction = $isEdit 
    ? "/teacher-management-system/public/teachers/{$teacher['id']}/update" 
    : "/teacher-management-system/public/teachers/store";

// Helper function to get value
function getValue($key, $teacher, $oldInput, $default = '') {
    return $oldInput[$key] ?? ($teacher[$key] ?? $default);
}
?>

<form method="POST" action="<?= $formAction ?>" class="needs-validation" novalidate>
    <div class="row g-3">
        <!-- Personal Information -->
        <div class="col-12">
            <h5 class="border-bottom pb-2"><i class="bi bi-person"></i> Personal Information</h5>
        </div>

        <div class="col-md-6">
            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
            <input type="text" 
                   class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>" 
                   id="first_name" 
                   name="first_name" 
                   value="<?= htmlspecialchars(getValue('first_name', $teacher, $oldInput)) ?>"
                   required>
            <?php if (isset($errors['first_name'])): ?>
                <div class="invalid-feedback d-block"><?= $errors['first_name'] ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
            <input type="text" 
                   class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>" 
                   id="last_name" 
                   name="last_name" 
                   value="<?= htmlspecialchars(getValue('last_name', $teacher, $oldInput)) ?>"
                   required>
            <?php if (isset($errors['last_name'])): ?>
                <div class="invalid-feedback d-block"><?= $errors['last_name'] ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" 
                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                   id="email" 
                   name="email" 
                   value="<?= htmlspecialchars(getValue('email', $teacher, $oldInput)) ?>"
                   required>
            <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback d-block"><?= $errors['email'] ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="tel" 
                   class="form-control" 
                   id="phone" 
                   name="phone" 
                   value="<?= htmlspecialchars(getValue('phone', $teacher, $oldInput)) ?>">
        </div>

        <div class="col-md-6">
            <label for="national_id" class="form-label">National ID</label>
            <input type="text" 
                   class="form-control" 
                   id="national_id" 
                   name="national_id" 
                   value="<?= htmlspecialchars(getValue('national_id', $teacher, $oldInput)) ?>">
        </div>

        <div class="col-md-6">
            <label for="date_of_birth" class="form-label">Date of Birth</label>
            <input type="date" 
                   class="form-control" 
                   id="date_of_birth" 
                   name="date_of_birth" 
                   value="<?= htmlspecialchars(getValue('date_of_birth', $teacher, $oldInput)) ?>">
        </div>

        <div class="col-md-6">
            <label for="gender" class="form-label">Gender</label>
            <select class="form-select" id="gender" name="gender">
                <option value="">Select Gender</option>
                <option value="male" <?= getValue('gender', $teacher, $oldInput) === 'male' ? 'selected' : '' ?>>Male</option>
                <option value="female" <?= getValue('gender', $teacher, $oldInput) === 'female' ? 'selected' : '' ?>>Female</option>
                <option value="other" <?= getValue('gender', $teacher, $oldInput) === 'other' ? 'selected' : '' ?>>Other</option>
            </select>
        </div>

        <!-- Professional Information -->
        <div class="col-12 mt-4">
            <h5 class="border-bottom pb-2"><i class="bi bi-briefcase"></i> Professional Information</h5>
        </div>

        <div class="col-md-6">
            <label for="qualification" class="form-label">Qualification</label>
            <input type="text" 
                   class="form-control" 
                   id="qualification" 
                   name="qualification" 
                   placeholder="e.g., Bachelor of Education"
                   value="<?= htmlspecialchars(getValue('qualification', $teacher, $oldInput)) ?>">
        </div>

        <div class="col-md-6">
            <label for="specialization" class="form-label">Specialization</label>
            <input type="text" 
                   class="form-control" 
                   id="specialization" 
                   name="specialization" 
                   placeholder="e.g., Mathematics, English"
                   value="<?= htmlspecialchars(getValue('specialization', $teacher, $oldInput)) ?>">
        </div>

        <div class="col-md-6">
            <label for="teaching_level" class="form-label">Teaching Level <span class="text-danger">*</span></label>
            <select class="form-select <?= isset($errors['teaching_level']) ? 'is-invalid' : '' ?>" 
                    id="teaching_level" 
                    name="teaching_level" 
                    required>
                <option value="">Select Level</option>
                <option value="primary" <?= getValue('teaching_level', $teacher, $oldInput) === 'primary' ? 'selected' : '' ?>>Primary</option>
                <option value="secondary" <?= getValue('teaching_level', $teacher, $oldInput) === 'secondary' ? 'selected' : '' ?>>Secondary</option>
                <option value="high_school" <?= getValue('teaching_level', $teacher, $oldInput) === 'high_school' ? 'selected' : '' ?>>High School</option>
                <option value="college" <?= getValue('teaching_level', $teacher, $oldInput) === 'college' ? 'selected' : '' ?>>College</option>
            </select>
            <?php if (isset($errors['teaching_level'])): ?>
                <div class="invalid-feedback d-block"><?= $errors['teaching_level'] ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="experience_years" class="form-label">Years of Experience</label>
            <input type="number" 
                   class="form-control" 
                   id="experience_years" 
                   name="experience_years" 
                   min="0" 
                   value="<?= htmlspecialchars(getValue('experience_years', $teacher, $oldInput, '0')) ?>">
        </div>

        <div class="col-md-6">
            <label for="hire_date" class="form-label">Hire Date <span class="text-danger">*</span></label>
            <input type="date" 
                   class="form-control <?= isset($errors['hire_date']) ? 'is-invalid' : '' ?>" 
                   id="hire_date" 
                   name="hire_date" 
                   value="<?= htmlspecialchars(getValue('hire_date', $teacher, $oldInput)) ?>"
                   required>
            <?php if (isset($errors['hire_date'])): ?>
                <div class="invalid-feedback d-block"><?= $errors['hire_date'] ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="employment_status" class="form-label">Employment Status</label>
            <select class="form-select" id="employment_status" name="employment_status">
                <option value="active" <?= getValue('employment_status', $teacher, $oldInput, 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="on_leave" <?= getValue('employment_status', $teacher, $oldInput) === 'on_leave' ? 'selected' : '' ?>>On Leave</option>
                <option value="transferred" <?= getValue('employment_status', $teacher, $oldInput) === 'transferred' ? 'selected' : '' ?>>Transferred</option>
                <option value="retired" <?= getValue('employment_status', $teacher, $oldInput) === 'retired' ? 'selected' : '' ?>>Retired</option>
                <option value="terminated" <?= getValue('employment_status', $teacher, $oldInput) === 'terminated' ? 'selected' : '' ?>>Terminated</option>
            </select>
        </div>

        <!-- Contact Information -->
        <div class="col-12 mt-4">
            <h5 class="border-bottom pb-2"><i class="bi bi-geo-alt"></i> Contact Information</h5>
        </div>

        <div class="col-md-12">
            <label for="address" class="form-label">Address</label>
            <textarea class="form-control" 
                      id="address" 
                      name="address" 
                      rows="2"><?= htmlspecialchars(getValue('address', $teacher, $oldInput)) ?></textarea>
        </div>

        <div class="col-md-6">
            <label for="city" class="form-label">City</label>
            <input type="text" 
                   class="form-control" 
                   id="city" 
                   name="city" 
                   value="<?= htmlspecialchars(getValue('city', $teacher, $oldInput)) ?>">
        </div>

        <div class="col-md-6">
            <label for="county" class="form-label">County</label>
            <input type="text" 
                   class="form-control" 
                   id="county" 
                   name="county" 
                   value="<?= htmlspecialchars(getValue('county', $teacher, $oldInput)) ?>">
        </div>

        <!-- Emergency Contact -->
        <div class="col-12 mt-4">
            <h5 class="border-bottom pb-2"><i class="bi bi-telephone"></i> Emergency Contact</h5>
        </div>

        <div class="col-md-6">
            <label for="emergency_contact_name" class="form-label">Contact Name</label>
            <input type="text" 
                   class="form-control" 
                   id="emergency_contact_name" 
                   name="emergency_contact_name" 
                   value="<?= htmlspecialchars(getValue('emergency_contact_name', $teacher, $oldInput)) ?>">
        </div>

        <div class="col-md-6">
            <label for="emergency_contact_phone" class="form-label">Contact Phone</label>
            <input type="tel" 
                   class="form-control" 
                   id="emergency_contact_phone" 
                   name="emergency_contact_phone" 
                   value="<?= htmlspecialchars(getValue('emergency_contact_phone', $teacher, $oldInput)) ?>">
        </div>

        <!-- Notes -->
        <div class="col-12">
            <label for="notes" class="form-label">Additional Notes</label>
            <textarea class="form-control" 
                      id="notes" 
                      name="notes" 
                      rows="3"><?= htmlspecialchars(getValue('notes', $teacher, $oldInput)) ?></textarea>
        </div>

        <?php if (!$isEdit):
            $createAccountChecked = !isset($oldInput['create_portal_account']) || $oldInput['create_portal_account'] === '1';
            $oldPortalUsername = $oldInput['portal_username'] ?? '';
        ?>
            <!-- Teacher Portal Login Provisioning -->
            <div class="col-12 mt-4">
                <div class="p-3 p-md-4 rounded-3 border" style="background: var(--tms-primary-soft); border-color: #bfdbfe !important;">
                    <div class="form-check form-switch mb-0 d-flex align-items-start gap-2">
                        <input class="form-check-input mt-1 flex-shrink-0"
                               type="checkbox"
                               role="switch"
                               id="create_portal_account"
                               name="create_portal_account"
                               value="1"
                               <?= $createAccountChecked ? 'checked' : '' ?>>
                        <label class="form-check-label" for="create_portal_account">
                            <span class="fw-bold text-dark d-block">
                                <i class="bi bi-shield-lock text-primary me-1"></i> Create Teacher Portal login account
                            </span>
                            <span class="small text-secondary">
                                Set the teacher’s login username below. A secure one-time temporary password will be generated after saving and required to be changed on first sign-in.
                            </span>
                        </label>
                    </div>

                    <div id="portalUsernameWrap" class="mt-3 pt-3 border-top <?= $createAccountChecked ? '' : 'd-none' ?>" style="border-color: #bfdbfe !important;">
                        <div class="row g-2 align-items-start">
                            <div class="col-md-6">
                                <label for="portal_username" class="form-label fw-semibold small text-dark mb-1">
                                    Login Username <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-muted"><i class="bi bi-at"></i></span>
                                    <input type="text"
                                           class="form-control bg-white font-monospace <?= isset($errors['portal_username']) ? 'is-invalid' : '' ?>"
                                           id="portal_username"
                                           name="portal_username"
                                           maxlength="50"
                                           pattern="[A-Za-z0-9._\-]{3,50}"
                                           placeholder="e.g. grace.wanjiku"
                                           autocomplete="off"
                                           value="<?= htmlspecialchars($oldPortalUsername) ?>"
                                           <?= $createAccountChecked ? 'required' : 'disabled' ?>>
                                </div>
                                <?php if (isset($errors['portal_username'])): ?>
                                    <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['portal_username']) ?></div>
                                <?php else: ?>
                                    <div class="form-text">3–50 chars: letters, numbers, dots (<code>.</code>), underscores (<code>_</code>), or hyphens (<code>-</code>).</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toggle = document.getElementById('create_portal_account');
                const wrap = document.getElementById('portalUsernameWrap');
                const usernameEl = document.getElementById('portal_username');
                const firstEl = document.getElementById('first_name');
                const lastEl = document.getElementById('last_name');
                let userEdited = usernameEl && usernameEl.value.trim() !== '';

                const slug = (str) => (str || '').toLowerCase().replace(/[^a-z0-9]+/g, '');
                const suggestUsername = () => {
                    if (!usernameEl || userEdited) return;
                    const f = slug(firstEl?.value);
                    const l = slug(lastEl?.value);
                    usernameEl.value = f && l ? `${f}.${l}` : (f || l);
                };

                usernameEl?.addEventListener('input', () => {
                    userEdited = usernameEl.value.trim() !== '';
                });
                firstEl?.addEventListener('input', suggestUsername);
                lastEl?.addEventListener('input', suggestUsername);

                const syncToggle = () => {
                    if (!toggle || !wrap || !usernameEl) return;
                    const on = toggle.checked;
                    wrap.classList.toggle('d-none', !on);
                    usernameEl.disabled = !on;
                    usernameEl.required = on;
                    if (on) suggestUsername();
                };
                toggle?.addEventListener('change', syncToggle);
            });
            </script>
        <?php endif; ?>

        <!-- Form Actions -->
        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> <?= $isEdit ? 'Update Teacher' : 'Create Teacher' ?>
            </button>
            <a href="/teacher-management-system/public/teachers" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancel
            </a>
        </div>
    </div>
</form>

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
</script>
