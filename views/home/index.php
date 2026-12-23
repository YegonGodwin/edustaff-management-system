<?php
$basePath = '/teacher-management-system/public';
$firstName = explode(' ', trim($_SESSION['full_name'] ?? 'Admin'))[0] ?: 'Admin';

$typeBadgeMap = [
    'primary' => ['label' => 'Primary', 'class' => 'soft-chip-info'],
    'secondary' => ['label' => 'Secondary', 'class' => 'soft-chip-primary'],
    'high_school' => ['label' => 'High School', 'class' => 'soft-chip-indigo'],
    'college' => ['label' => 'College', 'class' => 'soft-chip-warning'],
    'mixed' => ['label' => 'Mixed', 'class' => 'soft-chip-success'],
];

$teacherStatusClass = static fn(string $status): string => match ($status) {
    'active' => 'status-pill-success',
    'on_leave' => 'status-pill-warning',
    'retired', 'terminated' => 'status-pill-danger',
    default => 'status-pill-neutral',
};

$deploymentStatusClass = static fn(string $status): string => match ($status) {
    'active' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'cancelled' => 'status-pill-danger',
    default => 'status-pill-neutral',
};

$makeInitials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $out = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        $out .= strtoupper(mb_substr($p, 0, 1));
    }
    return $out !== '' ? $out : 'NA';
};

$hasTeachers = ($stats['total_teachers'] ?? 0) > 0;
$hasDeployments = ($stats['total_deployments'] ?? 0) > 0;
$pendingActions = (int)($stats['total_pending_actions'] ?? $stats['pending_deployments']);
$otherPending = (int)($stats['pending_transfers'] ?? 0) + (int)($stats['pending_leaves'] ?? 0);
?>

<!-- Page Header -->
<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title"><?= htmlspecialchars($greeting ?? 'Welcome back') ?>, <?= htmlspecialchars($firstName) ?></h1>
        <p class="dash-subtitle">
            Monitoring
            <strong><?= number_format($stats['total_schools']) ?></strong> active schools across
            <strong><?= number_format($stats['counties_count']) ?></strong> counties
            &middot; <?= number_format($stats['total_students']) ?> enrolled students
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/deployments/create" class="btn btn-white">
            <i class="bi bi-geo-alt me-1"></i> New Deployment
        </a>
        <a href="<?= $basePath ?>/teachers/create" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Add Teacher
        </a>
    </div>
</div>

