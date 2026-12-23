<?php
$basePath = '/teacher-management-system/public';

$statInt = static fn($v): int => (int)($v ?? 0);
$statusClass = static fn(string $s): string => match ($s) {
    'present' => 'status-pill-success',
    'late', 'half_day' => 'status-pill-warning',
    'absent', 'sick' => 'status-pill-danger',
    'on_leave', 'authorized_absence' => 'status-pill-info',
    default => 'status-pill-neutral',
};
$statusLabel = static fn(string $s): string => ucwords(str_replace('_', ' ', $s));

$dayColor = static fn(string $s): array => match ($s) {
    'present' => ['bg' => '#ecfdf5', 'border' => '#6ee7b7', 'fg' => '#047857'],
    'late' => ['bg' => '#fffbeb', 'border' => '#fcd34d', 'fg' => '#b45309'],
    'half_day' => ['bg' => '#fefce8', 'border' => '#fde047', 'fg' => '#a16207'],
    'absent' => ['bg' => '#fef2f2', 'border' => '#fca5a5', 'fg' => '#b91c1c'],
    'sick' => ['bg' => '#fdf2f8', 'border' => '#f9a8d4', 'fg' => '#be185d'],
    'on_leave', 'authorized_absence' => ['bg' => '#eff6ff', 'border' => '#93c5fd', 'fg' => '#1d4ed8'],
    default => ['bg' => '#f8fafc', 'border' => '#e2e8f0', 'fg' => '#64748b'],
};

$total = $statInt($stats['total_days'] ?? 0);
$present = $statInt($stats['present_days'] ?? 0);
$absent = $statInt($stats['absent_days'] ?? 0);
$late = $statInt($stats['late_days'] ?? 0);
$half = $statInt($stats['half_days'] ?? 0);
$leave = $statInt($stats['leave_days'] ?? 0);
$sick = $statInt($stats['sick_days'] ?? 0);
$authorized = $statInt($stats['authorized_days'] ?? 0);
$rate = (float)($attendanceRate ?? 0);

$prevMonth = (int)$month === 1 ? 12 : (int)$month - 1;
$prevYear = (int)$month === 1 ? (int)$year - 1 : (int)$year;
$nextMonth = (int)$month === 12 ? 1 : (int)$month + 1;
$nextYear = (int)$month === 12 ? (int)$year + 1 : (int)$year;

$firstWeekday = (int)date('N', mktime(0, 0, 0, (int)$month, 1, (int)$year));
$daysInMonth = (int)date('t', mktime(0, 0, 0, (int)$month, 1, (int)$year));
$monthLabel = date('F Y', mktime(0, 0, 0, (int)$month, 1, (int)$year));
$teacherId = (int)$teacher['id'];
$today = date('Y-m-d');
?>

<!-- Page Header -->
<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Attendance History</h1>
        <p class="dash-subtitle">
            <strong><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></strong>
            <span class="code-tag ms-2"><?= htmlspecialchars($teacher['teacher_number']) ?></span>
            &middot; <?= htmlspecialchars($monthLabel) ?> &middot; <?= number_format($rate, 1) ?>% rate
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/attendance/teacher/<?= $teacherId ?>?month=<?= $prevMonth ?>&year=<?= $prevYear ?>" class="btn btn-white">
            <i class="bi bi-chevron-left me-1"></i> <?= date('M', mktime(0, 0, 0, $prevMonth, 1)) ?>
        </a>
        <a href="<?= $basePath ?>/attendance" class="btn btn-white">
            <i class="bi bi-calendar3 me-1"></i> Daily Console
        </a>
        <a href="<?= $basePath ?>/attendance/teacher/<?= $teacherId ?>?month=<?= $nextMonth ?>&year=<?= $nextYear ?>" class="btn btn-white">
            <?= date('M', mktime(0, 0, 0, $nextMonth, 1)) ?> <i class="bi bi-chevron-right ms-1"></i>
        </a>
    </div>
</div>

