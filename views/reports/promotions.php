<?php
$basePath = '/teacher-management-system/public';
$csvUrl = $basePath . '/reports/promotions?' . http_build_query(array_filter([
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
    'status' => $status,
    'format' => 'csv',
], static fn($v) => $v !== ''));
$statusClass = static fn(string $s): string => match ($s) {
    'approved' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'under_review' => 'status-pill-info',
    'rejected', 'withdrawn' => 'status-pill-danger',
    default => 'status-pill-neutral',
};
?>

<div class="dash-header fade-in-up">
    <div>
        <div class="small text-muted mb-1">
            <a href="<?= $basePath ?>/reports" class="text-muted"><i class="bi bi-arrow-left me-1"></i>Back to Reports</a>
        </div>
        <h1 class="dash-title">Promotion Reports</h1>
        <p class="dash-subtitle">Track grade transitions, eligibility scores, approval velocity, and compensation adjustments.</p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/promotions" class="btn btn-white">
            <i class="bi bi-arrow-up-circle me-1"></i> Open Promotions
        </a>
        <a href="<?= htmlspecialchars($csvUrl) ?>" class="btn btn-primary">
            <i class="bi bi-filetype-csv me-1"></i> Export CSV
        </a>
    </div>
</div>

<?php if (!$tableReady): ?>
    <div class="alert tms-alert alert-warning mb-4">
        <i class="bi bi-database-exclamation flex-shrink-0"></i>
        <div>Run <code>database/create_promotions_table.sql</code> to populate promotion report data.</div>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Total in Range</div>
            <div class="kpi-value mt-1"><?= number_format(count($data)) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Open Queue</div>
            <div class="kpi-value mt-1 text-warning"><?= number_format($summary['open_total']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Approved Lifetime</div>
            <div class="kpi-value mt-1 text-success"><?= number_format($summary['approved']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="kpi-label">Avg. Approved Raise</div>
            <div class="kpi-value mt-1 text-primary"><?= number_format($summary['avg_raise_pct'], 1) ?>%</div>
        </div>
    </div>
</div>

<div class="panel-card mb-4">
    <div class="panel-card-body py-3">
        <form method="GET" action="<?= $basePath ?>/reports/promotions" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">From Date</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">To Date</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <?php foreach (['pending', 'under_review', 'approved', 'rejected', 'withdrawn'] as $st): ?>
                        <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $st)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i> Apply Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="panel-card">
    <div class="panel-card-header">
        <div>
            <h2 class="panel-card-title">Promotion Records</h2>
            <p class="panel-card-subtitle"><?= date('M j, Y', strtotime($dateFrom)) ?> &ndash; <?= date('M j, Y', strtotime($dateTo)) ?></p>
        </div>
    </div>
    <?php if (empty($data)): ?>
        <div class="empty-state py-4">
            <div class="empty-state-icon"><i class="bi bi-file-earmark-text"></i></div>
            <p class="empty-state-title mb-1">No promotions in selected range</p>
            <p class="empty-state-desc mb-0">Try broadening the date range or selecting a different status filter.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Teacher</th>
                        <th>School</th>
                        <th>Transition</th>
                        <th>Type</th>
                        <th class="text-center">Score</th>
                        <th class="text-end">Salary Change</th>
                        <th>Status</th>
                        <th>Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $row): ?>
                        <tr>
                            <td><span class="code-tag"><?= htmlspecialchars($row['promotion_code']) ?></span></td>
                            <td>
                                <div class="fw-semibold text-dark"><?= htmlspecialchars($row['teacher_name']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($row['teacher_number']) ?></div>
                            </td>
                            <td class="small"><?= htmlspecialchars($row['school_name']) ?></td>
                            <td class="small">
                                <strong><?= htmlspecialchars(\App\Models\Promotion::resolveGradeCode($row['current_grade'])) ?> &rarr; <?= htmlspecialchars(\App\Models\Promotion::resolveGradeCode($row['proposed_grade'])) ?></strong>
                                <div class="text-muted"><?= htmlspecialchars($row['proposed_position']) ?></div>
                            </td>
                            <td class="small"><?= htmlspecialchars(ucfirst($row['promotion_type'])) ?></td>
                            <td class="text-center small tabular-nums"><?= $row['eligibility_score'] !== null ? number_format((float)$row['eligibility_score'], 0) : '—' ?></td>
                            <td class="text-end small tabular-nums">
                                <?php if ($row['current_salary'] !== null && $row['proposed_salary'] !== null): ?>
                                    <?= number_format((float)$row['current_salary'], 0) ?> &rarr; <strong><?= number_format((float)$row['proposed_salary'], 0) ?></strong>
                                <?php else: ?>
                                    &mdash;
                                <?php endif; ?>
                            </td>
                            <td><span class="status-pill <?= $statusClass($row['status']) ?>"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['status']))) ?></span></td>
                            <td class="small tabular-nums"><?= date('M j, Y', strtotime($row['submitted_date'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