<!-- Executive KPI Cards -->
<div class="row g-3 g-xl-4 mb-4">
    <!-- Total Teachers -->
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Total Teachers</div>
                    <div class="kpi-value"><?= number_format($stats['total_teachers']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-primary">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <?php if ($hasTeachers): ?>
                    <span>
                        <strong class="text-dark"><?= number_format($stats['active_teachers']) ?></strong> active
                        <?php if ($stats['unassigned_teachers'] > 0): ?>
                            &middot; <span class="text-warning fw-semibold"><?= number_format($stats['unassigned_teachers']) ?> unassigned</span>
                        <?php endif; ?>
                    </span>
                    <span class="status-pill status-pill-primary"><?= $stats['active_teacher_rate'] ?>%</span>
                <?php else: ?>
                    <span>No teachers registered yet</span>
                    <a href="<?= $basePath ?>/teachers/create" class="fw-semibold">Add <i class="bi bi-arrow-right"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Active Deployments -->
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Active Deployments</div>
                    <div class="kpi-value"><?= number_format($stats['active_deployments']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-success">
                    <i class="bi bi-patch-check-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>
                    Of <strong class="text-dark"><?= number_format($stats['total_capacity']) ?></strong> school seats
                </span>
                <div class="d-flex align-items-center gap-2">
                    <div class="kpi-progress">
                        <div class="kpi-progress-bar" style="width: <?= (int)$stats['capacity_utilization'] ?>%; background: #10b981;"></div>
                    </div>
                    <span class="fw-bold text-dark tabular-nums"><?= (int)$stats['capacity_utilization'] ?>%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Schools -->
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Active Schools</div>
                    <div class="kpi-value"><?= number_format($stats['total_schools']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-info">
                    <i class="bi bi-buildings-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>
                    <strong class="text-dark"><?= number_format($stats['counties_count']) ?></strong> counties covered
                </span>
                <span class="soft-chip soft-chip-info tabular-nums">
                    <?= number_format($stats['total_capacity']) ?> cap.
                </span>
            </div>
        </div>
    </div>

    <!-- Pending Actions -->
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Pending Actions</div>
                    <div class="kpi-value"><?= number_format($pendingActions) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $pendingActions > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>">
                    <i class="bi <?= $pendingActions > 0 ? 'bi-hourglass-split' : 'bi-check2-all' ?>"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <?php if ($pendingActions > 0): ?>
                    <a href="<?= $basePath ?>/requests" class="d-block small">
                        <strong class="text-dark"><?= number_format($stats['pending_deployments']) ?></strong> deployments
                        <?php if ($otherPending > 0): ?>
                            &middot; <?= number_format($otherPending) ?> leave/transfer requests
                        <?php endif; ?>
                    </a>
                    <a href="<?= $basePath ?>/requests" class="text-warning fw-semibold">Review <i class="bi bi-arrow-right"></i></a>
                <?php else: ?>
                    <span>All approvals up to date</span>
                    <span class="status-pill status-pill-success">Clear</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Smart Contextual Strip: Onboarding (Day 1) vs Workforce Health (Populated) -->
<?php if (!$hasTeachers): ?>
    <div class="onboarding-strip mb-4 fade-in-up">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge" style="background: rgba(59,130,246,0.22); color: #93c5fd; font-size: 0.7rem;">WORKSPACE SETUP</span>
                <span class="small" style="color: #94a3b8;">1 of 3 completed</span>
            </div>
            <h2 class="h6 fw-bold text-white mb-2">Your school directory is ready — start building your teaching workforce</h2>
            <div class="onboarding-steps">
                <span class="onboarding-step done">
                    <span class="onboarding-step-num"><i class="bi bi-check"></i></span>
                    <span><?= number_format($stats['total_schools']) ?> schools loaded</span>
                </span>
                <i class="bi bi-chevron-right d-none d-md-inline" style="color: #475569; font-size: 0.7rem;"></i>
                <span class="onboarding-step current">
                    <span class="onboarding-step-num">2</span>
                    <span>Register teachers</span>
                </span>
                <i class="bi bi-chevron-right d-none d-md-inline" style="color: #475569; font-size: 0.7rem;"></i>
                <span class="onboarding-step">
                    <span class="onboarding-step-num">3</span>
                    <span>Assign deployments</span>
                </span>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= $basePath ?>/teachers/create" class="btn btn-primary btn-sm px-3 py-2">
                <i class="bi bi-person-plus me-1"></i> Register First Teacher
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="health-strip mb-4 fade-in-up">
        <div class="health-metric">
            <span class="kpi-icon-tile kpi-icon-success" style="width: 40px; height: 40px;">
                <i class="bi bi-speedometer2"></i>
            </span>
            <div class="flex-grow-1">
                <div class="small text-muted fw-semibold">Deployment Coverage</div>
                <div class="d-flex align-items-baseline gap-2">
                    <span class="fw-bold fs-5 tabular-nums"><?= (int)$stats['deployment_rate'] ?>%</span>
                    <span class="small text-muted">of active teachers assigned</span>
                </div>
            </div>
        </div>
        <div class="health-metric">
            <span class="kpi-icon-tile kpi-icon-primary" style="width: 40px; height: 40px;">
                <i class="bi bi-person-check"></i>
            </span>
            <div class="flex-grow-1">
                <div class="small text-muted fw-semibold">On-Leave / Inactive</div>
                <div class="d-flex align-items-baseline gap-2">
                    <span class="fw-bold fs-5 tabular-nums"><?= number_format($stats['on_leave_teachers']) ?></span>
                    <span class="small text-muted">currently on leave</span>
                </div>
            </div>
        </div>
        <div class="health-metric">
            <span class="kpi-icon-tile kpi-icon-info" style="width: 40px; height: 40px;">
                <i class="bi bi-mortarboard"></i>
            </span>
            <div class="flex-grow-1">
                <div class="small text-muted fw-semibold">Student : Seat Ratio</div>
                <div class="d-flex align-items-baseline gap-2">
                    <span class="fw-bold fs-5 tabular-nums"><?= number_format($stats['student_capacity_ratio'], 1) ?> : 1</span>
                    <span class="small text-muted">planned across <?= number_format($stats['total_schools']) ?> schools</span>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Analytics Row -->
<div class="row g-3 g-xl-4 mb-4">
    <!-- Primary Chart: Schools by Type / Deployment Trend -->
    <div class="col-xl-7 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title" id="primaryChartTitle">School Network by Category</h2>
                    <p class="panel-card-subtitle" id="primaryChartSubtitle">Active schools and planned teacher seats across categories</p>
                </div>
                <div class="segmented-control" role="tablist" aria-label="Chart dataset switcher">
                    <button type="button" class="segmented-btn active" data-primary-chart="schools" role="tab" aria-selected="true">
                        Schools
                    </button>
                    <button type="button" class="segmented-btn" data-primary-chart="trend" role="tab" aria-selected="false">
                        6-Mo Trend
                    </button>
                </div>
            </div>
            <div class="panel-card-body">
                <div class="chart-container">
                    <canvas id="primaryAnalyticsChart" aria-label="Analytics bar and trend chart"></canvas>
                    <div class="chart-empty-overlay d-none" id="trendEmptyOverlay">
                        <div class="empty-state-icon mb-2">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <p class="empty-state-title">No deployments recorded yet</p>
                        <p class="empty-state-desc mb-3">Monthly deployment velocity will appear here as soon as teachers are assigned to schools.</p>
                        <a href="<?= $basePath ?>/deployments/create" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i> Create Deployment
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Donut: Capacity Mix / Deployment Status -->
    <div class="col-xl-5 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title" id="donutChartTitle">
                        <?= $hasDeployments ? 'Deployment Status' : 'Teacher Capacity Mix' ?>
                    </h2>
                    <p class="panel-card-subtitle" id="donutChartSubtitle">
                        <?= $hasDeployments ? 'Live status breakdown of all assignments' : 'Planned teacher slots by school category' ?>
                    </p>
                </div>
                <div class="segmented-control" role="tablist" aria-label="Breakdown chart switcher">
                    <button type="button"
                            class="segmented-btn <?= !$hasDeployments ? 'active' : '' ?>"
                            data-donut-chart="capacity"
                            role="tab">
                        Capacity
                    </button>
                    <button type="button"
                            class="segmented-btn <?= $hasDeployments ? 'active' : '' ?>"
                            data-donut-chart="deployments"
                            role="tab">
                        Status
                    </button>
                </div>
            </div>
            <div class="panel-card-body">
                <div class="donut-wrapper">
                    <canvas id="secondaryDonutChart" aria-label="Breakdown donut chart"></canvas>
                    <div class="donut-center-label">
                        <div class="donut-center-value" id="donutCenterValue">
                            <?= number_format($hasDeployments ? $stats['total_deployments'] : $stats['total_capacity']) ?>
                        </div>
                        <div class="donut-center-text" id="donutCenterText">
                            <?= $hasDeployments ? 'Deployments' : 'Total Seats' ?>
                        </div>
                    </div>
                </div>
                <div class="chart-legend-list" id="donutLegendList"></div>
            </div>
        </div>
    </div>
</div>

<!-- Operational Row: Top Schools Capacity Table + Tabbed Recent Activity -->
<div class="row g-3 g-xl-4 mb-4">
    <!-- School Staffing Snapshot -->
    <div class="col-xl-7 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">School Staffing Capacity</h2>
                    <p class="panel-card-subtitle">Highest-capacity institutions vs. currently deployed teachers</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= $basePath ?>/schools" class="btn btn-white btn-sm">
                        View All
                    </a>
                    <a href="<?= $basePath ?>/deployments/create" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Assign
                    </a>
                </div>
            </div>
            <?php if (empty($schoolStaffing)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-building"></i></div>
                    <p class="empty-state-title">No active schools found</p>
                    <p class="empty-state-desc mb-0">Seed or add schools to start tracking staffing capacity across counties.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>School</th>
                                <th>Type</th>
                                <th class="text-end">Students</th>
                                <th>Staffing Fill</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($schoolStaffing as $school):
                                $capacity = (int)$school['teacher_capacity'];
                                $staffed = (int)$school['active_teachers'];
                                $pct = $capacity > 0 ? min(100, (int)round(($staffed / $capacity) * 100)) : 0;
                                $typeMeta = $typeBadgeMap[$school['school_type']] ?? ['label' => ucwords(str_replace('_', ' ', $school['school_type'])), 'class' => ''];
                                $barColor = $pct >= 80 ? '#10b981' : ($pct >= 40 ? '#2563eb' : '#94a3b8');
                            ?>
                                <tr>
                                    <td>
                                        <a href="<?= $basePath ?>/schools/<?= (int)$school['id'] ?>" class="fw-semibold text-dark d-block">
                                            <?= htmlspecialchars($school['school_name']) ?>
                                        </a>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <span class="code-tag"><?= htmlspecialchars($school['school_code']) ?></span>
                                            <span class="small text-muted">
                                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($school['county']) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="soft-chip <?= $typeMeta['class'] ?>"><?= htmlspecialchars($typeMeta['label']) ?></span>
                                    </td>
                                    <td class="text-end fw-semibold tabular-nums text-dark">
                                        <?= number_format((int)$school['total_students']) ?>
                                    </td>
                                    <td class="capacity-cell">
                                        <div class="d-flex justify-content-between align-items-center small">
                                            <span class="fw-semibold tabular-nums text-dark"><?= $staffed ?> / <?= $capacity ?></span>
                                            <span class="text-muted tabular-nums"><?= $pct ?>%</span>
                                        </div>
                                        <div class="capacity-track">
                                            <div class="capacity-fill" style="width: <?= $pct ?>%; background: <?= $barColor ?>;"></div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Activity Feed (Tabbed) -->
    <div class="col-xl-5 fade-in-up">
        <div class="panel-card h-100 d-flex flex-column">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Recent Activity</h2>
                    <p class="panel-card-subtitle">Latest workforce registrations &amp; postings</p>
                </div>
                <div class="segmented-control" role="tablist" aria-label="Recent activity switcher">
                    <button type="button" class="segmented-btn active" data-activity-tab="teachers" role="tab" aria-selected="true">
                        Teachers
                    </button>
                    <button type="button" class="segmented-btn" data-activity-tab="deployments" role="tab" aria-selected="false">
                        Deployments
                    </button>
                </div>
            </div>

            <div class="flex-grow-1">
                <!-- Recent Teachers Tab -->
                <div id="activityPaneTeachers">
                    <?php if (empty($recentTeachers)): ?>
                        <div class="empty-state h-100">
                            <div class="empty-state-icon"><i class="bi bi-person-badge"></i></div>
                            <p class="empty-state-title">No teachers registered yet</p>
                            <p class="empty-state-desc">Add your first teacher profile to start tracking credentials, levels, and placements.</p>
                            <a href="<?= $basePath ?>/teachers/create" class="btn btn-primary btn-sm">
                                <i class="bi bi-person-plus me-1"></i> Add Teacher
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="activity-list">
                            <?php foreach ($recentTeachers as $idx => $teacher):
                                $full = trim($teacher['first_name'] . ' ' . $teacher['last_name']);
                                $tone = $idx % 5;
                            ?>
                                <a href="<?= $basePath ?>/teachers/<?= (int)$teacher['id'] ?>" class="activity-item">
                                    <span class="avatar-initials avatar-tone-<?= $tone ?>"><?= htmlspecialchars($makeInitials($full)) ?></span>
                                    <div class="min-w-0 flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <span class="fw-semibold text-dark text-truncate"><?= htmlspecialchars($full) ?></span>
                                            <span class="status-pill <?= $teacherStatusClass($teacher['employment_status']) ?>">
                                                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['employment_status']))) ?>
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-1 small text-muted">
                                            <span class="code-tag"><?= htmlspecialchars($teacher['teacher_number']) ?></span>
                                            <span><?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['teaching_level']))) ?></span>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Recent Deployments Tab -->
                <div id="activityPaneDeployments" class="d-none">
                    <?php if (empty($recentDeployments)): ?>
                        <div class="empty-state h-100">
                            <div class="empty-state-icon"><i class="bi bi-geo-alt"></i></div>
                            <p class="empty-state-title">No deployments recorded yet</p>
                            <p class="empty-state-desc">Assign registered teachers to active schools to manage staffing orders and approvals.</p>
                            <a href="<?= $basePath ?>/deployments/create" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i> New Deployment
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="activity-list">
                            <?php foreach ($recentDeployments as $idx => $deployment):
                                $tone = ($idx + 2) % 5;
                            ?>
                                <a href="<?= $basePath ?>/deployments/<?= (int)$deployment['id'] ?>" class="activity-item">
                                    <span class="avatar-initials avatar-tone-<?= $tone ?>"><?= htmlspecialchars($makeInitials($deployment['teacher_name'])) ?></span>
                                    <div class="min-w-0 flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <span class="fw-semibold text-dark text-truncate"><?= htmlspecialchars($deployment['teacher_name']) ?></span>
                                            <span class="status-pill <?= $deploymentStatusClass($deployment['deployment_status']) ?>">
                                                <?= htmlspecialchars(ucwords($deployment['deployment_status'])) ?>
                                            </span>
                                        </div>
                                        <div class="small text-muted text-truncate mt-1">
                                            <i class="bi bi-building me-1"></i><?= htmlspecialchars($deployment['school_name']) ?>
                                            &middot; <?= date('M j, Y', strtotime($deployment['deployment_date'])) ?>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between align-items-center">
                <span class="small text-muted" id="activityFooterHint">Showing latest <?= count($recentTeachers) ?> records</span>
                <a href="<?= $basePath ?>/teachers" class="small fw-semibold" id="activityFooterLink">
                    View all teachers <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Row -->
