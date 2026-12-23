<?php
$basePath = '/teacher-management-system/public';
$hasTeacher = !empty($teacher);

$attendanceStatusClass = static fn(string $s): string => match ($s) {
    'present' => 'status-pill-success',
    'late', 'half_day' => 'status-pill-warning',
    'absent', 'sick' => 'status-pill-danger',
    'on_leave', 'authorized_absence' => 'status-pill-info',
    default => 'status-pill-neutral',
};
$attendanceStatusLabel = static fn(string $s): string => ucwords(str_replace('_', ' ', $s));

// Calendar cell colors per status
$dayColor = static fn(string $s): array => match ($s) {
    'present' => ['bg' => '#ecfdf5', 'border' => '#6ee7b7', 'fg' => '#047857'],
    'late' => ['bg' => '#fffbeb', 'border' => '#fcd34d', 'fg' => '#b45309'],
    'half_day' => ['bg' => '#fefce8', 'border' => '#fde047', 'fg' => '#a16207'],
    'absent' => ['bg' => '#fef2f2', 'border' => '#fca5a5', 'fg' => '#b91c1c'],
    'sick' => ['bg' => '#fdf2f8', 'border' => '#f9a8d4', 'fg' => '#be185d'],
    'on_leave', 'authorized_absence' => ['bg' => '#eff6ff', 'border' => '#93c5fd', 'fg' => '#1d4ed8'],
    default => ['bg' => '#f8fafc', 'border' => '#e2e8f0', 'fg' => '#64748b'],
};

// Month navigation URL builder (keeps admin preview teacher selection)
$previewParam = $isPreviewMode && $teacher ? '&teacher_id=' . (int)$teacher['id'] : '';
$monthUrl = static function (int $m, int $y) use ($basePath, $previewParam): string {
    return "{$basePath}/teacher/attendance?month={$m}&year={$y}{$previewParam}";
};

$stats = $attendanceStats ?? [];
$totalMarked = (int)($stats['total_days'] ?? 0);
$presentDays = (int)($stats['present_days'] ?? 0);
$lateDays = (int)($stats['late_days'] ?? 0);
$halfDays = (int)($stats['half_days'] ?? 0);
$absentDays = (int)($stats['absent_days'] ?? 0);
$leaveDays = (int)($stats['leave_days'] ?? 0) + (int)($stats['sick_days'] ?? 0) + (int)($stats['authorized_days'] ?? 0);
$rate = (float)($attendanceRate ?? 0);

// Calendar geometry
$firstWeekday = (int)date('N', mktime(0, 0, 0, (int)$month, 1, (int)$year)); // 1 = Mon
$daysInMonth = (int)date('t', mktime(0, 0, 0, (int)$month, 1, (int)$year));
$today = date('Y-m-d');
?>

<?php require __DIR__ . '/_preview_bar.php'; ?>

