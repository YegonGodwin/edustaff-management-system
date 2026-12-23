<?php
$basePath = '/teacher-management-system/public';

// Safe defaults so missing summary data renders zeros instead of warnings
$summary = array_merge([
    'active_schools' => 0,
    'counties_count' => 0,
    'total_students' => 0,
    'total_capacity' => 0,
    'total_all' => 0,
    'active_teachers' => 0,
    'open_seats' => 0,
    'fill_rate' => 0,
], $summary ?? []);

$typeBadgeMap = [
    'primary' => ['label' => 'Primary', 'class' => 'soft-chip-info'],
    'secondary' => ['label' => 'Secondary', 'class' => 'soft-chip-primary'],
    'high_school' => ['label' => 'High School', 'class' => 'soft-chip-indigo'],
    'college' => ['label' => 'College', 'class' => 'soft-chip-warning'],
    'mixed' => ['label' => 'Mixed', 'class' => 'soft-chip-success'],
];

$statusBadgeMap = [
    'active' => ['label' => 'Active', 'class' => 'status-pill-success'],
    'inactive' => ['label' => 'Inactive', 'class' => 'status-pill-warning'],
    'closed' => ['label' => 'Closed', 'class' => 'status-pill-danger'],
];

$hasActiveFilters = $filters['search'] !== ''
    || $filters['county'] !== ''
    || $filters['school_type'] !== ''
    || $filters['status'] !== '';

$buildPageUrl = static function (int $pageNum) use ($filters): string {
    $query = ['page' => $pageNum];
    if ($filters['search'] !== '') {
        $query['search'] = $filters['search'];
    }
    if ($filters['county'] !== '') {
        $query['county'] = $filters['county'];
    }
    if ($filters['school_type'] !== '') {
        $query['type'] = $filters['school_type'];
    }
    if ($filters['status'] !== '') {
        $query['status'] = $filters['status'];
    }
    return '?' . http_build_query($query);
};
?>

<!-- Page Header -->
<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Schools Directory</h1>
        <p class="dash-subtitle">
            Manage institutions, teacher seat capacity, enrollment, and active staffing across
            <strong><?= number_format($summary['counties_count']) ?></strong> counties
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/deployments/create" class="btn btn-white">
            <i class="bi bi-geo-alt me-1"></i> Assign Teacher
        </a>
        <a href="<?= $basePath ?>/schools/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add School
        </a>
    </div>
</div>

