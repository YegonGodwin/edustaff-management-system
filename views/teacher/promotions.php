<?php
$basePath = '/teacher-management-system/public';
$statusClass = static fn(string $s): string => match ($s) {
    'approved' => 'status-pill-success',
    'pending' => 'status-pill-warning',
    'under_review' => 'status-pill-info',
    'rejected', 'withdrawn' => 'status-pill-danger',
    default => 'status-pill-neutral',
};
$scoreColor = static fn(float $score): string => $score >= 75 ? '#059669' : ($score >= 55 ? '#d97706' : '#64748b');

$canApply = $tableReady && $eligibility && !$eligibility['is_at_top_grade'] && !$eligibility['has_active_promotion'];
$currentGradeRank = $eligibility ? \App\Models\Promotion::gradeRank($eligibility['current_grade_code']) : 0;
$nextGradeCode = $eligibility['next_grade_code'] ?? null;
?>

<?php require __DIR__ . '/_preview_bar.php'; ?>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Career Progression &amp; Promotions</h1>
        <p class="dash-subtitle">Track your grade ladder standing, review readiness metrics, and apply for your next promotion.</p>
    </div>
    <?php if ($eligibility): ?>
        <div class="dash-actions">
            <button type="button"
                    class="btn btn-primary"
                    <?= $canApply ? 'data-bs-toggle="modal" data-bs-target="#applyPromotionModal"' : 'disabled' ?>
                    title="<?= $eligibility['has_active_promotion'] ? 'You already have an active promotion request' : ($eligibility['is_at_top_grade'] ? 'Already at highest grade' : (!$tableReady ? 'Module setup pending' : 'Submit application')) ?>">
                <i class="bi bi-arrow-up-circle me-1"></i> Apply for Promotion
            </button>
        </div>
    <?php endif; ?>
</div>

<?php if (!$tableReady): ?>
    <div class="alert tms-alert alert-warning mb-4 fade-in-up">
        <i class="bi bi-info-circle-fill flex-shrink-0"></i>
        <div>Promotion applications are awaiting database setup by an administrator. Your career ladder and readiness score below are live.</div>
    </div>
<?php endif; ?>

<?php if (!$eligibility): ?>
    <div class="panel-card fade-in-up">
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-award"></i></div>
            <p class="empty-state-title">No teacher profile linked</p>
            <p class="empty-state-desc mb-0">Contact your administrator to link your account to view your promotion readiness.</p>
        </div>
    </div>
