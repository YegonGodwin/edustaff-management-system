<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Performance Reports</h2>
    <a href="/reports" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Options</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="/reports/performance">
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
                    <label class="form-label">Min Rating</label>
                    <select name="min_rating" class="form-select">
                        <option value="">Any Rating</option>
                        <option value="1" <?= ($filters['min_rating'] ?? '') === '1' ? 'selected' : '' ?>>1 - Poor</option>
                        <option value="2" <?= ($filters['min_rating'] ?? '') === '2' ? 'selected' : '' ?>>2 - Below Average</option>
                        <option value="3" <?= ($filters['min_rating'] ?? '') === '3' ? 'selected' : '' ?>>3 - Average</option>
                        <option value="4" <?= ($filters['min_rating'] ?? '') === '4' ? 'selected' : '' ?>>4 - Good</option>
                        <option value="5" <?= ($filters['min_rating'] ?? '') === '5' ? 'selected' : '' ?>>5 - Excellent</option>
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
                    <h3 class="text-primary"><?= number_format($summary['average_rating'] ?? 0, 2) ?></h3>
                    <p class="text-muted mb-0">Average Rating</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success"><?= $summary['excellent_count'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Excellent (5)</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-info"><?= $summary['good_count'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Good (4)</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning"><?= $summary['below_average_count'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Below Average (1-2)</p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Performance Evaluations (<?= count($evaluations) ?> records)</h5>
        <?php if (!empty($filters['date_from']) && !empty($filters['date_to'])): ?>
            <a href="/reports/performance/export?<?= http_build_query($filters ?? []) ?>" class="btn btn-success btn-sm">
                <i class="bi bi-download"></i> Export CSV
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (empty($filters['date_from']) || empty($filters['date_to'])): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Please select a date range to view performance evaluations.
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
                            <th>Evaluator</th>
                            <th>Teaching</th>
                            <th>Professionalism</th>
                            <th>Innovation</th>
                            <th>Collaboration</th>
                            <th>Overall</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($evaluations)): ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">No evaluations found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($evaluations as $eval): ?>
                                <?php
                                    $overall = (float)$eval['overall_rating'];
                                    $badge_class = 'bg-secondary';
                                    if ($overall >= 4.5) $badge_class = 'bg-success';
                                    elseif ($overall >= 3.5) $badge_class = 'bg-info';
                                    elseif ($overall >= 2.5) $badge_class = 'bg-warning';
                                    else $badge_class = 'bg-danger';
                                ?>
                                <tr>
                                    <td><?= date('M d, Y', strtotime($eval['evaluation_date'])) ?></td>
                                    <td><?= htmlspecialchars($eval['teacher_name']) ?></td>
                                    <td><?= htmlspecialchars($eval['teacher_number']) ?></td>
                                    <td><?= htmlspecialchars($eval['school_name']) ?></td>
                                    <td><?= htmlspecialchars($eval['evaluator_name']) ?></td>
                                    <td><span class="badge bg-secondary"><?= number_format($eval['teaching_quality'], 1) ?></span></td>
                                    <td><span class="badge bg-secondary"><?= number_format($eval['professionalism'], 1) ?></span></td>
                                    <td><span class="badge bg-secondary"><?= number_format($eval['innovation'], 1) ?></span></td>
                                    <td><span class="badge bg-secondary"><?= number_format($eval['collaboration'], 1) ?></span></td>
                                    <td><span class="badge <?= $badge_class ?>"><?= number_format($overall, 1) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
