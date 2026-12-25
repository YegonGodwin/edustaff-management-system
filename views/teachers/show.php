<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/teachers">Teachers</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2">
                <i class="bi bi-person-badge"></i> <?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>
            </h1>
            <p class="text-muted">Teacher Number: <?= htmlspecialchars($teacher['teacher_number']) ?></p>
        </div>
        <div>
            <a href="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>/edit" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <button type="button" 
                    class="btn btn-danger" 
                    onclick="if(confirmDelete('Are you sure you want to delete this teacher?')) { document.getElementById('deleteForm').submit(); }">
                <i class="bi bi-trash"></i> Delete
            </button>
        </div>
    </div>
</div>

<?php
// One-time provisioned credentials (shown once, immediately removed from session)
$provisionedCreds = null;
if (!empty($_SESSION['provisioned_credentials']) && (int)($_SESSION['provisioned_credentials']['teacher_id'] ?? 0) === (int)$teacher['id']) {
    $provisionedCreds = $_SESSION['provisioned_credentials'];
    unset($_SESSION['provisioned_credentials']);
}
$portalLoginUrl = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/teacher-management-system/public/login';
?>

<!-- Hidden delete form -->
<form id="deleteForm" method="POST" action="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>/delete" style="display:none;">
</form>

<?php if ($provisionedCreds): ?>
    <div class="panel-card mb-4 fade-in-up" style="border: 1.5px solid #2563eb; background: #f8fbff;">
        <div class="panel-card-header" style="background: #eff6ff; border-bottom-color: #bfdbfe;">
            <div class="d-flex align-items-center gap-2">
                <span class="kpi-icon-tile kpi-icon-primary" style="width: 38px; height: 38px; font-size: 1.05rem;">
                    <i class="bi bi-key-fill"></i>
                </span>
                <div>
                    <h2 class="panel-card-title text-dark">
                        <?= $provisionedCreds['action'] === 'reset' ? 'New Temporary Password Generated' : 'Teacher Portal Login Credentials Ready' ?>
                    </h2>
                    <p class="panel-card-subtitle text-primary fw-medium">
                        Shown once only — copy and share securely with <?= htmlspecialchars($provisionedCreds['teacher_name']) ?>.
                    </p>
                </div>
            </div>
            <button type="button" class="btn btn-white btn-sm" id="copyAllCredsBtn">
                <i class="bi bi-clipboard me-1"></i> Copy All
            </button>
        </div>
        <div class="panel-card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <div class="small text-muted fw-semibold mb-1">Portal Login URL</div>
                    <div class="p-2 px-3 rounded-2 bg-white border small font-monospace text-truncate" title="<?= htmlspecialchars($portalLoginUrl) ?>">
                        <?= htmlspecialchars($portalLoginUrl) ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted fw-semibold mb-1">Username (or email)</div>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control bg-white font-monospace fw-semibold" id="credUsername" value="<?= htmlspecialchars($provisionedCreds['username']) ?>" readonly>
                        <button type="button" class="btn btn-white" data-copy-target="credUsername" title="Copy username">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted fw-semibold mb-1">One-Time Temporary Password</div>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control bg-white font-monospace fw-bold text-primary" id="credTempPassword" value="<?= htmlspecialchars($provisionedCreds['temp_password']) ?>" readonly>
                        <button type="button" class="btn btn-primary" data-copy-target="credTempPassword" title="Copy temporary password">
                            <i class="bi bi-clipboard"></i> Copy
                        </button>
                    </div>
                </div>
            </div>
            <div class="mt-3 small text-secondary d-flex align-items-center gap-2">
                <i class="bi bi-shield-exclamation text-warning"></i>
                <span>For security, this password is stored as a bcrypt hash and cannot be viewed again after refreshing this page. The teacher will be forced to set a new personal password on first sign-in.</span>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const copyText = (text, btn) => {
            navigator.clipboard?.writeText(text).then(() => {
                if (!btn) return;
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Copied';
                setTimeout(() => { btn.innerHTML = orig; }, 1800);
            });
        };
        document.querySelectorAll('[data-copy-target]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const el = document.getElementById(btn.dataset.copyTarget);
                if (el) copyText(el.value, btn);
            });
        });
        document.getElementById('copyAllCredsBtn')?.addEventListener('click', function () {
            const msg = [
                'EduStaff Teacher Portal Login',
                'URL: ' + <?= json_encode($portalLoginUrl) ?>,
                'Username: ' + document.getElementById('credUsername').value,
                'Temporary Password: ' + document.getElementById('credTempPassword').value,
                'Note: You will be prompted to set a new password on first sign-in.'
            ].join('\n');
            copyText(msg, this);
        });
    });
    </script>
