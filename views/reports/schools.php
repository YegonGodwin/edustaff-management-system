<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>School Reports</h2>
    <a href="/reports" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Options</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="/reports/schools">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">School Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="primary" <?= ($filters['type'] ?? '') === 'primary' ? 'selected' : '' ?>>Primary</option>
                        <option value="secondary" <?= ($filters['type'] ?? '') === 'secondary' ? 'selected' : '' ?>>Secondary</option>
                        <option value="tertiary" <?= ($filters['type'] ?? '') === 'tertiary' ? 'selected' : '' ?>>Tertiary</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Region</label>
                    <input type="text" name="region" class="form-control" value="<?= htmlspecialchars($filters['region'] ?? '') ?>" placeholder="e.g., Central">
                </div>
                <div class="col-md-4">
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
        <h5 class="mb-0">School List (<?= count($schools) ?> records)</h5>
        <a href="/reports/schools/export?<?= http_build_query($filters ?? []) ?>" class="btn btn-success btn-sm">
            <i class="bi bi-download"></i> Export CSV
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>School Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Region</th>
                        <th>District</th>
                        <th>Teacher Capacity</th>
                        <th>Current Staff</th>
                        <th>Vacancy Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schools)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No schools found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schools as $school): ?>
                            <?php 
                                $capacity = (int)$school['teacher_capacity'];
                                $current = (int)$school['current_staff'];
                                $vacancy_rate = $capacity > 0 ? (($capacity - $current) / $capacity * 100) : 0;
                                
                                // Color code based on vacancy rate
                                $badge_class = 'bg-success';
                                if ($vacancy_rate > 20) $badge_class = 'bg-warning';
                                if ($vacancy_rate > 40) $badge_class = 'bg-danger';
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($school['school_code']) ?></td>
                                <td><?= htmlspecialchars($school['name']) ?></td>
                                <td><span class="badge bg-info"><?= ucfirst($school['type']) ?></span></td>
                                <td><?= htmlspecialchars($school['region']) ?></td>
                                <td><?= htmlspecialchars($school['district']) ?></td>
                                <td><?= $capacity ?></td>
                                <td><?= $current ?></td>
                                <td><span class="badge <?= $badge_class ?>"><?= number_format($vacancy_rate, 1) ?>%</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