<?php else: ?>
    <!-- Visual Grade Ladder -->
    <div class="panel-card mb-4 fade-in-up">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Educator Career Ladder (C1 &ndash; D2)</h2>
                <p class="panel-card-subtitle">
                    Current Standing: <strong class="text-dark"><?= htmlspecialchars($eligibility['current_grade_label']) ?></strong>
                    <?php if ($nextGradeCode): ?>
                        &middot; Next Step: <strong class="text-primary"><?= htmlspecialchars($eligibility['next_grade_label']) ?></strong>
                    <?php else: ?>
                        &middot; <strong class="text-success">Top Executive Grade Achieved</strong>
                    <?php endif; ?>
                </p>
            </div>
            <?php if ($eligibility['has_active_promotion']): ?>
                <span class="status-pill status-pill-info">Application In Progress</span>
            <?php endif; ?>
        </div>
        <div class="panel-card-body">
            <div class="row g-2">
                <?php $i = 0; foreach ($gradeLadder as $gCode => $gMeta):
                    $isCurrent = $gCode === $eligibility['current_grade_code'];
                    $isNext = $gCode === $nextGradeCode;
                    $isPast = $i < $currentGradeRank;
                    $bg = $isCurrent ? '#eff6ff' : ($isPast ? 'var(--tms-success-soft)' : 'var(--tms-surface-muted)');
                    $border = $isCurrent ? '2px solid #2563eb' : ($isNext ? '1.5px dashed #2563eb' : '1px solid var(--tms-border)');
                ?>
                    <div class="col-6 col-md-4 col-xl">
                        <div class="p-2 px-3 rounded-3 h-100 text-center" style="background: <?= $bg ?>; border: <?= $border ?>;">
                            <div class="d-flex justify-content-center align-items-center gap-1 mb-1">
                                <span class="fw-bold small <?= $isCurrent ? 'text-primary' : ($isPast ? 'text-success' : 'text-dark') ?>"><?= $gCode ?></span>
                                <?php if ($isCurrent): ?>
                                    <i class="bi bi-geo-alt-fill text-primary small"></i>
                                <?php elseif ($isPast): ?>
                                    <i class="bi bi-check-circle-fill text-success small"></i>
                                <?php elseif ($isNext): ?>
                                    <i class="bi bi-flag text-primary small"></i>
                                <?php endif; ?>
                            </div>
                            <div class="fw-semibold text-dark" style="font-size: 0.78rem; line-height: 1.25;"><?= htmlspecialchars($gMeta['title']) ?></div>
                            <div class="text-muted mt-1" style="font-size: 0.69rem;"><?= $gMeta['min_years'] ?>+ yrs &middot; <?= number_format($gMeta['min_rating'], 1) ?>+</div>
                        </div>
                    </div>
                <?php $i++; endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Readiness Breakdown + Checklist -->
    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-lg-5 fade-in-up">
            <div class="panel-card h-100">
                <div class="panel-card-header">
                    <div>
                        <h2 class="panel-card-title">My Readiness Score</h2>
                        <p class="panel-card-subtitle">Automatically computed from your records</p>
                    </div>
                    <span class="status-pill <?= $eligibility['tier'] === 'ready' ? 'status-pill-success' : ($eligibility['tier'] === 'promising' ? 'status-pill-warning' : 'status-pill-neutral') ?>">
                        <?= htmlspecialchars($eligibility['tier_label']) ?>
                    </span>
                </div>
                <div class="panel-card-body">
                    <div class="text-center py-2 mb-3">
                        <div class="display-5 fw-bold tabular-nums" style="color: <?= $scoreColor((float)$eligibility['score']) ?>;">
                            <?= number_format($eligibility['score'], 1) ?><span class="fs-5 text-muted fw-normal"> / 100</span>
                        </div>
                        <div class="capacity-track mt-2 mx-auto" style="height: 10px; max-width: 280px;">
                            <div class="capacity-fill" style="width: <?= min(100, (int)round($eligibility['score'])) ?>%; background: <?= $scoreColor((float)$eligibility['score']) ?>;"></div>
                        </div>
                    </div>

                    <?php
                    $bd = $eligibility['score_breakdown'];
                    $parts = [
                        ['label' => 'Performance Evaluations', 'pts' => $bd['performance']['points'], 'max' => $bd['performance']['max'], 'color' => '#2563eb', 'note' => $bd['performance']['estimated'] ? 'Baseline (no review yet)' : 'Avg ' . number_format((float)$eligibility['avg_rating'], 2) . '/5'],
                        ['label' => 'Service & Experience', 'pts' => $bd['experience']['points'], 'max' => $bd['experience']['max'], 'color' => '#059669', 'note' => number_format($eligibility['years_of_service'], 1) . ' years'],
                        ['label' => 'Attendance Discipline', 'pts' => $bd['attendance']['points'], 'max' => $bd['attendance']['max'], 'color' => '#0284c7', 'note' => $bd['attendance']['estimated'] ? 'Baseline (no log yet)' : number_format((float)$eligibility['attendance_rate'], 1) . '% rate'],
                        ['label' => 'Academic Qualification', 'pts' => $bd['qualification']['points'], 'max' => $bd['qualification']['max'], 'color' => '#4f46e5', 'note' => $eligibility['qualification_tier']],
                    ];
                    foreach ($parts as $pt):
                        $pct = min(100, (int)round(($pt['pts'] / $pt['max']) * 100));
                    ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold text-dark"><?= $pt['label'] ?></span>
                                <span class="tabular-nums fw-bold"><?= $pt['pts'] ?> / <?= $pt['max'] ?></span>
                            </div>
                            <div class="capacity-track" style="height: 6px;">
                                <div class="capacity-fill" style="width: <?= $pct ?>%; background: <?= $pt['color'] ?>;"></div>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.72rem;"><?= htmlspecialchars($pt['note']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-7 fade-in-up">
            <div class="panel-card h-100">
                <div class="panel-card-header">
                    <div>
                        <h2 class="panel-card-title">Eligibility Checklist</h2>
                        <p class="panel-card-subtitle"><?= $eligibility['criteria_met'] ?> of <?= $eligibility['criteria_total'] ?> criteria met for <?= htmlspecialchars($nextGradeCode ?: 'current grade') ?></p>
                    </div>
                </div>
                <div class="panel-card-body">
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($eligibility['criteria'] as $c): ?>
                            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between gap-3"
                                 style="background: <?= $c['met'] ? 'var(--tms-success-soft)' : 'var(--tms-surface-muted)' ?>; border: 1px solid <?= $c['met'] ? '#bbf7d0' : 'var(--tms-border-subtle)' ?>;">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi <?= $c['met'] ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' ?> fs-5"></i>
                                    <div>
                                        <div class="small fw-semibold text-dark"><?= htmlspecialchars($c['label']) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">Target: <?= htmlspecialchars($c['required']) ?></div>
                                    </div>
                                </div>
                                <span class="small fw-bold <?= $c['met'] ? 'text-success' : 'text-secondary' ?>"><?= htmlspecialchars($c['actual']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Promotion History -->
    <div class="panel-card fade-in-up">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">My Promotion History &amp; Applications</h2>
                <p class="panel-card-subtitle"><?= count($promotions) ?> record<?= count($promotions) !== 1 ? 's' : '' ?> on file</p>
            </div>
        </div>
        <?php if (empty($promotions)): ?>
            <div class="empty-state py-4">
                <div class="empty-state-icon"><i class="bi bi-clock-history"></i></div>
                <p class="empty-state-title mb-1">No promotion records yet</p>
                <p class="empty-state-desc mb-0">Submit a promotion application when you're ready, or nominations from leadership will appear here.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Grade Transition</th>
                            <th>Type &amp; Source</th>
                            <th>Submitted</th>
                            <th>Status &amp; Feedback</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($promotions as $promo): ?>
                            <tr>
                                <td><span class="code-tag"><?= htmlspecialchars($promo['promotion_code']) ?></span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="soft-chip"><?= htmlspecialchars(\App\Models\Promotion::resolveGradeCode($promo['current_grade'])) ?></span>
                                        <i class="bi bi-arrow-right small text-muted"></i>
                                        <span class="soft-chip soft-chip-primary fw-bold"><?= htmlspecialchars(\App\Models\Promotion::resolveGradeCode($promo['proposed_grade'])) ?></span>
                                    </div>
                                    <div class="small text-dark mt-1"><?= htmlspecialchars($promo['proposed_position']) ?></div>
                                </td>
                                <td>
                                    <span class="soft-chip soft-chip-indigo"><?= htmlspecialchars($promotionTypes[$promo['promotion_type']] ?? ucfirst($promo['promotion_type'])) ?></span>
                                    <div class="small text-muted mt-1"><?= $promo['source'] === 'teacher_application' ? 'Self-application' : 'Nominated by admin' ?></div>
                                </td>
                                <td class="small tabular-nums"><?= date('M j, Y', strtotime($promo['created_at'])) ?></td>
                                <td>
                                    <span class="status-pill <?= $statusClass($promo['status']) ?>"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $promo['status']))) ?></span>
                                    <?php if (!empty($promo['review_comments'])): ?>
                                        <div class="small text-muted mt-1" style="max-width: 240px;"><?= htmlspecialchars($promo['review_comments']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($promo['status'] === 'pending' && $promo['source'] === 'teacher_application'): ?>
                                        <form method="POST" action="<?= $basePath ?>/teacher/promotions/<?= (int)$promo['id'] ?>/withdraw"
                                              onsubmit="return confirm('Withdraw this promotion application?');">
                                            <button type="submit" class="btn btn-sm btn-white text-danger">Withdraw</button>
                                        </form>
                                    <?php elseif ($promo['status'] === 'approved' && !empty($promo['effective_date'])): ?>
                                        <span class="small text-success fw-semibold tabular-nums">Eff. <?= date('M j, Y', strtotime($promo['effective_date'])) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Apply for Promotion Modal -->
    <?php if ($canApply): ?>
        <div class="modal fade" id="applyPromotionModal" tabindex="-1" aria-labelledby="applyPromotionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                    <form method="POST" action="<?= $basePath ?>/teacher/promotions/store">
                        <div class="modal-header border-bottom">
                            <div>
                                <h2 class="modal-title h5 fw-bold mb-0" id="applyPromotionModalLabel">Apply for Promotion</h2>
                                <p class="small text-muted mb-0">Current readiness score: <strong><?= number_format($eligibility['score'], 1) ?>/100</strong> (<?= htmlspecialchars($eligibility['tier_label']) ?>)</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="t_proposed_grade" class="form-label small fw-semibold">Target Grade</label>
                                    <select name="proposed_grade" id="t_proposed_grade" class="form-select" required>
                                        <?php $idx = 0; foreach ($gradeLadder as $gCode => $gMeta):
                                            if ($idx > $currentGradeRank):
                                        ?>
                                            <option value="<?= $gCode ?>" <?= $gCode === $nextGradeCode ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($gMeta['label']) ?>
                                            </option>
                                        <?php endif; $idx++; endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="t_promotion_type" class="form-label small fw-semibold">Application Basis</label>
                                    <select name="promotion_type" id="t_promotion_type" class="form-select" required>
                                        <?php foreach ($promotionTypes as $tKey => $tLabel): ?>
                                            <option value="<?= $tKey ?>"><?= htmlspecialchars($tLabel) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="t_proposed_position" class="form-label small fw-semibold">Target Position Title</label>
                                    <input type="text" name="proposed_position" id="t_proposed_position" class="form-control"
                                           value="<?= htmlspecialchars($eligibility['suggested_position']) ?>" required>
                                </div>
                                <div class="col-12">
                                    <label for="t_justification" class="form-label small fw-semibold">Why are you ready for this promotion? <span class="text-danger">*</span></label>
                                    <textarea name="justification" id="t_justification" rows="4" class="form-control" required
                                              placeholder="Highlight teaching outcomes, leadership responsibilities, mentorship, or newly completed qualifications..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="t_supporting_notes" class="form-label small fw-semibold">Supporting References (optional)</label>
                                    <textarea name="supporting_notes" id="t_supporting_notes" rows="2" class="form-control"
                                              placeholder="Certificates earned, committee roles, or recent appraisal highlights..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-send me-1"></i> Submit Application
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
