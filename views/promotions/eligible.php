<?php
$basePath = '/teacher-management-system/public';

$tierMeta = [
    'ready' => ['label' => 'Ready Now', 'pill' => 'status-pill-success', 'color' => '#059669'],
    'promising' => ['label' => 'Promising', 'pill' => 'status-pill-warning', 'color' => '#d97706'],
    'developing' => ['label' => 'Developing', 'pill' => 'status-pill-neutral', 'color' => '#64748b'],
];

$buildTierUrl = static function (string $tier) use ($basePath, $filters): string {
    $params = array_filter([
        'tier' => $tier,
        'level' => $filters['level'] ?? '',
        'search' => $filters['search'] ?? '',
    ], static fn($v) => $v !== '');
    return "{$basePath}/promotions/eligible" . ($params ? '?' . http_build_query($params) : '');
};
?>

<div class="dash-header fade-in-up">
    <div>
        <div class="small text-muted mb-1">
            <a href="<?= $basePath ?>/promotions" class="text-muted"><i class="bi bi-arrow-left me-1"></i>Back to Promotions</a>
        </div>
        <h1 class="dash-title">Eligibility Discovery Radar</h1>
        <p class="dash-subtitle">
            Active educators ranked by weighted readiness score: Performance (40 pts) &middot; Service Tenure (30 pts) &middot; Attendance (20 pts) &middot; Qualification (10 pts).
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/promotions/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Manual Nomination
        </a>
    </div>
</div>

<!-- Tier Summary Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3 fade-in-up">
        <a href="<?= $buildTierUrl('') ?>" class="text-decoration-none">
            <div class="kpi-card <?= ($filters['tier'] ?? '') === '' ? 'border-primary' : '' ?>">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">Evaluated Pool</div>
                        <div class="kpi-value"><?= number_format($tierCounts['all']) ?></div>
                    </div>
                    <span class="kpi-icon-tile kpi-icon-primary"><i class="bi bi-people-fill"></i></span>
                </div>
                <div class="kpi-footer"><span>Active educators below D2</span></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-xl-3 fade-in-up">
        <a href="<?= $buildTierUrl('ready') ?>" class="text-decoration-none">
            <div class="kpi-card <?= ($filters['tier'] ?? '') === 'ready' ? 'border-success' : '' ?>">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">Ready Now (&ge;75)</div>
                        <div class="kpi-value text-success"><?= number_format($tierCounts['ready']) ?></div>
                    </div>
                    <span class="kpi-icon-tile kpi-icon-success"><i class="bi bi-rocket-takeoff-fill"></i></span>
                </div>
                <div class="kpi-footer"><span>Strong nomination candidates</span></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-xl-3 fade-in-up">
        <a href="<?= $buildTierUrl('promising') ?>" class="text-decoration-none">
            <div class="kpi-card <?= ($filters['tier'] ?? '') === 'promising' ? 'border-warning' : '' ?>">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">Promising (55&ndash;74)</div>
                        <div class="kpi-value text-warning"><?= number_format($tierCounts['promising']) ?></div>
                    </div>
                    <span class="kpi-icon-tile kpi-icon-warning"><i class="bi bi-graph-up-arrow"></i></span>
                </div>
                <div class="kpi-footer"><span>Close to grade threshold</span></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-xl-3 fade-in-up">
        <a href="<?= $buildTierUrl('developing') ?>" class="text-decoration-none">
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">Developing (&lt;55)</div>
                        <div class="kpi-value"><?= number_format($tierCounts['developing']) ?></div>
                    </div>
                    <span class="kpi-icon-tile kpi-icon-info"><i class="bi bi-compass-fill"></i></span>
                </div>
                <div class="kpi-footer"><span>Building tenure &amp; reviews</span></div>
            </div>
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="panel-card mb-4 fade-in-up">
    <div class="panel-card-body py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= $buildTierUrl('') ?>" class="btn btn-sm <?= ($filters['tier'] ?? '') === '' ? 'btn-primary' : 'btn-white' ?>">All (<?= $tierCounts['all'] ?>)</a>
            <a href="<?= $buildTierUrl('ready') ?>" class="btn btn-sm <?= ($filters['tier'] ?? '') === 'ready' ? 'btn-success' : 'btn-white' ?>">Ready Now (<?= $tierCounts['ready'] ?>)</a>
            <a href="<?= $buildTierUrl('promising') ?>" class="btn btn-sm <?= ($filters['tier'] ?? '') === 'promising' ? 'btn-warning' : 'btn-white' ?>">Promising (<?= $tierCounts['promising'] ?>)</a>
            <a href="<?= $buildTierUrl('developing') ?>" class="btn btn-sm <?= ($filters['tier'] ?? '') === 'developing' ? 'btn-secondary' : 'btn-white' ?>">Developing (<?= $tierCounts['developing'] ?>)</a>
        </div>
        <form method="GET" action="<?= $basePath ?>/promotions/eligible" class="d-flex flex-wrap gap-2">
            <?php if (!empty($filters['tier'])): ?>
                <input type="hidden" name="tier" value="<?= htmlspecialchars($filters['tier']) ?>">
            <?php endif; ?>
            <select name="level" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="">All Levels</option>
                <?php foreach (\App\Models\Promotion::TEACHING_LEVELS as $lKey => $lLabel): ?>
                    <option value="<?= $lKey ?>" <?= ($filters['level'] ?? '') === $lKey ? 'selected' : '' ?>><?= htmlspecialchars($lLabel) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="search" class="form-control form-control-sm" style="width: 200px;" placeholder="Search teacher..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
        </form>
    </div>
