<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/teachers">Teachers</a></li>
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/teachers/<?= $teacher['id'] ?>"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
    <h1 class="h2">
        <i class="bi bi-pencil-square"></i> Edit Teacher
    </h1>
    <p class="text-muted">Update information for <?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></p>
</div>

<div class="card">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
