<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/deployments">Deployments</a></li>
            <li class="breadcrumb-item active">Deployment #<?= $deployment['id'] ?></li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1 class="h2">
                <i class="bi bi-clipboard-check"></i> Deployment Details
            </h1>
            <p class="text-muted mb-0">Order Number: <?= htmlspecialchars($deployment['deployment_order_number'] ?: 'N/A') ?></p>
        </div>
        <div>
            <span class="badge bg-<?= 
                $deployment['deployment_status'] === 'active' ? 'success' : 
                ($deployment['deployment_status'] === 'pending' ? 'warning' : 
                ($deployment['deployment_status'] === 'cancelled' ? 'danger' : 'secondary')) 
            ?> fs-6">
                <?= htmlspecialchars(ucwords($deployment['deployment_status'])) ?>
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Main Information -->
    <div class="col-md-8">
        <!-- Teacher Information -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> Teacher Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Name</label>
                        <p class="mb-0">
                            <strong>
                                <a href="/teacher-management-system/public/teachers/<?= $deployment['teacher_id'] ?>" class="text-decoration-none">
                                    <?= htmlspecialchars($deployment['first_name'] . ' ' . $deployment['last_name']) ?>
                                </a>
                            </strong>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Teacher Number</label>
                        <p class="mb-0"><?= htmlspecialchars($deployment['teacher_number']) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Email</label>
                        <p class="mb-0">
                            <a href="mailto:<?= htmlspecialchars($deployment['email']) ?>">
                                <?= htmlspecialchars($deployment['email']) ?>
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Phone</label>
                        <p class="mb-0"><?= htmlspecialchars($deployment['phone'] ?: 'N/A') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- School Information -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-building"></i> School Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">School Name</label>
                        <p class="mb-0"><strong><?= htmlspecialchars($deployment['school_name']) ?></strong></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">School Code</label>
                        <p class="mb-0"><?= htmlspecialchars($deployment['school_code']) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">County</label>
                        <p class="mb-0">
                            <i class="bi bi-geo-alt text-primary"></i> <?= htmlspecialchars($deployment['county']) ?>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Address</label>
                        <p class="mb-0"><?= htmlspecialchars($deployment['school_address'] ?: 'N/A') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deployment Information -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-clipboard-data"></i> Deployment Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Position</label>
                        <p class="mb-0"><strong><?= htmlspecialchars($deployment['position']) ?></strong></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Subject(s)</label>
                        <p class="mb-0"><?= htmlspecialchars($deployment['subject'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Deployment Date</label>
                        <p class="mb-0">
                            <i class="bi bi-calendar-check"></i> 
                            <?= date('F d, Y', strtotime($deployment['deployment_date'])) ?>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">End Date</label>
                        <p class="mb-0">
                            <?php if ($deployment['end_date']): ?>
                                <i class="bi bi-calendar-x"></i> 
                                <?= date('F d, Y', strtotime($deployment['end_date'])) ?>
                            <?php else: ?>
                                <span class="text-muted">Ongoing</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Deployment Type</label>
                        <p class="mb-0">
                            <span class="badge bg-info">
                                <?= htmlspecialchars(ucwords($deployment['deployment_type'])) ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Duration</label>
                        <p class="mb-0">
                            <?php
                            $start = new DateTime($deployment['deployment_date']);
                            $end = $deployment['end_date'] ? new DateTime($deployment['end_date']) : new DateTime();
                            $interval = $start->diff($end);
                            
                            if ($interval->y > 0) {
                                echo $interval->y . ' year' . ($interval->y > 1 ? 's' : '');
                            } elseif ($interval->m > 0) {
                                echo $interval->m . ' month' . ($interval->m > 1 ? 's' : '');
                            } else {
                                echo $interval->d . ' day' . ($interval->d > 1 ? 's' : '');
                            }
                            ?>
                        </p>
                    </div>
                </div>

                <?php if ($deployment['deployment_reason']): ?>
                    <hr>
                    <div>
                        <label class="text-muted small">Deployment Reason</label>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($deployment['deployment_reason'])) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($deployment['notes']): ?>
                    <hr>
                    <div>
                        <label class="text-muted small">Additional Notes</label>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($deployment['notes'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Approval Information -->
        <?php if ($deployment['approved_by']): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-check-circle"></i> Approval Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Approval Date</label>
                        <p class="mb-0">
                            <?= $deployment['approval_date'] ? date('F d, Y', strtotime($deployment['approval_date'])) : 'N/A' ?>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Created</label>
                        <p class="mb-0">
                            <?= date('F d, Y', strtotime($deployment['created_at'])) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Status Management -->
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-gear"></i> Status Management</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/teacher-management-system/public/deployments/<?= $deployment['id'] ?>/update-status">
                    <div class="mb-3">
                        <label for="status" class="form-label">Change Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="pending" <?= $deployment['deployment_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="active" <?= $deployment['deployment_status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="completed" <?= $deployment['deployment_status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="cancelled" <?= $deployment['deployment_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>

                    <div class="mb-3" id="endDateField" style="display: none;">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?= date('Y-m-d') ?>">
                        <small class="text-muted">Required when marking as completed</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/teacher-management-system/public/teachers/<?= $deployment['teacher_id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-person"></i> View Teacher Profile
                    </a>
                    <a href="#" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-printer"></i> Print Deployment Letter
                    </a>
                    <a href="#" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-download"></i> Download Certificate
                    </a>
                    <a href="/teacher-management-system/public/deployments" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to Deployments
                    </a>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Timeline</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item mb-3">
                        <div class="d-flex">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="ms-3">
                                <small class="text-muted">
                                    <?= date('M d, Y', strtotime($deployment['created_at'])) ?>
                                </small>
                                <p class="mb-0">Deployment created</p>
                            </div>
                        </div>
                    </div>

                    <?php if ($deployment['approval_date']): ?>
                    <div class="timeline-item mb-3">
                        <div class="d-flex">
                            <div class="timeline-marker bg-success"></div>
                            <div class="ms-3">
                                <small class="text-muted">
                                    <?= date('M d, Y', strtotime($deployment['approval_date'])) ?>
                                </small>
                                <p class="mb-0">Deployment approved</p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($deployment['deployment_status'] === 'active'): ?>
                    <div class="timeline-item mb-3">
                        <div class="d-flex">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="ms-3">
                                <small class="text-muted">
                                    <?= date('M d, Y', strtotime($deployment['deployment_date'])) ?>
                                </small>
                                <p class="mb-0">Deployment started</p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($deployment['end_date']): ?>
                    <div class="timeline-item">
                        <div class="d-flex">
                            <div class="timeline-marker bg-secondary"></div>
                            <div class="ms-3">
                                <small class="text-muted">
                                    <?= date('M d, Y', strtotime($deployment['end_date'])) ?>
                                </small>
                                <p class="mb-0">Deployment ended</p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-marker {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-top: 4px;
}
</style>

<script>
// Show/hide end date field based on status
document.getElementById('status').addEventListener('change', function() {
    const endDateField = document.getElementById('endDateField');
    if (this.value === 'completed') {
        endDateField.style.display = 'block';
    } else {
        endDateField.style.display = 'none';
    }
});

// Trigger on page load if status is already completed
if (document.getElementById('status').value === 'completed') {
    document.getElementById('endDateField').style.display = 'block';
}
</script>