<!-- Summary KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Active Schools</div>
                    <div class="kpi-value"><?= number_format($summary['active_schools']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-info">
                    <i class="bi bi-buildings-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span><strong class="text-dark"><?= number_format($summary['total_all']) ?></strong> total registered</span>
                <span class="soft-chip soft-chip-info tabular-nums"><?= number_format($summary['counties_count']) ?> counties</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Total Enrollment</div>
                    <div class="kpi-value"><?= number_format($summary['total_students']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-primary">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>Students across active schools</span>
                <?php
                $avgStudents = $summary['active_schools'] > 0
                    ? (int)round($summary['total_students'] / $summary['active_schools'])
                    : 0;
                ?>
                <span class="fw-semibold text-dark tabular-nums">~<?= number_format($avgStudents) ?>/sch</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Teacher Capacity</div>
                    <div class="kpi-value"><?= number_format($summary['total_capacity']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-success">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span><strong class="text-dark"><?= number_format($summary['active_teachers']) ?></strong> staffed</span>
                <div class="d-flex align-items-center gap-2">
                    <div class="kpi-progress">
                        <div class="kpi-progress-bar" style="width: <?= (int)$summary['fill_rate'] ?>%; background: #10b981;"></div>
                    </div>
                    <span class="fw-bold text-dark tabular-nums"><?= (int)$summary['fill_rate'] ?>%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Open Teaching Seats</div>
                    <div class="kpi-value"><?= number_format($summary['open_seats']) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-warning">
                    <i class="bi bi-person-plus-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>Unfilled positions available</span>
                <a href="<?= $basePath ?>/deployments/create" class="fw-semibold">Deploy <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Filter Toolbar -->
<div class="panel-card mb-4 fade-in-up">
    <div class="panel-card-body py-3">
        <form method="GET" action="<?= $basePath ?>/schools" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="filterSearch" class="form-label small fw-semibold text-muted mb-1">Search</label>
                <div class="position-relative">
                    <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted" style="left: 0.75rem; font-size: 0.85rem;"></i>
                    <input type="text"
                           id="filterSearch"
                           name="search"
                           class="form-control ps-4"
                           style="padding-left: 2.15rem !important;"
                           placeholder="School name, code, county, or principal..."
                           value="<?= htmlspecialchars($filters['search']) ?>">
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <label for="filterCounty" class="form-label small fw-semibold text-muted mb-1">County</label>
                <select id="filterCounty" name="county" class="form-select">
                    <option value="">All Counties</option>
                    <?php foreach ($counties as $county): ?>
                        <option value="<?= htmlspecialchars($county) ?>" <?= $filters['county'] === $county ? 'selected' : '' ?>>
                            <?= htmlspecialchars($county) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 col-sm-6">
                <label for="filterType" class="form-label small fw-semibold text-muted mb-1">Category</label>
                <select id="filterType" name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="primary" <?= $filters['school_type'] === 'primary' ? 'selected' : '' ?>>Primary</option>
                    <option value="secondary" <?= $filters['school_type'] === 'secondary' ? 'selected' : '' ?>>Secondary</option>
                    <option value="high_school" <?= $filters['school_type'] === 'high_school' ? 'selected' : '' ?>>High School</option>
                    <option value="college" <?= $filters['school_type'] === 'college' ? 'selected' : '' ?>>College</option>
                    <option value="mixed" <?= $filters['school_type'] === 'mixed' ? 'selected' : '' ?>>Mixed</option>
                </select>
            </div>

            <div class="col-md-2 col-sm-6">
                <label for="filterStatus" class="form-label small fw-semibold text-muted mb-1">Status</label>
                <select id="filterStatus" name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    <option value="closed" <?= $filters['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                </select>
            </div>

            <div class="col-md-1 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100" title="Apply filters">
                    <i class="bi bi-funnel"></i>
                </button>
            </div>

            <?php if ($hasActiveFilters): ?>
                <div class="col-12 pt-1 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap small text-muted">
                        <span>Active filters:</span>
                        <?php if ($filters['search'] !== ''): ?>
                            <span class="soft-chip">Search: "<?= htmlspecialchars($filters['search']) ?>"</span>
                        <?php endif; ?>
                        <?php if ($filters['county'] !== ''): ?>
                            <span class="soft-chip soft-chip-info"><?= htmlspecialchars($filters['county']) ?></span>
                        <?php endif; ?>
                        <?php if ($filters['school_type'] !== ''): ?>
                            <span class="soft-chip soft-chip-primary"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $filters['school_type']))) ?></span>
                        <?php endif; ?>
                        <?php if ($filters['status'] !== ''): ?>
                            <span class="soft-chip soft-chip-success"><?= htmlspecialchars(ucfirst($filters['status'])) ?></span>
                        <?php endif; ?>
                    </div>
                    <a href="<?= $basePath ?>/schools" class="small fw-semibold text-danger">
                        <i class="bi bi-x-circle me-1"></i>Clear filters
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Schools Directory Table -->
<div class="panel-card fade-in-up">
    <div class="panel-card-header">
        <div>
            <h2 class="panel-card-title">
                <?= number_format($totalSchools) ?> school<?= $totalSchools !== 1 ? 's' : '' ?>
                <?= $hasActiveFilters ? 'matching filters' : 'registered' ?>
            </h2>
            <p class="panel-card-subtitle">Click any school name to inspect staffing, contacts, and deployment history</p>
        </div>
        <span class="small text-muted tabular-nums">Page <?= $currentPage ?> of <?= $totalPages ?></span>
    </div>

    <?php if (empty($schools)): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-buildings"></i></div>
            <p class="empty-state-title">
                <?= $hasActiveFilters ? 'No schools match your filters' : 'No schools registered yet' ?>
            </p>
            <p class="empty-state-desc">
                <?= $hasActiveFilters
                    ? 'Try clearing or loosening your search criteria to view available institutions.'
                    : 'Register your first school to start assigning teachers and monitoring capacity.' ?>
            </p>
            <?php if ($hasActiveFilters): ?>
                <a href="<?= $basePath ?>/schools" class="btn btn-white btn-sm">Clear Filters</a>
            <?php else: ?>
                <a href="<?= $basePath ?>/schools/create" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Add First School
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Institution</th>
                        <th>Type</th>
                        <th>Location &amp; Principal</th>
                        <th class="text-end">Students</th>
                        <th>Staffing Fill</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schools as $school):
                        $typeMeta = $typeBadgeMap[$school['school_type']] ?? ['label' => ucwords(str_replace('_', ' ', $school['school_type'])), 'class' => ''];
                        $statusMeta = $statusBadgeMap[$school['status']] ?? ['label' => ucfirst($school['status']), 'class' => 'status-pill-neutral'];
                        $capacity = (int)$school['teacher_capacity'];
                        $staffed = (int)$school['active_teachers'];
                        $pending = (int)($school['pending_deployments'] ?? 0);
                        $pct = $capacity > 0 ? min(100, (int)round(($staffed / $capacity) * 100)) : 0;
                        $barColor = $pct >= 80 ? '#10b981' : ($pct >= 40 ? '#2563eb' : '#94a3b8');
                    ?>
                        <tr>
                            <td>
                                <a href="<?= $basePath ?>/schools/<?= (int)$school['id'] ?>" class="fw-semibold text-dark d-block">
                                    <?= htmlspecialchars($school['school_name']) ?>
                                </a>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <span class="code-tag"><?= htmlspecialchars($school['school_code']) ?></span>
                                    <?php if ($pending > 0): ?>
                                        <span class="soft-chip soft-chip-warning" title="Pending deployments">
                                            <?= $pending ?> pending
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="soft-chip <?= $typeMeta['class'] ?>"><?= htmlspecialchars($typeMeta['label']) ?></span>
                            </td>
                            <td>
                                <div class="small fw-medium text-dark">
                                    <i class="bi bi-geo-alt text-muted me-1"></i><?= htmlspecialchars($school['county']) ?>
                                    <?php if (!empty($school['sub_county'])): ?>
                                        <span class="text-muted">&middot; <?= htmlspecialchars($school['sub_county']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="small text-muted mt-1">
                                    <?= !empty($school['principal_name']) ? htmlspecialchars($school['principal_name']) : 'Principal unassigned' ?>
                                </div>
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
                            <td>
                                <span class="status-pill <?= $statusMeta['class'] ?>"><?= htmlspecialchars($statusMeta['label']) ?></span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= $basePath ?>/schools/<?= (int)$school['id'] ?>"
                                       class="btn btn-white"
                                       data-bs-toggle="tooltip"
                                       title="View School Profile">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= $basePath ?>/schools/<?= (int)$school['id'] ?>/edit"
                                       class="btn btn-white"
                                       data-bs-toggle="tooltip"
                                       title="Edit School">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= $basePath ?>/deployments/create?school_id=<?= (int)$school['id'] ?>"
                                       class="btn btn-white text-primary"
                                       data-bs-toggle="tooltip"
                                       title="Assign Teacher">
                                        <i class="bi bi-person-plus"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="small text-muted">
                    Showing <?= count($schools) ?> of <?= number_format($totalSchools) ?> schools
                </span>
                <nav aria-label="Schools pagination">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= $currentPage > 1 ? $buildPageUrl($currentPage - 1) : '#' ?>">Previous</a>
                        </li>
                        <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="<?= $buildPageUrl($i) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= $currentPage < $totalPages ? $buildPageUrl($currentPage + 1) : '#' ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
