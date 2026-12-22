<?php $basePath = '/teacher-management-system/public'; ?>

<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/schools">Schools</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add School</li>
        </ol>
    </nav>
</div>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Add New School</h1>
        <p class="dash-subtitle">Register a new institution and configure its staffing capacity and contact details.</p>
    </div>
</div>

<div class="panel-card fade-in-up">
    <div class="panel-card-body p-4">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
