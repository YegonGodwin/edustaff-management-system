<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2">
                <i class="bi bi-clipboard-data"></i> Performance Management
            </h1>
            <p class="text-muted">Manage and review teacher performance evaluations</p>
        </div>
        <a href="/teacher-management-system/public/performance/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Evaluation
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Teachers Evaluated</h6>
                        <h3 class="mb-0"><?= number_format($stats['teachers_evaluated']) ?></h3>
                    </div>
                    <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Evaluations</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_evaluations']) ?></h3>
                    </div>
                    <i class="bi bi-clipboard-check text-success" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">System Average</h6>
                        <h3 class="mb-0"><?= number_format($stats['system_average'], 2) ?> <small class="text-muted">/5.0</small></h3>
                    </div>
                    <i class="bi bi-star-fill text-warning" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Excellent (≥4.5)</h6>
                        <h3 class="mb-0 text-success"><?= number_format($stats['excellent_count']) ?></h3>
                    </div>
                    <i class="bi bi-award text-success" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/teacher-management-system/public/performance" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Teacher</label>
                <select name="teacher_id" class="form-select">
                    <option value="">All Teachers</option>
                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?= $teacher['id'] ?>" <?= ($filters['teacher_id'] == $teacher['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($teacher['teacher_number'] . ' - ' . $teacher['first_name'] . ' ' . $teacher['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Min Rating</label>
                <select name="min_rating" class="form-select">
                    <option value="">Any</option>
                    <option value="4.5" <?= ($filters['min_rating'] == '4.5') ? 'selected' : '' ?>>4.5+ (Excellent)</option>
                    <option value="3.5" <?= ($filters['min_rating'] == '3.5') ? 'selected' : '' ?>>3.5+ (Good)</option>
                    <option value="2.5" <?= ($filters['min_rating'] == '2.5') ? 'selected' : '' ?>>2.5+ (Average)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Evaluations Table -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Performance Evaluations</h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($evaluations)): ?>
            <div class="text-center py-5">
                <i class="bi bi-clipboard-x text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No evaluations found</p>
                <a href="/teacher-management-system/public/performance/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create First Evaluation
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Teacher</th>
                            <th>Evaluation Date</th>
                            <th>Overall Rating</th>
                            <th>Performance Areas</th>
                            <th>Evaluator</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($evaluations as $eval): ?>
                            <tr>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($eval['teacher_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($eval['teacher_number']) ?></small>
                                    </div>
                                </td>
                                <td><?= date('M d, Y', strtotime($eval['evaluation_date'])) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <strong class="me-2"><?= number_format($eval['overall_rating'], 2) ?></strong>
                                        <span class="badge bg-<?= 
                                            $eval['overall_rating'] >= 4.5 ? 'success' : 
                                            ($eval['overall_rating'] >= 3.5 ? 'primary' : 
                                            ($eval['overall_rating'] >= 2.5 ? 'warning' : 'danger')) 
                                        ?>">
                                            <?php
                                            if ($eval['overall_rating'] >= 4.5) echo 'Excellent';
                                            elseif ($eval['overall_rating'] >= 3.5) echo 'Good';
                                            elseif ($eval['overall_rating'] >= 2.5) echo 'Average';
                                            else echo 'Below Average';
                                            ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><i class="bi bi-book"></i> Academic: <?= number_format($eval['academic_performance'], 1) ?>/5</div>
                                        <div><i class="bi bi-person-badge"></i> Professional: <?= number_format($eval['professionalism'], 1) ?>/5</div>
                                    </div>
                                </td>
                                <td><small><?= htmlspecialchars($eval['evaluator_name'] ?? 'N/A') ?></small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/teacher-management-system/public/performance/<?= $eval['id'] ?>" 
                                           class="btn btn-outline-primary"
                                           data-bs-toggle="tooltip"
                                           title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/teacher-management-system/public/performance/<?= $eval['id'] ?>/edit" 
                                           class="btn btn-outline-secondary"
                                           data-bs-toggle="tooltip"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="card-footer bg-white">
                    <nav>
                        <ul class="pagination pagination-sm mb-0 justify-content-center">
                            <?php if ($currentPage > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $currentPage - 1 ?>">Previous</a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                                <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($currentPage < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $currentPage + 1 ?>">Next</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
