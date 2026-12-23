<?php
$basePath = '/teacher-management-system/public';
$hasTeacher = !empty($teacher);
$firstName = $hasTeacher ? $teacher['first_name'] : (explode(' ', trim($_SESSION['full_name'] ?? 'Educator'))[0] ?: 'Educator');
$fullName = $hasTeacher ? trim($teacher['first_name'] . ' ' . $teacher['last_name']) : 'Educator Profile';
$initials = '';
if ($hasTeacher) {
    $initials = strtoupper(mb_substr($teacher['first_name'], 0, 1) . mb_substr($teacher['last_name'], 0, 1));
} else {
    $initials = 'EP';
}

$statusClass = static fn(string $s): string => match ($s) {
    'active', 'approved', 'completed' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'rejected', 'cancelled', 'terminated', 'retired' => 'status-pill-danger',
    'withdrawn', 'on_leave' => 'status-pill-neutral',
    default => 'status-pill-info',
};

$priorityClass = static fn(string $p): string => match ($p) {
    'urgent' => 'soft-chip-warning',
    'high' => 'soft-chip-indigo',
    'medium' => 'soft-chip-primary',
    default => '',
};

$returnUrl = $basePath . '/teacher/dashboard';
?>

<?php require __DIR__ . '/_preview_bar.php'; ?>

<!-- Teacher Identity Hero -->
<div class="teacher-hero mb-4 fade-in-up">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <div class="teacher-hero-avatar"><?= htmlspecialchars($initials) ?></div>
        <div class="min-w-0">
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <?php if ($hasTeacher): ?>
                    <span class="teacher-hero-tag"><?= htmlspecialchars($teacher['teacher_number']) ?></span>
                    <span class="teacher-hero-tag">
                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['teaching_level']))) ?>
                    </span>
                    <span class="badge" style="background: rgba(16,185,129,0.22); color: #86efac; font-size: 0.7rem;">
                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['employment_status']))) ?>
                    </span>
                <?php else: ?>
                    <span class="teacher-hero-tag">Self-Service Portal</span>
                <?php endif; ?>
            </div>
            <h1 class="teacher-hero-title"><?= htmlspecialchars($greeting) ?>, <?= htmlspecialchars($firstName) ?></h1>
            <p class="teacher-hero-sub mb-0">
                <?php if ($currentDeployment): ?>
                    <i class="bi bi-building me-1"></i><?= htmlspecialchars($currentDeployment['position']) ?> at
                    <strong><?= htmlspecialchars($currentDeployment['school_name']) ?></strong>
                    (<?= htmlspecialchars($currentDeployment['county']) ?>)
                    <?php if (!empty($tenure)): ?>
                        &middot; <?= htmlspecialchars($tenure) ?> in posting
                    <?php endif; ?>
                <?php elseif ($hasTeacher): ?>
                    <?= !empty($teacher['specialization']) ? htmlspecialchars($teacher['specialization']) . ' Specialist' : 'Educator' ?>
                    &middot; Awaiting active school assignment
                <?php else: ?>
                    Your personal workspace for postings, leave requests, transfers, and performance growth.
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <?php if ($hasTeacher): ?>
            <button type="button" class="btn btn-light btn-sm px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#applyLeaveModal">
                <i class="bi bi-calendar-plus me-1"></i> Apply for Leave
            </button>
            <button type="button"
                    class="btn btn-primary btn-sm px-3 py-2 fw-semibold"
                    <?= !$currentDeployment ? 'disabled title="Requires an active school posting"' : 'data-bs-toggle="modal" data-bs-target="#requestTransferModal"' ?>>
                <i class="bi bi-arrow-left-right me-1"></i> Request Transfer
            </button>
        <?php else: ?>
            <a href="<?= $basePath ?>/teachers/create" class="btn btn-primary btn-sm px-3 py-2">
                <i class="bi bi-person-plus me-1"></i> Register Teacher
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- 4 Teacher KPI Cards -->
<div class="row g-3 g-xl-4 mb-4">
    <!-- Annual Leave Balance -->
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Annual Leave Balance</div>
                    <div class="kpi-value"><?= (int)$leaveSummary['annual_remaining'] ?><span class="fs-6 fw-semibold text-muted ms-1">days</span></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-primary"><i class="bi bi-calendar2-check-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= (int)$leaveSummary['annual_used'] ?> of <?= (int)$leaveSummary['entitlement'] ?> used</span>
                <div class="d-flex align-items-center gap-2">
                    <div class="kpi-progress">
                        <div class="kpi-progress-bar" style="width: <?= (int)$leaveSummary['used_pct'] ?>%; background: #2563eb;"></div>
                    </div>
                    <span class="fw-bold text-dark tabular-nums"><?= (int)$leaveSummary['used_pct'] ?>%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Posting -->
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div class="min-w-0">
                    <div class="kpi-label">Current Posting</div>
                    <div class="kpi-value" style="font-size: <?= $currentDeployment ? '1.22rem' : '1.45rem' ?>; line-height: 1.25;">
                        <?= $currentDeployment ? htmlspecialchars($currentDeployment['school_name']) : 'Unassigned' ?>
                    </div>
                </div>
                <span class="kpi-icon-tile kpi-icon-success"><i class="bi bi-building-check"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= $currentDeployment ? htmlspecialchars($currentDeployment['county'] . ' County') : 'Pending placement order' ?></span>
                <a href="<?= $basePath ?>/teacher/deployment" class="fw-semibold">Details <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Performance Rating -->
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Performance Rating</div>
                    <div class="kpi-value">
                        <?= $latestEval ? number_format((float)$latestEval['overall_rating'], 2) : '—' ?>
                        <?php if ($latestEval): ?>
                            <span class="fs-6 fw-semibold text-muted">/ 5.0</span>
                        <?php endif; ?>
                    </div>
                </div>
                <span class="kpi-icon-tile kpi-icon-info"><i class="bi bi-award-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <?php if ($latestEval): ?>
                    <span>Last review: <?= date('M Y', strtotime($latestEval['evaluation_date'])) ?></span>
                    <?php if ($previousEval):
                        $delta = round((float)$latestEval['overall_rating'] - (float)$previousEval['overall_rating'], 2);
                    ?>
                        <span class="status-pill <?= $delta >= 0 ? 'status-pill-success' : 'status-pill-warning' ?>">
                            <?= $delta >= 0 ? '+' : '' ?><?= number_format($delta, 2) ?>
                        </span>
                    <?php endif; ?>
                <?php else: ?>
                    <span>No evaluation recorded</span>
                    <a href="<?= $basePath ?>/teacher/evaluations" class="fw-semibold">View <i class="bi bi-arrow-right"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Open Requests -->
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Open Requests</div>
                    <div class="kpi-value"><?= number_format($openRequestsCount) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $openRequestsCount > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>">
                    <i class="bi <?= $openRequestsCount > 0 ? 'bi-hourglass-split' : 'bi-check2-circle' ?>"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>
                    <?= (int)$leaveSummary['pending_count'] ?> leave &middot; <?= (int)$pendingTransfers ?> transfer
                </span>
                <a href="<?= $basePath ?>/teacher/leave" class="fw-semibold">Track <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Main Workspace Grid -->
