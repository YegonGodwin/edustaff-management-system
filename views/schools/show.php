<?php
$basePath = '/teacher-management-system/public';

$typeBadgeMap = [
    'primary' => ['label' => 'Primary School', 'class' => 'soft-chip-info'],
    'secondary' => ['label' => 'Secondary School', 'class' => 'soft-chip-primary'],
    'high_school' => ['label' => 'High School', 'class' => 'soft-chip-indigo'],
    'college' => ['label' => 'College / Institute', 'class' => 'soft-chip-warning'],
    'mixed' => ['label' => 'Mixed School', 'class' => 'soft-chip-success'],
];

$statusBadgeMap = [
    'active' => ['label' => 'Active', 'class' => 'status-pill-success'],
    'inactive' => ['label' => 'Inactive', 'class' => 'status-pill-warning'],
    'closed' => ['label' => 'Closed', 'class' => 'status-pill-danger'],
];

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
    return $out !== '' ? $out : 'TC';
};

$typeMeta = $typeBadgeMap[$school['school_type']] ?? ['label' => ucwords(str_replace('_', ' ', $school['school_type'])), 'class' => ''];
$statusMeta = $statusBadgeMap[$school['status']] ?? ['label' => ucfirst($school['status']), 'class' => 'status-pill-neutral'];

$capacity = (int)$school['teacher_capacity'];
$staffed = (int)($school['active_teachers'] ?? 0);
$pending = (int)($school['pending_deployments'] ?? 0);
$students = (int)$school['total_students'];
$vacancies = max(0, $capacity - $staffed);
$fillPct = $capacity > 0 ? min(100, (int)round(($staffed / $capacity) * 100)) : 0;
$studentRatio = $staffed > 0
    ? round($students / $staffed, 1) . ' : 1'
    : ($capacity > 0 ? round($students / $capacity, 1) . ' : 1 (target)' : 'N/A');
$barColor = $fillPct >= 80 ? '#10b981' : ($fillPct >= 40 ? '#2563eb' : '#94a3b8');
?>

<!-- Breadcrumb & Header -->
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/schools">Schools</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($school['school_code']) ?></li>
        </ol>
    </nav>
</div>

<div class="dash-header fade-in-up">
    <div>
        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
            <span class="code-tag"><?= htmlspecialchars($school['school_code']) ?></span>
            <span class="soft-chip <?= $typeMeta['class'] ?>"><?= htmlspecialchars($typeMeta['label']) ?></span>
            <span class="status-pill <?= $statusMeta['class'] ?>"><?= htmlspecialchars($statusMeta['label']) ?></span>
        </div>
        <h1 class="dash-title"><?= htmlspecialchars($school['school_name']) ?></h1>
        <p class="dash-subtitle">
            <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($school['county']) ?>
            <?php if (!empty($school['sub_county'])): ?>
                &middot; <?= htmlspecialchars($school['sub_county']) ?>
            <?php endif; ?>
            <?php if (!empty($school['ward'])): ?>
                &middot; <?= htmlspecialchars($school['ward']) ?> Ward
            <?php endif; ?>
        </p>
    </div>

    <div class="dash-actions">
        <a href="<?= $basePath ?>/deployments/create?school_id=<?= (int)$school['id'] ?>" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Assign Teacher
        </a>
        <a href="<?= $basePath ?>/schools/<?= (int)$school['id'] ?>/edit" class="btn btn-white">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <button type="button"
                class="btn btn-outline-danger"
                onclick="if (confirmDelete('Are you sure you want to delete <?= htmlspecialchars(addslashes($school['school_name'])) ?>? This action cannot be undone.')) { document.getElementById('deleteSchoolForm').submit(); }">
            <i class="bi bi-trash"></i>
        </button>
    </div>
</div>

<form id="deleteSchoolForm" method="POST" action="<?= $basePath ?>/schools/<?= (int)$school['id'] ?>/delete" class="d-none"></form>

