<?php
$basePath = '/teacher-management-system/public';

$statusClass = static fn(string $s): string => match ($s) {
    'approved', 'active' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'rejected', 'cancelled', 'withdrawn' => 'status-pill-danger',
    default => 'status-pill-neutral',
};
$priorityClass = static fn(string $p): string => match ($p) {
    'urgent' => 'soft-chip-warning',
    'high' => 'soft-chip-indigo',
    'medium' => 'soft-chip-primary',
    default => '',
};

$leaveStatusCounts = [
    'pending' => (int)($leaveBreakdown['pending'] ?? 0),
    'approved' => (int)($leaveBreakdown['approved'] ?? 0),
    'rejected' => (int)($leaveBreakdown['rejected'] ?? 0),
];
$transferStatusCounts = [
    'pending' => (int)($transferBreakdown['pending'] ?? 0),
    'approved' => (int)($transferBreakdown['approved'] ?? 0),
    'rejected' => (int)($transferBreakdown['rejected'] ?? 0),
];

$pendingLeaves = $leaveStatusCounts['pending'];
$pendingTransfers = $transferStatusCounts['pending'];
$pendingDeployments = (int)($stats['pending_deployments'] ?? 0);
$totalPending = $pendingLeaves + $pendingTransfers + $pendingDeployments;

$buildFilterUrl = static function (string $status) use ($basePath): string {
    return $status === '' ? "{$basePath}/requests" : "{$basePath}/requests?status=" . urlencode($status);
};
?>

<!-- Page Header -->
<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Requests &amp; Approvals</h1>
        <p class="dash-subtitle">
            Review teacher leave applications, transfer requests, and pending deployment orders
            <?= $totalPending > 0 ? "— <strong>{$totalPending}</strong> item(s) awaiting your action" : '— all queues are clear' ?>
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/deployments" class="btn btn-white">
            <i class="bi bi-geo-alt me-1"></i> Deployment Orders
        </a>
    </div>
</div>

<!-- Summary KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Pending Leave</div>
                    <div class="kpi-value"><?= number_format($pendingLeaves) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $pendingLeaves > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>">
                    <i class="bi <?= $pendingLeaves > 0 ? 'bi-hourglass-split' : 'bi-check2-all' ?>"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span><strong class="text-dark"><?= number_format($leaveStatusCounts['approved']) ?></strong> approved to date</span>
                <span class="soft-chip soft-chip-info tabular-nums"><?= number_format($leaveStatusCounts['rejected']) ?> rejected</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Pending Transfers</div>
                    <div class="kpi-value"><?= number_format($pendingTransfers) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $pendingTransfers > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>">
                    <i class="bi <?= $pendingTransfers > 0 ? 'bi-hourglass-split' : 'bi-check2-all' ?>"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span><strong class="text-dark"><?= number_format($transferStatusCounts['approved']) ?></strong> approved to date</span>
                <span class="soft-chip soft-chip-info tabular-nums"><?= number_format($transferStatusCounts['rejected']) ?> rejected</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Pending Deployments</div>
                    <div class="kpi-value"><?= number_format($pendingDeployments) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $pendingDeployments > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>">
                    <i class="bi <?= $pendingDeployments > 0 ? 'bi-hourglass-split' : 'bi-check2-all' ?>"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>Orders awaiting activation</span>
                <a href="<?= $basePath ?>/deployments" class="fw-semibold">Open queue <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Total Awaiting</div>
                    <div class="kpi-value"><?= number_format($totalPending) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $totalPending > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>">
                    <i class="bi <?= $totalPending > 0 ? 'bi-clipboard2-pulse' : 'bi-check2-all' ?>"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>Across all HR queues</span>
                <span class="status-pill <?= $totalPending > 0 ? 'status-pill-warning' : 'status-pill-success' ?>">
                    <?= $totalPending > 0 ? 'Action needed' : 'Clear' ?>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Status Filter Toolbar -->
