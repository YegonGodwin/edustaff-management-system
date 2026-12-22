<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/attendance">Attendance</a></li>
            <li class="breadcrumb-item active">Mark Attendance</li>
        </ol>
    </nav>
    <h1 class="h2">
        <i class="bi bi-calendar-check"></i> Mark Attendance
    </h1>
    <p class="text-muted">Record attendance for <?= date('F d, Y', strtotime($date)) ?></p>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/teacher-management-system/public/attendance/mark" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">School</label>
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
                    <i class="bi bi-search"></i> Load Teachers
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (empty($teachers)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> 
        <?php if ($selectedSchoolId): ?>
            All teachers from this school have attendance marked for this date.
        <?php else: ?>
            All active teachers have attendance marked for this date, or no active deployments found.
        <?php endif; ?>
        <a href="/teacher-management-system/public/attendance?date=<?= $date ?>" class="alert-link">View Records</a>
    </div>
<?php else: ?>
    <!-- Attendance Form -->
    <form method="POST" action="/teacher-management-system/public/attendance/store" id="attendanceForm">
        <input type="hidden" name="attendance_date" value="<?= htmlspecialchars($date) ?>">
        
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Teachers Requiring Attendance (<?= count($teachers) ?>)</h5>
                <div>
                    <button type="button" class="btn btn-sm btn-light" onclick="markAllAs('present')">
                        <i class="bi bi-check-all"></i> Mark All Present
                    </button>
                    <button type="button" class="btn btn-sm btn-light" onclick="markAllAs('absent')">
                        <i class="bi bi-x-circle"></i> Mark All Absent
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 25%;">Teacher</th>
                                <th style="width: 20%;">School</th>
                                <th style="width: 15%;">Status *</th>
                                <th style="width: 12%;">Check In</th>
                                <th style="width: 12%;">Check Out</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($teachers as $teacher): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($teacher['teacher_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($teacher['teacher_number']) ?></small>
                                    </td>
                                    <td><small><?= htmlspecialchars($teacher['school_name']) ?></small></td>
                                    <td>
                                        <input type="hidden" name="attendance[<?= $teacher['id'] ?>][school_id]" value="<?= $teacher['school_id'] ?>">
                                        <select name="attendance[<?= $teacher['id'] ?>][status]" 
                                                class="form-select form-select-sm status-select"
                                                data-teacher-id="<?= $teacher['id'] ?>">
                                            <option value="">Select...</option>
                                            <option value="present">Present</option>
                                            <option value="absent">Absent</option>
                                            <option value="late">Late</option>
                                            <option value="half_day">Half Day</option>
                                            <option value="on_leave">On Leave</option>
                                            <option value="sick">Sick</option>
                                            <option value="authorized_absence">Authorized Absence</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="time" 
                                               name="attendance[<?= $teacher['id'] ?>][check_in_time]" 
                                               class="form-control form-control-sm"
                                               id="check_in_<?= $teacher['id'] ?>">
                                    </td>
                                    <td>
                                        <input type="time" 
                                               name="attendance[<?= $teacher['id'] ?>][check_out_time]" 
                                               class="form-control form-control-sm"
                                               id="check_out_<?= $teacher['id'] ?>">
                                    </td>
                                    <td>
                                        <input type="text" 
                                               name="attendance[<?= $teacher['id'] ?>][notes]" 
                                               class="form-control form-control-sm"
                                               placeholder="Optional notes...">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">* Status is required for each teacher</small>
                    <div>
                        <a href="/teacher-management-system/public/attendance" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Save Attendance
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
<?php endif; ?>

<script>
// Mark all teachers with specific status
function markAllAs(status) {
    document.querySelectorAll('.status-select').forEach(select => {
        select.value = status;
        
        // Auto-fill check-in time for present teachers
        if (status === 'present') {
            const teacherId = select.dataset.teacherId;
            const checkInInput = document.getElementById(`check_in_${teacherId}`);
            if (checkInInput && !checkInInput.value) {
                checkInInput.value = '<?= date('H:i') ?>';
            }
        }
    });
}

// Form validation
document.getElementById('attendanceForm')?.addEventListener('submit', function(e) {
    let hasSelection = false;
    document.querySelectorAll('.status-select').forEach(select => {
        if (select.value) {
            hasSelection = true;
        }
    });
    
    if (!hasSelection) {
        e.preventDefault();
        alert('Please mark attendance status for at least one teacher');
        return false;
    }
});

// Auto-fill current time when status is selected
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const teacherId = this.dataset.teacherId;
        const checkInInput = document.getElementById(`check_in_${teacherId}`);
        
        if (this.value === 'present' && checkInInput && !checkInInput.value) {
            checkInInput.value = '<?= date('H:i') ?>';
        }
    });
});
</script>
