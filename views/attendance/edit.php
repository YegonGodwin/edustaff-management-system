<?php
$basePath = '/teacher-management-system/public';
$statusClass = static fn(string $s): string => match ($s) {
    'present' => 'status-pill-success',
    'late', 'half_day' => 'status-pill-warning',
    'absent', 'sick' => 'status-pill-danger',
    'on_leave', 'authorized_absence' => 'status-pill-info',
    default => 'status-pill-neutral',
};
$validStatuses = ['present', 'absent', 'late', 'half_day', 'on_leave', 'sick', 'authorized_absence'];
$current = in_array((string)($attendance['status'] ?? ''), $validStatuses, true) ? (string)$attendance['status'] : 'present';
?>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Edit Attendance Record</h1>
        <p class="dash-subtitle">
            <strong><?= htmlspecialchars(($attendance['teacher_name'] ?? '')) ?></strong>
            <span class="code-tag ms-2"><?= htmlspecialchars($attendance['teacher_number'] ?? '') ?></span>
            &middot; <?= date('D, F j, Y', strtotime($attendance['attendance_date'])) ?>
        </p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/attendance?date=<?= urlencode($attendance['attendance_date']) ?>" class="btn btn-white">
            <i class="bi bi-arrow-left me-1"></i> Back to Day
        </a>
    </div>
</div>

<div class="row g-3 g-xl-4">
    <div class="col-xl-8 fade-in-up">
        <div class="panel-card">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Record Details</h2>
                    <p class="panel-card-subtitle">Correct status, times, or notes for this entry</p>
                </div>
                <span class="status-pill <?= $statusClass($current) ?>"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $current))) ?></span>
            </div>
            <div class="panel-card-body">
                <form method="POST" action="<?= $basePath ?>/attendance/<?= (int)$attendance['id'] ?>/update">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <?php foreach ($validStatuses as $option): ?>
                                    <option value="<?= $option ?>" <?= $current === $option ? 'selected' : '' ?>>
                                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $option))) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Check In</label>
                            <input type="time" name="check_in_time" class="form-control"
                                   value="<?= htmlspecialchars($attendance['check_in_time'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Check Out</label>
                            <input type="time" name="check_out_time" class="form-control"
                                   value="<?= htmlspecialchars($attendance['check_out_time'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"
                                      placeholder="Optional correction note..."><?= htmlspecialchars($attendance['notes'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="<?= $basePath ?>/attendance?date=<?= urlencode($attendance['attendance_date']) ?>" class="btn btn-white">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-4 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Entry Context</h2>
                    <p class="panel-card-subtitle">Read-only audit details</p>
                </div>
            </div>
            <div class="panel-card-body d-flex flex-column gap-3">
                <div>
                    <div class="small text-muted fw-semibold">Teacher</div>
                    <div class="small fw-bold text-dark mt-1">
                        <?= htmlspecialchars(($attendance['teacher_name'] ?? '') ?: '—') ?>
                    </div>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">School</div>
                    <div class="small fw-bold text-dark mt-1"><?= htmlspecialchars($attendance['school_name'] ?? '—') ?></div>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Attendance Date</div>
                    <div class="small fw-bold text-dark mt-1 tabular-nums"><?= date('F j, Y', strtotime($attendance['attendance_date'])) ?></div>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Originally Recorded By</div>
                    <div class="small fw-bold text-dark mt-1"><?= htmlspecialchars(($attendance['recorded_by_name'] ?? '') ?: 'System') ?></div>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Record Created</div>
                    <div class="small fw-bold text-dark mt-1 tabular-nums">
                        <?= !empty($attendance['created_at']) ? date('M j, Y h:i A', strtotime($attendance['created_at'])) : '—' ?>
                    </div>
                </div>
                <a href="<?= $basePath ?>/attendance/teacher/<?= (int)$attendance['teacher_id'] ?>"
                   class="btn btn-white btn-sm mt-auto">
                    <i class="bi bi-calendar-range me-1"></i> Full Teacher History
                </a>
            </div>
        </div>
    </div>
</div>