<div class="row g-3 fade-in-up">
    <div class="col-sm-6 col-xl-3">
        <a href="<?= $basePath ?>/teachers/create" class="action-tile">
            <span class="action-tile-icon kpi-icon-primary"><i class="bi bi-person-plus-fill"></i></span>
            <div class="min-w-0">
                <div class="fw-bold small text-dark">Register Teacher</div>
                <div class="text-muted" style="font-size: 0.76rem;">Create new staff profile</div>
            </div>
            <i class="bi bi-arrow-right action-tile-arrow"></i>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="<?= $basePath ?>/deployments/create" class="action-tile">
            <span class="action-tile-icon kpi-icon-success"><i class="bi bi-geo-alt-fill"></i></span>
            <div class="min-w-0">
                <div class="fw-bold small text-dark">New Deployment</div>
                <div class="text-muted" style="font-size: 0.76rem;">Post teacher to a school</div>
            </div>
            <i class="bi bi-arrow-right action-tile-arrow"></i>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="<?= $basePath ?>/teachers" class="action-tile">
            <span class="action-tile-icon kpi-icon-info"><i class="bi bi-search"></i></span>
            <div class="min-w-0">
                <div class="fw-bold small text-dark">Browse Teachers</div>
                <div class="text-muted" style="font-size: 0.76rem;">Filter by status &amp; level</div>
            </div>
            <i class="bi bi-arrow-right action-tile-arrow"></i>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="<?= $basePath ?>/deployments" class="action-tile">
            <span class="action-tile-icon kpi-icon-warning"><i class="bi bi-clipboard2-check-fill"></i></span>
            <div class="min-w-0">
                <div class="fw-bold small text-dark">Manage Deployments</div>
                <div class="text-muted" style="font-size: 0.76rem;">Review orders &amp; status</div>
            </div>
            <i class="bi bi-arrow-right action-tile-arrow"></i>
        </a>
    </div>
