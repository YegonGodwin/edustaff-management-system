<?php
$basePath = '/teacher-management-system/public';
$p = $promotion;
$status = $p['status'];
$isOpen = in_array($status, ['pending', 'under_review'], true);

$statusClass = static fn(string $s): string => match ($s) {
    'approved' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'under_review' => 'status-pill-info',
    'rejected', 'withdrawn' => 'status-pill-danger',
    default => 'status-pill-neutral',
};
$statusLabel = ucwords(str_replace('_', ' ', $status));

$curSalary = $p['current_salary'] !== null ? (float)$p['current_salary'] : null;
$propSalary = $p['proposed_salary'] !== null ? (float)$p['proposed_salary'] : null;
$salaryDiff = ($curSalary !== null && $propSalary !== null) ? $propSalary - $curSalary : null;
$salaryPct = ($curSalary !== null && $curSalary > 0 && $salaryDiff !== null) ? ($salaryDiff / $curSalary) * 100 : null;

$score = $p['eligibility_score'] !== null ? (float)$p['eligibility_score'] : null;
$scoreColor = $score !== null && $score >= 75 ? '#059669' : ($score !== null && $score >= 55 ? '#d97706' : '#64748b');

$stepState = [
    'submitted' => true,
    'review' => in_array($status, ['under_review', 'approved', 'rejected'], true),
    'decision' => in_array($status, ['approved', 'rejected', 'withdrawn'], true),
    'applied' => !empty($p['applied_at']),
];
?>

<div class="dash-header fade-in-up d-print-none">
    <div>
        <div class="small text-muted mb-1">
            <a href="<?= $basePath ?>/promotions" class="text-muted"><i class="bi bi-arrow-left me-1"></i>Back to Promotions</a>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="dash-title mb-0"><?= htmlspecialchars($p['promotion_code']) ?></h1>
            <span class="status-pill <?= $statusClass($status) ?>"><?= htmlspecialchars($statusLabel) ?></span>
            <span class="soft-chip soft-chip-indigo"><?= htmlspecialchars($promotionTypes[$p['promotion_type']] ?? ucfirst($p['promotion_type'])) ?></span>
        </div>
        <p class="dash-subtitle mb-0 mt-1">
            <?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?> (<?= htmlspecialchars($p['teacher_number']) ?>)
            &middot; <?= $p['source'] === 'teacher_application' ? 'Self-service application' : 'Admin nomination' ?>
            &middot; Submitted <?= date('M j, Y', strtotime($p['created_at'])) ?>
        </p>
    </div>
    <div class="dash-actions">
        <?php if ($status === 'approved'): ?>
            <button type="button" class="btn btn-primary" onclick="window.print();">
                <i class="bi bi-printer me-1"></i> Print Promotion Order
            </button>
        <?php endif; ?>
        <a href="<?= $basePath ?>/teachers/<?= (int)$p['teacher_id'] ?>" class="btn btn-white">
            <i class="bi bi-person-badge me-1"></i> View Teacher
        </a>
        <form method="POST" action="<?= $basePath ?>/promotions/<?= (int)$p['id'] ?>/delete" class="d-inline"
              onsubmit="return confirm('Delete promotion record <?= htmlspecialchars($p['promotion_code']) ?>? This cannot be undone.');">
            <button type="submit" class="btn btn-white text-danger" title="Delete record">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </div>
</div>

<!-- Print-Only Official Header -->
<div class="d-none d-print-block mb-4 pb-3 border-bottom">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h4 fw-bold mb-1">EduStaff — Official Promotion Order</h2>
            <div class="small text-muted">Order Reference: <strong><?= htmlspecialchars($p['promotion_code']) ?></strong></div>
        </div>
        <div class="text-end small">
            <div>Status: <strong><?= htmlspecialchars($statusLabel) ?></strong></div>
            <div>Issued: <?= date('F j, Y', strtotime($p['review_date'] ?: $p['created_at'])) ?></div>
        </div>
    </div>
</div>

