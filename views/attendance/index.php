<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2">
                <i class="bi bi-calendar-check"></i> Attendance Management
            </h1>
            <p class="text-muted">Record and monitor teacher attendance</p>
        </div>
        <div>
            <a href="/teacher-management-system/public/attendance/mark?date=<?= $date ?><?= $selectedSchoolId ? '&school_id=' . $selectedSchoolId : '' ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Mark Attendance
            </a>
            <a href="/teacher-management-system/public/attendance/reports" class="btn btn-outline-secondary">
                <i class="bi bi-file-earmark-bar-graph"></i> Reports
            </a>
        </div>
    </div>
</div>

<!-- Date and School Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/teacher-management-system/public/attendance" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">School (Optional)</label>
                <select name="school_id" class="form-select">
                    <option value="">All Schools</option>
                    <?php foreach ($schools as $school): ?>
                        <option value="<?= $school['id'] ?>" <?= $selectedSchoolId == $school['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($school['school_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <?php
    $totalMarked = array_sum(array_map(fn($s) => $s['count'], $summary));
    $presentCount = $summary['present']['count'] ?? 0;
    $absentCount = $summary['absent']['count'] ?? 0;
    $lateCount = $summary['late']['count'] ?? 0;
    $missingCount = count($missingAttendance);
    ?>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Marked</h6>
                        <h3 class="mb-0"><?= $totalMarked ?></h3>
                    </div>
                    <i class="bi bi-check-circle text-primary" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Present</h6>
                        <h3 class="mb-0 text-success"><?= $presentCount ?></h3>
                    </div>
                    <i class="bi bi-person-check text-success" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Absent</h6>
                        <h3 class="mb-0 text-danger"><?= $absentCount ?></h3>
                    </div>
                    <i class="bi bi-person-x text-danger" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Not Marked</h6>
                        <h3 class="mb-0 text-warning"><?= $missingCount ?></h3>
                    </div>
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Missing Attendance Alert -->
<?php if (!empty($missingAttendance)): ?>
<div class="alert alert-warning" role="alert">
    <h5 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Attendance Not Marked</h5>
    <p class="mb-2">The following teachers don't have attendance marked for <?= date('F d, Y', strtotime($date)) ?>:</p>
    <ul class="mb-0">
        <?php foreach (array_slice($missingAttendance, 0, 10) as $teacher): ?>
            <li>
                <strong><?= htmlspecialchars($teacher['teacher_name']) ?></strong> 
                (<?= htmlspecialchars($teacher['teacher_number']) ?>) - 
                <?= htmlspecialchars($teacher['school_name']) ?>
            </li>
        <?php endforeach; ?>
        <?php if (count($missingAttendance) > 10): ?>
            <li><em>...and <?= count($missingAttendance) - 10 ?> more</em></li>
        <?php endif; ?>
    </ul>
    <hr>
    <a href="/teacher-management-system/public/attendance/mark?date=<?= $date ?><?= $selectedSchoolId ? '&school_id=' . $selectedSchoolId : '' ?>" class="btn btn-sm btn-warning">
        <i class="bi bi-plus"></i> Mark Attendance Now
    </a>
</div>
<?php endif; ?>

<!-- Attendance Records -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Attendance Records for <?= date('F d, Y', strtotime($date)) ?></h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($attendanceRecords)): ?>
            <div class="text-center py-5">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No attendance records for this date</p>
                <a href="/teacher-management-system/public/attendance/mark?date=<?= $date ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Mark Attendance
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Teacher</th>
                            <th>School</th>
                            <th>Status</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Notes</th>
                            <th>Recorded By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendanceRecords as $record): ?>
                            <tr>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($record['teacher_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($record['teacher_number']) ?></small>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($record['school_name']) ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $record['status'] === 'present' ? 'success' : 
                                        ($record['status'] === 'absent' ? 'danger' : 
                                        ($record['status'] === 'late' ? 'warning' : 
                                        ($record['status'] === 'on_leave' ? 'info' : 'secondary'))) 
                                    ?>">
                                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $record['status']))) ?>
                                    </span>
                                </td>
                                <td><?= $record['check_in_time'] ? date('h:i A', strtotime($record['check_in_time'])) : '-' ?></td>
                                <td><?= $record['check_out_time'] ? date('h:i A', strtotime($record['check_out_time'])) : '-' ?></td>
                                <td><small><?= htmlspecialchars($record['notes'] ?: '-') ?></small></td>
                                <td><small><?= htmlspecialchars($record['recorded_by_name'] ?: 'System') ?></small></td>
                                <td>
                                    <a href="/teacher-management-system/public/attendance/<?= $record['id'] ?>/edit" 
                                       class="btn btn-sm btn-outline-primary"
                                       data-bs-toggle="tooltip"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="/teacher-management-system/public/attendance/teacher/<?= $record['teacher_id'] ?>" 
                                       class="btn btn-sm btn-outline-secondary"
                                       data-bs-toggle="tooltip"
                                       title="Teacher history">
                                        <i class="bi bi-calendar-range"></i>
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