</div>

<!-- Dashboard Analytics Data & Initializer -->
<script id="dashboardChartData" type="application/json">
<?= json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const basePath = <?= json_encode($basePath) ?>;
    const rawEl = document.getElementById('dashboardChartData');
    const data = rawEl ? JSON.parse(rawEl.textContent || '{}') : null;
    const hasDeployments = <?= $hasDeployments ? 'true' : 'false' ?>;
    const teacherCount = <?= count($recentTeachers) ?>;
    const deploymentCount = <?= count($recentDeployments) ?>;

    // ------------------------------------------------------------------
    // Activity Feed Tabs
    // ------------------------------------------------------------------
    const activityButtons = document.querySelectorAll('[data-activity-tab]');
    const paneTeachers = document.getElementById('activityPaneTeachers');
    const paneDeployments = document.getElementById('activityPaneDeployments');
    const footerHint = document.getElementById('activityFooterHint');
    const footerLink = document.getElementById('activityFooterLink');

    activityButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const tab = btn.dataset.activityTab;
            activityButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('active', active);
                b.setAttribute('aria-selected', String(active));
            });

            const showTeachers = tab === 'teachers';
            paneTeachers?.classList.toggle('d-none', !showTeachers);
            paneDeployments?.classList.toggle('d-none', showTeachers);

            if (footerHint && footerLink) {
                footerHint.textContent = `Showing latest ${showTeachers ? teacherCount : deploymentCount} records`;
                footerLink.href = showTeachers ? `${basePath}/teachers` : `${basePath}/deployments`;
                footerLink.innerHTML = showTeachers
                    ? 'View all teachers <i class="bi bi-arrow-right"></i>'
                    : 'View all deployments <i class="bi bi-arrow-right"></i>';
            }
        });
    });

    // ------------------------------------------------------------------
    // Charts (Chart.js)
    // ------------------------------------------------------------------
    if (typeof Chart === 'undefined' || !data) return;

    Chart.defaults.font.family = "'Plus Jakarta Sans', 'Inter', system-ui, sans-serif";
    Chart.defaults.color = '#64748b';

    const primaryCanvas = document.getElementById('primaryAnalyticsChart');
    const primaryTitle = document.getElementById('primaryChartTitle');
    const primarySubtitle = document.getElementById('primaryChartSubtitle');
    const trendOverlay = document.getElementById('trendEmptyOverlay');
    let primaryChart = null;

    const renderPrimaryChart = (mode) => {
        if (!primaryCanvas) return;
        if (primaryChart) primaryChart.destroy();

        const ctx = primaryCanvas.getContext('2d');

        if (mode === 'schools') {
            trendOverlay?.classList.add('d-none');
            if (primaryTitle) primaryTitle.textContent = 'School Network by Category';
            if (primarySubtitle) primarySubtitle.textContent = 'Active schools and planned teacher seats across categories';

            primaryChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.schoolsByType.labels,
                    datasets: [
                        {
                            label: 'Teacher Capacity (seats)',
                            data: data.schoolsByType.capacity,
                            backgroundColor: '#2563eb',
                            hoverBackgroundColor: '#1d4ed8',
                            borderRadius: 7,
                            borderSkipped: false,
                            maxBarThickness: 38,
                        },
                        {
                            label: 'Active Schools',
                            data: data.schoolsByType.counts,
                            backgroundColor: '#93c5fd',
                            hoverBackgroundColor: '#60a5fa',
                            borderRadius: 7,
                            borderSkipped: false,
                            maxBarThickness: 38,
                            yAxisID: 'ySchools',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, pointStyle: 'circle', padding: 16, font: { size: 12, weight: '600' } }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            cornerRadius: 10,
                            titleFont: { size: 12, weight: '700' },
                            bodyFont: { size: 12 },
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, border: { display: false } },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#eef2f6' },
                            border: { display: false },
                            title: { display: true, text: 'Teacher Seats', font: { size: 11, weight: '600' }, color: '#94a3b8' }
                        },
                        ySchools: {
                            beginAtZero: true,
                            position: 'right',
                            grid: { display: false },
                            border: { display: false },
                            ticks: { precision: 0 },
                            title: { display: true, text: 'Schools', font: { size: 11, weight: '600' }, color: '#94a3b8' }
                        }
                    }
                }
            });
        } else {
            if (primaryTitle) primaryTitle.textContent = 'Deployment Trend (Last 6 Months)';
            if (primarySubtitle) primarySubtitle.textContent = 'Monthly volume of newly created teacher postings';

            const values = data.monthlyTrend.values || [];
            const hasTrendData = values.some((v) => v > 0);
            trendOverlay?.classList.toggle('d-none', hasTrendData);

            const gradient = ctx.createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.22)');
            gradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

            primaryChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.monthlyTrend.labels,
                    datasets: [{
                        label: 'Deployments',
                        data: values,
                        borderColor: '#2563eb',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2563eb',
                        pointBorderWidth: 2.5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            cornerRadius: 10,
                            callbacks: {
                                title: (items) => data.monthlyTrend.fullLabels[items[0].dataIndex] || items[0].label
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, border: { display: false } },
                        y: {
                            beginAtZero: true,
                            suggestedMax: 5,
                            ticks: { precision: 0 },
                            grid: { color: '#eef2f6' },
                            border: { display: false }
                        }
                    }
                }
            });
        }
    };

    document.querySelectorAll('[data-primary-chart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-primary-chart]').forEach((b) => {
                const active = b === btn;
                b.classList.toggle('active', active);
                b.setAttribute('aria-selected', String(active));
            });
            renderPrimaryChart(btn.dataset.primaryChart);
        });
    });
    renderPrimaryChart('schools');

    // Donut Chart
    const donutCanvas = document.getElementById('secondaryDonutChart');
    const donutTitle = document.getElementById('donutChartTitle');
    const donutSubtitle = document.getElementById('donutChartSubtitle');
    const donutCenterValue = document.getElementById('donutCenterValue');
    const donutCenterText = document.getElementById('donutCenterText');
    const donutLegendList = document.getElementById('donutLegendList');
    let donutChart = null;

    const renderDonut = (mode) => {
        if (!donutCanvas) return;
        if (donutChart) donutChart.destroy();

        let labels = [];
        let values = [];
        let colors = [];
        let total = 0;

        if (mode === 'deployments') {
            if (donutTitle) donutTitle.textContent = 'Deployment Status';
            if (donutSubtitle) donutSubtitle.textContent = 'Live status breakdown of all assignments';
            labels = data.deploymentStatus.labels;
            values = data.deploymentStatus.values;
            colors = ['#10b981', '#f59e0b', '#64748b', '#ef4444'];
            total = values.reduce((a, b) => a + b, 0);
            if (donutCenterText) donutCenterText.textContent = 'Deployments';
        } else {
            if (donutTitle) donutTitle.textContent = 'Teacher Capacity Mix';
            if (donutSubtitle) donutSubtitle.textContent = 'Planned teacher slots by school category';
            const pairs = data.schoolsByType.labels
                .map((label, i) => ({ label, val: data.schoolsByType.capacity[i] }))
                .filter((p) => p.val > 0);
            labels = pairs.map((p) => p.label);
            values = pairs.map((p) => p.val);
            colors = ['#0ea5e9', '#2563eb', '#6366f1', '#f59e0b', '#10b981'];
            total = values.reduce((a, b) => a + b, 0);
            if (donutCenterText) donutCenterText.textContent = 'Total Seats';
        }

        if (donutCenterValue) donutCenterValue.textContent = total.toLocaleString();

        const hasValues = total > 0;
        donutChart = new Chart(donutCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: hasValues ? labels : ['No data'],
                datasets: [{
                    data: hasValues ? values : [1],
                    backgroundColor: hasValues ? colors.slice(0, values.length) : ['#e2e8f0'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: hasValues ? 5 : 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: hasValues,
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                    }
                }
            }
        });

        if (donutLegendList) {
            donutLegendList.innerHTML = labels.map((label, i) => {
                const v = values[i] || 0;
                const pct = total > 0 ? Math.round((v / total) * 100) : 0;
                return `
                    <div class="chart-legend-item">
                        <span class="d-flex align-items-center gap-2 text-truncate">
                            <span class="chart-legend-dot" style="background: ${colors[i % colors.length]};"></span>
                            <span class="text-truncate text-secondary fw-medium">${label}</span>
                        </span>
                        <span class="fw-bold text-dark tabular-nums">${v.toLocaleString()} <span class="text-muted fw-normal">(${pct}%)</span></span>
                    </div>
                `;
            }).join('');
        }
    };

    document.querySelectorAll('[data-donut-chart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-donut-chart]').forEach((b) => {
                b.classList.toggle('active', b === btn);
            });
            renderDonut(btn.dataset.donutChart);
        });
    });

    renderDonut(hasDeployments ? 'deployments' : 'capacity');
});
</script>
