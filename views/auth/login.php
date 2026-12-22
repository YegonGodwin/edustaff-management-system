<?php
$basePath = '/teacher-management-system/public';
$oldUsername = $_SESSION['old_username'] ?? '';
unset($_SESSION['old_username']);

$flashMessages = [];
if (!empty($_SESSION['_flash']) && is_array($_SESSION['_flash'])) {
    $flashMessages = $_SESSION['_flash'];
    unset($_SESSION['_flash']);
}

$alertMap = [
    'success' => ['class' => 'success', 'icon' => 'bi-check-circle-fill'],
    'error'   => ['class' => 'danger',  'icon' => 'bi-exclamation-octagon-fill'],
    'danger'  => ['class' => 'danger',  'icon' => 'bi-exclamation-octagon-fill'],
    'warning' => ['class' => 'warning', 'icon' => 'bi-exclamation-triangle-fill'],
    'info'    => ['class' => 'info',    'icon' => 'bi-info-circle-fill'],
];

$schoolsCount = (int)($portalStats['active_schools'] ?? 0);
$countiesCount = (int)($portalStats['counties_count'] ?? 0);
$seatCapacity = (int)($portalStats['total_capacity'] ?? 0);
?>

<div class="auth-split">
    <!-- Left Showcase Panel -->
    <section class="auth-brand-panel" aria-label="EduStaff platform overview">
        <div class="auth-brand-inner">
            <a href="<?= $basePath ?>/login" class="auth-brand-logo">
                <span class="sidebar-brand-mark" style="width: 42px; height: 42px; font-size: 1.25rem;">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                <span class="sidebar-brand-text">
                    <span class="sidebar-brand-name" style="font-size: 1.15rem;">EduStaff</span>
                    <span class="sidebar-brand-sub" style="color: #94a3b8;">Teacher Management System</span>
                </span>
            </a>
        </div>

        <div class="auth-brand-inner my-auto py-5">
            <span class="badge mb-3" style="background: rgba(59,130,246,0.18); color: #93c5fd; border: 1px solid rgba(96,165,250,0.28); font-size: 0.7rem; letter-spacing: 0.06em;">
                WORKFORCE &amp; DEPLOYMENT PORTAL
            </span>
            <h1 class="auth-brand-headline">Coordinate teachers and schools with clarity.</h1>
            <p class="auth-brand-desc">
                One unified workspace to register educator profiles, monitor school capacity across counties, and track every deployment order from approval to placement.
            </p>

            <ul class="auth-feature-list">
                <li class="auth-feature-item">
                    <span class="auth-feature-icon"><i class="bi bi-people"></i></span>
                    <span>Centralized teacher records &amp; qualifications</span>
                </li>
                <li class="auth-feature-item">
                    <span class="auth-feature-icon"><i class="bi bi-buildings"></i></span>
                    <span>Real-time school capacity &amp; staffing visibility</span>
                </li>
                <li class="auth-feature-item">
                    <span class="auth-feature-icon"><i class="bi bi-geo-alt"></i></span>
                    <span>Streamlined deployment tracking &amp; approvals</span>
                </li>
            </ul>
        </div>

        <div class="auth-brand-inner">
            <?php if ($schoolsCount > 0): ?>
                <div class="auth-stats-grid">
                    <div class="auth-stat-tile">
                        <div class="auth-stat-value"><?= number_format($schoolsCount) ?></div>
                        <div class="auth-stat-label">Active Schools</div>
                    </div>
                    <div class="auth-stat-tile">
                        <div class="auth-stat-value"><?= number_format($countiesCount) ?></div>
                        <div class="auth-stat-label">Counties Covered</div>
                    </div>
                    <div class="auth-stat-tile">
                        <div class="auth-stat-value"><?= number_format($seatCapacity) ?></div>
                        <div class="auth-stat-label">Teacher Seats</div>
                    </div>
                </div>
            <?php else: ?>
                <div class="small" style="color: #64748b;">
                    Secure administrative portal &middot; Role-based access control
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Right Sign-In Panel -->
    <section class="auth-form-panel" aria-label="Sign in form">
        <div class="auth-form-container fade-in-up">
            <!-- Mobile Brand Header -->
            <div class="auth-mobile-brand">
                <span class="sidebar-brand-mark" style="width: 38px; height: 38px;">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                <div class="sidebar-brand-text">
                    <span class="sidebar-brand-name" style="color: var(--tms-text); font-size: 1.05rem;">EduStaff</span>
                    <span class="sidebar-brand-sub">Teacher Management</span>
                </div>
            </div>

            <div class="auth-card">
                <div class="auth-card-eyebrow">
                    <i class="bi bi-shield-lock"></i>
                    <span>Secure Portal</span>
                </div>
                <h2 class="auth-card-title">Welcome back</h2>
                <p class="auth-card-subtitle">Sign in to manage teachers, schools, and deployments.</p>

                <?php foreach ($flashMessages as $type => $message):
                    $meta = $alertMap[$type] ?? $alertMap['info'];
                ?>
                    <div class="alert tms-alert alert-<?= $meta['class'] ?> alert-dismissible fade show py-2 px-3 mb-3" role="alert">
                        <i class="bi <?= $meta['icon'] ?> flex-shrink-0"></i>
                        <div class="flex-grow-1 small"><?= htmlspecialchars((string)$message) ?></div>
                        <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.7rem;"></button>
                    </div>
                <?php endforeach; ?>

                <form method="POST" action="<?= $basePath ?>/login" id="loginForm" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold small text-dark mb-1">Username, Teacher No. or Email</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-person auth-input-icon"></i>
                            <input
                                type="text"
                                class="form-control auth-input"
                                id="username"
                                name="username"
                                value="<?= htmlspecialchars($oldUsername) ?>"
                                required
                                autocomplete="username"
                                <?= $oldUsername === '' ? 'autofocus' : '' ?>
                                placeholder="e.g. admin or TCH20260001">
                        </div>
                        <div class="invalid-feedback small">Please enter your username.</div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small text-dark mb-1">Password</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-lock auth-input-icon"></i>
                            <input
                                type="password"
                                class="form-control auth-input has-toggle"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                <?= $oldUsername !== '' ? 'autofocus' : '' ?>
                                placeholder="Enter your password">
                            <button
                                type="button"
                                class="auth-password-toggle"
                                id="togglePasswordBtn"
                                aria-label="Show password"
                                title="Show password">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback small">Please enter your password.</div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                            <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
                        </div>
                        <span class="small text-muted" style="font-size: 0.78rem;">Session: 2 hrs</span>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary auth-submit-btn" id="loginSubmitBtn">
                            <span id="loginBtnLabel">Sign in</span>
                            <i class="bi bi-arrow-right" id="loginBtnIcon"></i>
                            <span class="spinner-border spinner-border-sm d-none" id="loginBtnSpinner" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>

                <div class="auth-demo-box">
                    <div class="auth-demo-creds">
                        <div class="fw-semibold text-dark mb-1">Demo Administrator</div>
                        <span><code>admin</code> / <code>admin123</code></span>
                    </div>
                    <button type="button" class="btn btn-white btn-sm flex-shrink-0" id="fillDemoBtn">
                        Use demo
                    </button>
                </div>
            </div>

            <div class="auth-footer-note">
                &copy; <?= date('Y') ?> Teacher Management System &middot; All rights reserved
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('loginForm');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const toggleIcon = document.getElementById('togglePasswordIcon');
    const fillDemoBtn = document.getElementById('fillDemoBtn');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const btnLabel = document.getElementById('loginBtnLabel');
    const btnIcon = document.getElementById('loginBtnIcon');
    const btnSpinner = document.getElementById('loginBtnSpinner');

    // Password visibility toggle
    toggleBtn?.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        toggleBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        toggleBtn.setAttribute('title', isPassword ? 'Hide password' : 'Show password');
        passwordInput.focus();
    });

    // Quick-fill demo credentials
    fillDemoBtn?.addEventListener('click', function () {
        usernameInput.value = 'admin';
        passwordInput.value = 'admin123';
        form.classList.remove('was-validated');
        submitBtn.focus();
    });

    // Inline validation + submit loading feedback
    form?.addEventListener('submit', function (event) {
        usernameInput.value = usernameInput.value.trim();

        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        submitBtn.disabled = true;
        btnLabel.textContent = 'Signing in...';
        btnIcon.classList.add('d-none');
        btnSpinner.classList.remove('d-none');
    });
});
</script>
