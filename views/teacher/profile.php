<?php $basePath = '/teacher-management-system/public'; ?>

<?php require __DIR__ . '/_preview_bar.php'; ?>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">My Profile</h1>
        <p class="dash-subtitle">Keep your contact and emergency details up to date. Official HR fields are managed by administration.</p>
    </div>
</div>

<?php if (!$teacher): ?>
    <div class="panel-card fade-in-up">
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-person-vcard"></i></div>
            <p class="empty-state-title">No teacher profile linked</p>
            <p class="empty-state-desc mb-0">Contact your system administrator to link your account to an educator record.</p>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3 g-xl-4">
        <!-- Read-only Official HR Record -->
        <div class="col-lg-4 fade-in-up">
            <div class="panel-card h-100">
                <div class="panel-card-header">
                    <div>
                        <h2 class="panel-card-title">Official HR Record</h2>
                        <p class="panel-card-subtitle">Managed by administration</p>
                    </div>
                    <span class="soft-chip"><i class="bi bi-lock me-1"></i>Read-only</span>
                </div>
                <div class="panel-card-body d-flex flex-column gap-3 small">
                    <div class="d-flex align-items-center gap-3 pb-3 border-bottom" style="border-color: var(--tms-border-subtle) !important;">
                        <span class="avatar-initials avatar-tone-0" style="width: 48px; height: 48px; font-size: 1rem;">
                            <?= htmlspecialchars(strtoupper(mb_substr($teacher['first_name'], 0, 1) . mb_substr($teacher['last_name'], 0, 1))) ?>
                        </span>
                        <div>
                            <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></div>
                            <span class="code-tag"><?= htmlspecialchars($teacher['teacher_number']) ?></span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between"><span class="text-muted">Email</span><strong class="text-dark"><?= htmlspecialchars($teacher['email']) ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Employment Status</span><strong class="text-dark"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['employment_status']))) ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Teaching Level</span><strong class="text-dark"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['teaching_level']))) ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Qualification</span><strong class="text-dark"><?= htmlspecialchars($teacher['qualification'] ?: '—') ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Specialization</span><strong class="text-dark"><?= htmlspecialchars($teacher['specialization'] ?: '—') ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Hire Date</span><strong class="text-dark tabular-nums"><?= !empty($teacher['hire_date']) ? date('M j, Y', strtotime($teacher['hire_date'])) : '—' ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Experience</span><strong class="text-dark tabular-nums"><?= (int)$teacher['experience_years'] ?> yr(s)</strong></div>
                </div>
            </div>
        </div>

        <!-- Editable Contact & Emergency Info -->
        <div class="col-lg-8 fade-in-up">
            <div class="panel-card h-100">
                <div class="panel-card-header">
                    <div>
                        <h2 class="panel-card-title">Contact &amp; Emergency Details</h2>
                        <p class="panel-card-subtitle">You can update these details directly anytime</p>
                    </div>
                </div>
                <div class="panel-card-body p-4">
                    <form method="POST" action="<?= $basePath ?>/teacher/profile/update">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="<?= htmlspecialchars($teacher['phone'] ?? '') ?>" placeholder="e.g., 0712345678">
                            </div>
                            <div class="col-md-6">
                                <label for="county" class="form-label small fw-semibold">County of Residence</label>
                                <input type="text" id="county" name="county" class="form-control" value="<?= htmlspecialchars($teacher['county'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label small fw-semibold">City / Town</label>
                                <input type="text" id="city" name="city" class="form-control" value="<?= htmlspecialchars($teacher['city'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label small fw-semibold">Mailing / Home Address</label>
                                <textarea id="address" name="address" class="form-control" rows="2"><?= htmlspecialchars($teacher['address'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12 mt-3">
                                <h3 class="h6 fw-bold text-dark pb-2 mb-0 border-bottom"><i class="bi bi-telephone text-primary me-2"></i>Emergency Contact</h3>
                            </div>
                            <div class="col-md-6">
                                <label for="emergency_contact_name" class="form-label small fw-semibold">Contact Name</label>
                                <input type="text" id="emergency_contact_name" name="emergency_contact_name" class="form-control" value="<?= htmlspecialchars($teacher['emergency_contact_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="emergency_contact_phone" class="form-label small fw-semibold">Contact Phone</label>
                                <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone" class="form-control" value="<?= htmlspecialchars($teacher['emergency_contact_phone'] ?? '') ?>">
                            </div>

                            <div class="col-12 pt-3 border-top d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-1"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