<div class="panel-card mb-4 fade-in-up">
    <div class="panel-card-body py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="small fw-semibold text-muted">Queue view:</span>
            <a href="<?= $buildFilterUrl('pending') ?>"
               class="btn btn-sm <?= $statusFilter === 'pending' ? 'btn-primary' : 'btn-white' ?>">
                Pending <span class="tabular-nums ms-1"><?= $pendingLeaves + $pendingTransfers ?></span>
            </a>
            <a href="<?= $buildFilterUrl('approved') ?>"
               class="btn btn-sm <?= $statusFilter === 'approved' ? 'btn-primary' : 'btn-white' ?>">
                Approved <span class="tabular-nums ms-1"><?= $leaveStatusCounts['approved'] + $transferStatusCounts['approved'] ?></span>
            </a>
            <a href="<?= $buildFilterUrl('rejected') ?>"
               class="btn btn-sm <?= $statusFilter === 'rejected' ? 'btn-primary' : 'btn-white' ?>">
                Rejected <span class="tabular-nums ms-1"><?= $leaveStatusCounts['rejected'] + $transferStatusCounts['rejected'] ?></span>
            </a>
            <a href="<?= $buildFilterUrl('') ?>"
               class="btn btn-sm <?= $statusFilter === '' ? 'btn-primary' : 'btn-white' ?>">
                All records
            </a>
        </div>
        <form method="GET" action="<?= $basePath ?>/requests" class="d-flex align-items-center gap-2">
            <?php if ($statusFilter !== ''): ?>
                <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
            <?php endif; ?>
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted" style="left: 0.75rem; font-size: 0.85rem;"></i>
                <input type="text"
                       name="search"
                       class="form-control form-control-sm ps-4"
                       style="padding-left: 2.15rem !important;"
                       placeholder="Teacher name or number..."
                       value="<?= htmlspecialchars($searchFilter) ?>">
            </div>
            <button type="submit" class="btn btn-sm btn-primary" title="Search queues">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>
</div>