<!-- Page Header -->
<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">My Attendance</h1>
        <p class="dash-subtitle">
            <?= htmlspecialchars($monthLabel) ?> duty records — <?= number_format($totalMarked) ?> day<?= $totalMarked !== 1 ? 's' : '' ?> marked
            <?= $rate > 0 ? ' &middot; ' . number_format($rate, 1) . '% attendance rate' : '' ?>
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $monthUrl($prevMonth, $prevYear) ?>" class="btn btn-white">
            <i class="bi bi-chevron-left me-1"></i> <?= date('M', mktime(0, 0, 0, $prevMonth, 1)) ?>
        </a>
        <?php if (!$isCurrentMonth): ?>
            <a href="<?= $basePath ?>/teacher/attendance<?= $isPreviewMode && $teacher ? '?teacher_id=' . (int)$teacher['id'] : '' ?>" class="btn btn-white">
                <i class="bi bi-calendar-event me-1"></i> This Month
            </a>
        <?php endif; ?>
        <a href="<?= $monthUrl($nextMonth, $nextYear) ?>" class="btn btn-white">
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
                <span class="kpi-icon-tile <?= $rate >= 90 ? 'kpi-icon-success' : ($rate >= 70 ? 'kpi-icon-info' : 'kpi-icon-warning') ?>">
                    <i class="bi bi-clipboard2-data-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span>For <?= htmlspecialchars($monthLabel) ?></span>
                <div class="d-flex align-items-center gap-2">
                    <div class="kpi-progress">
                        <div class="kpi-progress-bar" style="width: <?= min(100, (int)round($rate)) ?>%; background: <?= $rate >= 90 ? '#10b981' : '#2563eb' ?>;"></div>
                    </div>
                    <span class="fw-bold text-dark tabular-nums"><?= min(100, (int)round($rate)) ?>%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Days Recorded</div>
                    <div class="kpi-value"><?= number_format($totalMarked) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-primary"><i class="bi bi-calendar2-check-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span>Entries logged by your school</span>
                <span class="soft-chip soft-chip-info tabular-nums"><?= number_format($presentDays + $lateDays + $halfDays) ?> attended</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Present Days</div>
                    <div class="kpi-value"><?= number_format($presentDays) ?></div>
                </div>
                <span class="kpi-icon-tile kpi-icon-success"><i class="bi bi-person-check-fill"></i></span>
            </div>
            <div class="kpi-footer">
                <span><?= number_format($lateDays) ?> late &middot; <?= number_format($halfDays) ?> half day</span>
                <span class="status-pill <?= ($lateDays + $halfDays) > 0 ? 'status-pill-warning' : 'status-pill-success' ?>">
                    <?= ($lateDays + $halfDays) > 0 ? 'Watch' : 'Clean' ?>
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 fade-in-up">
        <div class="kpi-card">
            <div class="kpi-top">
                <div>
                    <div class="kpi-label">Absences</div>
                    <div class="kpi-value"><?= number_format($absentDays) ?></div>
                </div>
                <span class="kpi-icon-tile <?= $absentDays > 0 ? 'kpi-icon-warning' : 'kpi-icon-success' ?>">
                    <i class="bi bi-person-x-fill"></i>
                </span>
            </div>
            <div class="kpi-footer">
                <span><?= number_format($leaveDays) ?> excused/leave day<?= $leaveDays !== 1 ? 's' : '' ?></span>
                <a href="<?= $basePath ?>/teacher/leave" class="fw-semibold">Leave log <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-xl-4">
    <!-- Month Calendar -->
    <div class="col-xl-5 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title"><?= htmlspecialchars($monthLabel) ?> Calendar</h2>
                    <p class="panel-card-subtitle">Daily attendance status at a glance</p>
                </div>
                <span class="small text-muted"><i class="bi bi-calendar3 me-1"></i><?= $daysInMonth ?> days</span>
            </div>
            <div class="panel-card-body">
                <?php if (!$hasTeacher): ?>
                    <div class="empty-state py-4">
                        <div class="empty-state-icon"><i class="bi bi-calendar-check"></i></div>
                        <p class="empty-state-title">No teacher linked</p>
                        <p class="empty-state-desc mb-0">Attendance records appear once a teacher profile is linked to this portal login.</p>
                    </div>
                <?php else: ?>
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
                            $isToday = $dateKey === $today;
                        ?>
                            <div class="text-center rounded-3 p-2"
                                 style="background: <?= $meta['bg'] ?? '#f8fafc' ?>; border: 1.5px solid <?= $isToday ? '#2563eb' : ($meta['border'] ?? '#e2e8f0') ?>; color: <?= $meta['fg'] ?? '#64748b' ?>; min-height: 52px;"
                                 title="<?= $entry ? htmlspecialchars($attendanceStatusLabel((string)$entry['status'])) : 'No record' ?>">
                                <div class="small fw-bold tabular-nums"><?= $day ?></div>
                                <?php if ($entry): ?>
                                    <div class="small" style="font-size: 0.66rem; line-height: 1.1; margin-top: 2px;">
                                        <?= htmlspecialchars($entry['status'] === 'authorized_absence' ? 'Auth.' : $attendanceStatusLabel((string)$entry['status'])) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top" style="border-color: var(--tms-border-subtle) !important;">
                        <?php foreach (['present', 'late', 'absent', 'on_leave', 'sick'] as $legendStatus):
                            $lm = $dayColor($legendStatus);
                        ?>
                            <span class="d-inline-flex align-items-center gap-1 small text-muted">
                                <span style="width: 10px; height: 10px; border-radius: 3px; background: <?= $lm['border'] ?>; display: inline-block;"></span>
                                <?= htmlspecialchars($attendanceStatusLabel($legendStatus)) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Records Table -->
    <div class="col-xl-7 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Attendance Records</h2>
                    <p class="panel-card-subtitle">Latest entries recorded for you across <?= htmlspecialchars($monthLabel) ?></p>
                </div>
                <span class="small text-muted"><i class="bi bi-list-check me-1"></i><?= count($attendanceRecords ?? []) ?> shown</span>
            </div>
            <?php if (empty($attendanceRecords)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-calendar2-x"></i></div>
                    <p class="empty-state-title">No attendance records</p>
                    <p class="empty-state-desc mb-0">
                        <?= $hasTeacher
                            ? 'No attendance has been marked for you in this month yet. Your school records daily attendance from the administrative console.'
                            : 'Register or link a teacher profile to start tracking attendance.' ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>School &amp; Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendanceRecords as $rec): ?>
                                <tr>
                                    <td class="fw-semibold text-dark tabular-nums">
                                        <?= date('D, M j, Y', strtotime($rec['attendance_date'])) ?>
                                    </td>
                                    <td>
                                        <span class="status-pill <?= $attendanceStatusClass((string)$rec['status']) ?>">
                                            <?= htmlspecialchars($attendanceStatusLabel((string)$rec['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="small tabular-nums text-muted">
                                        <?= !empty($rec['check_in_time']) ? date('h:i A', strtotime($rec['check_in_time'])) : '—' ?>
                                    </td>
                                    <td class="small tabular-nums text-muted">
                                        <?= !empty($rec['check_out_time']) ? date('h:i A', strtotime($rec['check_out_time'])) : '—' ?>
                                    </td>
                                    <td>
                                        <div class="small fw-medium text-dark"><?= htmlspecialchars($rec['school_name'] ?? '') ?></div>
                                        <?php if (!empty($rec['notes'])): ?>
                                            <div class="small text-muted"><?= htmlspecialchars(mb_strimwidth($rec['notes'], 0, 60, '…')) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($rec['recorded_by_name'])): ?>
                                            <div class="small text-muted fst-italic">Recorded by <?= htmlspecialchars($rec['recorded_by_name']) ?></div>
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