</div>

<!-- Candidates Table -->
<div class="panel-card fade-in-up">
    <div class="panel-card-header">
        <div>
            <h2 class="panel-card-title">Ranked Candidates</h2>
            <p class="panel-card-subtitle"><?= count($candidates) ?> educator<?= count($candidates) !== 1 ? 's' : '' ?> shown</p>
        </div>
    </div>

    <?php if (empty($candidates)): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-search"></i></div>
            <p class="empty-state-title">No matching candidates</p>
            <p class="empty-state-desc mb-0">Try changing the readiness tier or teaching level filter.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Educator</th>
                        <th>Grade Path</th>
                        <th>Evidence Metrics</th>
                        <th>Criteria</th>
                        <th>Readiness Score</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidates as $cand): ?>
                        <?php $tm = $tierMeta[$cand['tier']] ?? $tierMeta['developing']; ?>
                        <tr>
                            <td>
                                <a href="<?= $basePath ?>/teachers/<?= (int)$cand['teacher_id'] ?>" class="fw-semibold text-dark d-block">
                                    <?= htmlspecialchars($cand['teacher_name']) ?>
                                </a>
                                <div class="small text-muted">
                                    <span class="code-tag"><?= htmlspecialchars($cand['teacher_number']) ?></span>
                                    &middot; <?= htmlspecialchars(ucwords(str_replace('_', ' ', $cand['teaching_level']))) ?>
                                    <?= $cand['school_name'] ? ' &middot; ' . htmlspecialchars($cand['school_name']) : '' ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="soft-chip"><?= htmlspecialchars($cand['current_grade_code']) ?></span>
                                    <i class="bi bi-arrow-right small text-muted"></i>
                                    <span class="soft-chip soft-chip-primary fw-bold"><?= htmlspecialchars($cand['next_grade_code']) ?></span>
                                </div>
                                <div class="small text-muted mt-1"><?= htmlspecialchars($cand['suggested_position']) ?></div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2 small">
                                    <span class="soft-chip <?= $cand['avg_rating'] !== null && $cand['avg_rating'] >= 3.5 ? 'soft-chip-success' : '' ?>" title="Average Performance Rating">
                                        <i class="bi bi-star-fill me-1"></i><?= $cand['avg_rating'] !== null ? number_format($cand['avg_rating'], 2) : 'N/A' ?>
                                    </span>
                                    <span class="soft-chip" title="Years of Service">
                                        <i class="bi bi-briefcase me-1"></i><?= number_format($cand['years_of_service'], 1) ?>y
                                    </span>
                                    <span class="soft-chip <?= $cand['attendance_rate'] !== null && $cand['attendance_rate'] >= 85 ? 'soft-chip-info' : '' ?>" title="Attendance Rate">
                                        <i class="bi bi-calendar-check me-1"></i><?= $cand['attendance_rate'] !== null ? number_format($cand['attendance_rate'], 0) . '%' : 'N/A' ?>
                                    </span>
                                    <span class="soft-chip soft-chip-indigo" title="Qualification">
                                        <?= htmlspecialchars($cand['qualification_tier']) ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold small tabular-nums"><?= $cand['criteria_met'] ?> / <?= $cand['criteria_total'] ?></span>
                                <span class="small text-muted d-block">checks met</span>
                            </td>
                            <td style="min-width: 150px;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold tabular-nums" style="color: <?= $tm['color'] ?>;"><?= number_format($cand['score'], 1) ?></span>
                                    <span class="status-pill <?= $tm['pill'] ?>"><?= $tm['label'] ?></span>
                                </div>
                                <div class="capacity-track" style="height: 6px;">
                                    <div class="capacity-fill" style="width: <?= min(100, (int)round($cand['score'])) ?>%; background: <?= $tm['color'] ?>;"></div>
                                </div>
                            </td>
                            <td class="text-end">
                                <?php if ($cand['has_active_promotion']): ?>
                                    <span class="soft-chip soft-chip-warning"><i class="bi bi-hourglass-split me-1"></i>In Queue</span>
                                <?php else: ?>
                                    <a href="<?= $basePath ?>/promotions/create?teacher_id=<?= (int)$cand['teacher_id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-arrow-up-circle me-1"></i> Nominate
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
