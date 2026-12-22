<?php
$errors = $_SESSION['errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);

function getValue($key, $evaluation, $oldInput, $default = '') {
    return $oldInput[$key] ?? ($evaluation[$key] ?? $default);
}
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/teacher-management-system/public/performance">Performance</a></li>
            <li class="breadcrumb-item active">Create Evaluation</li>
        </ol>
    </nav>
    <h1 class="h2">
        <i class="bi bi-plus-circle"></i> Create Performance Evaluation
    </h1>
</div>

<form method="POST" action="/teacher-management-system/public/performance/store" class="needs-validation" novalidate>
    <div class="row g-4">
        <!-- Teacher Selection -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Evaluation Details</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="teacher_id" class="form-label">Teacher <span class="text-danger">*</span></label>
                            <select class="form-select <?= isset($errors['teacher_id']) ? 'is-invalid' : '' ?>" 
                                    id="teacher_id" name="teacher_id" required>
                                <option value="">Select a teacher...</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?= $teacher['id'] ?>" 
                                            <?= (getValue('teacher_id', $evaluation, $oldInput) == $teacher['id'] || 
                                                ($preSelectedTeacher && $preSelectedTeacher['id'] == $teacher['id'])) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($teacher['teacher_number'] . ' - ' . $teacher['first_name'] . ' ' . $teacher['last_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['teacher_id'])): ?>
                                <div class="invalid-feedback d-block"><?= $errors['teacher_id'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4">
                            <label for="evaluation_date" class="form-label">Evaluation Date <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control <?= isset($errors['evaluation_date']) ? 'is-invalid' : '' ?>" 
                                   id="evaluation_date" 
                                   name="evaluation_date" 
                                   value="<?= htmlspecialchars(getValue('evaluation_date', $evaluation, $oldInput, date('Y-m-d'))) ?>"
                                   required>
                            <?php if (isset($errors['evaluation_date'])): ?>
                                <div class="invalid-feedback d-block"><?= $errors['evaluation_date'] ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Rating Fields -->
                        <div class="col-12 mt-4">
                            <h6 class="border-bottom pb-2">Performance Ratings (0-5 Scale)</h6>
                        </div>

                        <?php
                        $ratingFields = [
                            'academic_performance' => ['label' => 'Academic Performance', 'icon' => 'book', 'desc' => 'Teaching effectiveness and content delivery'],
                            'professionalism' => ['label' => 'Professionalism', 'icon' => 'person-badge', 'desc' => 'Professional conduct and ethics'],
                            'student_engagement' => ['label' => 'Student Engagement', 'icon' => 'people', 'desc' => 'Ability to engage and motivate students'],
                            'innovation' => ['label' => 'Innovation', 'icon' => 'lightbulb', 'desc' => 'Creative teaching methods and adaptability']
                        ];

                        foreach ($ratingFields as $field => $info):
                        ?>
                            <div class="col-md-6">
                                <label for="<?= $field ?>" class="form-label">
                                    <i class="bi bi-<?= $info['icon'] ?>"></i> <?= $info['label'] ?>
                                </label>
                                <input type="number" 
                                       class="form-control <?= isset($errors[$field]) ? 'is-invalid' : '' ?>" 
                                       id="<?= $field ?>" 
                                       name="<?= $field ?>" 
                                       min="0" 
                                       max="5" 
                                       step="0.1"
                                       value="<?= htmlspecialchars(getValue($field, $evaluation, $oldInput, '0')) ?>">
                                <small class="text-muted"><?= $info['desc'] ?></small>
                                <?php if (isset($errors[$field])): ?>
                                    <div class="invalid-feedback d-block"><?= $errors[$field] ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                        <div class="col-md-12">
                            <label for="overall_rating" class="form-label">
                                <i class="bi bi-star-fill"></i> Overall Rating
                            </label>
                            <input type="number" 
                                   class="form-control <?= isset($errors['overall_rating']) ? 'is-invalid' : '' ?>" 
                                   id="overall_rating" 
                                   name="overall_rating" 
                                   min="0" 
                                   max="5" 
                                   step="0.1"
                                   value="<?= htmlspecialchars(getValue('overall_rating', $evaluation, $oldInput, '0')) ?>">
                            <small class="text-muted">Overall performance rating (or auto-calculated from above)</small>
                            <?php if (isset($errors['overall_rating'])): ?>
                                <div class="invalid-feedback d-block"><?= $errors['overall_rating'] ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Feedback Text Areas -->
                        <div class="col-12 mt-4">
                            <h6 class="border-bottom pb-2">Detailed Feedback</h6>
                        </div>

                        <div class="col-md-12">
                            <label for="strengths" class="form-label">Strengths</label>
                            <textarea class="form-control" 
                                      id="strengths" 
                                      name="strengths" 
                                      rows="3"
                                      placeholder="Highlight the teacher's key strengths and achievements..."><?= htmlspecialchars(getValue('strengths', $evaluation, $oldInput)) ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label for="areas_for_improvement" class="form-label">Areas for Improvement</label>
                            <textarea class="form-control" 
                                      id="areas_for_improvement" 
                                      name="areas_for_improvement" 
                                      rows="3"
                                      placeholder="Identify areas where the teacher can improve..."><?= htmlspecialchars(getValue('areas_for_improvement', $evaluation, $oldInput)) ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label for="recommendations" class="form-label">Recommendations</label>
                            <textarea class="form-control" 
                                      id="recommendations" 
                                      name="recommendations" 
                                      rows="3"
                                      placeholder="Provide specific recommendations and action plans..."><?= htmlspecialchars(getValue('recommendations', $evaluation, $oldInput)) ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Evaluation
                    </button>
                    <a href="/teacher-management-system/public/performance" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </div>
        </div>

        <!-- Rating Guide -->
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Rating Guide</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Rating Scale:</strong>
                        <ul class="list-unstyled mt-2">
                            <li><span class="badge bg-success">4.5-5.0</span> Excellent</li>
                            <li><span class="badge bg-primary">3.5-4.4</span> Good</li>
                            <li><span class="badge bg-warning">2.5-3.4</span> Average</li>
                            <li><span class="badge bg-danger">0.0-2.4</span> Below Average</li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <strong>Evaluation Criteria:</strong>
                        <ul class="small">
                            <li>Academic Performance: Content knowledge, teaching methods</li>
                            <li>Professionalism: Ethics, punctuality, collaboration</li>
                            <li>Student Engagement: Interaction, motivation, classroom management</li>
                            <li>Innovation: Creativity, technology use, adaptability</li>
                        </ul>
                    </div>

                    <div class="alert alert-info mb-0">
                        <small><i class="bi bi-lightbulb"></i> <strong>Tip:</strong> Provide specific examples and constructive feedback to help teachers improve.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
// Auto-calculate overall rating
const ratingInputs = ['academic_performance', 'professionalism', 'student_engagement', 'innovation'];
ratingInputs.forEach(id => {
    document.getElementById(id)?.addEventListener('input', calculateOverallRating);
});

function calculateOverallRating() {
    let sum = 0;
    let count = 0;
    
    ratingInputs.forEach(id => {
        const value = parseFloat(document.getElementById(id).value) || 0;
        if (value > 0) {
            sum += value;
            count++;
        }
    });
    
    if (count > 0) {
        const average = (sum / count).toFixed(2);
        document.getElementById('overall_rating').value = average;
    }
}
</script>