<!-- Workflow Progress Stepper -->
<div class="panel-card mb-4 fade-in-up d-print-none">
    <div class="panel-card-body py-3 px-4">
        <div class="row text-center g-2">
            <?php
            $steps = [
                ['key' => 'submitted', 'icon' => 'bi-send-check', 'label' => 'Submitted', 'sub' => date('M j', strtotime($p['created_at']))],
                ['key' => 'review', 'icon' => 'bi-search', 'label' => 'Under Review', 'sub' => $stepState['review'] ? 'Evaluated' : 'Awaiting'],
                ['key' => 'decision', 'icon' => $status === 'rejected' ? 'bi-x-circle' : ($status === 'withdrawn' ? 'bi-dash-circle' : 'bi-patch-check'), 'label' => $status === 'rejected' ? 'Rejected' : ($status === 'withdrawn' ? 'Withdrawn' : 'Approved'), 'sub' => $p['review_date'] ? date('M j, Y', strtotime($p['review_date'])) : 'Pending'],
                ['key' => 'applied', 'icon' => 'bi-building-check', 'label' => 'Applied to Posting', 'sub' => !empty($p['applied_at']) ? date('M j, Y', strtotime($p['applied_at'])) : 'On approval'],
            ];
            foreach ($steps as $st):
                $active = $stepState[$st['key']];
                $tone = ($st['key'] === 'decision' && $status === 'rejected') ? 'text-danger' : ($active ? 'text-primary' : 'text-muted');
            ?>
                <div class="col-6 col-md-3">
                    <div class="d-flex flex-column align-items-center">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1 <?= $active ? ($status === 'rejected' && $st['key'] === 'decision' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary') : 'bg-light text-muted' ?>"
                              style="width: 36px; height: 36px;">
                            <i class="bi <?= $st['icon'] ?>"></i>
                        </span>
                        <div class="small fw-semibold <?= $tone ?>"><?= $st['label'] ?></div>
                        <div class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($st['sub']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="row g-3 g-xl-4">
    <!-- Left Column: Transition & Evidence -->
    <div class="col-lg-8">
        <!-- Before -> After Career Transition Card -->
        <div class="panel-card mb-4 fade-in-up">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Career Transition Summary</h2>
                    <p class="panel-card-subtitle">
                        <?= !empty($p['school_name']) ? htmlspecialchars($p['school_name']) . ' (' . htmlspecialchars($p['school_county']) . ')' : 'Currently unassigned' ?>
                    </p>
                </div>
                <?php if (!empty($p['effective_date'])): ?>
                    <span class="soft-chip soft-chip-primary tabular-nums">
                        <i class="bi bi-calendar-event me-1"></i>Effective <?= date('M j, Y', strtotime($p['effective_date'])) ?>
                    </span>
                <?php endif; ?>
            </div>
            <div class="panel-card-body p-4">
                <div class="row g-3 align-items-stretch">
                    <div class="col-md-5">
                        <div class="p-3 rounded-3 h-100" style="background: var(--tms-surface-muted); border: 1px solid var(--tms-border);">
                            <div class="small text-uppercase fw-bold text-muted mb-2" style="letter-spacing: 0.05em;">Current Standing</div>
                            <div class="fw-bold text-dark fs-5 mb-1"><?= htmlspecialchars($p['current_grade']) ?></div>
                            <div class="small text-secondary mb-2"><i class="bi bi-briefcase me-1"></i><?= htmlspecialchars($p['current_position']) ?></div>
                            <?php if (!empty($p['current_teaching_level'])): ?>
                                <div class="small text-muted mb-2">Level: <?= htmlspecialchars(ucwords(str_replace('_', ' ', $p['current_teaching_level']))) ?></div>
                            <?php endif; ?>
                            <?php if ($curSalary !== null): ?>
                                <div class="pt-2 mt-2 border-top small">
                                    <span class="text-muted">Salary:</span> <strong class="tabular-nums"><?= number_format($curSalary, 0) ?></strong>/mo
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-center justify-content-center">
                        <span class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-arrow-right fs-5 d-none d-md-inline"></i>
                            <i class="bi bi-arrow-down fs-5 d-md-none"></i>
                        </span>
                    </div>

                    <div class="col-md-5">
                        <div class="p-3 rounded-3 h-100" style="background: #eff6ff; border: 1.5px solid #bfdbfe;">
                            <div class="small text-uppercase fw-bold text-primary mb-2" style="letter-spacing: 0.05em;">Proposed Upgrade</div>
                            <div class="fw-bold text-dark fs-5 mb-1"><?= htmlspecialchars($p['proposed_grade']) ?></div>
                            <div class="small text-dark fw-medium mb-2"><i class="bi bi-award me-1 text-primary"></i><?= htmlspecialchars($p['proposed_position']) ?></div>
                            <?php if (!empty($p['proposed_teaching_level'])): ?>
                                <div class="small text-secondary mb-2">
                                    Level: <?= htmlspecialchars(ucwords(str_replace('_', ' ', $p['proposed_teaching_level']))) ?>
                                    <?php if ($p['proposed_teaching_level'] !== $p['current_teaching_level']): ?>
                                        <span class="soft-chip soft-chip-success ms-1">Upgrade</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($propSalary !== null): ?>
                                <div class="pt-2 mt-2 border-top small d-flex justify-content-between align-items-center" style="border-color: #bfdbfe !important;">
                                    <span><span class="text-muted">Salary:</span> <strong class="tabular-nums"><?= number_format($propSalary, 0) ?></strong>/mo</span>
                                    <?php if ($salaryPct !== null): ?>
                                        <span class="soft-chip <?= $salaryDiff >= 0 ? 'soft-chip-success' : 'soft-chip-warning' ?> tabular-nums">
                                            <?= $salaryDiff >= 0 ? '+' : '' ?><?= number_format($salaryPct, 1) ?>%
                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Justification & Notes -->
                <div class="mt-4">
                    <h3 class="small text-uppercase fw-bold text-muted mb-2" style="letter-spacing: 0.05em;">Justification &amp; Merit Summary</h3>
                    <div class="p-3 rounded-3 small text-dark" style="background: var(--tms-surface-muted); border: 1px solid var(--tms-border-subtle);">
                        <?= nl2br(htmlspecialchars($p['justification'])) ?>
                    </div>
                </div>

                <?php if (!empty($p['supporting_notes'])): ?>
                    <div class="mt-3">
                        <h3 class="small text-uppercase fw-bold text-muted mb-2" style="letter-spacing: 0.05em;">Supporting References</h3>
                        <div class="small text-secondary"><?= nl2br(htmlspecialchars($p['supporting_notes'])) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($p['review_comments'])): ?>
                    <div class="mt-3 p-3 rounded-3" style="background: <?= $status === 'approved' ? 'var(--tms-success-soft)' : ($status === 'rejected' ? 'var(--tms-danger-soft)' : 'var(--tms-info-soft)') ?>; border: 1px solid var(--tms-border-subtle);">
                        <div class="small fw-bold text-dark mb-1">
                            <i class="bi bi-chat-square-quote me-1"></i>Reviewer Comments
                            <?php if (!empty($p['reviewer_name'])): ?>
                                <span class="fw-normal text-muted">&mdash; <?= htmlspecialchars($p['reviewer_name']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="small text-dark"><?= nl2br(htmlspecialchars($p['review_comments'])) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Evidence Snapshot -->
        <div class="panel-card mb-4 fade-in-up">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Eligibility Snapshot at Submission</h2>
                    <p class="panel-card-subtitle">Objective metrics recorded when this promotion was created</p>
                </div>
                <?php if ($score !== null): ?>
                    <span class="fs-5 fw-bold tabular-nums" style="color: <?= $scoreColor ?>;">
                        <?= number_format($score, 1) ?> <span class="small fw-normal text-muted">/ 100</span>
                    </span>
                <?php endif; ?>
            </div>
            <div class="panel-card-body">
                <div class="row g-3 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3" style="background: var(--tms-surface-muted);">
                            <div class="small text-muted">Avg. Rating</div>
                            <div class="fs-5 fw-bold text-dark tabular-nums mt-1">
                                <?= $p['avg_performance_rating'] !== null ? number_format((float)$p['avg_performance_rating'], 2) . '/5' : 'N/A' ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3" style="background: var(--tms-surface-muted);">
                            <div class="small text-muted">Attendance</div>
                            <div class="fs-5 fw-bold text-dark tabular-nums mt-1">
                                <?= $p['attendance_rate'] !== null ? number_format((float)$p['attendance_rate'], 1) . '%' : 'N/A' ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3" style="background: var(--tms-surface-muted);">
                            <div class="small text-muted">Service Tenure</div>
                            <div class="fs-5 fw-bold text-dark tabular-nums mt-1">
                                <?= $p['years_of_service'] !== null ? number_format((float)$p['years_of_service'], 1) . ' yrs' : 'N/A' ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3" style="background: var(--tms-surface-muted);">
                            <div class="small text-muted">Qualification</div>
                            <div class="small fw-bold text-dark mt-2">
                                <?= htmlspecialchars($p['qualification_snapshot'] ?: ($p['teacher_qualification'] ?: 'Not specified')) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Decision Workbench & History -->
    <div class="col-lg-4 d-print-none">
        <?php if ($isOpen): ?>
            <div class="panel-card mb-4 fade-in-up" style="border: 1.5px solid #bfdbfe;">
                <div class="panel-card-header" style="background: #eff6ff;">
                    <div>
                        <h2 class="panel-card-title">Decision Workbench</h2>
                        <p class="panel-card-subtitle">Approving automatically upgrades active posting</p>
                    </div>
                </div>
                <div class="panel-card-body">
                    <form method="POST" action="<?= $basePath ?>/promotions/<?= (int)$p['id'] ?>/decide" class="d-flex flex-column gap-3">
                        <div>
                            <label for="effective_date" class="form-label small fw-semibold">Effective Date</label>
                            <input type="date" id="effective_date" name="effective_date" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($p['effective_date'] ?: date('Y-m-d')) ?>">
                        </div>
                        <div>
                            <label for="review_comments" class="form-label small fw-semibold">Reviewer / Panel Comments</label>
                            <textarea id="review_comments" name="review_comments" rows="3" class="form-control form-control-sm"
                                      placeholder="Add decision rationale, effective terms, or feedback for the educator..."><?= htmlspecialchars($p['review_comments'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" name="decision" value="approved" class="btn btn-primary w-100"
                                onclick="return confirm('Approve this promotion? This will update the teacher\'s active posting position to <?= htmlspecialchars($p['proposed_position']) ?>.');">
                            <i class="bi bi-patch-check-fill me-1"></i> Approve &amp; Apply Upgrade
                        </button>

                        <?php if ($status === 'pending'): ?>
                            <button type="submit" name="decision" value="under_review" class="btn btn-white w-100">
                                <i class="bi bi-hourglass-split me-1 text-info"></i> Move to Under Review
                            </button>
                        <?php endif; ?>

                        <button type="submit" name="decision" value="rejected" class="btn btn-white text-danger w-100"
                                onclick="return confirm('Reject this promotion request?');">
                            <i class="bi bi-x-circle me-1"></i> Reject Request
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="panel-card mb-4 fade-in-up">
                <div class="panel-card-header">
                    <h2 class="panel-card-title">Audit Metadata</h2>
                </div>
                <div class="panel-card-body d-flex flex-column gap-2 small">
                    <div class="d-flex justify-content-between"><span class="text-muted">Final Status</span><span class="status-pill <?= $statusClass($status) ?>"><?= htmlspecialchars($statusLabel) ?></span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Nominated / By</span><strong class="text-dark"><?= htmlspecialchars($p['nominated_by_name'] ?: ($p['source'] === 'teacher_application' ? 'Teacher Self-Service' : 'System')) ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Reviewed By</span><strong class="text-dark"><?= htmlspecialchars($p['reviewer_name'] ?: '—') ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Review Date</span><strong class="text-dark tabular-nums"><?= $p['review_date'] ? date('M j, Y', strtotime($p['review_date'])) : '—' ?></strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Applied to Posting</span><strong class="text-dark tabular-nums"><?= !empty($p['applied_at']) ? date('M j, Y', strtotime($p['applied_at'])) : 'No' ?></strong></div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Educator's Promotion History -->
        <div class="panel-card fade-in-up">
            <div class="panel-card-header">
                <h2 class="panel-card-title">Teacher Promotion History</h2>
            </div>
            <div class="panel-card-body p-0">
                <?php if (count($history) <= 1): ?>
                    <div class="p-4 text-center small text-muted">This is the first promotion record on file for this educator.</div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($history as $h): ?>
                            <a href="<?= $basePath ?>/promotions/<?= (int)$h['id'] ?>"
                               class="list-group-item list-group-item-action px-3 py-2 <?= (int)$h['id'] === (int)$p['id'] ? 'bg-light' : '' ?>"
                               style="border-color: var(--tms-border-subtle);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small fw-semibold text-dark"><?= htmlspecialchars($h['promotion_code']) ?></span>
                                    <span class="status-pill <?= $statusClass($h['status']) ?>"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $h['status']))) ?></span>
                                </div>
                                <div class="small text-muted mt-1">
                                    <?= htmlspecialchars(\App\Models\Promotion::resolveGradeCode($h['current_grade'])) ?> &rarr; <?= htmlspecialchars(\App\Models\Promotion::resolveGradeCode($h['proposed_grade'])) ?>
                                    &middot; <?= htmlspecialchars($h['proposed_position']) ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