<div class="row g-3 g-xl-4">
    <!-- Leave Applications -->
    <div class="col-xl-6 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Leave Applications</h2>
                    <p class="panel-card-subtitle">
                        <?= count($leaves) ?> record<?= count($leaves) !== 1 ? 's' : '' ?>
                        <?= $statusFilter !== '' ? 'shown for "' . htmlspecialchars($statusFilter) . '"' : 'across all statuses' ?>
                    </p>
                </div>
                <span class="small text-muted"><i class="bi bi-calendar2-week me-1"></i><?= date('Y') ?></span>
            </div>
            <?php if (empty($leaves)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-calendar2-check"></i></div>
                    <p class="empty-state-title">No leave applications in this view</p>
                    <p class="empty-state-desc mb-0">
                        <?= $statusFilter === 'pending'
                            ? 'Teachers have no leave requests awaiting review.'
                            : 'Adjust the queue filter to see other records.' ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Leave Details</th>
                                <th>Status</th>
                                <th class="text-end">Decision</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leaves as $lv): ?>
                                <tr>
                                    <td>
                                        <a href="<?= $basePath ?>/teachers/<?= (int)$lv['teacher_id'] ?>" class="fw-semibold text-dark d-block">
                                            <?= htmlspecialchars($lv['teacher_name']) ?>
                                        </a>
                                        <span class="code-tag"><?= htmlspecialchars($lv['teacher_number'] ?? '') ?></span>
                                    </td>
                                    <td>
                                        <div class="small fw-medium text-dark"><?= htmlspecialchars(ucfirst($lv['leave_type'])) ?> Leave</div>
                                        <div class="small text-muted tabular-nums">
                                            <?= date('M j, Y', strtotime($lv['start_date'])) ?> &rarr; <?= date('M j, Y', strtotime($lv['end_date'])) ?>
                                            <span class="soft-chip ms-1 tabular-nums"><?= (int)$lv['days_count'] ?> d</span>
                                        </div>
                                        <div class="small text-muted mt-1" style="max-width: 260px;">
                                            <?= htmlspecialchars($lv['reason'] ?: '—') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-pill <?= $statusClass($lv['status']) ?>"><?= htmlspecialchars(ucfirst($lv['status'])) ?></span>
                                        <?php if (!empty($lv['approver_name'])): ?>
                                            <div class="small text-muted mt-1">by <?= htmlspecialchars($lv['approver_name']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($lv['status'] === 'pending'): ?>
                                            <form method="POST" action="<?= $basePath ?>/requests/leave/<?= (int)$lv['id'] ?>/decision">
                                                <input type="hidden" name="decision" value="approved">
                                                <input type="hidden" name="return_status" value="pending">
                                                <button type="submit" class="btn btn-sm btn-primary"
                                                        onclick="return confirm('Approve this leave application?');">
                                                    <i class="bi bi-check2"></i> Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="<?= $basePath ?>/requests/leave/<?= (int)$lv['id'] ?>/decision" class="mt-1">
                                                <input type="hidden" name="decision" value="rejected">
                                                <input type="hidden" name="return_status" value="pending">
                                                <button type="submit" class="btn btn-sm btn-white text-danger"
                                                        onclick="return confirm('Reject this leave application?');">
                                                    <i class="bi bi-x"></i> Reject
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="small text-muted tabular-nums">
                                                <?= !empty($lv['approval_date']) ? date('M j, Y', strtotime($lv['approval_date'])) : '—' ?>
                                            </span>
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

    <!-- Transfer Requests -->
    <div class="col-xl-6 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Transfer Requests</h2>
                    <p class="panel-card-subtitle">
                        <?= count($transfers) ?> request<?= count($transfers) !== 1 ? 's' : '' ?>
                        <?= $statusFilter !== '' ? 'shown for "' . htmlspecialchars($statusFilter) . '"' : 'across all statuses' ?>
                    </p>
                </div>
                <span class="small text-muted"><i class="bi bi-arrow-left-right me-1"></i>Posting moves</span>
            </div>
            <?php if (empty($transfers)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-arrow-left-right"></i></div>
                    <p class="empty-state-title">No transfer requests in this view</p>
                    <p class="empty-state-desc mb-0">
                        <?= $statusFilter === 'pending'
                            ? 'Teachers have no transfer requests awaiting review.'
                            : 'Adjust the queue filter to see other records.' ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Teacher &amp; Route</th>
                                <th>Justification</th>
                                <th>Status</th>
                                <th class="text-end">Decision</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transfers as $tr): ?>
                                <tr>
                                    <td>
                                        <a href="<?= $basePath ?>/teachers/<?= (int)$tr['teacher_id'] ?>" class="fw-semibold text-dark d-block">
                                            <?= htmlspecialchars($tr['teacher_name']) ?>
                                        </a>
                                        <span class="code-tag"><?= htmlspecialchars($tr['teacher_number'] ?? '') ?></span>
                                        <div class="small text-muted mt-1">
                                            <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($tr['current_school_name']) ?>
                                            &rarr; <strong class="text-dark"><?= htmlspecialchars($tr['requested_school_name']) ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="soft-chip <?= $priorityClass($tr['priority']) ?>"><?= htmlspecialchars(ucfirst($tr['priority'])) ?></span>
                                        <div class="small text-muted mt-1" style="max-width: 260px;">
                                            <?= htmlspecialchars($tr['reason'] ?: '—') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-pill <?= $statusClass($tr['status']) ?>"><?= htmlspecialchars(ucfirst($tr['status'])) ?></span>
                                        <?php if (!empty($tr['reviewer_name'])): ?>
                                            <div class="small text-muted mt-1">by <?= htmlspecialchars($tr['reviewer_name']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($tr['review_comments'])): ?>
                                            <div class="small text-muted mt-1" style="max-width: 200px;">
                                                <?= htmlspecialchars($tr['review_comments']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($tr['status'] === 'pending'): ?>
                                            <form method="POST" action="<?= $basePath ?>/requests/transfer/<?= (int)$tr['id'] ?>/decision">
                                                <input type="hidden" name="decision" value="approved">
                                                <input type="hidden" name="return_status" value="pending">
                                                <button type="submit" class="btn btn-sm btn-primary"
                                                        onclick="return confirm('Approve this transfer and move the posting to <?= htmlspecialchars($tr['requested_school_name']) ?>?');">
                                                    <i class="bi bi-check2"></i> Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="<?= $basePath ?>/requests/transfer/<?= (int)$tr['id'] ?>/decision" class="mt-1">
                                                <input type="hidden" name="decision" value="rejected">
                                                <input type="hidden" name="return_status" value="pending">
                                                <input type="text" name="review_comments" class="form-control form-control-sm mb-1"
                                                       placeholder="Optional reviewer note...">
                                                <button type="submit" class="btn btn-sm btn-white text-danger"
                                                        onclick="return confirm('Reject this transfer request?');">
                                                    <i class="bi bi-x"></i> Reject
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="small text-muted tabular-nums">
                                                <?= !empty($tr['review_date']) ? date('M j, Y', strtotime($tr['review_date'])) : '—' ?>
                                            </span>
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
