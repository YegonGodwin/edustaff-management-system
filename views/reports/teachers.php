<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Teacher Reports</h2>
    <a href="/reports" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Options</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="/reports/teachers">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Level</label>
                    <select name="level" class="form-select">
                        <option value="">All Levels</option>
                        <option value="primary" <?= ($filters['level'] ?? '') === 'primary' ? 'selected' : '' ?>>Primary</option>
                        <option value="secondary" <?= ($filters['level'] ?? '') === 'secondary' ? 'selected' : '' ?>>Secondary</option>
                        <option value="tertiary" <?= ($filters['level'] ?? '') === 'tertiary' ? 'selected' : '' ?>>Tertiary</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($filters['subject'] ?? '') ?>" placeholder="e.g., Mathematics">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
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

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Teacher List (<?= count($teachers) ?> records)</h5>
        <a href="/reports/teachers/export?<?= http_build_query($filters ?? []) ?>" class="btn btn-success btn-sm">
            <i class="bi bi-download"></i> Export CSV
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Teacher #</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Level</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Current School</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($teachers)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No teachers found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($teachers as $teacher): ?>
                            <tr>
                                <td><?= htmlspecialchars($teacher['teacher_number']) ?></td>
                                <td><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></td>
                                <td><?= htmlspecialchars($teacher['email']) ?></td>
                                <td><?= htmlspecialchars($teacher['phone']) ?></td>
                                <td><span class="badge bg-info"><?= ucfirst($teacher['level']) ?></span></td>
                                <td><?= htmlspecialchars($teacher['subject_specialization']) ?></td>
                                <td>
                                    <?php if ($teacher['status'] === 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $teacher['school_name'] ? htmlspecialchars($teacher['school_name']) : '<em class="text-muted">Not deployed</em>' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