<!-- KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Attendance Rate</div>
                    <div class="kpi-value"><?= number_format($rate, 1) ?><span class="fs-6 text-muted ms-1">%</span></div>
                </div>
                <span class="kpi-icon-tile <?= $rate >= 90 ? 'kpi-icon-success' : 'kpi-icon-warning' ?>"><i class="bi bi-clipboard2-data-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= htmlspecialchars($monthLabel) ?></span>
                <span class="fw-bold text-dark tabular-nums"><?= number_format($total) ?> d recorded</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Present</div>
                    <div class="kpi-value"><?= number_format($present) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-success"><i class="bi bi-person-check-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= number_format($late) ?> late &middot; <?= number_format($half) ?> half day</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Absent</div>
                    <div class="kpi-value"><?= number_format($absent) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $absent > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>"><i class="bi bi-person-x-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= number_format($sick) ?> sick day(s)</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Leave / Authorized</div>
                    <div class="kpi-value"><?= number_format($leave + $authorized) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-info"><i class="bi bi-calendar2-week-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= number_format($leave) ?> on leave &middot; <?= number_format($authorized) ?> authorized</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-xl-4">
    <!-- Calendar -->
    <div class="col-xl-5 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title"><?= htmlspecialchars($monthLabel) ?> Calendar</h2>
                    <p class="panel-card-subtitle">Daily status recorded for this teacher</p>
                </div>
            </div>
            <div class="panel-card-body">
                <div class="d-grid gap-1" style="grid-template-columns: repeat(7, 1fr);">
                    <?php foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $wd): ?>
                        <div class="text-center small fw-semibold text-muted pb-1"><?= $wd ?></div>
                    <?php endforeach; ?>
                    <?php for ($i = 1; $i < $firstWeekday; $i++): ?>
                        <div></div>
                    <?php endfor; ?>
                    <?php for ($day = 1; $day <= $daysInMonth; $day++):
                        $dateKey = sprintf('%04d-%02d-%02d', (int)$year, (int)$month, $day);
                        $entry = $calendar[$dateKey] ?? null;
                        $meta = $entry ? $dayColor((string)$entry['status']) : null;
                    ?>
                        <div class="text-center rounded-3 p-2"
                             style="background: <?= $meta['bg'] ?? '#f8fafc' ?>; border: 1.5px solid <?= ($dateKey === $today) ? '#2563eb' : ($meta['border'] ?? '#e2e8f0') ?>; color: <?= $meta['fg'] ?? '#64748b' ?>; min-height: 52px;">
                            <div class="small fw-bold tabular-nums"><?= $day ?></div>
                            <?php if ($entry): ?>
                                <div class="small" style="font-size: 0.66rem; line-height: 1.1; margin-top: 2px;">
                                    <?= htmlspecialchars($statusLabel((string)$entry['status'])) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Records Table -->
    <div class="col-xl-7 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Records</h2>
                    <p class="panel-card-subtitle"><?= count($records) ?> entr<?= count($records) === 1 ? 'y' : 'ies' ?> for <?= htmlspecialchars($monthLabel) ?></p>
                </div>
                <span class="small text-muted tabular-nums"><?= htmlspecialchars($startDate) ?> &rarr; <?= htmlspecialchars($endDate) ?></span>
            </div>
            <?php if (empty($records)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-calendar2-x"></i></div>
                    <p class="empty-state-title">No records this month</p>
                    <p class="empty-state-desc mb-0">No attendance was marked for this teacher during the selected month.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>School</th>
                                <th>Status</th>
                                <th>Check In / Out</th>
                                <th>Recorded By</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $rec): ?>
                                <tr>
                                    <td class="fw-semibold text-dark tabular-nums"><?= date('D, M j, Y', strtotime($rec['attendance_date'])) ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($rec['school_name'] ?? '') ?></td>
                                    <td>
                                        <span class="status-pill <?= $statusClass((string)$rec['status']) ?>">
                                            <?= htmlspecialchars($statusLabel((string)$rec['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="small tabular-nums text-muted">
                                        <?= !empty($rec['check_in_time']) ? date('h:i A', strtotime($rec['check_in_time'])) : '—' ?>
                                        / <?= !empty($rec['check_out_time']) ? date('h:i A', strtotime($rec['check_out_time'])) : '—' ?>
                                    </td>
                                    <td class="small text-muted"><?= htmlspecialchars($rec['recorded_by_name'] ?? 'System') ?></td>
                                    <td class="text-end">
                                        <a href="<?= $basePath ?>/attendance/<?= (int)$rec['id'] ?>/edit" class="btn btn-white btn-sm" title="Edit record">
                                            <i class="bi bi-pencil"></i>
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
