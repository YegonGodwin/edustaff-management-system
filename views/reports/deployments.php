<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Deployment Reports</h2>
    <a href="/reports" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Options</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="/reports/deployments">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Date From</label>
                    <input type="date" name="start_date_from" class="form-control" value="<?= htmlspecialchars($filters['start_date_from'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Date To</label>
                    <input type="date" name="start_date_to" class="form-control" value="<?= htmlspecialchars($filters['start_date_to'] ?? '') ?>">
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
        <h5 class="mb-0">Deployment List (<?= count($deployments) ?> records)</h5>
        <a href="/reports/deployments/export?<?= http_build_query($filters ?? []) ?>" class="btn btn-success btn-sm">
            <i class="bi bi-download"></i> Export CSV
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Teacher</th>
                        <th>Teacher #</th>
                        <th>School</th>
                        <th>School Code</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($deployments)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No deployments found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deployments as $deployment): ?>
                            <?php
                                $start = new DateTime($deployment['start_date']);
                                $end = $deployment['end_date'] ? new DateTime($deployment['end_date']) : new DateTime();
                                $duration = $start->diff($end);
                                $duration_text = $duration->y > 0 ? $duration->y . 'y ' : '';
                                $duration_text .= $duration->m > 0 ? $duration->m . 'm ' : '';
                                $duration_text .= $duration->d . 'd';
                                
                                // Status badge
                                $badge_map = [
                                    'pending' => 'bg-warning',
                                    'approved' => 'bg-info',
                                    'active' => 'bg-success',
                                    'completed' => 'bg-secondary'
                                ];
                                $badge_class = $badge_map[$deployment['status']] ?? 'bg-secondary';
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($deployment['teacher_name']) ?></td>
                                <td><?= htmlspecialchars($deployment['teacher_number']) ?></td>
                                <td><?= htmlspecialchars($deployment['school_name']) ?></td>
                                <td><?= htmlspecialchars($deployment['school_code']) ?></td>
                                <td><?= date('M d, Y', strtotime($deployment['start_date'])) ?></td>
                                <td><?= $deployment['end_date'] ? date('M d, Y', strtotime($deployment['end_date'])) : '<em class="text-muted">Ongoing</em>' ?></td>
                                <td><span class="badge <?= $badge_class ?>"><?= ucfirst($deployment['status']) ?></span></td>
                                <td><?= $duration_text ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
