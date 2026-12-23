<?php
$basePath = '/teacher-management-system/public';

$statusClass = static fn(string $s): string => match ($s) {
    'present' => 'status-pill-success',
    'late', 'half_day' => 'status-pill-warning',
    'absent', 'sick' => 'status-pill-danger',
    'on_leave', 'authorized_absence' => 'status-pill-info',
    default => 'status-pill-neutral',
};
$statusLabel = static fn(string $s): string => ucwords(str_replace('_', ' ', $s));
$statInt = static fn($v): int => (int)($v ?? 0);

$typeLabels = ['summary' => 'Summary', 'detailed' => 'Detailed Records', 'absenteeism' => 'Absenteeism Watch'];
$typeMeta = $typeLabels[$reportType] ?? 'Summary';
?>

<!-- Page Header -->
<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Attendance Reports</h1>
        <p class="dash-subtitle">
            <?= htmlspecialchars($typeMeta) ?> &middot; <?= htmlspecialchars($startDate) ?> to <?= htmlspecialchars($endDate) ?>
            <?= $selectedSchoolId ? ' &middot; filtered school' : ' &middot; all schools' ?>
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/attendance" class="btn btn-white">
            <i class="bi bi-calendar3 me-1"></i> Daily Console
        </a>
        <a href="<?= $basePath ?>/attendance/mark" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Mark Attendance
        </a>
    </div>
</div>

