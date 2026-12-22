<?php
$basePath = '/teacher-management-system/public';
$statusClass = static fn(string $s): string => match ($s) {
    'active', 'completed' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'cancelled' => 'status-pill-danger',
    default => 'status-pill-neutral',
};
?>

<?php require __DIR__ . '/_preview_bar.php'; ?>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">My Posting &amp; Deployment History</h1>
        <p class="dash-subtitle">Official duty station summary, printable posting confirmation, and service history.</p>
    </div>
    <?php if ($currentDeployment): ?>
        <div class="dash-actions">
            <button type="button" class="btn btn-primary" onclick="window.print();">
                <i class="bi bi-printer me-1"></i> Print Posting Letter
            </button>
        </div>
    <?php endif; ?>
</div>

<?php if ($currentDeployment && $teacher): ?>
    <div class="panel-card mb-4 fade-in-up">
        <div class="panel-card-header" style="background: var(--tms-surface-muted);">
            <div class="d-flex align-items-center gap-3">
                <span class="sidebar-brand-mark" style="width: 40px; height: 40px;">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                <div>
                    <h2 class="panel-card-title">Official Deployment Letter Summary</h2>
                    <p class="panel-card-subtitle">
                        Order No.: <strong><?= htmlspecialchars($currentDeployment['deployment_order_number'] ?: 'Pending Assignment') ?></strong>
                        &middot; Issued <?= !empty($currentDeployment['approval_date']) ? date('F j, Y', strtotime($currentDeployment['approval_date'])) : date('F j, Y', strtotime($currentDeployment['deployment_date'])) ?>
                    </p>
                </div>
            </div>
            <span class="status-pill status-pill-success">Active Posting</span>
        </div>
        <div class="panel-card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <h3 class="small text-uppercase fw-bold text-muted mb-3" style="letter-spacing: 0.06em;">Educator Details</h3>
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between"><span class="text-muted">Full Name</span><strong class="text-dark"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Teacher Number</span><span class="code-tag"><?= htmlspecialchars($teacher['teacher_number']) ?></span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Teaching Level</span><strong class="text-dark"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['teaching_level']))) ?></strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Specialization</span><strong class="text-dark"><?= htmlspecialchars($teacher['specialization'] ?: '—') ?></strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Current Tenure</span><strong class="text-dark"><?= htmlspecialchars($tenure ?? '—') ?></strong></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h3 class="small text-uppercase fw-bold text-muted mb-3" style="letter-spacing: 0.06em;">Duty Station</h3>
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between"><span class="text-muted">Institution</span><strong class="text-dark"><?= htmlspecialchars($currentDeployment['school_name']) ?></strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">School Code</span><span class="code-tag"><?= htmlspecialchars($currentDeployment['school_code']) ?></span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">County / Location</span><strong class="text-dark"><?= htmlspecialchars($currentDeployment['county']) ?><?= !empty($currentDeployment['sub_county']) ? ', ' . htmlspecialchars($currentDeployment['sub_county']) : '' ?></strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Position &amp; Subject</span><strong class="text-dark"><?= htmlspecialchars($currentDeployment['position']) ?><?= !empty($currentDeployment['subject']) ? ' (' . htmlspecialchars($currentDeployment['subject']) . ')' : '' ?></strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Principal</span><strong class="text-dark"><?= htmlspecialchars($currentDeployment['principal_name'] ?: '—') ?></strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="panel-card mb-4 fade-in-up">
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-building-add"></i></div>
            <p class="empty-state-title">No active posting letter available</p>
            <p class="empty-state-desc mb-0">Once an administrator deploys you to a school, your official printable letter will appear here.</p>
        </div>
    </div>
<?php endif; ?>

<div class="panel-card fade-in-up">
    <div class="panel-card-header">
        <div>
            <h2 class="panel-card-title">Career Posting Timeline</h2>
            <p class="panel-card-subtitle"><?= count($deployments) ?> deployment record<?= count($deployments) !== 1 ? 's' : '' ?> on file</p>
        </div>
    </div>
    <?php if (empty($deployments)): ?>
        <div class="empty-state py-4">
            <p class="empty-state-title mb-1">No deployment history recorded</p>
            <p class="empty-state-desc mb-0">All current and past school postings will be listed chronologically.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Position &amp; Subject</th>
                        <th>Period</th>
                        <th>Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($deployments as $dep): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark"><?= htmlspecialchars($dep['school_name']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($dep['county']) ?> &middot; <span class="code-tag"><?= htmlspecialchars($dep['school_code']) ?></span></div>
                            </td>
                            <td>
                                <div class="fw-medium text-dark"><?= htmlspecialchars($dep['position']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($dep['subject'] ?: 'General') ?></div>
                            </td>
                            <td class="small tabular-nums">
                                <?= date('M j, Y', strtotime($dep['deployment_date'])) ?>
                                <span class="text-muted">→</span>
                                <?= !empty($dep['end_date']) ? date('M j, Y', strtotime($dep['end_date'])) : 'Present' ?>
                            </td>
                            <td><span class="soft-chip soft-chip-primary"><?= htmlspecialchars(ucfirst($dep['deployment_type'])) ?></span></td>
                            <td><span class="status-pill <?= $statusClass($dep['deployment_status']) ?>"><?= htmlspecialchars(ucfirst($dep['deployment_status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