<!-- School KPIs -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Staffed Teachers</div>
                    <div class="kpi-value"><?= number_format($staffed) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-success"><i class="bi bi-person-check-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span>Of <strong class="text-dark"><?= number_format($capacity) ?></strong> seats</span>
                <div class="d-flex align-items-center gap-2">
                    <div class="kpi-progress">
                        <div class="kpi-progress-bar" style="width: <?= $fillPct ?>%; background: <?= $barColor ?>;"></div>
                    </div>
                    <span class="fw-bold text-dark tabular-nums"><?= $fillPct ?>%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Open Vacancies</div>
                    <div class="kpi-value"><?= number_format($vacancies) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-warning"><i class="bi bi-briefcase-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= $pending > 0 ? "{$pending} pending approval" : 'No pending orders' ?></span>
                <a href="<?= $basePath ?>/deployments/create?school_id=<?= (int)$school['id'] ?>" class="fw-semibold">Fill <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Total Students</div>
                    <div class="kpi-value"><?= number_format($students) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-primary"><i class="bi bi-mortarboard-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span>Current enrollment</span>
                <span class="soft-chip soft-chip-primary tabular-nums">Active</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Student : Teacher Ratio</div>
                    <div class="kpi-value" style="font-size: 1.55rem;"><?= htmlspecialchars($studentRatio) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-info"><i class="bi bi-bar-chart-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= $staffed > 0 ? 'Based on active staff' : 'Based on target seats' ?></span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-xl-4">
    <!-- Institutional Profile Sidebar -->
    <div class="col-lg-4 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Institution Details</h2>
                    <p class="panel-card-subtitle">Administration, contact &amp; location</p>
                </div>
            </div>
            <div class="panel-card-body">
                <div class="d-flex flex-column gap-3">
                    <div>
                        <div class="small text-muted fw-semibold mb-1">Principal / Head Teacher</div>
                        <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                            <span class="avatar-initials avatar-tone-2" style="width: 32px; height: 32px; font-size: 0.72rem;">
                                <?= htmlspecialchars($makeInitials($school['principal_name'] ?: 'NA')) ?>
                            </span>
                            <span><?= !empty($school['principal_name']) ? htmlspecialchars($school['principal_name']) : 'Not assigned' ?></span>
                        </div>
                    </div>

                    <hr class="my-1" style="border-color: var(--tms-border-subtle);">

                    <div>
                        <div class="small text-muted fw-semibold mb-1">Email Address</div>
                        <?php if (!empty($school['email'])): ?>
                            <a href="mailto:<?= htmlspecialchars($school['email']) ?>" class="fw-medium">
                                <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($school['email']) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">Not provided</span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="small text-muted fw-semibold mb-1">Phone Number</div>
                        <?php if (!empty($school['phone'])): ?>
                            <a href="tel:<?= htmlspecialchars($school['phone']) ?>" class="fw-medium text-dark">
                                <i class="bi bi-telephone me-1 text-muted"></i><?= htmlspecialchars($school['phone']) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">Not provided</span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="small text-muted fw-semibold mb-1">Physical Address</div>
                        <div class="small text-dark">
                            <?= !empty($school['address']) ? nl2br(htmlspecialchars($school['address'])) : '<span class="text-muted">Not provided</span>' ?>
                        </div>
                    </div>

                    <hr class="my-1" style="border-color: var(--tms-border-subtle);">

                    <div class="row g-2 small">
                        <div class="col-6">
                            <div class="text-muted fw-semibold">County</div>
                            <div class="text-dark fw-medium"><?= htmlspecialchars($school['county']) ?></div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted fw-semibold">Sub-County</div>
                            <div class="text-dark fw-medium"><?= !empty($school['sub_county']) ? htmlspecialchars($school['sub_county']) : '—' ?></div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted fw-semibold">Ward</div>
                            <div class="text-dark fw-medium"><?= !empty($school['ward']) ? htmlspecialchars($school['ward']) : '—' ?></div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted fw-semibold">Added</div>
                            <div class="text-dark fw-medium"><?= !empty($school['created_at']) ? date('M j, Y', strtotime($school['created_at'])) : '—' ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assigned Teachers & Deployment History -->
    <div class="col-lg-8 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Deployed Teachers &amp; History</h2>
                    <p class="panel-card-subtitle">
                        <?= count($deployments) ?> total deployment record<?= count($deployments) !== 1 ? 's' : '' ?> linked to this school
                    </p>
                </div>
                <a href="<?= $basePath ?>/deployments/create?school_id=<?= (int)$school['id'] ?>" class="btn btn-white btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> New Posting
                </a>
            </div>

            <?php if (empty($deployments)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                    <p class="empty-state-title">No teachers deployed here yet</p>
                    <p class="empty-state-desc">
                        This school currently has <strong><?= number_format($vacancies) ?></strong> open teaching seat<?= $vacancies !== 1 ? 's' : '' ?>. Assign a teacher to start staffing it.
                    </p>
                    <a href="<?= $basePath ?>/deployments/create?school_id=<?= (int)$school['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i> Assign First Teacher
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Position / Subject</th>
                                <th>Posted</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($deployments as $idx => $dep):
                                $teacherName = trim($dep['first_name'] . ' ' . $dep['last_name']);
                                $tone = $idx % 5;
                            ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar-initials avatar-tone-<?= $tone ?>" style="width: 34px; height: 34px; font-size: 0.72rem;">
                                                <?= htmlspecialchars($makeInitials($teacherName)) ?>
                                            </span>
                                            <div class="min-w-0">
                                                <a href="<?= $basePath ?>/teachers/<?= (int)$dep['teacher_id'] ?>" class="fw-semibold text-dark d-block text-truncate">
                                                    <?= htmlspecialchars($teacherName) ?>
                                                </a>
                                                <span class="code-tag"><?= htmlspecialchars($dep['teacher_number']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-dark"><?= htmlspecialchars($dep['position']) ?></div>
                                        <div class="small text-muted">
                                            <?= !empty($dep['subject']) ? htmlspecialchars($dep['subject']) : ucwords(str_replace('_', ' ', $dep['deployment_type'])) ?>
                                        </div>
                                    </td>
                                    <td class="small text-muted tabular-nums">
                                        <?= date('M j, Y', strtotime($dep['deployment_date'])) ?>
                                    </td>
                                    <td>
                                        <span class="status-pill <?= $deploymentStatusClass($dep['deployment_status']) ?>">
                                            <?= htmlspecialchars(ucwords($dep['deployment_status'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= $basePath ?>/deployments/<?= (int)$dep['id'] ?>" class="btn btn-white btn-sm">
                                            View
                                        </a>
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