<!-- Filter Toolbar -->
<div class="panel-card mb-4 fade-in-up">
    <div class="panel-card-body py-3">
        <form method="GET" action="<?= $basePath ?>/attendance/reports" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Report Type</label>
                <select name="type" class="form-select">
                    <option value="summary" <?= $reportType === 'summary' ? 'selected' : '' ?>>Summary</option>
                    <option value="detailed" <?= $reportType === 'detailed' ? 'selected' : '' ?>>Detailed Records</option>
                    <option value="absenteeism" <?= $reportType === 'absenteeism' ? 'selected' : '' ?>>Absenteeism Watch</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-semibold text-muted mb-1">From</label>
                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($startDate) ?>">
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-semibold text-muted mb-1">To</label>
                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($endDate) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">School</label>
                <select name="school_id" class="form-select">
                    <option value="">All Schools</option>
                    <?php foreach ($schools as $school): ?>
                        <option value="<?= (int)$school['id'] ?>" <?= $selectedSchoolId == $school['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($school['school_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i></button>
            </div>
        </form>
    </div>
</div>

<?php if ($reportType === 'summary'): ?>
    <?php
    $totalRecords = $statInt($reportData['total_records'] ?? 0);
    $presentCount = $statInt($reportData['present'] ?? 0);
    $absentCount = $statInt($reportData['absent'] ?? 0);
    $lateCount = $statInt($reportData['late'] ?? 0);
    ?>
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3 fade-in-up">
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">Records</div>
                        <div class="kpi-value"><?= number_format($totalRecords) ?></div>
                    </div>
                    <span class="kpi-icon-tile kpi-icon-primary"><i class="bi bi-list-check"></i></span>
                </div>
                <div class="kpi-footer">
                    <span><?= number_format($statInt($reportData['total_teachers'] ?? 0)) ?> teacher(s)</span>
                    <span class="soft-chip soft-chip-info tabular-nums"><?= number_format($statInt($reportData['total_days'] ?? 0)) ?> day(s)</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3 fade-in-up">
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">Present Entries</div>
                        <div class="kpi-value"><?= number_format($presentCount) ?></div>
                    </div>
                    <span class="kpi-icon-tile kpi-icon-success"><i class="bi bi-person-check-fill"></i></span>
                </div>
                <div class="kpi-footer">
                    <span><?= number_format($statInt($reportData['half_day'] ?? 0)) ?> half day</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3 fade-in-up">
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">Absent Entries</div>
                        <div class="kpi-value"><?= number_format($absentCount) ?></div>
                    </div>
                    <span class="kpi-icon-tile <?= $absentCount > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>"><i class="bi bi-person-x-fill"></i></span>
                </div>
                <div class="kpi-footer">
                    <span><?= number_format($statInt($reportData['authorized_absence'] ?? 0)) ?> authorized</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3 fade-in-up">
            <div class="kpi-card">
                <div class="kpi-top">
                    <div>
                        <div class="kpi-label">Late / Leave / Sick</div>
                        <div class="kpi-value"><?= number_format($lateCount + $statInt($reportData['on_leave'] ?? 0) + $statInt($reportData['sick'] ?? 0)) ?></div>
                    </div>
                    <span class="kpi-icon-tile kpi-icon-info"><i class="bi bi-clock-history"></i></span>
                </div>
                <div class="kpi-footer">
                    <span><?= number_format($lateCount) ?> late &middot; <?= number_format($statInt($reportData['on_leave'] ?? 0)) ?> leave &middot; <?= number_format($statInt($reportData['sick'] ?? 0)) ?> sick</span>
                </div>
            </div>
        </div>
    </div>
<?php elseif ($reportType === 'detailed'): ?>
    <div class="panel-card fade-in-up">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Detailed Records</h2>
                <p class="panel-card-subtitle"><?= count($reportData) ?> record(s) in range</p>
            </div>
        </div>
        <?php if (empty($reportData)): ?>
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-calendar2-x"></i></div>
                <p class="empty-state-title">No records found</p>
                <p class="empty-state-desc mb-0">No attendance was recorded in the selected range and filters.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Teacher</th>
                            <th>School</th>
                            <th>Status</th>
                            <th>Check In / Out</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportData as $rec): ?>
                            <tr>
                                <td class="fw-semibold text-dark tabular-nums"><?= date('M j, Y', strtotime($rec['attendance_date'])) ?></td>
                                <td>
                                    <a href="<?= $basePath ?>/attendance/teacher/<?= (int)$rec['teacher_id'] ?>" class="fw-semibold text-dark d-block">
                                        <?= htmlspecialchars($rec['teacher_name'] ?? '') ?>
                                    </a>
                                    <span class="code-tag"><?= htmlspecialchars($rec['teacher_number'] ?? '') ?></span>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($rec['school_name'] ?? '') ?></td>
                                <td><span class="status-pill <?= $statusClass((string)$rec['status']) ?>"><?= htmlspecialchars($statusLabel((string)$rec['status'])) ?></span></td>
                                <td class="small tabular-nums text-muted">
                                    <?= !empty($rec['check_in_time']) ? date('h:i A', strtotime($rec['check_in_time'])) : '—' ?>
                                    / <?= !empty($rec['check_out_time']) ? date('h:i A', strtotime($rec['check_out_time'])) : '—' ?>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($rec['recorded_by_name'] ?? 'System') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="panel-card fade-in-up">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Absenteeism Watch</h2>
                <p class="panel-card-subtitle">Teachers with absences or lateness in the selected range</p>
            </div>
        </div>
        <?php if (empty($reportData)): ?>
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-shield-check"></i></div>
                <p class="empty-state-title">No absenteeism flagged</p>
                <p class="empty-state-desc mb-0">No teacher has an absent or late entry in this range.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Teacher</th>
                            <th>School</th>
                            <th class="text-end">Marked Days</th>
                            <th class="text-end">Absences</th>
                            <th class="text-end">Late</th>
                            <th class="text-end">Sick</th>
                            <th class="text-end">Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportData as $row):
                            $marked = $statInt($row['total_marked']);
                            $absences = $statInt($row['absent_days']);
                            $lateCount = $statInt($row['late_days']);
                            $flagged = $absences + $lateCount + $statInt($row['sick_days']);
                            $pct = $marked > 0 ? min(100, (int)round(($flagged / $marked) * 100)) : 0;
                        ?>
                            <tr>
                                <td>
                                    <a href="<?= $basePath ?>/attendance/teacher/<?= (int)$row['teacher_id'] ?>" class="fw-semibold text-dark d-block">
                                        <?= htmlspecialchars($row['teacher_name'] ?? '') ?>
                                    </a>
                                    <span class="code-tag"><?= htmlspecialchars($row['teacher_number'] ?? '') ?></span>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($row['school_name'] ?? '') ?></td>
                                <td class="text-end tabular-nums"><?= number_format($marked) ?></td>
                                <td class="text-end tabular-nums fw-semibold <?= $absences > 0 ? 'text-danger' : 'text-muted' ?>"><?= number_format($absences) ?></td>
                                <td class="text-end tabular-nums"><?= number_format($lateCount) ?></td>
                                <td class="text-end tabular-nums"><?= number_format($statInt($row['sick_days'])) ?></td>
                                <td class="text-end">
                                    <div class="d-flex align-items-center gap-2 justify-content-end">
                                        <div class="kpi-progress" style="min-width: 70px;">
                                            <div class="kpi-progress-bar" style="width: <?= $pct ?>%; background: <?= $pct >= 30 ? '#ef4444' : '#f59e0b' ?>;"></div>
                                        </div>
                                        <span class="small fw-bold tabular-nums text-dark"><?= $pct ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
