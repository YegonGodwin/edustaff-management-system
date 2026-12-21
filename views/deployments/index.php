<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2">
            <i class="bi bi-geo-alt"></i> Deployments
        </h1>
        <p class="text-muted">Manage teacher deployments to schools</p>
    </div>
    <a href="/teacher-management-system/public/deployments/create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Deployment
    </a>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total</h6>
                        <h3 class="mb-0"><?= number_format($totalDeployments) ?></h3>
                    </div>
                    <i class="bi bi-clipboard-data text-primary" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Active</h6>
                        <h3 class="mb-0 text-success">
                            <?php
                            $active = array_filter($deployments, fn($d) => $d['deployment_status'] === 'active');
                            echo count($active);
                            ?>
                        </h3>
                    </div>
                    <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Pending</h6>
                        <h3 class="mb-0 text-warning">
                            <?php
                            $pending = array_filter($deployments, fn($d) => $d['deployment_status'] === 'pending');
                            echo count($pending);
                            ?>
                        </h3>
                    </div>
                    <i class="bi bi-clock-history text-warning" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Completed</h6>
                        <h3 class="mb-0 text-secondary">
                            <?php
                            $completed = array_filter($deployments, fn($d) => $d['deployment_status'] === 'completed');
                            echo count($completed);
                            ?>
                        </h3>
                    </div>
                    <i class="bi bi-check-all text-secondary" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Deployments Table -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">All Deployments</h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($deployments)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No deployments found</p>
                <a href="/teacher-management-system/public/deployments/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create First Deployment
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Teacher</th>
                            <th>School</th>
                            <th>Position</th>
                            <th>Deployment Date</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deployments as $deployment): ?>
                            <tr>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($deployment['teacher_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($deployment['teacher_number']) ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <?= htmlspecialchars($deployment['school_name']) ?><br>
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($deployment['county']) ?>
                                        </small>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($deployment['position']) ?></td>
                                <td>
                                    <small><?= date('M d, Y', strtotime($deployment['deployment_date'])) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= htmlspecialchars(ucwords($deployment['deployment_type'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $deployment['deployment_status'] === 'active' ? 'success' : 
                                        ($deployment['deployment_status'] === 'pending' ? 'warning' : 
                                        ($deployment['deployment_status'] === 'cancelled' ? 'danger' : 'secondary')) 
                                    ?>">
                                        <?= htmlspecialchars(ucwords($deployment['deployment_status'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/teacher-management-system/public/deployments/<?= $deployment['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary"
                                       data-bs-toggle="tooltip"
                                       title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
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
                    <p class="text-center text-muted mt-2 mb-0">
                        Page <?= $currentPage ?> of <?= $totalPages ?>
                    </p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