<div class="row g-3 g-xl-4 mb-4">
    <!-- Left Column: Current Posting + Requests Tracker -->
    <div class="col-xl-7 d-flex flex-column gap-4">
        <!-- Current Posting Card -->
        <div class="panel-card fade-in-up">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Current School Assignment</h2>
                    <p class="panel-card-subtitle">Official deployment order and duty station details</p>
                </div>
                <?php if ($currentDeployment): ?>
                    <a href="<?= $basePath ?>/teacher/deployment" class="btn btn-white btn-sm">
                        <i class="bi bi-printer me-1"></i> Posting Letter
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($currentDeployment): ?>
                <div class="panel-card-body">
                    <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="code-tag"><?= htmlspecialchars($currentDeployment['school_code']) ?></span>
                                <span class="status-pill status-pill-success">Active Posting</span>
                                <span class="soft-chip soft-chip-primary"><?= htmlspecialchars(ucwords($currentDeployment['deployment_type'])) ?></span>
                            </div>
                            <h3 class="h5 fw-bold text-dark mb-1"><?= htmlspecialchars($currentDeployment['school_name']) ?></h3>
                            <div class="small text-muted">
                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($currentDeployment['county']) ?>
                                <?= !empty($currentDeployment['sub_county']) ? ' &middot; ' . htmlspecialchars($currentDeployment['sub_county']) : '' ?>
                                <?= !empty($currentDeployment['school_address']) ? ' &middot; ' . htmlspecialchars($currentDeployment['school_address']) : '' ?>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 pt-3 border-top" style="border-color: var(--tms-border-subtle) !important;">
                        <div class="col-6 col-md-3">
                            <div class="small text-muted fw-semibold">Position</div>
                            <div class="small fw-bold text-dark mt-1"><?= htmlspecialchars($currentDeployment['position']) ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="small text-muted fw-semibold">Subject Area</div>
                            <div class="small fw-bold text-dark mt-1"><?= !empty($currentDeployment['subject']) ? htmlspecialchars($currentDeployment['subject']) : 'General' ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="small text-muted fw-semibold">Order No.</div>
                            <div class="small fw-bold text-dark mt-1 tabular-nums"><?= !empty($currentDeployment['deployment_order_number']) ? htmlspecialchars($currentDeployment['deployment_order_number']) : '—' ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="small text-muted fw-semibold">Reporting Date</div>
                            <div class="small fw-bold text-dark mt-1 tabular-nums"><?= date('M j, Y', strtotime($currentDeployment['deployment_date'])) ?></div>
                        </div>
                    </div>

                    <?php if (!empty($currentDeployment['principal_name']) || !empty($currentDeployment['school_phone'])): ?>
                        <div class="mt-3 p-3 rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: var(--tms-surface-muted); border: 1px solid var(--tms-border-subtle);">
                            <div class="small">
                                <span class="text-muted">Principal:</span>
                                <strong class="text-dark ms-1"><?= htmlspecialchars($currentDeployment['principal_name'] ?: 'Not listed') ?></strong>
                            </div>
                            <?php if (!empty($currentDeployment['school_phone'])): ?>
                                <div class="small text-muted">
                                    <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($currentDeployment['school_phone']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-building-add"></i></div>
                    <p class="empty-state-title">No active school posting yet</p>
                    <p class="empty-state-desc mb-0">Once an administrator issues your deployment order, your duty station, reporting date, and printable posting letter will appear here.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tabbed Leave & Transfer Requests Tracker -->
        <div class="panel-card fade-in-up">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">My Requests Tracker</h2>
                    <p class="panel-card-subtitle">Track status of your recent leave and transfer submissions</p>
                </div>
                <div class="segmented-control" role="tablist">
                    <button type="button" class="segmented-btn active" data-req-tab="leave" role="tab">
                        Leave (<?= count($recentLeaves) ?>)
                    </button>
                    <button type="button" class="segmented-btn" data-req-tab="transfers" role="tab">
                        Transfers (<?= count($recentTransfers) ?>)
                    </button>
                </div>
            </div>

            <!-- Leave Tab -->
            <div id="reqPaneLeave">
                <?php if (empty($recentLeaves)): ?>
                    <div class="empty-state py-4">
                        <div class="empty-state-icon"><i class="bi bi-calendar2-week"></i></div>
                        <p class="empty-state-title">No leave requests yet</p>
                        <p class="empty-state-desc">Plan annual, sick, or study leave and monitor approval status right here.</p>
                        <?php if ($hasTeacher): ?>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#applyLeaveModal">
                                <i class="bi bi-plus-lg me-1"></i> Apply for Leave
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="activity-list">
                        <?php foreach ($recentLeaves as $lv): ?>
                            <div class="activity-item justify-content-between">
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="fw-semibold text-dark"><?= htmlspecialchars(ucfirst($lv['leave_type'])) ?> Leave</span>
                                        <span class="soft-chip tabular-nums"><?= (int)$lv['days_count'] ?> day<?= (int)$lv['days_count'] !== 1 ? 's' : '' ?></span>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        <i class="bi bi-calendar3 me-1"></i><?= date('M j', strtotime($lv['start_date'])) ?> – <?= date('M j, Y', strtotime($lv['end_date'])) ?>
                                        <?php if (!empty($lv['reason'])): ?>
                                            &middot; <?= htmlspecialchars(mb_strimwidth($lv['reason'], 0, 50, '…')) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="status-pill <?= $statusClass($lv['status']) ?>">
                                        <?= htmlspecialchars(ucfirst($lv['status'])) ?>
                                    </span>
                                    <?php if ($lv['status'] === 'pending'): ?>
                                        <form method="POST" action="<?= $basePath ?>/teacher/leave/<?= (int)$lv['id'] ?>/cancel" onsubmit="return confirmDelete('Cancel this pending leave request?');">
                                            <button type="submit" class="btn btn-white btn-sm text-danger" title="Cancel request">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Transfers Tab -->
            <div id="reqPaneTransfers" class="d-none">
                <?php if (empty($recentTransfers)): ?>
                    <div class="empty-state py-4">
                        <div class="empty-state-icon"><i class="bi bi-arrow-left-right"></i></div>
                        <p class="empty-state-title">No transfer requests submitted</p>
                        <p class="empty-state-desc">Need to relocate to another school? Submit a transfer request and track review comments.</p>
                        <?php if ($currentDeployment): ?>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#requestTransferModal">
                                <i class="bi bi-plus-lg me-1"></i> Request Transfer
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="activity-list">
                        <?php foreach ($recentTransfers as $tr): ?>
                            <div class="activity-item justify-content-between">
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($tr['requested_school_name']) ?></span>
                                        <span class="soft-chip <?= $priorityClass($tr['priority']) ?>"><?= htmlspecialchars(ucfirst($tr['priority'])) ?></span>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        From <?= htmlspecialchars($tr['current_school_name']) ?> &middot; <?= date('M j, Y', strtotime($tr['request_date'])) ?>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="status-pill <?= $statusClass($tr['status']) ?>">
                                        <?= htmlspecialchars(ucfirst($tr['status'])) ?>
                                    </span>
                                    <?php if ($tr['status'] === 'pending'): ?>
                                        <form method="POST" action="<?= $basePath ?>/teacher/transfers/<?= (int)$tr['id'] ?>/withdraw" onsubmit="return confirmDelete('Withdraw this transfer request?');">
                                            <button type="submit" class="btn btn-white btn-sm text-danger" title="Withdraw request">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-footer d-flex justify-content-between align-items-center">
                <span class="small text-muted">Self-service tracking</span>
                <a href="<?= $basePath ?>/teacher/leave" class="small fw-semibold" id="reqFooterLink">
                    Manage leave requests <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Attendance Snapshot -->
        <?php
        $attStatusClass = static fn(string $s): string => match ($s) {
            'present' => 'status-pill-success',
            'late', 'half_day' => 'status-pill-warning',
            'absent', 'sick' => 'status-pill-danger',
            'on_leave', 'authorized_absence' => 'status-pill-info',
            default => 'status-pill-neutral',
        };
        $attRate = (float)($attendanceRate ?? 0);
        $attMarked = (int)($attendanceStats['total_days'] ?? 0);
        $attPresent = (int)($attendanceStats['present_days'] ?? 0);
        $attLate = (int)($attendanceStats['late_days'] ?? 0) + (int)($attendanceStats['half_days'] ?? 0);
        $attAbsent = (int)($attendanceStats['absent_days'] ?? 0);
        ?>
        <div class="panel-card fade-in-up">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Attendance This Month</h2>
                    <p class="panel-card-subtitle"><?= date('F Y') ?> duty records maintained by your school</p>
                </div>
                <a href="<?= $basePath ?>/teacher/attendance" class="btn btn-white btn-sm">
                    Full History <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <?php if (!$hasTeacher): ?>
                <div class="empty-state py-4">
                    <div class="empty-state-icon"><i class="bi bi-calendar-check"></i></div>
                    <p class="empty-state-title">No teacher linked</p>
                    <p class="empty-state-desc mb-0">Attendance records appear once a teacher profile is linked to this login.</p>
                </div>
            <?php elseif ($attMarked === 0): ?>
                <div class="empty-state py-4">
                    <div class="empty-state-icon"><i class="bi bi-calendar2-x"></i></div>
                    <p class="empty-state-title">No attendance marked yet</p>
                    <p class="empty-state-desc mb-0">Daily attendance entries recorded by your school administrator will appear here.</p>
                </div>
            <?php else: ?>
                <div class="panel-card-body">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark fs-5 tabular-nums"><?= number_format($attRate, 1) ?>%</span>
                            <span class="small text-muted">attendance rate</span>
                            <span class="status-pill <?= $attRate >= 90 ? 'status-pill-success' : 'status-pill-warning' ?>">
                                <?= $attRate >= 90 ? 'On track' : 'Needs attention' ?>
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="kpi-progress" style="min-width: 140px;">
                                <div class="kpi-progress-bar" style="width: <?= min(100, (int)round($attRate)) ?>%; background: <?= $attRate >= 90 ? '#10b981' : '#2563eb' ?>;"></div>
                            </div>
                            <span class="fw-bold text-dark small tabular-nums"><?= $attMarked ?> d</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <span class="soft-chip soft-chip-success tabular-nums"><i class="bi bi-person-check me-1"></i><?= $attPresent ?> present</span>
                        <?php if ($attLate > 0): ?>
                            <span class="soft-chip soft-chip-warning tabular-nums"><i class="bi bi-clock me-1"></i><?= $attLate ?> late/half</span>
                        <?php endif; ?>
                        <?php if ($attAbsent > 0): ?>
                            <span class="soft-chip soft-chip-danger tabular-nums"><i class="bi bi-person-x me-1"></i><?= $attAbsent ?> absent</span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($recentAttendance)): ?>
                        <div class="activity-list mt-3 pt-3 border-top" style="border-color: var(--tms-border-subtle) !important;">
                            <?php foreach (array_slice($recentAttendance, 0, 4) as $rec): ?>
                                <div class="activity-item justify-content-between">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-dark"><?= date('D, M j', strtotime($rec['attendance_date'])) ?></div>
                                        <div class="small text-muted">
                                            <?= !empty($rec['check_in_time']) ? date('h:i A', strtotime($rec['check_in_time'])) : '—' ?> &rarr;
                                            <?= !empty($rec['check_out_time']) ? date('h:i A', strtotime($rec['check_out_time'])) : '—' ?>
                                        </div>
                                    </div>
                                    <span class="status-pill <?= $attStatusClass((string)$rec['status']) ?> flex-shrink-0">
                                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', (string)$rec['status']))) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Column: Performance Radar + Deliverables -->
    <div class="col-xl-5 d-flex flex-column gap-4">
        <!-- Competency Breakdown Chart -->
        <div class="panel-card fade-in-up">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Performance Snapshot</h2>
                    <p class="panel-card-subtitle">Competency rubric from your latest evaluation</p>
                </div>
                <a href="<?= $basePath ?>/teacher/evaluations" class="btn btn-white btn-sm">History</a>
            </div>
            <div class="panel-card-body">
                <div class="position-relative" style="height: 245px;">
                    <canvas id="teacherRadarChart" aria-label="Performance competency radar chart"></canvas>
                    <?php if (!$radarData['hasData']): ?>
                        <div class="chart-empty-overlay">
                            <div class="empty-state-icon mb-2"><i class="bi bi-award"></i></div>
                            <p class="empty-state-title">No evaluations yet</p>
                            <p class="empty-state-desc mb-0">Once your supervisor submits a review, your 4-axis competency radar will appear here.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($latestEval && !empty($latestEval['strengths'])): ?>
                    <div class="mt-3 p-3 rounded-3" style="background: var(--tms-success-soft); border: 1px solid #a7f3d0;">
                        <div class="small fw-bold" style="color: #065f46;"><i class="bi bi-stars me-1"></i>Highlighted Strength</div>
                        <div class="small mt-1" style="color: #047857;"><?= htmlspecialchars(mb_strimwidth($latestEval['strengths'], 0, 130, '…')) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Deliverables & Quick Self-Service Actions -->
        <div class="panel-card fade-in-up">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">My Deliverables &amp; Services</h2>
                    <p class="panel-card-subtitle">Everyday tasks you can complete directly</p>
                </div>
            </div>
            <div class="panel-card-body d-flex flex-column gap-2">
                <button type="button"
                        class="action-tile border w-100 text-start"
                        <?= !$hasTeacher ? 'disabled' : 'data-bs-toggle="modal" data-bs-target="#applyLeaveModal"' ?>>
                    <span class="action-tile-icon kpi-icon-primary"><i class="bi bi-calendar2-plus"></i></span>
                    <div class="min-w-0">
                        <div class="fw-bold small text-dark">Submit Leave Application</div>
                        <div class="text-muted" style="font-size: 0.76rem;"><?= (int)$leaveSummary['annual_remaining'] ?> annual days remaining</div>
                    </div>
                    <i class="bi bi-arrow-right action-tile-arrow"></i>
                </button>

                <button type="button"
                        class="action-tile border w-100 text-start"
                        <?= !$currentDeployment ? 'disabled' : 'data-bs-toggle="modal" data-bs-target="#requestTransferModal"' ?>>
                    <span class="action-tile-icon kpi-icon-info"><i class="bi bi-arrow-left-right"></i></span>
                    <div class="min-w-0">
                        <div class="fw-bold small text-dark">Request School Transfer</div>
                        <div class="text-muted" style="font-size: 0.76rem;">
                            <?= $currentDeployment ? 'Apply to move to another school' : 'Available once actively deployed' ?>
                        </div>
                    </div>
                    <i class="bi bi-arrow-right action-tile-arrow"></i>
                </button>

                <a href="<?= $basePath ?>/teacher/deployment" class="action-tile">
                    <span class="action-tile-icon kpi-icon-success"><i class="bi bi-file-earmark-text"></i></span>
                    <div class="min-w-0">
                        <div class="fw-bold small text-dark">Posting Letter &amp; History</div>
                        <div class="text-muted" style="font-size: 0.76rem;">View or print official assignment</div>
                    </div>
                    <i class="bi bi-arrow-right action-tile-arrow"></i>
                </a>

                <a href="<?= $basePath ?>/teacher/attendance" class="action-tile">
                    <span class="action-tile-icon kpi-icon-info"><i class="bi bi-calendar-check"></i></span>
                    <div class="min-w-0">
                        <div class="fw-bold small text-dark">View Attendance Records</div>
                        <div class="text-muted" style="font-size: 0.76rem;">
                            <?= (int)($attendanceStats['total_days'] ?? 0) ?> day(s) marked this month
                        </div>
                    </div>
                    <i class="bi bi-arrow-right action-tile-arrow"></i>
                </a>

                <a href="<?= $basePath ?>/teacher/profile" class="action-tile">
                    <span class="action-tile-icon kpi-icon-warning"><i class="bi bi-person-vcard"></i></span>
                    <div class="min-w-0">
                        <div class="fw-bold small text-dark">Update Contacts &amp; Emergency Info</div>
                        <div class="text-muted" style="font-size: 0.76rem;">Keep phone &amp; next-of-kin current</div>
                    </div>
                    <i class="bi bi-arrow-right action-tile-arrow"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Apply for Leave Modal -->
