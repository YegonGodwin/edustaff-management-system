<?php
$basePath = '/teacher-management-system/public';
$hasTeacher = !empty($teacher);
$statusClass = static fn(string $s): string => match ($s) {
    'approved' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'rejected' => 'status-pill-danger',
    default => 'status-pill-neutral',
};
$priorityClass = static fn(string $p): string => match ($p) {
    'urgent' => 'soft-chip-warning',
    'high' => 'soft-chip-indigo',
    'medium' => 'soft-chip-primary',
    default => '',
};
?>

<?php require __DIR__ . '/_preview_bar.php'; ?>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Transfer Requests</h1>
        <p class="dash-subtitle">Apply for redeployment to another active school and monitor administrative review notes.</p>
    </div>
</div>

<div class="row g-3 g-xl-4">
    <!-- New Transfer Form -->
    <div class="col-lg-4 fade-in-up">
        <div class="panel-card">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Request a Transfer</h2>
                    <p class="panel-card-subtitle">Submit destination school &amp; justification</p>
                </div>
            </div>
            <div class="panel-card-body">
                <?php if (!$hasTeacher): ?>
                    <div class="empty-state py-3">
                        <p class="empty-state-title">No teacher linked</p>
                        <p class="empty-state-desc mb-0">Register or link a teacher profile to request transfers.</p>
                    </div>
                <?php elseif (!$currentDeployment): ?>
                    <div class="empty-state py-3">
                        <div class="empty-state-icon"><i class="bi bi-geo-alt"></i></div>
                        <p class="empty-state-title">Active posting required</p>
                        <p class="empty-state-desc mb-0">You need an active school deployment before you can apply for a transfer.</p>
                    </div>
                <?php else: ?>
                    <div class="p-3 rounded-3 mb-3" style="background: var(--tms-surface-muted); border: 1px solid var(--tms-border-subtle);">
                        <div class="small text-muted fw-semibold">Current Duty Station</div>
                        <div class="fw-bold text-dark mt-1"><?= htmlspecialchars($currentDeployment['school_name']) ?></div>
                        <div class="small text-muted"><?= htmlspecialchars($currentDeployment['county']) ?> County</div>
                    </div>

                    <form method="POST" action="<?= $basePath ?>/teacher/transfers/store">
                        <input type="hidden" name="return_to" value="<?= $basePath ?>/teacher/transfers">
                        <div class="mb-3">
                            <label for="requestedSchool" class="form-label small fw-semibold">Destination School <span class="text-danger">*</span></label>
                            <select id="requestedSchool" name="requested_school_id" class="form-select" required>
                                <option value="">Select destination school...</option>
                                <?php foreach ($schools as $sch):
                                    if ((int)$sch['id'] === (int)$currentDeployment['school_id']) continue;
                                ?>
                                    <option value="<?= (int)$sch['id'] ?>">
                                        <?= htmlspecialchars($sch['school_name'] . ' — ' . $sch['county']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="transferPriority" class="form-label small fw-semibold">Priority Level</label>
                            <select id="transferPriority" name="priority" class="form-select">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent (Medical / Security)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="transferReason" class="form-label small fw-semibold">Reason / Justification <span class="text-danger">*</span></label>
                            <textarea id="transferReason" name="reason" class="form-control" rows="4" required placeholder="Explain why you are requesting this transfer..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i> Submit Transfer Request
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="col-lg-8 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">My Transfer History</h2>
                    <p class="panel-card-subtitle"><?= count($transfers) ?> request<?= count($transfers) !== 1 ? 's' : '' ?> submitted</p>
                </div>
            </div>
            <?php if (empty($transfers)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-arrow-left-right"></i></div>
                    <p class="empty-state-title">No transfer requests yet</p>
                    <p class="empty-state-desc mb-0">When you request a move to another school, you can track approvals and reviewer comments here.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Route</th>
                                <th>Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Review Notes</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transfers as $tr): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($tr['requested_school_name']) ?></div>
                                        <div class="small text-muted">From: <?= htmlspecialchars($tr['current_school_name']) ?></div>
                                    </td>
                                    <td class="small text-muted tabular-nums"><?= date('M j, Y', strtotime($tr['request_date'])) ?></td>
                                    <td><span class="soft-chip <?= $priorityClass($tr['priority']) ?>"><?= htmlspecialchars(ucfirst($tr['priority'])) ?></span></td>
                                    <td><span class="status-pill <?= $statusClass($tr['status']) ?>"><?= htmlspecialchars(ucfirst($tr['status'])) ?></span></td>
                                    <td class="small text-muted" style="max-width: 210px;">
                                        <?= !empty($tr['review_comments']) ? htmlspecialchars($tr['review_comments']) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($tr['status'] === 'pending'): ?>
                                            <form method="POST" action="<?= $basePath ?>/teacher/transfers/<?= (int)$tr['id'] ?>/withdraw" onsubmit="return confirmDelete('Withdraw this pending transfer request?');">
                                                <button type="submit" class="btn btn-white btn-sm text-danger">Withdraw</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="small text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