<?php endif; ?>

<div class="row g-4">
    <!-- Teacher Information -->
    <div class="col-md-8">
        <!-- Personal Information -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person"></i> Personal Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Full Name</label>
                        <p class="mb-0 fw-bold"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Email</label>
                        <p class="mb-0"><a href="mailto:<?= htmlspecialchars($teacher['email']) ?>"><?= htmlspecialchars($teacher['email']) ?></a></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Phone</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['phone'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">National ID</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['national_id'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Date of Birth</label>
                        <p class="mb-0"><?= $teacher['date_of_birth'] ? date('F d, Y', strtotime($teacher['date_of_birth'])) : 'N/A' ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Gender</label>
                        <p class="mb-0"><?= htmlspecialchars(ucwords($teacher['gender'] ?: 'N/A')) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-briefcase"></i> Professional Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Qualification</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['qualification'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Specialization</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['specialization'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Teaching Level</label>
                        <p class="mb-0">
                            <span class="badge bg-info">
                                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['teaching_level']))) ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Experience</label>
                        <p class="mb-0"><?= $teacher['experience_years'] ?> years</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Hire Date</label>
                        <p class="mb-0"><?= date('F d, Y', strtotime($teacher['hire_date'])) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Employment Status</label>
                        <p class="mb-0">
                            <span class="badge bg-<?= 
                                $teacher['employment_status'] === 'active' ? 'success' : 
                                ($teacher['employment_status'] === 'on_leave' ? 'warning' : 'secondary') 
                            ?>">
                                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['employment_status']))) ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Contact Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="text-muted small">Address</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['address'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">City</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['city'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">County</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['county'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Emergency Contact</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['emergency_contact_name'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Emergency Phone</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['emergency_contact_phone'] ?: 'N/A') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($teacher['notes']): ?>
        <!-- Notes -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-sticky"></i> Additional Notes</h5>
            </div>
            <div class="card-body">
                <p class="mb-0"><?= nl2br(htmlspecialchars($teacher['notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Current Deployment -->
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-geo-alt-fill"></i> Current Deployment</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($teacher['school_name'])): ?>
                    <h6 class="mb-2"><?= htmlspecialchars($teacher['school_name']) ?></h6>
                    <p class="text-muted mb-2">
                        <small>
                            <i class="bi bi-geo"></i> <?= htmlspecialchars($teacher['county']) ?><br>
                            <i class="bi bi-briefcase"></i> <?= htmlspecialchars($teacher['position']) ?><br>
                            <i class="bi bi-calendar"></i> Since <?= date('M Y', strtotime($teacher['deployment_date'])) ?>
                        </small>
                    </p>
                    <span class="badge bg-success">Active</span>
                <?php else: ?>
                    <p class="text-muted">No active deployment</p>
                    <a href="/teacher-management-system/public/deployments/create?teacher_id=<?= $teacher['id'] ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus"></i> Create Deployment
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Teacher Portal Account -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-shield-lock"></i> Portal Account</h5>
                <?php if (!empty($teacher['portal_username'])): ?>
                    <span class="status-pill <?= !empty($teacher['must_change_password']) ? 'status-pill-warning' : 'status-pill-success' ?>">
                        <?= !empty($teacher['must_change_password']) ? 'Temp Password' : 'Active' ?>
                    </span>
                <?php else: ?>
                    <span class="status-pill status-pill-neutral">No Login</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!empty($teacher['portal_username'])): ?>
                    <div class="small mb-3">
                        <div class="text-muted fw-semibold">Username</div>
                        <div class="mt-1"><span class="code-tag"><?= htmlspecialchars($teacher['portal_username']) ?></span></div>
                        <?php if (!empty($teacher['must_change_password'])): ?>
                            <div class="text-warning small mt-2">
                                <i class="bi bi-hourglass-split me-1"></i>Awaiting teacher's first login &amp; password change.
                            </div>
                        <?php endif; ?>
                    </div>
                    <form method="POST" action="/teacher-management-system/public/teachers/<?= (int)$teacher['id'] ?>/reset-password" onsubmit="return confirmDelete('Generate a new temporary password for this teacher? Their current password will stop working immediately.');">
                        <button type="submit" class="btn btn-white btn-sm w-100">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset Temp Password
                        </button>
                    </form>
                <?php else:
                    $suggestedUsername = trim(
                        preg_replace('/[^a-z0-9]+/', '', strtolower($teacher['first_name'] ?? '')) . '.' .
                        preg_replace('/[^a-z0-9]+/', '', strtolower($teacher['last_name'] ?? '')),
                        '.'
                    );
                ?>
                    <p class="small text-muted mb-3">This teacher does not have a self-service portal login account yet.</p>
                    <form method="POST" action="/teacher-management-system/public/teachers/<?= (int)$teacher['id'] ?>/create-account">
                        <div class="mb-2">
                            <label for="createAccUsername" class="form-label small fw-semibold mb-1">Login Username</label>
                            <input type="text"
                                   id="createAccUsername"
                                   name="portal_username"
                                   class="form-control form-control-sm font-monospace"
                                   required
                                   pattern="[A-Za-z0-9._\-]{3,50}"
                                   maxlength="50"
                                   value="<?= htmlspecialchars($suggestedUsername) ?>"
                                   placeholder="e.g. grace.wanjiku">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-key me-1"></i> Create Portal Account
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/teacher-management-system/public/deployments/create?teacher_id=<?= $teacher['id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-geo-alt"></i> New Deployment
                    </a>
                    <a href="/teacher-management-system/public/promotions/create?teacher_id=<?= (int)$teacher['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-arrow-up-circle"></i> Nominate for Promotion
                    </a>
                    <a href="/teacher-management-system/public/performance/create?teacher_id=<?= (int)$teacher['id'] ?>" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-clipboard-check"></i> Add Evaluation
                    </a>
                    <a href="/teacher-management-system/public/attendance/teacher/<?= (int)$teacher['id'] ?>" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-calendar-check"></i> Attendance History
                    </a>
                </div>
            </div>
        </div>

        <?php if (!empty($promotionEligibility)): ?>
        <!-- Promotion Readiness Summary -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-award"></i> Career Grade</h5>
                <span class="soft-chip soft-chip-primary"><?= htmlspecialchars($promotionEligibility['current_grade_code']) ?></span>
            </div>
            <div class="card-body">
                <div class="small text-muted mb-1"><?= htmlspecialchars($promotionEligibility['current_grade_label']) ?></div>
                <div class="d-flex justify-content-between align-items-baseline mb-1 mt-2">
                    <span class="small fw-semibold">Promotion Readiness</span>
                    <span class="fw-bold tabular-nums"><?= number_format((float)$promotionEligibility['score'], 0) ?>/100</span>
                </div>
                <div class="capacity-track mb-2" style="height: 6px;">
                    <div class="capacity-fill" style="width: <?= min(100, (int)round($promotionEligibility['score'])) ?>%; background: <?= $promotionEligibility['score'] >= 75 ? '#059669' : ($promotionEligibility['score'] >= 55 ? '#d97706' : '#64748b') ?>;"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="status-pill <?= $promotionEligibility['tier'] === 'ready' ? 'status-pill-success' : ($promotionEligibility['tier'] === 'promising' ? 'status-pill-warning' : 'status-pill-neutral') ?>">
                        <?= htmlspecialchars($promotionEligibility['tier_label']) ?>
                    </span>
                    <?php if (!empty($promotionEligibility['next_grade_code'])): ?>
                        <span class="text-muted">Next: <strong><?= htmlspecialchars($promotionEligibility['next_grade_code']) ?></strong></span>
                    <?php endif; ?>
                </div>
                <?php if (!empty($teacherPromotions)): ?>
                    <div class="mt-3 pt-2 border-top">
                        <div class="small text-muted fw-semibold mb-1">Recent Promotions</div>
                        <?php foreach (array_slice($teacherPromotions, 0, 2) as $tp): ?>
                            <a href="/teacher-management-system/public/promotions/<?= (int)$tp['id'] ?>" class="d-flex justify-content-between small text-decoration-none py-1">
                                <span class="text-dark"><?= htmlspecialchars($tp['promotion_code']) ?></span>
                                <span class="text-muted"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $tp['status']))) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Deployment History -->
<?php if (!empty($deployments)): ?>
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Deployment History</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>School</th>
                        <th>Position</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($deployments as $deployment): ?>
                        <tr>
                            <td><?= htmlspecialchars($deployment['school_name']) ?></td>
                            <td><?= htmlspecialchars($deployment['position']) ?></td>
                            <td><?= date('M d, Y', strtotime($deployment['deployment_date'])) ?></td>
                            <td><?= $deployment['end_date'] ? date('M d, Y', strtotime($deployment['end_date'])) : 'Present' ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    $deployment['deployment_status'] === 'active' ? 'success' : 
                                    ($deployment['deployment_status'] === 'pending' ? 'warning' : 'secondary') 
                                ?>">
                                    <?= htmlspecialchars(ucwords($deployment['deployment_status'])) ?>
                                </span>
                            </td>
                            <td>
                                <a href="/teacher-management-system/public/deployments/<?= $deployment['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
