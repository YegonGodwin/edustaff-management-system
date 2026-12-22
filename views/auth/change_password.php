<?php
$basePath = '/teacher-management-system/public';
$fullName = $_SESSION['full_name'] ?? 'User';
$username = $_SESSION['username'] ?? '';
$homeUrl = ($_SESSION['role'] ?? '') === 'teacher' ? "{$basePath}/teacher/dashboard" : "{$basePath}/";
?>

<div class="auth-form-panel" style="min-height: calc(100vh - 140px); background: transparent;">
    <div class="auth-form-container fade-in-up" style="max-width: 460px;">
        <div class="auth-card">
            <div class="auth-card-eyebrow">
                <i class="bi bi-shield-check"></i>
                <span><?= !empty($isForced) ? 'First-Time Sign In' : 'Account Security' ?></span>
            </div>
            <h1 class="auth-card-title">Set your new password</h1>
            <p class="auth-card-subtitle">
                Hi <strong><?= htmlspecialchars($fullName) ?></strong><?= $username ? ' (<code>' . htmlspecialchars($username) . '</code>)' : '' ?> —
                <?= !empty($isForced)
                    ? 'replace your temporary password with a private one you’ll remember.'
                    : 'choose a strong new password for your account.' ?>
            </p>

            <form method="POST" action="<?= $basePath ?>/account/change-password" id="changePwdForm" class="needs-validation" novalidate>
                <?php if (empty($isForced)): ?>
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold small text-dark mb-1">Current Password</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-key auth-input-icon"></i>
                            <input type="password" class="form-control auth-input" id="current_password" name="current_password" required autocomplete="current-password" placeholder="Enter current password">
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="new_password" class="form-label fw-semibold small text-dark mb-1">New Password</label>
                    <div class="auth-input-wrap">
                        <i class="bi bi-lock auth-input-icon"></i>
                        <input type="password"
                               class="form-control auth-input has-toggle"
                               id="new_password"
                               name="new_password"
                               minlength="8"
                               required
                               autofocus
                               autocomplete="new-password"
                               placeholder="At least 8 characters">
                        <button type="button" class="auth-password-toggle" data-toggle-target="new_password" aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="mt-2">
                        <div class="capacity-track" style="height: 5px;">
                            <div class="capacity-fill" id="pwdStrengthBar" style="width: 0%; background: #94a3b8;"></div>
                        </div>
                        <div class="small text-muted mt-1" id="pwdStrengthHint" style="font-size: 0.74rem;">
                            Use 8+ characters with a mix of letters, numbers, or symbols.
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="form-label fw-semibold small text-dark mb-1">Confirm New Password</label>
                    <div class="auth-input-wrap">
                        <i class="bi bi-lock-fill auth-input-icon"></i>
                        <input type="password"
                               class="form-control auth-input has-toggle"
                               id="confirm_password"
                               name="confirm_password"
                               minlength="8"
                               required
                               autocomplete="new-password"
                               placeholder="Re-enter your new password">
                        <button type="button" class="auth-password-toggle" data-toggle-target="confirm_password" aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="small mt-1 d-none" id="pwdMatchHint" style="font-size: 0.74rem;"></div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary auth-submit-btn">
                        <span>Save Password &amp; Continue</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    <?php if (empty($isForced)): ?>
                        <a href="<?= $homeUrl ?>" class="btn btn-white text-center">Cancel</a>
                    <?php else: ?>
                        <a href="<?= $basePath ?>/logout" class="btn btn-white text-center text-muted small">
                            <i class="bi bi-box-arrow-right me-1"></i> Sign out instead
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-toggle-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.toggleTarget);
            const icon = btn.querySelector('i');
            if (!input || !icon) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    const newPwd = document.getElementById('new_password');
    const confirmPwd = document.getElementById('confirm_password');
    const bar = document.getElementById('pwdStrengthBar');
    const hint = document.getElementById('pwdStrengthHint');
    const matchHint = document.getElementById('pwdMatchHint');

    newPwd?.addEventListener('input', () => {
        const v = newPwd.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;
        const widths = ['0%', '25%', '50%', '75%', '100%'];
        const colors = ['#94a3b8', '#ef4444', '#f59e0b', '#2563eb', '#10b981'];
        const labels = ['Use 8+ characters with a mix of letters, numbers, or symbols.', 'Weak — add more characters or numbers', 'Fair — add uppercase or a symbol', 'Strong password', 'Excellent password'];
        bar.style.width = widths[score];
        bar.style.background = colors[score];
        hint.textContent = labels[score];
        checkMatch();
    });

    const checkMatch = () => {
        if (!confirmPwd?.value) {
            matchHint?.classList.add('d-none');
            return;
        }
        const ok = newPwd.value === confirmPwd.value;
        matchHint.textContent = ok ? 'Passwords match.' : 'Passwords do not match yet.';
        matchHint.className = 'small mt-1 ' + (ok ? 'text-success fw-semibold' : 'text-danger fw-semibold');
    };
    confirmPwd?.addEventListener('input', checkMatch);
});
</script>