<?php if ($hasTeacher): ?>
<div class="modal fade" id="applyLeaveModal" tabindex="-1" aria-labelledby="applyLeaveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <form method="POST" action="<?= $basePath ?>/teacher/leave/store">
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnUrl) ?>">
                <div class="modal-header border-bottom">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="applyLeaveModalLabel">Apply for Leave</h5>
                        <div class="small text-muted">Remaining annual balance: <strong><?= (int)$leaveSummary['annual_remaining'] ?> days</strong></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalLeaveType" class="form-label fw-semibold small">Leave Type <span class="text-danger">*</span></label>
                        <select id="modalLeaveType" name="leave_type" class="form-select" required>
                            <option value="annual">Annual Leave</option>
                            <option value="sick">Sick Leave</option>
                            <option value="maternity">Maternity Leave</option>
                            <option value="paternity">Paternity Leave</option>
                            <option value="study">Study Leave</option>
                            <option value="unpaid">Unpaid Leave</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="modalStartDate" class="form-label fw-semibold small">Start Date <span class="text-danger">*</span></label>
                            <input type="date" id="modalStartDate" name="start_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6">
                            <label for="modalEndDate" class="form-label fw-semibold small">End Date <span class="text-danger">*</span></label>
                            <input type="date" id="modalEndDate" name="end_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div class="mb-3 p-2 px-3 rounded-3 d-none" id="modalDaysPreview" style="background: var(--tms-primary-soft); color: var(--tms-primary); font-size: 0.82rem; font-weight: 600;"></div>
                    <div class="mb-0">
                        <label for="modalLeaveReason" class="form-label fw-semibold small">Reason <span class="text-danger">*</span></label>
                        <textarea id="modalLeaveReason" name="reason" class="form-control" rows="3" required placeholder="Briefly explain your leave request..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Request Transfer Modal -->
