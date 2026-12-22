<?php require __DIR__ . '/_preview_bar.php'; ?>

<div class="dash-header fade-in-up">
    <div>
        <h1 class="dash-title">Performance &amp; Growth</h1>
        <p class="dash-subtitle">Review competency ratings, strengths, improvement areas, and historical evaluations.</p>
    </div>
</div>

<div class="row g-3 g-xl-4 mb-4">
    <div class="col-lg-5 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Competency Radar</h2>
                    <p class="panel-card-subtitle">
                        <?= $latestEval ? 'Latest review: ' . date('M j, Y', strtotime($latestEval['evaluation_date'])) : 'Awaiting first evaluation' ?>
                    </p>
                </div>
                <?php if ($latestEval): ?>
                    <span class="soft-chip soft-chip-success fs-6 fw-bold tabular-nums"><?= number_format((float)$latestEval['overall_rating'], 2) ?> / 5</span>
                <?php endif; ?>
            </div>
            <div class="panel-card-body">
                <div class="position-relative" style="height: 270px;">
                    <canvas id="evalRadarChart" aria-label="Competency radar chart"></canvas>
                    <?php if (!$radarData['hasData']): ?>
                        <div class="chart-empty-overlay">
                            <div class="empty-state-icon mb-2"><i class="bi bi-award"></i></div>
                            <p class="empty-state-title">No evaluations recorded yet</p>
                            <p class="empty-state-desc mb-0">Once reviewed by your supervisor, your competency scores will visualize here.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7 fade-in-up">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Latest Feedback Summary</h2>
                    <p class="panel-card-subtitle"><?= $latestEval ? 'Evaluator: ' . htmlspecialchars($latestEval['evaluator_name'] ?: 'Supervisor') : 'Actionable insights appear after review' ?></p>
                </div>
            </div>
            <div class="panel-card-body">
                <?php if ($latestEval): ?>
                    <div class="row g-3 mb-4">
                        <?php
                        $scores = [
                            ['label' => 'Academic Performance', 'val' => (float)$latestEval['academic_performance'], 'color' => '#2563eb'],
                            ['label' => 'Professionalism', 'val' => (float)$latestEval['professionalism'], 'color' => '#10b981'],
                            ['label' => 'Student Engagement', 'val' => (float)$latestEval['student_engagement'], 'color' => '#0ea5e9'],
                            ['label' => 'Innovation', 'val' => (float)$latestEval['innovation'], 'color' => '#6366f1'],
                        ];
                        foreach ($scores as $sc):
                            $pct = min(100, (int)round(($sc['val'] / 5) * 100));
                        ?>
                            <div class="col-sm-6">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-semibold text-dark"><?= $sc['label'] ?></span>
                                    <span class="fw-bold tabular-nums"><?= number_format($sc['val'], 2) ?></span>
                                </div>
                                <div class="capacity-track" style="height: 8px;">
                                    <div class="capacity-fill" style="width: <?= $pct ?>%; background: <?= $sc['color'] ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <div class="p-3 rounded-3" style="background: var(--tms-success-soft); border: 1px solid #bbf7d0;">
                            <div class="small fw-bold" style="color: #065f46;"><i class="bi bi-check-circle me-1"></i>Strengths</div>
                            <div class="small mt-1" style="color: #047857;"><?= htmlspecialchars($latestEval['strengths'] ?: 'None recorded.') ?></div>
                        </div>
                        <div class="p-3 rounded-3" style="background: var(--tms-warning-soft); border: 1px solid #fde68a;">
                            <div class="small fw-bold" style="color: #92400e;"><i class="bi bi-lightbulb me-1"></i>Areas for Improvement</div>
                            <div class="small mt-1" style="color: #b45309;"><?= htmlspecialchars($latestEval['areas_for_improvement'] ?: 'None recorded.') ?></div>
                        </div>
                        <?php if (!empty($latestEval['recommendations'])): ?>
                            <div class="p-3 rounded-3" style="background: var(--tms-info-soft); border: 1px solid #bae6fd;">
                                <div class="small fw-bold" style="color: #075985;"><i class="bi bi-compass me-1"></i>Recommendations</div>
                                <div class="small mt-1" style="color: #0369a1;"><?= htmlspecialchars($latestEval['recommendations']) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state py-5">
                        <div class="empty-state-icon"><i class="bi bi-clipboard2-data"></i></div>
                        <p class="empty-state-title">Waiting for your first review</p>
                        <p class="empty-state-desc mb-0">Strengths, coaching notes, and growth recommendations from your evaluations will appear here.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="panel-card fade-in-up">
    <div class="panel-card-header">
        <div>
            <h2 class="panel-card-title">Evaluation Archive</h2>
            <p class="panel-card-subtitle"><?= count($evaluations) ?> recorded evaluation<?= count($evaluations) !== 1 ? 's' : '' ?></p>
        </div>
    </div>
    <?php if (empty($evaluations)): ?>
        <div class="empty-state py-4">
            <p class="empty-state-title mb-0">No historical evaluations yet.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Evaluator</th>
                        <th class="text-center">Academic</th>
                        <th class="text-center">Prof.</th>
                        <th class="text-center">Engagement</th>
                        <th class="text-center">Innovation</th>
                        <th class="text-center">Overall</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($evaluations as $ev): ?>
                        <tr>
                            <td class="fw-semibold text-dark tabular-nums"><?= date('M j, Y', strtotime($ev['evaluation_date'])) ?></td>
                            <td class="small text-muted"><?= htmlspecialchars($ev['evaluator_name'] ?: 'Supervisor') ?></td>
                            <td class="text-center tabular-nums"><?= number_format((float)$ev['academic_performance'], 2) ?></td>
                            <td class="text-center tabular-nums"><?= number_format((float)$ev['professionalism'], 2) ?></td>
                            <td class="text-center tabular-nums"><?= number_format((float)$ev['student_engagement'], 2) ?></td>
                            <td class="text-center tabular-nums"><?= number_format((float)$ev['innovation'], 2) ?></td>
                            <td class="text-center"><span class="soft-chip soft-chip-primary fw-bold tabular-nums"><?= number_format((float)$ev['overall_rating'], 2) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script id="evalRadarData" type="application/json">
<?= json_encode($radarData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const c = document.getElementById('evalRadarChart');
    const el = document.getElementById('evalRadarData');
    if (typeof Chart === 'undefined' || !c || !el) return;
    const d = JSON.parse(el.textContent || '{}');
    new Chart(c.getContext('2d'), {
        type: 'radar',
        data: {
            labels: d.labels || ['Academic', 'Professionalism', 'Engagement', 'Innovation'],
            datasets: [{
                label: 'Score',
                data: d.hasData ? d.values : [3.2, 3.8, 3.5, 2.9],
                fill: true,
                backgroundColor: d.hasData ? 'rgba(37,99,235,0.16)' : 'rgba(148,163,184,0.12)',
                borderColor: d.hasData ? '#2563eb' : '#cbd5e1',
                borderWidth: 2,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: d.hasData ? '#2563eb' : '#cbd5e1',
                pointBorderWidth: 2,
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                r: {
                    min: 0, max: 5,
                    ticks: { stepSize: 1, display: false },
                    grid: { color: '#e2e8f0' },
                    angleLines: { color: '#e2e8f0' },
                    pointLabels: { font: { size: 11, weight: '600' }, color: '#475569' }
                }
            }
        }
    });
});
</script>
