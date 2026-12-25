<?php
$basePath = '/teacher-management-system/public';
$selectedTeacherId = (int)($preSelectedId ?? 0);
$defaultProposedGrade = $oldInput['proposed_grade'] ?? ($eligibility['next_grade_code'] ?? 'C2');
$defaultProposedPosition = $oldInput['proposed_position'] ?? ($eligibility['suggested_position'] ?? '');
$defaultCurrentSalary = $oldInput['current_salary'] ?? ($eligibility ? (string)$eligibility['current_salary_guide'] : '');
$defaultProposedSalary = $oldInput['proposed_salary'] ?? ($eligibility ? (string)$eligibility['suggested_salary_guide'] : '');
$defaultType = $oldInput['promotion_type'] ?? 'merit';
$defaultLevel = $oldInput['proposed_teaching_level'] ?? ($eligibility['teaching_level'] ?? '');
$defaultEffective = $oldInput['effective_date'] ?? date('Y-m-d', strtotime('first day of next month'));
?>

<div class="dash-header fade-in-up">
    <div>
        <div class="small text-muted mb-1">
            <a href="<?= $basePath ?>/promotions" class="text-muted"><i class="bi bi-arrow-left me-1"></i>Back to Promotions</a>
        </div>
        <h1 class="dash-title">Nominate Teacher for Promotion</h1>
        <p class="dash-subtitle">Select an educator to inspect live eligibility metrics, recommended grade, and salary band guidance.</p>
    </div>
    <div class="dash-actions">
        <a href="<?= $basePath ?>/promotions/eligible" class="btn btn-white">
            <i class="bi bi-stars me-1 text-warning"></i> Browse Eligible Pool
        </a>
    </div>
</div>