<?php if ($hasTeacher && $currentDeployment): ?>
<div class="modal fade" id="requestTransferModal" tabindex="-1" aria-labelledby="requestTransferModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <form method="POST" action="<?= $basePath ?>/teacher/transfers/store">
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnUrl) ?>">
                <div class="modal-header border-bottom">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="requestTransferModalLabel">Request School Transfer</h5>
                        <div class="small text-muted">Current school: <strong><?= htmlspecialchars($currentDeployment['school_name']) ?></strong></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalRequestedSchool" class="form-label fw-semibold small">Destination School <span class="text-danger">*</span></label>
                        <select id="modalRequestedSchool" name="requested_school_id" class="form-select" required>
                            <option value="">Choose target school...</option>
                            <?php foreach ($schools as $sch):
                                if ((int)$sch['id'] === (int)$currentDeployment['school_id']) continue;
                            ?>
                                <option value="<?= (int)$sch['id'] ?>">
                                    <?= htmlspecialchars($sch['school_name'] . ' — ' . $sch['county'] . ' (' . ucwords(str_replace('_', ' ', $sch['school_type'])) . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modalTransferPriority" class="form-label fw-semibold small">Priority</label>
                        <select id="modalTransferPriority" name="priority" class="form-select">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent (Medical / Security)</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="modalTransferReason" class="form-label fw-semibold small">Justification / Reason <span class="text-danger">*</span></label>
                        <textarea id="modalTransferReason" name="reason" class="form-control" rows="3" required placeholder="Provide supporting details for your transfer request..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Submit Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script id="teacherRadarData" type="application/json">
<?= json_encode($radarData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const basePath = <?= json_encode($basePath) ?>;

    // Request Tracker Tabs
    const reqBtns = document.querySelectorAll('[data-req-tab]');
    const paneLeave = document.getElementById('reqPaneLeave');
    const paneTransfers = document.getElementById('reqPaneTransfers');
    const reqFooterLink = document.getElementById('reqFooterLink');

    reqBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const tab = btn.dataset.reqTab;
            reqBtns.forEach((b) => b.classList.toggle('active', b === btn));
            const isLeave = tab === 'leave';
            paneLeave?.classList.toggle('d-none', !isLeave);
            paneTransfers?.classList.toggle('d-none', isLeave);
            if (reqFooterLink) {
                reqFooterLink.href = isLeave ? `${basePath}/teacher/leave` : `${basePath}/teacher/transfers`;
                reqFooterLink.innerHTML = isLeave
                    ? 'Manage leave requests <i class="bi bi-arrow-right"></i>'
                    : 'Manage transfer requests <i class="bi bi-arrow-right"></i>';
            }
        });
    });

    // Live Leave Duration Calculator
    const startInput = document.getElementById('modalStartDate');
    const endInput = document.getElementById('modalEndDate');
    const preview = document.getElementById('modalDaysPreview');
    const updateDays = () => {
        if (!startInput?.value || !endInput?.value || !preview) return;
        const s = new Date(startInput.value + 'T00:00:00');
        const e = new Date(endInput.value + 'T00:00:00');
        if (e < s) {
            preview.textContent = 'End date must be on or after the start date.';
            preview.classList.remove('d-none');
            return;
        }
        const days = Math.round((e - s) / 86400000) + 1;
        preview.textContent = `Duration: ${days} calendar day${days !== 1 ? 's' : ''}`;
        preview.classList.remove('d-none');
    };
    startInput?.addEventListener('change', () => {
        if (endInput && (!endInput.value || endInput.value < startInput.value)) {
            endInput.value = startInput.value;
        }
        if (endInput) endInput.min = startInput.value;
        updateDays();
    });
    endInput?.addEventListener('change', updateDays);

    // Performance Radar Chart
    const radarCanvas = document.getElementById('teacherRadarChart');
    const radarEl = document.getElementById('teacherRadarData');
    if (typeof Chart !== 'undefined' && radarCanvas && radarEl) {
        const rData = JSON.parse(radarEl.textContent || '{}');
        const vals = rData.hasData ? rData.values : [3.2, 3.8, 3.5, 2.9];
        new Chart(radarCanvas.getContext('2d'), {
            type: 'radar',
            data: {
                labels: rData.labels || ['Academic', 'Professionalism', 'Engagement', 'Innovation'],
                datasets: [{
                    label: 'Rating (/ 5)',
                    data: vals,
                    fill: true,
                    backgroundColor: rData.hasData ? 'rgba(37, 99, 235, 0.16)' : 'rgba(148, 163, 184, 0.12)',
                    borderColor: rData.hasData ? '#2563eb' : '#cbd5e1',
                    borderWidth: 2,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: rData.hasData ? '#2563eb' : '#cbd5e1',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    r: {
                        min: 0,
                        max: 5,
                        ticks: { stepSize: 1, display: false },
                        grid: { color: '#e2e8f0' },
                        angleLines: { color: '#e2e8f0' },
                        pointLabels: { font: { size: 11, weight: '600' }, color: '#475569' }
                    }
                }
            }
        });
    }
});
</script>
