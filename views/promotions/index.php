<?php
$basePath = '/teacher-management-system/public';

$statusClass = static fn(string $s): string => match ($s) {
    'approved' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'under_review' => 'status-pill-info',
    'rejected', 'withdrawn' => 'status-pill-danger',
    default => 'status-pill-neutral',
};

$statusLabel = static fn(string $s): string => ucwords(str_replace('_', ' ', $s));

$scoreColor = static fn(float $score): string => $score >= 75 ? '#059669' : ($score >= 55 ? '#d97706' : '#64748b');

$buildStatusUrl = static function (string $status) use ($basePath, $filters): string {
    $params = [];
    if ($status !== '') {
        $params['status'] = $status;
    }
    if (!empty($filters['promotion_type'])) {
        $params['type'] = $filters['promotion_type'];
    }
    if (!empty($filters['source'])) {
        $params['source'] = $filters['source'];
    }
    if (!empty($filters['search'])) {
        $params['search'] = $filters['search'];
    }
    return "{$basePath}/promotions" . ($params ? '?' . http_build_query($params) : '');
};

$buildPageUrl = static function (int $pageNum) use ($basePath, $filters): string {
    $params = array_filter([
        'status' => $filters['status'] ?? '',
        'type' => $filters['promotion_type'] ?? '',
        'source' => $filters['source'] ?? '',
        'search' => $filters['search'] ?? '',
        'page' => $pageNum > 1 ? $pageNum : '',
    ], static fn($v) => $v !== '');
    return "{$basePath}/promotions" . ($params ? '?' . http_build_query($params) : '');
};
?>

<!-- Page Header -->
<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Promotions &amp; Career Progression</h1>
        <p class="dash-subtitle">
            Manage educator grade upgrades, merit nominations, self-service applications, and readiness scoring across grades C1&ndash;D2.
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/promotions/eligible" class="btn btn-white">
            <i class="bi bi-stars me-1 text-warning"></i> Eligible Candidates
            <?php if ($readyCandidatesCount > 0): ?>
                <span class="soft-chip soft-chip-success ms-1 tabular-nums"><?= $readyCandidatesCount ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= $basePath ?>/promotions/create" class="btn btn-primary">
            <i class="bi bi-arrow-up-circle me-1"></i> Nominate Teacher
        </a>
    </div>
</div>

<?php if (!$tableReady): ?>
    <div class="alert tms-alert alert-warning mb-4 fade-in-up" role="alert">
        <i class="bi bi-database-exclamation flex-shrink-0"></i>
        <div class="flex-grow-1">
            <strong>Database setup required:</strong> Run <code>database/create_promotions_table.sql</code> against your <code>teacher_management</code> database to enable saving nominations and applications. Live eligibility scoring and grade insights below are already active.
        </div>
    </div>
<?php endif; ?>

