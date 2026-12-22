<?php
$basePath = '/teacher-management-system/public';
$hasTeacher = !empty($teacher);
$statusClass = static fn(string $s): string => match ($s) {
    'approved' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'rejected', 'cancelled' => 'status-pill-danger',
    default => 'status-pill-neutral',
};
?>

<?php require __DIR__ . '/_preview_bar.php'; ?>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Leave Requests</h1>
        <p class="dash-subtitle">Apply for time off, monitor your <?= date('Y') ?> annual balance, and track approval status.</p>
    </div>
</div>

<!-- Balance Summary Strip -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Annual Remaining</div>
                    <div class="kpi-value"><?= (int)$leaveSummary['annual_remaining'] ?><span class="fs-6 text-muted ms-1">d</span></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-primary"><i class="bi bi-calendar2-check-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span>Out of <?= (int)$leaveSummary['entitlement'] ?> days</span>
                <span class="fw-bold text-dark tabular-nums"><?= (int)$leaveSummary['used_pct'] ?>% used</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Annual Used</div>
                    <div class="kpi-value"><?= (int)$leaveSummary['annual_used'] ?><span class="fs-6 text-muted ms-1">d</span></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-success"><i class="bi bi-check-circle-fill"></i></span>
            </div>
            <div class="kpi-footer"><span>Approved this year</span></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Sick Leave Taken</div>
                    <div class="kpi-value"><?= (int)$leaveSummary['sick_used'] ?><span class="fs-6 text-muted ms-1">d</span></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-info"><i class="bi bi-heart-pulse-fill"></i></span>
            </div>
            <div class="kpi-footer"><span>Approved in <?= date('Y') ?></span></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Pending Review</div>
                    <div class="kpi-value"><?= (int)$leaveSummary['pending_count'] ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-warning"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <div class="kpi-footer"><span><?= (int)$leaveSummary['annual_pending'] ?> annual day(s) awaiting</span></div>
        </div>
    </div>
</div>

<div class="row g-3 g-xl-4">
    <!-- New Request Form -->
    <div class="col-lg-4 fade-in-up">
        <div class="panel-card">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">New Leave Application</h2>
                    <p class="panel-card-subtitle">Submit directly for approval</p>
                </div>
            </div>
            <div class="panel-card-body">
                <?php if (!$hasTeacher): ?>
                    <div class="empty-state py-3">
                        <p class="empty-state-title">No teacher linked</p>
                        <p class="empty-state-desc mb-0">Register or link a teacher profile before submitting leave requests.</p>
                    </div>
                <?php else: ?>
                    <form method="POST" action="<?= $basePath ?>/teacher/leave/store">
                        <input type="hidden" name="return_to" value="<?= $basePath ?>/teacher/leave">
                        <div class="mb-3">
                            <label for="leaveType" class="form-label small fw-semibold">Leave Type <span class="text-danger">*</span></label>
                            <select id="leaveType" name="leave_type" class="form-select" required>
                                <option value="annual">Annual Leave</option>
                                <option value="sick">Sick Leave</option>
                                <option value="maternity">Maternity Leave</option>
                                <option value="paternity">Paternity Leave</option>
                                <option value="study">Study Leave</option>
                                <option value="unpaid">Unpaid Leave</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="leaveStart" class="form-label small fw-semibold">Start Date <span class="text-danger">*</span></label>
                                <input type="date" id="leaveStart" name="start_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-6">
                                <label for="leaveEnd" class="form-label small fw-semibold">End Date <span class="text-danger">*</span></label>
                                <input type="date" id="leaveEnd" name="end_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        <div id="leaveDaysPreview" class="mb-3 p-2 px-3 rounded-3 d-none" style="background: var(--tms-primary-soft); color: var(--tms-primary); font-size: 0.82rem; font-weight: 600;"></div>
                        <div class="mb-3">
                            <label for="leaveReason" class="form-label small fw-semibold">Reason <span class="text-danger">*</span></label>
                            <textarea id="leaveReason" name="reason" class="form-control" rows="3" required placeholder="Briefly state the purpose of leave..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i> Submit Application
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
                    <h2 class="panel-card-title">Leave History</h2>
                    <p class="panel-card-subtitle"><?= count($leaveRecords) ?> total application<?= count($leaveRecords) !== 1 ? 's' : '' ?></p>
                </div>
            </div>
            <?php if (empty($leaveRecords)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-calendar2-x"></i></div>
                    <p class="empty-state-title">No leave applications found</p>
                    <p class="empty-state-desc mb-0">Submitted requests and approval decisions will be tracked here.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Dates</th>
                                <th class="text-center">Days</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leaveRecords as $lv): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars(ucfirst($lv['leave_type'])) ?></td>
                                    <td class="small tabular-nums">
                                        <?= date('M j, Y', strtotime($lv['start_date'])) ?>
                                        <span class="text-muted">to</span>
                                        <?= date('M j, Y', strtotime($lv['end_date'])) ?>
                                    </td>
                                    <td class="text-center"><span class="soft-chip tabular-nums"><?= (int)$lv['days_count'] ?></span></td>
                                    <td class="small text-muted" style="max-width: 220px;">
                                        <?= htmlspecialchars($lv['reason'] ?: '—') ?>
                                    </td>
                                    <td>
                                        <span class="status-pill <?= $statusClass($lv['status']) ?>">
                                            <?= htmlspecialchars(ucfirst($lv['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($lv['status'] === 'pending'): ?>
                                            <form method="POST" action="<?= $basePath ?>/teacher/leave/<?= (int)$lv['id'] ?>/cancel" onsubmit="return confirmDelete('Cancel this pending leave request?');">
                                                <button type="submit" class="btn btn-white btn-sm text-danger">Cancel</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="small text-muted"><?= !empty($lv['approval_date']) ? date('M j', strtotime($lv['approval_date'])) : '—' ?></span>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startEl = document.getElementById('leaveStart');
    const endEl = document.getElementById('leaveEnd');
    const prevEl = document.getElementById('leaveDaysPreview');
    const calc = () => {
        if (!startEl?.value || !endEl?.value || !prevEl) return;
        const s = new Date(startEl.value + 'T00:00:00');
        const e = new Date(endEl.value + 'T00:00:00');
        if (e < s) {
            prevEl.textContent = 'End date must be on or after start date.';
        } else {
            const d = Math.round((e - s) / 86400000) + 1;
            prevEl.textContent = `Duration: ${d} calendar day${d !== 1 ? 's' : ''}`;
        }
        prevEl.classList.remove('d-none');
    };
    startEl?.addEventListener('change', () => {
        if (endEl && (!endEl.value || endEl.value < startEl.value)) endEl.value = startEl.value;
        if (endEl) endEl.min = startEl.value;
        calc();
    });
    endEl?.addEventListener('change', calc);
});
</script>
