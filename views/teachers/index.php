<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2">
            <i class="bi bi-people"></i> Teachers
        </h1>
        <p class="text-muted">Manage teacher records and information</p>
    </div>
    <a href="/teacher-management-system/public/teachers/create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Teacher
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/teacher-management-system/public/teachers" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Name, email, or teacher number..."
                       value="<?= htmlspecialchars($filters['search']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Employment Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" <?= $filters['employment_status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="on_leave" <?= $filters['employment_status'] === 'on_leave' ? 'selected' : '' ?>>On Leave</option>
                    <option value="transferred" <?= $filters['employment_status'] === 'transferred' ? 'selected' : '' ?>>Transferred</option>
                    <option value="retired" <?= $filters['employment_status'] === 'retired' ? 'selected' : '' ?>>Retired</option>
                    <option value="terminated" <?= $filters['employment_status'] === 'terminated' ? 'selected' : '' ?>>Terminated</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Teaching Level</label>
                <select name="level" class="form-select">
                    <option value="">All Levels</option>
                    <option value="primary" <?= $filters['teaching_level'] === 'primary' ? 'selected' : '' ?>>Primary</option>
                    <option value="secondary" <?= $filters['teaching_level'] === 'secondary' ? 'selected' : '' ?>>Secondary</option>
                    <option value="high_school" <?= $filters['teaching_level'] === 'high_school' ? 'selected' : '' ?>>High School</option>
                    <option value="college" <?= $filters['teaching_level'] === 'college' ? 'selected' : '' ?>>College</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Results -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            Total: <?= number_format($totalTeachers) ?> teacher<?= $totalTeachers !== 1 ? 's' : '' ?>
        </h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($teachers)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No teachers found</p>
                <a href="/teacher-management-system/public/teachers/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add First Teacher
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Teacher Number</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Teaching Level</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teachers as $teacher): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($teacher['teacher_number']) ?></td>
                                <td>
                                    <a href="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($teacher['email']) ?></td>
                                <td><?= htmlspecialchars($teacher['phone'] ?: 'N/A') ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['teaching_level']))) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $teacher['employment_status'] === 'active' ? 'success' : 
                                        ($teacher['employment_status'] === 'on_leave' ? 'warning' : 'secondary') 
                                    ?>">
                                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $teacher['employment_status']))) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>" 
                                           class="btn btn-outline-primary"
                                           data-bs-toggle="tooltip"
                                           title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>/edit" 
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
                                    <a class="page-link" href="?page=<?= $currentPage - 1 ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?><?= !empty($filters['employment_status']) ? '&status=' . $filters['employment_status'] : '' ?><?= !empty($filters['teaching_level']) ? '&level=' . $filters['teaching_level'] : '' ?>">
                                        Previous
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                                <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?><?= !empty($filters['employment_status']) ? '&status=' . $filters['employment_status'] : '' ?><?= !empty($filters['teaching_level']) ? '&level=' . $filters['teaching_level'] : '' ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($currentPage < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $currentPage + 1 ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?><?= !empty($filters['employment_status']) ? '&status=' . $filters['employment_status'] : '' ?><?= !empty($filters['teaching_level']) ? '&level=' . $filters['teaching_level'] : '' ?>">
                                        Next
                                    </a>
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
