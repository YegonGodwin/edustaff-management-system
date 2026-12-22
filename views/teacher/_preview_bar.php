<?php
$basePath = '/teacher-management-system/public';
if (!empty($isPreviewMode)):
?>
    <div class="portal-preview-bar mb-4 fade-in-up">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <span class="portal-preview-badge">
                <i class="bi bi-eye me-1"></i>Admin Preview
            </span>
            <span class="small text-secondary text-truncate">
                <?php if ($teacher): ?>
                    Viewing the self-service portal as
                    <strong class="text-dark"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></strong>
                    (<?= htmlspecialchars($teacher['teacher_number']) ?>)
                <?php else: ?>
                    No teacher profiles exist yet — showing the Teacher Portal empty state.
                <?php endif; ?>
            </span>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if (!empty($teacherList)): ?>
                <form method="GET" action="<?= htmlspecialchars(parse_url($_SERVER['REQUEST_URI'] ?? ($basePath . '/teacher/dashboard'), PHP_URL_PATH)) ?>" class="d-flex align-items-center gap-2">
                    <label for="previewTeacherSelect" class="small text-muted fw-semibold d-none d-md-inline mb-0">Switch teacher:</label>
                    <select id="previewTeacherSelect" name="teacher_id" class="form-select form-select-sm" style="min-width: 220px;" onchange="this.form.submit()">
                        <?php foreach ($teacherList as $item): ?>
                            <option value="<?= (int)$item['id'] ?>" <?= ($teacher && (int)$teacher['id'] === (int)$item['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($item['teacher_number'] . ' — ' . $item['first_name'] . ' ' . $item['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            <?php else: ?>
                <a href="<?= $basePath ?>/teachers/create" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus me-1"></i> Add First Teacher
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
