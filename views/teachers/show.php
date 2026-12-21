<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/teachers">Teachers</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2">
                <i class="bi bi-person-badge"></i> <?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>
            </h1>
            <p class="text-muted">Teacher Number: <?= htmlspecialchars($teacher['teacher_number']) ?></p>
        </div>
        <div>
            <a href="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>/edit" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <button type="button" 
                    class="btn btn-danger" 
                    onclick="if(confirmDelete('Are you sure you want to delete this teacher?')) { document.getElementById('deleteForm').submit(); }">
                <i class="bi bi-trash"></i> Delete
            </button>
        </div>
    </div>
</div>

<!-- Hidden delete form -->
<form id="deleteForm" method="POST" action="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>/delete" style="display:none;">
</form>

<div class="row g-4">
    <!-- Teacher Information -->
    <div class="col-md-8">
        <!-- Personal Information -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person"></i> Personal Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Full Name</label>
                        <p class="mb-0 fw-bold"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Email</label>
                        <p class="mb-0"><a href="mailto:<?= htmlspecialchars($teacher['email']) ?>"><?= htmlspecialchars($teacher['email']) ?></a></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Phone</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['phone'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">National ID</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['national_id'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Date of Birth</label>
                        <p class="mb-0"><?= $teacher['date_of_birth'] ? date('F d, Y', strtotime($teacher['date_of_birth'])) : 'N/A' ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Gender</label>
                        <p class="mb-0"><?= htmlspecialchars(ucwords($teacher['gender'] ?: 'N/A')) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-briefcase"></i> Professional Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Qualification</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['qualification'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Specialization</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['specialization'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Teaching Level</label>
                        <p class="mb-0">
                            <span class="badge bg-info">
                                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['teaching_level']))) ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Experience</label>
                        <p class="mb-0"><?= $teacher['experience_years'] ?> years</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Hire Date</label>
                        <p class="mb-0"><?= date('F d, Y', strtotime($teacher['hire_date'])) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Employment Status</label>
                        <p class="mb-0">
                            <span class="badge bg-<?= 
                                $teacher['employment_status'] === 'active' ? 'success' : 
                                ($teacher['employment_status'] === 'on_leave' ? 'warning' : 'secondary') 
                            ?>">
                                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['employment_status']))) ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Contact Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="text-muted small">Address</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['address'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">City</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['city'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">County</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['county'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Emergency Contact</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['emergency_contact_name'] ?: 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Emergency Phone</label>
                        <p class="mb-0"><?= htmlspecialchars($teacher['emergency_contact_phone'] ?: 'N/A') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($teacher['notes']): ?>
        <!-- Notes -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-sticky"></i> Additional Notes</h5>
            </div>
            <div class="card-body">
                <p class="mb-0"><?= nl2br(htmlspecialchars($teacher['notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Current Deployment -->
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-geo-alt-fill"></i> Current Deployment</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($teacher['school_name'])): ?>
                    <h6 class="mb-2"><?= htmlspecialchars($teacher['school_name']) ?></h6>
                    <p class="text-muted mb-2">
                        <small>
                            <i class="bi bi-geo"></i> <?= htmlspecialchars($teacher['county']) ?><br>
                            <i class="bi bi-briefcase"></i> <?= htmlspecialchars($teacher['position']) ?><br>
                            <i class="bi bi-calendar"></i> Since <?= date('M Y', strtotime($teacher['deployment_date'])) ?>
                        </small>
                    </p>
                    <span class="badge bg-success">Active</span>
                <?php else: ?>
                    <p class="text-muted">No active deployment</p>
                    <a href="/teacher-management-system/public/deployments/create?teacher_id=<?= $teacher['id'] ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus"></i> Create Deployment
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/teacher-management-system/public/deployments/create?teacher_id=<?= $teacher['id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-geo-alt"></i> New Deployment
                    </a>
                    <a href="#" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-calendar-check"></i> Request Leave
                    </a>
                    <a href="#" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-arrow-left-right"></i> Request Transfer
                    </a>
                    <a href="#" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-clipboard-check"></i> Add Evaluation
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Deployment History -->
<?php if (!empty($deployments)): ?>
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Deployment History</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>School</th>
                        <th>Position</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($deployments as $deployment): ?>
                        <tr>
                            <td><?= htmlspecialchars($deployment['school_name']) ?></td>
                            <td><?= htmlspecialchars($deployment['position']) ?></td>
                            <td><?= date('M d, Y', strtotime($deployment['deployment_date'])) ?></td>
                            <td><?= $deployment['end_date'] ? date('M d, Y', strtotime($deployment['end_date'])) : 'Present' ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    $deployment['deployment_status'] === 'active' ? 'success' : 
                                    ($deployment['deployment_status'] === 'pending' ? 'warning' : 'secondary') 
                                ?>">
                                    <?= htmlspecialchars(ucwords($deployment['deployment_status'])) ?>
                                </span>
                            </td>
                            <td>
                                <a href="/teacher-management-system/public/deployments/<?= $deployment['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