<?php if (!$tableReady): ?>
    <div class="alert tms-alert alert-warning mb-4 fade-in-up" role="alert">
        <i class="bi bi-database-exclamation flex-shrink-0"></i>
        <div class="flex-grow-1">
            Run <code>database/create_promotions_table.sql</code> before submitting nominations.
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert tms-alert alert-danger mb-4 fade-in-up" role="alert">
        <i class="bi bi-exclamation-octagon-fill flex-shrink-0"></i>
        <div>
            <strong>Please review the following:</strong>
            <ul class="mb-0 mt-1 ps-3">
                <?php foreach ($errors as $msg): ?>
                    <li><?= htmlspecialchars($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<div class="row g-3 g-xl-4">
    <!-- Nomination Form -->
    <div class="col-lg-8 fade-in-up">
        <div class="panel-card">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Promotion Details</h2>
                    <p class="panel-card-subtitle">All eligibility scores and service records are snapshotted upon submission</p>
                </div>
            </div>
            <div class="panel-card-body p-4">
                <form method="POST" action="<?= $basePath ?>/promotions/store" id="promotionForm">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="teacher_id" class="form-label small fw-semibold">Educator <span class="text-danger">*</span></label>
                            <select name="teacher_id" id="teacher_id" class="form-select <?= isset($errors['teacher_id']) ? 'is-invalid' : '' ?>" required>
                                <option value="">Select a teacher...</option>
                                <?php foreach ($teachers as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>" <?= $selectedTeacherId === (int)$t['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($t['first_name'] . ' ' . $t['last_name'] . ' (' . $t['teacher_number'] . ') — ' . ucwords(str_replace('_', ' ', $t['teaching_level']))) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['teacher_id'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['teacher_id']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="promotion_type" class="form-label small fw-semibold">Promotion Basis <span class="text-danger">*</span></label>
                            <select name="promotion_type" id="promotion_type" class="form-select" required>
                                <?php foreach ($promotionTypes as $tKey => $tLabel): ?>
                                    <option value="<?= $tKey ?>" <?= $defaultType === $tKey ? 'selected' : '' ?>><?= htmlspecialchars($tLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="initial_status" class="form-label small fw-semibold">Initial Workflow Stage</label>
                            <select name="initial_status" id="initial_status" class="form-select">
                                <option value="pending" <?= ($oldInput['initial_status'] ?? 'pending') === 'pending' ? 'selected' : '' ?>>Pending Triage</option>
                                <option value="under_review" <?= ($oldInput['initial_status'] ?? '') === 'under_review' ? 'selected' : '' ?>>Start Under Review</option>
                            </select>
                        </div>

                        <div class="col-12 mt-3">
                            <h3 class="h6 fw-bold text-dark pb-2 mb-0 border-bottom">
                                <i class="bi bi-arrow-up-right-square text-primary me-2"></i>Target Role &amp; Grade
                            </h3>
                        </div>

                        <div class="col-md-6">
                            <label for="proposed_grade" class="form-label small fw-semibold">Proposed Grade <span class="text-danger">*</span></label>
                            <select name="proposed_grade" id="proposed_grade" class="form-select <?= isset($errors['proposed_grade']) ? 'is-invalid' : '' ?>" required>
                                <?php foreach ($gradeLadder as $gCode => $gMeta): ?>
                                    <option value="<?= $gCode ?>"
                                            data-position="<?= htmlspecialchars($gMeta['default_position']) ?>"
                                            data-salary-mid="<?= round(($gMeta['salary_min'] + $gMeta['salary_max']) / 2, -2) ?>"
                                            data-salary-min="<?= $gMeta['salary_min'] ?>"
                                            data-salary-max="<?= $gMeta['salary_max'] ?>"
                                            <?= $defaultProposedGrade === $gCode ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($gMeta['label']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text" id="gradeBandHint">Select a grade to preview its guideline salary band.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="proposed_position" class="form-label small fw-semibold">Proposed Position Title <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="proposed_position"
                                   id="proposed_position"
                                   class="form-control <?= isset($errors['proposed_position']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($defaultProposedPosition) ?>"
                                   placeholder="e.g., Senior Teacher"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="proposed_teaching_level" class="form-label small fw-semibold">Teaching Level (optional change)</label>
                            <select name="proposed_teaching_level" id="proposed_teaching_level" class="form-select">
                                <option value="">Keep current level</option>
                                <?php foreach ($teachingLevels as $lKey => $lLabel): ?>
                                    <option value="<?= $lKey ?>" <?= $defaultLevel === $lKey ? 'selected' : '' ?>><?= htmlspecialchars($lLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="effective_date" class="form-label small fw-semibold">Target Effective Date</label>
                            <input type="date" name="effective_date" id="effective_date" class="form-control" value="<?= htmlspecialchars($defaultEffective) ?>">
                        </div>

                        <div class="col-12 mt-3">
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                                <h3 class="h6 fw-bold text-dark mb-0">
                                    <i class="bi bi-cash-stack text-success me-2"></i>Compensation Adjustment (Optional)
                                </h3>
                                <span id="salaryDeltaChip" class="soft-chip soft-chip-success d-none tabular-nums"></span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="current_salary" class="form-label small fw-semibold">Current Monthly Salary</label>
                            <input type="number" step="0.01" min="0" name="current_salary" id="current_salary" class="form-control tabular-nums" value="<?= htmlspecialchars($defaultCurrentSalary) ?>" placeholder="e.g., 49000">
                        </div>

                        <div class="col-md-6">
                            <label for="proposed_salary" class="form-label small fw-semibold">Proposed Monthly Salary</label>
                            <input type="number" step="0.01" min="0" name="proposed_salary" id="proposed_salary" class="form-control tabular-nums" value="<?= htmlspecialchars($defaultProposedSalary) ?>" placeholder="e.g., 61000">
                        </div>

                        <div class="col-12 mt-3">
                            <label for="justification" class="form-label small fw-semibold">Justification &amp; Achievements <span class="text-danger">*</span></label>
                            <textarea name="justification"
                                      id="justification"
                                      rows="4"
                                      class="form-control <?= isset($errors['justification']) ? 'is-invalid' : '' ?>"
                                      placeholder="Summarize key classroom impact, leadership contributions, academic upgrades, or committee recommendations..."
                                      required><?= htmlspecialchars($oldInput['justification'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12">
                            <label for="supporting_notes" class="form-label small fw-semibold">Supporting References / Panel Notes</label>
                            <textarea name="supporting_notes"
                                      id="supporting_notes"
                                      rows="2"
                                      class="form-control"
                                      placeholder="Optional appraisal references, certificate numbers, or board minute IDs..."><?= htmlspecialchars($oldInput['supporting_notes'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="<?= $basePath ?>/promotions" class="btn btn-white">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4" <?= !$tableReady ? 'disabled' : '' ?>>
                                <i class="bi bi-check2-circle me-1"></i> Submit Nomination
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Live Eligibility Snapshot Sidebar -->
    <div class="col-lg-4 fade-in-up">
        <div class="panel-card sticky-top" style="top: 84px;" id="eligibilityCard">
            <div class="panel-card-header">
                <div>
                    <h2 class="panel-card-title">Readiness Snapshot</h2>
                    <p class="panel-card-subtitle">Live data from HR, evaluations &amp; attendance</p>
                </div>
                <span class="soft-chip soft-chip-primary"><i class="bi bi-cpu me-1"></i>Auto</span>
            </div>
            <div class="panel-card-body" id="eligibilityBody">
                <div class="empty-state py-4">
                    <div class="empty-state-icon"><i class="bi bi-person-check"></i></div>
                    <p class="empty-state-title mb-1">Select an educator</p>
                    <p class="empty-state-desc mb-0">Their current grade, performance score, attendance rate, and promotion checklist will load automatically.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const basePath = <?= json_encode($basePath) ?>;
    const teacherSelect = document.getElementById('teacher_id');
    const gradeSelect = document.getElementById('proposed_grade');
    const posInput = document.getElementById('proposed_position');
    const levelSelect = document.getElementById('proposed_teaching_level');
    const curSalInput = document.getElementById('current_salary');
    const propSalInput = document.getElementById('proposed_salary');
    const deltaChip = document.getElementById('salaryDeltaChip');
    const bandHint = document.getElementById('gradeBandHint');
    const bodyEl = document.getElementById('eligibilityBody');

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const fmt = (n) => Number(n || 0).toLocaleString(undefined, { maximumFractionDigits: 0 });

    const updateBandHint = () => {
        const opt = gradeSelect.options[gradeSelect.selectedIndex];
        if (!opt) return;
        bandHint.textContent = 'Guideline band: ' + fmt(opt.dataset.salaryMin) + ' – ' + fmt(opt.dataset.salaryMax) + ' / month';
    };

    const updateDelta = () => {
        const cur = parseFloat(curSalInput.value);
        const prop = parseFloat(propSalInput.value);
        if (!isNaN(cur) && cur > 0 && !isNaN(prop) && prop > 0) {
            const diff = prop - cur;
            const pct = (diff / cur) * 100;
            deltaChip.classList.remove('d-none', 'soft-chip-success', 'soft-chip-warning');
            deltaChip.classList.add(diff >= 0 ? 'soft-chip-success' : 'soft-chip-warning');
            deltaChip.textContent = (diff >= 0 ? '+' : '') + fmt(diff) + ' (' + (pct >= 0 ? '+' : '') + pct.toFixed(1) + '%)';
        } else {
            deltaChip.classList.add('d-none');
        }
    };

    const renderEligibility = (d) => {
        const color = d.score >= 75 ? '#059669' : (d.score >= 55 ? '#d97706' : '#64748b');
        const pillClass = d.tier === 'ready' ? 'status-pill-success' : (d.tier === 'promising' ? 'status-pill-warning' : 'status-pill-neutral');
        const checksHtml = (d.criteria || []).map((c) => `
            <div class="d-flex align-items-start justify-content-between gap-2 small py-2 border-bottom" style="border-color: var(--tms-border-subtle) !important;">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi ${c.met ? 'bi-check-circle-fill text-success' : 'bi-dash-circle text-muted'} mt-1"></i>
                    <div>
                        <div class="fw-medium text-dark">${esc(c.label)}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Req: ${esc(c.required)}</div>
                    </div>
                </div>
                <span class="fw-semibold text-end ${c.met ? 'text-dark' : 'text-muted'}">${esc(c.actual)}</span>
            </div>
        `).join('');

        const warnHtml = d.has_active_promotion
            ? `<div class="alert tms-alert alert-warning small py-2 px-3 mb-3"><i class="bi bi-exclamation-triangle-fill"></i><div>This teacher already has an open promotion in queue.</div></div>`
            : '';

        const bd = d.score_breakdown || {};
        bodyEl.innerHTML = `
            ${warnHtml}
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <div class="small text-muted">Current Grade</div>
                    <div class="fw-bold text-dark">${esc(d.current_grade_label)}</div>
                </div>
                <span class="status-pill ${pillClass}">${esc(d.tier_label)}</span>
            </div>
            <div class="p-3 rounded-3 mb-3" style="background: var(--tms-surface-muted); border: 1px solid var(--tms-border-subtle);">
                <div class="d-flex justify-content-between align-items-baseline mb-1">
                    <span class="small fw-semibold text-muted">Readiness Score</span>
                    <span class="fs-4 fw-bold tabular-nums" style="color: ${color};">${Number(d.score).toFixed(1)}<span class="fs-6 text-muted fw-normal">/100</span></span>
                </div>
                <div class="capacity-track mb-2" style="height: 8px;">
                    <div class="capacity-fill" style="width: ${Math.min(100, Math.round(d.score))}%; background: ${color};"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 0.74rem;">
                    <span>Perf ${bd.performance?.points ?? 0}/40</span>
                    <span>Exp ${bd.experience?.points ?? 0}/30</span>
                    <span>Att ${bd.attendance?.points ?? 0}/20</span>
                    <span>Qual ${bd.qualification?.points ?? 0}/10</span>
                </div>
            </div>
            <div class="mb-2 small text-muted">
                <i class="bi bi-building me-1"></i>${esc(d.school_name || 'Unassigned')} &middot; ${esc(d.current_position)}
            </div>
            <div class="mt-3">
                <div class="small fw-bold text-uppercase text-muted mb-1" style="letter-spacing: 0.05em;">Criteria (${d.criteria_met}/${d.criteria_total} met)</div>
                ${checksHtml}
            </div>
        `;
    };

    const loadTeacher = async (teacherId, applySuggestions) => {
        if (!teacherId) {
            bodyEl.innerHTML = `<div class="empty-state py-4"><div class="empty-state-icon"><i class="bi bi-person-check"></i></div><p class="empty-state-title mb-1">Select an educator</p><p class="empty-state-desc mb-0">Live eligibility metrics will appear here.</p></div>`;
            return;
        }
        bodyEl.innerHTML = `<div class="text-center py-4 text-muted small"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Analyzing eligibility...</div>`;
        try {
            const res = await fetch(`${basePath}/promotions/eligibility/${encodeURIComponent(teacherId)}`);
            if (!res.ok) throw new Error('Request failed');
            const data = await res.json();
            renderEligibility(data);

            if (applySuggestions) {
                if (data.next_grade_code) {
                    gradeSelect.value = data.next_grade_code;
                }
                posInput.value = data.suggested_position || '';
                curSalInput.value = data.current_salary_guide || '';
                propSalInput.value = data.suggested_salary_guide || '';
                if (data.teaching_level) {
                    levelSelect.value = data.teaching_level;
                }
                updateBandHint();
                updateDelta();
            }
        } catch (err) {
            bodyEl.innerHTML = `<div class="small text-danger py-3">Could not load eligibility data.</div>`;
        }
    };

    teacherSelect.addEventListener('change', () => loadTeacher(teacherSelect.value, true));
    gradeSelect.addEventListener('change', () => {
        const opt = gradeSelect.options[gradeSelect.selectedIndex];
        if (opt) {
            if (opt.dataset.position) posInput.value = opt.dataset.position;
            if (opt.dataset.salaryMid) propSalInput.value = opt.dataset.salaryMid;
        }
        updateBandHint();
        updateDelta();
    });
    curSalInput.addEventListener('input', updateDelta);
    propSalInput.addEventListener('input', updateDelta);

    updateBandHint();
    updateDelta();
    if (teacherSelect.value) {
        loadTeacher(teacherSelect.value, false);
    }
});
</script>
