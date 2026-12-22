<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Attendance Reports</h2>
    <a href="/reports" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Options</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="/reports/attendance">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Date From</label>
                    <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date To</label>
                    <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="present" <?= ($filters['status'] ?? '') === 'present' ? 'selected' : '' ?>>Present</option>
                        <option value="absent" <?= ($filters['status'] ?? '') === 'absent' ? 'selected' : '' ?>>Absent</option>
                        <option value="late" <?= ($filters['status'] ?? '') === 'late' ? 'selected' : '' ?>>Late</option>
                        <option value="sick_leave" <?= ($filters['status'] ?? '') === 'sick_leave' ? 'selected' : '' ?>>Sick Leave</option>
                        <option value="annual_leave" <?= ($filters['status'] ?? '') === 'annual_leave' ? 'selected' : '' ?>>Annual Leave</option>
                        <option value="official_duty" <?= ($filters['status'] ?? '') === 'official_duty' ? 'selected' : '' ?>>Official Duty</option>
                        <option value="unpaid_leave" <?= ($filters['status'] ?? '') === 'unpaid_leave' ? 'selected' : '' ?>>Unpaid Leave</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($filters['date_from']) && !empty($filters['date_to'])): ?>
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success"><?= $summary['present'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Present</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-danger"><?= $summary['absent'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Absent</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning"><?= $summary['late'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Late</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-info"><?= $summary['on_leave'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">On Leave</p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Attendance Records (<?= count($records) ?> records)</h5>
        <?php if (!empty($filters['date_from']) && !empty($filters['date_to'])): ?>
            <a href="/reports/attendance/export?<?= http_build_query($filters ?? []) ?>" class="btn btn-success btn-sm">
                <i class="bi bi-download"></i> Export CSV
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (empty($filters['date_from']) || empty($filters['date_to'])): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Please select a date range to view attendance records.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Teacher</th>
                            <th>Teacher #</th>
                            <th>School</th>
                            <th>Status</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($records)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No attendance records found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($records as $record): ?>
                                <?php
                                    $status_badge_map = [
                                        'present' => 'bg-success',
                                        'absent' => 'bg-danger',
                                        'late' => 'bg-warning',
                                        'sick_leave' => 'bg-info',
                                        'annual_leave' => 'bg-info',
                                        'official_duty' => 'bg-primary',
                                        'unpaid_leave' => 'bg-secondary'
                                    ];
                                    $badge_class = $status_badge_map[$record['status']] ?? 'bg-secondary';
                                ?>
                                <tr>
                                    <td><?= date('M d, Y', strtotime($record['attendance_date'])) ?></td>
                                    <td><?= htmlspecialchars($record['teacher_name']) ?></td>
                                    <td><?= htmlspecialchars($record['teacher_number']) ?></td>
                                    <td><?= htmlspecialchars($record['school_name']) ?></td>
                                    <td><span class="badge <?= $badge_class ?>"><?= ucfirst(str_replace('_', ' ', $record['status'])) ?></span></td>
                                    <td><?= $record['time_in'] ? date('h:i A', strtotime($record['time_in'])) : '-' ?></td>
                                    <td><?= $record['time_out'] ? date('h:i A', strtotime($record['time_out'])) : '-' ?></td>
                                    <td><?= $record['notes'] ? htmlspecialchars($record['notes']) : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
