<div class="mb-4">
    <h1 class="h2">
        <i class="bi bi-speedometer2"></i> Dashboard
    </h1>
    <p class="text-muted">Welcome back, <?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?>!</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stats-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Teachers</h6>
                        <h2 class="mb-0"><?= number_format($stats['total_teachers']) ?></h2>
                    </div>
                    <div class="text-primary" style="font-size: 2.5rem;">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card success border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Teachers</h6>
                        <h2 class="mb-0"><?= number_format($stats['active_teachers']) ?></h2>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem;">
                        <i class="bi bi-person-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card warning border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Schools</h6>
                        <h2 class="mb-0"><?= number_format($stats['total_schools']) ?></h2>
                    </div>
                    <div class="text-warning" style="font-size: 2.5rem;">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card danger border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Pending Deployments</h6>
                        <h2 class="mb-0"><?= number_format($stats['pending_deployments']) ?></h2>
                    </div>
                    <div class="text-danger" style="font-size: 2.5rem;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="/teacher-management-system/public/teachers/create" class="btn btn-primary w-100">
                            <i class="bi bi-person-plus"></i> Add New Teacher
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/teacher-management-system/public/deployments/create" class="btn btn-success w-100">
                            <i class="bi bi-geo-alt-fill"></i> New Deployment
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/teacher-management-system/public/teachers" class="btn btn-info w-100">
                            <i class="bi bi-search"></i> View All Teachers
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/teacher-management-system/public/deployments" class="btn btn-warning w-100">
                            <i class="bi bi-list-ul"></i> View Deployments
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Teachers -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> Recent Teachers</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentTeachers)): ?>
                    <p class="text-muted text-center py-3">No teachers registered yet</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentTeachers as $teacher): ?>
                            <a href="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>" 
                               class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        <?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>
                                    </h6>
                                    <small class="text-muted"><?= htmlspecialchars($teacher['teacher_number']) ?></small>
                                </div>
                                <p class="mb-1">
                                    <small>
                                        <i class="bi bi-mortarboard"></i> <?= htmlspecialchars(ucwords($teacher['teaching_level'])) ?>
                                        <span class="mx-2">•</span>
                                        <span class="badge bg-<?= $teacher['employment_status'] === 'active' ? 'success' : 'secondary' ?>">
                                            <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['employment_status']))) ?>
                                        </span>
                                    </small>
                                </p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white">
                <a href="/teacher-management-system/public/teachers" class="btn btn-sm btn-outline-primary">
                    View All Teachers <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Deployments -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Recent Deployments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentDeployments)): ?>
                    <p class="text-muted text-center py-3">No deployments recorded yet</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentDeployments as $deployment): ?>
                            <a href="/teacher-management-system/public/deployments/<?= $deployment['id'] ?>" 
                               class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        <?= htmlspecialchars($deployment['teacher_name']) ?>
                                    </h6>
                                    <span class="badge bg-<?= 
                                        $deployment['deployment_status'] === 'active' ? 'success' : 
                                        ($deployment['deployment_status'] === 'pending' ? 'warning' : 'secondary') 
                                    ?>">
                                        <?= htmlspecialchars(ucwords($deployment['deployment_status'])) ?>
                                    </span>
                                </div>
                                <p class="mb-1">
                                    <small>
                                        <i class="bi bi-building"></i> <?= htmlspecialchars($deployment['school_name']) ?>
                                        <span class="mx-2">•</span>
                                        <i class="bi bi-calendar"></i> <?= date('M d, Y', strtotime($deployment['deployment_date'])) ?>
                                    </small>
                                </p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white">
                <a href="/teacher-management-system/public/deployments" class="btn btn-sm btn-outline-primary">
                    View All Deployments <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