<!-- Executive KPI Strip -->
<div class="row g-3 g-xl-4 mb-4">
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Pending Queue</div>
                    <div class="kpi-value"><?= number_format($promotionStats['pending']) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $promotionStats['pending'] > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>">
                    <i class="bi <?= $promotionStats['pending'] > 0 ? 'bi-hourglass-split' : 'bi-check2-all' ?>"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>Awaiting initial triage</span>
                <a href="<?= $buildStatusUrl('pending') ?>" class="fw-semibold">Review <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Under Review</div>
                    <div class="kpi-value"><?= number_format($promotionStats['under_review']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-info">
                    <i class="bi bi-clipboard2-pulse-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>Panel evaluation stage</span>
                <a href="<?= $buildStatusUrl('under_review') ?>" class="fw-semibold">Open <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Approved in <?= date('Y') ?></div>
                    <div class="kpi-value"><?= number_format($promotionStats['approved_this_year']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-success">
                    <i class="bi bi-award-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span><strong class="text-dark"><?= number_format($promotionStats['approved']) ?></strong> lifetime</span>
                <?php if ($promotionStats['avg_raise_pct'] > 0): ?>
                    <span class="soft-chip soft-chip-success tabular-nums">+<?= number_format($promotionStats['avg_raise_pct'], 1) ?>% avg</span>
                <?php else: ?>
                    <span class="status-pill status-pill-success">Applied</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Ready Candidates</div>
                    <div class="kpi-value"><?= number_format($readyCandidatesCount) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-primary">
                    <i class="bi bi-rocket-takeoff-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>Score &ge; 75 / 100</span>
                <a href="<?= $basePath ?>/promotions/eligible?tier=ready" class="fw-semibold">Explore <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Career Ladder Chart + Top Eligible Spotlight -->
<div class="row g-3 g-xl-4 mb-4">
    <div class="col-lg-7 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Workforce Career Ladder Distribution</h2>
                    <p class="panel-card-subtitle">Active teachers mapped across grades C1&ndash;D2</p>
                </div>
                <span class="soft-chip soft-chip-primary"><i class="bi bi-bar-chart-steps me-1"></i>Live</span>
            </div>
            <div class="panel-card-body">
                <div class="position-relative" style="height: 240px;">
                    <canvas id="gradeDistributionChart" aria-label="Grade distribution chart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Top Ready Educators</h2>
                    <p class="panel-card-subtitle">Highest readiness scores without an open request</p>
                </div>
                <a href="<?= $basePath ?>/promotions/eligible" class="small fw-semibold">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="panel-card-body p-0">
                <?php if (empty($topCandidates)): ?>
                    <div class="empty-state py-4">
                        <div class="empty-state-icon"><i class="bi bi-stars"></i></div>
                        <p class="empty-state-title mb-1">No eligible candidates found</p>
                        <p class="empty-state-desc mb-0">Add active teachers and evaluations to surface promotion insights.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($topCandidates as $cand): ?>
                            <div class="list-group-item px-4 py-3 d-flex align-items-center justify-content-between gap-3" style="border-color: var(--tms-border-subtle);">
                                <div class="min-w-0 flex-grow-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="<?= $basePath ?>/teachers/<?= (int)$cand['teacher_id'] ?>" class="fw-semibold text-dark text-truncate">
                                            <?= htmlspecialchars($cand['teacher_name']) ?>
                                        </a>
                                        <span class="soft-chip soft-chip-primary tabular-nums"><?= htmlspecialchars($cand['current_grade_code']) ?> &rarr; <?= htmlspecialchars($cand['next_grade_code']) ?></span>
                                    </div>
                                    <div class="small text-muted mt-1 d-flex align-items-center gap-2 flex-wrap">
                                        <span><?= number_format($cand['years_of_service'], 1) ?> yrs</span>
                                        <span>&middot;</span>
                                        <span><?= $cand['avg_rating'] !== null ? number_format($cand['avg_rating'], 2) . ' rating' : 'No review' ?></span>
                                    </div>
                                    <div class="capacity-track mt-2" style="height: 5px;">
                                        <div class="capacity-fill" style="width: <?= min(100, (int)round($cand['score'])) ?>%; background: <?= $scoreColor((float)$cand['score']) ?>;"></div>
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="fw-bold tabular-nums small" style="color: <?= $scoreColor((float)$cand['score']) ?>;">
                                        <?= number_format($cand['score'], 0) ?>/100
                                    </div>
                                    <a href="<?= $basePath ?>/promotions/create?teacher_id=<?= (int)$cand['teacher_id'] ?>" class="btn btn-sm btn-white mt-1 py-1 px-2" style="font-size: 0.75rem;">
                                        Nominate
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Filter Toolbar -->
<div class="panel-card mb-4 fade-in-up">
    <div class="panel-card-body py-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="small fw-semibold text-muted">Status:</span>
                <?php
                $statusTabs = [
                    '' => 'All (' . $promotionStats['total'] . ')',
                    'pending' => 'Pending (' . $promotionStats['pending'] . ')',
                    'under_review' => 'Under Review (' . $promotionStats['under_review'] . ')',
                    'approved' => 'Approved (' . $promotionStats['approved'] . ')',
                    'rejected' => 'Rejected (' . $promotionStats['rejected'] . ')',
                ];
                foreach ($statusTabs as $key => $label):
                ?>
                    <a href="<?= $buildStatusUrl($key) ?>"
                       class="btn btn-sm <?= ($filters['status'] ?? '') === $key ? 'btn-primary' : 'btn-white' ?>">
                        <?= htmlspecialchars($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <form method="GET" action="<?= $basePath ?>/promotions" class="d-flex flex-wrap align-items-center gap-2">
                <?php if (!empty($filters['status'])): ?>
                    <input type="hidden" name="status" value="<?= htmlspecialchars($filters['status']) ?>">
                <?php endif; ?>
                <select name="type" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <?php foreach ($promotionTypes as $tKey => $tLabel): ?>
                        <option value="<?= $tKey ?>" <?= ($filters['promotion_type'] ?? '') === $tKey ? 'selected' : '' ?>>
                            <?= htmlspecialchars($tLabel) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="source" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">All Sources</option>
                    <option value="admin_nomination" <?= ($filters['source'] ?? '') === 'admin_nomination' ? 'selected' : '' ?>>Admin Nomination</option>
                    <option value="teacher_application" <?= ($filters['source'] ?? '') === 'teacher_application' ? 'selected' : '' ?>>Teacher Application</option>
                </select>
                <div class="position-relative">
                    <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted" style="left: 0.7rem; font-size: 0.85rem;"></i>
                    <input type="text"
                           name="search"
                           class="form-control form-control-sm"
                           style="padding-left: 2rem; width: 200px;"
                           placeholder="Name, order #, role..."
                           value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-sm btn-primary" title="Search">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Promotions Queue Table -->
<div class="panel-card fade-in-up">
    <div class="panel-card-header">
        <div>
            <h2 class="panel-card-title">Promotion Records</h2>
            <p class="panel-card-subtitle">
                <?= number_format($totalPromotions) ?> record<?= $totalPromotions !== 1 ? 's' : '' ?> matching current filters
            </p>
        </div>
        <a href="<?= $basePath ?>/reports/promotions" class="btn btn-white btn-sm">
            <i class="bi bi-download me-1"></i> Export Report
        </a>
    </div>

    <?php if (empty($promotions)): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-arrow-up-right-circle"></i></div>
            <p class="empty-state-title">No promotion records yet</p>
            <p class="empty-state-desc">
                <?= !$tableReady
                    ? 'Run database/create_promotions_table.sql to initialize the promotions table, then nominate top-performing educators.'
                    : 'Start by nominating an eligible teacher or adjusting your search filters.' ?>
            </p>
            <div class="d-flex justify-content-center gap-2">
                <a href="<?= $basePath ?>/promotions/eligible" class="btn btn-white btn-sm">Browse Eligible Candidates</a>
                <a href="<?= $basePath ?>/promotions/create" class="btn btn-primary btn-sm">Nominate Teacher</a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order / Teacher</th>
                        <th>Career Progression</th>
                        <th>Type &amp; Source</th>
                        <th class="text-center">Readiness</th>
                        <th>Effective Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($promotions as $promo): ?>
                        <?php
                        $curCode = \App\Models\Promotion::resolveGradeCode($promo['current_grade']);
                        $propCode = \App\Models\Promotion::resolveGradeCode($promo['proposed_grade']);
                        $scoreVal = $promo['eligibility_score'] !== null ? (float)$promo['eligibility_score'] : null;
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="code-tag"><?= htmlspecialchars($promo['promotion_code']) ?></span>
                                </div>
                                <a href="<?= $basePath ?>/teachers/<?= (int)$promo['teacher_id'] ?>" class="fw-semibold text-dark d-block mt-1">
                                    <?= htmlspecialchars($promo['teacher_name']) ?>
                                </a>
                                <div class="small text-muted">
                                    <?= htmlspecialchars($promo['teacher_number']) ?>
                                    <?= !empty($promo['school_name']) ? ' &middot; ' . htmlspecialchars($promo['school_name']) : '' ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="soft-chip"><?= htmlspecialchars($curCode) ?></span>
                                    <i class="bi bi-arrow-right text-muted small"></i>
                                    <span class="soft-chip soft-chip-primary fw-bold"><?= htmlspecialchars($propCode) ?></span>
                                </div>
                                <div class="small text-dark fw-medium mt-1"><?= htmlspecialchars($promo['proposed_position']) ?></div>
                                <div class="small text-muted">from <?= htmlspecialchars($promo['current_position']) ?></div>
                            </td>
                            <td>
                                <span class="soft-chip soft-chip-indigo"><?= htmlspecialchars($promotionTypes[$promo['promotion_type']] ?? ucfirst($promo['promotion_type'])) ?></span>
                                <div class="small text-muted mt-1">
                                    <?= $promo['source'] === 'teacher_application'
                                        ? '<i class="bi bi-person me-1"></i>Self-application'
                                        : '<i class="bi bi-shield-check me-1"></i>Admin nomination' ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($scoreVal !== null): ?>
                                    <div class="fw-bold tabular-nums" style="color: <?= $scoreColor($scoreVal) ?>;">
                                        <?= number_format($scoreVal, 0) ?><span class="text-muted fw-normal small">/100</span>
                                    </div>
                                    <div class="capacity-track mx-auto mt-1" style="width: 64px; height: 4px;">
                                        <div class="capacity-fill" style="width: <?= min(100, (int)round($scoreVal)) ?>%; background: <?= $scoreColor($scoreVal) ?>;"></div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small">&mdash;</span>
                                <?php endif; ?>
                            </td>
                            <td class="small tabular-nums">
                                <?= !empty($promo['effective_date'])
                                    ? date('M j, Y', strtotime($promo['effective_date']))
                                    : '<span class="text-muted">TBD</span>' ?>
                            </td>
                            <td>
                                <span class="status-pill <?= $statusClass($promo['status']) ?>">
                                    <?= htmlspecialchars($statusLabel($promo['status'])) ?>
                                </span>
                                <?php if (!empty($promo['reviewer_name'])): ?>
                                    <div class="small text-muted mt-1">by <?= htmlspecialchars($promo['reviewer_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= $basePath ?>/promotions/<?= (int)$promo['id'] ?>" class="btn btn-sm <?= in_array($promo['status'], ['pending', 'under_review'], true) ? 'btn-primary' : 'btn-white' ?>">
                                    <?= in_array($promo['status'], ['pending', 'under_review'], true) ? 'Review' : 'View' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="panel-card-body border-top d-flex justify-content-between align-items-center py-3">
                <span class="small text-muted">Page <?= $currentPage ?> of <?= $totalPages ?></span>
                <nav aria-label="Promotions pagination">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= $buildPageUrl($currentPage - 1) ?>">Previous</a>
                        </li>
                        <?php for ($p = max(1, $currentPage - 2); $p <= min($totalPages, $currentPage + 2); $p++): ?>
                            <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="<?= $buildPageUrl($p) ?>"><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= $buildPageUrl($currentPage + 1) ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script id="gradeChartData" type="application/json">
<?= json_encode($gradeChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('gradeDistributionChart');
    const dataEl = document.getElementById('gradeChartData');
    if (typeof Chart === 'undefined' || !canvas || !dataEl) return;

    const payload = JSON.parse(dataEl.textContent || '{}');
    new Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: {
            labels: payload.labels || [],
            datasets: [{
                label: 'Active Teachers',
                data: payload.values || [],
                backgroundColor: [
                    '#93c5fd', '#60a5fa', '#3b82f6', '#2563eb', '#4f46e5', '#6366f1', '#0f172a'
                ],
                borderRadius: 8,
                maxBarThickness: 44
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        title: function (items) {
                            const idx = items[0].dataIndex;
                            return (payload.fullLabels && payload.fullLabels[idx]) || items[0].label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { weight: '600' }, color: '#334155' }
                },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: '#64748b' },
                    grid: { color: '#eef2f6' }
                }
            }
        }
    });
});
</script>
