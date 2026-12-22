<?php $basePath = '/teacher-management-system/public'; ?>

<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/schools">Schools</a></li>
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/schools/<?= (int)$school['id'] ?>"><?= htmlspecialchars($school['school_code']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Edit <?= htmlspecialchars($school['school_name']) ?></h1>
        <p class="dash-subtitle">Update institution profile, capacity targets, location, or operational status.</p>
    </div>
</div>

<div class="panel-card fade-in-up">
    <div class="panel-card-body p-4">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
